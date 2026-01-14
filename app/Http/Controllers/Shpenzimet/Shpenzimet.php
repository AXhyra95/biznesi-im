<?php

namespace App\Http\Controllers\Shpenzimet;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Exception;
use DataTables;
use App\Models\User;
use App\Helper\Helper;
use Carbon\Carbon;

class Shpenzimet extends Controller
{
    // Rikthen view per te krijuar shpenzimet.
    public function krijoShpenzimet() {

        try {

            $monedhat = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $kategorite = DB::table('shpenzime_kategori')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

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

            return view('shpenzimet.shpenzimet', compact('kategorite', 'monedhat', 'dyqanet'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('globale/mesazhet.dicshkoikeq'));
        }
    }

    // Liston shpenzimet datatables.
    public function listoShpenzimet($iddyqani, $startdata, $enddata, $kategoria) {
        
        try {

            $perdorues = Auth::user();

            return DataTables::of(
                DB::table('shpenzimet_ditore')
                    ->join('shpenzime_kategori', 'shpenzime_kategori.id', '=', 'shpenzimet_ditore.id_kategorie')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'shpenzimet_ditore.id_monedhe')        
                    ->select('shpenzimet_ditore.*', 'shpenzime_kategori.kategoria', 'para_monedhat.kodi', 'para_monedhat.id as idmonedha')
                    ->where([
                        ['shpenzimet_ditore.id_admin', '=', Helper::getIdAdmin()],
                        ['shpenzimet_ditore.id_dyqani', '=', $iddyqani],
                        ['shpenzimet_ditore.created_at', '>=', Carbon::parse($startdata)->addHour(0)],
                        ['shpenzimet_ditore.created_at', '<=', Carbon::parse($enddata)->addHour(23)],
                        $kategoria != 0 ? ['shpenzimet_ditore.id_kategorie', '=', $kategoria] : ['shpenzimet_ditore.id_kategorie', '!=', $kategoria],
                        ['shpenzimet_ditore.delete', '=', false]
                    ])
                    ->orderBy('shpenzimet_ditore.created_at', 'desc')
                )
                ->addColumn('vlera', function($row) use($perdorues) {
                    return ''.number_format($row->vlera, 2).' '.$row->kodi.'';
                })
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesoshepnzim')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoShpenzomet(
                                    '."'". $row->id ."'".',
                                    '."'". $row->id_dyqani ."'".',
                                    '."'". $row->id_kategorie ."'".',
                                    '."'". $row->idmonedha ."'".',
                                    '."'". $row->kategoria ."'".',
                                    '."'". $row->shenime ."'".',
                                    '."'". $row->vlera ."'".'
                                )"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltperditesoshpenz').'">
                                <i class="far fa-edit"></i>                               
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijshpenzim')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijShpenzimet(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnshpen').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>
                        ';
                    }
                    return $privilegje;
                })
                ->rawColumns(['vlera', 'action']) 
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Shton shpenzimet ne sitem.
    public function shtoShpenzimet(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'id_kategorie' => 'required|integer',
            'id_monedhe' => 'required|integer',
            'vlera' => 'required'
        ]);

        try {

            DB::table('shpenzimet_ditore')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_punonjes' => Auth::id(),
                'id_dyqani' => $request->id_dyqani,
                'id_kategorie' => $request->id_kategorie,
                'id_monedhe' => $request->id_monedhe,
                'vlera' => $request->vlera,
                'shenime' => $request->shenime
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsshpen'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson shpenzimet.
    public function perditesoShpenzimet(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'id_dyqani' => 'required|integer',
            'id_monedhe' => 'required|integer',
            'id_kategorie' => 'required|integer',
            'vlera' => 'required'
        ]);

        try {
                       
            DB::table('shpenzimet_ditore')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'id_dyqani' => $request->id_dyqani,
                    'id_kategorie' => $request->id_kategorie,
                    'id_monedhe' => $request->id_monedhe,
                    'vlera' => $request->vlera,
                    'shenime' => $request->shenime
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsshpe'));
   
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin shpenzimet.
    public function fshijShpenzimet(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('shpenzimet_ditore')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->id)
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsshpen'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }
}
