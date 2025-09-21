<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'name' => 'Ahmad Fauzi',
                'class' => 'X IPA 1',
                'birth_date' => '2007-01-15',
                'address' => 'Jl. Pendidikan No. 10',
                'village' => 'Cibedug',
                'contact' => '0812-3456-7890',
            ],
            [
                'name' => 'Siti Nurhaliza',
                'class' => 'X IPA 2',
                'birth_date' => '2007-03-03',
                'address' => 'Jl. Pelajar No. 15',
                'village' => 'Sukamaju',
                'contact' => '0813-4567-8901',
            ],
            [
                'name' => 'Budi Santoso',
                'class' => 'X IPS 1',
                'birth_date' => '2007-06-20',
                'address' => 'Jl. Cendekia No. 7',
                'village' => 'Mekarjaya',
                'contact' => '0814-5678-9012',
            ],
            [
                'name' => 'Dewi Lestari',
                'class' => 'XI IPA 1',
                'birth_date' => '2006-09-05',
                'address' => 'Jl. Belajar No. 20',
                'village' => 'Cibedug',
                'contact' => '0815-6789-0123',
            ],
            [
                'name' => 'Eko Prasetyo',
                'class' => 'XI IPA 2',
                'birth_date' => '2006-11-12',
                'address' => 'Jl. Ilmu No. 5',
                'village' => 'Sukamaju',
                'contact' => '0816-7890-1234',
            ],
            [
                'name' => 'Fatimah Az-Zahra',
                'class' => 'XI IPS 1',
                'birth_date' => '2006-02-28',
                'address' => 'Jl. Pengetahuan No. 12',
                'village' => 'Mekarjaya',
                'contact' => '0817-8901-2345',
            ],
            [
                'name' => 'Gatot Subroto',
                'class' => 'XII IPA 1',
                'birth_date' => '2005-05-08',
                'address' => 'Jl. Cerdas No. 8',
                'village' => 'Cibedug',
                'contact' => '0818-9012-3456',
            ],
            [
                'name' => 'Hana Pertiwi',
                'class' => 'XII IPA 2',
                'birth_date' => '2005-07-17',
                'address' => 'Jl. Pintar No. 25',
                'village' => 'Sukamaju',
                'contact' => '0819-0123-4567',
            ],
            [
                'name' => 'Irfan Hakim',
                'class' => 'XII IPS 1',
                'birth_date' => '2005-10-30',
                'address' => 'Jl. Genius No. 18',
                'village' => 'Mekarjaya',
                'contact' => '0820-1234-5678',
            ],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
