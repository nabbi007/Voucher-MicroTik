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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->unique()->after('email');
            $table->enum('role', ['super_admin', 'vendor'])->default('vendor')->after('password');
            $table->enum('status', ['ACTIVE', 'SUSPENDED'])->default('ACTIVE')->after('role');
            $table->decimal('wallet_balance', 12, 2)->default(0)->after('status');
            $table->string('pin')->nullable()->after('wallet_balance');
            $table->unsignedTinyInteger('pin_failed_attempts')->default(0)->after('pin');
            $table->timestamp('pin_locked_until')->nullable()->after('pin_failed_attempts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'role',
                'status',
                'wallet_balance',
                'pin',
                'pin_failed_attempts',
                'pin_locked_until',
            ]);
        });
    }
};

