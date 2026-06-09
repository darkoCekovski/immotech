<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ValuationController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ── Root: redirect to preferred or default locale ──────────────
Route::get('/', function (Request $request) {
    $supported = array_keys(config('immo.supported_locales'));

    // Try browser Accept-Language
    $browser = substr($request->getPreferredLanguage($supported) ?? 'en', 0, 2);
    $locale = in_array($browser, $supported) ? $browser : 'en';

    return redirect('/' . $locale);
});

// ── All routes prefixed with /{locale} ─────────────────────────
$localePattern = implode('|', array_keys(config('immo.supported_locales')));

Route::prefix('{locale}')
    ->where(['locale' => $localePattern])
    ->middleware('setlocale')
    ->group(function () {

        // ── PUBLIC ─────────────────────────────────────────────
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/valuation', [ValuationController::class, 'create'])->name('valuations.create');

        // ── GUEST ONLY ─────────────────────────────────────────
        Route::middleware('guest')->group(function () {

            Route::get('/login', fn() => view('auth.login'))->name('login');
            Route::get('/register', fn() => view('auth.register'))->name('register');

            Route::post('/login', function (Request $request) {
                $credentials = $request->validate([
                    'email' => 'required|email',
                    'password' => 'required',
                ]);
                if (\Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
                    $request->session()->regenerate();
                    return redirect()->intended(route('dashboard'));
                }
                return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
            })->name('login.post');

            Route::post('/register', function (Request $request) {
                $data = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users',
                    'password' => 'required|min:8|confirmed',
                    'password_confirmation' => 'required',
                ]);
                $user = \App\Models\User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'role' => 'buyer',
                    'locale' => app()->getLocale(),
                    'theme' => 'system',
                ]);
                \Illuminate\Support\Facades\Auth::login($user);
                return redirect()->route('dashboard');
            })->name('register.post');
        });

        Route::post('/logout', function (Request $request) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('home');
        })->name('logout');

        // ── PROPERTIES ─────────────────────────────────────────
        // Static named routes BEFORE the {property:slug} wildcard
        Route::prefix('properties')->name('properties.')->group(function () {

            Route::get('/', [PropertyController::class, 'index'])->name('index');

            Route::middleware('auth')->group(function () {
                Route::get('/my-listings', [PropertyController::class, 'myListings'])->name('my-listings');
                Route::get('/create', [PropertyController::class, 'create'])->name('create');
                Route::post('/', [PropertyController::class, 'store'])->name('store');
                Route::get('/{property:slug}/edit', [PropertyController::class, 'edit'])->name('edit');
                Route::put('/{property:slug}', [PropertyController::class, 'update'])->name('update');
                Route::delete('/{property:slug}', [PropertyController::class, 'destroy'])->name('destroy');
                Route::post('/{property:id}/favorite', [PropertyController::class, 'favorite'])->name('favorite');
                Route::post('/{property:id}/visits', function (Request $request, \App\Models\Property $property) {
                    $data = $request->validate([
                        'visitor_name' => 'required|string|max:100',
                        'visitor_email' => 'required|email',
                        'scheduled_at' => 'required|date|after:now',
                        'notes' => 'nullable|string|max:500',
                    ]);
                    \App\Models\Visit::create($data + [
                            'property_id' => $property->id,
                            'visitor_id' => auth()->id(),
                            'visitor_phone' => null,
                            'agent_id' => $property->user_id,
                            'duration_minutes' => 60,
                        ]);
                    return back()->with('success', 'Visit request submitted!');
                })->name('visits.store');
            });

            // Wildcard LAST
            Route::get('/{property:slug}', [PropertyController::class, 'show'])->name('show');
        });

        // ── AUTHENTICATED ──────────────────────────────────────
        Route::middleware('auth')->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::get('/my-valuations', [ValuationController::class, 'index'])->name('valuations.index');
            Route::get('/my-valuations/{valuation}', [ValuationController::class, 'show'])->name('valuations.show');

            Route::get('/favorites', function () {
                return view('properties.favorites', [
                    'properties' => auth()->user()
                        ->favorites()
                        ->with('rentalDetail')
                        ->orderByPivot('created_at', 'desc')
                        ->paginate(10)
                        ->withQueryString(),
                ]);
            })->name('favorites');

            Route::get('/inquiries', function () {
                return view('inquiries.index', [
                    'inquiries' => \App\Models\Inquiry::whereHas('property', fn($q) => $q->where('user_id', auth()->id()))
                        ->with(['property', 'sender'])
                        ->latest()
                        ->paginate(15),
                ]);
            })->name('inquiries.index');

            Route::get('/visits', function () {
                return view('visits.index', [
                    'visits' => \App\Models\Visit::where('visitor_id', auth()->id())
                        ->orWhere('agent_id', auth()->id())
                        ->with(['property', 'visitor', 'agent'])
                        ->orderBy('scheduled_at')
                        ->paginate(15),
                ]);
            })->name('visits.index');
        });
    });