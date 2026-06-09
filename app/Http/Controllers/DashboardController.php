<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Visit;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Auth enforced in routes/web.php — no constructor middleware needed in Laravel 11

    public function index()
    {
        $user = Auth::user();

        return view('dashboard.index', [
            'myProperties' => $user->properties()
                ->withCount('inquiries')
                ->limit(5)
                ->latest()
                ->get(),
            'unreadInquiries' => Inquiry::whereHas('property', fn($q) => $q->where('user_id', $user->id))
                ->where('is_read', false)
                ->count(),
            'upcomingVisits' => Visit::where('visitor_id', $user->id)
                ->where('scheduled_at', '>=', now())
                ->where('status', 'confirmed')
                ->with('property')
                ->limit(3)
                ->get(),
            'myValuations' => $user->valuations()->latest()->limit(3)->get(),
            'savedProperties' => $user->favorites()->limit(4)->get(),
        ]);
    }
}
