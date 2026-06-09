<?php
namespace App\Livewire;
use App\Models\Valuation;
use Livewire\Component;

class ValuationForm extends Component
{
    public string $requester_name = '';
    public string $requester_email = '';
    public string $requester_phone = '';
    public string $property_address = '';
    public string $city = '';
    public string $property_type = 'apartment';
    public string $surface_area = '';
    public string $bedrooms = '2';
    public string $bathrooms = '1';
    public string $construction_year = '';
    public string $condition = 'good';
    public string $valuation_purpose = 'sell';
    public string $additional_notes = '';
    public bool $submitted = false;

    protected function rules(): array {
        return [
            'requester_name'    => 'required|string|max:100',
            'requester_email'   => 'required|email',
            'requester_phone'   => 'nullable|string|max:30',
            'property_address'  => 'required|string|max:255',
            'city'              => 'required|string|max:100',
            'property_type'     => 'required|in:apartment,house,villa,studio,commercial,land,office,warehouse',
            'surface_area'      => 'required|numeric|min:1',
            'bedrooms'          => 'nullable|integer|min:0',
            'bathrooms'         => 'nullable|integer|min:0',
            'construction_year' => 'nullable|integer|min:1800|max:'.date('Y'),
            'condition'         => 'required|in:excellent,good,fair,needs_renovation',
            'valuation_purpose' => 'required|in:sell,rent,purchase,insurance,other',
            'additional_notes'  => 'nullable|string|max:2000',
        ];
    }

    public function mount(): void {
        if (auth()->check()) {
            $this->requester_name  = auth()->user()->name;
            $this->requester_email = auth()->user()->email;
        }
    }

    public function submit(): void {
        $this->validate();
        Valuation::create([
            'user_id'           => auth()->id(),
            'requester_name'    => $this->requester_name,
            'requester_email'   => $this->requester_email,
            'requester_phone'   => $this->requester_phone,
            'property_address'  => $this->property_address,
            'city'              => $this->city,
            'property_type'     => $this->property_type,
            'surface_area'      => $this->surface_area,
            'bedrooms'          => $this->bedrooms ?: 0,
            'bathrooms'         => $this->bathrooms ?: 0,
            'construction_year' => $this->construction_year ?: null,
            'condition'         => $this->condition,
            'valuation_purpose' => $this->valuation_purpose,
            'additional_notes'  => $this->additional_notes,
            'status'            => 'pending',
        ]);
        $this->submitted = true;
    }

    public function render(): \Illuminate\View\View {
        return view('livewire.valuation-form');
    }
}
