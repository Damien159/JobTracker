<?php

namespace Database\Factories;

use App\Models\Application;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Application> */
class ApplicationFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'company_id' => \App\Models\Company::factory(),
            'user_id' => fn (array $attributes) => \App\Models\Company::whereKey($attributes['company_id'])->value('user_id'),
            'job_title' => fake()->jobTitle(),
            'application_date' => fake()->dateTimeBetween('-6 months'),
            'application_type' => 'ausschreibung',
            'source' => fake()->randomElement(['linkedin', 'firmenwebsite', 'karriereportal', 'empfehlung', 'sonstiges']),
        ];
    }

    public function withStatus(string $status): static
    {
        return $this->afterCreating(function (Application $application) use ($status) {
            $application->statusHistories()->create(['status' => $status, 'changed_at' => now()]);
        });
    }
}
