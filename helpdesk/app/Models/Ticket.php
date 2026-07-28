<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'priority',
        'status',
        'category',
        'user_id',
        'assigned_to',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'id' => 'string',
        'user_id' => 'string',
        'assigned_to' => 'string',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = self::generateTicketNumber();
            }
        });
    }

    public static function generateTicketNumber(): string
    {
        $prefix = 'TKT';
        $date = date('Ymd');
        $lastTicket = self::whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastTicket) {
            $lastNumber = (int) substr($lastTicket->ticket_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix.'-'.$date.'-'.$newNumber;
    }

    public function user(): object
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignedTo(): object
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function categoryData(): object
    {
        return $this->belongsTo(TicketCategory::class, 'category');
    }

    public function responses(): object
    {
        return $this->hasMany(TicketResponse::class)->orderBy('created_at', 'asc');
    }

    public function files(): object
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function logs(): object
    {
        return $this->morphMany(Log::class, 'loggable');
    }

    public function scopeInbox($query)
    {
        return $query->where('status', 'inbox');
    }

    public function scopeDisposisi($query)
    {
        return $query->where('status', 'disposisi');
    }

    public function scopeProses($query)
    {
        return $query->where('status', 'proses');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function getPriorityBadgeAttribute(): string
    {
        $badges = [
            'rendah' => '<span class="badge badge-info">Rendah</span>',
            'sedang' => '<span class="badge badge-primary">Sedang</span>',
            'tinggi' => '<span class="badge badge-warning">Tinggi</span>',
            'kritis' => '<span class="badge badge-danger">Kritis</span>',
        ];

        return $badges[$this->priority] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'inbox' => '<span class="badge badge-danger">Inbox</span>',
            'disposisi' => '<span class="badge badge-warning">Disposisi</span>',
            'proses' => '<span class="badge badge-primary">Proses</span>',
            'selesai' => '<span class="badge badge-success">Selesai</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    public function getPriorityBadgeColorAttribute(): string
    {
        $colors = [
            'rendah' => 'badge-info',
            'sedang' => 'badge-primary',
            'tinggi' => 'badge-warning',
            'kritis' => 'badge-danger',
        ];

        return $colors[$this->priority] ?? 'badge-secondary';
    }
}
