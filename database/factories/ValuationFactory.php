<?php
namespace Database\Factories;
use App\Models\Valuation;
use Illuminate\Database\Eloquent\Factories\Factory;
class ValuationFactory extends Factory {
    protected $model = Valuation::class;
    public function definition(): array {
        return [
            'requester_name' => fake()->name(),
            'requester_email' => fake()->safeEmail(),
            'requester_phone' => fake()->phoneNumber(),
            'property_address' => fake()->streetAddress(),
            'city' => fake()->randomElement(['Paris','Lyon','Marseille','Bordeaux','Nice']),
            'property_type' => fake()->randomElement(['apartment','house','villa','studio']),
            'surface_area' => fake()->numberBetween(30, 300),
            'bedrooms' => fake()->numberBetween(1, 5),
            'bathrooms' => fake()->numberBetween(1, 3),
            'construction_year' => fake()->numberBetween(1960, 2020),
            'condition' => fake()->randomElement(['excellent','good','fair','needs_renovation']),
            'valuation_purpose' => fake()->randomElement(['sell','rent','purchase']),
            'status' => fake()->randomElement(['pending','pending','in_review','completed']),
        ];
    }
}
