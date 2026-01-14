<?php

namespace App\Http\Controllers\Globals;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Klienti\FatureDalese;
use App\Helper\Helper;
use DataTables;
use Exception;
use Carbon\Carbon;

class Dashboard extends Controller
{

    // Shfaq Dashboard.
    public function dashboard() {

        try {

            if (Auth::user()->roles->pluck('name')[0] == 'superadmin') {
                return view('adminet.listo_adminet');
            }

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

            if (Auth::user()->can('dashboardmenaxhimbiznesi')) {
                return view('globals.admindashboard', compact('dyqanet'));
            } else if(Auth::user()->can('dashboardmenaxhimhoteli')) {
                return view('globals.admin_dashboard_hotel', compact('dyqanet'));
            } else {
                return view('globals.admindashboard', compact('dyqanet'));
            }

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Merr te dhenat per grafikun e shitjeve.
    public function merrGrafikunShitjeve($iddyqani) {

        try {

            return DB::table('faturat_dalese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->where([
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['faturat_dalese.data_fatures', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)],
                    ['faturat_dalese.id_rezervimi', '=', null],
                    ['faturat_dalese.delete', '=', false]
                ])
                ->leftJoinSub(
                    DB::table('faturat_dalse_transaksione')
                        ->where('delete', false)
                        ->select('id_fature', DB::raw('SUM(faturat_dalse_transaksione.vlera) AS arketime'))
                        ->groupBy('id_fature'), 
                    'arketime', function ($join) {
                        $join->on('faturat_dalese.id', '=', 'arketime.id_fature');
                    }
                )
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('CASE WHEN SUM(arketime.arketime) IS NOT NULL THEN SUM(arketime.arketime) ELSE 0 END  AS arketimet'),
                    DB::raw('CASE WHEN SUM(faturat_dalese.total) IS NOT NULL THEN SUM(faturat_dalese.total) ELSE 0 END  AS totali'),
                    DB::raw('CASE WHEN SUM(faturat_dalese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_dalese.total) -SUM(arketime.arketime) ELSE SUM(faturat_dalese.total) END  AS debiti'),
                    
                )
                ->groupBy('para_monedhat.kodi')
                ->get();
            
        } catch(Exception $e) {
            return [];
        }
    }

    // Merr te dhenat per grafikun e blerjeve.
    public function merrGrafikunBlerjeve($iddyqani) {

        try {

            return DB::table('faturat_hyrese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                    ['faturat_hyrese.data_fatures', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['faturat_hyrese.data_fatures', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)],
                    ['faturat_hyrese.delete', '=', false]
                ])
                ->leftJoinSub(
                    DB::table('faturat_hyrse_transaksione')
                        ->where('delete', false)
                        ->select('id_fature', DB::raw('SUM(faturat_hyrse_transaksione.vlera) AS arketime'))
                        ->groupBy('id_fature'), 
                    'arketime', function ($join) {
                        $join->on('faturat_hyrese.id', '=', 'arketime.id_fature');
                    }
                )
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('CASE WHEN SUM(arketime.arketime) IS NOT NULL THEN SUM(arketime.arketime) ELSE 0 END  AS arketimet'),
                    DB::raw('CASE WHEN SUM(faturat_hyrese.total) IS NOT NULL THEN SUM(faturat_hyrese.total) ELSE 0 END  AS totali'),
                    DB::raw('CASE WHEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) ELSE SUM(faturat_hyrese.total) END  AS debiti')
                )
                ->groupBy('para_monedhat.kodi')
                ->get();
            
        } catch(Exception $e) {
            return [];
        }
    }

    // Merr te dhenat per grafikun e blerjeve.
    public function merrTeGjithaTotalet($iddyqani) {

        try {

            $shpenzimetditore = DB::table('shpenzimet_ditore')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'shpenzimet_ditore.id_monedhe')
                ->where([
                    ['shpenzimet_ditore.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['shpenzimet_ditore.id_punonjes','=', Auth::id()] : ['shpenzimet_ditore.id_admin', '=', Helper::getIdAdmin()],
                    ['shpenzimet_ditore.id_dyqani', '=', $iddyqani],
                    ['shpenzimet_ditore.created_at', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['shpenzimet_ditore.created_at', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)],
                    ['shpenzimet_ditore.delete', '=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('SUM(shpenzimet_ditore.vlera) AS shpenzimet')
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $shumahyrese = DB::table('faturat_hyrese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                    ['faturat_hyrese.data_fatures', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['faturat_hyrese.data_fatures', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)],
                    ['faturat_hyrese.delete', '=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('CASE WHEN SUM(faturat_hyrese.total) IS NOT NULL THEN SUM(faturat_hyrese.total)  ELSE 0 END  AS shumahyrese'),
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $shumadalese = DB::table('faturat_dalese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->where([
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['faturat_dalese.data_fatures', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)],
                    ['faturat_dalese.id_rezervimi', '=', null],
                    ['faturat_dalese.delete', '=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('CASE WHEN SUM(faturat_dalese.total) IS NOT NULL THEN SUM(faturat_dalese.total)  ELSE 0 END  AS shumadalese'),
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $diferenca = [];
            $monrdheenjejt = [];

            foreach ($shumadalese as $key => $shumadales) {
                foreach ($shumahyrese as $key => $shumahyres) {
                    if ($shumahyres->kodi == $shumadales->kodi) {
                        $container = array(
                            'kodi'=>$shumadales->kodi, 
                            'shuma'=>$shumadales->shumadalese - $shumahyres->shumahyrese 
                        );
                        array_push($monrdheenjejt, $container);
                    }
                }
            }

            $diferenca = $monrdheenjejt;

            foreach ($shumadalese as $key => $shumadales) {
                $x = true;
                foreach ($monrdheenjejt as $key => $monrdheenjej) {
                    if ($monrdheenjej['kodi'] == $shumadales->kodi) {
                        $x = false;
                    }
                }
                if ($x) {
                    $container = array(
                        'kodi'=>$shumadales->kodi,
                        'shuma'=>$shumadales->shumadalese
                    );
                    array_push($diferenca, $container);
                }
            }
            foreach ($shumahyrese as $key => $shumahyres) {
                $y = true;
                foreach ($monrdheenjejt as $key => $monrdheenjej) {
                    if ($monrdheenjej['kodi'] == $shumahyres->kodi) {
                        $y = false;
                    }
                }
                if ($y) {
                    $container = array(
                        'kodi'=>$shumahyres->kodi,
                        'shuma'=> 0 - $shumahyres->shumahyrese
                    );
                    array_push($diferenca, $container);
                }
            }

            return response()->json([
                'shumahyrese' => $shumahyrese,
                'shumadalese' => $shumadalese,
                'shpenzimetditore' => $shpenzimetditore,
                'diferenca' => $diferenca
            ]);

        } catch(Exception $e) {
            return [];
        }
    }

    // Liston te gjitha faturat datatable
    public function merrFaturat($iddyqani) {

        try {

            $perdorues = Auth::user();

            return DataTables::of(
                FatureDalese::
                    leftJoin('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
                    ->join('faturat_gjendje', 'faturat_gjendje.id', '=', 'faturat_dalese.id_gjendje')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                    ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                    ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera) as vlerapaguar'),'faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'klientet.emer', 'klientet.mbiemer', 'faturat_gjendje.gjendje', 'para_monedhat.kodi')
                    ->groupBy('faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'klientet.emer', 'klientet.mbiemer', 'faturat_gjendje.gjendje', 'para_monedhat.kodi')
                    ->orderBy('faturat_dalese.created_at', 'desc')
                    ->limit(10)
                    ->where([
                        ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                        ['faturat_dalese.id_dyqani', '=', $iddyqani],
                        ['faturat_dalese.data_fatures', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                        ['faturat_dalese.data_fatures', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)],
                        ['faturat_dalese.id_rezervimi', '=', null],
                        ['faturat_dalese.delete', '=', false]
                    ])
                )
                ->filterColumn('fullname', function($query, $keyword) {
                    $query->where('users.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('users.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('klienti', function($row) use($perdorues) {
                    $privilegje = '';
                    $privilegje .=  ''.$row->emer.' '.$row->mbiemer.'';
                    return $privilegje;
                })
                ->addColumn('datakrijimit', function($row) {
                    $privilegje = '';
                    $privilegje .=  ''.date('Y-m-d', strtotime($row->created_at)).'';
                    return $privilegje;
                })
                ->addColumn('shumatotale', function($row) use($perdorues) {
                    $privilegje = '';
                    $privilegje .=  ''.number_format($row->total, 2).' '.$row->kodi.'';
                    return $privilegje;
                })
                ->addColumn('shumapaguar', function($row) use($perdorues) {
                    $privilegje = '';
                    $x = 0;
                    if ($row->vlerapaguar == '') {
                        $privilegje .=  ''.number_format($x, 2).' '.$row->kodi.'';
                    } else {
                        $privilegje .= ''.number_format($row->vlerapaguar, 2).' '.$row->kodi.'';
                    }
                    return $privilegje;
                })
                ->addColumn('gjendja', function($row) use($perdorues) {
                    if($row->gjendje == 'Anuluar') {
                        return '<span class="statusfature1">'.$row->gjendje.'</span>';
                    } elseif($row->gjendje == 'Paguar'){
                        return '<span class="statusfature2">'.$row->gjendje.'</span>';
                    } else {
                        return '<span class="statusfature3">'.$row->gjendje.'</span>';
                    }
                })
                ->addColumn('tabeleArtikujt', function($row){
                    $nrTable = 0;
                    $artikujt = $row->artikujtEFatures()->with('artikulli')->get();
                    $tabeleArtikujtHtml = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.tabelanumer').'</th><th>'.__('perkthime.artikulli').'</th><th>'.__('perkthime.sasiart').'</th><th>'.__('perkthime.cmimiftr').'</th><th>'.__('perkthime.zbritjaftr').'</th><th class="roundet-colona-fundit">'.__('perkthime.totalitable').'</th></thead>';
                    foreach ($artikujt as $artikulli) {
                        $nrTable ++;
                        $tabeleArtikujtHtml.= '<tr><td>'.$nrTable.'</td><td>'.$artikulli->artikulli->artikulli.'</td><td>'.$artikulli->sasia.' '. $artikulli->artikulli->njesiaMateseShitje->simboli.'</td><td>'.number_format($artikulli->cmimi, 2).'</td><td>'.number_format($artikulli->zbritje, 2).'</td><td>'.number_format($artikulli->total_artikull, 2).'</td></tr>';
                    }
                    $tabeleArtikujtHtml.= '</table>';
                    return $tabeleArtikujtHtml;
                })
                ->rawColumns(['klienti', 'shumatotale', 'gjendja', 'shumapaguar', 'datakrijimit', 'tabeleArtikujt'])
                ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Marrim 5 artikujt me te shitur.
    public function merrArtikujtMeTeShitur($iddyqani) {

        try {

            return DataTables::of(
                DB::table('faturat_dalese_artikuj')
                ->join('faturat_dalese', 'faturat_dalese.id', '=', 'faturat_dalese_artikuj.id_fature')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->join('artikujt', 'artikujt.id', '=', 'faturat_dalese_artikuj.id_artikulli')
                ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['faturat_dalese.data_fatures', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)],
                    ['faturat_dalese.id_rezervimi', '=', null],
                    ['faturat_dalese.delete','=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    'artikujt.id',
                    'artikujt.artikulli',
                    'artikuj_njesi_matese.simboli',
                    DB::raw('SUM(faturat_dalese_artikuj.sasia) AS sasia_totale'),
                    DB::raw('SUM(faturat_dalese_artikuj.total_artikull) AS shuma_totale'),
			        DB::raw("AVG(faturat_dalese_artikuj.cmimi) AS cmimi_mesatar")
                )
                ->groupBy(
                    'para_monedhat.kodi',
                    'artikujt.id',
                    'artikujt.artikulli',
                    'artikuj_njesi_matese.simboli'
                )
                ->orderBy('sasia_totale', 'DESC')
                ->orderBy('artikujt.artikulli', 'ASC')
                ->limit(10)
            )
            ->addColumn('cmimiMesatar', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->cmimi_mesatar, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('shumatotale', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->shuma_totale, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('sasiatotale', function($row) {
                $privilegje = '';
                $privilegje .=  ''.$row->sasia_totale.' '.$row->simboli.'';
                return $privilegje;
            })
            ->rawColumns(['cmimiMesatar', 'shumatotale', 'sasiatotale'])
            ->toJson();

        } catch (Exception $err) {                
            return [];
        }

    }

    // Egzekutohet metoda kur useri nk eshte aktiv.
    public function userJoAktiv() {
        return view('globals.jo_aktiv_view');
    }

    // Egzekutohet metoda kur userit i ka skaduar vlefshmeria.
    public function vlefshmeriaSkaduar() {
        return view('globals.vlefshmeria_skaduar_view');
    }

}