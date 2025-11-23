<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class TournamentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Tournament::withCount('registrations');

        if ($request->has('sport_type')) {
            $query->where('sport_type', $request->sport_type);
        }

        if ($request->has('upcoming')) {
            $query->where('start_date', '>=', now());
        }

        $tournaments = $query->orderBy('start_date', 'asc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $tournaments
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'sport_type' => 'required|string|max:255',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'rules' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
            'image' => 'nullable|string',
            'slots' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $tournament = Tournament::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tournament created successfully',
            'data' => $tournament
        ], 201);
    }

    public function show(Tournament $tournament): JsonResponse
    {
        $tournament->loadCount('registrations');
        $tournament->load('registrations.user');
        
        return response()->json([
            'success' => true,
            'data' => $tournament
        ]);
    }

    public function update(Request $request, Tournament $tournament): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'sport_type' => 'sometimes|string|max:255',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'rules' => 'nullable|string',
            'fee' => 'nullable|numeric|min:0',
            'image' => 'nullable|string',
            'slots' => 'sometimes|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $tournament->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tournament updated successfully',
            'data' => $tournament
        ]);
    }

    public function destroy(Tournament $tournament): JsonResponse
    {
        if ($tournament->registrations()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete tournament with existing registrations'
            ], 422);
        }

        $tournament->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tournament deleted successfully'
        ]);
    }
}
