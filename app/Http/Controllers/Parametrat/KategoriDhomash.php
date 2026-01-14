<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Helper\Helper;

class KategoriDhomash extends Controller
{

    // Rikthen view per te krijuar kategori dhomash.
    public function krijoKategoriDhomash() {

        try {

            $monedhat = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('parametrat.kategori_dhomash', compact('monedhat'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
       
    }

    // Liston kategorine e dhomave datatables.
    public function listoKategoriDhomash() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('kategori_dhomash')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'kategori_dhomash.id_monedha')
                    ->where([
                        ['kategori_dhomash.delete', '=', false],
                        ['kategori_dhomash.id_admin', '=', Helper::getIdAdmin()]
                    ])
                    ->select('kategori_dhomash.*', 'para_monedhat.kodi')
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesokatdhomave')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoKategorinDhomes(
                                    '."'". $row->id ."'".',
                                    '."'". $row->kategoria ."'".',
                                    '."'". $row->id_monedha ."'".',
                                    '."'". $row->ekstra_te_rritur ."'".',
                                    '."'". $row->ekstra_femije ."'".',
                                    '."'". $row->ekstra_foshnja ."'".',
                                    '."'". $row->ekstra_te_rinje ."'".',
                                    '."'". $row->pershkrimi ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoktdhome').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }
                    if ($perdorues->can('fshijatdhomave')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijKategorinDhomes('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltfshijbtnkdhome').'">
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

    // Shton nje kategori dhome ne sistem.
    public function shtoKategoriDhome(Request $request) {

       
        $request->validate([
            'kategoria' => 'required',
            'id_monedha' => 'required',
            'ekstra_te_rritur' => 'required',
            'ekstra_femije' => 'required',
            'ekstra_foshnja' => 'required',
            'ekstra_te_rinje' => 'required'
        ]);

        try {

            DB::table('kategori_dhomash')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'kategoria' => $request->kategoria,
                'id_monedha' => $request->id_monedha,
                'ekstra_te_rritur' => $request->ekstra_te_rritur,
                'ekstra_femije' => $request->ekstra_femije,
                'ekstra_foshnja' => $request->ekstra_foshnja,
                'ekstra_te_rinje' => $request->ekstra_te_rinje,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgkdhome'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson kategorine e dhomave.
    public function perditesokatDhome(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'kategoria' => 'required',
            'id_monedha' => 'required',
            'ekstra_te_rritur' => 'required',
            'ekstra_femije' => 'required',
            'ekstra_foshnja' => 'required',
            'ekstra_te_rinje' => 'required'
        ]);

        try {

            DB::table('kategori_dhomash')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'kategoria' => $request->kategoria,
                    'id_monedha' => $request->id_monedha,
                    'ekstra_te_rritur' => $request->ekstra_te_rritur,
                    'ekstra_femije' => $request->ekstra_femije,
                    'ekstra_foshnja' => $request->ekstra_foshnja,
                    'ekstra_te_rinje' => $request->ekstra_te_rinje,
                    'pershkrimi' => $request->pershkrimi
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgkdhomave'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin kategorine e dhoamve.
    public function fshijKategoriDhome(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('kategori_dhomash')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgllkdhomave'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
