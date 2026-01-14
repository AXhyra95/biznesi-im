<?php

namespace App\Http\Controllers\Hoteli;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use App\Models\Parametrat\Kati;
use App\Models\Parametrat\Tvsh;
use Exception;
use DataTables;

class Dhomat extends Controller
{

    // Rikthen view per te listuar dhe krijuar dhomat.
    public function krijoDhomen() {

        try {

            $kategorite = DB::table('kategori_dhomash')
                ->where([
                    ['id_admin', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $monedhat = DB::table('para_monedhat')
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

            $katet = Kati::where([
                ['delete', '=', false],
                ['id_admin', '=', Helper::getIdAdmin()]
            ])
            ->orderBy('created_at', 'asc')
            ->get();

            $tvshte = Tvsh::where([
                ['delete', '=', false],
                ['id_admin', '=', Helper::getIdAdmin()]
            ])
            ->orderBy('created_at', 'asc')
            ->get();

            return view('hoteli.dhomat', compact('dyqanet', 'kategorite', 'katet', 'monedhat', 'tvshte'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Merr me ajax nje dhome me id.
    public function merrdDhomenMeId($idDhome) {

        try {

            $dhoma = DB::table('dhomat')
                ->where([
                    ['id', '=', $idDhome],
                    ['delete', '=', false],
                    ['id_admin', '=', Helper::getIdAdmin()]
                ])
                ->first();

            return $dhoma;
        } catch (Exception $err) {
            return "error";
        }
    }

    // Merr dhomat per ti listuar per filter tek rezervimi. datatables.
    public function merrDhomatPerFilter($idDyqani) {
        
        try {

            $perdorues = Auth::user();
            return DataTables::of(
                DB::table('dhomat')
                ->join('katet', 'katet.id', '=', 'dhomat.id_kati')
                ->join('kategori_dhomash', 'kategori_dhomash.id', '=', 'dhomat.id_kategorie')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'dhomat.id_monedha')
                ->join('para_tvsh', 'para_tvsh.id', '=', 'dhomat.id_tvsh')
                ->join('gjendja_dhomes', 'dhomat.id_gjendje', 'gjendja_dhomes.id')
                ->select(
                    'dhomat.id',
                    'dhomat.cmimi',
                    'dhomat.id_monedha',
                    'dhomat.dhoma',
                    'dhomat.ngjyra',
                    'dhomat.pershkrimi',
                    'katet.kati',
                    'para_tvsh.vlera as tvsh',
                    'gjendja_dhomes.id as id_gjendje',
                    'gjendja_dhomes.gjendja',
                    'kategori_dhomash.id as id_kategorie',
                    'kategori_dhomash.kategoria',
                    'kategori_dhomash.ekstra_te_rritur',
                    'kategori_dhomash.ekstra_femije',
                    'kategori_dhomash.ekstra_foshnja',
                    'kategori_dhomash.ekstra_te_rinje',
                    'para_monedhat.kodi',
                    'kategori_dhomash.id_monedha as monedha_kategoris'
                )
                ->where([
                    ['dhomat.id_admin', '=', Helper::getIdAdmin()],
                    ['katet.id_dyqani', '=', $idDyqani],
                    ['katet.delete', '=', false],
                    ['katet.id_admin', '=', Helper::getIdAdmin()],
                    ['dhomat.delete', '=', false]
                ])
            )
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Funksion per te marre dhomat sipas hotelit per ti vendosur tek kalendari rezervimit.
    public function merrDhomatPerKalendar($idhoteli) {

        try {

            return Kati::join('dhomat', 'dhomat.id_kati', 'katet.id')
            ->join('gjendja_dhomes', 'dhomat.id_gjendje', 'gjendja_dhomes.id')
            ->join('kategori_dhomash', 'dhomat.id_kategorie', 'kategori_dhomash.id')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'dhomat.id_monedha')
            ->join('para_tvsh', 'para_tvsh.id', '=', 'dhomat.id_tvsh')
            ->where([
                ['katet.id_dyqani', '=', $idhoteli],
                ['katet.delete', '=', false],
                ['katet.id_admin', '=', Helper::getIdAdmin()],
                ['dhomat.id_admin', '=', Helper::getIdAdmin()],
                ['dhomat.delete', '=', false]
            ])
            ->select(
                'dhomat.*',
                'katet.id as id_kati',
                'katet.kati',
                'katet.hapur',
                'para_tvsh.vlera as tvsh',
                'gjendja_dhomes.id as id_gjendje',
                'gjendja_dhomes.gjendja',
                'kategori_dhomash.id as id_kategorie',
                'kategori_dhomash.kategoria',
                'kategori_dhomash.ekstra_te_rritur',
                'kategori_dhomash.ekstra_femije',
                'kategori_dhomash.ekstra_foshnja',
                'kategori_dhomash.ekstra_te_rinje',
                'para_monedhat.kodi',
                'kategori_dhomash.id_monedha as monedha_kategoris'
            )
            ->orderBy('katet.id', 'asc')
            ->orderBy('dhomat.id', 'asc')
            ->get();

        } catch (Exception $err) {
            return [];
        }
    }

    // Shton nje dhome ne sitem.
    function shtoDhome(Request $request) {

        $request->validate([
            'id_kati' => 'required|integer',
            'id_monedha' => 'required|integer',
            'id_tvsh' => 'required|integer',
            'id_kategorie' => 'required|integer',
            'dhoma' => 'required',
            'ngjyra' => 'required',
            'cmimi' => 'required'
        ]);

        try {

            DB::table('dhomat')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_gjendje' => 1,
                'id_kati' => $request->id_kati,
                'id_monedha' => $request->id_monedha,
                'id_tvsh' => $request->id_tvsh,
                'id_kategorie' => $request->id_kategorie,
                'dhoma' => $request->dhoma,
                'cmimi' => $request->cmimi,
                'ngjyra' => $request->ngjyra,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgdhoma'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson nje dhome.
    function perditesodhomen(Request $request) {

        $request->validate([
            'iddhome' => 'required|integer',
            'id_monedha' => 'required|integer',
            'id_tvsh' => 'required|integer',
            'dhoma' => 'required',
            'ngjyra' => 'required',
            'cmimi' => 'required'
        ]);

        try {

            DB::table('dhomat')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->iddhome)
                ->update([
                    'id_monedha' => $request->id_monedha,
                    'id_tvsh' => $request->id_tvsh,
                    'id_kategorie' => $request->id_kategorie,
                    'dhoma' => $request->dhoma,
                    'cmimi' => $request->cmimi,
                    'ngjyra' => $request->ngjyra,
                    'pershkrimi' => $request->pershkrimi
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsgdhoma'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin dhomen.
    function fshijDhomen(Request $request) {

        $validated = $request->validate([
            'iddhomaperfshirje' => 'required|integer'
        ]);

        try {

            DB::table('dhomat')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->iddhomaperfshirje)
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgdhoma'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin dhomen.
    function ndryshoStatusinDhomes(Request $request) {

        $validated = $request->validate([
            'id_dhoma' => 'required|integer',
            'id_gjendje' => 'required|integer'
        ]);

        try {

            DB::table('dhomat')
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->where('id', $request->id_dhoma)
            ->update([
                'id_gjendje' => $request->id_gjendje
            ]);

            return back()->with('mesazh', __('perkthime.gjiendjadhomesundrmesukses'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
