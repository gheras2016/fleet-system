<?php

namespace App\Imports;

use App\Models\Driver;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class DriversImport implements ToModel, WithHeadingRow
{
    private $rowNumber = 1;

    public function model(array $row)
    {
        $this->rowNumber++;

        // تجاهل الصفوف الفارغة
        if (!isset($row['alasm']) || trim($row['alasm']) == '') {
            return null;
        }

        // تنظيف رقم الهوية
        $id = $this->clean($row['rkm_alhoy'] ?? '');

        // ⭐ منع التكرار
        if (!empty($id) && Driver::where('id_number', $id)->exists()) {

            session()->push('import_errors', "رقم الهوية ($id) مكرر — السطر رقم {$this->rowNumber}");

            // عداد التكرار
            session()->increment('import_duplicates');

            return null;
        }

        // عداد النجاح
        session()->increment('import_success');

        return new Driver([
            'name'                  => $this->clean($row['alasm']),
            'phone'                 => $this->clean($row['rkm_algoal']),
            'id_number'             => $id,

            'id_expiry_date'        => $this->excelDate($row['tarykh_anthaaa_alhoy']),
            'license_number'        => $this->clean($row['rkm_alrkhs']),
            'license_expiry_date'   => $this->excelDate($row['tarykh_anthaaa_alrkhs']),
            'operation_card_expiry' => $this->excelDate($row['tarykh_anthaaa_btak_altshghyl']),

            'nationality'           => $this->clean($row['algnsy']),
            'birth_date'            => $this->excelDate($row['tarykh_almylad']),
            'join_date'             => $this->excelDate($row['tarykh_alandmam']),

            'status'                => $this->mapStatus($row['alhal'] ?? null),

            'notes'                 => $this->clean($row['mlahthat']),
        ]);
    }

    private function excelDate($value)
    {
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }

        $value = $this->clean($value);

        if (!$value || $value == '0000-00-00') {
            return null;
        }

        return $value;
    }

    private function mapStatus($value)
    {
        $value = $this->clean($value);

        if (empty($value)) {
            return 'active';
        }

        return match ($value) {
            'نشط', 'active', 'Active', 'ACTIVE' => 'active',
            'غير نشط', 'inactive', 'Inactive', 'INACTIVE' => 'inactive',
            default => 'active',
        };
    }

    private function clean($value)
    {
        if (!$value) return null;

        $value = preg_replace('/[\x{200F}\x{202A}\x{202B}\x{202C}\x{202D}\x{202E}]/u', '', $value);

        return trim($value);
    }
}
