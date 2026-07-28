<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketResponse extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
        'is_internal',
    ];

    protected $casts = [
        'id' => 'string',
        'ticket_id' => 'string',
        'user_id' => 'string',
        'is_internal' => 'boolean',
    ];

    public function ticket(): object
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): object
    {
        return $this->belongsTo(User::class);
    }

    public function files(): object
    {
        return $this->morphMany(File::class, 'fileable');
    }
}
