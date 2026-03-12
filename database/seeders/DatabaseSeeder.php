<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

      
        $course = Course::create([
            'name' => 'Mathematics'
        ]);

        $teacher = Teacher::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'johndoe@gmail.com',
            'phone' => '0123456789',
        ]);

        $student = Student::create([
            'first_name' => 'Kotem',
            'last_name' => 'Junior',
            'date_of_birth' => '2005-05-15',
            'email' => 'kotem@gmail.com',
            'phone' => '0987654321',
        ]);

        $class = SchoolClass::create([
            'name' => 'Math 101'
        ]);
    }
}
