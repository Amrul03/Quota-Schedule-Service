<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    // GET /api/routes
    public function index()
    {
        $routes = Route::with('mountain')->get();
        return response()->json([
            'success' => true,
            'data' => $routes
        ]);
    }

    // GET /api/routes/{id}
    public function show($id)
    {
        $route = Route::with('mountain')->find($id);

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $route
        ]);
    }

    // POST /api/routes
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mountain_id'              => 'required|exists:mountains,id',
            'name'                     => 'required|string',
            'difficulty'               => 'in:easy,medium,hard',
            'distance_km'              => 'required|numeric',
            'estimated_duration_hours' => 'required|integer',
            'description'              => 'nullable|string',
            'status'                   => 'in:active,inactive',
        ]);

        $route = Route::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Route created',
            'data'    => $route
        ], 201);
    }
}
