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

        // Cover Image
        if ($request->hasFile('cover_image')) {
            if ($existingColony?->cover_image && $disk->exists($existingColony->cover_image)) {
                $disk->delete($existingColony->cover_image);
            }
            try {
                $data['cover_image'] = ImageOptimizer::optimize($request->file('cover_image'), 'colony_cover');
            } catch (\Throwable) {
                $data['cover_image'] = $request->file('cover_image')->store('colonies/covers', 'public');
            }
        }

        // Master Layout Image (Naksha)
        if ($request->hasFile('master_layout_image')) {
            if ($existingColony?->master_layout_image && $disk->exists($existingColony->master_layout_image)) {
                $disk->delete($existingColony->master_layout_image);
            }
            try {
                $data['master_layout_image'] = ImageOptimizer::optimize($request->file('master_layout_image'), 'colony_layout');
            } catch (\Throwable) {
                $data['master_layout_image'] = $request->file('master_layout_image')->store('colonies/layouts', 'public');
            }
        }

        // Developer Logo
        if ($request->hasFile('developer_logo')) {
            if ($existingColony?->developer_logo && $disk->exists($existingColony->developer_logo)) {
                $disk->delete($existingColony->developer_logo);
            }
            try {
                $data['developer_logo'] = ImageOptimizer::optimize($request->file('developer_logo'), 'logo');
            } catch (\Throwable) {
                $data['developer_logo'] = $request->file('developer_logo')->store('colonies/logos', 'public');
            }
        }

        // Brochure PDF
        if ($request->hasFile('brochure_file')) {
            if ($existingColony?->brochure_file && $disk->exists($existingColony->brochure_file)) {
                $disk->delete($existingColony->brochure_file);
            }
            $data['brochure_file'] = $request->file('brochure_file')->store('colonies/brochures', 'public');
        }

        // Gallery Images (merge with existing or create new)
        if ($request->hasFile('gallery_images')) {
            $newGalleryPaths = [];
            foreach ($request->file('gallery_images') as $file) {
                try {
                    $newGalleryPaths[] = ImageOptimizer::optimize($file, 'colony_cover');
                } catch (\Throwable) {
                    $newGalleryPaths[] = $file->store('colonies/gallery', 'public');
                }
            }
            $existingGallery = $existingColony?->gallery_images ?? [];
            $data['gallery_images'] = array_values(array_unique(array_merge($existingGallery, $newGalleryPaths)));
        }

        // Floor Plan Images
        if ($request->hasFile('floor_plan_images')) {
            $newFloorPlanPaths = [];
            foreach ($request->file('floor_plan_images') as $file) {
                try {
                    $newFloorPlanPaths[] = ImageOptimizer::optimize($file, 'colony_layout');
                } catch (\Throwable) {
                    $newFloorPlanPaths[] = $file->store('colonies/floor_plans', 'public');
                }
            }
            $existingFloorPlans = $existingColony?->floor_plan_images ?? [];
            $data['floor_plan_images'] = array_values(array_unique(array_merge($existingFloorPlans, $newFloorPlanPaths)));
        }

        return $data;
    }

    /**
     * Delete all media assets belonging to a colony.
     */
    public function deleteColonyMedia(Colony $colony): void
    {
        $disk = Storage::disk('public');

        $singleFiles = [
            $colony->cover_image,
            $colony->master_layout_image,
            $colony->developer_logo,
            $colony->brochure_file,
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
}
