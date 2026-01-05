<?php

namespace App\Modules\SiteSeo\Repositories;

use App\Modules\SiteSeo\Models\SiteSeo;
use App\Modules\Cache\Services\SmartCacheService;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SiteSeoRepository extends BaseRepository
{
    public function __construct(SiteSeo $model)
    {
        parent::__construct($model);
    }

    protected function getSearchableFields(): array
    {
        return ['meta_title', 'meta_description', 'meta_keyword', 'og_title', 'twitter_title'];
    }

    protected function getSortableFields(): array
    {
        return ['meta_title', 'meta_author', 'meta_keyword', 'meta_description', 'created_at', 'updated_at'];
    }

    /**
     * Paginate site SEOs.
     */
    public function paginate(Request $request, array $columns = ['*']): LengthAwarePaginator
    {
        $params          = $request->isMethod('post') ? $request->all() : $request->query();
        $combinedRequest = new Request($params);
        $query           = $this->model->newQuery();

        $query = \App\Helpers\QueryBuilderHelper::apply(
            $combinedRequest,
            $query,
            $this->getSearchableFields(),
            $this->getSortableFields()
        );

        return \App\Helpers\QueryBuilderHelper::paginate($combinedRequest, $query, $columns);
    }

    /**
     * Get or create the single site SEO (singleton pattern).
     */
    public function getOrCreate(): Model
    {
        $siteSeo = $this->model->first();

        if (!$siteSeo) {
            $siteSeo = $this->model->create([]);
        }

        return $siteSeo->load('media');
    }

    /**
     * Create or update the single site SEO (singleton pattern).
     */
    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            // Check if a site SEO already exists
            $siteSeo = $this->model->first();

            if ($siteSeo) {
                // Update existing site SEO
                $siteSeo->update($data);
            } else {
                // Create new site SEO
                $siteSeo = $this->model->create($data);
            }

            // Clear cache after update
            $this->clearCache();

            return $siteSeo->load('media');
        });
    }

    /**
     * Update a site SEO.
     */
    public function update(array $data, int $id): Model
    {
        return DB::transaction(function () use ($data, $id) {
            $siteSeo = $this->model->find($id);

            if (!$siteSeo) {
                throw new \Exception('SiteSeo not found');
            }

            $siteSeo->update($data);

            // Clear cache after update
            $this->clearCache();

            return $siteSeo->load('media');
        });
    }

    /**
     * Delete a site SEO.
     */
    public function delete(int $id): bool
    {
        $deleted = parent::delete($id);

        if ($deleted) {
            $this->clearCache();
        }

        return $deleted;
    }

    /**
     * Clear SiteSeo cache.
     */
    protected function clearCache(): void
    {
        try {
            SmartCacheService::forget('static', 'site_seo');
        } catch (\Exception $e) {
            // Silently fail if cache clearing fails
        }
    }
}

