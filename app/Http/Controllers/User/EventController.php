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
        $tab = $request->query('tab') === 'riwayat' ? 'riwayat' : 'mendatang';

        $eventsQuery = $tab === 'riwayat'
            ? Event::query()->past()->orderByDesc('starts_at')
            : Event::query()->upcoming()->orderBy('starts_at');

        $events = $eventsQuery
            ->withCount(['registrations as active_registrations_count' => function ($query): void {
                $query->whereIn('status', [
                    EventRegistrationStatus::Registered,
                    EventRegistrationStatus::Attended,
                ]);
            }])
            ->paginate(9)
            ->withQueryString();

        $myRegistrations = $request->user()->eventRegistrations()
            ->whereIn('event_id', $events->getCollection()->pluck('id'))
            ->get()
            ->keyBy('event_id');

        return view('user.events.index', [
            'events' => $events,
            'myRegistrations' => $myRegistrations,
            'tab' => $tab,
            'upcomingCount' => Event::query()->upcoming()->count(),
            'pastCount' => Event::query()->past()->count(),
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
            ->with('attendedBy')
            ->where('event_id', $event->id)
            ->first();

        return view('user.events.show', [
            'event' => $event,
            'registration' => $registration,
        ]);
    }
}
