<?php

namespace App\Http\Controllers\User;

use App\Enums\EventRegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventRegistrationController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        DB::transaction(function () use ($request, $event): void {
            $lockedEvent = Event::query()->whereKey($event->getKey())->lockForUpdate()->firstOrFail();

            if (! $lockedEvent->is_active || $lockedEvent->starts_at->isPast()) {
                throw ValidationException::withMessages([
                    'event' => 'Event ini sudah tidak menerima pendaftaran.',
                ]);
            }

            $registration = EventRegistration::query()
                ->where('event_id', $lockedEvent->id)
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if ($registration && $registration->status !== EventRegistrationStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'event' => 'Anda sudah terdaftar pada event ini.',
                ]);
            }

            $activeCount = EventRegistration::query()
                ->where('event_id', $lockedEvent->id)
                ->whereIn('status', [EventRegistrationStatus::Registered, EventRegistrationStatus::Attended])
                ->count();

            if ($lockedEvent->quota !== null && $activeCount >= $lockedEvent->quota) {
                throw ValidationException::withMessages([
                    'event' => 'Kuota event sudah penuh.',
                ]);
            }

            if ($registration) {
                $registration->update(['status' => EventRegistrationStatus::Registered]);

                return;
            }

            EventRegistration::create([
                'event_id' => $lockedEvent->id,
                'user_id' => $request->user()->id,
                'status' => EventRegistrationStatus::Registered,
            ]);
        });

        return redirect()->route('events.show', $event)
            ->with('success', 'Pendaftaran event berhasil! Hadir saat kegiatan untuk mendapatkan '.number_format($event->points_reward, 0, ',', '.').' poin.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        $registration = $request->user()->eventRegistrations()
            ->where('event_id', $event->id)
            ->firstOrFail();

        if ($registration->status === EventRegistrationStatus::Attended) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Kehadiran Anda sudah tercatat, pendaftaran tidak dapat dibatalkan.');
        }

        if ($registration->status === EventRegistrationStatus::Registered) {
            $registration->update(['status' => EventRegistrationStatus::Cancelled]);

            return redirect()->route('events.show', $event)
                ->with('success', 'Pendaftaran event berhasil dibatalkan.');
        }

        return redirect()->route('events.show', $event)
            ->with('error', 'Anda belum terdaftar pada event ini.');
    }
}
