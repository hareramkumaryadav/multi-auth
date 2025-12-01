<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\User;
class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
       // Example: assign random courses to users
        $users = User::all();
        $courses = Course::all();

        foreach ($users as $user) {
            $user->instructedCourses()->attach(
                $courses->random(rand(1, 3))->pluck('id')->toArray()
            );
        }
    }
}
