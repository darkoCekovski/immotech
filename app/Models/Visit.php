<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model {
    protected $guarded = ['id'];
    protected $casts = ['scheduled_at'=>'datetime'];
    
    public function property() { return $this->belongsTo(Property::class); }
    public function visitor() { return $this->belongsTo(User::class,'visitor_id'); }
    public function agent() { return $this->belongsTo(User::class,'agent_id'); }
}
