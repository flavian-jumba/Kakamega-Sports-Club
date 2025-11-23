<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class TrainerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Trainer::withCount('sessions');

        if ($request->has('sport_type')) {
            $query->where('sport_type', $request->sport_type);
        }

        $trainers = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $trainers
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'sport_type' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'phone' => 'required|string|max:20',
            'image' => 'nullable|string',
            'experience_years' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $trainer = Trainer::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Trainer created successfully',
            'data' => $trainer
        ], 201);
    }

    public function show(Trainer $trainer): JsonResponse
    {
        $trainer->load('sessions');
        
        return response()->json([
            'success' => true,
            'data' => $trainer
        ]);
    }

    public function update(Request $request, Trainer $trainer): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'sport_type' => 'sometimes|string|max:255',
            'bio' => 'nullable|string',
            'phone' => 'sometimes|string|max:20',
            'image' => 'nullable|string',
            'experience_years' => 'sometimes|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $trainer->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Trainer updated successfully',
            'data' => $trainer
        ]);
    }

    public function destroy(Trainer $trainer): JsonResponse
    {
        if ($trainer->sessions()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete trainer with active sessions'
            ], 422);
        }

        $trainer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Trainer deleted successfully'
        ]);
    }
}
