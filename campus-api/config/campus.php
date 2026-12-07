<?php

declare(strict_types=1);

return [
     'institution_name' => env('CAMPUS_INSTITUTION_NAME', 'Campus University'),

     'registration' => [
          'open' => filter_var(
               env('CAMPUS_REGISTRATION_OPEN', true),
               FILTER_VALIDATE_BOOL
          ),
          'max_courses_per_student' => (int) env('CAMPUS_MAX_COURSES_PER_STUDENT', 6),
          'max_credits_per_student' => (int) env('CAMPUS_MAX_CREDITS_PER_STUDENT', 21),
     ],

     'pagination' => [
          'default_per_page' => 15,
          'max_per_page' => 100,
     ],
];



// It centralizes campus-specific settings instead of scattering them throughout the application.

// For example:
// - Institution name: Campus University.
// - Registration: Open by default.
// - Maximum courses per student: 6.
// - Maximum credits per student: 21.
// - Default pagination: 15 records per page.