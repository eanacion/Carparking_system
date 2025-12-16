<?php

namespace App\Http\Controllers;

use App\Models\SystemParameter;
use Illuminate\Http\Request;

class SystemParameterController extends Controller
{
    /**
     * Show the edit form for global system parameters.
     * System admin can adjust things like:
     *  - maximum reservation duration
     *  - maximum active reservations per user
     */
    public function edit()
    {
        $params = SystemParameter::current();

        return view('system_parameters.edit', compact('params'));
    }

    /**
     * Update the system parameters.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'max_reservation_hours'          => 'required|integer|min:1|max:24',
            'max_active_reservations_per_user' => 'required|integer|min:1|max:10',
        ]);

        $params = SystemParameter::current();
        $params->update($validated);

        return redirect()
            ->route('system-parameters.edit')
            ->with('success', 'System parameters updated successfully.');
    }
}
