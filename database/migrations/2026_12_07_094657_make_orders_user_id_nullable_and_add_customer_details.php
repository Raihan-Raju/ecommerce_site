<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Remove existing foreign key first
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // Make user_id nullable and add customer details
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();

            $table->string('customer_name')->nullable()->after('user_id');
            $table->string('customer_email')->nullable()->after('customer_name');

            // Preserve orders if a customer account is deleted
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });

        // Preserve customer details for existing orders
        DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->update([
                'orders.customer_name' => DB::raw('users.name'),
                'orders.customer_email' => DB::raw('users.email'),
            ]);
    }

    public function down(): void
    {
        // Do not rollback if guest orders already exist
        if (DB::table('orders')->whereNull('user_id')->exists()) {
            throw new RuntimeException(
                'Cannot rollback: guest orders exist.'
            );
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'customer_email']);

            $table->unsignedBigInteger('user_id')->nullable(false)->change();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};
