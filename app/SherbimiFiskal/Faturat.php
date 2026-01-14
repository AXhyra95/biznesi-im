<?php

namespace App\SherbimiFiskal;

use Carbon\Carbon;
use App\Helper\Helper;
use App\Models\Parametrat\TipPagese;
use App\Models\Magazina\Dyqani;
use App\Models\Parametrat\Monedha;
use App\Models\Parametrat\Tvsh;
use App\Models\Parametrat\NjesiaMatese;
use App\Models\Klienti\Klienti;
use App\Models\Magazina\Artikulli;
use App\Models\Rezervimi\RezervimeDhoma;
use App\Models\Klienti\ArtikujFatureDalese;
use Illuminate\Support\Facades\DB;

class Faturat {
    
    // Kur fatura vjen nga forma e shtijes.
    public static function organizoTeDhenat($fatura) {

        $menyraPageses = TipPagese::find($fatura['id_tip_pagese']);
        $dyqani = Dyqani::find($fatura['id_dyqani']);
        $monedha = Monedha::find($fatura['id_monedhe']);
        $klienti = null;
        $shteti = null;

        if ($fatura['id_klienti']) {
            $klienti = Klienti::find($fatura['id_klienti']);
            $shteti = DB::table('para_shtetet')
            ->where([
                ['id_admin', '=', Helper::getIdAdmin()],
                ['delete', '=', false],
                ['shteti', '=', $klienti->shteti]
            ])
            ->first();
        }

        $data = [
            'invoice' => [
                'status' => "",
                'uuid' => "",
                'sendDateTime' => Carbon::now()->toIso8601ZuluString(),
                'selectedInvoiceType' => '388',
                'selectedProcess' => 'P1',
                'typeOfInvoice' => $menyraPageses->tipi_pageses,
                'typeOfSelfIssue' => null,
                'invoiceOrderNumber' => "",
                'tcrCode' => "",
                'operatorCode' => "",
                'issueDateTime' => Carbon::now()->toIso8601ZuluString(),
                'businessUnitCode' => $dyqani->njesia_biznesit,
                'correctiveInvoice' => null,
                'payDeadline' => Carbon::now()->format('Y-m-d'),
                'currencyCode' => $monedha->kodi,
                'currencyExRate' => $monedha->kursi_kembimit,
                'supplyDateOrPeriodStart' => "",
                'supplyDateOrPeriodEnd' => "",
                'effectiveVat' => "",
                'buyerIDNum' => $klienti ? $klienti->nipti : "",
                'buyerIDType' => $klienti ? $klienti->menyra_identifikimit : "",
                'buyerName' => $klienti ? $klienti->emer ." ". $klienti->mbiemer : "",
                'buyerAddress' => $klienti ? $klienti->adresa : "",
                'buyerTown' => $klienti ? $klienti->qyteti : "",
                'buyerCountry' => $shteti ? $shteti->kodi : "",
                "files" => [],
                'paymentMethods' => [],
                'items' => []
            ]
        ];

        if ($menyraPageses->tipi_pageses == 'CASH') {
            $data['invoice']['paymentMethods'][0] = [
                'value' => $fatura['nentotal'],
                'paymentType' => $menyraPageses->tipi_pageses,
                'type' => $menyraPageses->vlera
            ];
        } else {
            $llogariaBankare = DB::table('para_llogaria_bankare')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->first();

            $data['invoice']['paymentMethods'][0] = [
                'value' => $fatura['nentotal'],
                'paymentType' => $menyraPageses->tipi_pageses,
                'type' => $menyraPageses->vlera,
                'details'=> [
                    'name' => $llogariaBankare->emri_bankes,
                    'idNumber' => $llogariaBankare->iban,
                    'country' => 'ALB',
                    'countryCode' => 'AL'
                ]
            ];
        }

        foreach ($fatura['id_artikulli'] as $key => $item) {
            $artikulli = Artikulli::find($fatura['id_artikulli'][$key]);
            $vat = Tvsh::find($artikulli->id_tvsh);
            $njesiaMatese = NjesiaMatese::find($artikulli->id_njesi_matese_shitje);
            $data['invoice']['items'][$key] = [
                'id' => $fatura['id_artikulli'][$key],
                'name' => $artikulli->artikulli,
                'price' => $fatura['cmimi'][$key],
                'quantity' => $fatura['sasia'][$key],
                'rebate' => $fatura['zbritje'][$key],
                'vatRate' => $vat->vlera,
                'unit' => $njesiaMatese->simboli,
                'unitCode' => $njesiaMatese->kodi,
                'EX' => $vat->perjashtimitvsh ? $vat->perjashtimitvsh : null
            ];
        }

        return $data;
    }

    // Kur fatura vjen nga rezervimi i dhomave.
    public static function organizoTeDhenatRezervim($fatura) {

        $menyraPageses = TipPagese::find($fatura['id_tip_pagese']);
        $dyqani = Dyqani::find($fatura['id_hoteli']);
        $monedha = Monedha::find($fatura['id_monedhe_fature_rezervimi']);
        $klienti = null;
        $shteti = null;

        if ($fatura['id_klienti_fature_rezervimi']) {
            $klienti = Klienti::find($fatura['id_klienti_fature_rezervimi']);
            $shteti = DB::table('para_shtetet')
            ->where([
                ['id_admin', '=', Helper::getIdAdmin()],
                ['delete', '=', false],
                ['shteti', '=', $klienti->shteti]
            ])
            ->first();
        }

        $data = [
            'invoice' => [
                'status' => "",
                'uuid' => "",
                'sendDateTime' => Carbon::now()->toIso8601ZuluString(),
                'selectedInvoiceType' => '388',
                'selectedProcess' => 'P1',
                'typeOfInvoice' => $menyraPageses->tipi_pageses,
                'typeOfSelfIssue' => null,
                'invoiceOrderNumber' => "",
                'tcrCode' => "",
                'operatorCode' => "",
                'issueDateTime' => Carbon::now()->toIso8601ZuluString(),
                'businessUnitCode' => $dyqani->njesia_biznesit,
                'correctiveInvoice' => null,
                'payDeadline' => Carbon::now()->format('Y-m-d'),
                'currencyCode' => $monedha->kodi,
                'currencyExRate' => $monedha->kursi_kembimit,
                'supplyDateOrPeriodStart' => "",
                'supplyDateOrPeriodEnd' => "",
                'effectiveVat' => "",
                'buyerIDNum' => $klienti ? $klienti->nipti : "",
                'buyerIDType' => $klienti ? $klienti->menyra_identifikimit : "",
                'buyerName' => $klienti ? $klienti->emer ." ". $klienti->mbiemer : "",
                'buyerAddress' => $klienti ? $klienti->adresa : "",
                'buyerTown' => $klienti ? $klienti->qyteti : "",
                'buyerCountry' => $shteti ? $shteti->kodi : "",
                "files" => [],
                'paymentMethods' => [],
                'items' => []
            ]
        ];

        if ($menyraPageses->tipi_pageses == 'CASH') {
            $data['invoice']['paymentMethods'][0] = [
                'value' => $fatura['shuma_totale_fature_rezervimi'],
                'paymentType' => $menyraPageses->tipi_pageses,
                'type' => $menyraPageses->vlera
            ];
        } else {
            $llogariaBankare = DB::table('para_llogaria_bankare')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->first();

            $data['invoice']['paymentMethods'][0] = [
                'value' => $fatura['shuma_totale_fature_rezervimi'],
                'paymentType' => $menyraPageses->tipi_pageses,
                'type' => $menyraPageses->vlera,
                'details'=> [
                    'name' => $llogariaBankare->emri_bankes,
                    'idNumber' => $llogariaBankare->iban,
                    'country' => 'ALB',
                    'countryCode' => 'AL'
                ]
            ];
        }

        $indeksiArtikujve = 0;
        // Vendosim artikjt qe vijne nga dhoma.
        if (isset($fatura['rezervime_dhoma_id'])) {
            if ($fatura['rezervime_dhoma_id']) {
                foreach ($fatura['rezervime_dhoma_id'] as $key1 => $value) {
                    $dhoma = RezervimeDhoma::find($value)->dhoma;
                    $vat = $dhoma->tvsh;
                    $data['invoice']['items'][$indeksiArtikujve] = [
                        'id' => (string)$dhoma->id,
                        'name' => 'Rezervim dhome - '.$dhoma->kategoria->kategoria.' - '.$dhoma->dhoma,
                        'price' => $fatura['cmimi_dhome_rezervim'][$key1],
                        'quantity' => $fatura['netet_dhome_rezervim'][$key1],
                        'rebate' => $fatura['vlera_zbritjes_dhome_rezervim'][$key1],
                        'vatRate' => $vat->vlera,
                        'unit' => 'dite',
                        'unitCode' => 'DAY',
                        'EX' => $vat->perjashtimitvsh ? $vat->perjashtimitvsh : null
                    ];
                    $indeksiArtikujve ++;
                }
            }
        }
        // Vendosim artikujt qe vijne nga porosite.
        if (isset($fatura['porosi_rezervime_id'])) {
            if ($fatura['porosi_rezervime_id']) {
                foreach ($fatura['porosi_rezervime_id'] as $key2 => $value) {
                    $fatureDaleseArtikuj = ArtikujFatureDalese::find($value)->artikulli;
                    $vat = Tvsh::find($fatureDaleseArtikuj->id_tvsh);
                    $njesiaMatese = NjesiaMatese::find($fatureDaleseArtikuj->id_njesi_matese_shitje);
                    $data['invoice']['items'][$indeksiArtikujve] = [
                        'id' => (string)$fatureDaleseArtikuj->id,
                        'name' => $fatureDaleseArtikuj->artikulli,
                        'price' => $fatura['cmimi_porosi_rezervim'][$key2],
                        'quantity' => $fatura['sasia_porosi_rezervim'][$key2],
                        'rebate' => $fatura['vlera_zbritjes_porosi_rezervim'][$key2],
                        'vatRate' => $vat->vlera,
                        'unit' => $njesiaMatese->simboli,
                        'unitCode' => $njesiaMatese->kodi,
                        'EX' => $vat->perjashtimitvsh ? $vat->perjashtimitvsh : null
                    ];
                    $indeksiArtikujve ++;
                }
            }
        }
        return $data;
    }

    // Mbledhim te dhenat kur bejme ridergimin e fatures te ardhur nga shitja.
    public static function organizoTeDhenatPerRidergim($fatura, $id_klienti) {

        $klienti = null;
        $shteti = null;

        if ($id_klienti) {
            $klienti = Klienti::find($id_klienti);
            $shteti = DB::table('para_shtetet')
            ->where([
                ['id_admin', '=', Helper::getIdAdmin()],
                ['delete', '=', false],
                ['shteti', '=', $klienti->shteti]
            ])
            ->first();
        }

        $data = [
            'invoice' => [
                'status' => "error",
                'iic' => $fatura->iic,
                'sendDateTime' => Carbon::now()->toIso8601ZuluString(),
                'selectedInvoiceType' => '388',
                'selectedProcess' => 'P1',
                'typeOfInvoice' => $fatura->menyraPageses->tipi_pageses,
                'typeOfSelfIssue' => null,
                'tcrCode' => "",
                'operatorCode' => "",
                'issueDateTime' => Carbon::now()->toIso8601ZuluString(),
                'businessUnitCode' => $fatura->dyqani->njesia_biznesit,
                'correctiveInvoice' => null,
                'payDeadline' => Carbon::now()->format('Y-m-d'),
                'currencyCode' => $fatura->monedha->kodi,
                'currencyExRate' => $fatura->monedha->kursi_kembimit,
                'supplyDateOrPeriodStart' => "",
                'supplyDateOrPeriodEnd' => "",
                'effectiveVat' => "",
                'buyerIDNum' => $klienti ? $klienti->nipti : "",
                'buyerIDType' => $klienti ? $klienti->menyra_identifikimit : "",
                'buyerName' => $klienti ? $klienti->emer ." ". $klienti->mbiemer : "",
                'buyerAddress' => $klienti ? $klienti->adresa : "",
                'buyerTown' => $klienti ? $klienti->qyteti : "",
                'buyerCountry' => $shteti ? $shteti->kodi : "",
                "files" => [],
                'paymentMethods' => [],
                'items' => []
            ]
        ];
    
        if ($fatura->menyraPageses->tipi_pageses == 'CASH') {
            $data['invoice']['paymentMethods'][0] = [
                'value' => $fatura->nentotal,
                'paymentType' => $fatura->menyraPageses->tipi_pageses,
                'type' => $fatura->menyraPageses->vlera
            ];
        } else {
            $llogariaBankare = DB::table('para_llogaria_bankare')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->first();

            $data['invoice']['paymentMethods'][0] = [
                'value' => $fatura->nentotal,
                'paymentType' => $fatura->menyraPageses->tipi_pageses,
                'type' => $fatura->menyraPageses->vlera,
                'details'=> [
                    'name' => $llogariaBankare->emri_bankes,
                    'idNumber' => $llogariaBankare->iban,
                    'country' => 'ALB',
                    'countryCode' => 'AL'
                ]
            ];
        }

        foreach ($fatura->rezervimFatureDhome as $key => $item) {
            $data['invoice']['items'][$key] = [
                'id' => (string)$item->id,
                'name' => $item->pershkrimi,
                'price' => $item->cmimi,
                'quantity' => $item->sasia,
                'rebate' => 0,
                'vatRate' => 0,
                'unit' => "cope",
                'unitCode' => "XPP",
                'EX' => "TYPE_1"
            ];
        }

        return $data;
    }

}
