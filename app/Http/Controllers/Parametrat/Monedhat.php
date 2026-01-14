<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Exception;
use DataTables;
use App\Helper\Helper;

class Monedhat extends Controller
{
      
    // Rikthen view per te krijuar monedhe
    public function krijoMonedhe() {

        try {

            $merrMonedhat = Storage::get('data_json/monedhat.php');
            $monedhat = json_decode($merrMonedhat);
            return view('parametrat.monedhat', compact('monedhat'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        } 

    }

    // Perdoret per te marr monedhen e plote pasi eshte zgjedhur monedha.
    public function merrMonedhen($kodi){

        try {

            $monedhatObject = Storage::get('data_json/monedhat.php');
            $monedhatJson = json_decode($monedhatObject);
            $monedhat = collect($monedhatJson);
            return response()->json($monedhat->where('code', $kodi)->first(), 200);

        } catch (\Throwable $e) {
            return [];
        }
    }

    public function merrMonedhenMeId($id){
        // return Monedha::find($id);
    }

    // Liston monedhat datatables
    public function listoMonedhat() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('para_monedhat')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->where('delete', '=', false)
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesomonedhe')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoMonedhen(
                                    '."'". $row->id ."'".',
                                    '."'". $row->monedha ."'".',
                                    '."'". $row->kodi ."'".',
                                    '."'". $row->simboli ."'".',
                                    '."'". $row->kursi_kembimit ."'".',
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesomn').'">
                                <i class="far fa-edit"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijmonedhe')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijMonedhen(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnmn').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>
                        ';
                    }
                    return $privilegje;
                })
                ->toJson();
        } catch(Exception $e){
            return [];
        }

    }

    // Shton nje monedhe ne sistem
    public function shtoMonedhe(Request $request) {

        $request->validate([
            'monedha' => 'required'
        ]);

        try {

            DB::table('para_monedhat')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'monedha' => $request->monedha,
                'kodi' => $request->kodi,
                'simboli' => $request->simboli,
                'kursi_kembimit' => $request->kursi_kembimit
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgmn'));

        } catch (Exception $err) {           
           return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson nje monedhe
    public function perditesoMonedhe(Request $request) {

        $request->validate([
            'idmonedha' => 'required|integer',
            'monedha' => 'required'
        ]);

        try {

            DB::table('para_monedhat')
                ->where('id', $request->idmonedha)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'monedha' => $request->monedha,
                    'kodi' => $request->kodi,
                    'simboli' => $request->simboli,
                    'kursi_kembimit' => $request->kursi_kembimit
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgmn'));
   
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin monedhen
    public function fshijMonedhe(Request $request) {

        $request->validate([
            'idmonedhaperfshirje' => 'required|integer',
        ]);

        try {

            DB::table('para_monedhat')
                ->where('id', $request->idmonedhaperfshirje)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgmn'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}
