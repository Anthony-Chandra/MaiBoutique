<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ItemsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'image' => 'Clothes'.$this->faker->numberBetween(1, 9).'.jpg',
            'name' => ucfirst($this->faker->word())." ".ucfirst($this->faker->word()),
            'description' => $this->faker->text(250),
            'price' => 10000,
            'stock' => $this->faker->randomNumber(5, false),
        ];
    }
}
