<?php

namespace App\Http\Controllers\Kalendari;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Kalendari\Eventi;
use App\Helper\Helper;
use Exception;
use DataTables;

class KalendarEventi extends Controller
{

    // Rikthen view per te hapur kalendarin.
    public function shikoKalendarin() {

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

            return view('kalendari.kalendar_eventi', compact('dyqanet'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Shton nje event ne sistem.
    public function shtoEventin(Request $request) {

        $request->validate([
            'id_dyqani' => 'required',
            'titulli' => 'required',
            'data_mbarimit'=> 'required',
            'data_fillimit' => 'required'
        ]);

        try {

            DB::table('evente_kalendari')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_dyqani'=> $request->id_dyqani,
                'id_klienti' => $request->id_klienti,
                'id_furnitor'=> $request->id_furnitor,
                'titulli'=> $request->titulli,
                'ngjyra' => $request->ngjyra,
                'data_fillimit' => $request->data_fillimit,
                'data_mbarimit' => $request->data_mbarimit,
                'pershkrimi' => $request->pershkrimi,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgevent'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Funksion per te marre eventet sipas datave.
    public function merrEventetSipasDatave($iddyqani, $dataFillimit, $dataMbarimit) {

        try {

            return Eventi::leftJoin('klientet', 'klientet.id', 'evente_kalendari.id_klienti')
            ->leftJoin('furnitoret', 'furnitoret.id', '=', 'evente_kalendari.id_furnitor')
            ->where([
                ['evente_kalendari.id_dyqani', '=', $iddyqani],
                ['evente_kalendari.id_admin', '=', Helper::getIdAdmin()],
                ['evente_kalendari.data_mbarimit', '>=', $dataFillimit],
                ['evente_kalendari.data_fillimit', '<=', $dataMbarimit]
            ])
            ->select('evente_kalendari.*', 'klientet.emer as emriklientit', 'klientet.mbiemer as mbiemriklientit','furnitoret.emer as emrifurnitorit', 'furnitoret.mbiemer as mbiemrifurnitorit')
            ->get();

        } catch (Exception $err) {
            error_log($err);
            return [];
        }
    }

    // Perditeson nje event ne sistem.
    public function peditesoEventin(Request $request) {

        $request->validate([
            'id_eventi' => 'required',
            'titulli' => 'required'
        ]);

        try {

            DB::table('evente_kalendari')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_eventi)
                ->update([
                    'id_klienti' => $request->id_klienti,
                    'id_furnitor' => $request->id_furnitor,
                    'titulli' => $request->titulli,
                    'ngjyra' => $request->ngjyra,
                    'pershkrimi' => $request->pershkrimi,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            return back()->with('mesazh', __('perkthime.suksesmsgeventedit'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson me drag ans drop nje event ne sistem.
    public function peditesoEventinMeDragAndDrop(Request $request) {

        $request->validate([
            'id_eventi' => 'required',
            'data_fillimit' => 'required',
            'data_mbarimit' => 'required'
        ]);

        try {

            DB::table('evente_kalendari')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_eventi)
                ->update([
                    'data_fillimit'=>  $request->data_fillimit,
                    'data_mbarimit' => $request->data_mbarimit,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            return back()->with('mesazh', __('perkthime.suksesmsgeventedit'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Caktivizon nje event ne sistem.
    public function caktivizoEventin(Request $request) {

        $request->validate([
            'id_eventi' => 'required'
        ]);

        try {

            DB::table('evente_kalendari')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_eventi)
                ->update([
                    'delete' => true,
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            );

            return back()->with('mesazh', __('perkthime.suksesmsgeventcaktivizuar'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin nje event.
    function fshijEventin(Request $request) {

        $validated = $request->validate([
            'id_eventi' => 'required|integer'
        ]);

        try {

            DB::table('evente_kalendari')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->id_eventi)
                ->delete();

            return back()->with('mesazh', __('perkthime.deletemsgevent'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}
