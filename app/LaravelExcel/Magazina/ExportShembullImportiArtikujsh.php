<?php
namespace App\LaravelExcel\Magazina;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportShembullImportiArtikujsh implements FromCollection
{
    public function collection() {
        return new Collection([
            [
                __('perkthime.artikulli'),
                __('perkthime.dyqanetngarkimartikuj'),
                __('perkthime.koditvsh'),
                __('perkthime.njesiamatesefurnizim'),
                __('perkthime.njesiamateseshitje'),
                __('perkthime.marredhenjaartikull'),
                __('perkthime.cmimirefdalje'),
                __('perkthime.cmimirefhyrje'),
                __('perkthime.monedhashpe'),
                __('perkthime.kategoriaartikulltable'),
                __('perkthime.barkodiart')
            ],
            [
                __('perkthime.artikulli1'),
                __('perkthime.dyqani1'),
                "A",
                "kg",
                "kg",
                1,
                120,
                100,
                "ALL",
                __('perkthime.kategoria1'),
                "89435096353"
            ]
        ]);
    }
}