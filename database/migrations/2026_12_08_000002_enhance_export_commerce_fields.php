<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('moq')->default(1)->after('unit');
            $table->string('currency', 10)->default('IDR')->after('price');
            $table->string('producer_name', 120)->nullable()->after('origin_region');
            $table->string('packaging_info', 150)->nullable()->after('producer_name');
            $table->decimal('weight_kg', 8, 2)->nullable()->after('packaging_info');
            $table->string('dimensions_cm', 80)->nullable()->after('weight_kg');
            $table->string('certification_info', 180)->nullable()->after('dimensions_cm');
            $table->boolean('is_quote_only')->default(false)->after('is_active');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_type', 20)->default('DIRECT')->after('order_number');
            $table->string('transport_mode', 20)->default('SEA')->after('destination_country');
            $table->string('incoterms', 20)->default('FOB')->after('transport_mode');
            $table->decimal('quoted_shipping_fee', 14, 2)->nullable()->after('shipping_fee');
            $table->decimal('quoted_total_amount', 14, 2)->nullable()->after('quoted_shipping_fee');
            $table->text('quote_notes')->nullable()->after('quoted_total_amount');
            $table->foreignId('quoted_by')->nullable()->after('quote_notes')->constrained('users')->nullOnDelete();
            $table->dateTime('quoted_at')->nullable()->after('quoted_by');
            $table->dateTime('customer_approved_at')->nullable()->after('quoted_at');
            $table->string('payment_status', 30)->default('UNPAID')->after('status');
            $table->string('preparation_status', 30)->default('NOT_STARTED')->after('payment_status');
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->after('customer_id')->constrained('orders')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('quoted_by');
            $table->dropColumn([
                'order_type',
                'transport_mode',
                'incoterms',
                'quoted_shipping_fee',
                'quoted_total_amount',
                'quote_notes',
                'quoted_at',
                'customer_approved_at',
                'payment_status',
                'preparation_status',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'moq',
                'currency',
                'producer_name',
                'packaging_info',
                'weight_kg',
                'dimensions_cm',
                'certification_info',
                'is_quote_only',
            ]);
        });
    }
};
