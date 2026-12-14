<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'units';

    protected $primaryKey = 'unitId';

    protected $fillable = [
        'key',
        'value',
        'isActive',
        'deleted_at',
    ];

    protected $casts = [
        'isActive' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'cuid';
    }
}
