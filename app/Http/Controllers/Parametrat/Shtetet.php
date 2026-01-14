<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Illuminate\Support\Facades\Storage;
use Exception;
use DataTables;

class Shtetet extends Controller 
{

    // Rikthen view per te krijuar shtet.
    public function krijoShtet() {

        try {

            $merrShtetet = Storage::get('data_json/shtetet.php');
            $shtetet = json_decode($merrShtetet);
            return view('parametrat.shtetet', compact('shtetet'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston shtetet datatables.
    public function listoShtetet() {

        try {

            $perdorues = Auth::user();
            return DataTables::of(DB::table('para_shtetet')
                    ->where([
                        ['id_admin', Helper::getIdAdmin()],
                        ['delete', '=', false]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('fshijshtet')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijshtetin(
                                    '."'". $row->id ."'".'
                                )"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtn').'">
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

    // Shton nje shtet ne sitem.
    public function shtoShtet(Request $request) {

        $request->validate([
            'shteti' => 'required',
            'kodi' => 'required'
        ]);

        try {

            DB::table('para_shtetet')
                ->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'shteti' => $request->shteti,
                    'kodi' => $request->kodi
                ]);

            return back()->with('mesazh', __('perkthime.suksesmsg'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin shtetin.
    public function fshijShtet(Request $request) {

        $request->validate([
            'idshtetiperfshirje' => 'required|integer',
        ]);

        try {

            DB::table('para_shtetet')
                ->where([
                    ['id_admin', Helper::getIdAdmin()],
                    ['id', $request->idshtetiperfshirje]
                ])
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsg'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}