<?php

namespace Tests\Feature;

use App\Models\Colony;
use App\Models\Setting;
use App\Services\ColonyMediaService;
use App\Http\Controllers\ColonyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ColonyMediaServiceTest extends TestCase
{
    public function test_media_upload_keeps_brochure_private_and_stores_gallery_assets(): void
    {
        Storage::fake('public');
        Storage::fake('colony_brochures');
        $files = [
            'cover_image' => UploadedFile::fake()->create('cover.jpg', 10, 'image/jpeg'),
            'master_layout_image' => UploadedFile::fake()->create('layout.jpg', 10, 'image/jpeg'),
            'developer_logo' => UploadedFile::fake()->create('logo.png', 10, 'image/png'),
            'gallery_images' => [UploadedFile::fake()->create('gallery.jpg', 10, 'image/jpeg')],
            'floor_plan_images' => [UploadedFile::fake()->create('floor.jpg', 10, 'image/jpeg')],
            'brochure_file' => UploadedFile::fake()->create('brochure.pdf', 10, 'application/pdf'),
        ];
        $request = Request::create('/', 'POST', [], [], $files);

        $data = app(ColonyMediaService::class)->handleMediaUploads($request, []);

        Storage::disk('public')->assertExists($data['cover_image']);
        Storage::disk('public')->assertExists($data['master_layout_image']);
        Storage::disk('public')->assertExists($data['developer_logo']);
        Storage::disk('public')->assertExists($data['gallery_images'][0]);
        Storage::disk('public')->assertExists($data['floor_plan_images'][0]);
        Storage::disk('colony_brochures')->assertExists($data['brochure_file']);
        Storage::disk('public')->assertMissing($data['brochure_file']);
    }

    public function test_public_brochure_download_is_served_from_private_disk(): void
    {
        Storage::fake('colony_brochures');
        Storage::disk('colony_brochures')->put('colonies/brochures/sample.pdf', 'private-pdf');
        Cache::put(Setting::CACHE_KEY, ['module_colonies_enabled' => '1']);
        $colony = new Colony([
            'user_id' => 12,
            'slug' => 'sample-colony',
            'status' => 'active',
            'is_verified' => true,
            'verification_status' => 'verified',
            'brochure_file' => 'colonies/brochures/sample.pdf',
        ]);

        $response = app(ColonyController::class)->downloadBrochure($colony);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('sample-colony-brochure.pdf', $response->headers->get('content-disposition'));
        Cache::forget(Setting::CACHE_KEY);
    }

    public function test_delete_colony_media_removes_public_images_and_private_brochure(): void
    {
        Storage::fake('public');
        Storage::fake('colony_brochures');

        $publicFiles = [
            'colonies/covers/cover.jpg',
            'colonies/layouts/master.jpg',
            'colonies/logos/logo.png',
            'colonies/gallery/gallery.jpg',
            'colonies/floor_plans/floor.jpg',
        ];
        foreach ($publicFiles as $path) {
            Storage::disk('public')->put($path, 'image');
        }
        Storage::disk('colony_brochures')->put('colonies/brochures/brochure.pdf', 'pdf');
        Storage::disk('public')->put('colonies/brochures/legacy.pdf', 'legacy-pdf');

        $colony = new Colony([
            'cover_image' => $publicFiles[0],
            'master_layout_image' => $publicFiles[1],
            'developer_logo' => $publicFiles[2],
            'gallery_images' => [$publicFiles[3]],
            'floor_plan_images' => [$publicFiles[4]],
            'brochure_file' => 'colonies/brochures/brochure.pdf',
        ]);

        app(ColonyMediaService::class)->deleteColonyMedia($colony);

        foreach ($publicFiles as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        Storage::disk('colony_brochures')->assertMissing('colonies/brochures/brochure.pdf');

        $legacyColony = new Colony(['brochure_file' => 'colonies/brochures/legacy.pdf']);
        app(ColonyMediaService::class)->deleteColonyMedia($legacyColony);
        Storage::disk('public')->assertMissing('colonies/brochures/legacy.pdf');
    }
}
