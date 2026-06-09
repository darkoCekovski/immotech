<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RentalDetail extends Model {
    protected $guarded = ['id'];
    protected $casts = ['furnished'=>'boolean','pets_allowed'=>'boolean','included_utilities'=>'array','available_from'=>'date','monthly_rent'=>'decimal:2','charges'=>'decimal:2','deposit'=>'decimal:2','agency_fees'=>'decimal:2'];
    
    public function property() { return $this->belongsTo(Property::class); }
    public function getTotalMonthlyCostAttribute(): float { return (float)$this->monthly_rent + (float)$this->charges; }
}
