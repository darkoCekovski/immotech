<?php
namespace App\Livewire;
use App\Models\Inquiry;
use App\Models\Property;
use Livewire\Component;

class InquiryForm extends Component
{
    public Property $property;
    public string $sender_name = '';
    public string $sender_email = '';
    public string $sender_phone = '';
    public string $message = '';
    public string $type = 'info';
    public bool $submitted = false;

    protected function rules(): array {
        return [
            'sender_name'  => 'required|string|max:100',
            'sender_email' => 'required|email',
            'sender_phone' => 'nullable|string|max:30',
            'message'      => 'required|string|min:10|max:1000',
            'type'         => 'required|in:info,visit,offer,other',
        ];
    }

    public function mount(Property $property): void {
        $this->property = $property;
        if (auth()->check()) {
            $this->sender_name  = auth()->user()->name;
            $this->sender_email = auth()->user()->email;
            $this->sender_phone = auth()->user()->phone ?? '';
        }
    }

    public function submit(): void {
        $this->validate();
        Inquiry::create([
            'property_id'  => $this->property->id,
            'sender_id'    => auth()->id(),
            'sender_name'  => $this->sender_name,
            'sender_email' => $this->sender_email,
            'sender_phone' => $this->sender_phone,
            'message'      => $this->message,
            'type'         => $this->type,
        ]);
        $this->submitted = true;
        $this->message = '';
    }

    public function render(): \Illuminate\View\View {
        return view('livewire.inquiry-form');
    }
}
