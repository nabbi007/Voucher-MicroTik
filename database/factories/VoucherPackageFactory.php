<?php

namespace Database\Factories;

use App\Models\VoucherPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VoucherPackage>
 */
class VoucherPackageFactory extends Factory
{
    protected $model = VoucherPackage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => 'Package '.fake()->unique()->word(),
            'duration_minutes' => fake()->numberBetween(30, 1440),
            'wholesale_price' => fake()->randomFloat(2, 1, 200),
            'mikrotik_profile' => 'profile_'.fake()->unique()->lexify('????'),
            'data_cap_mb' => null,
            'download_mbps' => null,
            'upload_mbps' => null,
            'status' => VoucherPackage::STATUS_ACTIVE,
        ];
    }
}

