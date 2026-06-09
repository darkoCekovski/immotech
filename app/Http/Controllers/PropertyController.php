<?php
namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\RentalDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only([
            'listing_type', 'property_type', 'country', 'city',
            'min_price', 'max_price', 'min_surface', 'max_surface',
            'bedrooms', 'bathrooms', 'energy_class'
        ]);

        $sort  = $request->get('sort', 'newest');
        $query = Property::active()->withFilters($filters)->with(['owner', 'rentalDetail']);

        match ($sort) {
            'price_asc'   => $query->orderBy('price'),
            'price_desc'  => $query->orderByDesc('price'),
            'surface_asc' => $query->orderBy('surface_area'),
            default       => $query->orderByDesc('published_at'),
        };

        $properties = $query->paginate(config('immo.per_page', 12))->withQueryString();

        return view('properties.index', compact('properties', 'filters'));
    }

    public function show(Property $property)
    {
        abort_if($property->status !== 'active' && ! Auth::check(), 404);

        $property->incrementViews();
        $property->load(['owner', 'rentalDetail']);

        $similar = Property::active()
            ->where('id', '!=', $property->id)
            ->where('city', $property->city)
            ->where('property_type', $property->property_type)
            ->limit(4)
            ->get();

        return view('properties.show', compact('property', 'similar'));
    }

    public function create()
    {
        abort_unless(Auth::user()->canManageListings(), 403);
        return view('properties.create');
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->canManageListings(), 403);

        $data = $this->validateProperty($request);
        $data['user_id']      = Auth::id();
        $data['published_at'] = ($data['status'] ?? 'draft') === 'active' ? now() : null;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('properties/covers', 'public');
        }

        // Move out rental-specific fields before creating property
        $rentalFields = ['monthly_rent','charges','deposit','furnished','pets_allowed'];
        $rentalData = [];
        foreach ($rentalFields as $f) {
            if (isset($data[$f])) {
                $rentalData[$f] = $data[$f];
                unset($data[$f]);
            }
        }

        $property = Property::create($data);

        if ($data['listing_type'] === 'rental') {
            RentalDetail::create([
                'property_id'  => $property->id,
                'monthly_rent' => $rentalData['monthly_rent'] ?? $data['price'],
                'charges'      => $rentalData['charges'] ?? 0,
                'deposit'      => $rentalData['deposit'] ?? $data['price'],
                'furnished'    => $rentalData['furnished'] ?? false,
                'pets_allowed' => $rentalData['pets_allowed'] ?? false,
            ]);
        }

        return redirect()->route('properties.my-listings')->with('success', 'Property listed successfully!');
    }

    public function edit(Property $property)
    {
        abort_unless(Auth::user()->isAdmin() || Auth::id() === $property->user_id, 403);
        $property->load('rentalDetail');
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        abort_unless(Auth::user()->isAdmin() || Auth::id() === $property->user_id, 403);

        $data = $this->validateProperty($request);
        $data['published_at'] = ($data['status'] ?? 'draft') === 'active' ? now() : $property->published_at;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('properties/covers', 'public');
        }

        $rentalFields = ['monthly_rent','charges','deposit','furnished','pets_allowed'];
        $rentalData = [];
        foreach ($rentalFields as $f) {
            if (isset($data[$f])) {
                $rentalData[$f] = $data[$f];
                unset($data[$f]);
            }
        }

        $property->update($data);

        if ($data['listing_type'] === 'rental') {
            RentalDetail::updateOrCreate(
                ['property_id' => $property->id],
                [
                    'monthly_rent' => $rentalData['monthly_rent'] ?? $data['price'],
                    'charges'      => $rentalData['charges'] ?? 0,
                    'deposit'      => $rentalData['deposit'] ?? $data['price'],
                    'furnished'    => $rentalData['furnished'] ?? false,
                    'pets_allowed' => $rentalData['pets_allowed'] ?? false,
                ]
            );
        }

        return redirect()->route('properties.my-listings')->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property)
    {
        abort_unless(Auth::user()->isAdmin() || Auth::id() === $property->user_id, 403);
        $property->delete();
        return redirect()->route('properties.my-listings')->with('success', 'Listing removed.');
    }

    public function favorite(Property $property)
    {
        $user = Auth::user();
        $user->favorites()->toggle($property->id);
        $favorited = $user->favorites()->where('property_id', $property->id)->exists();
        $property->update(['favorites_count' => $property->favoritedBy()->count()]);
        return response()->json(['favorited' => $favorited]);
    }

    public function myListings()
    {
        $properties = Auth::user()
            ->properties()
            ->withCount('inquiries')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('properties.my-listings', compact('properties'));
    }

    /**
     * Shared validation rules for store/update.
     */
    private function validateProperty(Request $request): array
    {
        return $request->validate([
            'title'             => 'required|string|max:200',
            'description'       => 'required|string|min:10',
            'listing_type'      => 'required|in:sale,rental,purchase_request',
            'property_type'     => 'required|in:apartment,house,villa,studio,commercial,land,office,warehouse',
            'status'            => 'required|in:draft,active,under_offer,archived',
            'address'           => 'required|string|max:255',
            'city'              => 'required|string|max:100',
            'country'           => 'nullable|string|max:100',
            'zip_code'          => 'nullable|string|max:20',
            'price'             => 'required|numeric|min:0',
            'currency'          => 'required|in:EUR,USD,GBP,CHF',
            'price_negotiable'  => 'nullable|boolean',
            'bedrooms'          => 'nullable|integer|min:0|max:20',
            'bathrooms'         => 'nullable|integer|min:0|max:10',
            'surface_area'      => 'nullable|numeric|min:0',
            'land_area'         => 'nullable|numeric|min:0',
            'floor_number'      => 'nullable|integer|min:0',
            'total_floors'      => 'nullable|integer|min:1',
            'parking_spaces'    => 'nullable|integer|min:0',
            'construction_year' => 'nullable|integer|min:1800|max:'.date('Y'),
            'energy_class'      => 'nullable|in:A,B,C,D,E,F,G',
            'features'          => 'nullable|array',
            'features.*'        => 'string',
            'cover_image'       => 'nullable|image|max:4096',
            // rental specific
            'monthly_rent'      => 'nullable|numeric|min:0',
            'charges'           => 'nullable|numeric|min:0',
            'deposit'           => 'nullable|numeric|min:0',
            'furnished'         => 'nullable|boolean',
            'pets_allowed'      => 'nullable|boolean',
        ]);
    }
}