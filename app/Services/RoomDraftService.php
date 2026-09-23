<?php

namespace App\Services;

use App\Models\RoomDraft;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RoomDraftService
{
    /**
     * Common validation rules for saving a draft.
     */
    public static function validationRules(): array
    {
        return [
            'draft_id'   => ['nullable', 'integer'],
            'step'       => ['required', 'integer', 'min:1', 'max:6'],
            'data'       => ['required', 'array'],
            'title'      => ['nullable', 'string', 'max:255'],
            'photos'     => ['nullable', 'array', 'max:5'],
            'photos.*'   => ['string', 'not_regex:/\.\./', 'regex:/^room_photo\/[A-Za-z0-9._-]+(?:\/[A-Za-z0-9._-]+)*$/'],
            'video_path' => ['nullable', 'string', 'not_regex:/\.\./', 'regex:/^rooms\/videos\/[A-Za-z0-9._-]+(?:\/[A-Za-z0-9._-]+)*$/'],
            'video_url'  => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * Save or update a room draft for the given user.
     */
    public function saveDraft(int $userId, array $attributes): RoomDraft
    {
        $draftId = $attributes['draft_id'] ?? null;
        $payload = $attributes['data'] ?? [];

        $draft = null;
        if (!empty($draftId)) {
            $draft = RoomDraft::where('id', $draftId)
                ->where('user_id', $userId)
                ->first();

            if (!$draft) {
                throw new \InvalidArgumentException('Draft not found.');
            }
        }

        return DB::transaction(function () use ($draft, $userId, $attributes, $payload) {
            if (!$draft) {
                return RoomDraft::create([
                    'user_id'       => $userId,
                    'title'         => $attributes['title'] ?? ($payload['title'] ?? null),
                    'step'          => (int) ($attributes['step'] ?? 1),
                    'data'          => $payload,
                    'photos'        => $attributes['photos'] ?? [],
                    'video_path'    => $attributes['video_path'] ?? null,
                    'video_url'     => $attributes['video_url'] ?? null,
                    'is_published'  => false,
                    'last_saved_at' => now(),
                    'expires_at'    => now()->addDays(30),
                ]);
            }

            $existingPhotos = $draft->photos ?? [];
            $newPhotos = $attributes['photos'] ?? $existingPhotos;
            $mergedPhotos = is_array($newPhotos)
                ? array_values(array_unique(array_merge($existingPhotos, $newPhotos)))
                : $existingPhotos;

            $draft->fill([
                'title'      => $attributes['title'] ?? ($payload['title'] ?? $draft->title),
                'step'       => max((int) $draft->step, (int) ($attributes['step'] ?? 1)),
                'data'       => array_merge($draft->data ?? [], $payload),
                'photos'     => $mergedPhotos,
                'video_path' => $attributes['video_path'] ?? $draft->video_path,
                'video_url'  => $attributes['video_url'] ?? $draft->video_url,
            ])->save();

            $draft->touchSaved();

            return $draft;
        });
    }

    /**
     * Find a user's draft by ID.
     */
    public function findUserDraft(int $userId, int $draftId): ?RoomDraft
    {
        return RoomDraft::where('user_id', $userId)
            ->where('id', $draftId)
            ->first();
    }

    /**
     * Delete a draft and all associated files from storage.
     */
    public function deleteDraft(RoomDraft $draft): void
    {
        $disk = Storage::disk('public');

        if (!empty($draft->photos) && is_array($draft->photos)) {
            foreach ($draft->photos as $photo) {
                if ($disk->exists($photo)) {
                    $disk->delete($photo);
                }
            }
        }

        if (!empty($draft->video_path) && $disk->exists($draft->video_path)) {
            $disk->delete($draft->video_path);
        }

        $draft->delete();
    }

    /**
     * Format draft for response array.
     */
    public function formatSummary(RoomDraft $draft, bool $includeDetails = true): array
    {
        $summary = [
            'id'            => $draft->id,
            'title'         => $draft->displayTitle(),
            'step'          => $draft->step,
            'step_name'     => RoomDraft::STEP_NAMES[$draft->step] ?? 'Step ' . $draft->step,
            'progress'      => $draft->progressPercent(),
            'last_saved_at' => $draft->last_saved_at?->toIso8601String(),
            'photos_count'  => count($draft->photos ?? []),
            'updated_at'    => $draft->updated_at?->toIso8601String(),
        ];

        if ($includeDetails) {
            $summary['data'] = $draft->data;
            $summary['photos'] = $draft->photos ?? [];
            $summary['video_path'] = $draft->video_path;
            $summary['video_url'] = $draft->video_url;
        }

        return $summary;
    }
}
