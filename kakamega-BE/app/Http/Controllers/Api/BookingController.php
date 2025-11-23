<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with(['user', 'trainingSession', 'event', 'tournament']);

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'training_session_id' => 'nullable|exists:training_sessions,id',
            'event_id' => 'nullable|exists:events,id',
            'tournament_id' => 'nullable|exists:tournaments,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'payment_status' => 'sometimes|in:pending,paid,failed',
            'payment_reference' => 'nullable|string',
            'status' => 'sometimes|in:pending,confirmed,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        // Validate that only one booking type is specified
        $bookingTypes = array_filter([
            $data['training_session_id'] ?? null,
            $data['event_id'] ?? null,
            $data['tournament_id'] ?? null
        ]);

        if (count($bookingTypes) !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'You must specify exactly one booking type (training session, event, or tournament)'
            ], 422);
        }

        // Check capacity for events
        if (isset($data['event_id'])) {
            $event = \App\Models\Event::find($data['event_id']);
            if ($event->registrations()->count() >= $event->capacity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event is at full capacity'
                ], 422);
            }
        }

        // Check slots for tournaments
        if (isset($data['tournament_id'])) {
            $tournament = \App\Models\Tournament::find($data['tournament_id']);
            if ($tournament->registrations()->count() >= $tournament->slots) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tournament is at full capacity'
                ], 422);
            }
        }

        $booking = Booking::create($data);
        $booking->load(['user', 'trainingSession', 'event', 'tournament']);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data' => $booking
        ], 201);
    }

    public function show(Booking $booking): JsonResponse
    {
        $booking->load(['user', 'trainingSession', 'event', 'tournament']);
        
        return response()->json([
            'success' => true,
            'data' => $booking
        ]);
    }

    public function update(Request $request, Booking $booking): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'date' => 'sometimes|date',
            'time' => 'sometimes|date_format:H:i',
            'payment_status' => 'sometimes|in:pending,paid,failed',
            'payment_reference' => 'nullable|string',
            'status' => 'sometimes|in:pending,confirmed,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $booking->update($validator->validated());
        $booking->load(['user', 'trainingSession', 'event', 'tournament']);

        return response()->json([
            'success' => true,
            'message' => 'Booking updated successfully',
            'data' => $booking
        ]);
    }

    public function destroy(Booking $booking): JsonResponse
    {
        if ($booking->payment_status === 'paid' && $booking->status === 'confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete a confirmed paid booking. Please cancel it instead.'
            ], 422);
        }

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking deleted successfully'
        ]);
    }

    public function cancel(Booking $booking): JsonResponse
    {
        if ($booking->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is already cancelled'
            ], 422);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
            'data' => $booking
        ]);
    }
}
