<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = ['event_id', 'attendee_name', 'email', 'registered_on', 'checked_in', 'notes'];

    protected function casts(): array
    {
        return ['registered_on' => 'date', 'checked_in' => 'boolean'];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
