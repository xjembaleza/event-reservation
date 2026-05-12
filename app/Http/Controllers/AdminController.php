<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\BlockedDate;
use App\Models\Review;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total'     => Reservation::count(),
            'pending'   => Reservation::where('status', 'Pending')->count(),
            'confirmed' => Reservation::where('status', 'Confirmed')->count(),
            'cancelled' => Reservation::where('status', 'Cancelled')->count(),
        ];

        $byVenue   = Reservation::selectRaw('venue, count(*) as total')
                        ->groupBy('venue')->get();
        $byService = Reservation::selectRaw('event_type, count(*) as total')
                        ->groupBy('event_type')->get();
        $recent    = Reservation::latest()->take(10)->get();
        $reviews   = Review::with('reservation')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'byVenue', 'byService', 'recent', 'reviews'));
    }

    public function blocked_dates()
    {
        $blocked = BlockedDate::orderBy('date')->get();
        return view('admin.blocked_dates', compact('blocked'));
    }

    public function block_date(Request $request)
    {
        $request->validate([
            'date'   => 'required|date|after_or_equal:today',
            'reason' => 'nullable|string|max:255',
        ]);

        BlockedDate::firstOrCreate(
            ['date' => $request->date],
            ['reason' => $request->reason]
        );

        return back()->with('success', 'Date blocked.');
    }

    public function unblock_date($id)
    {
        BlockedDate::findOrFail($id)->delete();
        return back()->with('success', 'Date unblocked.');
    }

    public function reports()
    {
        $monthly = Reservation::selectRaw("DATE_FORMAT(event_date,'%Y-%m') as month, count(*) as total")
                    ->groupBy('month')->orderBy('month')->get();

        return view('admin.reports', compact('monthly'));
    }
}