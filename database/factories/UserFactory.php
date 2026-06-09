<?php
namespace Database\Factories;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
class UserFactory extends Factory {
    protected $model = User::class;
    public function definition(): array {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
            'role' => fake()->randomElement(['agent','seller','buyer','buyer','buyer']),
            'phone' => fake()->phoneNumber(),
            'bio' => fake()->optional()->sentence(),
            'is_verified' => fake()->boolean(40),
            'agency_name' => fake()->optional(0.3)->company(),
            'license_number' => fake()->optional(0.2)->bothify('CPI-##-????-###'),
            'locale' => fake()->randomElement(['en','en','en','mk','sr','hr','bg']),
            'theme' => 'system',
        ];
    }
    public function unverified(): static { return $this->state(fn(array $a) => ['email_verified_at' => null]); }
}
