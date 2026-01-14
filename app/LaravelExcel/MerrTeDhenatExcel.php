<?php
namespace App\LaravelExcel;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class MerrTeDhenatExcel implements ToCollection {

    public function collection(Collection $rows) {
        return $rows;
    }
}