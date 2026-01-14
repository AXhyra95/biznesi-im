<?php

namespace App\Http\Controllers\Rezervimet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use App\Models\Klienti\FatureDalese;
use Exception;
use DataTables;

class PorosiBanaku extends Controller
{

    // Hapim view per te shtuar porosi rezervimi nga banaku.
    public function krijoPorosiRezervimi() {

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

            $monedha = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $gjendja = DB::table('faturat_gjendje')
                ->where('delete', '=', false)
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            
            $kategorite = DB::table('artikujt_kategori')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('rezervimet.porosi_banaku', compact('kategorite', 'dyqanet', 'monedha', 'gjendja', 'menyra_pageses'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr klientet duke i filtruar sipas emrit.
    public function filtroDhomatRezervuara($iddyqani) {

        try {

            return DataTables::of(
                DB::table('rezervime_dhoma')
                ->join('rezervimet', 'rezervime_dhoma.id_rezervimi', 'rezervimet.id')
                ->join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
                ->join('kategori_dhomash', 'kategori_dhomash.id', '=', 'dhomat.id_kategorie')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
                ->select(
                    'rezervime_dhoma.id',
                    'rezervimet.id as id_rezervimi',
                    'dhomat.dhoma',
                    'kategori_dhomash.kategoria',
                    'rezervime_dhoma.emri_klientit_dhome',
                    'rezervime_dhoma.mbiemri_klientit_dhome',
                    'para_monedhat.kodi',
                    'rezervimet.numri_rezervimit',
                    'rezervimet.kursi_kembimit_rezervimit'
                )
                ->where([
                    ['rezervime_dhoma.id_hoteli', '=', $iddyqani],
                    ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervime_dhoma.id_statusi', '=', 4],
                ])
                ->orderBy('rezervime_dhoma.created_at', 'DESC')
            )
            ->filterColumn('klientfilter', function($query, $keyword) {
                $query->where('rezervime_dhoma.emri_klientit_dhome', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('rezervime_dhoma.mbiemri_klientit_dhome', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('klienti', function($row) {
                $privilegje = '';
                $privilegje .=  ''.$row->emri_klientit_dhome.' '.$row->mbiemri_klientit_dhome.'';
                return $privilegje;
            })
            ->rawColumns(['klienti'])
            ->toJson();

        } catch (Exception $err) {
            return [];
        } 

    }

    // Shto porosi rezervimit.
    public function shtoPorosiRezervimi(Request $request) {

        $request->validate([
            "id_dyqani" => 'required|integer',
            "id_rezervimi" => 'required|integer',
            "id_rezervimi_dhome" => 'required|integer',
            "id_artikulli.*" => 'required|integer|min:1',
            "sasia.*" => 'required|min:1',
            "cmimi.*" => 'required|min:1',
            "zbritje.*" => 'required|min:1',
            "total_artikull.*" => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();

            foreach ($request->id_artikulli as $key => $value) {
                DB::table('faturat_dalese_artikuj')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_punonjesi' => Auth::id(),
                    'id_dyqani' => $request->id_dyqani,
                    'id_rezervimi' => $request->id_rezervimi,
                    'id_rezervimi_dhome' => $request->id_rezervimi_dhome,
                    'id_artikulli' => $request->id_artikulli[$key],
                    'cmimi' => $request->cmimi[$key],
                    'cmimi_patvsh' => $request->cmimi_patvsh[$key],
                    'sasia' => $request->sasia[$key],
                    'sasia_konvertuese' => $request->sasia[$key],
                    'zbritje' => $request->zbritje[$key],
                    'total_artikull' => $request->total_artikull[$key],
                    'total_artikull_patvsh' => $request->total_artikull_patvsh[$key]
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesporosirezervimitshtim'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}
