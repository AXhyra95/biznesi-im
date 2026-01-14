<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Helper\Helper;

class BurimeRezervimi extends Controller
{

    // Rikthen view per te krijuar burime rezervimi.
    public function krijoBurimeRezervimi() {
        return view('parametrat.burime_rezervimi');
    }

    // Liston burimet rezervimit datatables.
    public function listoBurimeRezervimi() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('burime_rezervimi')
                    ->where([
                        ['delete', '=', false],
                        ['id_admin', '=', Helper::getIdAdmin()]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesoburimrezervimi')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoBurimRezervimi(
                                    '."'". $row->id ."'".',
                                    '."'". $row->burimi ."'".',
                                    '."'". $row->pershkrimi ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoburimzervimi').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }
                    if ($perdorues->can('fshijburimrezervimi')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijBurimRezervimi(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnburimrezer').'">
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

    // Shton nje burim rezervimi ne sistem.
    public function shtoBurimRezervimi(Request $request) {

       
        $request->validate([
            'burimi' => 'required',
        ]);

        try {

            DB::table('burime_rezervimi')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'burimi' => $request->burimi,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgburimrez'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson burimin e rezervimit.
    public function perditesoBurimRezervimi(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'burimi' => 'required'
        ]);

        try {

            DB::table('burime_rezervimi')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'burimi' => $request->burimi,
                    'pershkrimi' => $request->pershkrimi
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgburimrezer'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin burimin e rezervimit.
    public function fshijBurimRezervimi(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('burime_rezervimi')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgburimreze'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
