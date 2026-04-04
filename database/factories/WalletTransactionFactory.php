<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WalletTransaction>
 */
class WalletTransactionFactory extends Factory
{
    protected $model = WalletTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'vendor_id' => User::factory(),
            'type' => WalletTransaction::TYPE_TOP_UP,
            'amount' => 10.00,
            'balance_before' => 0.00,
            'balance_after' => 10.00,
            'reference' => 'WTX-'.Str::upper(Str::random(10)),
            'note' => null,
        ];
    }
}

