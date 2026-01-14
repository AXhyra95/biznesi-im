<?php

namespace App\Http\Controllers\Raportet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use DataTables;
use Exception;
use App\Helper\Helper;

class RaportetMeKlient extends Controller
{

    // Rikthen view per te listuar raportet me klient.
    public function meKlient() {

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

            return view('raportet.raporte_me_klient', compact('dyqanet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
        
    }

    // Raportet financiare me kohe me kliente.
    public function raportetMeKoheMeKlient($iddyqani, $startdata, $enddata) {

        try {

            return DataTables::of(
                DB::table('faturat_dalese')
                ->join('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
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
                    'klientet.id',
                    'klientet.emer',
                    'klientet.mbiemer',
                    DB::raw('CASE WHEN SUM(arketime.arketime) IS NOT NULL THEN SUM(arketime.arketime) ELSE 0 END  AS arketimet'),
                    DB::raw('CASE WHEN SUM(faturat_dalese.total) IS NOT NULL THEN SUM(faturat_dalese.total) ELSE 0 END  AS totali'),
                    DB::raw('CASE WHEN SUM(faturat_dalese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_dalese.total) -SUM(arketime.arketime) ELSE SUM(faturat_dalese.total) END  AS debiti')
                )
                ->groupBy(
                    'para_monedhat.kodi',
                    'klientet.id',
                    'klientet.emer',
                    'klientet.mbiemer'
                )
                ->orderBy('totali', 'DESC')
            )
            ->filterColumn('klientfilter', function($query, $keyword) {
                $query->where('klientet.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('klientet.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('klienti', function($row) {
                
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
            ->rawColumns(['klienti', 'arketimet', 'shumatotale', 'debiti'])
            ->toJson();

        } catch (Exception $err) {
            return [];
        }

    }

    // Merr furnitoret per ti shfaqur ne grafik.
    public function merrKlientetPerGrafik($iddyqani, $startdata, $enddata) {

        try {

            return DB::table('faturat_dalese')
            ->join('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
            ->where([
                !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                ['faturat_dalese.id_dyqani', '=', $iddyqani],
                ['faturat_dalese.data_fatures', '>=', $startdata],
                ['faturat_dalese.data_fatures', '<=', $enddata],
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
                'klientet.id',
                'klientet.emer',
                'klientet.mbiemer',
                DB::raw('CASE WHEN SUM(arketime.arketime) IS NOT NULL THEN SUM(arketime.arketime) ELSE 0 END  AS arketimet'),
                DB::raw('CASE WHEN SUM(faturat_dalese.total) IS NOT NULL THEN SUM(faturat_dalese.total) ELSE 0 END  AS totali'),
                DB::raw('CASE WHEN SUM(faturat_dalese.total) -SUM(arketime.arketime) IS NOT NULL THEN SUM(faturat_dalese.total) -SUM(arketime.arketime) ELSE SUM(faturat_dalese.total) END  AS debiti')
            )
            ->groupBy(
                'para_monedhat.kodi',
                'klientet.id',
                'klientet.emer',
                'klientet.mbiemer'
            )
            ->orderBy('totali', 'DESC')
            ->limit(5)
            ->get();

        } catch (Exception $err) {                
            return [];
        }
    }
}