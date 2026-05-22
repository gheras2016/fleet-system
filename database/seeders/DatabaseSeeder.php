<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Supervisor;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        /*
        |--------------------------------------------------------------------------
        | 1) الفروع (Idempotent)
        |--------------------------------------------------------------------------
        */
        $branchNafl = Branch::firstOrCreate(['name' => 'النفل']);
        $branchQurtuba = Branch::firstOrCreate(['name' => 'قرطبة']);

        /*
        |--------------------------------------------------------------------------
        | 2) المشرفين
        |--------------------------------------------------------------------------
        */
        $supervisor1 = Supervisor::firstOrCreate(
            ['identity_number' => '1234567890'],
            [
                'name' => 'أحمد السبيعي',
                'phone' => '0500000001',
                'branch_id' => $branchNafl->id,
            ]
        );

        $supervisor2 = Supervisor::firstOrCreate(
            ['identity_number' => '2234567890'],
            [
                'name' => 'سلمان العتيبي',
                'phone' => '0500000002',
                'branch_id' => $branchQurtuba->id,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 3) الفصول
        |--------------------------------------------------------------------------
        */
        $class1 = Classroom::firstOrCreate(
            ['name' => 'أ/1', 'branch_id' => $branchNafl->id]
        );

        $class2 = Classroom::firstOrCreate(
            ['name' => 'أ/2', 'branch_id' => $branchNafl->id]
        );

        $class3 = Classroom::firstOrCreate(
            ['name' => 'ب/1', 'branch_id' => $branchQurtuba->id]
        );

        /*
        |--------------------------------------------------------------------------
        | 4) الطلاب (بدون باصات)
        |--------------------------------------------------------------------------
        */
        $student1 = Student::firstOrCreate(
            ['name' => 'محمد علي', 'branch_id' => $branchNafl->id],
            [
                'gender' => 'male',
                'stage' => 'ابتدائي',
                'grade' => 'رابع',
                'classroom_id' => $class1->id,
                'vehicle_id' => null, // ❌ لا يوجد باص
            ]
        );

        $student2 = Student::firstOrCreate(
            ['name' => 'سعيد ناصر', 'branch_id' => $branchNafl->id],
            [
                'gender' => 'male',
                'stage' => 'ابتدائي',
                'grade' => 'خامس',
                'classroom_id' => $class2->id,
                'vehicle_id' => null, // ❌ لا يوجد باص
            ]
        );

        $student3 = Student::firstOrCreate(
            ['name' => 'عبدالله فهد', 'branch_id' => $branchQurtuba->id],
            [
                'gender' => 'male',
                'stage' => 'متوسط',
                'grade' => 'أول',
                'classroom_id' => $class3->id,
                'vehicle_id' => null, // ❌ لا يوجد باص
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 5) الغياب — أسبوع كامل لكل طالب
        |--------------------------------------------------------------------------
        */
        $students = [$student1, $student2, $student3];
        $days = collect(range(0, 6))->map(fn($d) => Carbon::now()->subDays($d)->toDateString());

        foreach ($students as $student) {
            foreach ($days as $day) {
                Attendance::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'date'       => $day,
                    ],
                    [
                        'branch_id'    => $student->branch_id,
                        'vehicle_id'   => null, // ❌ لا يوجد باص
                        'classroom_id' => $student->classroom_id,
                        'status'       => rand(0, 1) ? 'present' : 'absent',
                    ]
                );
            }
        }
    }
}
