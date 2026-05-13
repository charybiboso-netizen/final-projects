<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('items.service')
            ->where('customer_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('customer.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $services = Service::where('is_active', true)->get();
        return view('customer.bookings.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pickup_address' => ['required', 'string', 'max:500'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'scheduled_pickup_at' => ['required', 'date', 'after:now'],
            'scheduled_delivery_at' => ['nullable', 'date', 'after:scheduled_pickup_at'],
            'notes' => ['nullable', 'string'],
            'services' => ['required', 'array', 'min:1'],
            'services.*.id' => ['required', 'exists:services,id'],
            'services.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $bookingNumber = 'CS-' . strtoupper(uniqid());

        $booking = Booking::create([
            'booking_number' => $bookingNumber,
            'customer_id' => auth()->id(),
            'status' => 'pending',
            'pickup_address' => $validated['pickup_address'],
            'delivery_address' => $validated['delivery_address'],
            'scheduled_pickup_at' => $validated['scheduled_pickup_at'],
            'scheduled_delivery_at' => $validated['scheduled_delivery_at'],
            'notes' => $validated['notes'],
            'total_amount' => 0,
            'paid_amount' => 0,
            'payment_status' => 'pending',
        ]);

        $totalAmount = 0;
        foreach ($validated['services'] as $item) {
            $service = Service::findOrFail($item['id']);
            $subtotal = $service->price * $item['quantity'];
            $totalAmount += $subtotal;

            BookingItem::create([
                'booking_id' => $booking->id,
                'service_id' => $service->id,
                'quantity' => $item['quantity'],
                'price' => $service->price,
                'subtotal' => $subtotal,
            ]);
        }

        $booking->update(['total_amount' => $totalAmount]);

        return redirect()->route('customer.bookings.show', $booking)
            ->with('success', 'Booking created successfully! Your booking number is ' . $bookingNumber);
    }

    public function show(Booking $booking)
    {
        if ($booking->customer_id !== auth()->id()) {
            abort(403);
        }
        $booking->load(['items.service', 'pickupDeliveries', 'review', 'assignedStaff']);
        return view('customer.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->customer_id !== auth()->id()) {
            abort(403);
        }
        if (!in_array($booking->status, ['pending', 'picked_up'])) {
            return back()->with('error', 'This booking cannot be cancelled at its current status.');
        }
        $booking->update(['status' => 'cancelled']);
        return redirect()->route('customer.bookings.show', $booking)->with('success', 'Booking cancelled.');
    }
}
