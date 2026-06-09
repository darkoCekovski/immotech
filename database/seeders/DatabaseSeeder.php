<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\Property;
use App\Models\RentalDetail;
use App\Models\Valuation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed accounts
        $admin = User::create([
            'name' => 'Admin ImmoTech', 'email' => 'admin@immotech.com',
            'password' => Hash::make('password'), 'role' => 'admin',
            'email_verified_at' => now(), 'is_verified' => true,
            'phone' => '+33 1 23 45 67 89', 'locale' => 'en', 'theme' => 'system',
        ]);
        $agent = User::create([
            'name' => 'Sophie Moreau', 'email' => 'agent@immotech.com',
            'password' => Hash::make('password'), 'role' => 'agent',
            'email_verified_at' => now(), 'is_verified' => true,
            'agency_name' => 'ImmoTech Paris', 'license_number' => 'CPI-75-2024-001',
            'phone' => '+33 6 12 34 56 78', 'locale' => 'en', 'theme' => 'system',
        ]);
        User::create([
            'name' => 'Marc Dupont', 'email' => 'user@immotech.com',
            'password' => Hash::make('password'), 'role' => 'seller',
            'email_verified_at' => now(), 'locale' => 'en', 'theme' => 'system',
        ]);

        // Extra users
        $users = User::factory(20)->create();
        $allAgents = collect([$agent])->merge($users->where('role','agent'));

        // Featured properties (assigned to agent)
        Property::factory(8)->featured()->recycle($agent)->create();

        // Sale properties
        Property::factory(40)->active()->forSale()->recycle($users->merge([$agent]))->create();

        // Rental properties with rental details
        $rentals = Property::factory(30)->active()->forRent()->recycle($users->merge([$agent]))->create();
        foreach ($rentals as $r) {
            RentalDetail::create([
                'property_id' => $r->id,
                'monthly_rent' => $r->price,
                'charges' => fake()->numberBetween(50, 300),
                'deposit' => $r->price,
                'agency_fees' => fake()->numberBetween(500, 2000),
                'rental_period' => fake()->randomElement(['long_term','long_term','short_term']),
                'available_from' => fake()->dateTimeBetween('now', '+3 months'),
                'furnished' => fake()->boolean(60),
                'pets_allowed' => fake()->boolean(40),
                'min_lease_months' => fake()->randomElement([1,6,12]),
                'included_utilities' => fake()->randomElements(['water','electricity','internet','heating'], rand(0,3)),
            ]);
        }

        // Purchase requests
        Property::factory(15)->recycle($users)->state(['listing_type'=>'purchase_request','status'=>'active','published_at'=>now()->subDays(rand(1,60))])->create();

        // Valuations
        Valuation::factory(10)->create();

        $this->command->info('✅ Database seeded!');
        $this->command->table(
            ['Role','Email','Password'],
            [['Admin','admin@immotech.com','password'],['Agent','agent@immotech.com','password'],['User','user@immotech.com','password']]
        );
    }
}
