<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot() {
        view()->composer('*',function($view) {
            $idAdmin = Auth::id();
            if ($idAdmin && Auth::user()->roles()->pluck('name')[0] != 'admin' && Auth::user()->roles()->pluck('name')[0] != 'superadmin') {
                $idAdmin = Auth::user()->id_admin;
            }

            $view->with('konfigurimet', DB::table('para_konfigurimet')->where('id_admin', '=', $idAdmin)->get());
            $view->with('eventet', 
                DB::table('evente_kalendari')
                ->leftJoin('klientet', 'klientet.id', 'evente_kalendari.id_klienti')
                ->leftJoin('furnitoret', 'furnitoret.id', '=', 'evente_kalendari.id_furnitor')
                ->where([
                    ['evente_kalendari.id_admin', '=', $idAdmin],
                    ['evente_kalendari.data_mbarimit', '>', Carbon::now()->format('Y-m-d')],
                    ['evente_kalendari.data_fillimit', '<=', Carbon::now()->format('Y-m-d')],
                    ['evente_kalendari.delete', '=', false]
                ])
                ->select('evente_kalendari.*', 'klientet.emer as emriklientit', 'klientet.mbiemer as mbiemriklientit','furnitoret.emer as emrifurnitorit', 'furnitoret.mbiemer as mbiemrifurnitorit')
                ->get()
            );
        });

        Blade::directive('formatoNumrin', function ($shuma) {
            return "<?php echo number_format($shuma, 2); ?>";
        });
    }
}
