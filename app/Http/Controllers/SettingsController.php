<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Settings/Index', [
            'settings' => $request->user()->settings ?? [
                'theme' => 'light',
                'notifications' => [
                    'email' => true,
                    'push' => true,
                    'marketing' => false
                ],
                'dashboard' => [
                    'show_revenue' => true,
                    'show_orders' => true,
                    'show_visitors' => true
                ]
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.theme' => 'required|in:light,dark,system',
            'settings.notifications' => 'required|array',
            'settings.dashboard' => 'required|array',
        ]);

        $request->user()->update([
            'settings' => $validated['settings']
        ]);

        return Redirect::back()->with('success', 'Settings updated successfully.');
    }
}
