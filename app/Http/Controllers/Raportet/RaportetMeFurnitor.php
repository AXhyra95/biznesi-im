<?php

namespace App\Http\Controllers\Raportet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Helper\Helper;

class RaportetMeFurnitor extends Controller
{

    // Rikthen view per te listuar raportet me furnitor.
    public function meFurnitor() {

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

            return view('raportet.raporte_me_furnitor', compact('dyqanet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Raportet financiare me kohe me furnitor.
    public function raportetMeKoheMeFurnitor($iddyqani, $startdata, $enddata) {

        try {

            return DataTables::of(
                DB::table('faturat_hyrese')
                ->join('furnitoret', 'furnitoret.id', '=', 'faturat_hyrese.id_funitori')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->where([
                    !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                    ['faturat_hyrese.data_fatures', '>=', $startdata],
                    ['faturat_hyrese.data_fatures', '<=', $enddata],
                    ['faturat_hyrese.delete','=', false]
                ])
                ->leftJoinSub(
                    DB::table('faturat_dalse_transaksione')
                        ->where('delete', false)
                        ->select('id_fature', DB::raw('SUM(faturat_dalse_transaksione.vlera) AS arketime'))
                        ->groupBy('id_fature'), 
                        'arketime', function ($join) {
                            $join->on('faturat_hyrese.id', '=', 'arketime.id_fature');
                        }
                )
                ->select(
                    'para_monedhat.kodi',
                    'furnitoret.id',
                    'furnitoret.emer',
                    'furnitoret.mbiemer',
                    DB::raw('CASE WHEN SUM(arketime.arketime) IS NOT NULL THEN SUM(arketime.arketime) ELSE 0 END  AS arketimet'),
                    DB::raw('CASE WHEN SUM(faturat_hyrese.total) IS NOT NULL THEN SUM(faturat_hyrese.total) ELSE 0 END  AS totali'),
                    DB::raw('CASE WHEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) ELSE SUM(faturat_hyrese.total) END  AS debiti')
                )
                ->groupBy(
                    'para_monedhat.kodi',
                    'furnitoret.id',
                    'furnitoret.emer',
                    'furnitoret.mbiemer'
                )
                ->orderBy('totali', 'DESC')
            )
            ->filterColumn('furnitorfilter', function($query, $keyword) {
                $query->where('furnitoret.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('furnitoret.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('furnitori', function($row) {
                
                $privilegje = '';
                $privilegje .=  ''.$row->emer.' '.$row->mbiemer.'';
                return $privilegje;
            })
            ->addColumn('arketimet', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->arketimet, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('shumatotale', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->totali, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('debiti', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->debiti, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->rawColumns(['furnitori', 'arketimet', 'shumatotale', 'debiti'])
            ->toJson();

        } catch (Exception $err) {                
            return false;
        }
    }

    // Merr furnitoret per ti shfaqur ne grafik.
    public function merrFurnitoretPerGrafik($iddyqani, $startdata, $enddata) {

        try {

            return DB::table('faturat_hyrese')
            ->join('furnitoret', 'furnitoret.id', '=', 'faturat_hyrese.id_funitori')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
            ->where([
                !Helper::isAdmin() ? ['faturat_hyrese.id_punonjesi','=', Auth::id()] : ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                ['faturat_hyrese.id_dyqani', '=', $iddyqani],
                ['faturat_hyrese.data_fatures', '>=', $startdata],
                ['faturat_hyrese.data_fatures', '<=', $enddata],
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
                'furnitoret.id',
                'furnitoret.emer',
                'furnitoret.mbiemer',
                DB::raw('CASE WHEN SUM(arketime.arketime) IS NOT NULL THEN SUM(arketime.arketime) ELSE 0 END  AS arketimet'),
                DB::raw('CASE WHEN SUM(faturat_hyrese.total) IS NOT NULL THEN SUM(faturat_hyrese.total) ELSE 0 END  AS totali'),
                DB::raw('CASE WHEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_hyrese.total) -SUM(arketime.arketime) ELSE SUM(faturat_hyrese.total) END  AS debiti')
            )
            ->groupBy(
                'para_monedhat.kodi',
                'furnitoret.id',
                'furnitoret.emer',
                'furnitoret.mbiemer'
            )
            ->orderBy('totali', 'DESC')
            ->limit(5)
            ->get();

        } catch (Exception $err) {                
            return [];
        }
    }

}