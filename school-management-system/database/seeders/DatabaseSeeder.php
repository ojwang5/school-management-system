<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\ClassLevel;
use App\Models\Subject;
use App\Models\SchoolSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $roles = ['admin', 'teacher', 'bursar', 'student', 'parent'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@school.ug'],
            [
                'name'     => 'System Administrator',
                'password' => Hash::make('admin123'),
                'phone'    => '+256700000001',
                'status'   => 'active',
            ]
        );
        $admin->assignRole('admin');

        // Create teacher user
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@school.ug'],
            [
                'name'     => 'John Mukasa',
                'password' => Hash::make('teacher123'),
                'phone'    => '+256700000002',
                'status'   => 'active',
            ]
        );
        $teacher->assignRole('teacher');

        // Create bursar user
        $bursar = User::firstOrCreate(
            ['email' => 'bursar@school.ug'],
            [
                'name'     => 'Sarah Nankya',
                'password' => Hash::make('bursar123'),
                'phone'    => '+256700000003',
                'status'   => 'active',
            ]
        );
        $bursar->assignRole('bursar');

        // School settings
        SchoolSetting::firstOrCreate(
            ['id' => 1],
            [
                'name'     => 'Kampala Senior Secondary School',
                'motto'    => 'Knowledge, Excellence, Service',
                'address'  => 'Plot 15, Kampala Road, Kampala, Uganda',
                'phone'    => '+256414123456',
                'email'    => 'info@kampalaschool.ug',
                'website'  => 'https://kampalaschool.ug',
                'currency' => 'UGX',
            ]
        );

        // Academic year
        $year = AcademicYear::firstOrCreate(
            ['name' => '2024-2025'],
            [
                'start_date' => '2024-01-01',
                'end_date'   => '2024-12-31',
                'is_current' => true,
            ]
        );

        // Terms
        $termData = [
            ['name' => 'Term 1', 'start_date' => '2024-01-08', 'end_date' => '2024-04-05', 'is_current' => false],
            ['name' => 'Term 2', 'start_date' => '2024-05-06', 'end_date' => '2024-08-02', 'is_current' => false],
            ['name' => 'Term 3', 'start_date' => '2024-09-02', 'end_date' => '2024-12-06', 'is_current' => true],
        ];

        foreach ($termData as $td) {
            Term::firstOrCreate(
                ['name' => $td['name'], 'academic_year_id' => $year->id],
                array_merge($td, ['academic_year_id' => $year->id])
            );
        }

        // Classes
        $classes = [
            ['name' => 'Senior 1', 'stream' => 'A', 'capacity' => 40],
            ['name' => 'Senior 1', 'stream' => 'B', 'capacity' => 40],
            ['name' => 'Senior 2', 'stream' => 'A', 'capacity' => 40],
            ['name' => 'Senior 3', 'stream' => 'A', 'capacity' => 40],
            ['name' => 'Senior 4', 'stream' => 'A', 'capacity' => 35],
            ['name' => 'Senior 5', 'stream' => 'Arts', 'capacity' => 35],
            ['name' => 'Senior 6', 'stream' => 'Arts', 'capacity' => 30],
        ];

        foreach ($classes as $cls) {
            ClassLevel::firstOrCreate(
                ['name' => $cls['name'], 'stream' => $cls['stream']],
                $cls
            );
        }

        // Subjects
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH101', 'is_elective' => false],
            ['name' => 'English Language', 'code' => 'ENG101', 'is_elective' => false],
            ['name' => 'Physics', 'code' => 'PHY101', 'is_elective' => false],
            ['name' => 'Chemistry', 'code' => 'CHEM101', 'is_elective' => false],
            ['name' => 'Biology', 'code' => 'BIO101', 'is_elective' => false],
            ['name' => 'History', 'code' => 'HIST101', 'is_elective' => true],
            ['name' => 'Geography', 'code' => 'GEO101', 'is_elective' => true],
            ['name' => 'Agriculture', 'code' => 'AGRI101', 'is_elective' => true],
            ['name' => 'Fine Art', 'code' => 'ART101', 'is_elective' => true],
            ['name' => 'Computer Studies', 'code' => 'COMP101', 'is_elective' => true],
            ['name' => 'Religious Education', 'code' => 'RE101', 'is_elective' => false],
            ['name' => 'Kiswahili', 'code' => 'KIS101', 'is_elective' => true],
        ];

        foreach ($subjects as $sub) {
            Subject::firstOrCreate(['code' => $sub['code']], $sub);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: admin@school.ug / admin123');
        $this->command->info('Teacher login: teacher@school.ug / teacher123');
        $this->command->info('Bursar login: bursar@school.ug / bursar123');
    }
}
