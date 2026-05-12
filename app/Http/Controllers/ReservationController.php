<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\BlockedDate;

class ReservationController extends Controller
{
    public function list(Request $request)
    {
        $query = Reservation::query();

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('client_name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('event_type', 'like', "%$s%")
                  ->orWhere('venue', 'like', "%$s%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('event_date', $request->date);
        }

        // Filter by venue
        if ($request->filled('venue')) {
            $query->where('venue', $request->venue);
        }

        // For regular users, only show their own reservations
        if (!auth()->user()->is_admin) {
            $query->where('user_id', auth()->id());
        }

        $reservations = $query->latest()->paginate(15);
        return view('reservations.list', compact('reservations'));
    }

    public function add_form()
    {
        $blockedDates = BlockedDate::pluck('date')->map(fn($d) => $d->format('Y-m-d'));
        return view('reservations.new_reservation_form', compact('blockedDates'));
    }

    public function save_reservation(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'email'       => 'required|email',
            'phone'       => 'required|string|max:20',
            'venue'       => 'required',
            'event_type'  => 'required',
            'event_date'  => 'required|date|after_or_equal:today',
            'event_time'  => 'required',
            'guest_count' => 'required|integer|min:1',
        ]);

        // Check blocked dates
        if (BlockedDate::whereDate('date', $request->event_date)->exists()) {
            return back()->withErrors(['event_date' => 'This date is blocked and unavailable for booking.'])->withInput();
        }

        $reservation = Reservation::create([
            'user_id'             => auth()->id(),
            'client_name'         => $request->client_name,
            'email'               => $request->email,
            'phone'               => $request->phone,
            'event_type'          => $request->event_type,
            'other_specification' => $request->other_specification,
            'venue'               => $request->venue,
            'event_date'          => $request->event_date,
            'event_time'          => $request->event_time,
            'guest_count'         => $request->guest_count,
            'special_requests'    => $request->special_requests,
            'status'              => 'Pending',
        ]);

        return redirect('/reservation/list')->with('success', 'Reservation created! We will confirm within 24 hours.');
    }

    public function update_form($id)
    {
        $reservation = Reservation::findOrFail($id);
        $blockedDates = BlockedDate::pluck('date')->map(fn($d) => $d->format('Y-m-d'));
        return view('reservations.update_reservation_form', compact('reservation', 'blockedDates'));
    }

    public function updated_reservation($id, Request $request)
    {
        $reservation = Reservation::findOrFail($id);

        $request->validate([
            'client_name' => 'required|string|max:255',
            'email'       => 'required|email',
            'event_date'  => 'required|date',
            'guest_count' => 'required|integer|min:1',
        ]);

        $reservation->update([
            'client_name'         => $request->client_name,
            'email'               => $request->email,
            'phone'               => $request->phone,
            'event_type'          => $request->event_type,
            'other_specification' => $request->other_specification,
            'venue'               => $request->venue,
            'event_date'          => $request->event_date,
            'event_time'          => $request->event_time,
            'guest_count'         => $request->guest_count,
            'special_requests'    => $request->special_requests,
            'status'              => $request->status,
        ]);

        return redirect('/reservation/list')->with('success', 'Reservation updated.');
    }

    public function cancel_reservation($id)
    {
        $reservation = Reservation::findOrFail($id);

        // Only owner or admin can cancel
        if (!auth()->user()->is_admin && $reservation->user_id !== auth()->id()) {
            abort(403);
        }

        // Business rule: can only cancel if event is more than 24 hours away
        if (now()->diffInHours($reservation->event_date . ' ' . $reservation->event_time, false) < 24) {
            return back()->withErrors(['cancel' => 'Reservations can only be cancelled more than 24 hours before the event.']);
        }

        $reservation->update(['status' => 'Cancelled']);
        return redirect('/reservation/list')->with('success', 'Reservation cancelled.');
    }

    public function delete_reservation($id)
    {
        Reservation::findOrFail($id)->delete();
        return redirect('/reservation/list')->with('success', 'Reservation deleted.');
    }

    // API: returns booked + blocked dates for the availability calendar
    public function availability(Request $request)
    {
        $venue = $request->venue;

        $booked = Reservation::when($venue, fn($q) => $q->where('venue', $venue))
            ->whereNotIn('status', ['Cancelled'])
            ->pluck('event_date')
            ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))
            ->unique()->values();

        $blocked = BlockedDate::pluck('date')
            ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'));

        return response()->json([
            'booked'  => $booked,
            'blocked' => $blocked,
        ]);
    }
}