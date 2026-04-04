<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VoucherPackage extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_INACTIVE = 'INACTIVE';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'duration_minutes',
        'wholesale_price',
        'mikrotik_profile',
        'data_cap_mb',
        'download_mbps',
        'upload_mbps',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'wholesale_price' => 'decimal:2',
    ];

    public function batches(): HasMany
    {
        return $this->hasMany(VoucherBatch::class, 'package_id');
    }
}

