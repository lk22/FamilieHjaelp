<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

use Inertia\Inertia;
use Inertia\Response;

class ProfileCalendarController extends Controller
{
    public function index() : Response
    {
        return Inertia::render('Profile/Calendar/Index');
    }

    public function show(\App\Models\CalendarEvent $event) : Response
    {

        $event = \App\Models\CalendarEvent::with('familyMembers', 'note')->findOrFail($event);

        return Inertia::render('Profile/Calendar/Show', [
            'event' => $event
        ]);
    }

    public function store(Request $request) : JsonResponse | RedirectResponse
    {
        if (!$request->validated()) {
            return response()->json([
                'error' => 'Validation failed'
            ], 422);
        }

        return redirect()->route('profile.calendar.index');
    }

    public function update(Request $request, $event) : JsonResponse | RedirectResponse
    {
        if (!$request->validated()) {
            return response()->json([
                'error' => 'Validation failed'
            ], 422);
        }

        return redirect()->route('profile.calendar.index');
    }

    public function destroy($event) : JsonResponse | RedirectResponse
    {
        return redirect()->route('profile.calendar.index');
    }
}
