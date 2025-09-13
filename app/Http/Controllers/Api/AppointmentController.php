<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\HealthcareProfessional;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * List all appointments for the authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->appointments()->with('healthcareProfessional');

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->withStatus($request->status);
        }

        // Filter by date range if provided
        if ($request->has('start_date') && $request->start_date) {
            $query->where('appointment_start_time', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('appointment_start_time', '<=', $request->end_date);
        }

        $appointments = $query->orderBy('appointment_start_time', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => [
                'appointments' => $appointments->map(function ($appointment) {
                    return [
                        'id' => $appointment->id,
                        'healthcare_professional' => [
                            'id' => $appointment->healthcareProfessional->id,
                            'name' => $appointment->healthcareProfessional->name,
                            'specialty' => $appointment->healthcareProfessional->specialty,
                        ],
                        'appointment_start_time' => $appointment->appointment_start_time->format('Y-m-d H:i:s'),
                        'appointment_end_time' => $appointment->appointment_end_time->format('Y-m-d H:i:s'),
                        'status' => $appointment->status,
                        'notes' => $appointment->notes,
                        'can_be_cancelled' => $appointment->canBeCancelled(),
                        'created_at' => $appointment->created_at->format('Y-m-d H:i:s'),
                    ];
                })
            ]
        ]);
    }

    /**
     * Book a new appointment
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'healthcare_professional_id' => 'required|exists:healthcare_professionals,id',
            'appointment_start_time' => 'required|date|after:' . now()->setTimezone('Asia/Kolkata'),
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $healthcareProfessional = HealthcareProfessional::active()->find($request->healthcare_professional_id);

        if (!$healthcareProfessional) {
            return response()->json([
                'success' => false,
                'message' => 'Healthcare professional not found or inactive'
            ], 404);
        }

        $appointmentStartTime = Carbon::parse($request->appointment_start_time)->setTimezone('Asia/Kolkata');
        $appointmentEndTime = $appointmentStartTime->copy()->addHour();

        // Check if the appointment time is during business hours (9 AM - 5 PM IST)
        if ($appointmentStartTime->hour < 9 || $appointmentStartTime->hour >= 17) {
            return response()->json([
                'success' => false,
                'message' => 'Appointments can only be booked between 9 AM and 5 PM'
            ], 422);
        }

        // Check if the healthcare professional is available at this time
        $isBooked = $healthcareProfessional->appointments()
            ->where('status', 'booked')
            ->where(function ($query) use ($appointmentStartTime, $appointmentEndTime) {
                $query->whereBetween('appointment_start_time', [$appointmentStartTime, $appointmentEndTime->subSecond()])
                      ->orWhereBetween('appointment_end_time', [$appointmentStartTime->addSecond(), $appointmentEndTime])
                      ->orWhere(function ($q) use ($appointmentStartTime, $appointmentEndTime) {
                          $q->where('appointment_start_time', '<=', $appointmentStartTime)
                            ->where('appointment_end_time', '>=', $appointmentEndTime);
                      });
            })
            ->exists();

        if ($isBooked) {
            return response()->json([
                'success' => false,
                'message' => 'The healthcare professional is not available at this time'
            ], 422);
        }

        $appointment = Appointment::create([
            'user_id' => $request->user()->id,
            'healthcare_professional_id' => $request->healthcare_professional_id,
            'appointment_start_time' => $appointmentStartTime,
            'appointment_end_time' => $appointmentEndTime,
            'notes' => $request->notes,
            'status' => Appointment::STATUS_BOOKED,
        ]);

        $appointment->load('healthcareProfessional');

        return response()->json([
            'success' => true,
            'message' => 'Appointment booked successfully',
            'data' => [
                'appointment' => [
                    'id' => $appointment->id,
                    'healthcare_professional' => [
                        'id' => $appointment->healthcareProfessional->id,
                        'name' => $appointment->healthcareProfessional->name,
                        'specialty' => $appointment->healthcareProfessional->specialty,
                    ],
                    'appointment_start_time' => $appointment->appointment_start_time->format('Y-m-d H:i:s'),
                    'appointment_end_time' => $appointment->appointment_end_time->format('Y-m-d H:i:s'),
                    'status' => $appointment->status,
                    'notes' => $appointment->notes,
                    'can_be_cancelled' => $appointment->canBeCancelled(),
                ]
            ]
        ], 201);
    }

    /**
     * Get a specific appointment
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $appointment = $request->user()->appointments()->with('healthcareProfessional')->find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'appointment' => [
                    'id' => $appointment->id,
                    'healthcare_professional' => [
                        'id' => $appointment->healthcareProfessional->id,
                        'name' => $appointment->healthcareProfessional->name,
                        'specialty' => $appointment->healthcareProfessional->specialty,
                    ],
                    'appointment_start_time' => $appointment->appointment_start_time->format('Y-m-d H:i:s'),
                    'appointment_end_time' => $appointment->appointment_end_time->format('Y-m-d H:i:s'),
                    'status' => $appointment->status,
                    'notes' => $appointment->notes,
                    'can_be_cancelled' => $appointment->canBeCancelled(),
                    'created_at' => $appointment->created_at->format('Y-m-d H:i:s'),
                ]
            ]
        ]);
    }

    /**
     * Cancel an appointment
     */
    public function cancel(Request $request, string $id): JsonResponse
    {
        $appointment = $request->user()->appointments()->find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }

        if ($appointment->isCancelled()) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment is already cancelled'
            ], 422);
        }

        if ($appointment->isCompleted()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel a completed appointment'
            ], 422);
        }

        if (!$appointment->canBeCancelled()) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment cannot be cancelled within 24 hours of the appointment time'
            ], 422);
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment cancelled successfully',
            'data' => [
                'appointment' => [
                    'id' => $appointment->id,
                    'status' => $appointment->status,
                    'cancelled_at' => $appointment->updated_at->format('Y-m-d H:i:s'),
                ]
            ]
        ]);
    }

    /**
     * Mark an appointment as completed (optional feature)
     */
    public function complete(Request $request, string $id): JsonResponse
    {
        $appointment = $request->user()->appointments()->find($id);

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment not found'
            ], 404);
        }

        if ($appointment->isCompleted()) {
            return response()->json([
                'success' => false,
                'message' => 'Appointment is already completed'
            ], 422);
        }

        if ($appointment->isCancelled()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot complete a cancelled appointment'
            ], 422);
        }

        $appointment->update(['status' => Appointment::STATUS_COMPLETED]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment marked as completed',
            'data' => [
                'appointment' => [
                    'id' => $appointment->id,
                    'status' => $appointment->status,
                    'completed_at' => $appointment->updated_at->format('Y-m-d H:i:s'),
                ]
            ]
        ]);
    }
}
