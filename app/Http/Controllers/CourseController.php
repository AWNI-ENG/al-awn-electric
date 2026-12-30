<?php

namespace App\Http\Controllers;

class CourseController extends Controller
{
    private function getCourses(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Arabic Reading Basics',
                'stage' => 'primary',
                'instructor' => 'Ms. Rana Khalil',
                'price' => 40,
                'duration' => '6 weeks',
                'description' => 'Helps young learners read short words and sentences with confidence.',
            ],
            [
                'id' => 2,
                'title' => 'Fun with Mathematics',
                'stage' => 'primary',
                'instructor' => 'Mr. Omar Nasser',
                'price' => 65,
                'duration' => '8 weeks',
                'description' => 'Addition, subtraction and multiplication through games and daily examples.',
            ],
            [
                'id' => 3,
                'title' => 'Science Experiments at Home',
                'stage' => 'preparatory',
                'instructor' => 'Ms. Huda Barghouti',
                'price' => 60,
                'duration' => '10 weeks',
                'description' => 'Simple experiments that explain matter, energy and living things.',
            ],
            [
                'id' => 4,
                'title' => 'English Grammar Essentials',
                'stage' => 'preparatory',
                'instructor' => 'Mr. Yazan Saleh',
                'price' => 35,
                'duration' => '8 weeks',
                'description' => 'Tenses, sentence structure and common mistakes, with weekly practice.',
            ],
            [
                'id' => 5,
                'title' => 'Tawjihi Physics Intensive',
                'stage' => 'secondary',
                'instructor' => 'Dr. Layla Haddad',
                'price' => 120,
                'duration' => '14 weeks',
                'description' => 'A full review of the Tawjihi physics curriculum with solved exam questions.',
            ],
            [
                'id' => 6,
                'title' => 'Introduction to Programming',
                'stage' => 'university',
                'instructor' => 'Mr. Khaled Zaid',
                'price' => 150,
                'duration' => '12 weeks',
                'description' => 'Variables, conditions, loops and functions for first-year students.',
            ],
        ];
    }

    public function index()
    {
        return view('courses.index', [
            'courses' => $this->getCourses(),
            'heading' => 'All Courses',
        ]);
    }

    public function show($id)
    {
        $courses = $this->getCourses();

        foreach ($courses as $course) {
            if ($course['id'] == $id) {
                return view('courses.show', ['course' => $course]);
            }
        }

        abort(404);
    }

    public function byStage($stage)
    {
        $result = [];

        foreach ($this->getCourses() as $course) {
            if ($course['stage'] == $stage) {
                $result[] = $course;
            }
        }

        return view('courses.index', [
            'courses' => $result,
            'heading' => ucfirst($stage) . ' Courses',
        ]);
    }
}
