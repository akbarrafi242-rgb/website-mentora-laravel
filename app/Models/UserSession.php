<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UserSession extends Model
{
    protected $table = 'user_sessions';
    
    protected $fillable = [
        'user_id', 'mentor_id', 'title', 
        'description', 'scheduled_at', 
        'status', 'duration',
        'meeting_link', 'is_active'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function mentor() { return $this->belongsTo(Mentor::class); }
}