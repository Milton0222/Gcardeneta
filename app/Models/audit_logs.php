<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class audit_logs extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service',
        'entity_type',
        'entity_id',
        'entity_label',
        'url',
        'occurred_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
