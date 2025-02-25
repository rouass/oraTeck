<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function store(Request $request)
    {
        $this->authorize('isAdmin'); 

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'email' => 'required|email|unique:hospitals,email',
        ]);

        $hospital = Hospital::create($validated);

        return response()->json(['message' => 'Hospital added successfully', 'hospital' => $hospital], 201);
    }

    public function destroy(Hospital $hospital)
    {
        $this->authorize('isAdmin');

        $hospital->delete();

        return response()->json(['message' => 'Hospital deleted successfully']);
    }

}
