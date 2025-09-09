<?php

namespace Database\Factories;

use App\Models\AgencyDepartment;
use Illuminate\Database\Eloquent\Factories\Factory;

class AgencyDepartmentFactory extends Factory
{
    protected $model = AgencyDepartment::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->email()
        ];
    }
}
