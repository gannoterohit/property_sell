<?php

namespace App\Http\Controllers;

use App\Models\RoomDraft;
use App\Services\RoomDraftService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BrokerRoomDraftController extends Controller
{
    public function __construct(
        protected RoomDraftService $draftService
    ) {}

    public function index()
    {
        $drafts = RoomDraft::where('user_id', Auth::id())
            ->where('is_published', false)
            ->orderByDesc('updated_at')
            ->paginate(12);

        return view('broker.rooms.drafts', compact('drafts'));
    }

    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), RoomDraftService::validationRules());

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $draft = $this->draftService->saveDraft(Auth::id(), $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Draft saved successfully',
                'draft'   => [
                    'id'            => $draft->id,
                    'title'         => $draft->displayTitle(),
                    'step'          => $draft->step,
                    'step_name'     => RoomDraft::STEP_NAMES[$draft->step] ?? 'Step ' . $draft->step,
                    'progress'      => $draft->progressPercent(),
                    'last_saved_at' => $draft->last_saved_at?->toIso8601String(),
                    'photos_count'  => count($draft->photos ?? []),
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save draft: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function load($id)
    {
        $draft = $this->draftService->findUserDraft(Auth::id(), (int) $id);

        if (!$draft) {
            abort(404);
        }

        if ($draft->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'This draft has expired.',
            ], 410);
        }

        return response()->json([
            'success' => true,
            'draft'   => [
                'id'            => $draft->id,
                'title'         => $draft->displayTitle(),
                'step'          => $draft->step,
                'step_name'     => RoomDraft::STEP_NAMES[$draft->step] ?? '',
                'data'          => $draft->data,
                'photos'        => $draft->photos ?? [],
                'video_path'    => $draft->video_path,
                'video_url'     => $draft->video_url,
                'last_saved_at' => $draft->last_saved_at?->toIso8601String(),
            ],
        ]);
    }

    public function destroy($id)
    {
        $draft = $this->draftService->findUserDraft(Auth::id(), (int) $id);

        if (!$draft) {
            abort(404);
        }

        $this->draftService->deleteDraft($draft);

        return response()->json([
            'success' => true,
            'message' => 'Draft deleted successfully',
        ]);
    }

    public function latest()
    {
        $draft = RoomDraft::where('user_id', Auth::id())
            ->where('is_published', false)
            ->orderByDesc('updated_at')
            ->first();

        if (!$draft) {
            return response()->json(['success' => true, 'draft' => null]);
        }

        return response()->json([
            'success' => true,
            'draft'   => [
                'id'            => $draft->id,
                'title'         => $draft->displayTitle(),
                'step'          => $draft->step,
                'step_name'     => RoomDraft::STEP_NAMES[$draft->step] ?? '',
                'progress'      => $draft->progressPercent(),
                'last_saved_at' => $draft->last_saved_at?->toIso8601String(),
                'updated_at'    => $draft->updated_at->toIso8601String(),
            ],
        ]);
    }
}

