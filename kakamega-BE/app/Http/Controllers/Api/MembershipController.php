<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class MembershipController extends Controller
{
    public function index(): JsonResponse
    {
        $memberships = Membership::where('status', 'active')
            ->withCount('users')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $memberships
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'benefits' => 'required|array',
            'status' => 'sometimes|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $membership = Membership::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Membership created successfully',
            'data' => $membership
        ], 201);
    }

    public function show(Membership $membership): JsonResponse
    {
        $membership->loadCount('users');
        
        return response()->json([
            'success' => true,
            'data' => $membership
        ]);
    }

    public function update(Request $request, Membership $membership): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'benefits' => 'sometimes|array',
            'status' => 'sometimes|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $membership->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Membership updated successfully',
            'data' => $membership
        ]);
    }

    public function destroy(Membership $membership): JsonResponse
    {
        if ($membership->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete membership with active users'
            ], 422);
        }

        $membership->delete();

        return response()->json([
            'success' => true,
            'message' => 'Membership deleted successfully'
        ]);
    }
}
