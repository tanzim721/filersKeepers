<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'external_id',
        'sync_status',
        'synced_at',
        'sync_errors'
    ];

    protected $casts = [
        'synced_at' => 'datetime',
        'sync_errors' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isSynced()
    {
        return $this->sync_status === 'synced';
    }
}
