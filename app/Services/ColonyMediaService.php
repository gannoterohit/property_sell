<?php

namespace App\Services;

use App\Models\Colony;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ColonyMediaService
{
    /**
     * Handle colony file uploads for create or update.
     */
    public function handleMediaUploads(Request $request, array $data, ?Colony $existingColony = null): array
    {
        $disk = Storage::disk('public');
        $brochureDisk = Storage::disk('colony_brochures');

        // Cover Image
        if ($request->hasFile('cover_image')) {
            $oldPath = $existingColony?->cover_image;
            try {
                $data['cover_image'] = ImageOptimizer::optimize($request->file('cover_image'), 'colony_cover');
            } catch (\Throwable) {
                $data['cover_image'] = $request->file('cover_image')->store('colonies/covers', 'public');
            }
            $data['cover_image'] = $this->ensureStoredPath($data['cover_image']);
            if ($oldPath && $oldPath !== $data['cover_image']) $disk->delete($oldPath);
        }

        // Master Layout Image (Naksha)
        if ($request->hasFile('master_layout_image')) {
            $oldPath = $existingColony?->master_layout_image;
            try {
                $data['master_layout_image'] = ImageOptimizer::optimize($request->file('master_layout_image'), 'colony_layout');
            } catch (\Throwable) {
                $data['master_layout_image'] = $request->file('master_layout_image')->store('colonies/layouts', 'public');
            }
            $data['master_layout_image'] = $this->ensureStoredPath($data['master_layout_image']);
            if ($oldPath && $oldPath !== $data['master_layout_image']) $disk->delete($oldPath);
        }

        // Developer Logo
        if ($request->hasFile('developer_logo')) {
            $oldPath = $existingColony?->developer_logo;
            try {
                $data['developer_logo'] = ImageOptimizer::optimize($request->file('developer_logo'), 'logo');
            } catch (\Throwable) {
                $data['developer_logo'] = $request->file('developer_logo')->store('colonies/logos', 'public');
            }
            $data['developer_logo'] = $this->ensureStoredPath($data['developer_logo']);
            if ($oldPath && $oldPath !== $data['developer_logo']) $disk->delete($oldPath);
        }

        // Brochure PDF
        if ($request->hasFile('brochure_file')) {
            $newPath = $this->ensureStoredPath($request->file('brochure_file')->store('colonies/brochures', 'colony_brochures'));
            if ($existingColony?->brochure_file) {
                $brochureDisk->delete($existingColony->brochure_file);
                // Compatibility cleanup for brochures uploaded before the private disk.
                $disk->delete($existingColony->brochure_file);
            }
            $data['brochure_file'] = $newPath;
        }

        // Remove only paths already attached to this colony. Request values
        // that do not exactly match stored paths cannot delete arbitrary files.
        $existingGallery = $existingColony?->gallery_images ?? [];
        $removeGallery = array_intersect((array) $request->input('remove_gallery_images', []), $existingGallery);
        foreach ($removeGallery as $path) {
            $disk->delete($path);
        }
        $existingGallery = array_values(array_diff($existingGallery, $removeGallery));

        // Gallery Images (merge with existing or create new)
        if ($request->hasFile('gallery_images')) {
            $newGalleryPaths = [];
            foreach ($request->file('gallery_images') as $file) {
                try {
                    $newGalleryPaths[] = $this->ensureStoredPath(ImageOptimizer::optimize($file, 'colony_cover'));
                } catch (\Throwable) {
                    $newGalleryPaths[] = $this->ensureStoredPath($file->store('colonies/gallery', 'public'));
                }
            }
            $data['gallery_images'] = array_values(array_unique(array_merge($existingGallery, $newGalleryPaths)));
        } elseif ($removeGallery) {
            $data['gallery_images'] = $existingGallery;
        }

        // Floor Plan Images
        $existingFloorPlans = $existingColony?->floor_plan_images ?? [];
        $removeFloorPlans = array_intersect((array) $request->input('remove_floor_plan_images', []), $existingFloorPlans);
        foreach ($removeFloorPlans as $path) {
            $disk->delete($path);
        }
        $existingFloorPlans = array_values(array_diff($existingFloorPlans, $removeFloorPlans));

        if ($request->hasFile('floor_plan_images')) {
            $newFloorPlanPaths = [];
            foreach ($request->file('floor_plan_images') as $file) {
                try {
                    $newFloorPlanPaths[] = $this->ensureStoredPath(ImageOptimizer::optimize($file, 'colony_layout'));
                } catch (\Throwable) {
                    $newFloorPlanPaths[] = $this->ensureStoredPath($file->store('colonies/floor_plans', 'public'));
                }
            }
            $data['floor_plan_images'] = array_values(array_unique(array_merge($existingFloorPlans, $newFloorPlanPaths)));
        } elseif ($removeFloorPlans) {
            $data['floor_plan_images'] = $existingFloorPlans;
        }

        return $data;
    }

    /**
     * Delete all media assets belonging to a colony.
     */
    public function deleteColonyMedia(Colony $colony): void
    {
        $disk = Storage::disk('public');

        $brochureDisk = Storage::disk('colony_brochures');
        if ($colony->brochure_file) {
            $brochureDisk->delete($colony->brochure_file);
            // Compatibility cleanup for pre-private-disk brochure uploads.
            $disk->delete($colony->brochure_file);
        }

        $singleFiles = [
            $colony->cover_image,
            $colony->master_layout_image,
            $colony->developer_logo,
        ];

        foreach (array_filter($singleFiles) as $path) {
            if ($disk->exists($path)) {
                $disk->delete($path);
            }
        }

        if (!empty($colony->gallery_images) && is_array($colony->gallery_images)) {
            foreach ($colony->gallery_images as $path) {
                if ($disk->exists($path)) {
                    $disk->delete($path);
                }
            }
        }

        if (!empty($colony->floor_plan_images) && is_array($colony->floor_plan_images)) {
            foreach ($colony->floor_plan_images as $path) {
                if ($disk->exists($path)) {
                    $disk->delete($path);
                }
            }
        }
    }

    private function ensureStoredPath(mixed $path): string
    {
        if (!is_string($path) || $path === '') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'media' => 'The uploaded file could not be stored. Please try again.',
            ]);
        }

        return $path;
    }
}
