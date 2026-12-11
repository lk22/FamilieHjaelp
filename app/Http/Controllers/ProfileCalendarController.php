<?php

namespace App\Http\Controllers;

use App\Contracts\CalendarEventServiceContract;
use App\Contracts\CalendarEventRepositoryContract;
use App\Dto\CreateCalendarEventDto;
use App\Dto\UpdateCalendarEventDto;
use App\Dto\CalendarEventFilterDto;
use App\Http\Requests\CreateCalendarEventRequest;
use App\Http\Requests\UpdateCalendarEventRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProfileCalendarController extends Controller
{
    public function __construct(
        private CalendarEventServiceContract $calendarService,
        private CalendarEventRepositoryContract $calendarRepository,
    ) {}

    /**
     * Display the calendar index page
     */
    public function index(): Response
    {
        $filterDto = new CalendarEventFilterDto(
            family_id: auth()->user()->family?->id,
            is_archived: false,
            limit: 100,
        );

        $events = $this->calendarService->filterEvents($filterDto);
        $eventArrays = array_map(fn($e) => $e->toArray(), $events);

        return Inertia::render('Profile/Calendar/Index', [
            'events' => $eventArrays,
        ]);
    }

    /**
     * Display a single calendar event
     */
    public function show(string $slug): Response
    {
        $familyId = auth()->user()->family_id;
        $event = $familyId === null ? null : $this->calendarRepository->getBySlug($slug, familyId: $familyId);

        if ($event === null) {
            abort(404, 'Calendar event not found');
        }

        return Inertia::render('Profile/Calendar/Show', [
            'event' => $event->toArray(),
        ]);
    }

    /**
     * Store a newly created calendar event
     */
    public function store(CreateCalendarEventRequest $request): JsonResponse
    {
        $validated = $request->validated();
        if ( ! $request->validated() ) {
            return response()->json([
                'error' => 'Validation failed'
            ], 422);
        }

        $dto = new CreateCalendarEventDto(
            title: $validated['title'],
            start_datetime: $validated['start_datetime'],
            end_datetime: $validated['end_datetime'] ?? null,
            user_id: auth()->user()->id,
            family_id: auth()->user()->family?->id,
            tagged_family_member_id: $validated['tagged_family_member_id'] ?? null,
            is_all_day: $validated['is_all_day'] ?? false,
            category_id: $validated['category_id'] ?? null,
            color_code: $validated['color_code'] ?? '#000000',
            location: $validated['location'] ?? null,
            has_reminder: $validated['has_reminder'] ?? false,
            reminder_minutes_before: $validated['reminder_minutes_before'] ?? null,
            is_recurring: $validated['is_recurring'] ?? false,
            recurrence_pattern: $validated['recurrence_pattern'] ?? null,
            assigned_note_id: $validated['assigned_note_id'] ?? null,
        );

        $response = $this->calendarService->createEvent($dto);
        // dd($response);

        if ($response === null) {
            return response()->json(
                ['error' => 'Failed to create calendar event'],
                500
            );
        }

        return response()->json([
            'message' => 'Event created successfully',
            'event' => $response->toArray(),
        ], 201);
    }

    /**
     * Update a calendar event
     */
    public function update(UpdateCalendarEventRequest $request, string $slug): JsonResponse
    {
        $validated = $request->validated();

        if ( ! $validated) {
            return response()->json([
                'error' => 'Validation failed'
            ], 422);
        }

        $familyId = auth()->user()->family_id;
        $event = $familyId === null ? null : $this->calendarRepository->getBySlug($slug, familyId: $familyId);

        if ($event === null) {
            return response()->json(['error' => 'Calendar event not found'], 404);
        }

        $dto = new UpdateCalendarEventDto(
            id: $event->id,
            title: $validated['title'] ?? null,
            start_datetime: $validated['start_datetime'] ?? null,
            end_datetime: $validated['end_datetime'] ?? null,
            is_all_day: $validated['is_all_day'] ?? null,
            category_id: $validated['category_id'] ?? null,
            color_code: $validated['color_code'] ?? null,
            location: $validated['location'] ?? null,
            has_reminder: $validated['has_reminder'] ?? null,
            reminder_minutes_before: $validated['reminder_minutes_before'] ?? null,
            is_recurring: $validated['is_recurring'] ?? null,
            recurrence_pattern: $validated['recurrence_pattern'] ?? null,
            assigned_note_id: $validated['assigned_note_id'] ?? null,
        );

        $response = $this->calendarService->updateEvent($dto);

        if ($response === null) {
            return response()->json(
                ['error' => 'Calendar event not found'],
                404
            );
        }

        return response()->json([
            'message' => 'Event updated successfully',
            'event' => $response->toArray(),
        ]);
    }

    /**
     * Delete a calendar event
     */
    public function destroy(string $slug): JsonResponse
    {
        $familyId = auth()->user()->family_id;
        $success = $familyId !== null && $this->calendarService->deleteEvent($slug, $familyId);

        if (!$success) {
            return response()->json(
                ['error' => 'Calendar event not found'],
                404
            );
        }

        return response()->json(['message' => 'Event deleted successfully']);
    }

    /**
     * Archive a calendar event
     */
    public function archive(string $slug): JsonResponse
    {
        $familyId = auth()->user()->family_id;
        $success = $familyId !== null && $this->calendarService->archiveEvent($slug, $familyId);

        if (!$success) {
            return response()->json(
                ['error' => 'Calendar event not found'],
                404
            );
        }

        return response()->json(['message' => 'Event archived successfully']);
    }

    /**
     * Get events by date range
     */
    public function getByDateRange(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after:start_date',
        ]);

        $events = $this->calendarService->getEventsByDateRange(
            $validated['start_date'],
            $validated['end_date'],
            auth()->user()->id
        );

        return response()->json([
            'events' => array_map(fn($e) => $e->toArray(), $events),
            'total' => count($events),
        ]);
    }

    /**
     * Filter calendar events
     */
    public function filter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => 'nullable|integer|exists:categories,id',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d',
            'is_archived' => 'nullable|boolean',
            'limit' => 'nullable|integer|min:1|max:200',
            'offset' => 'nullable|integer|min:0',
        ]);

        $filterDto = new CalendarEventFilterDto(
            user_id: auth()->user()->id,
            category_id: $validated['category_id'] ?? null,
            start_date: $validated['start_date'] ?? null,
            end_date: $validated['end_date'] ?? null,
            is_archived: $validated['is_archived'] ?? false,
            limit: $validated['limit'] ?? 50,
            offset: $validated['offset'] ?? 0,
        );

        $events = $this->calendarService->filterEvents($filterDto);
        $total = $this->calendarService->countEvents($filterDto);

        return response()->json([
            'events' => array_map(fn($e) => $e->toArray(), $events),
            'total' => $total,
            'limit' => $filterDto->limit,
            'offset' => $filterDto->offset,
            'has_more' => ($filterDto->offset + count($events)) < $total,
        ]);
    }

    /**
     * Get user's events
     */
    public function getUserEvents(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'limit' => 'nullable|integer|min:1|max:200',
            'offset' => 'nullable|integer|min:0',
        ]);

        $events = $this->calendarService->getUserEvents(
            auth()->user()->id,
            $validated['limit'] ?? 50,
            $validated['offset'] ?? 0
        );

        return response()->json([
            'events' => array_map(fn($e) => $e->toArray(), $events),
            'total' => count($events),
        ]);
    }

    /**
     * Get family events
     */
    public function getFamilyEvents(Request $request): JsonResponse
    {
        $familyId = auth()->user()->family?->id;

        if (!$familyId) {
            return response()->json(
                ['error' => 'No family associated with user'],
                422
            );
        }

        $validated = $request->validate([
            'limit' => 'nullable|integer|min:1|max:200',
            'offset' => 'nullable|integer|min:0',
        ]);

        $events = $this->calendarService->getFamilyEvents(
            $familyId,
            $validated['limit'] ?? 50,
            $validated['offset'] ?? 0
        );

        return response()->json([
            'events' => array_map(fn($e) => $e->toArray(), $events),
            'total' => count($events),
        ]);
    }

    /**
     * Get recurring events
     */
    public function getRecurringEvents(): JsonResponse
    {
        $events = $this->calendarService->getRecurringEvents(now()->toDateString());

        return response()->json([
            'events' => array_map(fn($e) => $e->toArray(), $events),
            'total' => count($events),
        ]);
    }
}
