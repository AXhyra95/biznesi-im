<?php

namespace App\Http\Controllers\Magazina;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;

use Yajra\DataTables\Facades\DataTables;
use Exception;

class Dyqanet extends Controller
{

    // Rikthen view per te listuar dhe krijuar dyqane.
    public function krijoDyqan() {

        try {

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['para_qytetet.id_admin', Helper::getIdAdmin()],
                    ['para_qytetet.delete', '=', false]
                ])
                ->get();

            return view('magazina.dyqanet', compact('qytetet'));
        } catch (Exception $err) {            
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Shton nje dyqan ne sitem.
    function shtoDyqan(Request $request) {

        $request->validate([
            'dyqani' => 'required',
            'id_qytetit' => 'required|integer',
            'adresa' => 'required'
        ]);

        try {

            DB::table('dyqanet')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_qytetit' => $request->id_qytetit,
                'dyqani' => $request->dyqani,
                'njesia_biznesit' => $request->njesia_biznesit,
                'adresa' => $request->adresa,
                'telefon' => $request->telefon,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgdyqan'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Liston dyqanet datatables
    public function merrDyqanet() {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                DB::table('dyqanet')
                ->join('para_qytetet', 'para_qytetet.id', '=', 'dyqanet.id_qytetit')
                ->select('dyqanet.*', 'para_qytetet.qyteti')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['dyqanet.delete', '=', false]
                ])
            )
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('perditesodyqanin')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-warning"
                            onclick="editoDyqanin(
                                '."'". $row->id ."'".',
                                '."'". $row->dyqani ."'".',
                                '."'". $row->njesia_biznesit ."'".',
                                '."'". $row->id_qytetit ."'".',
                                '."'". $row->adresa ."'".',
                                '."'". $row->telefon ."'".',
                                '."'". $row->pershkrimi ."'".'
                            )"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltperditesodyqan').'">
                            <i class="far fa-edit"></i>                               
                        </a>
                    ';
                }
                if ($perdorues->can('fshijdyqanin')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-danger"
                            onclick="fshijDyqanin('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltfshijbtndyqan').'"
                        >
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

    // Perditeson nje dyqan.
    function perditesoDyqanin(Request $request) {

        $request->validate([
            'iddyqani' => 'required|integer',
            'dyqani' => 'required',
            'id_qytetit' => 'required|integer',
            'adresa' => 'required'
        ]);

        try {

            DB::table('dyqanet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->iddyqani)
                ->update([
                    'id_qytetit' => $request->id_qytetit,
                    'dyqani' => $request->dyqani,
                    'njesia_biznesit' => $request->njesia_biznesit,
                    'adresa' => $request->adresa,
                    'telefon' => $request->telefon,
                    'pershkrimi' => $request->pershkrimi
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsgdyqan'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin dyqanin.
    function fshijDyqanin(Request $request) {

        $validated = $request->validate([
            'iddyqaniperfshirje' => 'required|integer'
        ]);

        try {

            DB::table('dyqanet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->iddyqaniperfshirje)
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgdyqan'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
