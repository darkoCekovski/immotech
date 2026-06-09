<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('listing_type', ['sale','rental','purchase_request'])->default('sale');
            $table->enum('property_type', ['apartment','house','villa','studio','commercial','land','office','warehouse']);
            $table->enum('status', ['draft','active','under_offer','sold','rented','archived'])->default('draft');
            $table->string('address');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('country')->default('France');
            $table->string('zip_code', 20)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('price', 15, 2);
            $table->string('currency', 5)->default('EUR');
            $table->decimal('price_per_sqm', 10, 2)->nullable();
            $table->boolean('price_negotiable')->default(false);
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(0);
            $table->decimal('surface_area', 10, 2)->nullable();
            $table->decimal('land_area', 10, 2)->nullable();
            $table->integer('floor_number')->nullable();
            $table->integer('total_floors')->nullable();
            $table->integer('parking_spaces')->default(0);
            $table->year('construction_year')->nullable();
            $table->enum('energy_class', ['A','B','C','D','E','F','G'])->nullable();
            $table->enum('ges_class', ['A','B','C','D','E','F','G'])->nullable();
            $table->json('features')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('images')->nullable();
            $table->string('virtual_tour_url')->nullable();
            $table->string('video_url')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('favorites_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
            
            $table->index(['listing_type','status','city']);
            $table->index(['price','bedrooms']);
            $table->index('is_featured');
        });
    }
    
    public function down(): void { 
        Schema::dropIfExists('properties'); 
    }
};
