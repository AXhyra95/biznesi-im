<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Helper\Helper;

class VakteRezervimi extends Controller
{

    // Rikthen view per te krijuar vakte rezervimi.
    public function krijoVakteRezervimi() {
        return view('parametrat.vakte_rezervimi');
    }

    // Liston vaktet erezervimit datatables.
    public function listoVakteRezervimi() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('vakte_rezervimi')
                    ->where([
                        ['delete', '=', false],
                        ['id_admin', '=', Helper::getIdAdmin()]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesovaktrezervimi')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoVaktinRezervimit(
                                    '."'". $row->id ."'".',
                                    '."'". $row->vakti ."'".',
                                    '."'". $row->pershkrimi ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesovaktrezervimi').'">
                                <i class="far fa-edit"></i>                               
                            </a>'
                        ;
                    }
                    if ($perdorues->can('fshijvaktrezervimi')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijVaktinRezervimit(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnvaktrezer').'">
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

    // Shton nje vakt rezervimi ne sistem.
    public function shtoVaktRezervimi(Request $request) {

       
        $request->validate([
            'vakti' => 'required',
        ]);

        try {

            DB::table('vakte_rezervimi')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'vakti' => $request->vakti,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgvaktrez'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson vaktin e rezervimit.
    public function perditesoVaktRezervimi(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'vakti' => 'required'
        ]);

        try {

            DB::table('vakte_rezervimi')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'vakti' => $request->vakti,
                    'pershkrimi' => $request->pershkrimi
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgvaktrezer'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin vakt rezervimi.
    public function fshiVaktRezervimi(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('vakte_rezervimi')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgvaktreze'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
