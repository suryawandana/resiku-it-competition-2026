<?php

namespace App\Http\Controllers\User;

use App\Enums\EventRegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->upcoming()
            ->withCount(['registrations as active_registrations_count' => function ($query): void {
                $query->whereIn('status', [
                    EventRegistrationStatus::Registered,
                    EventRegistrationStatus::Attended,
                ]);
            }])
            ->orderBy('starts_at')
            ->paginate(9);

        $myRegistrations = $request->user()->eventRegistrations()
            ->whereIn('event_id', $events->getCollection()->pluck('id'))
            ->get()
            ->keyBy('event_id');

        return view('user.events.index', [
            'events' => $events,
            'myRegistrations' => $myRegistrations,
        ]);
    }

    public function show(Request $request, Event $event): View
    {
        $event->loadCount(['registrations as active_registrations_count' => function ($query): void {
            $query->whereIn('status', [
                EventRegistrationStatus::Registered,
                EventRegistrationStatus::Attended,
            ]);
        }]);

        $registration = $request->user()->eventRegistrations()
            ->where('event_id', $event->id)
            ->first();

        return view('user.events.show', [
            'event' => $event,
            'registration' => $registration,
        ]);
    }
}
