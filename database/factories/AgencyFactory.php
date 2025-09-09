<?php

namespace Database\Factories;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\Factory;

class AgencyFactory extends Factory
{
    protected $model = Agency::class;

    public function definition()
    {
        return [
            'agency_crm_id' => $this->faker->randomDigitNotNull(),
            'name' => $this->faker->company(),
            'photo' => $this->faker->imageUrl(),
            'address' => $this->faker->address(),
            'whatsapp' => $this->faker->tollFreePhoneNumber(),
            'email' => $this->faker->unique()->safeEmail()
        ];
    }
}
