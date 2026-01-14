<?php

namespace App\Http\Controllers\Klientet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\SherbimiFiskal\Faturat;
use App\Helper\Helper;
use App\Models\Klienti\FatureDalese;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Exception;
use DataTables;

class FaturatFiskale extends Controller
{

    // Rikthen nje view per te listuar te gjitha faturat fiskale.
    public function listoFaturat() {

        try {

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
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

            return view('klientet.faturat_fiskale', compact('konfigurimet', 'llogaritebankare', 'dyqanet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston te gjitha faturat fisale datatable.
    public function merrFaturatFiskale($iddyqani, $startdata, $enddata) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                FatureDalese::
                leftJoin('klientet', 'klientet.id', '=', 'faturat_dalese.id_klienti')
                ->leftJoin('users as punonjes', 'punonjes.id', '=', 'faturat_dalese.id_punonjesi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_dalese.id_tip_pagese')
                ->select('faturat_dalese.id','faturat_dalese.numer_fiskal','faturat_dalese.iic','faturat_dalese.fic','faturat_dalese.eic','faturat_dalese.status_fiskal','faturat_dalese.status_mesazh','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.nentotal_patvsh', 'faturat_dalese.nentotal', 'klientet.emer as emerklienti', 'klientet.mbiemer as mbiemerklienti', 'klientet.nipti as niptiklientit', 'punonjes.emer as emerpunonjes', 'punonjes.mbiemer as mbimerpunonjes', 'para_monedhat.kodi', 'para_tip_pagese.tipi_pageses')
                ->where([
                    !Helper::isAdmin() ? ['faturat_dalese.id_punonjesi','=', Auth::id()] : ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_dyqani', '=', $iddyqani],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    ['faturat_dalese.eshte_fiskale', '=', true],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id_rezervimi', '=', null]
                ])
            )
            ->filterColumn('punonjesfilter', function($query, $keyword) {
                $query->where('punonjes.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('punonjes.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('punonjes', function($row) {
                return $row->emerpunonjes.' '.$row->mbimerpunonjes;
            })
            ->filterColumn('klientfilter', function($query, $keyword) {
                $query->where('klientet.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('klientet.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if($perdorues->can('listofaturatdalese')) {
                    $privilegje .= '
                        <a href="/klientet/shikofaturen/'. $row->id .' "
                            class="btn btn-sm btn-success"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltshikofaturen').'">
                            <i class="far fa-eye"></i>
                        </a>
                    ';
                }
                if($perdorues->can('listofaturatdalese')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-info"
                            onclick="printoFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltprintofaturen').'">
                            <i class="fa fa-print"></i>
                        </a>
                    ';
                }

                if($row->status_fiskal == 'error') {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-warning"
                            onclick="ridergoPerFiskalizim('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltridergoperfiskalizim').'">
                            <i class="fa fa-reply"></i>
                        </a>
                    ';
                }

                return $privilegje;
            })
            ->addColumn('klienti', function($row) {
                $privilegje = '';
                $privilegje .=  ''.$row->emerklienti.' '.$row->mbiemerklienti.'';
                return $privilegje;
            })
            ->addColumn('datafatures', function($row) {
                $privilegje = '';
                $privilegje .=  ''.date('Y-m-d h:m:s', strtotime($row->created_at)).'';
                return $privilegje;
            })
            ->addColumn('llojipageses', function($row) {
                $privilegje = '';
                
                $privilegje .=  ''.$row->tipi_pageses == "CASH" ? __('perkthime.meparanedore') : __('perkthime.paparanedore').'';
                return $privilegje;
            })
            ->addColumn('totalimetvsh', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->nentotal, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('totalipatvsh', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->nentotal_patvsh, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('totalitvsh', function($row) {
                $privilegje = '';
                $totaliTvsh = (float)$row->nentotal - (float)$row->nentotal_patvsh;
                $privilegje .= ''.number_format($totaliTvsh, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('starusifiskalizimit', function($row) {
                if($row->status_fiskal == 'fiscalized') {
                    return '<span class="statusfature2">'.__('perkthime.fiskalizuarstatus').'</span>';
                } elseif($row->status_fiskal == 'error'){
                    return '
                    <span
                        class="statusfature1"
                        id="mesazhigabimitid'.$row->id.'"
                        onclick="hapMesazhin('.$row->id.')"
                        data-toggle="popover"
                        data-trigger="hover"
                        data-original-title="'.__('perkthime.mesazhigabimitfiskal').'"
                        data-html="true"
                        data-container="body"
                        data-content="'.$row->status_mesazh.'"
                    >'.__('perkthime.pafiskalizuarstatus').'</span>';
                }
            })
            ->addColumn('tabeleArtikujt', function($row){
                $nrTable = 0;
                $artikujt = $row->artikujtEFatures()->with('artikulli')->get();
                $tabeleArtikujtHtml = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.tabelanumer').'</th><th>'.__('perkthime.artikulli').'</th><th>'.__('perkthime.sasiart').'</th><th>'.__('perkthime.cmimipatvshftr').'</th><th>'.__('perkthime.cmimiftr').'</th><th>'.__('perkthime.zbritjaftr').'</th><th>'.__('perkthime.totalipatvshtable').'</th><th class="roundet-colona-fundit">'.__('perkthime.totalitable').'</th></thead>';
                foreach ($artikujt as $artikulli) {
                    $nrTable ++;
                    $tabeleArtikujtHtml.= '<tr><td>'.$nrTable.'</td><td>'.$artikulli->artikulli->artikulli.'</td><td>'.$artikulli->sasia.' '. $artikulli->artikulli->njesiaMateseShitje->simboli.'</td><td>'.number_format($artikulli->cmimi_patvsh, 2).'</td><td>'.number_format($artikulli->cmimi, 2).'</td><td>'.number_format($artikulli->zbritje, 2).'</td><td>'.number_format($artikulli->total_artikull_patvsh, 2).'</td><td>'.number_format($artikulli->total_artikull, 2).'</td></tr>';
                }
                $tabeleArtikujtHtml.= '</table>';
                return $tabeleArtikujtHtml;
            })
            ->rawColumns(['action', 'punonjes', 'klienti', 'datafatures', 'llojipageses', 'totalimetvsh', 'totalipatvsh', 'totalitvsh', 'starusifiskalizimit', 'tabeleArtikujt'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Funksion per te anulluar faturen.
    function ridergoFaturenPerFiskalizim(Request $request) {

        $request->validate([
            'id_fature' => 'required|integer'
        ]);

        try {

            $user = User::find(Helper::getIdAdmin());
            $fatura = FatureDalese::find($request->id_fature);
            $faturaFiskale = Faturat::organizoTeDhenatPerRidergim($fatura, $request->klienti);

            $response = Http::withToken($user->fiskal_token)->post($user->fiskal_url.'/invoices/generateinvoice', $faturaFiskale);
            $faturaFiskale = $response->json();
            $statusMesazh = "";
            if ($faturaFiskale['response']['status'] == 'error') {
                if (isset($faturaFiskale['response']['result']['cisError']['faultString'])) {
                    $statusMesazh = $faturaFiskale['response']['result']['cisError']['faultString'];
                }
            }

            DB::table('faturat_dalese')
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->where('id', '=', $request->id_fature)
            ->update([
                'fic' => isset($faturaFiskale['response']['fic']) ? $faturaFiskale['response']['fic'] : null,
                'status_fiskal' => isset($faturaFiskale['response']['status']) ? $faturaFiskale['response']['status'] : null,
                'status_mesazh' => $statusMesazh ? $statusMesazh : "",
                'id_klienti' => $request->klienti
            ]);
            
            if ($faturaFiskale['response']['status'] == 'error') {
                return back()->with('faturanukufiskalizua', $statusMesazh);
            } else {
                return back()->with('faturaufiskalizua', $request->id_fature);
            }

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}
