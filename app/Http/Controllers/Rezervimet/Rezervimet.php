<?php

namespace App\Http\Controllers\Rezervimet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Rezervimi\Rezervimi;
use App\Models\Rezervimi\RezervimeDhoma;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Helper\Helper;
use Exception;
use DataTables;

class Rezervimet extends Controller
{

    // Rikthen view per te krijuar rezervime.
    public function krijoRezervime() {

        try {

            if (Helper::isAdmin()) {
                $hotelet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $hotelet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }

            $katet = DB::table('katet')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $vaktet = DB::table('vakte_rezervimi')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $burimet = DB::table('burime_rezervimi')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $monedhat = DB::table('para_monedhat')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $merrShtetet = Storage::get('data_json/shtetet.php');
            $shtetet = json_decode($merrShtetet);

            $statusRezervimi = DB::table('status_rezervimi')->get();

            $menyra_pageses = DB::table('para_tip_pagese')->where([['id_admin', '=', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $konfigurimet = DB::table('para_konfigurimet')->where([['id_admin', '=', Helper::getIdAdmin()]])->get();

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],['para_llogaria_bankare.delete', '=', false]])
                ->get();

            return view('rezervimet.kalendari_rezervimeve', compact('hotelet', 'katet', 'vaktet', 'burimet', 'monedhat', 'statusRezervimi', 'shtetet', 'menyra_pageses', 'konfigurimet', 'llogaritebankare'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Ky funksion kryen nje rezervim.
    public function shtoRezervim(Request $request) {

        $request->validate([
            "id_hoteli" => 'required|integer',
            "id_statusi" => 'required|integer',
            "id_monedha" => 'required|integer',
            "uuid" => 'required',
            "emri" => 'required',
            "mbiemri" => 'required',
            "kursi_kembimit_rezervimit" => 'required',
            "totali_zbritjes" => 'required',
            "totali_pa_tvsh" => 'required',
            "totali_tvsh" => 'required',
            "totali_me_tvsh" => 'required',
            "id_dhoma.*" => 'required|integer|min:1',
            "id_vakti.*" => 'required|integer|min:1',
            "checkin.*" => 'required|min:1',
            "checkout.*" => 'required|min:1',
            "ekstra_te_rritur.*" => 'required|min:1',
            "ekstra_te_rinje.*" => 'required|min:1',
            "ekstra_femije.*" => 'required|min:1',
            "ekstra_foshnja.*" => 'required|min:1',
            "netet.*" => 'required|min:1',
            "kursi_kembimit_dhome.*" => 'required|min:1',
            "cmimi_dhomes.*" => 'required|min:1',
            "vlera_zbritjes.*" => 'required|min:1',
            "vlera_pa_tvsh.*" => 'required|min:1',
            "vlera_me_tvsh.*" => 'required|min:1',
            "emri_klientit_dhome.*" => 'required|min:1',
            "mbiemri_klientit_dhome.*" => 'required|min:1'
        ]);

        try {

            $nr_rezervimit = DB::table('rezervimet')
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->where('id_hoteli', '=', $request->id_hoteli)
            ->count();
            $nr_rezervimit ++;
            $nr = 9 - strlen((string)$nr_rezervimit);
            $nrRezervimitString = "#";
            for ($i=0; $i < $nr; $i++) { 
                $nrRezervimitString .= "0";
            }
            $nrRezervimitString .= (string)$nr_rezervimit;

            DB::beginTransaction();

            $idKlienti = $request->id_klienti;
            if (!$idKlienti) {
                $idKlienti = DB::table('klientet')->insertGetId([
                    'id_admin' => Helper::getIdAdmin(),
                    'email'=> $request->email,
                    'emer' => $request->emri,
                    'mbiemer'=> $request->mbiemri,
                    'adresa'=> $request->adresa,
                    'menyra_identifikimit' => "ID",
                    'nipti'=>  $request->nr_personal,
                    'qyteti' => $request->qyteti,
                    'shteti' => $request->shteti,
                    'foto' => 'klient.png',
                    'telefon'=> $request->telefon,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                DB::table('klient_furnitor_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $request->id_hoteli,
                    'id_klienti' => $idKlienti
                ]);
            }

            $id = DB::table('rezervimet')->insertGetId([
                'id_admin' => Helper::getIdAdmin(),
                'id_punonjesi' => Auth::id(),
                'id_hoteli' => $request->id_hoteli,
                'id_klienti' => $idKlienti,
                'id_burimi' => $request->id_burimi,
                'id_monedha' => $request->id_monedha,
                'uuid' => $request->uuid,
                'numri_rezervimit' => $nrRezervimitString,
                'gjuha_klientit' => $request->gjuha_klientit,
                'ora_mberritjes' => $request->ora_mberritjes,
                'ora_nisjes' => $request->ora_nisjes,
                'shenime' => $request->shenime,
                'kursi_kembimit_rezervimit' => $request->kursi_kembimit_rezervimit,
                'totali_zbritjes' => $request->totali_zbritjes,
                'totali_pa_tvsh' => $request->totali_pa_tvsh,
                'totali_tvsh' => $request->totali_tvsh,
                'totali_me_tvsh' => $request->totali_me_tvsh
            ]);

            foreach ($request->id_dhoma as $key => $value) {
                DB::table('rezervime_dhoma')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_punonjesi' => Auth::id(),
                    'id_hoteli' => $request->id_hoteli,
                    'id_rezervimi' => $id,
                    'id_statusi' => $request->id_statusi,
                    'id_dhoma' => $request->id_dhoma[$key],
                    'id_vakti' => $request->id_vakti[$key],
                    'checkin' => $request->checkin[$key],
                    'checkout' => $request->checkout[$key],
                    'ekstra_te_rritur' => $request->ekstra_te_rritur[$key],
                    'ekstra_te_rinje' => $request->ekstra_te_rinje[$key],
                    'ekstra_femije' => $request->ekstra_femije[$key],
                    'ekstra_foshnja' => $request->ekstra_foshnja[$key],
                    "netet" => $request->netet[$key],
                    "kursi_kembimit" => $request->kursi_kembimit_dhome[$key],
                    "cmimi_dhomes" => $request->cmimi_dhomes[$key],
                    'vlera_zbritjes' => $request->vlera_zbritjes[$key],
                    'vlera_pa_tvsh' => $request->vlera_pa_tvsh[$key],
                    'vlera_me_tvsh' => $request->vlera_me_tvsh[$key],
                    'emri_klientit_dhome' => $request->emri_klientit_dhome[$key],
                    'mbiemri_klientit_dhome' => $request->mbiemri_klientit_dhome[$key],
                    'nr_personal_klient_dhome' => $request->nr_personal_klient_dhome[$key],
                    'telefon_klient_dhome' => $request->telefon_klient_dhome[$key],
                    'email_klient_dhome' => $request->email_klient_dhome[$key],
                    'data_lindjes_klient_dhome' => $request->data_lindjes_klient_dhome[$key]
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesrezervimi'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Funksion per te marre dhomat sipas hotelit.
    public function merrRezervimetSipasDatave($idhoteli, $dataFillimit, $dataMbarimit) {

        try {

            return Rezervimi::join('rezervime_dhoma', 'rezervime_dhoma.id_rezervimi', 'rezervimet.id')
            ->leftJoin('burime_rezervimi', 'burime_rezervimi.id', '=', 'rezervimet.id_burimi')
            ->join('klientet', 'klientet.id', '=', 'rezervimet.id_klienti')
            ->leftJoin('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
            ->join('status_rezervimi', 'status_rezervimi.id', '=', 'rezervime_dhoma.id_statusi')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
            ->leftJoin('faturat_dalese', 'faturat_dalese.id_rezervimi', '=', 'rezervimet.id')
            ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
            ->where([
                ['rezervimet.id_hoteli', '=', $idhoteli],
                ['rezervimet.id_admin', '=', Helper::getIdAdmin()],
                ['rezervime_dhoma.id_statusi', '!=', 3],
                ['rezervime_dhoma.checkout', '>=', $dataFillimit],
                ['rezervime_dhoma.checkin', '<=', $dataMbarimit]
            ])
            ->leftJoinSub(
                DB::table('faturat_dalese_artikuj')
                    ->select(
                        'id_rezervimi',
                        DB::raw('CASE WHEN SUM(faturat_dalese_artikuj.total_artikull) IS NOT NULL THEN SUM(faturat_dalese_artikuj.total_artikull) ELSE 0 END  AS vlera_porosis'),
                    )
                    ->groupBy('id_rezervimi'),
                    'porosite', function ($join) {
                    $join->on('rezervimet.id', '=', 'porosite.id_rezervimi');
                }
            )
            ->select(
                DB::raw('CASE WHEN SUM(faturat_dalse_transaksione.vlera) IS NOT NULL THEN SUM(faturat_dalse_transaksione.vlera) ELSE 0 END  AS vlerapaguar'),
                'vlera_porosis',
                'rezervimet.id',
                'rezervime_dhoma.id_dhoma',
                'rezervime_dhoma.id as id_rezervimi_dhome',
                'rezervimet.numri_rezervimit',
                'dhomat.dhoma',
                'rezervimet.uuid',
                'klientet.emer as emri',
                'klientet.mbiemer as mbiemri',
                'rezervime_dhoma.checkin',
                'rezervime_dhoma.checkout',
                'rezervime_dhoma.id_statusi',
                'status_rezervimi.statusi',
                'rezervimet.id_burimi',
                'burime_rezervimi.burimi',
                'rezervimet.created_at',
                'rezervimet.shenime',
                'para_monedhat.kodi',
                'rezervimet.totali_me_tvsh'
            )
            ->groupBy(
                'vlera_porosis',
                'rezervimet.id',
                'rezervime_dhoma.id_dhoma',
                'rezervime_dhoma.id',
                'rezervimet.numri_rezervimit',
                'dhomat.dhoma',
                'rezervimet.uuid',
                'klientet.emer',
                'klientet.mbiemer',
                'rezervime_dhoma.checkin',
                'rezervime_dhoma.checkout',
                'rezervime_dhoma.id_statusi',
                'status_rezervimi.statusi',
                'rezervimet.id_burimi',
                'burime_rezervimi.burimi',
                'rezervimet.created_at',
                'rezervimet.shenime',
                'para_monedhat.kodi',
                'rezervimet.totali_me_tvsh'
            )
            ->get();

        } catch (Exception $err) {
            return [];
        }
    }

    // Ky funksion kryen nje rezervim.
    public function perditesoEventMeDragAndDrop(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "id_rezervimi_dhoma" => 'required|integer',
            "id_dhoma" => 'required|integer',
            "checkin" => 'required',
            "checkout" => 'required'
        ]);           

        try {

            DB::beginTransaction();
            DB::table('rezervime_dhoma')
            ->where('id', $request->id_rezervimi_dhoma)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'id_dhoma' => $request->id_dhoma,
                'checkin' => $request->checkin,
                'checkout' => $request->checkout,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesrezervimiperditesim'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Marrim rezervimin me id bashke me dhomat dhe porosite.
    public function merrRezervimMeId($idrezervimi) {

        try {

            $rezervimi = Rezervimi::leftJoin('burime_rezervimi', 'burime_rezervimi.id', '=', 'rezervimet.id_burimi')
            ->join('klientet', 'klientet.id', '=', 'rezervimet.id_klienti')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
            ->where([
                ['rezervimet.id', '=', $idrezervimi],
                ['rezervimet.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervimet.id',
                'rezervimet.uuid',
                'rezervimet.id_klienti',
                'rezervimet.numri_rezervimit',
                'klientet.emer as emri',
                'klientet.mbiemer as mbiemri',
                'klientet.nipti as nr_personal',
                'klientet.telefon',
                'klientet.email',
                'klientet.adresa',
                'klientet.qyteti',
                'klientet.shteti',
                'rezervimet.gjuha_klientit',
                'rezervimet.ora_mberritjes',
                'rezervimet.ora_nisjes',
                'rezervimet.totali_zbritjes',
                'rezervimet.totali_pa_tvsh',
                'rezervimet.totali_tvsh',
                'rezervimet.totali_me_tvsh',
                'rezervimet.shenime',
                'rezervimet.created_at',
                'rezervimet.id_burimi',
                'burime_rezervimi.burimi',
                'rezervimet.id_monedha',
                'para_monedhat.kodi'
            )
            ->first();

            $rezervimeDhoma = RezervimeDhoma::join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
            ->leftJoin('rezervim_fature_dhome', 'rezervime_dhoma.id', '=', 'rezervim_fature_dhome.id_rezervimi_dhome')
            ->leftJoin('faturat_dalese', 'faturat_dalese.id', '=', 'rezervim_fature_dhome.id_fature')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'dhomat.id_monedha')
            ->join('para_tvsh', 'para_tvsh.id', '=', 'dhomat.id_tvsh')
            ->join('kategori_dhomash', 'dhomat.id_kategorie', 'kategori_dhomash.id')
            ->join('vakte_rezervimi', 'rezervime_dhoma.id_vakti', 'vakte_rezervimi.id')
            ->join('status_rezervimi', 'status_rezervimi.id', '=', 'rezervime_dhoma.id_statusi')
            ->where([
                ['rezervime_dhoma.id_rezervimi', '=', $idrezervimi],
                ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervime_dhoma.*',
                'rezervim_fature_dhome.id as id_rezervim_fature_dhome',
                'faturat_dalese.id_gjendje as id_gjendje_fature',
                'dhomat.dhoma',
                'dhomat.ngjyra',
                'kategori_dhomash.kategoria',
                'kategori_dhomash.ekstra_te_rritur as vlera_ekstra_te_rritur',
                'kategori_dhomash.ekstra_femije as vlera_ekstra_femije',
                'kategori_dhomash.ekstra_foshnja as vlera_ekstra_foshnja',
                'kategori_dhomash.ekstra_te_rinje as vlera_ekstra_te_rinje',
                'kategori_dhomash.id_monedha as monedha_kategorise',
                'status_rezervimi.statusi',
                'vakte_rezervimi.vakti',
                'para_monedhat.kodi',
                'dhomat.id_monedha',
                'para_tvsh.vlera as vlera_tvsh'
            )
            ->get();

            $porositeRezervimeDhoma = Rezervimi::join('rezervime_dhoma', 'rezervime_dhoma.id_rezervimi', '=', 'rezervimet.id')
            ->join('faturat_dalese_artikuj', 'faturat_dalese_artikuj.id_rezervimi_dhome', '=', 'rezervime_dhoma.id')
            ->leftJoin('rezervim_fature_dhome', 'faturat_dalese_artikuj.id', '=', 'rezervim_fature_dhome.id_rezervimi_porosi')
            ->leftJoin('faturat_dalese', 'faturat_dalese.id', '=', 'rezervim_fature_dhome.id_fature')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
            ->join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
            ->join('artikujt', 'artikujt.id', '=', 'faturat_dalese_artikuj.id_artikulli')
            ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
            ->where([
                ['rezervimet.id', '=', $idrezervimi],
                ['rezervimet.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervim_fature_dhome.id as id_rezervim_fature_dhome',
                'faturat_dalese.id_gjendje as id_gjendje_fature',
                'para_monedhat.kodi',
                'rezervime_dhoma.id',
                'dhomat.dhoma',
                'dhomat.ngjyra',
                'artikujt.artikulli',
                'artikuj_njesi_matese.simboli',
                'faturat_dalese_artikuj.cmimi',
                'faturat_dalese_artikuj.sasia',
                'faturat_dalese_artikuj.zbritje',
                'faturat_dalese_artikuj.total_artikull'
            )
            ->get();

            return response()->json([
                'rezervimi'=> $rezervimi,
                'rezervimeDhoma'=> $rezervimeDhoma,
                'porositeRezervimeDhoma' => $porositeRezervimeDhoma
            ]);

        } catch (Exception $err) {
            return 'error';
        }
    }

    // Perditesojme nje rezervim.
    public function perditesoRezervimin(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "id_monedha" => 'required|integer',
            "emri" => 'required',
            "mbiemri" => 'required',
            "kursi_kembimit_rezervimit" => 'required',
            "totali_zbritjes" => 'required',
            "totali_pa_tvsh" => 'required',
            "totali_tvsh" => 'required',
            "totali_me_tvsh" => 'required',
            "id_dhoma.*" => 'required|integer|min:1',
            "id_vakti.*" => 'required|integer|min:1',
            "checkin.*" => 'required|min:1',
            "checkout.*" => 'required|min:1',
            "ekstra_te_rritur.*" => 'required|min:1',
            "ekstra_te_rinje.*" => 'required|min:1',
            "ekstra_femije.*" => 'required|min:1',
            "ekstra_foshnja.*" => 'required|min:1',
            "netet.*" => 'required|min:1',
            "kursi_kembimit_dhome.*" => 'required|min:1',
            "cmimi_dhomes.*" => 'required|min:1',
            "vlera_zbritjes.*" => 'required|min:1',
            "vlera_pa_tvsh.*" => 'required|min:1',
            "vlera_me_tvsh.*" => 'required|min:1',
            "emri_klientit_dhome.*" => 'required|min:1',
            "mbiemri_klientit_dhome.*" => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();
            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'id_klienti' => $request->id_klienti,
                'id_burimi' => $request->id_burimi,
                'id_monedha' => $request->id_monedha,
                'gjuha_klientit' => $request->gjuha_klientit,
                'ora_mberritjes' => $request->ora_mberritjes,
                'ora_nisjes' => $request->ora_nisjes,
                'shenime' => $request->shenime,
                'kursi_kembimit_rezervimit' => $request->kursi_kembimit_rezervimit,
                'totali_zbritjes' => $request->totali_zbritjes,
                'totali_pa_tvsh' => $request->totali_pa_tvsh,
                'totali_tvsh' => $request->totali_tvsh,
                'totali_me_tvsh' => $request->totali_me_tvsh,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            foreach ($request->id_dhoma as $key => $value) {
                if ($request->id_rezervimi_dhome[$key]) {
                    DB::table('rezervime_dhoma')
                    ->where('id', $request->id_rezervimi_dhome[$key])
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_dhoma' => $request->id_dhoma[$key],
                        'id_vakti' => $request->id_vakti[$key],
                        'checkin' => $request->checkin[$key],
                        'checkout' => $request->checkout[$key],
                        'ekstra_te_rritur' => $request->ekstra_te_rritur[$key],
                        'ekstra_te_rinje' => $request->ekstra_te_rinje[$key],
                        'ekstra_femije' => $request->ekstra_femije[$key],
                        'ekstra_foshnja' => $request->ekstra_foshnja[$key],
                        "netet" => $request->netet[$key],
                        "kursi_kembimit" => $request->kursi_kembimit_dhome[$key],
                        "cmimi_dhomes" => $request->cmimi_dhomes[$key],
                        'vlera_zbritjes' => $request->vlera_zbritjes[$key],
                        'vlera_pa_tvsh' => $request->vlera_pa_tvsh[$key],
                        'vlera_me_tvsh' => $request->vlera_me_tvsh[$key],
                        'emri_klientit_dhome' => $request->emri_klientit_dhome[$key],
                        'mbiemri_klientit_dhome' => $request->mbiemri_klientit_dhome[$key],
                        'nr_personal_klient_dhome' => $request->nr_personal_klient_dhome[$key],
                        'telefon_klient_dhome' => $request->telefon_klient_dhome[$key],
                        'email_klient_dhome' => $request->email_klient_dhome[$key],
                        'data_lindjes_klient_dhome' => $request->data_lindjes_klient_dhome[$key],
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                } else {
                    DB::table('rezervime_dhoma')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_punonjesi' => Auth::id(),
                        'id_hoteli' => $request->id_hoteli,
                        'id_rezervimi' => $request->id_rezervimi,
                        'id_statusi' => 1,
                        'id_dhoma' => $request->id_dhoma[$key],
                        'id_vakti' => $request->id_vakti[$key],
                        'checkin' => $request->checkin[$key],
                        'checkout' => $request->checkout[$key],
                        'ekstra_te_rritur' => $request->ekstra_te_rritur[$key],
                        'ekstra_te_rinje' => $request->ekstra_te_rinje[$key],
                        'ekstra_femije' => $request->ekstra_femije[$key],
                        'ekstra_foshnja' => $request->ekstra_foshnja[$key],
                        "netet" => $request->netet[$key],
                        "kursi_kembimit" => $request->kursi_kembimit_dhome[$key],
                        "cmimi_dhomes" => $request->cmimi_dhomes[$key],
                        'vlera_zbritjes' => $request->vlera_zbritjes[$key],
                        'vlera_pa_tvsh' => $request->vlera_pa_tvsh[$key],
                        'vlera_me_tvsh' => $request->vlera_me_tvsh[$key],
                        'emri_klientit_dhome' => $request->emri_klientit_dhome[$key],
                        'mbiemri_klientit_dhome' => $request->mbiemri_klientit_dhome[$key],
                        'nr_personal_klient_dhome' => $request->nr_personal_klient_dhome[$key],
                        'telefon_klient_dhome' => $request->telefon_klient_dhome[$key],
                        'email_klient_dhome' => $request->email_klient_dhome[$key],
                        'data_lindjes_klient_dhome' => $request->data_lindjes_klient_dhome[$key]
                    ]);
                }
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.sukseseditrezervimi'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Marrim rezervimin me id bashke me dhomat per ti printuar.
    public function merrRezervimMeIdPerPrintim($idrezervimi) {

        try {

            $rezervimi = Rezervimi::leftJoin('burime_rezervimi', 'burime_rezervimi.id', '=', 'rezervimet.id_burimi')
            ->join('klientet', 'klientet.id', '=', 'rezervimet.id_klienti')
            ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
            ->where([
                ['rezervimet.id', '=', $idrezervimi],
                ['rezervimet.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervimet.numri_rezervimit',
                'klientet.emer as emri',
                'klientet.mbiemer as mbiemri',
                'klientet.nipti as nr_personal',
                'klientet.telefon',
                'klientet.email',
                'klientet.adresa',
                'klientet.qyteti',
                'klientet.shteti',
                'rezervimet.gjuha_klientit',
                'rezervimet.ora_mberritjes',
                'rezervimet.ora_nisjes',
                'rezervimet.totali_zbritjes',
                'rezervimet.totali_pa_tvsh',
                'rezervimet.totali_tvsh',
                'rezervimet.totali_me_tvsh',
                'rezervimet.shenime',
                'rezervimet.created_at',
                'burime_rezervimi.burimi',
                'para_monedhat.kodi'
            )
            ->first();

            $rezervimeDhoma = RezervimeDhoma::join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
            ->join('kategori_dhomash', 'dhomat.id_kategorie', 'kategori_dhomash.id')
            ->join('vakte_rezervimi', 'rezervime_dhoma.id_vakti', 'vakte_rezervimi.id')
            ->join('status_rezervimi', 'status_rezervimi.id', '=', 'rezervime_dhoma.id_statusi')
            ->where([
                ['rezervime_dhoma.id_rezervimi', '=', $idrezervimi],
                ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervime_dhoma.ekstra_te_rritur',
                'rezervime_dhoma.ekstra_te_rinje',
                'rezervime_dhoma.ekstra_femije',
                'rezervime_dhoma.ekstra_foshnja',
                'rezervime_dhoma.checkin',
                'rezervime_dhoma.checkout',
                'rezervime_dhoma.netet',
                'dhomat.dhoma',
                'kategori_dhomash.kategoria',
                'status_rezervimi.statusi',
                'vakte_rezervimi.vakti'
            )
            ->get();

            return response()->json([
                'rezervimi'=> $rezervimi,
                'rezervimeDhoma'=> $rezervimeDhoma
            ]);

        } catch (Exception $err) {
            return 'error';
        }
    }

    // Kthejme nje view per te listuar rezervimet.
    public function listoRezervimet() {

        try {

            if (Helper::isAdmin()) {
                $hotelet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $hotelet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }

            $katet = DB::table('katet')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $vaktet = DB::table('vakte_rezervimi')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $burimet = DB::table('burime_rezervimi')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $monedhat = DB::table('para_monedhat')->where([['id_admin', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $merrShtetet = Storage::get('data_json/shtetet.php');
            $shtetet = json_decode($merrShtetet);

            $statusRezervimi = DB::table('status_rezervimi')->get();

            $menyra_pageses = DB::table('para_tip_pagese')->where([['id_admin', '=', Helper::getIdAdmin()],['delete', '=', false]])->get();

            $konfigurimet = DB::table('para_konfigurimet')->where([['id_admin', '=', Helper::getIdAdmin()]])->get();

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],['para_llogaria_bankare.delete', '=', false]])
                ->get();

            return view('rezervimet.lista_rezervimenve', compact('hotelet', 'katet', 'vaktet', 'burimet', 'monedhat', 'statusRezervimi', 'shtetet', 'menyra_pageses', 'konfigurimet', 'llogaritebankare'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston te gjitha rezervimet datatable.
    public function merrRezervimet($startdata, $enddata, $hoteli, $statusi) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                Rezervimi::
                join('klientet', 'klientet.id', '=', 'rezervimet.id_klienti')
                ->join('users as punonjes', 'punonjes.id', '=', 'rezervimet.id_punonjesi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
                ->whereHas('dhomatERezervimit', function ($query) use($statusi) {
                    if ($statusi == 0) {
                        $query->where('id_statusi', '!=', $statusi);
                    } else {
                        $query->where('id_statusi', $statusi);
                    }
                })
                ->leftJoin('burime_rezervimi', 'burime_rezervimi.id', '=', 'rezervimet.id_burimi')
                ->leftJoin('faturat_dalese', 'faturat_dalese.id_rezervimi', '=', 'rezervimet.id')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->leftJoinSub(
                    DB::table('faturat_dalese_artikuj')
                        ->select(
                            'id_rezervimi',
                            DB::raw('CASE WHEN SUM(faturat_dalese_artikuj.total_artikull) IS NOT NULL THEN SUM(faturat_dalese_artikuj.total_artikull) ELSE 0 END  AS vlera_porosis'),
                        )
                        ->groupBy('id_rezervimi'),
                        'porosite', function ($join) {
                        $join->on('rezervimet.id', '=', 'porosite.id_rezervimi');
                    }
                )
                ->where([
                    !Helper::isAdmin() ? ['rezervimet.id_punonjesi','=', Auth::id()] : ['rezervimet.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervimet.created_at', '>=', Carbon::parse($startdata)->addHour(0)],
                    ['rezervimet.created_at', '<=', Carbon::parse($enddata)->addHour(23)],
                    ['rezervimet.id_hoteli', '=', $hoteli]
                ])
                ->select(
                    DB::raw('CASE WHEN SUM(faturat_dalse_transaksione.vlera) IS NOT NULL THEN SUM(faturat_dalse_transaksione.vlera) ELSE 0 END  AS vlerapaguar'),
                    'vlera_porosis',
                    'rezervimet.id',
                    'rezervimet.numri_rezervimit',
                    'klientet.emer as emri_klientit',
                    'klientet.mbiemer as mbiemri_klientit',
                    'klientet.email as email_klientit',
                    'klientet.telefon as telefon_klientit',
                    'klientet.nipti as nipti_klientit',
                    'punonjes.emer as emri_punonjesit',
                    'punonjes.mbiemer as mbiemri_punonjesit',
                    'burime_rezervimi.burimi',
                    'rezervimet.created_at',
                    'rezervimet.ora_mberritjes',
                    'rezervimet.ora_nisjes',
                    'rezervimet.shenime',
                    'para_monedhat.kodi',
                    'rezervimet.totali_me_tvsh'
                )
                ->groupBy(
                    'vlera_porosis',
                    'rezervimet.id',
                    'rezervimet.numri_rezervimit',
                    'klientet.emer',
                    'klientet.mbiemer',
                    'klientet.email',
                    'klientet.nipti',
                    'klientet.telefon',
                    'punonjes.emer',
                    'punonjes.mbiemer',
                    'burime_rezervimi.burimi',
                    'rezervimet.ora_mberritjes',
                    'rezervimet.ora_nisjes',
                    'rezervimet.created_at',
                    'rezervimet.shenime',
                    'para_monedhat.kodi',
                    'rezervimet.totali_me_tvsh'
                )
            )
            ->filterColumn('punonjesfilter', function($query, $keyword) {
                $query->where('punonjes.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('punonjes.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('punonjes', function($row) {
                return $row->emri_punonjesit.' '.$row->mbiemri_punonjesit;
            })
            ->filterColumn('klientfilter', function($query, $keyword) {
                $query->where('klientet.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('klientet.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('klienti', function($row) {
                $privilegje = '';
                $privilegje .=  ''.$row->emri_klientit.' '.$row->mbiemri_klientit.'';
                return $privilegje;
            })
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('shikorezervimin')) {
                    if ($row->dhomatERezervimit->count() == 1) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-success"
                                onclick="shikoRezervimin('.$row->id.', '.$row->dhomatERezervimit[0]->id.')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.shikorezervimin').'">
                                <i class="far fa-eye"></i>   
                            </a>
                        ';
                    } else {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-success"
                                onclick="zgjidhDhomenModal('. $row->id .')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.shikorezervimin').'">
                                <i class="far fa-eye"></i>   
                            </a>
                        ';
                    }
                }
                $privilegje .= '
                    <a href="javascript:;"
                        class="btn btn-sm"
                        style="background-color: #3abaf4; color: white;"
                        onclick="printoRezervimin('.$row->id.')"
                        data-toggle="tooltip"
                        data-original-title="'.__('perkthime.printorezervimin').'">
                        <i class="fa fa-print"></i>
                    </a>
                ';
                if ($perdorues->can('listofaturatrezervimit')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm"
                            style="background-color: #68aef9; color: white;"
                            onclick="shikoFaturatERezervimit('.$row->id.')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.shikofaturaterezervimit').'">
                            <i class="fa fa-list-alt"></i>
                        </a>
                    ';
                }
                return $privilegje;
            })
            ->addColumn('datakrijimit', function($row) {
                $privilegje = '';
                $privilegje .=  ''.date('Y-m-d h:m:s', strtotime($row->created_at)).'';
                return $privilegje;
            })
            ->addColumn('shumatotale', function($row) {
                $vlera_porosise = $row->vlera_porosis ? $row->vlera_porosis : 0;
                $shuma_totale = $row->totali_me_tvsh + $vlera_porosise;
                $privilegje = '';
                $privilegje .=  ''.number_format($shuma_totale, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('shumapaguar', function($row) {
                $privilegje = '';
                $x = 0;
                if ($row->vlerapaguar == '') {
                    $privilegje .=  ''.$x.' '.$row->kodi.'';
                } else {
                    $privilegje .= ''.number_format($row->vlerapaguar, 2).' '.$row->kodi.'';
                }
                return $privilegje;
            })
            ->addColumn('checkin', function($row) {
                $checkin = "3000-01-01";
                foreach ($row->dhomatERezervimit as $key => $value) {
                    if ($value->checkin < $checkin) {
                        $checkin = $value->checkin;
                    }
                }
                return $checkin;
            })
            ->addColumn('checkout', function($row) {
                $checkout = "2000-01-01";
                foreach ($row->dhomatERezervimit as $key => $value) {
                    if ($value->checkout > $checkout) {
                        $checkout = $value->checkout;
                    }
                }
                return $checkout;
            })
            ->addColumn('oramberritjesnisjes', function($row) {
                return $row->ora_mberritjes .' / '.$row->ora_nisjes;
            })
            ->addColumn('dhomat', function($row) {

                $dhomat = '<div class="row">';
                foreach ($row->dhomatERezervimit as $key => $value) {
                    $statusCollection = Helper::merrTekstinDheNgyrenEStatusitTeRezervimit($value);
                    $dhomat .= ' <div class="col-md-12 mt-1"> <span style="border-bottom: 4px solid '.$value->dhoma->ngjyra.'; font-weight: 600;">' .$value->dhoma->dhoma. '</span> <span style="border-radius: 3px; color: #fff; padding: 3px; background-color: '.$statusCollection['statusiDhomesNgjyre'].'">'.$statusCollection['statusiDhomesText'].'</span> </div> ';                    
                }
                $dhomat .= '</div>';
                return $dhomat;
            })
            ->addColumn('dhomaterezervimit', function($row){
                $dhomatERezervimit = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.dhomaevent').'</th><th>'.__('perkthime.kategoriaartikulltable').'</th><th>'.__('perkthime.checkinlabel').'</th><th>'.__('perkthime.checkoutlabel').'</th><th>'.__('perkthime.nrditeve').'</th><th>'.__('perkthime.statusireservimit').'</th><th>'.__('perkthime.cmimiidhomesmodal').'</th><th>'.__('perkthime.zbritjadhomes').'</th><th class="roundet-colona-fundit">'.__('perkthime.vleratotal').'</th></thead><body style="margin-right: 20px;">';
                foreach ($row->dhomatERezervimit as $dhomeRezervimi) {
                    $statusCollection = Helper::merrTekstinDheNgyrenEStatusitTeRezervimit($dhomeRezervimi);
                    $dhomatERezervimit.= '<tr><td style="border-left: 5px solid '.$dhomeRezervimi->dhoma->ngjyra.'">'.$dhomeRezervimi->dhoma->dhoma.'</td><td>'.$dhomeRezervimi->dhoma->kategoria->kategoria.'</td><td>'.$dhomeRezervimi->checkin.'</td><td>'.$dhomeRezervimi->checkout.'</td><td>'.$dhomeRezervimi->netet.'</td><td><span style="border-radius: 3px; color: #fff; padding: 3px; background-color: '.$statusCollection['statusiDhomesNgjyre'].'">'.$statusCollection['statusiDhomesText'].'</span></td><td>'.number_format($dhomeRezervimi->cmimi_dhomes, 2).'</td><td>'.number_format($dhomeRezervimi->vlera_zbritjes, 2).'</td><td>'.number_format($dhomeRezervimi->vlera_me_tvsh, 2).'</td></tr>';
                }
                $dhomatERezervimit.= '</body></table>';
                return $dhomatERezervimit;
            })
            ->rawColumns(['action', 'punonjes', 'klienti', 'shumatotale', 'shumapaguar', 'datakrijimit', 'checkin', 'checkout', 'oramberritjesnisjes', 'dhomat', 'dhomaterezervimit'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }
}

