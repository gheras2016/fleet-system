<?php

namespace App\Imports;

use App\Models\Vehicle;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class VehiclesImport implements ToModel, WithHeadingRow
{
    private $rowNumber = 1;

    public function model(array $row)
    {
        $this->rowNumber++;

        // تجاهل الصفوف الفارغة
        if (!isset($row['rkm_alloh']) || trim($row['rkm_alloh']) == '') {
            return null;
        }

        $plate = trim($row['rkm_alloh']);

        // ⭐ منع التكرار
        if (Vehicle::where('plate_number', $plate)->exists()) {

            session()->push('import_errors', "رقم اللوحة ($plate) مكرر — السطر رقم {$this->rowNumber}");
            session()->increment('import_duplicates');

            return null;
        }

        // عداد النجاح
        session()->increment('import_success');

        return new Vehicle([
            'plate_number'          => $plate,
            'model'                 => $row['alnoaa'],
            'year'                  => $row['sn_alsnaa'],
            'chassis_number'        => $row['rkm_alshasyh'],
            'license_number'        => $row['rkm_alrkhs'],
            'license_expiry_date'   => $this->excelDate($row['tarykh_anthaaa_alrkhs']),
            'operational_number'    => $row['alrkm_altshghyly'],
            'periodic_inspection'   => $this->excelDate($row['alfhs_aldory']),
            'insurance_expiry'      => $this->excelDate($row['anthaaa_altamyn']),
            'operation_card_expiry' => $this->excelDate($row['anthaaa_btak_altshghyl']),
            'capacity'              => $row['alsaa'],
            'current_mileage'       => $row['alaadad_alhaly'],
            'purchase_date'         => $this->excelDate($row['tarykh_alshraaa']),

            'status'                => 'active',

            'branch_id'             => null,
            'driver_id'             => null,
            'supervisor_id'         => null,
            'cost_center_id'        => null,
        ]);
    }

    private function excelDate($value)
    {
        if (is_numeric($value)) {
            return Date::excelToDateTimeObject($value)->format('Y-m-d');
        }

        if (!$value || $value == '0000-00-00') {
            return null;
        }

        return $value;
    }
}
