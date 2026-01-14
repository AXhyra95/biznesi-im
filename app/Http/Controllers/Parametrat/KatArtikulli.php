<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Exception;
use DataTables;

class KatArtikulli extends Controller
{
    // Rikthen view per te krijuar kategori artikulli
    public function krijoKatArtikulli() {
        return view('parametrat.katartikulli');
    }

    // Liston kategori artikulli datatables
    public function listoKatArtikulli() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('artikujt_kategori')
                    ->where([
                        ['delete', '=', false],
                        ['id_admin', '=', Helper::getIdAdmin()]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesokategoriartikulli')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoKategorinArtikulli(
                                    '."'". $row->id ."'".',
                                    '."'". $row->kategoria ."'".',
                                    '."'". $row->pershkrimi ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoktart').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }
                    if ($perdorues->can('fshijkategoriartikulli')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijKategorinArtikulli(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnkaart').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>'
                        ;
                    }
                    return $privilegje;
                })
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Shton nje kategori artikulli ne sistem
    public function shtoKatArtikulli(Request $request) {

       
        $request->validate([
            'kategoria' => 'required'
        ]);

        try {

            DB::table('artikujt_kategori')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'kategoria' => $request->kategoria,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgkart'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson kategori artikulli
    public function perditesokatArtikulli(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'kategoria' => 'required'
        ]);

        try {

            DB::table('artikujt_kategori')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'kategoria' => $request->kategoria,
                    'pershkrimi' => $request->pershkrimi
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgkart'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin kategori artikulli
    public function fshijKatArtikulli(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('artikujt_kategori')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgllkart'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
