<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'price' => $this->faker->randomFloat(2, 10, 100),
            'stock' => $this->faker->numberBetween(5, 50),
            'sold_count' => $this->faker->numberBetween(0, 100), // Top Seller
            'is_promo' => $this->faker->boolean(20), // 20% chance jadi promo
            'description' => $this->faker->paragraph(),
            'cover_image' => 'default-book.jpg',
        ];
    }
}
