<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\ParkingSlot;
use App\Models\SystemParameter;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Show reservation creation form.
     */
    public function create()
    {
        // Only available, non‑VIP slots (assuming scopeAvailable does that)
        $slots = ParkingSlot::available()
            ->orderBy('location')
            ->get();

        return view('reservations.create', compact('slots'));
    }

    /**
     * Handle form submission (create reservation).
     *
     * Business rules:
     * - Each reservation must be linked to a specific user and parking slot.
     * - Prevent double-booking of the same slot for overlapping time ranges.
     * - Enforce system parameters (max hours, max active reservations).
     */
    public function store(Request $request)
    {
        // 1️⃣ Validate input
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email',
            'parking_slot_id'  => 'required|exists:parking_slots,id',
            'reservation_date' => 'required|date',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i|after:start_time',
            'notes'            => 'nullable|string',
        ]);

        // TEMP: while real auth is not implemented, hard‑code a user id (must exist in `users` table)
        $userId = 1; // 👉 change to Auth::id() later when you have proper login

        $slotId      = $validated['parking_slot_id'];
        $date        = $validated['reservation_date']; // Y-m-d
        $startString = $validated['start_time'];       // H:i
        $endString   = $validated['end_time'];         // H:i

        // 2️⃣ Check for overlapping reservations on the same slot/date
        $overlapExists = Reservation::where('parking_slot_id', $slotId)
            ->whereDate('reservation_date', $date)
            ->where('status', '!=', 'cancelled') // cancelled reservations don't block the slot
            ->where(function ($query) use ($startString, $endString) {
                $query
                    // existing reservation starts inside new range
                    ->whereBetween('start_time', [$startString, $endString])
                    // OR existing reservation ends inside new range
                    ->orWhereBetween('end_time', [$startString, $endString])
                    // OR existing reservation fully covers new range
                    ->orWhere(function ($q) use ($startString, $endString) {
                        $q->where('start_time', '<=', $startString)
                          ->where('end_time', '>=', $endString);
                    });
            })
            ->exists();

        if ($overlapExists) {
            return back()
                ->withErrors(['parking_slot_id' => 'This parking slot is already reserved for the selected time range.'])
                ->withInput();
        }

        // 3️⃣ Load system parameters and enforce rules
        $params = SystemParameter::current();

        // Build full date+time objects to compute duration
        $startDateTime = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $startString);
        $endDateTime   = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . $endString);

        // 3a) Enforce maximum reservation duration
        $durationHours = $endDateTime->diffInMinutes($startDateTime) / 60;

        if ($durationHours > $params->max_reservation_hours) {
            return back()
                ->withErrors([
                    'end_time' => 'Reservation exceeds the maximum duration of '
                        . $params->max_reservation_hours . ' hour(s).',
                ])
                ->withInput();
        }

        // 3b) Enforce max active reservations per user (using our temp $userId)
        $activeCount = Reservation::where('user_id', $userId)
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($activeCount >= $params->max_active_reservations_per_user) {
            return back()
                ->withErrors([
                    'parking_slot_id' => 'You have reached the maximum number of active reservations ('
                        . $params->max_active_reservations_per_user . ').',
                ])
                ->withInput();
        }

        // 4️⃣ Create reservation
        $reservation = Reservation::create([
            'user_id'          => $userId,
            'parking_slot_id'  => $slotId,
            'reservation_date' => $date,
            // store as time; DB will usually cast to TIME
            'start_time'       => $startString,
            'end_time'         => $endString,
            'status'           => 'confirmed', // or 'pending' if you add approval flow
            'created_by'       => $userId,
            'notes'            => $validated['notes'] ?? null,
        ]);

        // 5️⃣ Redirect to success page with summary in session
        return redirect()
            ->route('reservations.success')
            ->with([
                'reservation_id' => $reservation->id,
                'name'           => $validated['name'],
                'email'          => $validated['email'],
                'slot'           => $reservation->parkingSlot?->location,
                'date'           => $reservation->reservation_date,
                'start'          => $reservation->start_time,
                'end'            => $reservation->end_time,
                'status'         => $reservation->status,
            ]);
    }

    /**
     * Feedback page.
     */
    public function success()
    {
        return view('reservations.success');
    }

    /**
     * List upcoming and past reservations for the (temporary) user 1.
     */
    public function index()
    {
        $userId = 1; // 👉 later: Auth::id()

        $today = now()->toDateString();

        $upcomingReservations = Reservation::with('parkingSlot')
            ->where('user_id', $userId)
            ->whereDate('reservation_date', '>=', $today)
            ->orderBy('reservation_date')
            ->orderBy('start_time')
            ->get();

        $pastReservations = Reservation::with('parkingSlot')
            ->where('user_id', $userId)
            ->whereDate('reservation_date', '<', $today)
            ->orderByDesc('reservation_date')
            ->orderByDesc('start_time')
            ->get();

        return view('reservations.index', compact('upcomingReservations', 'pastReservations'));
    }

    /**
     * Show edit form.
     */
    public function edit(Reservation $reservation)
    {
        $userId = 1; // 👉 later: Auth::id()

        if ($reservation->user_id !== $userId) {
            abort(403, 'You are not allowed to edit this reservation.');
        }

        if (! $this->canBeModified($reservation)) {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'You can no longer edit this reservation because its start time has passed.');
        }

        $slots = ParkingSlot::available()
            ->orderBy('location')
            ->get();

        return view('reservations.edit', compact('reservation', 'slots'));
    }

    /**
     * Update reservation.
     */
    public function update(Request $request, Reservation $reservation)
    {
        $userId = 1; // 👉 later: Auth::id()

        if ($reservation->user_id !== $userId) {
            abort(403, 'You are not allowed to update this reservation.');
        }

        if (! $this->canBeModified($reservation)) {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'You can no longer update this reservation because its start time has passed.');
        }

        $validated = $request->validate([
            'parking_slot_id'  => 'required|exists:parking_slots,id',
            'reservation_date' => 'required|date',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i|after:start_time',
            'notes'            => 'nullable|string',
        ]);

        $slotId      = $validated['parking_slot_id'];
        $date        = $validated['reservation_date'];
        $startString = $validated['start_time'];
        $endString   = $validated['end_time'];

        // Overlap check excluding THIS reservation
        $overlapExists = Reservation::where('parking_slot_id', $slotId)
            ->whereDate('reservation_date', $date)
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $reservation->id)
            ->where(function ($query) use ($startString, $endString) {
                $query
                    ->whereBetween('start_time', [$startString, $endString])
                    ->orWhereBetween('end_time', [$startString, $endString])
                    ->orWhere(function ($q) use ($startString, $endString) {
                        $q->where('start_time', '<=', $startString)
                          ->where('end_time', '>=', $endString);
                    });
            })
            ->exists();

        if ($overlapExists) {
            return back()
                ->withErrors(['parking_slot_id' => 'This parking slot is already reserved for the selected time range.'])
                ->withInput();
        }

        // Apply update
        $reservation->update([
            'parking_slot_id'  => $slotId,
            'reservation_date' => $date,
            'start_time'       => $startString,
            'end_time'         => $endString,
            'notes'            => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservation updated successfully.');
    }

    /**
     * Cancel reservation (soft by status).
     */
    public function cancel(Reservation $reservation)
    {
        $userId = 1; // 👉 later: Auth::id()

        if ($reservation->user_id !== $userId) {
            abort(403, 'You are not allowed to cancel this reservation.');
        }

        if (! $this->canBeModified($reservation)) {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'You can no longer cancel this reservation because its start time has passed.');
        }

        $reservation->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reservation cancelled successfully.');
    }

    /**
     * Helper: can this reservation still be edited/cancelled?
     * - Not allowed if already cancelled
     * - Not allowed if current time >= reservation start time
     */
    protected function canBeModified(Reservation $reservation): bool
    {
        if ($reservation->status === 'cancelled') {
            return false;
        }

        // start_time already has full date+time or at least time; parse safely
        $reservationStart = Carbon::parse(
            $reservation->reservation_date . ' ' . $reservation->start_time
        );

        return now()->lt($reservationStart);
    }
}
