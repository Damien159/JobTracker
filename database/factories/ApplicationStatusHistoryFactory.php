<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\ApplicationStatusHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ApplicationStatusHistory> */
class ApplicationStatusHistoryFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'status' => 'beworben',
            'changed_at' => now(),
        ];
    }
}
