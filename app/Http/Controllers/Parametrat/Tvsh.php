<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Exception;
use DataTables;

class Tvsh extends Controller 
{

    // Rikthen view per te krijuar tvsh.
    public function krijoTvsh() {
        return view('parametrat.tvsh');
    }

    // Liston tvsh datatables.
    public function listoTvsh() {

        try {

            $perdorues = Auth::user();
            return DataTables::of(DB::table('para_tvsh')
                    ->where([
                        ['id_admin', Helper::getIdAdmin()],
                        ['delete', '=', false]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesotvsh')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoTvsh(
                                    '."'". $row->id ."'".',
                                    '."'". $row->vlera ."'".',
                                    '."'". $row->kodi ."'".',
                                    '."'". $row->perjashtimitvsh ."'".'
                                )"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesotvsh').'">
                                <i class="far fa-edit"></i>                               
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijtvsh')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijTvsh('."'". $row->id ."'".')"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtntvsh').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>
                        ';
                    }
                    return $privilegje;
                })
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Shton nje tvsh ne sitem.
    public function shtoTvsh(Request $request) {

        $request->validate([
            'vlera' => 'required',
            'kodi' => 'required'
        ]);

        try {

            DB::table('para_tvsh')
                ->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'vlera' => $request->vlera,
                    'kodi' => $request->kodi,
                    'perjashtimitvsh' => $request->perjashtimitvsh
                ]);

            return back()->with('mesazh', __('perkthime.tvshushtuamesukses'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson nje tvsh.
    public function perditesoTvsh(Request $request) {

        $request->validate([
            'idtvsh' => 'required|integer',
            'vlera' => 'required',
            'kodi' => 'required'
        ]);

        try {

            DB::table('para_tvsh')
                ->where([
                    ['id_admin', Helper::getIdAdmin()],
                    ['id', $request->idtvsh]
                ])
                ->update([
                    'vlera' => $request->vlera,
                    'kodi' => $request->kodi,
                    'perjashtimitvsh' => $request->perjashtimitvsh
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgtvsh'));
   
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin tvsh.
    public function fshijTvsh(Request $request) {

        $request->validate([
            'idtvsh' => 'required|integer',
        ]);

        try {

            DB::table('para_tvsh')
                ->where([
                    ['id_admin', Helper::getIdAdmin()],
                    ['id', $request->idtvsh]
                ])
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgtvsh'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}