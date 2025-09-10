<?php

namespace App\Http\Controllers;

use App\Models\Support;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'venue_id' => 'nullable|exists:items,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();

        Support::create($validated);

        return response()->json(['message' => 'Support request submitted successfully!']);
    }
}
