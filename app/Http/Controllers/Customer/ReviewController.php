<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Booking $booking)
    {
        if ($booking->customer_id !== auth()->id()) {
            abort(403);
        }
        if ($booking->status !== 'delivered') {
            return back()->with('error', 'You can only review completed bookings.');
        }
        if ($booking->review) {
            return redirect()->route('customer.bookings.show', $booking)->with('error', 'You have already reviewed this booking.');
        }
        return view('customer.reviews.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        if ($booking->customer_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'customer_id' => auth()->id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('customer.bookings.show', $booking)->with('success', 'Thank you for your review!');
    }
}
