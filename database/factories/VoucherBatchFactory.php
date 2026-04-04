<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\VoucherBatch;
use App\Models\VoucherPackage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VoucherBatch>
 */
class VoucherBatchFactory extends Factory
{
    protected $model = VoucherBatch::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $quantity = fake()->numberBetween(1, 20);
        $unitPrice = fake()->randomFloat(2, 1, 200);

        return [
            'vendor_id' => User::factory(),
            'package_id' => VoucherPackage::factory(),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_cost' => round($unitPrice * $quantity, 2),
            'purchase_ref' => 'PUR-'.Str::upper(Str::random(10)),
        ];
    }
}

