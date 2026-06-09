<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rental_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->unique()->constrained()->onDelete('cascade');
            $table->decimal('monthly_rent', 10, 2);
            $table->decimal('charges', 10, 2)->default(0);
            $table->decimal('deposit', 10, 2)->default(0);
            $table->decimal('agency_fees', 10, 2)->default(0);
            $table->enum('rental_period', ['short_term','long_term','seasonal'])->default('long_term');
            $table->date('available_from')->nullable();
            $table->boolean('furnished')->default(false);
            $table->boolean('pets_allowed')->default(false);
            $table->integer('min_lease_months')->default(12);
            $table->json('included_utilities')->nullable();
            $table->timestamps();
        });
        
        Schema::create('valuations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('requester_name');
            $table->string('requester_email');
            $table->string('requester_phone', 30)->nullable();
            $table->string('property_address');
            $table->string('city');
            $table->enum('property_type', ['apartment','house','villa','studio','commercial','land','office','warehouse']);
            $table->decimal('surface_area', 10, 2);
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(0);
            $table->year('construction_year')->nullable();
            $table->enum('condition', ['excellent','good','fair','needs_renovation'])->default('good');
            $table->json('features')->nullable();
            $table->text('additional_notes')->nullable();
            $table->enum('valuation_purpose', ['sell','rent','purchase','insurance','other'])->default('sell');
            $table->decimal('estimated_min', 15, 2)->nullable();
            $table->decimal('estimated_max', 15, 2)->nullable();
            $table->decimal('estimated_value', 15, 2)->nullable();
            $table->text('valuation_notes')->nullable();
            $table->foreignId('valuated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('valuated_at')->nullable();
            $table->enum('status', ['pending','in_review','completed','cancelled'])->default('pending');
            $table->timestamps();
        });
        
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id','property_id']);
        });
        
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sender_name');
            $table->string('sender_email');
            $table->string('sender_phone', 30)->nullable();
            $table->text('message');
            $table->enum('type', ['info','visit','offer','other'])->default('info');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->enum('status', ['new','replied','closed'])->default('new');
            $table->timestamps();
        });
        
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('visitor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('visitor_name');
            $table->string('visitor_email');
            $table->string('visitor_phone', 30)->nullable();
            $table->dateTime('scheduled_at');
            $table->integer('duration_minutes')->default(60);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending','confirmed','done','cancelled'])->default('pending');
            $table->timestamps();
        });
        
        Schema::create('search_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->json('filters');
            $table->enum('frequency', ['instant','daily','weekly'])->default('daily');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamps();
        });
    }
    
    public function down(): void {
        Schema::dropIfExists('search_alerts');
        Schema::dropIfExists('visits');
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('valuations');
        Schema::dropIfExists('rental_details');
    }
};
