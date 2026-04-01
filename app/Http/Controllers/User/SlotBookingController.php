<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentBookingMail;

class SlotBookingController extends Controller
{
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'type'      => 'required',
            'name'      => 'required|string|max:255',
            'email'     => 'required|email',
            'mobile'    => 'required|digits:10',
            'book_date' => 'required|date',
        ]);

        // Booking data
        $bookingData = [
            'name'             => $request->name,
            'email'            => $request->email,
            'mobile'           => $request->mobile,
            'book_date'        => $request->book_date,
            'type'             => $request->type,
            'status'           => 'pending',
            'created_at'       => now(),
        ];

        // Insert into table
        DB::table('user_slot_booking')->insert([
            'user_name'             => $bookingData['name'],
            'user_email'            => $bookingData['email'],
            'user_mobile_number'    => $bookingData['mobile'],
            'user_slot_booking_date'=> $bookingData['book_date'],
            'source_type'           => $bookingData['type'],
            'slot_status'           => $bookingData['status'],
            'created_time'          => $bookingData['created_at'],
            'updated_time'          => now(),
        ]);

        // Send notification email
        try {
            $adminEmail = env('ADMIN_NOTIFICATION_EMAIL', 'rksmnu@gmail.com');
            Mail::to($adminEmail)->send(new AppointmentBookingMail($bookingData));
        } catch (\Exception $e) {
            \Log::error('Failed to send appointment notification email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Slot booked successfully.'
        ]);
    }
}
