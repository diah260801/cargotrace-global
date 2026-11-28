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
        // Carriers table
        Schema::create('carriers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->string('mode', 20); // SEA, AIR, MULTIMODAL
            $table->string('contact')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // Locations (Ports & Airports)
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // e.g. IDJKT, SGSIN
            $table->string('name');
            $table->string('city');
            $table->string('country_code', 3);
            $table->string('country_name');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('timezone', 50)->default('UTC');
            $table->string('currency', 5)->default('USD');
            $table->decimal('customs_duty_rate', 5, 2)->default(0.00);
            $table->boolean('is_origin')->default(false);
            $table->timestamps();
        });

        // Shipments table
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique(); // e.g. CT-2411-0001
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('handler_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->restrictOnDelete();
            $table->foreignId('origin_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('destination_id')->constrained('locations')->restrictOnDelete();
            $table->string('cargo_type');
            $table->decimal('weight_kg', 12, 2);
            $table->decimal('volume_m3', 10, 2);
            $table->dateTime('expected_departure');
            $table->dateTime('expected_arrival');
            $table->dateTime('actual_arrival')->nullable();
            $table->integer('manual_shift_hours')->default(0);
            $table->string('status', 30)->default('CREATED'); // CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, CANCELLED
            $table->string('share_token', 64)->nullable()->unique();
            $table->timestamps();
        });

        // Shipment items
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->string('description');
            $table->string('hs_code', 20)->nullable();
            $table->integer('quantity')->default(1);
            $table->string('unit', 20)->default('pcs');
            $table->decimal('unit_value', 12, 2)->default(0.00);
            $table->decimal('total_value', 12, 2)->default(0.00);
            $table->timestamps();
        });

        // Tracking events (append-only: created_at only, no updated_at!)
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->string('kind', 20)->default('NORMAL'); // NORMAL, EXCEPTION
            $table->string('status_at_time', 30);
            $table->string('location_name');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('milestone_percentage')->nullable(); // 25, 50, 75, 100
            $table->text('description');
            $table->dateTime('recorded_at');
            $table->timestamp('created_at')->useCurrent();
        });

        // Shipment exceptions
        Schema::create('shipment_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->string('type', 40); // CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION, DAMAGED, MISROUTED, DOCUMENTATION_ISSUE
            $table->string('severity', 20); // LOW, MEDIUM, HIGH
            $table->integer('delay_hours')->default(0);
            $table->string('status', 30)->default('OPEN'); // OPEN, INVESTIGATING, RESOLVED
            $table->text('description');
            $table->dateTime('resolved_at')->nullable();
            $table->timestamps();
        });

        // User notifications
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('shipment_id')->nullable()->constrained('shipments')->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->string('type', 30)->default('STATUS_CHANGE');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // Audit logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // News items
        Schema::create('news_items', function (Blueprint $table) {
            $table->id();
            $table->string('url', 500)->unique();
            $table->string('title', 300);
            $table->text('image_url')->nullable();
            $table->string('source', 100);
            $table->string('region', 10); // 'id', 'intl'
            $table->string('category', 100);
            $table->text('summary');
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_items');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('shipment_exceptions');
        Schema::dropIfExists('tracking_events');
        Schema::dropIfExists('shipment_items');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('carriers');
    }
};
