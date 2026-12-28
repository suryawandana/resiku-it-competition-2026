<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventRegistrationStatus;
use App\Enums\PointTransactionType;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventParticipantController extends Controller
{
    public function attend(Request $request, Event $event, EventRegistration $registration, PointService $pointService): RedirectResponse
    {
        abort_unless($registration->event_id === $event->id, 404);

        if (! $event->hasStarted()) {
            return redirect()->route('admin.events.show', $event)
                ->with('error', 'Kehadiran hanya dapat dicatat setelah event dimulai.');
        }

        $awarded = DB::transaction(function () use ($request, $event, $registration, $pointService): ?int {
            $lockedRegistration = EventRegistration::query()
                ->with('user')
                ->whereKey($registration->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRegistration->status !== EventRegistrationStatus::Registered) {
                return null;
            }

            $points = $event->points_reward;

            $lockedRegistration->update([
                'status' => EventRegistrationStatus::Attended,
                'attended_at' => now(),
                'attended_by' => $request->user()->id,
                'points_awarded' => $points,
            ]);

            if ($points > 0) {
                $pointService->credit(
                    $lockedRegistration->user,
                    $points,
                    PointTransactionType::Event,
                    'Hadir event '.$event->title,
                    $lockedRegistration,
                );
            }

            return $points;
        });

        if ($awarded === null) {
            return redirect()->route('admin.events.show', $event)
                ->with('error', 'Kehadiran peserta ini tidak dapat dicatat (sudah hadir atau pendaftaran dibatalkan).');
        }

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Kehadiran peserta dicatat. Poin sebesar '.number_format($awarded, 0, ',', '.').' telah diberikan.');
    }
}
