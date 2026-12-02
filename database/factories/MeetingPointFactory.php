<?php

namespace Database\Factories;

use App\Models\MeetingPoint;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeetingPointFactory extends Factory
{
    protected $model = MeetingPoint::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'address' => $this->faker->address(),
        ];
    }
}