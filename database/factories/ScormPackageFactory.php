<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScormPackage>
 */
class ScormPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title' => fake()->sentence(3),
            'version' => fake()->randomElement(['1.2', '2004']),
            'identifier' => fake()->uuid(),
            'entry_point' => 'index.html',
            'file_path' => 'scorm/packages/'.fake()->uuid().'.zip',
            'extracted_path' => 'scorm/extracted/'.fake()->numberBetween(1, 1000),
            'manifest_data' => [
                'identifier' => fake()->uuid(),
                'version' => '1.0',
                'title' => fake()->sentence(2),
                'organizations' => [],
                'resources' => [],
            ],
            'sco_data' => [
                [
                    'identifier' => 'sco1',
                    'title' => fake()->sentence(2),
                    'launch_url' => 'index.html',
                    'resource_identifier' => fake()->uuid(),
                ],
            ],
            'status' => fake()->randomElement(['pending', 'processing', 'ready', 'error']),
            'error_message' => null,
        ];
    }

    public function ready(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ready',
            'error_message' => null,
        ]);
    }

    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'processing',
            'error_message' => null,
        ]);
    }

    public function error(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'error',
            'error_message' => fake()->sentence(),
        ]);
    }
}
