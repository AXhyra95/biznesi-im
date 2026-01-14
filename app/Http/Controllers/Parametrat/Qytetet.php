<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Exception;
use DataTables;

class Qytetet extends Controller
{
    // Rikthen view per te krijuar qytet
    public function krijoQytet() {

        try {

            $shtetet = DB::table('para_shtetet')
                ->where([
                    ['id_admin', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('parametrat.qytetet', compact('shtetet'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('globale/mesazhet.dicshkoikeq'));
        } 

    }

    // Liston qytetet datatables
    public function listoQytetet() {
        
        try {

            $perdorues = Auth::user();
            
            return DataTables::of(DB::table('para_qytetet')
                    ->join('para_shtetet', 'para_shtetet.id', '=', 'para_qytetet.id_shteti')
                    ->select('para_qytetet.*', 'para_shtetet.shteti', 'para_shtetet.id as idshteti')
                    ->where([
                        ['para_qytetet.id_admin', Helper::getIdAdmin()],
                        ['para_qytetet.delete', '=', false]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {

                    $privilegje = '';

                    if ($perdorues->can('perditesoqytet')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoQytetin(
                                    '."'". $row->id ."'".',
                                    '."'". $row->idshteti ."'".',
                                    '."'". $row->qyteti ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoqt').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }

                    if ($perdorues->can('fshijqytet')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijQytetin(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnqt').'">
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

    // Shton nje qytet ne sitem
    public function shtoQytet(Request $request) {

        $request->validate([
            'idshteti' => 'required',
            'qyteti' => 'required'
        ]);

        try {

            DB::table('para_qytetet')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'qyteti' => $request->qyteti,
                'id_shteti' => $request->idshteti
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgqt'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson nje qytet
    public function perditesoQytet(Request $request) {

        $request->validate([
            'idshteti' => 'required',
            'qyteti' => 'required',
            'idqyteti' => 'required'
        ]);
    
        try {
            
            DB::table('para_qytetet')
                ->where([
                    ['id_admin', Helper::getIdAdmin()],
                    ['id', $request->idqyteti]
                ])
                ->update([
                    'qyteti' => $request->qyteti,
                    'id_shteti' => $request->idshteti,
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsgqt'));
   
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin qytetin
    public function fshijQytet(Request $request) {

        $request->validate([
            'idqytetiperfshirje' => 'required|integer',
        ]);

        try {

            DB::table('para_qytetet')
                ->where([
                    ['id_admin', Helper::getIdAdmin()],
                    ['id', $request->idqytetiperfshirje]
                ])
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgqt'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}
