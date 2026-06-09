<?php
namespace Database\Factories;
use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    private array $cities = [
        ['Paris', '75001', 'France', 48.8566, 2.3522],
        ['Lyon', '69001', 'France', 45.7640, 4.8357],
        ['Marseille', '13001', 'France', 43.2965, 5.3698],
        ['Bordeaux', '33000', 'France', 44.8378, -0.5792],
        ['Toulouse', '31000', 'France', 43.6047, 1.4442],
        ['Nice', '06000', 'France', 43.7102, 7.2620],
        ['Nantes', '44000', 'France', 47.2184, -1.5536],
        ['Strasbourg', '67000', 'France', 48.5734, 7.7521],
        ['Antibes', '06600', 'France', 43.5808, 7.1260],
        ['Cannes', '06400', 'France', 43.5528, 7.0174],
    ];

    private array $streetNames = [
        'Rue de la République', 'Avenue Victor Hugo', 'Boulevard Haussmann',
        'Rue du Commerce', 'Impasse des Lilas', 'Chemin des Vignes',
        'Allée des Roses', 'Rue Gambetta', 'Avenue de la Gare',
        'Rue de la Paix', 'Boulevard du Général de Gaulle', 'Rue Nationale',
    ];

    private array $coverImages = [
        'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?w=800',
        'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800',
        'https://images.unsplash.com/photo-1523217582562-09d0def993a6?w=800',
        'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800',
        'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800',
        'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800',
        'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800',
        'https://images.unsplash.com/photo-1570129477492-45c003edd2be?w=800',
        'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=800',
        'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800',
        'https://images.unsplash.com/photo-1583608205776-bfd35f0d9f83?w=800',
        'https://images.unsplash.com/photo-1577495508048-b635879837f1?w=800',
        'https://images.unsplash.com/photo-1518780664697-55e3ad937233?w=800',
        'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800',
        'https://images.unsplash.com/photo-1416331108676-a22ccbe8bc72?w=800',
        'https://images.unsplash.com/photo-1627234775-8c7e6f6b6071?w=800',
    ];

    public function definition(): array
    {
        $cityData = $this->faker->randomElement($this->cities);
        $listingType = $this->faker->randomElement(['sale','sale','sale','rental','rental','purchase_request']);
        $propertyType = $this->faker->randomElement(['apartment','apartment','house','villa','studio','commercial','land']);
        $bedrooms = match ($propertyType) {
            'studio' => 0,
            'apartment' => $this->faker->numberBetween(1,4),
            'house' => $this->faker->numberBetween(3,6),
            'villa' => $this->faker->numberBetween(4,8),
            default => $this->faker->numberBetween(0,3),
        };
        $surface = match ($propertyType) {
            'studio' => $this->faker->numberBetween(18,35),
            'apartment' => $this->faker->numberBetween(35,150),
            'house' => $this->faker->numberBetween(80,300),
            'villa' => $this->faker->numberBetween(150,600),
            'commercial' => $this->faker->numberBetween(50,500),
            'land' => $this->faker->numberBetween(200,5000),
            default => $this->faker->numberBetween(25,200),
        };
        $basePrice = match ($propertyType) {
            'studio' => $this->faker->numberBetween(80000,200000),
            'apartment' => $this->faker->numberBetween(150000,1200000),
            'house' => $this->faker->numberBetween(200000,2000000),
            'villa' => $this->faker->numberBetween(500000,5000000),
            'commercial' => $this->faker->numberBetween(100000,3000000),
            'land' => $this->faker->numberBetween(30000,500000),
            default => $this->faker->numberBetween(100000,800000),
        };
        $price = $listingType === 'rental' ? $this->faker->numberBetween(500,5000) : $basePrice;
        $title = $this->generateTitle($propertyType, $listingType, $cityData[0]);
        $features = $this->faker->randomElements(
            ['pool','garden','terrace','balcony','elevator','garage','cellar','furnished','sea_view','alarm','air_conditioning','heating'],
            $this->faker->numberBetween(2,7)
        );

        $cover = $this->faker->randomElement($this->coverImages);
        $galleryImages = $this->faker->randomElements($this->coverImages, $this->faker->numberBetween(3, 6));

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(6),
            'description' => $this->generateDescription($propertyType, $cityData[0], $surface, $bedrooms),
            'listing_type' => $listingType,
            'property_type' => $propertyType,
            'status' => $this->faker->randomElement(['active','active','active','active','draft','under_offer','sold']),
            'address' => $this->faker->numberBetween(1,200).' '.$this->faker->randomElement($this->streetNames),
            'city' => $cityData[0],
            'country' => $cityData[2],
            'zip_code' => $cityData[1],
            'latitude' => $cityData[3] + $this->faker->randomFloat(4,-0.05,0.05),
            'longitude' => $cityData[4] + $this->faker->randomFloat(4,-0.05,0.05),
            'price' => $price,
            'currency' => 'EUR',
            'price_per_sqm' => round($price / max($surface,1), 2),
            'price_negotiable' => $this->faker->boolean(30),
            'bedrooms' => $bedrooms,
            'bathrooms' => max(1, intdiv($bedrooms, 2) + 1),
            'surface_area' => $surface,
            'land_area' => in_array($propertyType, ['house','villa','land']) ? $surface * $this->faker->randomFloat(1, 1.2, 5) : null,
            'floor_number' => in_array($propertyType, ['apartment','studio']) ? $this->faker->numberBetween(0, 15) : null,
            'total_floors' => in_array($propertyType, ['apartment','studio']) ? $this->faker->numberBetween(3, 20) : null,
            'parking_spaces' => $this->faker->numberBetween(0, 2),
            'construction_year' => $this->faker->numberBetween(1960, 2023),
            'energy_class' => $this->faker->randomElement(['A','A','B','B','C','C','D','E','F']),
            'ges_class' => $this->faker->randomElement(['A','B','C','D','E','F']),
            'features' => $features,
            'cover_image' => $cover,
            'images' => $galleryImages,
            'is_featured' => $this->faker->boolean(20),
            'views_count' => $this->faker->numberBetween(0, 2000),
            'favorites_count' => $this->faker->numberBetween(0, 100),
            'published_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }

    private function generateTitle(string $type, string $listing, string $city): string
    {
        $typeMap = [
            'apartment' => 'Apartment',
            'house' => 'House',
            'villa' => 'Villa',
            'studio' => 'Studio',
            'commercial' => 'Commercial Space',
            'land' => 'Land Plot',
            'office' => 'Office Space',
            'warehouse' => 'Warehouse',
        ];
        $adjectives = ['Modern','Bright','Spacious','Charming','Luxurious','Cozy','Elegant','Beautiful','Renovated','Contemporary'];
        $adj = $this->faker->randomElement($adjectives);
        $typeName = $typeMap[$type] ?? $type;
        $listingWord = match ($listing) {
            'rental' => 'for Rent',
            'purchase_request' => 'Wanted',
            default => 'for Sale',
        };
        return "$adj $typeName $listingWord — $city";
    }

    private function generateDescription(string $type, string $city, float $surface, int $bedrooms): string
    {
        $descriptions = [
            "Discover this beautiful {$type} of {$surface}m² situated in the heart of {$city}. This property offers a perfect combination of modern comfort and elegance. The spacious living areas are bathed in natural light, creating a warm and inviting atmosphere. The kitchen is fully equipped with high-end appliances. {$bedrooms} bedrooms provide ample space for the whole family. The property is in excellent condition and ready to move in.",
            "Exceptional {$type} of {$surface}m² in one of {$city}'s most sought-after neighborhoods. This stunning property features premium finishes throughout, generous living spaces, and superb natural light. The open-plan kitchen and living area create the perfect entertaining space. Ideal for families or investors looking for a premium property in a prime location.",
            "Rare opportunity to acquire this magnificent {$type} spanning {$surface}m² in {$city}. Beautifully appointed throughout with quality materials, this property offers {$bedrooms} bedrooms, a spacious lounge, and modern bathroom facilities. The property is situated in a quiet street yet within easy reach of all local amenities, transport links, and schools.",
        ];
        return $this->faker->randomElement($descriptions);
    }

    public function active(): static {
        return $this->state(fn(array $a) => ['status'=>'active','published_at'=>now()->subDays(rand(1,90))]);
    }
    public function featured(): static {
        return $this->state(fn(array $a) => ['is_featured'=>true,'status'=>'active','published_at'=>now()->subDays(rand(1,30))]);
    }
    public function forSale(): static { return $this->state(fn(array $a) => ['listing_type'=>'sale']); }
    public function forRent(): static { return $this->state(fn(array $a) => ['listing_type'=>'rental']); }
}
