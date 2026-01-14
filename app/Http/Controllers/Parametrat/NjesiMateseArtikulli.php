<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helper\Helper;
use Exception;
use DataTables;

class NjesiMateseArtikulli extends Controller
{

    // Rikthen view per te krijuar njesi matese artikulli
    public function krijonjesimateseartikulli() {

        try {

            $merrNjesiteMatese = Storage::get('data_json/njesite_matese.php');
            $njesiteMatese = json_decode($merrNjesiteMatese);

            return view('parametrat.njesimateseartikulli', compact('njesiteMatese'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston njesi matese artikulli datatables
    public function listonjesimateseartikulli() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('artikuj_njesi_matese')
                    ->where([
                        ['delete', '=', false],
                        ['id_admin', '=', Helper::getIdAdmin()]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {

                    $privilegje = '';

                    if ($perdorues->can('perditesonjesimateseartikulli')) 
                    {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoNjesiMateseArtikulli(
                                    '."'". $row->id ."'".',
                                    '."'". $row->njesia ."'".',
                                    '."'". $row->simboli ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesonjesimate').'">
                                <i class="far fa-edit"></i>                               
                            </a>';
                    }

                    if ($perdorues->can('fshijnjesimateseartikulli')) 
                    {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijNjesimateseArtikulli(
                                    '."'". $row->id ."'".'
                                    )"
                                    data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnnjesmatese').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>';
                    }

                    return $privilegje;

                })
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Shton nje njesi matese artikulli ne sistem
    public function shtonjesimateseartikulli(Request $request) {

        $request->validate([
            'njesia' => 'required',
            'simboli' => 'required',
            'kodi' => 'required'
        ]);

        try {

            DB::table('artikuj_njesi_matese')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'njesia' => $request->njesia,
                'simboli' => $request->simboli,
                'kodi' => $request->kodi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgnjesmatese'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson njesi matese artikulli
    public function perditesonjesimateseartikulli(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'njesia' => 'required',
            'simboli' => 'required'
        ]);

        try {

            DB::table('artikuj_njesi_matese')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'njesia' => $request->njesia,
                    'simboli' => $request->simboli
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgnjemat'));
   
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin njesi matese  artikulli
    public function fshijnjesimateseartikulli(Request $request) {

        $request->validate([
            'id' => 'required|integer',
        ]);

        try {

            DB::table('artikuj_njesi_matese')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgnjesmate'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Listo njesi matese me id
    public function listonjesimatesemeid($id) {
       
        try {

            return DB::table('artikuj_njesi_matese')
                ->where('id', $id)
                ->value('njesia');

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}
