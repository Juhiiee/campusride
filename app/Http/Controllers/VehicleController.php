<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;


class VehicleController extends Controller
{
    /**
     * Display the authenticated student's registered vehicles.
     */
    public function index(): View
    {
        $vehicles = auth()->user()
            ->vehicles()
            ->latest()
            ->get();

        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the vehicle registration form.
     */
    public function create(): View
    {
        return view('vehicles.create');
    }

    /**
     * Store a newly registered vehicle.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_number' => [
                'required',
                'string',
                'max:255',
                'unique:vehicles,registration_number',
            ],
            'vehicle_type' => [
                'required',
                Rule::in(['Motorcycle', 'Scooter', 'Car']),
            ],
            'make' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'seat_capacity' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $validated['registration_number'] = strtoupper(
            preg_replace('/\s+/', '', $validated['registration_number'])
        );

        $validated['seat_capacity'] = (int) $validated['seat_capacity'];

        // Assign ownership from the authenticated account, never from form input.
        $request->user()->vehicles()->create($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Your vehicle has been registered successfully.');
    }

    /**
     * Delete a vehicle owned by the authenticated student.
     */
    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        abort_unless(
            $vehicle->user_id === auth()->id(),
            403,
            'You are not authorised to delete this vehicle.'
        );

        if ($vehicle->rides()->exists()) {
            return redirect()
                ->route('vehicles.index')
                ->with('error', 'This vehicle cannot be deleted because it is associated with rides.');
        }

        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle deleted successfully.');
    }
}
