<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class GalleryItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = GalleryItem::with('facility');

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('facility_id')) {
            $query->where('facility_id', $request->facility_id);
        }

        $items = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $items
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'image' => 'required|string',
            'facility_id' => 'nullable|exists:facilities,id',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $item = GalleryItem::create($validator->validated());
        $item->load('facility');

        return response()->json([
            'success' => true,
            'message' => 'Gallery item created successfully',
            'data' => $item
        ], 201);
    }

    public function show(GalleryItem $galleryItem): JsonResponse
    {
        $galleryItem->load('facility');
        
        return response()->json([
            'success' => true,
            'data' => $galleryItem
        ]);
    }

    public function update(Request $request, GalleryItem $galleryItem): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'category' => 'sometimes|string|max:255',
            'image' => 'sometimes|string',
            'facility_id' => 'nullable|exists:facilities,id',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $galleryItem->update($validator->validated());
        $galleryItem->load('facility');

        return response()->json([
            'success' => true,
            'message' => 'Gallery item updated successfully',
            'data' => $galleryItem
        ]);
    }

    public function destroy(GalleryItem $galleryItem): JsonResponse
    {
        $galleryItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Gallery item deleted successfully'
        ]);
    }
}
