<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'brands';

    protected $primaryKey = 'brandId';

    protected $fillable = [
        'name',
        'shortName',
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
