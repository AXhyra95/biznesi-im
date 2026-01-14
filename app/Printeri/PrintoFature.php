<?php

namespace App\Printeri;

use Exception;
use App\Helper\Helper;
use Illuminate\Support\Facades\DB;
// Modelet.
use App\Models\Parametrat\TipPagese;
use App\Models\User;
use App\Models\Klienti\Klienti;
use App\Models\Parametrat\Monedha;
use App\Models\Magazina\Artikulli;
use App\Models\Parametrat\NjesiaMatese;
use App\Models\Parametrat\Tvsh;

use App\Printeri\Sherbimet;
use Carbon\Carbon;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class PrintoFature {

    // Therrasim metoden per te printuar faturen ne printer termik.
    public static function printoPrinterTermikJoFiskal($fatura, $printeri) {

        try {

            $os = PHP_OS_FAMILY;
            switch ($os) {

                case 'Windows':
                    $computerName = gethostname();

                    $connector = new WindowsPrintConnector("smb://$computerName/$printeri->vlera");
                    break;

                case 'Linux':
                    $connector = new FilePrintConnector("/dev/usb/lp0");
                    break;

                case 'Darwin': // macOS
                    $connector = new FilePrintConnector("/dev/tty.usbserial");
                    break;

                default:
                    throw new Exception("Unsupported OS: $os");
            }

            $printer = new Printer($connector);

            $kokafatures = $fatura['eshte_fiskale'] == 'false' ? __('perkthime.titullfatureprint') : __('perkthime.titullifaturetatimore');
            $konfigurmet = DB::table('para_konfigurimet')->where('id_admin', '=', Helper::getIdAdmin())->get();
            $user = User::find(Helper::getIdAdmin());

            $printer->initialize();
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->selectPrintMode(Printer::MODE_DOUBLE_HEIGHT | Printer::MODE_EMPHASIZED | Printer::MODE_DOUBLE_WIDTH);
            $printer->text($kokafatures. "\n\n");
            $printer->selectPrintMode(Printer::MODE_FONT_A | Printer::MODE_EMPHASIZED);
            $printer->setTextSize(1, 1);
            $printer->text($konfigurmet[1]->vlera. "\n");
            $printer->selectPrintMode(Printer::MODE_FONT_A);
            $printer->text($konfigurmet[5]->vlera. "\n");
            $printer->text($user->qyteti->qyteti. "\n\n");

            $lineWidth = 48;
            $nuis = Sherbimet::justifyText(__('perkthime.niptikompanis')."|".$konfigurmet[2]->vlera, $lineWidth);
            $printer->text($nuis . "\n"); // Nipt.
            $dataora = Sherbimet::justifyText(__('perkthime.dataora')."|".Carbon::now()->format('d.m.Y H:i:s'), $lineWidth);
            $printer->text($dataora . "\n"); // Data/ora.
            $faturanr = Sherbimet::justifyText(__('perkthime.faturanr')."|".$fatura['numer_fature'], $lineWidth);
            $printer->text($faturanr . "\n"); // Nr fatures.
            $menyraPageses = TipPagese::find($fatura['id_tip_pagese']);
            $menyrapagesesText = Sherbimet::justifyText(__('perkthime.tippagese')."|".$menyraPageses->pershkrimi_pageses, $lineWidth);
            $printer->text($menyrapagesesText . "\n"); // Nr fatures.
            $monedha = Monedha::find($fatura['id_monedhe']);
            $monedhaKodi = Sherbimet::justifyText(__('perkthime.monedhalgr')."|".$monedha->kodi, $lineWidth);
            $printer->text($monedhaKodi . "\n"); // Monedha.
            $monedhaKodi = Sherbimet::justifyText(__('perkthime.kursi')."|".$fatura['kursi_kembimit'], $lineWidth);
            $printer->text($monedhaKodi . "\n"); // Kursi.
            if ($fatura['id_klienti']) {
                $printer->text("\n"); // Kursi.
            }
            // Te dhenat e klientit.
            if ($fatura['id_klienti']) {
                $printer->selectPrintMode(Printer::MODE_EMPHASIZED);
                $klienti = Klienti::find($fatura['id_klienti']);
                $printer->text( __('perkthime.detajeteblresesit'). "\n"); // Nr fatures.
                $printer->selectPrintMode();
                $emerklienti = Sherbimet::justifyText(__('perkthime.emriklientitprint')."|".$klienti->emer." ".$klienti->mbiemer, $lineWidth);
                $printer->text($emerklienti . "\n"); // Emri klientit.
                $niptiklinetit = Sherbimet::justifyText(__('perkthime.niptiid')."|".$klienti->nipti, $lineWidth);
                $printer->text($niptiklinetit . "\n"); // Nipt/id.
                $niptiklinetit = Sherbimet::justifyText(__('perkthime.adresaklientprint')."|".$klienti->adresa, $lineWidth);
                $printer->text($niptiklinetit . "\n"); // Adresa.
            }

            // Vendosim underline.
            $printer->text(str_repeat('-', $lineWidth)."\n");
            $printer->setJustification();
            $artikujtPerGrupim = [];
            // Vendosim artikujt.
            foreach ($fatura['id_artikulli'] as $key => $item) {
                $artikulli = Artikulli::find($fatura['id_artikulli'][$key]);
                $vat = Tvsh::find($artikulli->id_tvsh);
                $njesiaMatese = NjesiaMatese::find($artikulli->id_njesi_matese_shitje);
                $printer->text($artikulli->artikulli . "\n"); // Emri artikullit.
                $sasiaCmimiNjesiaTotali = Sherbimet::justifyText($fatura['sasia'][$key]." ".$njesiaMatese->simboli." x ".number_format($fatura['cmimi'][$key], 2)."|".number_format($fatura['total_artikull'][$key], 2), $lineWidth);
                $printer->text($sasiaCmimiNjesiaTotali . "\n"); // sasia/cmimi/vlera.
                $zbritjeArtikullit = floatval($fatura['zbritje'][$key]);
                if ($zbritjeArtikullit > 0) {
                    $vleraArtikullit = floatval($fatura['total_artikull'][$key]);
                    $zbritjeArtikullitPerqindje = $zbritjeArtikullit * 100 / $vleraArtikullit;
                    $printer->text(" ".number_format($vleraArtikullit + $zbritjeArtikullit, 2)."(-".number_format($zbritjeArtikullitPerqindje, 2)."%)" . "\n"); // Emri artikullit.
                }
                $kaTvsh = false;
                foreach ($artikujtPerGrupim as $index => $value) {
                    if ($value['id_tvsh'] == $vat->id) {
                        $artikujtPerGrupim[$index]['vlera_pa_tvsh'] += floatval($fatura['total_artikull_patvsh'][$key]);
                        $artikujtPerGrupim[$index]['vlera_tvsh'] += floatval($fatura['total_artikull'][$key]) - floatval($fatura['total_artikull_patvsh'][$key]);
                        $kaTvsh = true;
                        break;
                    }
                }
                if (!$kaTvsh) {
                    array_push($artikujtPerGrupim, array(
                        'id_tvsh' => $vat->id,
                        'kodi_tvsh' => $vat->kodi,
                        'tvsh' => $vat->vlera,
                        'vlera_pa_tvsh' => floatval($fatura['total_artikull_patvsh'][$key]),
                        'vlera_tvsh' => floatval($fatura['total_artikull'][$key]) - floatval($fatura['total_artikull_patvsh'][$key])
                    ));
                }
            }
            $printer->text(str_repeat('-', $lineWidth)."\n");
            $printer->selectPrintMode(Printer::MODE_EMPHASIZED | Printer::MODE_FONT_A);
            $totalifatures = Sherbimet::justifyText(__('perkthime.totalifatursprint')."|".number_format($fatura['nentotal'], 2), $lineWidth);
            $printer->text($totalifatures . "\n"); // Totali fatures.
            $printer->text(str_repeat('-', $lineWidth)."\n");
            $printer->selectPrintMode();
            foreach ($artikujtPerGrupim as $index => $value) {
                $paTvsh = Sherbimet::justifyText(__('perkthime.patvshprint')."|".number_format($value['vlera_pa_tvsh'], 2), $lineWidth);
                $printer->text($paTvsh . "\n"); // Vlera pa tvsh.
                $tvshkodi = Sherbimet::justifyText(__('perkthime.tvsh')." ".$value['kodi_tvsh']." ".$value['tvsh']."%|".number_format($value['vlera_tvsh'], 2), $lineWidth);
                $printer->text($tvshkodi . "\n"); // Vlera tvsh.
            }
            $printer->text(str_repeat('-', $lineWidth)."\n");
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text(__('perkthime.gjeneruarngaprog') . "\n"); // Totali fatures.
            $printer->cut();
            $printer->close();
            return 'sukses';

        } catch (Exception $err) {
            return $err;
        }

    }

    // Therrasim metoden per te printuar faturen ne printer termik.
    public static function printoPrinterTermikFiskal($fatura, $printeri) {

        try {

            $os = PHP_OS_FAMILY;
            switch ($os) {

                case 'Windows':
                    $computerName = gethostname();

                    $connector = new WindowsPrintConnector("smb://$computerName/$printeri->vlera");
                    break;

                case 'Linux':
                    $connector = new FilePrintConnector("/dev/usb/lp0");
                    break;

                case 'Darwin': // macOS
                    $connector = new FilePrintConnector("/dev/tty.usbserial");
                    break;

                default:
                    throw new Exception("Unsupported OS: $os");
            }

            $printer = new Printer($connector);

            $kokafatures = __('perkthime.titullifaturetatimore');
            $konfigurmet = DB::table('para_konfigurimet')->where('id_admin', '=', Helper::getIdAdmin())->get();
            $user = User::find(Helper::getIdAdmin());

            $printer->initialize();
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->selectPrintMode(Printer::MODE_DOUBLE_HEIGHT | Printer::MODE_EMPHASIZED | Printer::MODE_DOUBLE_WIDTH);
            $printer->text($kokafatures. "\n\n");
            $printer->selectPrintMode(Printer::MODE_FONT_A | Printer::MODE_EMPHASIZED);
            $printer->setTextSize(1, 1);
            $printer->text($konfigurmet[1]->vlera. "\n");
            $printer->selectPrintMode(Printer::MODE_FONT_A);
            $printer->text($konfigurmet[5]->vlera. "\n");
            $printer->text($user->qyteti->qyteti. "\n\n");

            $lineWidth = 48;
            $nuis = Sherbimet::justifyText(__('perkthime.niptikompanis')."|".$konfigurmet[2]->vlera, $lineWidth);
            $printer->text($nuis . "\n"); // Nipt.
            $dataora = Sherbimet::justifyText(__('perkthime.dataora')."|".Carbon::now()->format('d.m.Y H:i:s'), $lineWidth);
            $printer->text($dataora . "\n"); // Data/ora.
            $faturanr = Sherbimet::justifyText(__('perkthime.faturanr')."|".$fatura['invoiceNumber'], $lineWidth);
            $printer->text($faturanr . "\n"); // Nr fatures.
            $faturanr = Sherbimet::justifyText(__('perkthime.kodioperatorit')."|".$fatura['operatorCode'], $lineWidth);
            $printer->text($faturanr . "\n"); // Kodi operatorit.
            $faturanr = Sherbimet::justifyText(__('perkthime.njesiabiznesit')."|".$fatura['businessUnitCode'], $lineWidth);
            $printer->text($faturanr . "\n"); // Njesia biznesit.
            $menyraPageses = TipPagese::find($fatura['id_tip_pagese']);
            $menyrapagesesText = Sherbimet::justifyText(__('perkthime.tippagese')."|".$menyraPageses->pershkrimi_pageses, $lineWidth);
            $printer->text($menyrapagesesText . "\n"); // Menyra pageses.
            $monedha = Monedha::find($fatura['id_monedhe']);
            $monedhaKodi = Sherbimet::justifyText(__('perkthime.monedhalgr')."|".$monedha->kodi, $lineWidth);
            $printer->text($monedhaKodi . "\n"); // Monedha.
            $monedhaKodi = Sherbimet::justifyText(__('perkthime.kursi')."|".$fatura['kursi_kembimit'], $lineWidth);
            $printer->text($monedhaKodi . "\n"); // Kursi.
            if ($fatura['id_klienti']) {
                $printer->text("\n");
            }
            // Te dhenat e klientit.
            if ($fatura['id_klienti']) {
                $printer->selectPrintMode(Printer::MODE_EMPHASIZED);
                $klienti = Klienti::find($fatura['id_klienti']);
                $printer->text( __('perkthime.detajeteblresesit'). "\n"); // Nr fatures.
                $printer->selectPrintMode();
                $emerklienti = Sherbimet::justifyText(__('perkthime.emriklientitprint')."|".$klienti->emer." ".$klienti->mbiemer, $lineWidth);
                $printer->text($emerklienti . "\n"); // Emri klientit.
                $niptiklinetit = Sherbimet::justifyText(__('perkthime.niptiid')."|".$klienti->nipti, $lineWidth);
                $printer->text($niptiklinetit . "\n"); // Nipt/id.
                $niptiklinetit = Sherbimet::justifyText(__('perkthime.adresaklientprint')."|".$klienti->adresa, $lineWidth);
                $printer->text($niptiklinetit . "\n"); // Adresa.
            }

            // Vendosim underline.
            $printer->text(str_repeat('-', $lineWidth)."\n");
            $printer->setJustification();
            $artikujtPerGrupim = [];
            // Vendosim artikujt.
            foreach ($fatura['id_artikulli'] as $key => $item) {
                $artikulli = Artikulli::find($fatura['id_artikulli'][$key]);
                $vat = Tvsh::find($artikulli->id_tvsh);
                $njesiaMatese = NjesiaMatese::find($artikulli->id_njesi_matese_shitje);
                $printer->text($artikulli->artikulli . "\n"); // Emri artikullit.
                $sasiaCmimiNjesiaTotali = Sherbimet::justifyText($fatura['sasia'][$key]." ".$njesiaMatese->simboli." x ".number_format($fatura['cmimi'][$key], 2)."|".number_format($fatura['total_artikull'][$key], 2), $lineWidth);
                $printer->text($sasiaCmimiNjesiaTotali . "\n"); // sasia/cmimi/vlera.
                $zbritjeArtikullit = floatval($fatura['zbritje'][$key]);
                if ($zbritjeArtikullit > 0) {
                    $vleraArtikullit = floatval($fatura['total_artikull'][$key]);
                    $zbritjeArtikullitPerqindje = $zbritjeArtikullit * 100 / $vleraArtikullit;
                    $printer->text(" ".number_format($vleraArtikullit + $zbritjeArtikullit, 2)."(-".number_format($zbritjeArtikullitPerqindje, 2)."%)" . "\n"); // Emri artikullit.
                }
                $kaTvsh = false;
                foreach ($artikujtPerGrupim as $index => $value) {
                    if ($value['id_tvsh'] == $vat->id) {
                        $artikujtPerGrupim[$index]['vlera_pa_tvsh'] += floatval($fatura['total_artikull_patvsh'][$key]);
                        $artikujtPerGrupim[$index]['vlera_tvsh'] += floatval($fatura['total_artikull'][$key]) - floatval($fatura['total_artikull_patvsh'][$key]);
                        $kaTvsh = true;
                        break;
                    }
                }
                if (!$kaTvsh) {
                    array_push($artikujtPerGrupim, array(
                        'id_tvsh' => $vat->id,
                        'kodi_tvsh' => $vat->kodi,
                        'tvsh' => $vat->vlera,
                        'vlera_pa_tvsh' => floatval($fatura['total_artikull_patvsh'][$key]),
                        'vlera_tvsh' => floatval($fatura['total_artikull'][$key]) - floatval($fatura['total_artikull_patvsh'][$key])
                    ));
                }
            }
            $printer->text(str_repeat('-', $lineWidth)."\n");
            $printer->selectPrintMode(Printer::MODE_EMPHASIZED | Printer::MODE_FONT_A);
            $totalifatures = Sherbimet::justifyText(__('perkthime.totalifatursprint')."|".number_format($fatura['nentotal'], 2), $lineWidth);
            $printer->text($totalifatures . "\n"); // Totali fatures.
            $printer->text(str_repeat('-', $lineWidth)."\n");
            $printer->selectPrintMode();
            foreach ($artikujtPerGrupim as $index => $value) {
                $paTvsh = Sherbimet::justifyText(__('perkthime.patvshprint')."|".number_format($value['vlera_pa_tvsh'], 2), $lineWidth);
                $printer->text($paTvsh . "\n"); // Vlera pa tvsh.
                $tvshkodi = Sherbimet::justifyText(__('perkthime.tvsh')." ".$value['kodi_tvsh']." ".$value['tvsh']."%|".number_format($value['vlera_tvsh'], 2), $lineWidth);
                $printer->text($tvshkodi . "\n"); // Vlera tvsh.
            }
            $printer->text(str_repeat('-', $lineWidth)."\n");

            $printer->text(__('perkthime.nslf').": ".$fatura['iic']. "\n"); // NSLF.
            if ($fatura['fic']) {
                $printer->text(__('perkthime.nivf').": ".$fatura['fic']. "\n"); // Totali fatures.
            }
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("\n");
            $printer->qrCode($fatura['link'], Printer::QR_ECLEVEL_L, 5);
            $printer->text("\n");
            $printer->text(__('perkthime.gjeneruarngadaisy') . "\n"); // gjenruar nga.
            $printer->cut();
            $printer->close();
            return 'sukses';

        } catch (Exception $err) {
            return $err;
        }

    }


}
