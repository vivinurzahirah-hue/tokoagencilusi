<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Tambahkan kolom baru
            $table->string('customer_name')->after('user_id')->nullable();
            $table->string('phone_number')->after('customer_name')->nullable();
            $table->string('payment_method')->after('total_amount')->nullable();
            $table->text('shipping_address')->after('payment_method')->nullable();
            // Anda bisa menambahkan kolom lain seperti 'city', 'postal_code' jika ingin memisahkannya
            // $table->string('city')->nullable();
            // $table->string('postal_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Hapus kolom jika migrasi di-rollback
            $table->dropColumn(['customer_name', 'phone_number', 'payment_method', 'shipping_address']);
            // $table->dropColumn(['city', 'postal_code']); // Jika Anda menambahkannya
        });
    }
};