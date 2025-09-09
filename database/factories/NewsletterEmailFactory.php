<?php

namespace Database\Factories;

use App\Models\NewsletterEmail;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class NewsletterEmailFactory extends Factory
{
    protected $model = NewsletterEmail::class;

    public function definition()
    {
        return [
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
