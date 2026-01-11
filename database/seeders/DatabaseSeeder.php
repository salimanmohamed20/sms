<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Grade;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectTeacher;
use App\Models\Teacher;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    protected array $schoolNames = [
        'Sunrise Academy',
        'Green Valley School',
        'Bright Future Institute',
        'Golden Gate Academy',
        'Blue Ridge School',
        'Silver Oak Academy',
        'Mountain View School',
        'Riverside Academy',
        'Harmony School',
        'Excellence Academy',
    ];

    protected array $subjectNames = [
        'Mathematics' => 'MATH',
        'English Language' => 'ENG',
        'Science' => 'SCI',
        'Social Studies' => 'SOC',
        'Physical Education' => 'PE',
        'Art & Craft' => 'ART',
        'Music' => 'MUS',
        'Computer Science' => 'CS',
        'History' => 'HIST',
        'Geography' => 'GEO',
    ];

    protected array $firstNames = [
        'male' => ['Ahmed', 'Mohamed', 'Omar', 'Ali', 'Hassan', 'Youssef', 'Khaled', 'Mahmoud', 'Ibrahim', 'Mostafa', 'John', 'Michael', 'David', 'James', 'Robert', 'William', 'Daniel', 'Matthew', 'Andrew', 'Joseph'],
        'female' => ['Fatima', 'Aisha', 'Maryam', 'Sara', 'Nour', 'Hana', 'Layla', 'Yasmin', 'Salma', 'Dina', 'Emma', 'Olivia', 'Sophia', 'Isabella', 'Mia', 'Charlotte', 'Amelia', 'Harper', 'Evelyn', 'Abigail'],
    ];

    protected array $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Ahmed', 'Hassan', 'Ali', 'Mohamed', 'Ibrahim', 'Khalil', 'Mansour', 'Salem', 'Nasser', 'Farouk'];

    public function run(): void
    {
        // Create Super Admin (no tenant)
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
            'tenant_id' => null,
        ]);

        $this->command->info('Created Super Admin');

        // Create 10 Schools
        foreach ($this->schoolNames as $index => $schoolName) {
            $this->createSchool($schoolName, $index + 1);
        }

        $this->command->newLine();
        $this->command->info('========================================');
        $this->command->info('Database seeded successfully!');
        $this->command->info('========================================');
        $this->command->newLine();
        $this->command->info('Login Credentials:');
        $this->command->info('------------------');
        $this->command->info('Super Admin: admin@example.com / password (Panel: /admin)');
        $this->command->newLine();
        $this->command->info('For each school (1-10):');
        $this->command->info('School Admin: school{N}@example.com / password (Panel: /school)');
        $this->command->info('Teacher: teacher{N}_1@example.com / password (Panel: /teacher)');
        $this->command->info('Parent: parent{N}_1@example.com / password (Panel: /parent)');
        $this->command->info('Accountant: accountant{N}@example.com / password (Panel: /school)');
        $this->command->newLine();
        $this->command->info('Example: school1@example.com, teacher1_1@example.com, parent1_1@example.com');
    }

    protected function createSchool(string $schoolName, int $schoolIndex): void
    {
        $this->command->info("Creating school {$schoolIndex}: {$schoolName}...");

        $plans = ['basic', 'standard', 'premium'];
        $statuses = ['active', 'active', 'active', 'active', 'inactive']; // 80% active

        // Create Tenant
        $tenant = Tenant::create([
            'name' => $schoolName,
            'subscription_plan' => $plans[array_rand($plans)],
            'subscription_ends_at' => now()->addMonths(rand(1, 24)),
            'status' => $statuses[array_rand($statuses)],
        ]);

        // Create School Admin
        User::create([
            'name' => "{$schoolName} Admin",
            'email' => "school{$schoolIndex}@example.com",
            'password' => Hash::make('password'),
            'role' => User::ROLE_SCHOOL_ADMIN,
            'status' => 'active',
            'tenant_id' => $tenant->id,
        ]);

        // Create Accountant
        User::create([
            'name' => "{$schoolName} Accountant",
            'email' => "accountant{$schoolIndex}@example.com",
            'password' => Hash::make('password'),
            'role' => User::ROLE_ACCOUNTANT,
            'status' => 'active',
            'tenant_id' => $tenant->id,
        ]);

        // Create Academic Years
        $academicYears = [];
        $academicYears[] = AcademicYear::create([
            'name' => '2024-2025',
            'tenant_id' => $tenant->id,
            'start_date' => '2024-09-01',
            'end_date' => '2025-06-30',
            'is_current' => false,
        ]);
        $academicYears[] = AcademicYear::create([
            'name' => '2025-2026',
            'tenant_id' => $tenant->id,
            'start_date' => '2025-09-01',
            'end_date' => '2026-06-30',
            'is_current' => true,
        ]);

        // Create Grades (6 grades per school)
        $grades = [];
        for ($g = 1; $g <= 6; $g++) {
            $grades[] = Grade::create([
                'name' => "Grade {$g}",
                'tenant_id' => $tenant->id,
            ]);
        }

        // Create Subjects
        $subjects = [];
        foreach ($this->subjectNames as $name => $code) {
            $subjects[] = Subject::create([
                'name' => $name,
                'code' => $code,
                'tenant_id' => $tenant->id,
            ]);
        }

        // Create Class Rooms (2-3 sections per grade)
        $classRooms = [];
        $sections = ['A', 'B', 'C'];
        foreach ($grades as $grade) {
            $numSections = rand(2, 3);
            for ($s = 0; $s < $numSections; $s++) {
                $classRooms[] = ClassRoom::create([
                    'name' => "Section {$sections[$s]}",
                    'capacity' => rand(25, 35),
                    'grade_id' => $grade->id,
                    'tenant_id' => $tenant->id,
                ]);
            }
        }

        // Create Teachers (8-12 per school)
        $teachers = [];
        $numTeachers = rand(8, 12);
        for ($t = 1; $t <= $numTeachers; $t++) {
            $gender = rand(0, 1) ? 'male' : 'female';
            $firstName = $this->firstNames[$gender][array_rand($this->firstNames[$gender])];
            $lastName = $this->lastNames[array_rand($this->lastNames)];

            $user = User::create([
                'name' => "{$firstName} {$lastName}",
                'email' => "teacher{$schoolIndex}_{$t}@example.com",
                'password' => Hash::make('password'),
                'role' => User::ROLE_TEACHER,
                'status' => 'active',
                'tenant_id' => $tenant->id,
            ]);

            $teachers[] = Teacher::create([
                'name' => "{$firstName} {$lastName}",
                'phone' => $this->generatePhone(),
                'qualification' => $this->getRandomQualification(),
                'user_id' => $user->id,
                'tenant_id' => $tenant->id,
                'hire_date' => now()->subYears(rand(1, 10))->subDays(rand(1, 365)),
            ]);
        }

        // Assign subjects to teachers
        foreach ($teachers as $teacher) {
            $assignedClasses = collect($classRooms)->random(rand(2, 4));
            $assignedSubjects = collect($subjects)->random(rand(1, 3));

            foreach ($assignedClasses as $classRoom) {
                foreach ($assignedSubjects as $subject) {
                    SubjectTeacher::firstOrCreate([
                        'teacher_id' => $teacher->id,
                        'class_room_id' => $classRoom->id,
                        'subject_id' => $subject->id,
                    ]);
                }
            }
        }

        // Create Parents/Guardians (30-50 per school)
        $guardians = [];
        $numGuardians = rand(30, 50);
        for ($p = 1; $p <= $numGuardians; $p++) {
            $gender = rand(0, 1) ? 'male' : 'female';
            $firstName = $this->firstNames[$gender][array_rand($this->firstNames[$gender])];
            $lastName = $this->lastNames[array_rand($this->lastNames)];

            $user = User::create([
                'name' => "{$firstName} {$lastName}",
                'email' => "parent{$schoolIndex}_{$p}@example.com",
                'password' => Hash::make('password'),
                'role' => User::ROLE_PARENT,
                'status' => 'active',
                'tenant_id' => $tenant->id,
            ]);

            $guardians[] = Guardian::create([
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'phone' => $this->generatePhone(),
                'address' => $this->generateAddress(),
                'occupation' => $this->getRandomOccupation(),
            ]);
        }

        // Create Students (80-150 per school)
        $students = [];
        $numStudents = rand(80, 150);
        $currentAcademicYear = $academicYears[1]; // 2025-2026

        for ($s = 1; $s <= $numStudents; $s++) {
            $gender = rand(0, 1) ? 'male' : 'female';
            $firstName = $this->firstNames[$gender][array_rand($this->firstNames[$gender])];
            $lastName = $this->lastNames[array_rand($this->lastNames)];
            $classRoom = $classRooms[array_rand($classRooms)];
            $teacher = $teachers[array_rand($teachers)];

            $student = Student::create([
                'name' => "{$firstName} {$lastName}",
                'gender' => $gender,
                'birth_date' => now()->subYears(rand(6, 12))->subDays(rand(1, 365)),
                'admission_number' => "STU-{$schoolIndex}-" . str_pad($s, 4, '0', STR_PAD_LEFT),
                'status' => rand(1, 10) > 1 ? 'active' : 'inactive', // 90% active
                'teacher_id' => $teacher->id,
                'class_room_id' => $classRoom->id,
                'academic_year_id' => $currentAcademicYear->id,
                'tenant_id' => $tenant->id,
            ]);

            $students[] = $student;

            // Assign 1-2 guardians to each student
            $studentGuardians = collect($guardians)->random(rand(1, 2));
            foreach ($studentGuardians as $guardian) {
                $student->guardians()->syncWithoutDetaching([
                    $guardian->id => ['relationship' => rand(0, 1) ? 'father' : 'mother']
                ]);
            }
        }

        // Create Attendance Records (last 30 days)
        $this->createAttendanceRecords($tenant, $classRooms, $students);

        $this->command->info("  - Created {$numTeachers} teachers, {$numGuardians} parents, {$numStudents} students");
    }

    protected function createAttendanceRecords($tenant, $classRooms, $students): void
    {
        $studentsByClass = collect($students)->groupBy('class_room_id');

        // Create attendance for last 20 school days
        $schoolDays = [];
        $date = now();
        while (count($schoolDays) < 20) {
            if (!$date->isWeekend()) {
                $schoolDays[] = $date->copy();
            }
            $date->subDay();
        }

        foreach ($classRooms as $classRoom) {
            $classStudents = $studentsByClass->get($classRoom->id, collect());

            if ($classStudents->isEmpty()) {
                continue;
            }

            // Create attendance for random 15-20 days
            $daysToCreate = collect($schoolDays)->random(rand(15, min(20, count($schoolDays))));

            foreach ($daysToCreate as $day) {
                $attendance = Attendance::create([
                    'tenant_id' => $tenant->id,
                    'class_room_id' => $classRoom->id,
                    'date' => $day->format('Y-m-d'),
                ]);

                // Mark attendance for each student (85-95% present rate)
                $syncData = [];
                foreach ($classStudents as $student) {
                    $syncData[$student->id] = [
                        'is_present' => rand(1, 100) <= rand(85, 95),
                    ];
                }
                $attendance->students()->sync($syncData);
            }
        }
    }

    protected function generatePhone(): string
    {
        return '+1-' . rand(200, 999) . '-' . rand(100, 999) . '-' . rand(1000, 9999);
    }

    protected function generateAddress(): string
    {
        $streets = ['Main St', 'Oak Ave', 'Park Blvd', 'Cedar Lane', 'Maple Dr', 'Pine St', 'Elm Ave', 'River Rd'];
        $cities = ['Springfield', 'Riverside', 'Greenville', 'Fairview', 'Madison', 'Georgetown', 'Clinton', 'Salem'];

        return rand(100, 9999) . ' ' . $streets[array_rand($streets)] . ', ' . $cities[array_rand($cities)];
    }

    protected function getRandomQualification(): string
    {
        $qualifications = [
            'Bachelor of Education',
            'Master of Education',
            'Bachelor of Science in Education',
            'Master of Arts in Teaching',
            'PhD in Education',
            'Bachelor of Arts',
            'Master of Science',
            'Teaching Certificate',
        ];

        return $qualifications[array_rand($qualifications)];
    }

    protected function getRandomOccupation(): string
    {
        $occupations = [
            'Engineer', 'Doctor', 'Teacher', 'Accountant', 'Lawyer',
            'Business Owner', 'Manager', 'Nurse', 'Architect', 'Designer',
            'Consultant', 'Sales Executive', 'IT Professional', 'Banker', 'Pharmacist',
        ];

        return $occupations[array_rand($occupations)];
    }
}
