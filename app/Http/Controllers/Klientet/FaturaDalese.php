<?php

namespace App\Http\Controllers\Klientet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\SherbimiFiskal\Faturat;
use App\Helper\Helper;
use App\Models\Klienti\FatureDalese;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Exception;
use DataTables;
use Illuminate\Http\Client\Response;

class FaturaDalese extends Controller
{

    // Rikthen nje view per te gjeneruar nje fature per nje klient me id.
    public function krijoFatureIdklient($klienti) {

        try {

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
                ])
                ->get();

            if (Helper::isAdmin()) {
                $dyqanet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $dyqanet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }

            $monedha = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $nr_fature = DB::table('faturat_dalese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->count();

            $klienti = DB::table('klientet')
                ->where([
                    ['id', '=', $klienti],
                    ['id_admin', '=', Helper::getIdAdmin()]
                ])
                ->first();

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

            $gjendja = DB::table('faturat_gjendje')
                ->where('delete', '=', false)
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('klientet.faturat_dalese', compact('klienti', 'dyqanet', 'konfigurimet', 'nr_fature', 'monedha', 'llogaritebankare','gjendja', 'menyra_pageses'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Rikthen nje view per te gjeneruar nje fature pa pasur nje id klienti.
    public function krijoFature() {

        try {

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
                ])
                ->get();

            if (Helper::isAdmin()) {
                $dyqanet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $dyqanet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }
                
            $monedha = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            
            $nr_fature = DB::table('faturat_dalese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->count();

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();
            
            $gjendja = DB::table('faturat_gjendje')
                ->where('delete', '=', false)
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('klientet.faturat_dalese_pa_id_klienti', compact('konfigurimet', 'dyqanet', 'nr_fature', 'monedha', 'llogaritebankare','gjendja', 'menyra_pageses'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Shton nje fature ne sistem.
    function shtoFatureIdklient(Request $request) {
       
        $request->validate([
            "nr_fatures" => 'required|integer',
            "id_dyqani" => 'required|integer',
            "data_leshimit" => 'required',
            "id_monedhe" => 'required|integer',
            "id_gjendje" => 'required|integer',
            "id_tip_pagese" => 'required|integer',
            "eshte_fiskale" => 'required',
            "id_artikulli.*" => 'required|integer|min:1',
            "sasia.*" => 'required|min:1',
            "sasia_konvertuese.*" => 'required|min:1',
            "cmimi.*" => 'required|min:1',
            "cmimi_patvsh.*" => 'required|min:1',
            "zbritje.*" => 'required|min:1',
            "total_artikull.*" => 'required|min:1',
            "total_artikull_patvsh.*" => 'required|min:1',
            "nentotal" => 'required',
            "nentotal_patvsh" => 'required',
            "zbritja_ekstra" => 'required',
            "transporti" => 'required',
            "total" => 'required'
        ]);

        try {

            DB::beginTransaction();

            $nr_fature = DB::table('faturat_dalese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->count();

            if ($request->eshte_fiskale == 'false') {

                $id = DB::table('faturat_dalese')->insertGetId([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_punonjesi' => Auth::id(),
                    'id_klienti' => $request->id_klienti,
                    'id_dyqani' => $request->id_dyqani,
                    'id_gjendje' => $request->id_gjendje,
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'id_monedhe' => $request->id_monedhe,
                    'data_fatures' => $request->data_leshimit,
                    'nentotal_patvsh' => $request->nentotal_patvsh,
                    'nentotal' => $request->nentotal,
                    'total' => $request->total,
                    'transporti' => $request->transporti,
                    'zbritja_ekstra' => $request->zbritja_ekstra,
                    'numer_fature' => ++$nr_fature,
                    'shenime' => $request->shenime,
                    'eshte_fiskale' => false
                ]);

                foreach ($request->id_artikulli as $key => $value) {
                    DB::table('faturat_dalese_artikuj')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_dyqani' => $request->id_dyqani,
                        'id_artikulli' => $request->id_artikulli[$key],
                        'cmimi' => $request->cmimi[$key],
                        'cmimi_patvsh' => $request->cmimi_patvsh[$key],
                        'sasia' => $request->sasia[$key],
                        'sasia_konvertuese' => $request->sasia_konvertuese[$key],
                        'zbritje' => $request->zbritje[$key],
                        'total_artikull' => $request->total_artikull[$key],
                        'total_artikull_patvsh' => $request->total_artikull_patvsh[$key],
                    ]);
                }

                if ($request->id_gjendje == 3) {
                    DB::table('faturat_dalse_transaksione')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_punonjesi' => Auth::id(),
                        'id_tip_pagese' => $request->id_tip_pagese,
                        'vlera' => $request->total,
                        'data_pageses' => $request->data_leshimit,
                    ]);
                }

                DB::commit();
                return back()->with('mesazhfaturedalese', $id);

            } else {

                $user = User::find(Helper::getIdAdmin());
                $faturaFiskale = Faturat::organizoTeDhenat($request->all());
                $response = Http::retry(3, 100)->withToken($user->fiskal_token)->post($user->fiskal_url.'/invoices/generateinvoice', $faturaFiskale);
                $faturaFiskale = $response->json();
                $statusMesazh = "";
                if ($faturaFiskale['response']['status'] == 'error') {
                    if (isset($faturaFiskale['response']['result']['cisError']['faultString'])) {
                        $statusMesazh = $faturaFiskale['response']['result']['cisError']['faultString'];
                    }
                }

                $id = DB::table('faturat_dalese')->insertGetId([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_punonjesi' => Auth::id(),
                    'id_klienti' => $request->id_klienti,
                    'id_dyqani' => $request->id_dyqani,
                    'id_gjendje' => $request->id_gjendje,
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'id_monedhe' => $request->id_monedhe,
                    'data_fatures' => $request->data_leshimit,
                    'nentotal_patvsh' => $request->nentotal_patvsh,
                    'nentotal' => $request->nentotal,
                    'total' => $request->total,
                    'transporti' => $request->transporti,
                    'zbritja_ekstra' => $request->zbritja_ekstra,
                    'numer_fature' => ++$nr_fature,
                    'shenime' => $request->shenime,
                    // Te dhenat fiskale.
                    'eshte_fiskale' => true,
                    'njesia_biznesit' => isset($faturaFiskale['response']['businessUnitCode']) ? $faturaFiskale['response']['businessUnitCode'] : null,
                    'kodi_operatorit' => isset($faturaFiskale['response']['operatorCode']) ? $faturaFiskale['response']['operatorCode'] : null,
                    'numer_fiskal' => isset($faturaFiskale['response']['invoiceNumber']) ? $faturaFiskale['response']['invoiceNumber'] : null,
                    'iic' => isset($faturaFiskale['response']['iic']) ? $faturaFiskale['response']['iic'] : null,
                    'fic' => isset($faturaFiskale['response']['fic']) ? $faturaFiskale['response']['fic'] : null,
                    'link_qrcode_fiskal' => isset($faturaFiskale['response']['link']) ? $faturaFiskale['response']['link'] : null,
                    'status_fiskal' => isset($faturaFiskale['response']['status']) ? $faturaFiskale['response']['status'] : null,
                    'status_mesazh' => $statusMesazh
                ]);

                foreach ($request->id_artikulli as $key => $value) {
                    DB::table('faturat_dalese_artikuj')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_dyqani' => $request->id_dyqani,
                        'id_artikulli' => $request->id_artikulli[$key],
                        'cmimi' => $request->cmimi[$key],
                        'cmimi_patvsh' => $request->cmimi_patvsh[$key],
                        'sasia' => $request->sasia[$key],
                        'sasia_konvertuese' => $request->sasia_konvertuese[$key],
                        'zbritje' => $request->zbritje[$key],
                        'total_artikull' => $request->total_artikull[$key],
                        'total_artikull_patvsh' => $request->total_artikull_patvsh[$key],
                    ]);
                }

                if ($request->id_gjendje == 3) {
                    DB::table('faturat_dalse_transaksione')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_punonjesi' => Auth::id(),
                        'id_tip_pagese' => $request->id_tip_pagese,
                        'vlera' => $request->total,
                        'data_pageses' => $request->data_leshimit,
                    ]);
                }

                DB::commit();
                if ($faturaFiskale['response']['status'] == 'error') {
                    return back()->with('faturanukufiskalizua', $statusMesazh);
                } else {
                    return back()->with('mesazhfaturedalesefiskal', $id);
                }

            }

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Rikthen nje view per te listuar te gjitha faturat.
    public function listoFaturat() {

        try {

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
                ])
                ->get();

            if (Helper::isAdmin()) {
                $dyqanet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $dyqanet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }

            return view('klientet.listo_faturat', compact('menyra_pageses', 'konfigurimet', 'llogaritebankare', 'dyqanet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston te gjitha faturat datatable.
    public function merrFaturat($iddyqani, $startdata, $enddata, $gjendja) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                FatureDalese::
                leftJoin('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
                ->leftJoin('users as punonjes', 'punonjes.id', '=', 'faturat_dalese.id_punonjesi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera) as vlerapaguar'),'faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'faturat_dalese.nentotal_patvsh', 'faturat_dalese.nentotal', 'faturat_dalese.transporti', 'faturat_dalese.zbritja_ekstra','faturat_dalese.id_gjendje', 'klientet.emer as emerklienti', 'klientet.mbiemer as mbiemerklienti', 'punonjes.emer as emerpunonjes', 'punonjes.mbiemer as mbimerpunonjes', 'para_monedhat.kodi', 'faturat_dalese.shenime')
                ->groupBy('faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'faturat_dalese.nentotal_patvsh', 'faturat_dalese.nentotal', 'faturat_dalese.transporti', 'faturat_dalese.zbritja_ekstra', 'klientet.emer', 'klientet.mbiemer', 'faturat_dalese.id_gjendje', 'punonjes.emer', 'punonjes.mbiemer', 'para_monedhat.kodi', 'faturat_dalese.shenime')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    $gjendja != 0 ? ['faturat_dalese.id_gjendje', '=', $gjendja] : ['faturat_dalese.id_gjendje', '!=', $gjendja],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id_rezervimi', '=', null]
                ])
            )
            ->filterColumn('punonjesfilter', function($query, $keyword) {
                $query->where('punonjes.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('punonjes.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('punonjes', function($row) {
                return $row->emerpunonjes.' '.$row->mbimerpunonjes;
            })
            ->filterColumn('klientfilter', function($query, $keyword) {
                $query->where('klientet.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('klientet.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('listofaturatdalese')) {
                    $privilegje .= '
                        <a href="/klientet/shikofaturen/'. $row->id .' "
                            class="btn btn-sm btn-success"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltshikofaturen').'">
                            <i class="far fa-eye"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('listofaturatdalese')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-info"
                            onclick="printoFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltprintofaturen').'">
                            <i class="fa fa-print"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('paguajfaturendalese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-primary"
                            onclick="paguajFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltpaguajftr').'">
                            <i class="far fa-check-square"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('listotransaksionetdalese') && $row->id_gjendje == 3 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="/klientet/listotransaksionetdalese/'. $row->id .' "
                            class="btn btn-sm btn-warning"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikotransaksionet').'">
                            <i class="far fa-arrow-alt-circle-left"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('anullofaturedalese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-secondary"
                            onclick="anulloFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                            <i class="far fa-window-close"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('riktheanullimdalese') && $row->id_gjendje == 4) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-warning"
                            onclick="riktheFaturenEAnuluar('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltriktheftr').'">
                            <i class="fas fa-exchange-alt"></i>
                        </a>
                    ';
                }
                return $privilegje;
            })
            ->addColumn('klienti', function($row) {
                $privilegje = '';
                $privilegje .=  ''.$row->emerklienti.' '.$row->mbiemerklienti.'';
                return $privilegje;
            })
            ->addColumn('datakrijimit', function($row) {
                $privilegje = '';
                $privilegje .=  ''.date('Y-m-d h:m:s', strtotime($row->created_at)).'';
                return $privilegje;
            })
            ->addColumn('shumatotale', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->total, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('shumapaguar', function($row) {
                $privilegje = '';
                $x = 0;
                if ($row->vlerapaguar == '') {
                    $privilegje .=  ''.$x.' '.$row->kodi.'';
                } else {
                    $privilegje .= ''.number_format($row->vlerapaguar, 2).' '.$row->kodi.'';
                }
                return $privilegje;
            })
            ->addColumn('nentotalipatvsh', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->nentotal_patvsh, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('nentotalimetvsh', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->nentotal, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('kostotransporti', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->transporti, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('zbritjeextra', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->zbritja_ekstra, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('gjendja', function($row) {
                if($row->id_gjendje == 4) {
                    return '<span class="statusfature1">'.__('perkthime.statusgjendjefatureanulluar').'</span>';
                } elseif($row->id_gjendje == 3){
                    return '<span class="statusfature2">'.__('perkthime.statusgjendjefaturepaguar').'</span>';
                } elseif($row->id_gjendje == 2) {
                    return '<span class="statusfature4">'.__('perkthime.statusgjendjefaturepjeserisht').'</span>';
                } elseif($row->id_gjendje == 1) {
                    return '<span class="statusfature3">'.__('perkthime.statusgjendjefaturepapaguar').'</span>';
                }
            })
            ->addColumn('tabeleArtikujt', function($row){
                $nrTable = 0;
                $artikujt = $row->artikujtEFatures()->with('artikulli')->get();
                $tabeleArtikujtHtml = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.tabelanumer').'</th><th>'.__('perkthime.artikulli').'</th><th>'.__('perkthime.sasiart').'</th><th>'.__('perkthime.cmimipatvshftr').'</th><th>'.__('perkthime.cmimiftr').'</th><th>'.__('perkthime.zbritjaftr').'</th><th>'.__('perkthime.totalipatvshtable').'</th><th class="roundet-colona-fundit">'.__('perkthime.totalitable').'</th></thead>';
                foreach ($artikujt as $artikulli) {
                    $nrTable ++;
                    $tabeleArtikujtHtml.= '<tr><td>'.$nrTable.'</td><td>'.$artikulli->artikulli->artikulli.'</td><td>'.$artikulli->sasia.' '. $artikulli->artikulli->njesiaMateseShitje->simboli.'</td><td>'.number_format($artikulli->cmimi_patvsh, 2).'</td><td>'.number_format($artikulli->cmimi, 2).'</td><td>'.number_format($artikulli->zbritje, 2).'</td><td>'.number_format($artikulli->total_artikull_patvsh, 2).'</td><td>'.number_format($artikulli->total_artikull, 2).'</td></tr>';
                }
                $tabeleArtikujtHtml.= '</table>';
                return $tabeleArtikujtHtml;
            })
            ->rawColumns(['action', 'punonjes', 'klienti', 'shumatotale', 'shumapaguar', 'nentotalipatvsh', 'nentotalimetvsh', 'kostotransporti', 'zbritjeextra', 'gjendja', 'datakrijimit', 'tabeleArtikujt'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Liston te gjitha faturat datatable.
    public function merrTotalinEFaturave($iddyqani, $startdata, $enddata, $gjendja) {

        try {
            
            return FatureDalese::join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera) as totalipaguar'), DB::raw('SUM(faturat_dalese.total) as totali'), 'para_monedhat.kodi')
                ->groupBy('para_monedhat.kodi')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    $gjendja != 0 ? ['faturat_dalese.id_gjendje', '=', $gjendja] : ['faturat_dalese.id_gjendje', '!=', $gjendja],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id_rezervimi', '=', null]
                ])
                ->get();
            
        } catch(Exception $e) {
            return [];
        }
    }

    // Rikthen nje view per te pare nje fature me id.
    public function shikoFaturen($idFature) {
        
        try {

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
                ])
                ->get();

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

            $fatura = DB::table('faturat_dalese')
                ->Join('dyqanet','dyqanet.id','=','faturat_dalese.id_dyqani')
                ->Join('faturat_gjendje','faturat_gjendje.id','=','faturat_dalese.id_gjendje')
                ->Join('para_monedhat','para_monedhat.id','=','faturat_dalese.id_monedhe')
                ->select('faturat_dalese.*', 'dyqanet.dyqani', 'para_monedhat.kodi', 'para_monedhat.kursi_kembimit', 'faturat_gjendje.gjendje')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id', '=', $idFature]
                ])
                ->first();
            $artikujt = null;
            $klienti = null;
            if ($fatura) {
                $artikujt = DB::table('faturat_dalese_artikuj')
                    ->join('artikujt', 'artikujt.id', '=', 'faturat_dalese_artikuj.id_artikulli')
                    ->join('artikuj_njesi_matese as njesimatesekonvertuese', 'njesimatesekonvertuese.id', '=', 'artikujt.id_njesi_matese_furnizim')
                    ->join('artikuj_njesi_matese as njesimatesebaze', 'njesimatesebaze.id', '=', 'artikujt.id_njesi_matese_shitje')
                    ->where([
                        ['faturat_dalese_artikuj.id_admin', '=', Helper::getIdAdmin()],
                        ['faturat_dalese_artikuj.delete', '=', false],
                        ['faturat_dalese_artikuj.id_fature', $fatura->id]
                    ])
                    ->select('faturat_dalese_artikuj.*', 'artikujt.artikulli', 'njesimatesekonvertuese.simboli as njesikonvertim', 'njesimatesebaze.simboli as njesibaze')
                    ->get();

                $klienti = DB::table('klientet')
                ->where([
                    ['id', '=', $fatura->id_klienti],
                    ['id_admin', '=', Helper::getIdAdmin()]
                ])
                ->first();

            } else {
                return back()->with('gabim', __('perkthime.dicshkoikeq'));
            }

            return view('klientet.shiko_faturen', compact('fatura', 'klienti', 'konfigurimet', 'llogaritebankare', 'artikujt'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
        
    }

    // Funksion per te anulluar faturen.
    function anulloFaturen(Request $request) {

        DB::beginTransaction();
        $validated = $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('faturat_dalese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id)
                ->update([
                    'id_gjendje' => 4
                ]);

            DB::table('faturat_dalese_artikuj')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_fature', '=', $request->id)
                ->update([
                    'delete' => 1,
                ]);

            DB::table('faturat_dalse_transaksione')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_fature', '=', $request->id)
                ->delete();
                
            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsfaturaanull'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Rikthe nje fature te anulluar.
    function riktheAnullim(Request $request) {
        
        DB::beginTransaction();
        $validated = $request->validate([
            'id' => 'required|integer'
        ]);

        try {

            DB::table('faturat_dalese')
                ->where('id', '=', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'id_gjendje' => 1
                ]);

            DB::table('faturat_dalese_artikuj')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_fature', '=', $request->id)
                ->update([
                    'delete' => 0,
                ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsfaturriktheanull'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Llogarit shume per tu paguar.
    function shumaPerpages($id) {

        try {

            $shuma = DB::table('faturat_dalese')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->select(DB::raw('faturat_dalese.total - SUM(faturat_dalse_transaksione.vlera)  as vleraperpagese'),'faturat_dalese.id','faturat_dalese.total', 'para_monedhat.kodi')
                ->groupBy('faturat_dalese.id','faturat_dalese.total', 'para_monedhat.kodi')
                ->where([
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id', '=', $id]
                ])
                ->get();
            
            return $shuma;
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Kontrollo shume.
    function kontrolloshumen(Request $request) {

        try {

            $shuma = DB::table('faturat_dalese')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera)  as vlerapaguar'),'faturat_dalese.id','faturat_dalese.total')
                ->groupBy('faturat_dalese.id','faturat_dalese.total')
                ->where([
                    ['faturat_dalese.id', '=', $request->id],
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()]
                ])
                ->get();
            
            if ($shuma[0]->vlerapaguar + $request->pertupaguar > $shuma[0]->total) {
               return 0;
            } else {
                return 1;
            }

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Paguan nje fature.
    function paguajFaturen(Request $request) {
        
        $validated = $request->validate([
            'id_fature' => 'required|integer',
            'id_tip_pagese' => 'required|integer',
            'data_pageses' => 'required',
            'pertupaguar' => 'required',
        ]);

        try {
        
            $perdorues = Auth::user();

            DB::beginTransaction();
            $shuma = DB::table('faturat_dalese')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera)  as vlerapaguar'),'faturat_dalese.id','faturat_dalese.total')
                ->groupBy('faturat_dalese.id','faturat_dalese.total')
                ->where([
                    ['faturat_dalese.id', $request->id_fature],
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()]
                ])
                ->get();

            if ($shuma[0]->vlerapaguar + $request->pertupaguar > $shuma[0]->total) {
                return back()->with('gabim', __('perkthime.dicshkoikeq'));
            } else if ($shuma[0]->vlerapaguar + $request->pertupaguar == $shuma[0]->total) {

                DB::table('faturat_dalese')
                    ->where('id', $request->id_fature)
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_gjendje' => 3
                    ]);

                DB::table('faturat_dalse_transaksione')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_fature' => $request->id_fature,
                    'id_punonjesi' => Auth::id(),
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'vlera' => $request->pertupaguar,
                    'data_pageses' => $request->data_pageses,
                    'shenime' => $request->shenime
                ]);

            } else {

                DB::table('faturat_dalese')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->where('id', $request->id_fature)
                    ->update([
                        'id_gjendje' => 2
                    ]);

                DB::table('faturat_dalse_transaksione')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_fature' => $request->id_fature,
                    'id_punonjesi' => Auth::id(),
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'vlera' => $request->pertupaguar,
                    'data_pageses' => $request->data_pageses,
                    'shenime' => $request->shenime
                ]);
            }
          
            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsfaturapg'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin nje fature.
    function fshijFaturen(Request $request) {

        DB::beginTransaction();
        $validated = $request->validate([
            'id' => 'required|integer'
        ]);

        try {

            DB::table('faturat_dalese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->id)
                ->update([
                    'id_gjendje' => 5,
                    'delete' => 1,
                ]);

            DB::table('faturat_dalese_artikuj')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_fature', $request->id)
                ->update([
                    'delete' => 1,
                ]);

            DB::table('faturat_dalse_transaksione')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_fature', $request->id)
                ->delete();

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsfaturfshimesukses'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Kontrollo sasine.
    public function kontrolloSasine(Request $request) {

        try {

            $sasiakalkuluar = DB::table('artikujt')
            ->where([
                ['id_admin', '=', Helper::getIdAdmin()],
                ['id', '=', $request->id],
                ['delete', '=', 0]
            ])
            ->leftJoinSub(
                DB::table('artikuj_hyrje_dalje')
                ->where('id_admin', Helper::getIdAdmin())
                ->where('id_dyqani', $request->idDyqani)
                ->where('id_tipi', 1)
                ->where('delete', false)
                ->select('id_artikull', DB::raw('sum(sasia) as sasiaHyrje'))
                ->groupBy('id_artikull'),
                'sasiaHyrje', function ($join) {
                    $join->on('artikujt.id', '=', 'sasiaHyrje.id_artikull');
                }
            )
            ->leftJoinSub(
                DB::table('artikuj_hyrje_dalje')
                ->where('id_admin', Helper::getIdAdmin())
                ->where('id_dyqani', $request->idDyqani)
                ->where('id_tipi', 2)
                ->where('delete', false)
                ->select('id_artikull', DB::raw('sum(sasia) as sasiaDalje'))
                ->groupBy('id_artikull'),
                'sasiaDalje', function ($join) {
                    $join->on('artikujt.id', '=', 'sasiaDalje.id_artikull');
                }
            )
            ->leftJoinSub(
                DB::table('faturat_dalese_artikuj')
                ->where('id_admin', Helper::getIdAdmin())
                ->where('id_dyqani', $request->idDyqani)
                ->where('delete', false)
                ->select('id_artikulli', DB::raw('sum(sasia) as sasiaShitje'))
                ->groupBy('id_artikulli'),
                'sasiaShitje', function ($join) {
                    $join->on('artikujt.id', '=', 'sasiaShitje.id_artikulli');
                }
            )
            ->leftJoinSub(
                DB::table('faturat_hyrse_artikuj')
                ->where('id_admin', Helper::getIdAdmin())
                ->where('id_dyqani', $request->idDyqani)
                ->where('delete', false)
                ->select('id_artikulli', DB::raw('sum(sasia) as sasiaBlerje'))
                ->groupBy('id_artikulli'),
                'sasiaBlerje', function ($join) {
                    $join->on('artikujt.id', '=', 'sasiaBlerje.id_artikulli');
                }
            )
            ->first();

            $sasiaHyrje = 0;
            if ($sasiakalkuluar->sasiaHyrje == null) {
                $sasiaHyrje = 0;
            } else {
                $sasiaHyrje = $sasiakalkuluar->sasiaHyrje;
            }
            $sasiaDalje = 0;
            if ($sasiakalkuluar->sasiaDalje == null) {
                $sasiaDalje = 0;
            } else {
                $sasiaDalje = $sasiakalkuluar->sasiaDalje;
            }
            $sasiaShitje = 0;
            if ($sasiakalkuluar->sasiaShitje == null) {
                $sasiaShitje = 0;
            } else {
                $sasiaShitje = $sasiakalkuluar->sasiaShitje;
            }
            $sasiaBlerje = 0;
            if ($sasiakalkuluar->sasiaBlerje == null) {
                $sasiaBlerje = 0;
            } else {
                $sasiaBlerje = $sasiakalkuluar->sasiaBlerje;
            }

            if ($sasiaHyrje + $sasiaBlerje - $sasiaDalje - $sasiaShitje - $request->sasia >= 0) {                
                return 1;
            } else {
                return 0;
            }
        } catch (Exception $err) {
            echo $err;
        }
    }

    // Listo transaksionet.
    public function listotransaksionet(Request $request) {

        try {

            if (Helper::isAdmin()) {
                $dyqanet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $dyqanet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }

            return view('klientet.listo_te_gjitha_transaksionet', compact('dyqanet'));

        } catch (Exception $err) {
            return [];
        }
    }

    // Listo transaksionet datatables.
    public function merrTransaksionetDalese($iddyqani, $startdata, $enddata) {

        try {

            return DataTables::of(
                DB::table('faturat_dalse_transaksione')
                    ->join('faturat_dalese', 'faturat_dalese.id', '=', 'faturat_dalse_transaksione.id_fature')
                    ->leftJoin('users as punonjes', 'punonjes.id', '=', 'faturat_dalse_transaksione.id_punonjesi')
                    ->leftJoin('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                    ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_dalse_transaksione.id_tip_pagese')
                    ->select('faturat_dalse_transaksione.*', 'para_tip_pagese.pershkrimi_pageses', 'faturat_dalese.numer_fature', 'para_monedhat.kodi','klientet.emer as emerklienti', 'klientet.mbiemer as mbiemerklienti', 'punonjes.emer as emerpunonjes', 'punonjes.mbiemer as mbimerpunonjes')
                    ->where([
                        !Helper::isAdmin() ? ['faturat_dalse_transaksione.id_punonjesi','=', Auth::id()] : ['faturat_dalse_transaksione.id_admin', '=', Helper::getIdAdmin()],
                        ['faturat_dalese.id_dyqani', '=', $iddyqani],
                        ['faturat_dalse_transaksione.data_pageses', '>=', $startdata],
                        ['faturat_dalse_transaksione.data_pageses', '<=', $enddata],
                        ['faturat_dalse_transaksione.delete', '=', false]
                    ])
                )
                ->filterColumn('punonjesfilter', function($query, $keyword) {
                    $query->where('punonjes.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('punonjes.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('punonjes', function($row) {
                    return $row->emerpunonjes.' '.$row->mbimerpunonjes;
                })
                ->filterColumn('filterklient', function($query, $keyword) {
                    $query->where('klientet.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('klientet.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('klienti', function($row) {
                    return $row->emerklienti.' '.$row->mbiemerklienti;
                })
                ->addColumn('shumapaguar', function($row) {
                    return number_format($row->vlera, 2).' '.$row->kodi;
                })
                ->rawColumns(['klienti', 'punonjes', 'shumapaguar'])
                ->toJson();
            
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Listo transaksionet e nje fature.
    public function listoTransaksionetDalese($id) {

        try {

            $transaksionet = DB::table('faturat_dalse_transaksione')
                ->join('faturat_dalese', 'faturat_dalese.id', '=', 'faturat_dalse_transaksione.id_fature')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_dalse_transaksione.id_tip_pagese')
                ->select('faturat_dalse_transaksione.*', 'para_tip_pagese.pershkrimi_pageses', 'faturat_dalese.numer_fature', 'para_monedhat.kodi')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalse_transaksione.id_punonjesi','=', Auth::id()] : ['faturat_dalse_transaksione.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalse_transaksione.id_fature', '=', $id],
                    ['faturat_dalse_transaksione.delete', '=', false]
                ])
                ->get();

            return view('klientet.listo_transaksionet',compact('transaksionet'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr nje fature me id.
    function merrFaturenMeId($id) {

        try {

            $fatura = FatureDalese::
                leftJoin('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
                ->join('dyqanet', 'dyqanet.id', '=', 'faturat_dalese.id_dyqani')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_dalese.id_tip_pagese')
                ->select(
                    'faturat_dalese.id',
                    'dyqanet.dyqani',
                    'faturat_dalese.numer_fature',
                    'faturat_dalese.eshte_fiskale',
                    'faturat_dalese.njesia_biznesit',
                    'faturat_dalese.kodi_operatorit',
                    'faturat_dalese.numer_fiskal',
                    'faturat_dalese.iic',
                    'faturat_dalese.fic',
                    'faturat_dalese.link_qrcode_fiskal',
                    'faturat_dalese.created_at',
                    'faturat_dalese.total',
                    'faturat_dalese.nentotal_patvsh',
                    'faturat_dalese.nentotal',
                    'faturat_dalese.transporti',
                    'faturat_dalese.zbritja_ekstra',
                    'klientet.emer as emerklienti',
                    'klientet.mbiemer as mbiemerklienti',
                    'klientet.nipti as niptklienti',
                    'klientet.telefon as telefonklienti',
                    'klientet.email as emailklienti',
                    'klientet.adresa as adresaklienti',
                    'para_monedhat.kodi',
                    'para_tip_pagese.pershkrimi_pageses',
                    'faturat_dalese.shenime'
                )
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id', '=', $id],
                ])
                ->first();

            $artikujt = DB::table('faturat_dalese_artikuj')
                ->join('artikujt', 'artikujt.id', '=', 'faturat_dalese_artikuj.id_artikulli')
                ->join('artikuj_njesi_matese as njesimatesekonvertuese', 'njesimatesekonvertuese.id', '=', 'artikujt.id_njesi_matese_furnizim')
                ->join('artikuj_njesi_matese as njesimatesebaze', 'njesimatesebaze.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->where([
                    ['faturat_dalese_artikuj.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese_artikuj.delete', '=', false],
                    ['faturat_dalese_artikuj.id_fature', $id]
                ])
                ->select('faturat_dalese_artikuj.*', 'artikujt.artikulli', 'njesimatesekonvertuese.simboli as njesikonvertim', 'njesimatesebaze.simboli as njesibaze')
                ->get();

                return response()->json([
                    'fatura'=> $fatura,
                    'artikujt'=> $artikujt
                ]);

        } catch (Exception $err) {
            return [];
        }

    }
}
