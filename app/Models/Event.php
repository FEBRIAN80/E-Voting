<?php
namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'voter_type',
        'voter_limit',
        'template',
        'user_id',
        'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function voters()
    {
        return $this->hasMany(Voter::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function generateSlug()
    {
        $slug = Str::slug($this->name);
        if (static::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(5);
        }
        return $slug;
    }

    public function getTotalVotesAttribute()
    {
        return $this->votes()->count();
    }
}