<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminAppointmentMail;
use App\Mail\ClientAppointmentMail;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        // ✅ Validate all fields
        $validated = $request->validate([
            'fullName'           => 'required|string|max:255',
            'email'              => 'required|email|max:255',
            'phone'              => 'required|string|max:20',
            'brandName'          => 'nullable|string|max:255',
            'appointmentDate'    => 'required|date|after:' . now()->addDays(3)->toDateString(),
            'appointmentTime'    => 'required',
            'meetingType'        => 'required|in:video,phone,in-person',
            'services'           => 'required|array|min:1',
            'services.*'         => 'in:social-media,branding,flyers,event,tgif,other',
            'projectDescription' => 'required|string',
            'projectDeadline'    => 'nullable|date|after:today',
            'budget'             => 'nullable|string',
            'referral'           => 'nullable|string',
            'additionalNotes'    => 'nullable|string',
            'agreement'          => 'accepted',
        ]);

        // ✅ Save to database
        $appointment = Appointment::create([
            'full_name'           => $validated['fullName'],
            'email'               => $validated['email'],
            'phone'               => $validated['phone'],
            'brand_name'          => $validated['brandName'] ?? null,
            'appointment_date'    => $validated['appointmentDate'],
            'appointment_time'    => $validated['appointmentTime'] . ':00',
            'meeting_type'        => $validated['meetingType'],
            'services'            => json_encode($validated['services']), // important if DB column is string
            'project_description' => $validated['projectDescription'],
            'project_deadline'    => $validated['projectDeadline'] ?? null,
            'budget'              => $validated['budget'] ?? null,
            'referral'            => $validated['referral'] ?? null,
            'additional_notes'    => $validated['additionalNotes'] ?? null,
        ]);

        // ✅ Prepare data for email
        $data = [
            'fullName'        => $validated['fullName'],
            'email'           => $validated['email'],
            'phone'           => $validated['phone'],
            'appointmentDate' => $validated['appointmentDate'],
            'appointmentTime' => $validated['appointmentTime'],
        ];

       // ✅ Send Email to Admin
try {
    Mail::to(config('mail.admin_email'))->send(new AdminAppointmentMail($data));
} catch (\Exception $e) {
    \Log::error('Admin appointment email failed: ' . $e->getMessage());
}

// ✅ Send Email to Client
try {
    Mail::to($validated['email'])->send(new ClientAppointmentMail($data));
} catch (\Exception $e) {
    \Log::error('Client appointment email failed: ' . $e->getMessage());
}

// ✅ Redirect
return redirect('/')
    ->with('success', 'Appointment booked! A confirmation email has been sent.');
}
}
