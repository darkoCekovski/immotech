<?php
namespace App\Http\Controllers;
use App\Models\Valuation;
use Illuminate\Support\Facades\Auth;

class ValuationController extends Controller
{
    public function create() { return view('valuations.create'); }

    public function index() {
        $valuations = Auth::user()->valuations()->latest()->paginate(10);
        return view('valuations.index', compact('valuations'));
    }

    public function show(Valuation $valuation) {
        abort_unless(Auth::id() === $valuation->user_id || Auth::user()->isAdmin(), 403);
        return view('valuations.show', compact('valuation'));
    }
}
