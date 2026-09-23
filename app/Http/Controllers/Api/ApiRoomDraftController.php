<?php

namespace App\Http\Controllers\Api;

use App\Models\RoomDraft;
use App\Services\RoomDraftService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiRoomDraftController extends BaseApiController
{
    public function __construct(
        protected RoomDraftService $draftService
    ) {}

    public function index(Request $request)
    {
        $drafts = RoomDraft::where('user_id', $request->user()->id)
            ->where('is_published', false)
            ->latest('updated_at')
            ->paginate(max(1, min(50, $request->integer('limit', 15))));

        return $this->sendSuccess($drafts, 'Drafts fetched successfully.');
    }

    public function latest(Request $request)
    {
        $draft = RoomDraft::where('user_id', $request->user()->id)
            ->where('is_published', false)
            ->latest('updated_at')
            ->first();

        return $this->sendSuccess(
            $draft ? $this->summary($draft, true) : null,
            'Latest draft fetched successfully.'
        );
    }

    public function show(Request $request, int $id)
    {
        $draft = $this->draft($request, $id);
        if ($draft->isExpired()) {
            return $this->sendError('This draft has expired.', [], 410);
        }

        return $this->sendSuccess($this->summary($draft, false), 'Draft fetched successfully.');
    }

    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), RoomDraftService::validationRules());
        if ($validator->fails()) {
            return $this->sendError('Validation failed.', $validator->errors(), 422);
        }

        try {
            $draft = $this->draftService->saveDraft($request->user()->id, $request->all());

            return $this->sendSuccess($this->summary($draft, true), 'Draft saved successfully.');
        } catch (\InvalidArgumentException $e) {
            return $this->sendError($e->getMessage(), [], 404);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to save draft: ' . $e->getMessage(), [], 500);
        }
    }

    public function destroy(Request $request, int $id)
    {
        $draft = $this->draft($request, $id);
        $this->draftService->deleteDraft($draft);

        return $this->sendSuccess([], 'Draft deleted successfully.');
    }

    private function draft(Request $request, int $id): RoomDraft
    {
        return RoomDraft::where('user_id', $request->user()->id)->findOrFail($id);
    }

    private function summary(RoomDraft $draft, bool $short): array
    {
        $summary = $this->draftService->formatSummary($draft, !$short);
        if ($short) {
            unset($summary['updated_at']);
        }
        return $summary;
    }
}

