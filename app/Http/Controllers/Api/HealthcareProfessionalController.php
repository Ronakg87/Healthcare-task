<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HealthcareProfessional;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class HealthcareProfessionalController extends Controller
{
    /**
     * List all available healthcare professionals
     */
    public function index(Request $request): JsonResponse
    {
        $query = HealthcareProfessional::active();

        // Filter by specialty if provided
        if ($request->has('specialty') && $request->specialty) {
            $query->bySpecialty($request->specialty);
        }

        // Search by name if provided
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $healthcareProfessionals = $query->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'healthcare_professionals' => $healthcareProfessionals->map(function ($professional) {
                    return [
                        'id' => $professional->id,
                        'name' => $professional->name,
                        'specialty' => $professional->specialty,
                        'email' => $professional->email,
                        'phone' => $professional->phone,
                    ];
                })
            ]
        ]);
    }

    /**
     * Get a specific healthcare professional
     */
    public function show(string $id): JsonResponse
    {
        $healthcareProfessional = HealthcareProfessional::active()->find($id);

        if (!$healthcareProfessional) {
            return response()->json([
                'success' => false,
                'message' => 'Healthcare professional not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'healthcare_professional' => [
                    'id' => $healthcareProfessional->id,
                    'name' => $healthcareProfessional->name,
                    'specialty' => $healthcareProfessional->specialty,
                    'email' => $healthcareProfessional->email,
                    'phone' => $healthcareProfessional->phone,
                ]
            ]
        ]);
    }

    /**
     * Get available time slots for a healthcare professional
     */
    public function availableSlots(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date|after_or_equal:' . now()->setTimezone('Asia/Kolkata')->format('Y-m-d'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $healthcareProfessional = HealthcareProfessional::active()->find($id);

        if (!$healthcareProfessional) {
            return response()->json([
                'success' => false,
                'message' => 'Healthcare professional not found'
            ], 404);
        }

        $date = $request->date;
        $startTime = \Carbon\Carbon::parse($date)->setTimezone('Asia/Kolkata')->startOfDay()->addHours(9); // 9 AM IST
        $endTime = \Carbon\Carbon::parse($date)->setTimezone('Asia/Kolkata')->startOfDay()->addHours(17); // 5 PM IST

        $availableSlots = [];
        $currentTime = $startTime->copy();

        while ($currentTime->lt($endTime)) {
            $slotEnd = $currentTime->copy()->addHour();
            
            // Check if this slot is available
            $isBooked = $healthcareProfessional->appointments()
                ->where('status', 'booked')
                ->where(function ($query) use ($currentTime, $slotEnd) {
                    $query->whereBetween('appointment_start_time', [$currentTime, $slotEnd->subSecond()])
                          ->orWhereBetween('appointment_end_time', [$currentTime->addSecond(), $slotEnd])
                          ->orWhere(function ($q) use ($currentTime, $slotEnd) {
                              $q->where('appointment_start_time', '<=', $currentTime)
                                ->where('appointment_end_time', '>=', $slotEnd);
                          });
                })
                ->exists();

            if (!$isBooked) {
                $availableSlots[] = [
                    'start_time' => $currentTime->format('Y-m-d H:i:s'),
                    'end_time' => $slotEnd->format('Y-m-d H:i:s'),
                    'formatted_time' => $currentTime->format('g:i A') . ' - ' . $slotEnd->format('g:i A'),
                ];
            }

            $currentTime->addHour();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'healthcare_professional' => [
                    'id' => $healthcareProfessional->id,
                    'name' => $healthcareProfessional->name,
                    'specialty' => $healthcareProfessional->specialty,
                ],
                'date' => $date,
                'available_slots' => $availableSlots
            ]
        ]);
    }
}
