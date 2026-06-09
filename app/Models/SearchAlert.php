<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SearchAlert extends Model {
    protected $guarded = ['id'];
    protected $casts = ['filters'=>'array','is_active'=>'boolean','last_sent_at'=>'datetime'];
    
    public function user() { return $this->belongsTo(User::class); }
}
