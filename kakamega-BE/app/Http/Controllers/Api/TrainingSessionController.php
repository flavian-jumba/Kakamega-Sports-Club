<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrainingSession;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class TrainingSessionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = TrainingSession::with('trainer')->withCount('bookings');

        if ($request->has('sport_type')) {
            $query->where('sport_type', $request->sport_type);
        }

        if ($request->has('trainer_id')) {
            $query->where('trainer_id', $request->trainer_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $sessions = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $sessions
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sport_type' => 'required|string|max:255',
            'trainer_id' => 'required|exists:trainers,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'schedule' => 'nullable|array',
            'status' => 'sometimes|in:active,inactive,full'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $session = TrainingSession::create($validator->validated());
        $session->load('trainer');

        return response()->json([
            'success' => true,
            'message' => 'Training session created successfully',
            'data' => $session
        ], 201);
    }

    public function show(TrainingSession $trainingSession): JsonResponse
    {
        $trainingSession->load(['trainer', 'bookings.user']);
        
        return response()->json([
            'success' => true,
            'data' => $trainingSession
        ]);
    }

    public function update(Request $request, TrainingSession $trainingSession): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sport_type' => 'sometimes|string|max:255',
            'trainer_id' => 'sometimes|exists:trainers,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'duration' => 'sometimes|integer|min:1',
            'schedule' => 'nullable|array',
            'status' => 'sometimes|in:active,inactive,full'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $trainingSession->update($validator->validated());
        $trainingSession->load('trainer');

        return response()->json([
            'success' => true,
            'message' => 'Training session updated successfully',
            'data' => $trainingSession
        ]);
    }

    public function destroy(TrainingSession $trainingSession): JsonResponse
    {
        if ($trainingSession->bookings()->where('status', 'confirmed')->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete training session with confirmed bookings'
            ], 422);
        }

        $trainingSession->delete();

        return response()->json([
            'success' => true,
            'message' => 'Training session deleted successfully'
        ]);
    }
}
