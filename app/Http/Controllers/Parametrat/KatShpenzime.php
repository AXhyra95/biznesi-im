<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Helper\Helper;

class KatShpenzime extends Controller
{

    // Rikthen view per te krijuar kategori shpenzimesh
    public function krijoKatShpenzime() {
        return view('parametrat.katshpenzime');
    }

    // Liston kategori shpenzimesh datatables
    public function listoKatShpenzime() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('shpenzime_kategori')
                    ->where([
                        ['delete', '=', false],
                        ['id_admin', '=', Helper::getIdAdmin()]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesokatshpenzime')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoKategorinShpenzim(
                                    '."'". $row->id ."'".',
                                    '."'". $row->kategoria ."'".',
                                    '."'". $row->pershkrimi ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoktsh').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }
                    if ($perdorues->can('fshijatshpenzime')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijKategorinShpenzim(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnksh').'">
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

    // Shton nje kategori shpenzimi ne sistem
    public function shtoKatShpenzime(Request $request) {

       
        $request->validate([
            'kategoria' => 'required',
        ]);

        try {

            DB::table('shpenzime_kategori')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'kategoria' => $request->kategoria,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgksh'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson kategori shpenzimesh
    public function perditesokatShpenzime(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'kategoria' => 'required'
        ]);

        try {

            DB::table('shpenzime_kategori')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'kategoria' => $request->kategoria,
                    'pershkrimi' => $request->pershkrimi
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgkshp'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin kategori shpenzimesh
    public function fshijKatShpenzime(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('shpenzime_kategori')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgllksh'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
