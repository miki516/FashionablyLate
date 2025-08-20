<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'gender' => $this->faker->randomElement([1, 2, 3]),
            'email' => $this->faker->safeEmail,
            'tel' => (string)$this->faker->phoneNumber, // 1〜5桁の数字のみ
            'address' => $this->faker->address,
            'building' => $this->faker->optional()->secondaryAddress(),
            'detail' => $this->faker->text(50),
            'category_id' => $this->faker->numberBetween(1, 5), 
        ];
    }
}
