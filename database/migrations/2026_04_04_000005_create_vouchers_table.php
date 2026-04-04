<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('voucher_batches');
            $table->string('code', 32)->unique();
            $table->enum('status', ['UNUSED', 'ACTIVE', 'EXPIRED', 'CANCELLED'])->default('UNUSED');
            $table->string('mac_address', 32)->nullable();
            $table->timestamp('first_login_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('mikrotik_user_id')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vouchers');
    }
};

