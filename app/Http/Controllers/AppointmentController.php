<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /**
     * Display the patient dashboard with available doctors and their appointment records.
     */
    public function index(): View
    {
        $doctors = Doctor::orderBy('name', 'asc')->get();

        $appointments = Appointment::where('user_id', Auth::id())
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('dashboard', compact('doctors', 'appointments'));
    }

    /**
     * Store a newly booked appointment request from a patient.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'doctor_name' => ['required', 'string', 'max:255'],
            'appointment_date_only' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time_slot' => ['required', 'string'],
            'medical_notes' => ['required', 'string', 'max:2000'],
        ]);

        Appointment::create([
            'user_id' => Auth::id(),
            'doctor_name' => $request->doctor_name,
            'appointment_date' => $request->appointment_date_only . ' ' . $request->appointment_time_slot . ':00',
            'medical_notes' => $request->medical_notes,
            'status' => 'Pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Appointment request submitted successfully.');
    }

    /**
     * Display the prescriptions and medical records view.
     */
    public function prescriptions(): View
    {
        return view('prescriptions.index');
    }

    /**
     * Display the admin management dashboard with all doctors and patient bookings.
     */
    public function adminDashboard(): View
    {
        $doctors = Doctor::orderBy('name', 'asc')->get();

        $appointments = Appointment::with('user')
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('admin.dashboard', compact('doctors', 'appointments'));
    }

    /**
     * Register a new physician profile (Admin).
     */
    public function storeDoctor(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'schedule' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        Doctor::create([
            'name' => $request->name,
            'specialization' => $request->specialization,
            'schedule' => $request->schedule,
            'room' => $request->room,
            'bio' => $request->bio,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Doctor profile registered successfully.');
    }

    /**
     * Approve / accept a patient appointment (Admin).
     */
    public function accept(int $id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'Accepted';
        $appointment->cancellation_reason = null;
        $appointment->save();

        return redirect()->route('admin.dashboard')->with('success', 'Appointment approved and marked as Accepted.');
    }

    /**
     * Cancel a patient appointment with a required reason (Admin).
     */
    public function cancel(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'Canceled';
        $appointment->cancellation_reason = $request->cancellation_reason;
        $appointment->save();

        return redirect()->route('admin.dashboard')->with('success', 'Appointment canceled.');
    }

    /**
     * Reschedule an appointment to a new date and time slot (Admin).
     */
    public function reschedule(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'reschedule_date_only' => ['required', 'date', 'after_or_equal:today'],
            'reschedule_time_slot' => ['required', 'string'],
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->appointment_date = $request->reschedule_date_only . ' ' . $request->reschedule_time_slot . ':00';
        $appointment->status = 'Rescheduled';
        $appointment->cancellation_reason = null;
        $appointment->save();

        return redirect()->route('admin.dashboard')->with('success', 'Appointment rescheduled successfully.');
    }

    /**
     * Reset a previously accepted or canceled appointment back to Pending for reconsideration (Admin).
     */
    public function reopen(int $id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'Pending';
        $appointment->cancellation_reason = null;
        $appointment->save();

        return redirect()->route('admin.dashboard')->with('success', 'Appointment status reset to Pending for reconsideration.');
    }

    /**
     * Permanently delete an appointment record (Admin).
     */
    public function destroy(int $id): RedirectResponse
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Appointment record deleted.');
    }
}