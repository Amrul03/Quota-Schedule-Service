<?php

namespace App\Http\Controllers;

use App\Models\Mountain;
use Illuminate\Http\Request;

class MountainController extends Controller
{
    // GET /api/mountains
    public function index()
    {
        $mountains = Mountain::all();
        return response()->json([
            'success' => true,
            'data' => $mountains
        ]);
    }

    // GET /api/mountains/{id}
    public function show($id)
    {
        $mountain = Mountain::with('routes')->find($id);

        if (!$mountain) {
            return response()->json([
                'success' => false,
                'message' => 'Mountain not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $mountain
        ]);
    }

    // POST /api/mountains
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string',
            'location'     => 'required|string',
            'max_altitude' => 'required|integer',
            'description'  => 'nullable|string',
            'status'       => 'in:open,closed',
        ]);

        $mountain = Mountain::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Mountain created',
            'data'    => $mountain
        ], 201);
    }
}
