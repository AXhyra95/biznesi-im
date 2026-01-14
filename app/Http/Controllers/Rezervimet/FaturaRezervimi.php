<?php

namespace App\Http\Controllers\Rezervimet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Rezervimi\Rezervimi;
use App\Models\Rezervimi\RezervimeDhoma;
use App\Models\Klienti\FatureDalese;
use App\Models\User;
use App\SherbimiFiskal\Faturat;
use App\Helper\Helper;
use Illuminate\Support\Facades\Http;
use DataTables;
use Exception;

class FaturaRezervimi extends Controller
{

    // Shto porosi rezervimit.
    public function shtoPorosiRezervimit(Request $request) {

        $request->validate([
            "id_hoteli" => 'required|integer',
            "id_rezervimi" => 'required|integer',
            "id_rezervimi_dhome" => 'required|integer',
            "id_artikull.*" => 'required|integer|min:1',
            "sasia.*" => 'required|min:1',
            "cmimi.*" => 'required|min:1',
            "zbritje.*" => 'required|min:1',
            "total_artikull.*" => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();

            foreach ($request->id_artikull as $key => $value) {
                DB::table('faturat_dalese_artikuj')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_punonjesi' => Auth::id(),
                    'id_dyqani' => $request->id_hoteli,
                    'id_rezervimi' => $request->id_rezervimi,
                    'id_rezervimi_dhome' => $request->id_rezervimi_dhome,
                    'id_artikulli' => $request->id_artikull[$key],
                    'cmimi' => $request->cmimi[$key],
                    'cmimi_patvsh' => $request->cmimi_patvsh[$key],
                    'sasia' => $request->sasia[$key],
                    'sasia_konvertuese' => $request->sasia[$key],
                    'zbritje' => $request->zbritje[$key],
                    'total_artikull' => $request->total_artikull[$key],
                    'total_artikull_patvsh' => $request->total_artikull_patvsh[$key],
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesporosirezervimitshtim'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Funksion per te marre rezervimin me id, dhomat dhe porosite per ti faturuar.
    public function merrRezervimMeId($idrezervimi) {

        try {

            $rezervimi = Rezervimi::join('klientet', 'klientet.id', '=', 'rezervimet.id_klienti')
            ->where([
                ['rezervimet.id', '=', $idrezervimi],
                ['rezervimet.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervimet.id_klienti',
                'klientet.emer as emri',
                'klientet.mbiemer as mbiemri',
                'klientet.nipti as nr_personal',
                'klientet.telefon',
                'rezervimet.kursi_kembimit_rezervimit',
                'rezervimet.id_monedha'
            )
            ->first();

            $rezervimeDhoma = RezervimeDhoma::join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
            ->leftJoin('rezervim_fature_dhome', 'rezervime_dhoma.id', '=', 'rezervim_fature_dhome.id_rezervimi_dhome')
            ->leftJoin('faturat_dalese', 'faturat_dalese.id', '=', 'rezervim_fature_dhome.id_fature')
            ->join('kategori_dhomash', 'dhomat.id_kategorie', 'kategori_dhomash.id')
            ->where([
                ['rezervime_dhoma.id_rezervimi', '=', $idrezervimi],
                ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervim_fature_dhome.id as id_rezervim_fature_dhome',
                'faturat_dalese.id_gjendje as id_gjendje_fature',
                'rezervime_dhoma.*',
                'dhomat.dhoma',
                'dhomat.ngjyra',
                'kategori_dhomash.kategoria'
            )
            ->get();

            $porositeRezervimeDhoma = Rezervimi::join('rezervime_dhoma', 'rezervime_dhoma.id_rezervimi', '=', 'rezervimet.id')
            ->join('faturat_dalese_artikuj', 'faturat_dalese_artikuj.id_rezervimi_dhome', '=', 'rezervime_dhoma.id')
            ->leftJoin('rezervim_fature_dhome', 'faturat_dalese_artikuj.id', '=', 'rezervim_fature_dhome.id_rezervimi_porosi')
            ->leftJoin('faturat_dalese', 'faturat_dalese.id', '=', 'rezervim_fature_dhome.id_fature')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
            ->join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
            ->join('artikujt', 'artikujt.id', '=', 'faturat_dalese_artikuj.id_artikulli')
            ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
            ->where([
                ['rezervimet.id', '=', $idrezervimi],
                ['rezervimet.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervim_fature_dhome.id as id_rezervim_fature_dhome',
                'faturat_dalese.id_gjendje as id_gjendje_fature',
                'para_monedhat.kodi',
                'rezervime_dhoma.id as id_rezervimi_dhoma',
                'dhomat.dhoma',
                'dhomat.ngjyra',
                'artikujt.artikulli',
                'faturat_dalese_artikuj.id as id_fatura_dalese_artikuj',
                'artikuj_njesi_matese.simboli',
                'faturat_dalese_artikuj.cmimi',
                'faturat_dalese_artikuj.sasia',
                'faturat_dalese_artikuj.zbritje',
                'faturat_dalese_artikuj.total_artikull_patvsh',
                'faturat_dalese_artikuj.total_artikull'
            )
            ->get();

            return response()->json([
                'rezervimi'=> $rezervimi,
                'rezervimeDhoma'=> $rezervimeDhoma,
                'porositeRezervimeDhoma' => $porositeRezervimeDhoma
            ]);

        } catch (Exception $err) {
            return 'error';
        }
    }

    // Shto fature rezervimit.
    public function gjeneroFatureRezervimit(Request $request) {

        $request->validate([
            "id_hoteli" => 'required|integer',
            "id_rezervimi" => 'required|integer',
            "id_monedhe_fature_rezervimi" => 'required|integer',
            "id_klienti_fature_rezervimi" => 'required|integer',
            "id_gjendje" => 'required|integer',
            "totali_zbritjes_fature_rezervimi" => 'required',
            "shuma_pa_tvsh_fature_rezervimi" => 'required',
            "shuma_totale_fature_rezervimi" => 'required'
        ]);

        try {

            DB::beginTransaction();
            $kaPorosiOseDhome = false;
            if ($request->rezervime_dhoma_id) $kaPorosiOseDhome = true;

            if ($request->porosi_rezervime_id) $kaPorosiOseDhome = true;

            if ($kaPorosiOseDhome) {

                $nr_fature = DB::table('faturat_dalese')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->count();

                if ($request->eshte_fiskale == 'false') {

                    $idFature = DB::table('faturat_dalese')->insertGetId([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_punonjesi' => Auth::id(),
                        'id_klienti' => $request->id_klienti_fature_rezervimi,
                        'id_dyqani' => $request->id_hoteli,
                        'id_rezervimi' => $request->id_rezervimi,
                        'id_gjendje' => $request->id_gjendje,
                        'id_monedhe' => $request->id_monedhe_fature_rezervimi,
                        'id_tip_pagese' => $request->id_tip_pagese,
                        'data_fatures' => date('Y-m-d H:i:s'),
                        'nentotal_patvsh' => $request->shuma_pa_tvsh_fature_rezervimi,
                        'nentotal' => $request->shuma_totale_fature_rezervimi,
                        'total' => $request->shuma_totale_fature_rezervimi,
                        'transporti' => 0,
                        'zbritja_ekstra' => 0,
                        'numer_fature' => ++$nr_fature,
                        'shenime' => $request->shenime,
                        'eshte_fiskale' => false
                    ]);

                    if ($request->rezervime_dhoma_id) {
                        foreach ($request->rezervime_dhoma_id as $key => $value) {
                            $dhoma = RezervimeDhoma::find($value)->dhoma;
                            DB::table('rezervim_fature_dhome')->insert([
                                'id_admin' => Helper::getIdAdmin(),
                                'id_dyqani' => $request->id_hoteli,
                                'id_fature' => $idFature,
                                'id_monedha' => $request->id_monedhe_fature_rezervimi,
                                'id_rezervimi_dhome' => $value,
                                'pershkrimi' => $dhoma->kategoria->kategoria.' - '.$dhoma->dhoma,
                                'sasia' => $request->netet_dhome_rezervim[$key],
                                'cmimi' => $request->cmimi_dhome_rezervim[$key],
                                'zbritja' => $request->vlera_zbritjes_dhome_rezervim[$key],
                                'totali' => $request->vlera_me_tvsh_dhome_rezervim[$key],
                                'total_patvsh' => $request->vlera_pa_tvsh_dhome_rezervim[$key]
                            ]);
                        }
                    }

                    if ($request->porosi_rezervime_id) {
                        foreach ($request->porosi_rezervime_id as $key => $value) {
                            DB::table('rezervim_fature_dhome')->insert([
                                'id_admin' => Helper::getIdAdmin(),
                                'id_dyqani' => $request->id_hoteli,
                                'id_fature' => $idFature,
                                'id_monedha' => $request->id_monedhe_fature_rezervimi,
                                'id_rezervimi_porosi' => $value,
                                'pershkrimi' => $request->artikulli_porosi_rezervim[$key],
                                'sasia' => $request->sasia_porosi_rezervim[$key],
                                'cmimi' => $request->cmimi_porosi_rezervim[$key],
                                'zbritja' => $request->vlera_zbritjes_porosi_rezervim[$key],
                                'totali' => $request->vlera_me_tvsh_porosi_rezervim[$key],
                                'total_patvsh' => $request->vlera_pa_tvsh_porosi_rezervim[$key]
                            ]);
                        }
                    }

                    if ($request->id_gjendje == 3) {
                        DB::table('faturat_dalse_transaksione')->insert([
                            'id_admin' => Helper::getIdAdmin(),
                            'id_fature' => $idFature,
                            'id_punonjesi' => Auth::id(),
                            'id_tip_pagese' => $request->id_tip_pagese,
                            'vlera' => $request->shuma_totale_fature_rezervimi,
                            'data_pageses' => date('Y-m-d H:i:s')
                        ]);
                    }

                    DB::commit();
                    return back()->with('mesazh', __('perkthime.suksesfaturerezervimitshtim'));

                } else {

                    $user = User::find(Helper::getIdAdmin());
                    $faturaFiskale = Faturat::organizoTeDhenatRezervim($request->all());
                    $response = Http::withToken($user->fiskal_token)->post($user->fiskal_url.'/invoices/generateinvoice', $faturaFiskale);
                    $faturaFiskale = $response->json();
                    $statusMesazh = "";
                    if (isset($faturaFiskale['response']['status'])) {
                        if ($faturaFiskale['response']['status'] == 'error') {
                            if (isset($faturaFiskale['response']['result']['cisError']['faultString'])) {
                                $statusMesazh = $faturaFiskale['response']['result']['cisError']['faultString'];
                            }
                        }
                        $idFature = DB::table('faturat_dalese')->insertGetId([
                            'id_admin' => Helper::getIdAdmin(),
                            'id_punonjesi' => Auth::id(),
                            'id_klienti' => $request->id_klienti_fature_rezervimi,
                            'id_dyqani' => $request->id_hoteli,
                            'id_rezervimi' => $request->id_rezervimi,
                            'id_gjendje' => $request->id_gjendje,
                            'id_monedhe' => $request->id_monedhe_fature_rezervimi,
                            'id_tip_pagese' => $request->id_tip_pagese,
                            'data_fatures' => date('Y-m-d H:i:s'),
                            'nentotal_patvsh' => $request->shuma_pa_tvsh_fature_rezervimi,
                            'nentotal' => $request->shuma_totale_fature_rezervimi,
                            'total' => $request->shuma_totale_fature_rezervimi,
                            'transporti' => 0,
                            'zbritja_ekstra' => 0,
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
    
                        if ($request->rezervime_dhoma_id) {
                            foreach ($request->rezervime_dhoma_id as $key => $value) {
                                $dhoma = RezervimeDhoma::find($value)->dhoma;
                                DB::table('rezervim_fature_dhome')->insert([
                                    'id_admin' => Helper::getIdAdmin(),
                                    'id_dyqani' => $request->id_hoteli,
                                    'id_fature' => $idFature,
                                    'id_monedha' => $request->id_monedhe_fature_rezervimi,
                                    'id_rezervimi_dhome' => $value,
                                    'pershkrimi' => $dhoma->kategoria->kategoria.' - '.$dhoma->dhoma,
                                    'sasia' => $request->netet_dhome_rezervim[$key],
                                    'cmimi' => $request->cmimi_dhome_rezervim[$key],
                                    'zbritja' => $request->vlera_zbritjes_dhome_rezervim[$key],
                                    'totali' => $request->vlera_me_tvsh_dhome_rezervim[$key],
                                    'total_patvsh' => $request->vlera_pa_tvsh_dhome_rezervim[$key]
                                ]);
                            }
                        }
    
                        if ($request->porosi_rezervime_id) {
                            foreach ($request->porosi_rezervime_id as $key => $value) {
                                DB::table('rezervim_fature_dhome')->insert([
                                    'id_admin' => Helper::getIdAdmin(),
                                    'id_dyqani' => $request->id_hoteli,
                                    'id_fature' => $idFature,
                                    'id_monedha' => $request->id_monedhe_fature_rezervimi,
                                    'id_rezervimi_porosi' => $value,
                                    'pershkrimi' => $request->artikulli_porosi_rezervim[$key],
                                    'sasia' => $request->sasia_porosi_rezervim[$key],
                                    'cmimi' => $request->cmimi_porosi_rezervim[$key],
                                    'zbritja' => $request->vlera_zbritjes_porosi_rezervim[$key],
                                    'totali' => $request->vlera_me_tvsh_porosi_rezervim[$key],
                                    'total_patvsh' => $request->vlera_pa_tvsh_porosi_rezervim[$key]
                                ]);
                            }
                        }
    
                        if ($request->id_gjendje == 3) {
                            DB::table('faturat_dalse_transaksione')->insert([
                                'id_admin' => Helper::getIdAdmin(),
                                'id_fature' => $idFature,
                                'id_punonjesi' => Auth::id(),
                                'id_tip_pagese' => $request->id_tip_pagese,
                                'vlera' => $request->shuma_totale_fature_rezervimi,
                                'data_pageses' => date('Y-m-d H:i:s')
                            ]);
                        }

                        DB::commit();
                        if ($faturaFiskale['response']['status'] == 'error') {
                            return back()->with('faturanukufiskalizua', str_replace('"', '', $statusMesazh));
                        } else {
                            return back()->with('mesazhfaturedalesefiskal', $idFature);
                        }
                    } else {
                        if (isset($faturaFiskale['details'][0]['message'])) {
                            $statusMesazh = $faturaFiskale['details'][0]['message'];
                        }
                        return back()->with('faturepatedhenamesazh', str_replace('"', '', $statusMesazh));
                    }
                }
                
            } else {
                DB::commit();
                return back()->with('faturepatedhena', __('perkthime.faturepatedhenamesazh'));
            }

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Funksion per te marre faturat e nje rezervimi.
    public function merrFaturatERezervimit($idrezervimi) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                FatureDalese::join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera) as vlerapaguar'),'faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.total','faturat_dalese.id_gjendje','para_monedhat.kodi','faturat_dalese.shenime')
                ->groupBy('faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.total','faturat_dalese.id_gjendje','para_monedhat.kodi','faturat_dalese.shenime')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_rezervimi', '=', $idrezervimi],
                    ['faturat_dalese.delete', '=', false]
                ])
            )
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('listofaturatrezervimit')) {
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
                if ($perdorues->can('paguajfaturenrezervimit') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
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
                if ($perdorues->can('anullofaturerezervimit') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-secondary"
                            onclick="anulloFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                            <i class="far fa-window-close"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('riktheanullimrezervimit') && $row->id_gjendje == 4) {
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
                $artikujt = $row->rezervimFatureDhome()->get();
                $tabeleArtikujtHtml = '
                <table class="table table-striped" style="width: 50%;">
                    <thead>
                        <th class="roundet-colona-pare">'.__('perkthime.pershkrimirezervimfaturedhome').'</th>
                        <th>'.__('perkthime.sasiart').'</th>
                        <th>'.__('perkthime.cmimiftr').'</th>
                        <th>'.__('perkthime.zbritjaftr').'</th>
                        <th class="roundet-colona-fundit">'.__('perkthime.totaliartikullrezervim').'</th>
                    </thead>';
                foreach ($artikujt as $artikulli) {
                    $njesia = "";
                    if ($artikulli->id_rezervimi_dhome) {
                        $njesia = __('perkthime.nete');
                    } else {
                        $njesia = $artikulli->rezervimePorosi->artikulli->njesiaMateseShitje->simboli;
                    }

                    $tabeleArtikujtHtml.= '
                    <tr>
                        <td>'.$artikulli->pershkrimi.'</td>
                        <td>'.$artikulli->sasia.' '. $njesia.'</td>
                        <td>'.number_format($artikulli->cmimi, 2).'</td>
                        <td>'.number_format($artikulli->zbritje, 2).'</td>
                        <td>'.number_format($artikulli->totali, 2).'</td>
                    </tr>';
                }
                $tabeleArtikujtHtml.= '</table>';
                return $tabeleArtikujtHtml;
            })
            ->rawColumns(['action', 'shumatotale', 'shumapaguar', 'gjendja',  'datakrijimit', 'tabeleArtikujt'])
            ->toJson();
        } catch(Exception $e) {
            error_log($e);
            return [];
        }

    }

    // Merr nje fature me id.
    function merrFaturenMeId($id) {

        try {

            $fatura = FatureDalese::
                join('users', 'users.id', '=', 'faturat_dalese.id_punonjesi')
                ->leftJoin('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
                ->join('rezervimet', 'rezervimet.id', '=', 'faturat_dalese.id_rezervimi')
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
                    'users.emer as emripunonjesit',
                    'users.mbiemer as mbiemripunonjesit',
                    'rezervimet.numri_rezervimit',
                    'faturat_dalese.numer_fature',
                    'faturat_dalese.created_at',
                    'faturat_dalese.total',
                    'faturat_dalese.nentotal_patvsh',
                    'faturat_dalese.nentotal',
                    'faturat_dalese.transporti',
                    'faturat_dalese.zbritja_ekstra',
                    'faturat_dalese.id_gjendje',
                    'klientet.emer as emerklienti',
                    'klientet.mbiemer as mbiemerklienti',
                    'klientet.nipti as niptklienti',
                    'klientet.telefon as telefonklienti',
                    'klientet.email as emailklienti',
                    'klientet.adresa as adresaklienti',
                    'para_monedhat.kodi',
                    'faturat_dalese.shenime',
                    'para_tip_pagese.pershkrimi_pageses'
                )
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id', '=', $id],
                ])
                ->first();

            $artikujt = DB::table('rezervim_fature_dhome')
                ->leftJoin('faturat_dalese_artikuj', 'faturat_dalese_artikuj.id', '=', 'rezervim_fature_dhome.id_rezervimi_porosi')
                ->leftJoin('artikujt', 'artikujt.id', '=', 'faturat_dalese_artikuj.id_artikulli')
                ->leftJoin('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->where([
                    ['rezervim_fature_dhome.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervim_fature_dhome.id_fature', $id]
                ])
                ->select('rezervim_fature_dhome.*','artikuj_njesi_matese.simboli')
                ->get();

                return response()->json([
                    'fatura'=> $fatura,
                    'artikujt'=> $artikujt
                ]);

        } catch (Exception $err) {
            return [];
        }

    }

    // Rikthen nje view per te listuar te gjitha faturat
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
                $hotelet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $hotelet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }

            return view('rezervimet.lista_faturat', compact('menyra_pageses', 'konfigurimet', 'llogaritebankare', 'hotelet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston te gjitha faturat datatable.
    public function merrFaturat($startdata, $enddata, $idhoteli, $gjendja) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                FatureDalese::
                leftJoin('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
                ->leftJoin('users as punonjes', 'punonjes.id', '=', 'faturat_dalese.id_punonjesi')
                ->join('rezervimet', 'faturat_dalese.id_rezervimi', '=', 'rezervimet.id')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(
                    DB::raw('SUM(faturat_dalse_transaksione.vlera) as vlerapaguar'),
                    'faturat_dalese.id',
                    'faturat_dalese.numer_fature',
                    'faturat_dalese.created_at',
                    'faturat_dalese.total',
                    'faturat_dalese.nentotal_patvsh',
                    'faturat_dalese.id_gjendje',
                    'rezervimet.numri_rezervimit',
                    'klientet.emer as emerklienti',
                    'klientet.mbiemer as mbiemerklienti',
                    'punonjes.emer as emerpunonjes',
                    'punonjes.mbiemer as mbimerpunonjes',
                    'para_monedhat.kodi',
                    'faturat_dalese.shenime'
                )
                ->groupBy(
                    'faturat_dalese.id',
                    'faturat_dalese.numer_fature',
                    'faturat_dalese.created_at',
                    'faturat_dalese.total',
                    'faturat_dalese.nentotal_patvsh',
                    'rezervimet.numri_rezervimit',
                    'klientet.emer',
                    'klientet.mbiemer',
                    'faturat_dalese.id_gjendje',
                    'punonjes.emer',
                    'punonjes.mbiemer',
                    'para_monedhat.kodi',
                    'faturat_dalese.shenime'
                )
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    ['faturat_dalese.id_dyqani', '=', $idhoteli],
                    $gjendja != 0 ? ['faturat_dalese.id_gjendje', '=', $gjendja] : ['faturat_dalese.id_gjendje', '!=', $gjendja],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id_rezervimi', '!=', null]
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
                if ($perdorues->can('listofaturatrezervimit')) {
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
                if ($perdorues->can('paguajfaturenrezervimit') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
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
                if ($row->id_gjendje == 3 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="/klientet/listotransaksionetdalese/'. $row->id .' "
                            class="btn btn-sm btn-warning"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikotransaksionet').'">
                            <i class="far fa-arrow-alt-circle-left"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('anullofaturerezervimit') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-secondary"
                            onclick="anulloFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                            <i class="far fa-window-close"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('riktheanullimrezervimit') && $row->id_gjendje == 4) {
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
                $artikujt = $row->rezervimFatureDhome()->get();
                $tabeleArtikujtHtml = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.tabelanumer').'</th><th>'.__('perkthime.artikullpershkrimirezervim').'</th><th>'.__('perkthime.sasiart').'</th><th>'.__('perkthime.cmimiftr').'</th><th>'.__('perkthime.zbritjaftr').'</th><th>'.__('perkthime.totalipatvshtable').'</th><th class="roundet-colona-fundit">'.__('perkthime.totalitable').'</th></thead>';
                foreach ($artikujt as $artikulli) {
                    $nrTable ++;
                    $njesia = "";
                    if ($artikulli->id_rezervimi_dhome) {
                        $njesia = __('perkthime.nete');
                    } else {
                        $njesia = $artikulli->rezervimePorosi->artikulli->njesiaMateseShitje->simboli;
                    }
                    $tabeleArtikujtHtml.= '<tr><td>'.$nrTable.'</td><td>'.$artikulli->pershkrimi.'</td><td>'.$artikulli->sasia.' '.$njesia.'</td><td>'.number_format($artikulli->cmimi, 2).'</td><td>'.number_format($artikulli->zbritja, 2).'</td><td>'.number_format($artikulli->total_patvsh, 2).'</td><td>'.number_format($artikulli->totali, 2).'</td></tr>';
                }
                $tabeleArtikujtHtml.= '</table>';
                return $tabeleArtikujtHtml;
            })
            ->rawColumns(['action', 'punonjes', 'klienti', 'shumatotale', 'shumapaguar', 'nentotalipatvsh', 'gjendja', 'datakrijimit', 'tabeleArtikujt'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Liston te gjitha faturat datatable.
    public function merrTotalinEFaturaveRezervimit($startdata, $enddata, $idhoteli, $gjendja) {

        try {
            
            return FatureDalese::join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera) as totalipaguar'), DB::raw('SUM(faturat_dalese.total) as totali'), 'para_monedhat.kodi')
                ->groupBy('para_monedhat.kodi')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $idhoteli],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    $gjendja != 0 ? ['faturat_dalese.id_gjendje', '=', $gjendja] : ['faturat_dalese.id_gjendje', '!=', $gjendja],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id_rezervimi', '!=', null]
                ])
                ->get();
            
        } catch(Exception $e) {
            return [];
        }
    }
    
}
