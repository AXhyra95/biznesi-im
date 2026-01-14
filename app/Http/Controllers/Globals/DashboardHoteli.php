<?php

namespace App\Http\Controllers\Globals;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use DataTables;
use Exception;
use Carbon\Carbon;

class DashboardHoteli extends Controller
{

    // Marrim te gjitha veprimet e rezervimeve.
    public function merrTegjithaVeprimetERezervimeve($iddyqani) {

        try {

           return DB::table('rezervime_dhoma')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['id_punonjesi','=', Auth::id()] : ['id_admin', '=', Helper::getIdAdmin()],
                    ['id_hoteli', '=', $iddyqani],
                    ['created_at', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['created_at', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)]
                ])
                ->orWhere([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['id_punonjesi','=', Auth::id()] : ['id_admin', '=', Helper::getIdAdmin()],
                    ['id_hoteli', '=', $iddyqani],
                    ['updated_at', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['updated_at', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)]
                ])
                ->select(
                    'id_hoteli',
                    DB::raw('SUM(case when id_statusi = 1 then 1 else 0 end) as te_konfirmuara'),
                    DB::raw('SUM(case when id_statusi = 4 then 1 else 0 end) as check_in'),
                    DB::raw('SUM(case when id_statusi = 5 then 1 else 0 end) as check_out'),
                    DB::raw('SUM(case when id_statusi = 6 then 1 else 0 end) as ne_pritje')
                )
                ->groupBy(
                    'id_hoteli'
                )
                ->get();

        } catch(Exception $e) {
            return [];
        }
    }

    // Marrim nr e rezervimeve sepas burumit.
    public function merrNumrinRezervimeveSipasBurimit($iddyqani) {

        try {

           return DB::table('rezervimet')
                ->join('burime_rezervimi', 'burime_rezervimi.id', '=', 'rezervimet.id_burimi')
                ->where([
                    ['rezervimet.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['rezervimet.id_punonjesi','=', Auth::id()] : ['rezervimet.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervimet.id_hoteli', '=', $iddyqani],
                    ['rezervimet.created_at', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['rezervimet.created_at', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)]
                ])
                ->select(
                    'rezervimet.id_burimi',
                    'burime_rezervimi.burimi',
                    DB::raw('COUNT(*) AS nr_rezervimeve')
                )
                ->groupBy(
                    'rezervimet.id_burimi',
                    'burime_rezervimi.burimi'
                )
                ->get();

        } catch(Exception $e) {
            return [];
        }
    }

    // Marrim numrin e dhomave te zena te grupuara sipas kateve.
    public function merrDhomatEZenaSipasKateve($iddyqani) {

        try {

            return DB::table('dhomat')
                ->join('katet', 'katet.id', '=', 'dhomat.id_kati')
                ->leftJoinSub(
                    DB::table('rezervime_dhoma')
                        ->where('id_statusi', '=', 4)
                        ->select('id_dhoma', DB::raw('COUNT(*) AS nr_rezervimeve'))
                        ->groupBy('id_dhoma'), 
                    'rezervimeDhoma', function ($join) {
                        $join->on('dhomat.id', '=', 'rezervimeDhoma.id_dhoma');
                    }
                )
                ->where([
                    ['dhomat.id_admin', '=', Helper::getIdAdmin()],
                    ['dhomat.delete', '=', false],
                    ['katet.id_dyqani', '=', $iddyqani],
                    ['katet.delete', '=', false],
                ])
                ->select(
                    'katet.kati',
                    DB::raw('COUNT(*) AS nr_dhomave'),
                    DB::raw('SUM(case when nr_rezervimeve IS NOT NULL then 1 else 0 end) as nr_dhomave_te_zena')
                )
                ->groupBy(
                    'katet.kati'
                )
                ->orderBy('dhomat.created_at', 'asc')
                ->get();

        } catch(Exception $e) {
            return [];
        }
    }

    // Marrim checkin-et dhe checkout-et per ti listuar ne tabele.
    public function merrCheckinCheckout($iddyqani) {

        try {

            $checkinList = DB::table('rezervime_dhoma')
                ->join('rezervimet', 'rezervimet.id', '=', 'rezervime_dhoma.id_rezervimi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
                ->where([
                    ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['rezervime_dhoma.id_punonjesi','=', Auth::id()] : ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervime_dhoma.id_hoteli', '=', $iddyqani],
                    ['rezervime_dhoma.id_statusi', '=', 4],
                    ['rezervime_dhoma.created_at', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['rezervime_dhoma.created_at', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)]
                ])
                ->orWhere([
                    ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['rezervime_dhoma.id_punonjesi','=', Auth::id()] : ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervime_dhoma.id_hoteli', '=', $iddyqani],
                    ['rezervime_dhoma.id_statusi', '=', 4],
                    ['rezervime_dhoma.updated_at', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['rezervime_dhoma.updated_at', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)]
                ])
                ->select(
                    'rezervimet.numri_rezervimit',
                    'rezervime_dhoma.checkin',
                    'rezervime_dhoma.emri_klientit_dhome',
                    'rezervime_dhoma.mbiemri_klientit_dhome',
                    'rezervime_dhoma.vlera_me_tvsh',
                    'para_monedhat.kodi'
                )
                ->get();

            $checkoutList = DB::table('rezervime_dhoma')
                ->join('rezervimet', 'rezervimet.id', '=', 'rezervime_dhoma.id_rezervimi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
                ->where([
                    ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['rezervime_dhoma.id_punonjesi','=', Auth::id()] : ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervime_dhoma.id_hoteli', '=', $iddyqani],
                    ['rezervime_dhoma.id_statusi', '=', 5],
                    ['rezervime_dhoma.updated_at', '>=', Carbon::parse(date('Y-m-d'))->addHour(0)],
                    ['rezervime_dhoma.updated_at', '<=', Carbon::parse(date('Y-m-d'))->addHour(24)]
                ])
                ->select(
                    'rezervimet.numri_rezervimit',
                    'rezervime_dhoma.checkout',
                    'rezervime_dhoma.emri_klientit_dhome',
                    'rezervime_dhoma.mbiemri_klientit_dhome',
                    'rezervime_dhoma.vlera_me_tvsh',
                    'para_monedhat.kodi'
                )
                ->get();

            $checkInPerTuBereList = DB::table('rezervime_dhoma')
                ->join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
                ->join('katet', 'katet.id', '=', 'dhomat.id_kati')
                ->join('rezervimet', 'rezervimet.id', '=', 'rezervime_dhoma.id_rezervimi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
                ->where([
                    ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['rezervime_dhoma.id_punonjesi','=', Auth::id()] : ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervime_dhoma.id_hoteli', '=', $iddyqani],
                    ['rezervime_dhoma.id_statusi', '=', 1],
                    ['rezervime_dhoma.checkin', '<=', date('Y-m-d')],
                ])
                ->select(
                    'dhomat.dhoma',
                    'katet.kati',
                    'rezervimet.numri_rezervimit',
                    'rezervime_dhoma.checkin',
                    'rezervime_dhoma.emri_klientit_dhome',
                    'rezervime_dhoma.mbiemri_klientit_dhome',
                    'rezervime_dhoma.vlera_me_tvsh',
                    'para_monedhat.kodi'
                )
                ->orderBy('rezervime_dhoma.checkin', 'asc')
                ->get();

            $checkOutPerTuBereList = DB::table('rezervime_dhoma')
                ->join('dhomat', 'dhomat.id', '=', 'rezervime_dhoma.id_dhoma')
                ->join('katet', 'katet.id', '=', 'dhomat.id_kati')
                ->join('rezervimet', 'rezervimet.id', '=', 'rezervime_dhoma.id_rezervimi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'rezervimet.id_monedha')
                ->where([
                    ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    !Helper::isAdmin() ? ['rezervime_dhoma.id_punonjesi','=', Auth::id()] : ['rezervime_dhoma.id_admin', '=', Helper::getIdAdmin()],
                    ['rezervime_dhoma.id_hoteli', '=', $iddyqani],
                    ['rezervime_dhoma.id_statusi', '=', 4],
                    ['rezervime_dhoma.checkout', '<=', date('Y-m-d')],
                ])
                ->select(
                    'dhomat.dhoma',
                    'katet.kati',
                    'rezervimet.numri_rezervimit',
                    'rezervime_dhoma.checkout',
                    'rezervime_dhoma.emri_klientit_dhome',
                    'rezervime_dhoma.mbiemri_klientit_dhome',
                    'rezervime_dhoma.vlera_me_tvsh',
                    'para_monedhat.kodi'
                )
                 ->orderBy('rezervime_dhoma.checkout', 'asc')
                ->get();

            return response()->json([
                'checkinList' => $checkinList,
                'checkoutList' => $checkoutList,
                'checkInPerTuBereList' => $checkInPerTuBereList,
                'checkOutPerTuBereList' => $checkOutPerTuBereList
            ]);

        } catch(Exception $e) {
            return null;
        }
    }

}