<?php
namespace App\Livewire;

use App\Models\Property;
use App\Models\RentalDetail;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class PropertyForm extends Component
{
    use WithFileUploads;

    public ?int $propertyId = null; // store ID not the model (avoids serialization issues)

    public string $title           = '';
    public string $description     = '';
    public string $listing_type    = 'sale';
    public string $property_type   = 'apartment';
    public string $status          = 'draft';
    public string $address         = '';
    public string $city            = '';
    public string $country         = 'France';
    public string $zip_code        = '';
    public string $price           = '';
    public string $currency        = 'EUR';
    public bool   $price_negotiable = false;
    public string $bedrooms        = '0';
    public string $bathrooms       = '1';
    public string $surface_area    = '';
    public string $land_area       = '';
    public string $floor_number    = '';
    public string $total_floors    = '';
    public string $parking_spaces  = '0';
    public string $construction_year = '';
    public string $energy_class    = '';
    public array  $features        = [];

    // Rental extras
    public string $monthly_rent = '';
    public string $charges      = '0';
    public string $deposit      = '';
    public bool   $furnished    = false;
    public bool   $pets_allowed = false;

    // Image — must be nullable mixed, not typed
    public $cover_image = null;

    public function mount(?Property $property = null): void
    {
        if (! $property || ! $property->exists) {
            return;
        }

        $this->propertyId        = $property->id;
        $this->title             = (string) ($property->title ?? '');
        $this->description       = (string) ($property->description ?? '');
        $this->listing_type      = (string) ($property->listing_type ?? 'sale');
        $this->property_type     = (string) ($property->property_type ?? 'apartment');
        $this->status            = (string) ($property->status ?? 'draft');
        $this->address           = (string) ($property->address ?? '');
        $this->city              = (string) ($property->city ?? '');
        $this->country           = (string) ($property->country ?? 'France');
        $this->zip_code          = (string) ($property->zip_code ?? '');
        $this->price             = (string) ($property->price ?? '');
        $this->currency          = (string) ($property->currency ?? 'EUR');
        $this->price_negotiable  = (bool)   ($property->price_negotiable ?? false);
        $this->bedrooms          = (string) ($property->bedrooms ?? 0);
        $this->bathrooms         = (string) ($property->bathrooms ?? 1);
        $this->surface_area      = (string) ($property->surface_area ?? '');
        $this->land_area         = (string) ($property->land_area ?? '');
        $this->floor_number      = $property->floor_number !== null ? (string) $property->floor_number : '';
        $this->total_floors      = $property->total_floors !== null ? (string) $property->total_floors : '';
        $this->parking_spaces    = (string) ($property->parking_spaces ?? 0);
        $this->construction_year = (string) ($property->construction_year ?? '');
        $this->energy_class      = (string) ($property->energy_class ?? '');
        $this->features          = (array)  ($property->features ?? []);

        if ($property->rentalDetail) {
            $rd                 = $property->rentalDetail;
            $this->monthly_rent = (string) ($rd->monthly_rent ?? '');
            $this->charges      = (string) ($rd->charges ?? '0');
            $this->deposit      = (string) ($rd->deposit ?? '');
            $this->furnished    = (bool)   ($rd->furnished ?? false);
            $this->pets_allowed = (bool)   ($rd->pets_allowed ?? false);
        }
    }

    public function toggleFeature(string $feature): void
    {
        if (in_array($feature, $this->features)) {
            $this->features = array_values(
                array_filter($this->features, fn ($f) => $f !== $feature)
            );
        } else {
            $this->features[] = $feature;
        }
    }

    public function save(): void
    {
        // Validate — errors automatically passed to $errors in the view
        $this->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'required|string|min:10',
            'listing_type'  => 'required|in:sale,rental,purchase_request',
            'property_type' => 'required|in:apartment,house,villa,studio,commercial,land,office,warehouse',
            'address'       => 'required|string|max:255',
            'city'          => 'required|string|max:100',
            'price'         => 'required|numeric|min:0',
            'cover_image'   => 'nullable|image|max:4096',
        ]);

        // Upload image if provided
        $coverImagePath = null;
        if ($this->cover_image) {
            $coverImagePath = $this->cover_image->store('properties/covers', 'public');
        }

        $data = [
            'user_id'           => Auth::id(),
            'title'             => $this->title,
            'description'       => $this->description,
            'listing_type'      => $this->listing_type,
            'property_type'     => $this->property_type,
            'status'            => $this->status,
            'address'           => $this->address,
            'city'              => $this->city,
            'country'           => $this->country,
            'zip_code'          => $this->zip_code ?: null,
            'price'             => (float) $this->price,
            'currency'          => $this->currency,
            'price_negotiable'  => $this->price_negotiable,
            'bedrooms'          => (int) ($this->bedrooms ?: 0),
            'bathrooms'         => (int) ($this->bathrooms ?: 0),
            'surface_area'      => $this->surface_area !== '' ? (float) $this->surface_area : null,
            'land_area'         => $this->land_area !== '' ? (float) $this->land_area : null,
            'floor_number'      => $this->floor_number !== '' ? (int) $this->floor_number : null,
            'total_floors'      => $this->total_floors !== '' ? (int) $this->total_floors : null,
            'parking_spaces'    => (int) ($this->parking_spaces ?: 0),
            'construction_year' => $this->construction_year !== '' ? (int) $this->construction_year : null,
            'energy_class'      => $this->energy_class ?: null,
            'features'          => $this->features,
            'published_at'      => $this->status === 'active' ? now() : null,
        ];

        if ($coverImagePath) {
            $data['cover_image'] = $coverImagePath;
        }

        if ($this->propertyId) {
            // Update existing
            $property = Property::findOrFail($this->propertyId);
            $property->update($data);
        } else {
            // Create new
            $property = Property::create($data);
        }

        // Rental details
        if ($this->listing_type === 'rental') {
            RentalDetail::updateOrCreate(
                ['property_id' => $property->id],
                [
                    'monthly_rent' => $this->monthly_rent ?: $this->price,
                    'charges'      => $this->charges ?: 0,
                    'deposit'      => $this->deposit ?: $this->price,
                    'furnished'    => $this->furnished,
                    'pets_allowed' => $this->pets_allowed,
                ]
            );
        }

        session()->flash('success', 'Property saved successfully!');

        $this->redirectRoute('properties.my-listings');
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.property-form');
    }
}