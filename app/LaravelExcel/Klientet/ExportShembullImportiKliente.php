<?php
namespace App\LaravelExcel\Klientet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportShembullImportiKliente implements FromCollection
{
    public function collection() {
        return new Collection([
            [
                __('perkthime.emerop'),
                __('perkthime.mbiemrop'),
                __('perkthime.emailprd'),
                __('perkthime.kompaniafnt'),
                __('perkthime.nipti'),
                __('perkthime.nrtelop'),
                __('perkthime.qytetiop'),
                __('perkthime.shtetiprofil'),
                __('perkthime.adresaop'),
                __('perkthime.dyqani'),
                __('perkthime.menyraidentifikimit')
            ],
            [
                __('perkthime.emerklienti'),
                __('perkthime.mbiemriklientit'),
                __('perkthime.emailprdklienti'),
                __('perkthime.kompaniaklientit'),
                __('perkthime.niptiklientit'),
                __('perkthime.telefoniklientit'),
                __('perkthime.qytetiklientit'),
                __('perkthime.shtetiklientit'),
                __('perkthime.adresaklientit'),
                __('perkthime.dyqanikubenpjese'),
                "NUIS"
            ]
        ]);
    }
}