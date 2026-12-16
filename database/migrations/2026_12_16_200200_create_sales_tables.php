<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->morphs('bookable');
            $table->foreignId('trip_departure_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone', 32);
            $table->string('country', 80)->nullable();
            $table->unsignedSmallInteger('adults')->default(1);
            $table->unsignedSmallInteger('children')->default(0);
            $table->date('preferred_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('estimated_total', 10, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->string('locale', 5)->default('en');
            $table->string('source', 20)->default('website');
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
            $table->index('email');
        });

        Schema::create('trip_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->date('arrival_date');
            $table->date('departure_date');
            $table->unsignedSmallInteger('adults')->default(2);
            $table->unsignedSmallInteger('children')->default(0);
            $table->string('budget_range', 20);
            $table->string('accommodation', 20)->nullable();
            $table->string('other_destinations')->nullable();
            $table->json('experiences')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 32);
            $table->text('requirements')->nullable();
            $table->string('status', 20)->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('next_follow_up_at')->nullable();
            $table->string('locale', 5)->default('en');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
            $table->index('next_follow_up_at');
        });

        Schema::create('destination_trip_request', function (Blueprint $table) {
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trip_request_id')->constrained()->cascadeOnDelete();
            $table->primary(['destination_id', 'trip_request_id']);
        });

        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('topic', 40)->nullable();
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('locale', 5)->default('en');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
        });

        Schema::create('internal_notes', function (Blueprint $table) {
            $table->id();
            $table->morphs('notable');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('locale', 5)->default('en');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['newsletter_subscribers', 'internal_notes', 'contact_inquiries', 'destination_trip_request', 'trip_requests', 'bookings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
