<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Contact> */
class ContactFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'company_id' => \App\Models\Company::factory(),
            'user_id' => fn (array $attributes) => \App\Models\Company::whereKey($attributes['company_id'])->value('user_id'),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
        ];
    }
}
