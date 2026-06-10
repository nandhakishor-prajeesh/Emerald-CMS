<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\FloatingButton;
use Illuminate\Http\Request;

class FloatingButtonController extends Controller
{
    public function index()
    {
        $settings = FloatingButton::getSettings();
        return view('backend.floating-buttons.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string|max:20',
            'whatsapp' => 'required|string|max:20',
        ]);

        $settings = FloatingButton::getSettings();
        $settings->update([
            'phone'    => $request->phone,
            'whatsapp' => $request->whatsapp,
        ]);

        if ($request->ajax()) {
            return response()->json(['status' => true, 'message' => 'Settings updated successfully.']);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}