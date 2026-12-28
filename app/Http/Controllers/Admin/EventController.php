<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventRegistrationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->withCount([
                'registrations as active_registrations_count' => function ($query): void {
                    $query->whereIn('status', [
                        EventRegistrationStatus::Registered,
                        EventRegistrationStatus::Attended,
                    ]);
                },
                'registrations as attended_registrations_count' => function ($query): void {
                    $query->where('status', EventRegistrationStatus::Attended);
                },
            ])
            ->orderByDesc('starts_at')
            ->paginate(8);

        return view('admin.events.index', [
            'events' => $events,
        ]);
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new Event([
                'starts_at' => now()->addDays(7)->setTime(8, 0),
                'points_reward' => 200,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['starts_at'] = to_app_timezone($validated['starts_at']);
        $validated['image'] = $request->file('image')->store('events', 'uploads');

        Event::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event komunitas berhasil dibuat.');
    }

    public function show(Event $event): View
    {
        $event->load(['creator', 'registrations.user', 'registrations.attendedBy'])->loadCount([
            'registrations as active_registrations_count' => function ($query): void {
                $query->whereIn('status', [
                    EventRegistrationStatus::Registered,
                    EventRegistrationStatus::Attended,
                ]);
            },
        ]);

        return view('admin.events.show', [
            'event' => $event,
        ]);
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', [
            'event' => $event,
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $validated = $request->validated();
        $validated['starts_at'] = to_app_timezone($validated['starts_at']);
        unset($validated['image']);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('uploads')->delete($event->image);
            }

            $validated['image'] = $request->file('image')->store('events', 'uploads');
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event komunitas berhasil diperbarui.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        if ($event->registrations()->where('status', EventRegistrationStatus::Attended)->exists()) {
            return redirect()->route('admin.events.index')
                ->with('error', 'Event yang sudah memiliki peserta hadir tidak dapat dihapus. Nonaktifkan saja event ini.');
        }

        if ($event->image) {
            Storage::disk('uploads')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event komunitas berhasil dihapus.');
    }
}
