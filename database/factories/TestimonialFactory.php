<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'testimonial' => $this->faker->sentence,
            'display_on_home_page' => 1,
            'display_on_announce_page' => 1
        ];
    }
}
