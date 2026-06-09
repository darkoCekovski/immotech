<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Valuation extends Model {
    use HasFactory;
    protected $guarded = ['id'];
    protected $casts = ['features'=>'array','valuated_at'=>'datetime','surface_area'=>'decimal:2','estimated_min'=>'decimal:2','estimated_max'=>'decimal:2','estimated_value'=>'decimal:2'];
    
    public function requester() { return $this->belongsTo(User::class,'user_id'); }
    public function agent() { return $this->belongsTo(User::class,'valuated_by'); }
}
