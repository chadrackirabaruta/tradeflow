<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word,
            'description' => $this->faker->sentence,
            'price' => $this->faker->randomFloat(2, 10, 1000), // Adjust the range as needed
            'quantity_available' => $this->faker->numberBetween(1, 100), // Adjust the range as needed
            'category_id' => function () {
                return \App\Models\Category::factory()->create()->id;
            },
            'supplier_id' => function () {
                return \App\Models\Supplier::factory()->create()->id;
            },
        ];
    }
}
