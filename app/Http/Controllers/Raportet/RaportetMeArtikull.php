<?php

namespace App\Http\Controllers\Raportet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DataTables;
use Exception;
use App\Helper\Helper;

class RaportetMeArtikull extends Controller
{

    // Rikthen view per te listuar raportet me artikull.
    public function raporteArtikujsh() {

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

            return view('raportet.raporte_me_artikuj', compact('dyqanet'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Raportet financiare me kohe me furnitor
    public function raportetMeCustomDateMeArtikull($iddyqani, $startdata, $enddata) {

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
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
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

}