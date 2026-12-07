<?php

namespace Database\Factories;

use App\Models\Tasks;
use Illuminate\Database\Eloquent\Factories\Factory;

class TasksFactory extends Factory
{
    protected $model = Tasks::class;

    public function definition(): array
    {
        return [
            'project_id' => ProjectsFactory::factory(),
            'task' => $this->faker->sentence(),
            'priority' => $this->faker->unique()->numberBetween(1, 5),
        ];
    }
}
