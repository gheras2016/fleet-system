<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class StudentsImport implements ToModel, WithHeadingRow
{
    private $rowNumber = 1;

    public function model(array $row)
{
    $this->rowNumber++;

    // تجاهل الصفوف الفارغة
    if (!isset($row['asm_altalb']) || empty($row['asm_altalb'])) {
        return null;
    }

    // رقم الهوية
    $idNumber = trim($row['rkm_alhoy'] ?? '');

    if ($idNumber === '') {
        session()->push('import_errors', "رقم الهوية مفقود — السطر رقم {$this->rowNumber}");
        return null;
    }

    // ⭐ ابحث عن الطالب
    $student = Student::where('id_number', $idNumber)->first();

    // ⭐ إذا الطالب موجود → حدّث بياناته
    if ($student) {

        $student->update([
            'name'              => $row['asm_altalb'],
            'gender'            => $this->mapGender($row['algns']),
            'branch_id'         => $row['alfraa'],
            'stage'             => $row['almrhl'],
            'grade'             => $row['alsf'],
            'district'          => $row['alhy'],
            'location_url'      => $row['rabt_almokaa'] ?? null,
            'join_date'         => $this->excelDate($row['tarykh_alandmam']),
            'status'            => $this->mapStatus($row['hal_altalb']),
            'subscription_type' => $row['noaa_alashtrak'],
            'guardian_name'     => $row['asmolyalamr'],
            'relation'          => $row['sl_alkrab'],
            'father_phone'      => $row['goal_alab'],
            'mother_phone'      => $row['goal_alam'],
            'extra_phone'       => $row['goal_adafy'],
            'notes'             => $row['mlahthat'] ?? null,
        ]);

        session()->increment('import_updates');
        return null; // لا نرجع موديل جديد
    }

    // ⭐ إذا الطالب غير موجود → أضفه
    session()->increment('import_success');

    return new Student([
        'name'              => $row['asm_altalb'],
        'id_number'         => $idNumber,
        'gender'            => $this->mapGender($row['algns']),
        'branch_id'         => $row['alfraa'],
        'stage'             => $row['almrhl'],
        'grade'             => $row['alsf'],
        'district'          => $row['alhy'],
        'location_url'      => $row['rabt_almokaa'] ?? null,
        'join_date'         => $this->excelDate($row['tarykh_alandmam']),
        'status'            => $this->mapStatus($row['hal_altalb']),
        'subscription_type' => $row['noaa_alashtrak'],
        'guardian_name'     => $row['asmolyalamr'],
        'relation'          => $row['sl_alkrab'],
        'father_phone'      => $row['goal_alab'],
        'mother_phone'      => $row['goal_alam'],
        'extra_phone'       => $row['goal_adafy'],
        'notes'             => $row['mlahthat'] ?? null,
    ]);
}

    private function excelDate($value)
    {
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }
        return $value;
    }

    private function mapGender($value)
    {
        return match (trim($value)) {
            'ذكر' => 'male',
            'أنثى' => 'female',
            default => 'male',
        };
    }

    private function mapStatus($value)
    {
        return match (trim($value)) {
            'نشط' => 'active',
            'غير نشط' => 'inactive',
            default => 'active',
        };
    }
}
