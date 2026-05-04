<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ScheduleController extends Controller
{
    // GET /api/schedules
    public function index()
    {
        $schedules = Schedule::with('route.mountain')->get();

        $schedules = $schedules->map(function ($schedule) {
            $schedule->remaining_quota = $schedule->max_quota - $schedule->booked_quota;
            return $schedule;
        });

        return response()->json([
            'success' => true,
            'data' => $schedules
        ]);
    }

    // GET /api/schedules/{id}
    public function show($id)
    {
        $schedule = Schedule::with('route.mountain')->find($id);

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404);
        }

        $schedule->remaining_quota = $schedule->max_quota - $schedule->booked_quota;

        return response()->json([
            'success' => true,
            'data' => $schedule
        ]);
    }

    // POST /api/schedules
    public function store(Request $request)
    {
        $validated = $request->validate([
            'route_id'   => 'required|exists:routes,id',
            'date'       => 'required|date',
            'max_quota'  => 'required|integer|min:1',
            'status'     => 'in:available,full,closed',
        ]);

        $validated['booked_quota'] = 0;

        $schedule = Schedule::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Schedule created',
            'data'    => $schedule
        ], 201);
    }

    // POST /api/schedules/{id}/reduce-quota
    // Dipanggil oleh Booking Service saat ada booking baru
    public function reduceQuota(Request $request, $id)
    {
        $schedule = Schedule::find($id);

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404);
        }

        $remaining = $schedule->max_quota - $schedule->booked_quota;

        if ($remaining <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Quota is full'
            ], 400);
        }

        $schedule->booked_quota += 1;

        if ($schedule->booked_quota >= $schedule->max_quota) {
            $schedule->status = 'full';
        }

        $schedule->save();

        return response()->json([
            'success'         => true,
            'message'         => 'Quota reduced successfully',
            'remaining_quota' => $schedule->max_quota - $schedule->booked_quota
        ]);
    }

    // POST /api/schedules/{id}/restore-quota
    // Dipanggil oleh Booking Service saat booking dibatalkan
    public function restoreQuota(Request $request, $id)
    {
        $schedule = Schedule::find($id);

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404);
        }

        if ($schedule->booked_quota > 0) {
            $schedule->booked_quota -= 1;
            $schedule->status = 'available';
            $schedule->save();
        }

        return response()->json([
            'success'         => true,
            'message'         => 'Quota restored successfully',
            'remaining_quota' => $schedule->max_quota - $schedule->booked_quota
        ]);
    }

    // GET /api/schedules/check?hiker_id=1&schedule_id=1
    // Consumer: ambil data hiker dari Hiker Service, lalu cek ketersediaan kuota
    public function checkAvailability(Request $request)
    {
        $hikerId    = $request->query('hiker_id');
        $scheduleId = $request->query('schedule_id');

        // Panggil Hiker Service sebagai Consumer
        $hikerResponse = Http::get("http://localhost:8001/api/hikers/{$hikerId}");

        if ($hikerResponse->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Hiker not found or Hiker Service unavailable'
            ], 404);
        }

        $hiker    = $hikerResponse->json();
        $schedule = Schedule::with('route.mountain')->find($scheduleId);

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule not found'
            ], 404);
        }

        $remaining = $schedule->max_quota - $schedule->booked_quota;

        return response()->json([
            'success' => true,
            'data'    => [
                'hiker'           => $hiker['data'],
                'schedule'        => $schedule,
                'remaining_quota' => $remaining,
                'is_available'    => $remaining > 0 && $schedule->status === 'available',
            ]
        ]);
    }
}
