<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

use App\Models\Family;
use App\Models\CalendarEvent;

class ProfileOverviewController extends Controller
{
    /**
     * Show the profile overview home page.
     *
     * @return Response
     */
    public function index(Request $request): Response|RedirectResponse
    {
        // Check if the user is authenticated and has completed onboarding
        if (! $request->user()->isOnboarded()) {
            return redirect()->route('getting-started');
        }

        $family = Family::where('id', $request->user()->family_id)->with('members', 'children')->first();
        $calendarEvents = CalendarEvent::where('family_id', $request->user()->family_id)->get();

        $todaysEvents = CalendarEvent::today()->where('family_id', $request->user()->family_id)->get();

        $familyMember = $family->members()->where('id', $request->user()->id)->first();
        $assignments = $family->assignments;
        $notes = $family->notes;

        $user = $request->user()->load(['todos', 'pages']);

        return Inertia::render('Profile/Overview/Home',
            [
                'notes' => $notes,
                'family' => $family,
                'calendarEvents' => $calendarEvents->toArray(),
                'todaysEvents' => $todaysEvents->count() > 0 ? collect($todaysEvents)->map(function ($event) {
                    return [
                        'id' => $event->id,
                        'title' => $event->title,
                        'start_datetime' => $event->start_datetime->toDateTimeString(),
                        'end_datetime' => $event->end_datetime->toDateTimeString(),
                        'location' => $event->location,
                    ];
                })->toArray() : $todaysEvents->toArray(),
                'assignments' => $assignments,
            ]
        );
    }

    /**
     * Show the profile overview information page.
     *
     * @param  string|null  $infoPage
     */
    public function show(Request $request, ?string $page): Response
    {
        $foundPage = $request->user()->pages()->where('slug', $page)->first();

        return Inertia::render('Profile/Overview/info/info-'.$foundPage->slug);
    }

    /**
     * Show the todos page in the profile overview.
     */
    public function todos(Request $request): Response
    {
        $todos = $request->user()->todos;

        return Inertia::render('Profile/Overview/todos',
            [
                'todos' => $todos,
            ]);
    }

    /*
    * Show the notes page in the profile overview.
    *
    * @param  Request  $request
    * @return Response
    */
    public function notes(Request $request): Response
    {
        $notes = $request->user()->notes;

        return Inertia::render('Profile/Overview/notes',
            [
                'notes' => $notes,
            ]);
    }

    /**
     * Show the notifications page in the profile overview.
     */
    public function notifications(Request $request): Response
    {
        $notifications = []; // profile notifications to be implemented

        return Inertia::render('Profile/Overview/notifications',
            [
                'notifications' => $notifications,
            ]);
    }
}
