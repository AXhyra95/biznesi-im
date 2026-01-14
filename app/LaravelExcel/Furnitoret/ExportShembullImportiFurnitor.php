<?php
namespace App\LaravelExcel\Furnitoret;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class ExportShembullImportiFurnitor implements FromCollection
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
                __('perkthime.adresaop'),
                __('perkthime.dyqani')
            ],
            [
                __('perkthime.emerklienti'),
                __('perkthime.mbiemriklientit'),
                __('perkthime.emailprdklienti'),
                __('perkthime.kompaniaklientit'),
                __('perkthime.niptiklientit'),
                __('perkthime.telefoniklientit'),
                __('perkthime.qytetiklientit'),
                __('perkthime.adresaklientit'),
                __('perkthime.dyqanikubenpjese')
            ]
        ]);
    }
}