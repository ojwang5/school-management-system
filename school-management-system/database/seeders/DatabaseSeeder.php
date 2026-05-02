<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\School;
use App\Models\AcademicYear;
use App\Models\Term;
use App\Models\ClassLevel;
use App\Models\Subject;
use App\Models\SchoolSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $roles = ['super_admin', 'principal', 'headteacher', 'bursar', 'teacher', 'student', 'parent'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Super Admin (no school)
        $superAdmin = User::firstOrCreate(
            ['email' => 'hub@schoolhub.ug'],
            [
                'name'      => 'Hub Administrator',
                'password'  => Hash::make('hub@admin123'),
                'phone'     => '+256700000000',
                'school_id' => null,
                'status'    => 'active',
            ]
        );
        $superAdmin->assignRole('super_admin');

        // ─── School 1: Kampala Senior Secondary ───────────────────────────
        $school1 = School::firstOrCreate(
            ['email' => 'info@kampalaschool.ug'],
            [
                'name'              => 'Kampala Senior Secondary School',
                'motto'             => 'Knowledge, Excellence, Service',
                'address'           => 'Plot 15, Kampala Road, Kampala, Uganda',
                'phone'             => '+256414123456',
                'website'           => 'https://kampalaschool.ug',
                'currency'          => 'UGX',
                'subscription_plan' => 'premium',
                'status'            => 'active',
            ]
        );

        $principal1 = User::firstOrCreate(
            ['email' => 'principal@kampalaschool.ug'],
            [
                'name'      => 'Dr. James Okello',
                'password'  => Hash::make('principal123'),
                'phone'     => '+256700000001',
                'school_id' => $school1->id,
                'status'    => 'active',
            ]
        );
        $principal1->assignRole('principal');

        $bursar1 = User::firstOrCreate(
            ['email' => 'bursar@kampalaschool.ug'],
            [
                'name'      => 'Sarah Nankya',
                'password'  => Hash::make('bursar123'),
                'phone'     => '+256700000002',
                'school_id' => $school1->id,
                'status'    => 'active',
            ]
        );
        $bursar1->assignRole('bursar');

        $teacher1 = User::firstOrCreate(
            ['email' => 'teacher@kampalaschool.ug'],
            [
                'name'      => 'John Mukasa',
                'password'  => Hash::make('teacher123'),
                'phone'     => '+256700000003',
                'school_id' => $school1->id,
                'status'    => 'active',
            ]
        );
        $teacher1->assignRole('teacher');

        $this->seedSchoolData($school1);

        // ─── School 2: Entebbe High School ────────────────────────────────
        $school2 = School::firstOrCreate(
            ['email' => 'info@entebbehs.ug'],
            [
                'name'              => 'Entebbe High School',
                'motto'             => 'Striving for the Best',
                'address'           => 'Kigungu Road, Entebbe, Uganda',
                'phone'             => '+256414654321',
                'currency'          => 'UGX',
                'subscription_plan' => 'standard',
                'status'            => 'active',
            ]
        );

        $headteacher2 = User::firstOrCreate(
            ['email' => 'headteacher@entebbehs.ug'],
            [
                'name'      => 'Mrs. Grace Atim',
                'password'  => Hash::make('headteacher123'),
                'phone'     => '+256700000004',
                'school_id' => $school2->id,
                'status'    => 'active',
            ]
        );
        $headteacher2->assignRole('headteacher');

        $bursar2 = User::firstOrCreate(
            ['email' => 'bursar@entebbehs.ug'],
            [
                'name'      => 'Peter Ssali',
                'password'  => Hash::make('bursar456'),
                'phone'     => '+256700000005',
                'school_id' => $school2->id,
                'status'    => 'active',
            ]
        );
        $bursar2->assignRole('bursar');

        $this->seedSchoolData($school2);

        // Legacy school settings (for backward compat)
        SchoolSetting::firstOrCreate(
            ['id' => 1],
            [
                'name'     => 'Kampala Senior Secondary School',
                'motto'    => 'Knowledge, Excellence, Service',
                'address'  => 'Plot 15, Kampala Road, Kampala, Uganda',
                'phone'    => '+256414123456',
                'email'    => 'info@kampalaschool.ug',
                'currency' => 'UGX',
            ]
        );

        $this->command->info('✓ Hub seeded successfully!');
        $this->command->info('');
        $this->command->info('─── Super Admin ───────────────────────────────');
        $this->command->info('Hub Admin:      hub@schoolhub.ug        / hub@admin123');
        $this->command->info('');
        $this->command->info('─── Kampala Senior Secondary School ───────────');
        $this->command->info('Principal:      principal@kampalaschool.ug / principal123');
        $this->command->info('Bursar:         bursar@kampalaschool.ug    / bursar123');
        $this->command->info('Teacher:        teacher@kampalaschool.ug   / teacher123');
        $this->command->info('');
        $this->command->info('─── Entebbe High School ───────────────────────');
        $this->command->info('Head Teacher:   headteacher@entebbehs.ug   / headteacher123');
        $this->command->info('Bursar:         bursar@entebbehs.ug        / bursar456');
    }

    private function seedSchoolData(School $school): void
    {
        // Academic year
        $year = AcademicYear::firstOrCreate(
            ['name' => '2024-2025', 'school_id' => $school->id],
            [
                'school_id'  => $school->id,
                'start_date' => '2024-01-01',
                'end_date'   => '2024-12-31',
                'is_current' => true,
            ]
        );

        // Terms
        foreach ([
            ['name'=>'Term 1','start_date'=>'2024-01-08','end_date'=>'2024-04-05','is_current'=>false],
            ['name'=>'Term 2','start_date'=>'2024-05-06','end_date'=>'2024-08-02','is_current'=>false],
            ['name'=>'Term 3','start_date'=>'2024-09-02','end_date'=>'2024-12-06','is_current'=>true],
        ] as $td) {
            Term::firstOrCreate(
                ['name'=>$td['name'],'academic_year_id'=>$year->id,'school_id'=>$school->id],
                array_merge($td, ['academic_year_id'=>$year->id,'school_id'=>$school->id])
            );
        }

        // Classes
        foreach ([
            ['name'=>'Senior 1','stream'=>'A'],['name'=>'Senior 1','stream'=>'B'],
            ['name'=>'Senior 2','stream'=>'A'],['name'=>'Senior 3','stream'=>'A'],
            ['name'=>'Senior 4','stream'=>'A'],['name'=>'Senior 5','stream'=>'Arts'],
            ['name'=>'Senior 6','stream'=>'Arts'],
        ] as $cls) {
            ClassLevel::firstOrCreate(
                ['name'=>$cls['name'],'stream'=>$cls['stream'],'school_id'=>$school->id],
                array_merge($cls, ['school_id'=>$school->id,'capacity'=>40])
            );
        }

        // Subjects
        foreach ([
            ['name'=>'Mathematics','code'=>'MATH'],
            ['name'=>'English Language','code'=>'ENG'],
            ['name'=>'Physics','code'=>'PHY'],
            ['name'=>'Chemistry','code'=>'CHEM'],
            ['name'=>'Biology','code'=>'BIO'],
            ['name'=>'History','code'=>'HIST'],
            ['name'=>'Geography','code'=>'GEO'],
            ['name'=>'Computer Studies','code'=>'COMP'],
            ['name'=>'Religious Education','code'=>'RE'],
            ['name'=>'Agriculture','code'=>'AGRI'],
        ] as $sub) {
            Subject::firstOrCreate(
                ['code'=>$sub['code'].'-'.$school->id,'school_id'=>$school->id],
                array_merge($sub, ['code'=>$sub['code'].'-'.$school->id,'school_id'=>$school->id,'is_elective'=>false])
            );
        }
    }
}
