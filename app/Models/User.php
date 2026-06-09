<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;
    
    protected $fillable = ['name','email','password','role','phone','avatar','bio','is_verified','agency_name','license_number','locale','theme','profile_photo_path'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','is_verified'=>'boolean','password'=>'hashed'];
    
    public function properties() { return $this->hasMany(Property::class); }
    public function valuations() { return $this->hasMany(Valuation::class); }
    public function favorites() { return $this->belongsToMany(Property::class,'favorites')->withTimestamps(); }
    public function inquiries() { return $this->hasMany(Inquiry::class,'sender_id'); }
    public function visits() { return $this->hasMany(Visit::class,'visitor_id'); }
    public function searchAlerts() { return $this->hasMany(SearchAlert::class); }
    
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isAgent(): bool { return $this->role === 'agent'; }
    public function canManageListings(): bool { return in_array($this->role,['admin','agent','seller']); }
    public function hasFavorited(Property $property): bool { return $this->favorites()->where('property_id',$property->id)->exists(); }
    
    public function getAvatarUrlAttribute(): string {
        if ($this->avatar) return asset('storage/'.$this->avatar);
        if ($this->profile_photo_path) return asset('storage/'.$this->profile_photo_path);
        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&color=ea580c&background=fff7ed';
    }
}
