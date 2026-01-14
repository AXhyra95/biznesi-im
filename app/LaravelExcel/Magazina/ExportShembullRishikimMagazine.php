<?php
namespace App\LaravelExcel\Magazina;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportShembullRishikimMagazine implements FromCollection
{
    public function collection()
    {
        return new Collection([
            [
                __('perkthime.kodiartikullit'),
                __('perkthime.artikulli'),
                __('perkthime.sasiaart')
            ],
            [
                142,
                __('perkthime.artikulli1'),
                5
            ]
        ]);
    }
}