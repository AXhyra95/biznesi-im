<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Exception;
use DataTables;

class LlogariBankare extends Controller
{

    // Rikthen view per te krijuar llogari bankare
    public function krijoLlogariBankare(Request $request) {

        try {

            $monedhat = DB::table('para_monedhat')
                ->where([
                    ['delete', '=', false],
                    ['id_admin', '=', Helper::getIdAdmin()]
                ])
                ->get();

            return view('parametrat.llogari_bankare', compact('monedhat'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        } 

    }

    // Liston llogarite bankare datatables
    public function listoLlogariBankare() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(
                DB::table('para_llogaria_bankare')
                    ->join('para_monedhat', 'para_llogaria_bankare.id_monedha', '=', 'para_monedhat.id')
                    ->select('para_llogaria_bankare.*', 'para_monedhat.kodi', 'para_monedhat.id as idMonedhe')
                    ->where([
                        ['para_llogaria_bankare.delete', '=', false],
                        ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {

                    $privilegje = '';
                    if ($perdorues->can('perditesollogaribankare')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoLlogarineBankare(
                                    '."'". $row->id ."'".',
                                    '."'". $row->emri_bankes ."'".',
                                    '."'". $row->emri_llogaris ."'".',
                                    '."'". $row->iban ."'".',
                                    '."'". $row->nr_llogaris ."'".',
                                    '."'". $row->idMonedhe ."'".',
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesollgrbnk').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }
                    if ($perdorues->can('fshijllogaribankare')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijLlogarineBankare(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnllgrbnk').'">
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

    // Shton nje llogari bankare ne sistem
    public function shtoLlogariBankare(Request $request) {
        
        $request->validate([
            'id_monedha' => 'required|integer',
            'emri_bankes' => 'required',
            'emri_llogaris' => 'required',
            'iban' => 'required',
            'nr_llogaris' => 'required'
        ]);

        try {

            DB::table('para_llogaria_bankare')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_monedha' => $request->id_monedha,
                'emri_bankes' => $request->emri_bankes,
                'emri_llogaris' => $request->emri_llogaris,
                'iban' => $request->iban,
                'nr_llogaris' => $request->nr_llogaris
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgllgr'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson nje llogari bankare
    public function perditesoLlogariBankare(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'emri_bankes' => 'required',
            'emri_llogaris' => 'required',
            'iban' => 'required',
            'nr_llogaris' => 'required',
            'id_monedha' => 'required|integer',
        ]);

        try {

            DB::table('para_llogaria_bankare')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'emri_bankes' => $request->emri_bankes,
                    'emri_llogaris' => $request->emri_llogaris,
                    'iban' => $request->iban,
                    'nr_llogaris' => $request->nr_llogaris,
                    'id_monedha' => $request->id_monedha,
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgllgr'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin llogari bankare
    public function fshijLlogariBankare(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('para_llogaria_bankare')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgllgr'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
