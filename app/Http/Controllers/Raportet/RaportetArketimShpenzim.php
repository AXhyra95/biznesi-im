<?php

namespace App\Http\Controllers\Raportet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;
use App\Helper\Helper;

class RaportetArketimShpenzim extends Controller
{

    // Rikthen view per te listuar raportet shpenzime dhe arketime
    public function arketimShpenzime() {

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

            return view('raportet.raporte_arketim_shpenzime', compact('dyqanet'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Raportet financiare me kohe shpenzime dhe arketime
    public function arketimShpenzimeDate($iddyqani, $startdata, $enddata) {

        try {

            $faturadalese = DB::table('faturat_dalese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->join('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    ['faturat_dalese.delete','=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('CASE WHEN SUM(faturat_dalse_transaksione.vlera) IS NOT NULL THEN SUM(faturat_dalse_transaksione.vlera) ELSE 0 END  AS shumadalese')
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $shpenzimetditore = DB::table('shpenzimet_ditore')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'shpenzimet_ditore.id_monedhe')
                ->where([
                    ['shpenzimet_ditore.id_admin', '=', Helper::getIdAdmin()],
                    ['shpenzimet_ditore.id_dyqani', '=', $iddyqani],
                    ['shpenzimet_ditore.created_at', '>=', Carbon::parse($startdata)->addHour(0)],
                    ['shpenzimet_ditore.created_at', '<=', Carbon::parse($enddata)->addHour(23)],
                    ['shpenzimet_ditore.delete', '=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('SUM(shpenzimet_ditore.vlera) AS shpenzimet'),
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $faturahyrese = DB::table('faturat_hyrese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->join('faturat_hyrse_transaksione', 'faturat_hyrse_transaksione.id_fature', '=', 'faturat_hyrese.id')
                ->where([
                    !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                    ['faturat_hyrese.data_fatures', '>=', $startdata],
                    ['faturat_hyrese.data_fatures', '<=', $enddata],
                    ['faturat_hyrese.delete','=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('CASE WHEN SUM(faturat_hyrse_transaksione.vlera) IS NOT NULL THEN SUM(faturat_hyrse_transaksione.vlera) ELSE 0 END  AS shumahyrese'),               
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            // Gjejme totalin e shpenzimeve  (faturat hyrese + shpenzimet ditore)
            $shpenzimet = [];
            $monrdheenjejt = [];
        
            foreach ($faturahyrese as $key => $faturehyrese) {
                foreach ($shpenzimetditore as $key => $shpenzim) {
                    if ($faturehyrese->kodi == $shpenzim->kodi) {
                        $container = array(
                            'kodi'=>$faturehyrese->kodi, 
                            'shuma'=>$faturehyrese->shumahyrese + $shpenzim->shpenzimet
                        );
                        array_push($monrdheenjejt, $container);
                    }
                }
            }

            $shpenzimet = $monrdheenjejt;
            foreach ($faturahyrese as $key => $faturehyrese) {
                $x = true;
                foreach ($monrdheenjejt as $key => $monrdheenjej) {
                    if ($monrdheenjej['kodi'] == $faturehyrese->kodi) {
                        $x = false;
                    }
                }

                if ($x) {
                    $container = array(
                        'kodi'=>$faturehyrese->kodi,
                        'shuma'=>$faturehyrese->shumahyrese
                    );
                    array_push($shpenzimet, $container);
                }
            }

            foreach ($shpenzimetditore as $key => $shpenzimi) {
                $y = true;
                foreach ($monrdheenjejt as $key => $monrdheenjej) {
                    if ($monrdheenjej['kodi'] == $shpenzimi->kodi) {
                        $y = false;
                    }
                }

                if ($y) {
                    $container = array(
                        'kodi'=>$shpenzimi->kodi,
                        'shuma'=>$shpenzimi->shpenzimet
                    );
                    array_push($shpenzimet, $container);
                }
            }

            // Gjejme raportin e shpenzim/fitimit  (faturat dalese - totalin e shpenzimeve)
            $shpenzimfitim = [];
            $monrdheenjejt = [];

            foreach ($faturadalese as $key => $fitimi) {
                foreach ($shpenzimet as $key => $shpenzim) {
                    if ($fitimi->kodi == $shpenzim['kodi']) {
                        $container = array(
                            'kodi'=>$fitimi->kodi,
                            'shuma'=>$fitimi->shumadalese - $shpenzim['shuma']
                        );
                        array_push($monrdheenjejt, $container);
                    }
                }
            }

            $shpenzimfitim = $monrdheenjejt;
            foreach ($faturadalese as $key => $fitimi) {
                $x = true;
                foreach ($monrdheenjejt as $key => $monrdheenjej) {
                    if ($monrdheenjej['kodi'] == $fitimi->kodi) {
                        $x = false;
                    }
                }

                if ($x) {
                    $container = array(
                        'kodi'=>$fitimi->kodi,
                        'shuma'=> $fitimi->shumadalese
                    );
                    array_push($shpenzimfitim, $container);
                }
            }

            foreach ($shpenzimet as $key => $shpenzimi) {
                $y = true;
                foreach ($monrdheenjejt as $key => $monrdheenjej) {
                    if ($monrdheenjej['kodi'] == $shpenzimi['kodi']) {
                        $y = false;
                    }
                }

                if ($y) {
                    $container = array(
                        'kodi'=>$shpenzimi['kodi'],
                        'shuma'=> 0 - $shpenzimi['shuma']
                    );
                    array_push($shpenzimfitim, $container);
                }
            }

            $pertupaguar = DB::table('faturat_hyrese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->where([
                    !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                    ['faturat_hyrese.data_fatures', '>=', $startdata],
                    ['faturat_hyrese.data_fatures', '<=', $enddata],
                    ['faturat_hyrese.delete','=', false]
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
                    DB::raw('CASE WHEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) ELSE SUM(faturat_hyrese.total) END  AS krediti')
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $pertumbledhur = DB::table('faturat_dalese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    ['faturat_dalese.delete','=', false]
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
                    DB::raw('CASE WHEN SUM(faturat_dalese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_dalese.total) -SUM(arketime.arketime) ELSE SUM(faturat_dalese.total) END  AS debiti')
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            return response()->json([
                'arketimet' => $faturadalese,
                'shpenzimet' => $shpenzimet,
                'shpenzimfitim' => $shpenzimfitim,
                'pertumbledhur' => $pertumbledhur,
                'pertupaguar' => $pertupaguar
            ]);

        } catch (Exception $err) {
            return response()->json([
                'arketimet' => [],
                'shpenzimet' => [],
                'shpenzimfitim' => [],
                'pertumbledhur' => [],
                'pertupaguar' => []
            ]);
        }
    }
}