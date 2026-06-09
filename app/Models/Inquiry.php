<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model {
    protected $guarded = ['id'];
    protected $casts = ['is_read'=>'boolean','read_at'=>'datetime'];
    
    public function property() { return $this->belongsTo(Property::class); }
    public function sender() { return $this->belongsTo(User::class,'sender_id'); }
    public function markAsRead(): void { if (!$this->is_read) $this->update(['is_read'=>true,'read_at'=>now()]); }
}
