<?php

namespace App\Modules\SiteSeo\Http\Controllers;

use App\Helpers\QueryBuilderHelper;
use App\Http\Controllers\Controller;
use App\Modules\SiteSeo\Http\Requests\SiteSeoStoreRequest;
use App\Modules\SiteSeo\Http\Requests\SiteSeoUpdateRequest;
use App\Modules\SiteSeo\Models\SiteSeo;
use App\Modules\SiteSeo\Repositories\SiteSeoRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SiteSeoController extends Controller
{
    public function __construct(
        private readonly SiteSeoRepository $siteseoRepository
    ) {}

    /**
     * Display a listing of siteseos.
     */
    public function index(Request $request): Response
    {
        $siteseos = $this->siteseoRepository->paginate($request);

        return Inertia::render('siteseo/index', [
            'siteseos' => $siteseos,
            'filters' => QueryBuilderHelper::filters($request),
        ]);
    }

    /**
     * Show the form for creating a new siteseo.
     * If one already exists, redirect to edit.
     */
    public function create(): Response|RedirectResponse
    {
        $existing = $this->siteseoRepository->getOrCreate();

        // If site SEO already exists, redirect to edit
        if ($existing && $existing->id) {
            return redirect()->route('site-seo.edit', $existing->id);
        }

        return Inertia::render('siteseo/create');
    }

    /**
     * Store a newly created siteseo in storage.
     */
    public function store(SiteSeoStoreRequest $request): RedirectResponse
    {
        try {
            $payload = $this->filterPayload($request->validated());
            $siteSeo = $this->siteseoRepository->create($payload);
            $this->syncMedia($siteSeo, $request);

            return success_route('site-seo.index', 'SiteSeo created successfully.');
        } catch (\Exception $e) {
            return error_route('site-seo.index', 'Failed to create siteseo: '.$e->getMessage());
        }
    }

    /**
     * Display the specified siteseo.
     * Uses singleton pattern - shows the single site SEO.
     */
    public function show(int $id): Response
    {
        // Always get or create the single site SEO (singleton pattern)
        $siteseo = $this->siteseoRepository->getOrCreate();

        if (! $siteseo) {
            error_response('SiteSeo not found', 404);
        }

        return Inertia::render('siteseo/show', [
            'siteseo' => $siteseo,
        ]);
    }

    /**
     * Show the form for editing the specified siteseo.
     * Always gets or creates the single site SEO (singleton pattern).
     */
    public function edit(int $id): Response
    {
        // Always get or create the single site SEO (ignore the ID parameter for singleton)
        $siteseo = $this->siteseoRepository->getOrCreate();

        if (! $siteseo) {
            error_response('SiteSeo not found', 404);
        }

        return Inertia::render('siteseo/edit', [
            'siteseo' => $siteseo,
        ]);
    }

    /**
     * Update the specified siteseo in storage.
     * Uses singleton pattern - updates the single site SEO regardless of ID.
     */
    public function update(SiteSeoUpdateRequest $request, int $id): RedirectResponse
    {
        try {
            // Get the single site SEO (singleton pattern)
            $siteseo = $this->siteseoRepository->getOrCreate();

            // Update using the singleton's ID with validated data
            $payload = $this->filterPayload($request->validated());
            $siteSeo = $this->siteseoRepository->update($payload, $siteseo->id);
            $this->syncMedia($siteSeo, $request);

            return redirect()->route('site-seo.edit', $siteseo->id)
                ->with('success', 'SiteSeo updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Failed to update siteseo: '.$e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified siteseo from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->siteseoRepository->delete($id);

            return success_route('site-seo.index', 'SiteSeo deleted successfully.');
        } catch (\Exception $e) {
            return error_route('site-seo.index', 'Failed to delete siteseo: '.$e->getMessage());
        }
    }

    /**
     * Remove file uploads from payload before repository persistence.
     */
    protected function filterPayload(array $data): array
    {
        foreach (['og_image', 'twitter_image', 'favicon', 'apple_touch_icon', 'manifest_icon'] as $field) {
            unset($data[$field]);
        }

        return $data;
    }

    /**
     * Sync uploaded media files.
     */
    protected function syncMedia(SiteSeo $siteSeo, Request $request): void
    {
        $collections = [
            'og_image' => 'og_image',
            'twitter_image' => 'twitter_image',
            'favicon' => 'favicon',
            'apple_touch_icon' => 'apple_touch_icon',
            'manifest_icon' => 'manifest_icon',
        ];

        foreach ($collections as $field => $collection) {
            if ($request->hasFile($field)) {
                $siteSeo->clearMediaCollection($collection);
                $siteSeo->addMediaFromRequest($field)
                    ->usingName(str_replace('_', ' ', ucfirst($collection)))
                    ->toMediaCollection($collection);
            }
        }
    }
}

