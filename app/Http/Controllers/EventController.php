<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if (Auth::check() && Auth::user()->role === 'organizer') {
            return redirect()->route('organisasi.dashboard');
        }
        $categories = Category::all();

        $query = Event::with(['category', 'organization'])
            ->where('status', 'approved');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'ilike', "%{$keyword}%")
                  ->orWhere('location', 'ilike', "%{$keyword}%")
                  ->orWhere('description', 'ilike', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $events = $query->orderBy('start_date', 'asc')->paginate(9);

        $bookmarkedIds = Auth::check()
            ? Auth::user()->bookmarkedEventIds()
            : [];

        return view('events.eventcategory', compact('events', 'categories', 'bookmarkedIds'));
    }

    public function show($slug)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $ev = Event::where('slug', $slug)->firstOrFail();
            return redirect()->route('admin.events.show', $ev->id);
        }
        $event = Event::with(['category', 'organization.user', 'registrations'])
            ->where('slug', $slug)
            ->where('status', 'approved')
            ->firstOrFail();

        $totalRegistered = $event->registrations()->where('status', '!=', 'cancelled')->count();
        $remainingQuota = max(0, $event->quota - $totalRegistered);

        $isBookmarked = Auth::check()
            && in_array($event->id, Auth::user()->bookmarkedEventIds());

        return view('events.eventdetail', compact('event', 'remainingQuota', 'isBookmarked'));
    }
}