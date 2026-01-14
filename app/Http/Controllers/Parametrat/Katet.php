<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Helper\Helper;

class Katet extends Controller
{

    // Rikthen view per te krijuar katet.
    public function krijoKatet() {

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

            return view('parametrat.katet', compact('dyqanet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston katet datatables.
    public function listoKatet($iddyqani) {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('katet')
                    ->join('dyqanet', 'dyqanet.id', '=', 'katet.id_dyqani')
                    ->select('katet.*', 'dyqanet.dyqani')
                    ->where([
                        ['katet.delete', '=', false],
                        ['katet.id_admin', '=', Helper::getIdAdmin()],
                        ['katet.id_dyqani', '=', $iddyqani]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesokatin')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoKatin(
                                    '."'". $row->id ."'".',
                                    '."'". $row->id_dyqani ."'".',
                                    '."'". $row->kati ."'".',
                                    '."'". $row->pershkrimi ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesokatin').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }
                    if ($perdorues->can('fshijatkatin')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijKatin(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijkatine').'">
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

    // Shton nje kat ne sistem.
    public function shtoKatin(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'kati' => 'required'
        ]);

        try {

            DB::table('katet')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_dyqani' => $request->id_dyqani,
                'kati' => $request->kati,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgkati'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson katin.
    public function perditesoKatin(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'id_dyqani' => 'required|integer',
            'kati' => 'required'
        ]);

        try {

            DB::table('katet')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'id_dyqani' => $request->id_dyqani,
                    'kati' => $request->kati,
                    'pershkrimi' => $request->pershkrimi
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgkati'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin katin.
    public function fshijKatin(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('katet')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgkati'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson fushen "hapur" te katit.
    public function ndryshoHapjen(Request $request) {

        $request->validate([
            'idKati' => 'required|integer',
            'hapur' => 'required'
        ]);

        try {

            DB::table('katet')
                ->where('id', $request->idKati)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'hapur' => $request->hapur
                ]);

            return response()->json([
                'messages'=> "success"
            ]);

        } catch (Exception $err) {
            return "error";
        }
    }
}
