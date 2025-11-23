<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class FacilityController extends Controller
{
    public function index(): JsonResponse
    {
        $facilities = Facility::where('status', 'active')
            ->withCount('gallery')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $facilities
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'nullable|array',
            'features' => 'nullable|array',
            'open_hours' => 'nullable|array',
            'status' => 'sometimes|in:active,inactive,maintenance'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $facility = Facility::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Facility created successfully',
            'data' => $facility
        ], 201);
    }

    public function show(Facility $facility): JsonResponse
    {
        $facility->load('gallery');
        
        return response()->json([
            'success' => true,
            'data' => $facility
        ]);
    }

    public function update(Request $request, Facility $facility): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'images' => 'nullable|array',
            'features' => 'nullable|array',
            'open_hours' => 'nullable|array',
            'status' => 'sometimes|in:active,inactive,maintenance'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $facility->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Facility updated successfully',
            'data' => $facility
        ]);
    }

    public function destroy(Facility $facility): JsonResponse
    {
        $facility->delete();

        return response()->json([
            'success' => true,
            'message' => 'Facility deleted successfully'
        ]);
    }
}
