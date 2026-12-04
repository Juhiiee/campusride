<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EligibleStudentsSeeder extends Seeder
{
    /**
     * Seed the eligible student records for CampusRide demo.
     */
    public function run(): void
    {
        $students = [
            [
                'enrollment_number' => 'SU2026001',
                'student_name' => 'Aarav Patel',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026002',
                'student_name' => 'Diya Shah',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026003',
                'student_name' => 'Rohan Mehta',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026004',
                'student_name' => 'Ananya Joshi',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026005',
                'student_name' => 'Krish Desai',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026006',
                'student_name' => 'Meera Trivedi',
                'department' => 'Commerce',
                'program' => 'MCom',
            ],
            [
                'enrollment_number' => 'SU2026007',
                'student_name' => 'Devanshi Vora',
                'department' => 'Commerce',
                'program' => 'MCom',
            ],
            [
                'enrollment_number' => 'SU2026008',
                'student_name' => 'Harsh Pandya',
                'department' => 'Management',
                'program' => 'MBA',
            ],
            [
                'enrollment_number' => 'SU2026009',
                'student_name' => 'Isha Bhatt',
                'department' => 'Management',
                'program' => 'MBA',
            ],
            [
                'enrollment_number' => 'SU2026010',
                'student_name' => 'Vivaan Shah',
                'department' => 'Science',
                'program' => 'MSc',
            ],

            [
                'enrollment_number' => 'SU2026011',
                'student_name' => 'Niyati Patel',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026012',
                'student_name' => 'Dhruv Shah',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026013',
                'student_name' => 'Krisha Mehta',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026014',
                'student_name' => 'Parth Joshi',
                'department' => 'Computer Science',
                'program' => 'MCA',
            ],
            [
                'enrollment_number' => 'SU2026015',
                'student_name' => 'Riya Desai',
                'department' => 'Commerce',
                'program' => 'MCom',
            ],
            [
                'enrollment_number' => 'SU2026016',
                'student_name' => 'Yash Trivedi',
                'department' => 'Commerce',
                'program' => 'MCom',
            ],
            [
                'enrollment_number' => 'SU2026017',
                'student_name' => 'Mahi Vora',
                'department' => 'Management',
                'program' => 'MBA',
            ],
            [
                'enrollment_number' => 'SU2026018',
                'student_name' => 'Neel Pandya',
                'department' => 'Management',
                'program' => 'MBA',
            ],
            [
                'enrollment_number' => 'SU2026019',
                'student_name' => 'Kavya Bhatt',
                'department' => 'Science',
                'program' => 'MSc',
            ],
            [
                'enrollment_number' => 'SU2026020',
                'student_name' => 'Arjun Patel',
                'department' => 'Science',
                'program' => 'MSc',
            ],
        ];

        foreach ($students as $student) {
            DB::table('eligible_students')->updateOrInsert(
                [
                    'enrollment_number' => $student['enrollment_number'],
                ],
                $student
            );
        }
    }
}
