<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    private $productNames = [
        'Wireless Bluetooth Headphones',
        'Portable Phone Charger',
        'USB-C Fast Charging Cable',
        'Laptop Stand',
        '4K Web Camera',
        'Mechanical Keyboard',
        'Wireless Mouse',
        'External Hard Drive',
        'LED Desk Lamp',
        'Phone Screen Protector',
        'Smartphone Case',
        'Tablet Holder',
        'HDMI Cable 2.0',
        'Portable Speaker',
        'Smart Watch Band',
        'Computer Monitor Stand',
        'Cooling Laptop Pad',
        'USB Hub 3.0',
        'Wireless Charger Pad',
        'Audio Equalizer',
        'Cotton T-Shirt',
        'Denim Jeans',
        'Winter Jacket',
        'Running Shoes',
        'Casual Sneakers',
        'Wool Sweater',
        'Athletic Shorts',
        'Leather Belt',
        'Sports Socks',
        'Gym Bag',
        'Baseball Cap',
        'Summer Dress',
        'Formal Business Shirt',
        'Classic Novels Collection',
        'Self-Help Book',
        'Cooking Recipe Book',
        'Technical Programming Guide',
        'Biography',
        'Science Fiction Novel',
        'Business Strategy Book',
        'History & Culture Book',
        'Art & Design Book',
        'Mystery Thriller',
        'Travel Guide',
        'Indoor Plant Pot',
        'Decorative Wall Mirror',
        'Table Lamp',
        'Area Rug',
        'Throw Pillow',
        'Picture Frame',
        'Garden Tool Set',
        'Flower Planter',
        'Outdoor String Lights',
        'Desk Organizer',
        'Shelving Unit',
        'Door Mat',
        'Candle Set',
        'Yoga Mat',
        'Dumbbells Set',
        'Resistance Bands',
        'Jump Rope',
        'Basketball',
        'Tennis Racket',
        'Bicycle Helmet',
        'Skateboard',
        'Roller Skates',
        'Camping Tent',
        'Hiking Backpack',
        'Sports Water Bottle',
        'Fitness Tracker Watch',
        'Exercise Bike',
        'Treadmill'
    ];

    private $descriptions = [
        'High-quality product with excellent performance and durability.',
        'Premium item designed for maximum comfort and functionality.',
        'Advanced technology featuring cutting-edge innovations.',
        'Professional-grade equipment suitable for any environment.',
        'Reliable solution offering superior value and reliability.',
        'Innovative design combining style and practicality.',
        'Durable construction built to last for years.',
        'Ergonomic design for maximum comfort during extended use.',
        'Top-rated product trusted by thousands of customers.',
        'Excellent choice for both professionals and enthusiasts.',
        'Lightweight and portable for convenient on-the-go use.',
        'Premium materials ensuring long-lasting performance.',
        'Easy to use with intuitive controls and clear instructions.',
        'Versatile product suitable for multiple applications.',
        'Energy-efficient design helping you save on costs.',
    ];

    public function definition(): array
    {
        $name = $this->productNames[array_rand($this->productNames)];
        $baseSlug = str()->slug($name);
        
        // Generate 2-3 English descriptions
        $descriptions = [];
        for ($i = 0; $i < random_int(2, 3); $i++) {
            $descriptions[] = $this->descriptions[array_rand($this->descriptions)];
        }
        
        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => $baseSlug . '-' . uniqid(),
            'description' => implode(' ', $descriptions),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'cost' => $this->faker->randomFloat(2, 5, 250),
            'stock' => $this->faker->numberBetween(0, 100),
            'views' => $this->faker->numberBetween(0, 1000),
            'sales' => $this->faker->numberBetween(0, 200),
            'is_active' => $this->faker->boolean(90),
            'image' => null,
        ];
    }

    public function inStock(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'stock' => $this->faker->numberBetween(10, 100),
            ];
        });
    }

    public function inactive(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }
}
