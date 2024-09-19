<?php
namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class StaffImport implements ToArray
{
    public function array(array $rows)
    {
        return $rows;
    }

}
