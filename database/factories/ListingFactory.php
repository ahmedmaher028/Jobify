<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->randomElement([
                'Full stack Laravel Developer',
                'Software Engineer',
                'Laravel/LAMP Stack Senior Developer',
                'Backend Developer',
                'Frontend Engineer',
                'DevOps Engineer',
            ]),
            'tags' => implode(', ', $this->faker->randomElements([
                'Laravel', 'PHP', 'Backend', 'Frontend', 'API', 'Vue', 'React', 'MySQL',
            ], 3)),
            'company' => $this->faker->company(),
            'email' => $this->faker->companyEmail(),
            'website' => $this->faker->url(),
            'location' => $this->faker->city(),
            'description' => $this->faker->paragraph(5),
        ];
    }
}
