<?php

namespace Database\Factories;

use App\Models\Voucher;
use App\Models\VoucherBatch;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voucher>
 */
class VoucherFactory extends Factory
{
    protected $model = Voucher::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'batch_id' => VoucherBatch::factory(),
            'code' => Str::upper(Str::random(12)),
            'status' => Voucher::STATUS_UNUSED,
            'mac_address' => null,
            'first_login_at' => null,
            'expires_at' => null,
            'mikrotik_user_id' => null,
        ];
    }
}

