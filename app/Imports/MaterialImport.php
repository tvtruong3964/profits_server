<?php

namespace App\Imports;

use App\Models\Material;
use Maatwebsite\Excel\Concerns\ToModel;

class MaterialImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Material([
            'sku'  => $row[0] ? $row[0] : rand(),
            'name'   => $row[1] ? $row[1] : "",
            'unit'   => $row[2] ? $row[2] : "",
            'price'    => $row[3] ? $row[3] : 0,
        ]);
    }
}
