<?php

namespace App\Http\Controllers\Rezervimet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Rezervimi\RezervimeDhoma;
use App\Helper\Helper;
use Exception;

class RezervimDhoma extends Controller
{

    // Konfirmojme statusin e rezervimit.
    public function konfirmoStatusinRezervimit(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "tipi_perditesimit" => 'required'
        ]);

        try {

            DB::beginTransaction();

            if ($request->tipi_perditesimit == 'vetemdhome') {
                $dhomatRezervimi = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_rezervimi_dhome)
                ->first();
                if ($dhomatRezervimi->id_statusi == 6 || $dhomatRezervimi->id_statusi == 4 || $dhomatRezervimi->id_statusi == 3) {
                    DB::table('rezervime_dhoma')
                    ->where('id', $request->id_rezervimi_dhome)
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_statusi' => 1,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            } else if($request->tipi_perditesimit == 'tegjithadhomat') {
                $dhomatRezervime = DB::table('rezervime_dhoma')
                ->leftJoin('faturat_dalese_artikuj', 'faturat_dalese_artikuj.id_rezervimi_dhome', '=', 'rezervime_dhoma.id')
                ->where('rezervime_dhoma.id_admin', '=', Helper::getIdAdmin())
                ->where('rezervime_dhoma.id_rezervimi', '=', $request->id_rezervimi)
                ->select(
                    'rezervime_dhoma.id_statusi',
                    'rezervime_dhoma.id',
                    DB::raw('count(faturat_dalese_artikuj.id) as numri_porosive')
                )
                ->groupBy(
                    'rezervime_dhoma.id_statusi',
                    'rezervime_dhoma.id'
                )
                ->get();

                foreach ($dhomatRezervime as $key => $dhomatRezervimi) {
                    if (($dhomatRezervimi->id_statusi == 6 || $dhomatRezervimi->id_statusi == 4  || $dhomatRezervimi->id_statusi == 3) && $dhomatRezervimi->numri_porosive == 0) {
                        DB::table('rezervime_dhoma')
                        ->where('id', $dhomatRezervimi->id)
                        ->where('id_admin', '=', Helper::getIdAdmin())
                        ->update([
                            'id_statusi' => 1,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }

            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.sukseskonfirmrezer'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Checkin statusin e rezervimit.
    public function checkinStatusinRezervimit(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "tipi_perditesimit" => 'required'
        ]);

        try {

            DB::beginTransaction();

            if ($request->tipi_perditesimit == 'vetemdhome') {
                $dhomatRezervimi = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_rezervimi_dhome)
                ->first();
                if ($dhomatRezervimi->id_statusi == 1 || $dhomatRezervimi->id_statusi == 2 || $dhomatRezervimi->id_statusi == 5) {
                    DB::table('rezervime_dhoma')
                    ->where('id', $request->id_rezervimi_dhome)
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_statusi' => 4,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            } else if($request->tipi_perditesimit == 'tegjithadhomat') {
                $dhomatRezervime = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_rezervimi', '=', $request->id_rezervimi)
                ->get();

                foreach ($dhomatRezervime as $key => $data) {
                    if ($data->id_statusi == 1 || $data->id_statusi == 2 || $data->id_statusi == 5) {
                        DB::table('rezervime_dhoma')
                        ->where('id', $data->id)
                        ->where('id_admin', '=', Helper::getIdAdmin())
                        ->update([
                            'id_statusi' => 4,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }

            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksescheckinrezer'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Anullo statusin e rezervimit.
    public function anulloStatusinRezervimit(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "tipi_perditesimit" => 'required'
        ]);

        try {

            DB::beginTransaction();

            if ($request->tipi_perditesimit == 'vetemdhome') {
                $dhomatRezervimi = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_rezervimi_dhome)
                ->first();
                if ($dhomatRezervimi->id_statusi == 1 || $dhomatRezervimi->id_statusi == 6) {
                    DB::table('rezervime_dhoma')
                    ->where('id', $request->id_rezervimi_dhome)
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_statusi' => 3,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            } else if($request->tipi_perditesimit == 'tegjithadhomat') {
                $dhomatRezervime = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_rezervimi', '=', $request->id_rezervimi)
                ->get();

                foreach ($dhomatRezervime as $key => $dhomatRezervimi) {
                    if ($dhomatRezervimi->id_statusi == 1 || $dhomatRezervimi->id_statusi == 6) {
                        DB::table('rezervime_dhoma')
                        ->where('id', $dhomatRezervimi->id)
                        ->where('id_admin', '=', Helper::getIdAdmin())
                        ->update([
                            'id_statusi' => 3,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }

            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesanullimrezer'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Kalon ne gjendjen ikur pa paguar statusin e rezervimit.
    public function ikurPaPaguarStatusRezervim(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "tipi_perditesimit" => 'required'
        ]);

        try {

            DB::beginTransaction();

            if ($request->tipi_perditesimit == 'vetemdhome') {
                $dhomatRezervimi = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_rezervimi_dhome)
                ->first();
                if ($dhomatRezervimi->id_statusi == 4) {
                    DB::table('rezervime_dhoma')
                    ->where('id', $request->id_rezervimi_dhome)
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_statusi' => 2,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            } else if($request->tipi_perditesimit == 'tegjithadhomat') {
                $dhomatRezervime = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_rezervimi', '=', $request->id_rezervimi)
                ->get();

                foreach ($dhomatRezervime as $key => $dhomatRezervimi) {
                    if ($dhomatRezervimi->id_statusi == 4) {
                        DB::table('rezervime_dhoma')
                        ->where('id', $dhomatRezervimi->id)
                        ->where('id_admin', '=', Helper::getIdAdmin())
                        ->update([
                            'id_statusi' => 2,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }

            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesstatusiidhomesmrezer'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Kalon ne pritje statusin e rezervimit.
    public function nePritjeStatusRezervim(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "tipi_perditesimit" => 'required'
        ]);

        try {

            DB::beginTransaction();

            if ($request->tipi_perditesimit == 'vetemdhome') {
                $dhomatRezervimi = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', '=', $request->id_rezervimi_dhome)
                ->first();
                if ($dhomatRezervimi->id_statusi == 1 || $dhomatRezervimi->id_statusi == 3) {
                    DB::table('rezervime_dhoma')
                    ->where('id', $request->id_rezervimi_dhome)
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_statusi' => 6,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            } else if($request->tipi_perditesimit == 'tegjithadhomat') {
                $dhomatRezervime = DB::table('rezervime_dhoma')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_rezervimi', '=', $request->id_rezervimi)
                ->get();

                foreach ($dhomatRezervime as $key => $dhomatRezervimi) {
                    if ($dhomatRezervimi->id_statusi == 1  || $dhomatRezervimi->id_statusi == 3) {
                        DB::table('rezervime_dhoma')
                        ->where('id', $dhomatRezervimi->id)
                        ->where('id_admin', '=', Helper::getIdAdmin())
                        ->update([
                            'id_statusi' => 6,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }

            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesstatusiidhomesklnepritje'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Checkout statusin e rezervimit.
    public function checkoutStatusinRezervimit(Request $request) {

        $request->validate([
            "id_rezervimi" => 'required|integer',
            "tipi_perditesimit" => 'required'
        ]);

        try {

            DB::beginTransaction();

            if ($request->tipi_perditesimit == 'vetemdhome') {
                $dhomatRezervimi = DB::table('rezervime_dhoma')
                ->leftJoin('rezervim_fature_dhome', 'rezervime_dhoma.id', '=', 'rezervim_fature_dhome.id_rezervimi_dhome')
                ->leftJoin('faturat_dalese', 'faturat_dalese.id', '=', 'rezervim_fature_dhome.id_fature')
                ->where('rezervime_dhoma.id_admin', '=', Helper::getIdAdmin())
                ->where('rezervime_dhoma.id', '=', $request->id_rezervimi_dhome)
                ->select(
                    'rezervime_dhoma.id_dhoma',
                    'faturat_dalese.id_gjendje as id_gjendje_fature',
                    'rezervim_fature_dhome.id as id_rezervim_fature_dhome',
                    'rezervime_dhoma.id_statusi'
                )
                ->first();

                $porositeRezervimi = DB::table('faturat_dalese_artikuj')
                ->leftJoin('rezervim_fature_dhome', 'faturat_dalese_artikuj.id', '=', 'rezervim_fature_dhome.id_rezervimi_porosi')
                ->leftJoin('faturat_dalese', 'faturat_dalese.id', '=', 'rezervim_fature_dhome.id_fature')
                ->where('faturat_dalese_artikuj.id_admin', '=', Helper::getIdAdmin())
                ->where('faturat_dalese_artikuj.id_rezervimi_dhome', '=', $request->id_rezervimi_dhome)
                ->select(
                    'rezervim_fature_dhome.id as id_rezervim_fature_dhome',
                    'faturat_dalese.id_gjendje as id_gjendje_fature',
                )
                ->get();
                $kaPorosiPaFature = false;
                foreach ($porositeRezervimi as $key => $data) {
                    if (!$data->id_rezervim_fature_dhome || $data->id_gjendje_fature == 4) {
                        $kaPorosiPaFature = true;
                    }
                }

                if ($dhomatRezervimi->id_statusi == 4 && $dhomatRezervimi->id_rezervim_fature_dhome && $dhomatRezervimi->id_gjendje_fature != 4 && !$kaPorosiPaFature) {
                    DB::table('rezervime_dhoma')
                    ->where('id', $request->id_rezervimi_dhome)
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->update([
                        'id_statusi' => 5,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);

                    DB::table('dhomat')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->where('id', $dhomatRezervimi->id_dhoma)
                    ->update([
                        'id_gjendje' => 2,
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);
                }
            } else if($request->tipi_perditesimit == 'tegjithadhomat') {
                $dhomatRezervime = DB::table('rezervime_dhoma')
                ->leftJoin('rezervim_fature_dhome', 'rezervime_dhoma.id', '=', 'rezervim_fature_dhome.id_rezervimi_dhome')
                ->where('rezervime_dhoma.id_admin', '=', Helper::getIdAdmin())
                ->where('rezervime_dhoma.id_rezervimi', '=', $request->id_rezervimi)
                ->select(
                    'rezervime_dhoma.id',
                    'rezervime_dhoma.id_statusi',
                    'rezervime_dhoma.id_dhoma',
                    'rezervim_fature_dhome.id as id_rezervim_fature_dhome'
                )
                ->get();

                foreach ($dhomatRezervime as $key => $dhoma) {
                    if ($dhoma->id_statusi == 4 && $dhoma->id_rezervim_fature_dhome) {
                        $porositeRezervimi = DB::table('faturat_dalese_artikuj')
                        ->leftJoin('rezervim_fature_dhome', 'faturat_dalese_artikuj.id', '=', 'rezervim_fature_dhome.id_rezervimi_porosi')
                        ->where('faturat_dalese_artikuj.id_admin', '=', Helper::getIdAdmin())
                        ->where('faturat_dalese_artikuj.id_rezervimi_dhome', '=', $dhoma->id)
                        ->select(
                            'rezervim_fature_dhome.id as id_rezervim_fature_dhome'
                        )
                        ->get();
                        $kaPorosiPaFature = false;
                        foreach ($porositeRezervimi as $key => $porosia) {
                            if (!$porosia->id_rezervim_fature_dhome) {
                                $kaPorosiPaFature = true;
                            }
                        }
                        if (!$kaPorosiPaFature) {
                            DB::table('rezervime_dhoma')
                            ->where('id', $dhoma->id)
                            ->where('id_admin', '=', Helper::getIdAdmin())
                            ->update([
                                'id_statusi' => 5,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);

                            DB::table('dhomat')
                            ->where('id_admin', '=', Helper::getIdAdmin())
                            ->where('id', $dhoma->id_dhoma)
                            ->update([
                                'id_gjendje' => 2,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                        }
                    }
                }
            }

            DB::table('rezervimet')
            ->where('id', $request->id_rezervimi)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksescheckoutrezer'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Marrim dhomat me id e nje rezervimi.
    public function merrDhomatERezervimit($idRezervimi) {
        
        try {

            return RezervimeDhoma::join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
            ->join('kategori_dhomash', 'dhomat.id_kategorie', 'kategori_dhomash.id')
            ->join('status_rezervimi', 'status_rezervimi.id', '=', 'rezervime_dhoma.id_statusi')
            ->where([
                ['rezervime_dhoma.id_rezervimi', '=', $idRezervimi],
                ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()]
            ])
            ->select(
                'rezervime_dhoma.id',
                'dhomat.dhoma',
                'kategori_dhomash.kategoria',
                'status_rezervimi.statusi'
            )
            ->get();

        } catch(Exception $e) {
            return [];
        }
    }

}
