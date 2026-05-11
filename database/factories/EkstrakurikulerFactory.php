<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EkstrakurikulerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_siswa' => $this->faker->name(),
            'kelas' => 'Kelas ' . rand(1,6),
            'ekstrakurikuler' => $this->faker->randomElement(['Pramuka','Olahraga','Kesenian']),
            'hari_latihan' => $this->faker->randomElement(['Senin','Rabu','Jumat']),
            'status_keaktifan' => $this->faker->randomElement(['aktif','nonaktif']),
        ];
    }
}