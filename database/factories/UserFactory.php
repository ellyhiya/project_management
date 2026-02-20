<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'status' => $this->faker->randomElement(['to-do', 'in-progress', 'done']),
            'category' => $this->faker->randomElement(['Backend', 'Frontend', 'Design', 'DevOps']),
            'due_date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'estimated_hours' => $this->faker->numberBetween(20, 200),
            'actual_hours' => $this->faker->numberBetween(0, 50),
            'is_archived' => false,
            'image_path' => null,
        ];
    }
}
