<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'venue', 'start_date', 'end_date', 'capacity', 'created_by'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');

    }
  public function users()
{
    return $this->belongsToMany(User::class, 'event_user', 'event_id', 'user_id');
}
}
