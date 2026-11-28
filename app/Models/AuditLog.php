<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'triggered_by',
        'summary',
        'total_items',
        'total_stock',
        'trashed_count',
    ];
}
