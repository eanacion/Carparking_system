<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ParkingSlotController extends Controller
{
    /**
     * List all parking slots.
     * Business rules:
     *  - Parking admin can view slot records with details like location, type, status, capacity.
     *  - Can see how many active reservations are linked to each slot.
     */
    public function index()
    {
        $slots = ParkingSlot::withCount([
            'reservations as active_reservations_count' => function ($q) {
                $q->where('status', '!=', 'cancelled');
            },
        ])->get();

        return view('parking_slots.index', compact('slots'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('parking_slots.create');
    }

    /**
     * Store a new parking slot.
     */
    public function store(Request $request)
    {
            $validated = $request->validate([
        'location' => 'required|string|max:50|unique:parking_slots,location',
        'type' => 'nullable|string|max:50',
        'capacity' => 'nullable|integer|min:1',
        'status' => 'required|string|in:available,maintenance,unavailable',
    ]);


        ParkingSlot::create($validated);

        return redirect()
            ->route('parking-slots.index')
            ->with('success', 'Parking slot created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(ParkingSlot $parkingSlot)
    {
        return view('parking_slots.edit', compact('parkingSlot'));
    }

    /**
     * Update parking slot details.
     * Business rule:
     *  - Parking admin can update slot details (location, type, status, capacity).
     */
    public function update(Request $request, ParkingSlot $parkingSlot)
    {
            $validated = $request->validate([
        'location' => 'required|string|max:50|unique:parking_slots,location,' . $parkingSlot->id,
        'type' => 'nullable|string|max:50',
        'capacity' => 'nullable|integer|min:1',
        'status' => 'required|string|in:available,maintenance,unavailable',
    ]);


        $parkingSlot->update($validated);

        return redirect()
            ->route('parking-slots.index')
            ->with('success', 'Parking slot updated successfully.');
    }

    /**
     * Delete a parking slot ONLY if there are no active reservations.
     * Business rule:
     *  - Can delete a parking slot only if there are no active reservations.
     */
    public function destroy(ParkingSlot $parkingSlot)
    {
        $activeReservations = $parkingSlot->reservations()
            ->where('status', '!=', 'cancelled')
            ->count();

        if ($activeReservations > 0) {
            return redirect()
                ->route('parking-slots.index')
                ->with('error', 'Cannot delete this slot because it has active reservations.');
        }

        $parkingSlot->delete();

        return redirect()
            ->route('parking-slots.index')
            ->with('success', 'Parking slot deleted successfully.');
    }

    /**
     * Show reservation history for a specific parking slot.
     * Business rule:
     *  - Parking Administrator can view reservation history per slot.
     */
    public function reservations(ParkingSlot $parkingSlot)
    {
        $reservations = Reservation::with('user')
            ->where('parking_slot_id', $parkingSlot->id)
            ->orderBy('reservation_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        return view('parking_slots.reservations', compact('parkingSlot', 'reservations'));
    }
}
