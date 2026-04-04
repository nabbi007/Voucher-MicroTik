<?php

namespace Database\Factories;

use App\Models\MobileMoneyTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MobileMoneyTransaction>
 */
class MobileMoneyTransactionFactory extends Factory
{
    protected $model = MobileMoneyTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'vendor_id' => User::factory(),
            'provider' => 'PAYSTACK',
            'network' => 'MTN',
            'amount' => 10.00,
            'phone' => '233500000000',
            'reference' => 'MMT-'.Str::upper(Str::random(10)),
            'status' => MobileMoneyTransaction::STATUS_PENDING,
            'failure_reason' => null,
            'completed_at' => null,
        ];
    }
}

