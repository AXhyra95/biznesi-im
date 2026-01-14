<?php
namespace App\Http\Controllers\Furnitoret;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Furnitori\FatureHyrese;
use App\Models\User;
use DataTables;
use Exception;
use App\Helper\Helper;

class FaturaHyrese extends Controller
{

    // Rikthen nje view per te gjeneruar nje fature per nje funitor me id.
    public function krijoFatureIdFurnitor($furnitori) {

        try {

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
                ])
                ->get();
                
            $monedha = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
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
            
            $nr_fature = DB::table('faturat_hyrese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->count();

            $furnitori = DB::table('furnitoret')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['id', '=', $furnitori]
                ])
                ->first();

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();
            
            $gjendja = DB::table('faturat_gjendje')
                ->where('delete', false)
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('furnitoret.faturat_hyrese', compact('furnitori', 'dyqanet', 'konfigurimet', 'nr_fature', 'monedha', 'llogaritebankare','gjendja', 'menyra_pageses'));

        } catch (Exception $err) {            
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Rikthen nje view per te gjeneruar nje fature pa pasur nje id furnitori.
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
            
            $nr_fature = DB::table('faturat_hyrese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->count();

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();
            
            $gjendja = DB::table('faturat_gjendje')
                ->where('delete', false)
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('furnitoret.faturat_hyrese_pa_id_furnitor', compact('konfigurimet', 'dyqanet', 'nr_fature', 'monedha', 'llogaritebankare','gjendja', 'menyra_pageses'));
            
        } catch (Exception $err) {            
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Shton nje fature ne sistem.
    function shtoFatureIdFurnitor(Request $request) {

        $request->validate([
            "nr_fatures" => 'required',
            "id_dyqani" => 'required',
            "data_leshimit" => 'required',
            "id_monedhe" => 'required',
            "id_gjendje" => 'required',
            "id_artikulli.*" => 'required|min:1',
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

            $nr_fature = DB::table('faturat_hyrese')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->count();

            $id = DB::table('faturat_hyrese')->insertGetId([
                'id_admin' => Helper::getIdAdmin(),
                'id_punonjesi' => Auth::id(),
                'id_funitori' => $request->id_funitori,
                'id_dyqani' => $request->id_dyqani,
                'id_gjendje' => $request->id_gjendje,
                'id_monedhe' => $request->id_monedhe,
                'data_fatures' => $request->data_leshimit,
                'nentotal' => $request->nentotal,
                'nentotal_patvsh' => $request->nentotal_patvsh,
                'total' => $request->total,
                'transporti' => $request->transporti,
                'zbritja_ekstra' => $request->zbritja_ekstra,
                'numer_fature' => ++$nr_fature,
                'shenime' => $request->shenime
            ]);

            foreach ($request->id_artikulli as $key => $value) {
                DB::table('faturat_hyrse_artikuj')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $request->id_dyqani,
                    'id_fature'=> $id,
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
                DB::table('faturat_hyrse_transaksione')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_fature' => $id,
                    'id_punonjesi' => Auth::id(),
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'vlera' => $request->total,
                    'data_pageses' => $request->data_leshimit,
                ]);
            }

            DB::commit();
            return back()->with('mesazhfaturehyrese', $id);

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

            return view('furnitoret.listo_faturat',compact('menyra_pageses', 'llogaritebankare', 'konfigurimet', 'dyqanet'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston te gjitha faturat datatable.
    public function merrFaturat($iddyqani, $startdata, $enddata, $gjendja) {

        try {

            $perdorues = Auth::user();

            return DataTables::of(
                FatureHyrese::
                    leftJoin('furnitoret', 'furnitoret.id', '=', 'faturat_hyrese.id_funitori')
                    ->leftJoin('users as punonjes', 'punonjes.id', '=', 'faturat_hyrese.id_punonjesi')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                    ->leftJoin('faturat_hyrse_transaksione', 'faturat_hyrse_transaksione.id_fature', '=', 'faturat_hyrese.id')
                    ->select(DB::raw('SUM(faturat_hyrse_transaksione.vlera) as vlerapaguar'),'faturat_hyrese.id','faturat_hyrese.numer_fature','faturat_hyrese.created_at','faturat_hyrese.data_fatures', 'faturat_hyrese.id_gjendje', 'faturat_hyrese.total', 'faturat_hyrese.nentotal_patvsh', 'faturat_hyrese.nentotal', 'faturat_hyrese.transporti', 'faturat_hyrese.zbritja_ekstra', 'furnitoret.emer as emerfurnitor', 'furnitoret.mbiemer as mbiemerfurnnitor', 'punonjes.emer as emerpunonjes', 'punonjes.mbiemer as mbimerpunonjes', 'para_monedhat.kodi', 'faturat_hyrese.shenime')
                    ->groupBy('faturat_hyrese.id','faturat_hyrese.numer_fature','faturat_hyrese.created_at','faturat_hyrese.data_fatures','faturat_hyrese.total', 'faturat_hyrese.nentotal_patvsh', 'faturat_hyrese.nentotal', 'faturat_hyrese.transporti', 'faturat_hyrese.zbritja_ekstra', 'faturat_hyrese.id_gjendje', 'furnitoret.emer', 'furnitoret.mbiemer', 'punonjes.emer', 'punonjes.mbiemer', 'para_monedhat.kodi', 'faturat_hyrese.shenime')
                    ->where([
                        !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                        ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                        ['faturat_hyrese.data_fatures', '>=', $startdata],
                        ['faturat_hyrese.data_fatures', '<=', $enddata],
                        $gjendja != 0 ? ['faturat_hyrese.id_gjendje', '=', $gjendja] : ['faturat_hyrese.id_gjendje', '!=', $gjendja],
                        ['faturat_hyrese.delete','=', false]
                    ])
                )
                ->filterColumn('punonjesfilter', function($query, $keyword) {
                    $query->where('punonjes.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('punonjes.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('punonjes', function($row) {
                    return $row->emerpunonjes.' '.$row->mbimerpunonjes;
                })
                ->filterColumn('furnitorfilter', function($query, $keyword) {
                    $query->where('furnitoret.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('furnitoret.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('furnitori', function($row) {
                    return $row->emerfurnitor.' '.$row->mbiemerfurnnitor;
                })
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('listofaturathyrese')) {
                        $privilegje .= '
                            <a href="/furnitoret/shikofaturen/'. $row->id .' "
                                class="btn btn-sm btn-success"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikofaturen').'">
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
                    if ($perdorues->can('paguajfaturenhyrese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-primary"
                                onclick="paguajFaturen('."'". $row->id ."'".')"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltpaguajftr').'">
                                <i class="far fa-check-square"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('listotransaksionethyrese') && $row->id_gjendje == 3 || $row->id_gjendje == 2) {
                        $privilegje .= '
                            <a href="/furnitoret/listotransaksionethyrese/'. $row->id .' "
                                class="btn btn-sm btn-warning"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikotransaksionet').'">
                                <i class="far fa-arrow-alt-circle-left"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('anullofaturehyrese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-secondary"
                                onclick="anulloFaturen('."'". $row->id ."'".')"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                                <i class="far fa-window-close"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('riktheanullimhyrese') && $row->id_gjendje == 4) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-info"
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
                ->rawColumns(['action', 'punonjes', 'furnitori', 'gjendja', 'shumatotale', 'shumapaguar', 'nentotalipatvsh', 'nentotalimetvsh', 'kostotransporti', 'zbritjeextra', 'datakrijimit', 'tabeleArtikujt'])
                ->toJson();

        } catch(Exception $e) {
            return [];
        }

    }

    // Rikthen nje view per te pare nje fature me id.
    public function shikoFaturen($idFature) {
        
        try {

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

            $fatura = DB::table('faturat_hyrese')
                ->Join('dyqanet','dyqanet.id','=','faturat_hyrese.id_dyqani')
                ->Join('faturat_gjendje','faturat_gjendje.id','=','faturat_hyrese.id_gjendje')
                ->Join('para_monedhat','para_monedhat.id','=','faturat_hyrese.id_monedhe')
                ->select('faturat_hyrese.*', 'dyqanet.dyqani', 'para_monedhat.kodi', 'para_monedhat.kursi_kembimit', 'faturat_gjendje.gjendje')
                ->where('faturat_hyrese.id', $idFature)
                ->where([
                    !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id', '=', $idFature]
                ])
                ->first();

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
                ])
                ->get();

            $artikujt = DB::table('faturat_hyrse_artikuj')
                ->join('artikujt', 'artikujt.id', '=', 'faturat_hyrse_artikuj.id_artikulli')
                ->join('artikuj_njesi_matese as njesimatesekonvertuese', 'njesimatesekonvertuese.id', '=', 'artikujt.id_njesi_matese_furnizim')
                ->join('artikuj_njesi_matese as njesimatesebaze', 'njesimatesebaze.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->where([
                    ['faturat_hyrse_artikuj.id_fature', $fatura->id],
                    ['faturat_hyrse_artikuj.id_admin', '=', Helper::getIdAdmin()]
                ])
                ->select('faturat_hyrse_artikuj.*', 'artikujt.artikulli', 'njesimatesekonvertuese.simboli as njesikonvertim', 'njesimatesebaze.simboli as njesibaze')
                ->get();

            $furnitori = DB::table('furnitoret')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['id', '=', $fatura->id_funitori]
                ])
                ->first();

            if ($fatura) {
                return view('furnitoret.shiko_faturen', compact('fatura', 'furnitori', 'konfigurimet', 'llogaritebankare', 'artikujt'));
            } else {
                return back()->with('gabim', __('perkthime.dicshkoikeq'));
            }

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Funksion per te anulluar faturen.
    function anulloFaturen(Request $request) {

        $validated = $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::beginTransaction();

            DB::table('faturat_hyrese')
                ->where('id', '=', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'id_gjendje' => 4
                ]);

            DB::table('faturat_hyrse_artikuj')
                ->where('id_fature', '=', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => 1
                ]);

            DB::table('faturat_hyrse_transaksione')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_fature', $request->id)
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
        
        $validated = $request->validate([
            'id' => 'required|integer'
        ]);

        try {

            DB::table('faturat_hyrese')
                ->where('id', '=', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'id_gjendje' => 1
                ]);

            DB::table('faturat_hyrse_artikuj')
                ->where('id_fature', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => 0
                ]);

            return back()->with('mesazh', __('perkthime.suksesmsfaturriktheanull'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Llogari shume per tu paguar.
    function shumaPerpages($id) {

        try {

            $shuma = DB::table('faturat_hyrese')
                ->leftJoin('faturat_hyrse_transaksione', 'faturat_hyrse_transaksione.id_fature', '=', 'faturat_hyrese.id')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->select(DB::raw('faturat_hyrese.total - SUM(faturat_hyrse_transaksione.vlera)  as vleraperpagese'),'faturat_hyrese.id','faturat_hyrese.total', 'para_monedhat.kodi')
                ->groupBy('faturat_hyrese.id','faturat_hyrese.total', 'para_monedhat.kodi')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id', '=', $id]
                ])
                ->get();
        
            return $shuma;

        } catch (Exception $err) {
            return [];
        }
    }

    // Kontrollo shume.
    function kontrolloshumen(Request $request) {

        try {

            $shuma = DB::table('faturat_hyrese')
                ->leftJoin('faturat_hyrse_transaksione', 'faturat_hyrse_transaksione.id_fature', '=', 'faturat_hyrese.id')
                ->select(DB::raw('SUM(faturat_hyrse_transaksione.vlera)  as vlerapaguar'),'faturat_hyrese.id','faturat_hyrese.total')
                ->groupBy('faturat_hyrese.id','faturat_hyrese.total')
                ->where([
                    ['faturat_hyrese.id', '=', $request->id],
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()]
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
            'pertupaguar' => 'required'
        ]);

        try {
            
            $perdorues = Auth::user();
            DB::beginTransaction();
            $shuma = DB::table('faturat_hyrese')
                ->leftJoin('faturat_hyrse_transaksione', 'faturat_hyrse_transaksione.id_fature', '=', 'faturat_hyrese.id')
                ->select(DB::raw('SUM(faturat_hyrse_transaksione.vlera)  as vlerapaguar'),'faturat_hyrese.id','faturat_hyrese.total')
                ->groupBy('faturat_hyrese.id','faturat_hyrese.total')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id', '=', $request->id_fature]
                ])
                ->get();

            if ($shuma[0]->vlerapaguar + $request->pertupaguar == $shuma[0]->total) {
                DB::table('faturat_hyrese')
                    ->where('id', $request->id_fature)
                    ->update([
                        'id_gjendje' => 3
                    ]);

                DB::table('faturat_hyrse_transaksione')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_fature' => $request->id_fature,
                    'id_punonjesi' => Auth::id(),
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'vlera' => $request->pertupaguar,
                    'data_pageses' => $request->data_pageses,
                    'shenime' => $request->shenime,
                ]);

            } else if ($shuma[0]->vlerapaguar + $request->pertupaguar < $shuma[0]->total) {

                DB::table('faturat_hyrese')
                ->where('id', '=', $request->id_fature)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'id_gjendje' => 2
                ]);

                DB::table('faturat_hyrse_transaksione')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_fature' => $request->id_fature,
                    'id_punonjesi' => Auth::id(),
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'vlera' => $request->pertupaguar,
                    'data_pageses' => $request->data_pageses,
                    'shenime' => $request->shenime,
                ]);

            } else {
                return back()->with('gabim', __('perkthime.dicshkoikeq'));      
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsfaturapg'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    //Fshin nje fature.
    function fshijFatureHyrese(Request $request) {

        $validated = $request->validate([
            'id' => 'required|integer'
        ]);

        try {

            DB::table('faturat_hyrese')
                ->where('id', '=', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'id_gjendje' => 5,
                    'delete' => 1,
                ]);

            DB::table('faturat_hyrse_artikuj')
                ->where('id_fature', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => 1,
                ]);

            DB::table('faturat_hyrse_transaksione')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_fature', $request->id)
                ->delete();

            return back()->with('mesazh', __('perkthime.suksesmsfaturfshimesukses'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Listo transaksionet.
    public function listotransaksionet() {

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

            return view('furnitoret.listo_te_gjitha_transaksionet', compact('dyqanet'));

        } catch (Exception $err) {
            return [];
        }
    }

    // Listo transaksionet datatables.
    public function merrtransaksionethyrese($iddyqani, $startdata, $enddata) {

        try {

            return DataTables::of(
                DB::table('faturat_hyrse_transaksione')
                ->join('faturat_hyrese', 'faturat_hyrese.id', '=', 'faturat_hyrse_transaksione.id_fature')
                ->leftJoin('furnitoret', 'furnitoret.id', '=', 'faturat_hyrese.id_funitori')
                ->leftJoin('users as punonjes', 'punonjes.id', '=', 'faturat_hyrse_transaksione.id_punonjesi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_hyrse_transaksione.id_tip_pagese')
                ->select('faturat_hyrse_transaksione.*', 'para_tip_pagese.pershkrimi_pageses', 'faturat_hyrese.numer_fature', 'para_monedhat.kodi','furnitoret.emer as emerfurnitor', 'furnitoret.mbiemer as mbiemerfurnnitor', 'punonjes.emer as emerpunonjes', 'punonjes.mbiemer as mbimerpunonjes')
                ->where([
                    !Helper::isAdmin() ? ['faturat_hyrse_transaksione.id_punonjesi','=', Auth::id()] : ['faturat_hyrse_transaksione.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                    ['faturat_hyrse_transaksione.data_pageses', '>=', $startdata],
                    ['faturat_hyrse_transaksione.data_pageses', '<=', $enddata],
                    ['faturat_hyrse_transaksione.delete', '=', false]
                ]))
                ->filterColumn('punonjesfilter', function($query, $keyword) {
                    $query->where('punonjes.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('punonjes.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('punonjes', function($row) {
                    return $row->emerpunonjes.' '.$row->mbimerpunonjes;
                })
                ->filterColumn('furnitorfilter', function($query, $keyword) {
                    $query->where('furnitoret.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('furnitoret.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('furnitori', function($row) {
                    return $row->emerfurnitor.' '.$row->mbiemerfurnnitor;
                })
                ->addColumn('shumapaguar', function($row) {
                    return number_format($row->vlera, 2).' '.$row->kodi;
                })
                ->rawColumns(['furnitori', 'punonjes', 'shumapaguar']) 
                ->toJson();

        } catch (Exception $err) {
            return [];
        }
    }

    // Listo transaksionet e nje fature.
    public function listotransaksionethyrese($id) {

        try {

            $transaksionet = DB::table('faturat_hyrse_transaksione')
                ->join('faturat_hyrese', 'faturat_hyrese.id', '=', 'faturat_hyrse_transaksione.id_fature')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_hyrse_transaksione.id_tip_pagese')
                ->select('faturat_hyrse_transaksione.*', 'para_tip_pagese.pershkrimi_pageses', 'faturat_hyrese.numer_fature', 'para_monedhat.kodi')
                ->where([
                    !Helper::isAdmin() ? ['faturat_hyrse_transaksione.id_punonjesi','=', Auth::id()] : ['faturat_hyrse_transaksione.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrse_transaksione.id_fature', '=', $id],
                    ['faturat_hyrse_transaksione.delete', '=', false]
                ])
                ->get();

            return view('furnitoret.listo_transaksionet', compact('transaksionet'));

        } catch (Exception $err) {
            return [];
        }
    }

    // Merr nje fature me id.
    function merrFaturenMeId($id) {

        try {

            $fatura = FatureHyrese::
                leftJoin('furnitoret', 'furnitoret.id', '=', 'faturat_hyrese.id_funitori')
                ->join('dyqanet', 'dyqanet.id', '=', 'faturat_hyrese.id_dyqani')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->select('faturat_hyrese.id','dyqanet.dyqani','faturat_hyrese.numer_fature','faturat_hyrese.created_at','faturat_hyrese.data_fatures','faturat_hyrese.total','faturat_hyrese.nentotal_patvsh','faturat_hyrese.nentotal','faturat_hyrese.transporti','faturat_hyrese.zbritja_ekstra','faturat_hyrese.id_gjendje','furnitoret.emer as emerfurnitori','furnitoret.mbiemer as mbiemerfurnitori','furnitoret.nipti as niptfurnitori','furnitoret.telefon as telefonfurnitori','furnitoret.email as emailfurnitori','furnitoret.adresa as adresafurnitori','para_monedhat.kodi','faturat_hyrese.shenime')
                ->where([
                    !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.delete', '=', false],
                    ['faturat_hyrese.id', '=', $id],
                ])
                ->first();

            $artikujt = DB::table('faturat_hyrse_artikuj')
                ->join('artikujt', 'artikujt.id', '=', 'faturat_hyrse_artikuj.id_artikulli')
                ->join('artikuj_njesi_matese as njesimatesekonvertuese', 'njesimatesekonvertuese.id', '=', 'artikujt.id_njesi_matese_furnizim')
                ->join('artikuj_njesi_matese as njesimatesebaze', 'njesimatesebaze.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->where([
                    ['faturat_hyrse_artikuj.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrse_artikuj.delete', '=', false],
                    ['faturat_hyrse_artikuj.id_fature', $id]
                ])
                ->select('faturat_hyrse_artikuj.*', 'artikujt.artikulli', 'njesimatesekonvertuese.simboli as njesikonvertim', 'njesimatesebaze.simboli as njesibaze')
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
