<?php

use Illuminate\Support\Facades\Route;

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::middleware(['auth:web', 'is_active'])->group(function () {

    // Kur user nuk eshte aktiv.
    Route::get('/userjoaktiv', 'App\Http\Controllers\Globals\Dashboard@userJoAktiv')->name('userjoaktiv')->withoutMiddleware('is_active');
    // Kor ka skaduar vlefshmeria.
    Route::get('/vlefshmeriaskaduar', 'App\Http\Controllers\Globals\Dashboard@vlefshmeriaSkaduar')->name('vlefshmeriaskaduar')->withoutMiddleware('is_active');
    // Dashboard.
    Route::get('/', 'App\Http\Controllers\Globals\Dashboard@dashboard')->name('dashboard');
    Route::get('/home', 'App\Http\Controllers\Globals\Dashboard@dashboard')->name('dashboardhome');
    Route::get('/dashboard/merrfatura/{iddyqani}', 'App\Http\Controllers\Globals\Dashboard@merrFaturat')->name('dashboardmerrfatura');
    Route::get('/dashboard/merrartikujtmeteshitur/{iddyqani}', 'App\Http\Controllers\Globals\Dashboard@merrArtikujtMeTeShitur')->name('merrartikujtmeteshitur');
    Route::get('/dashboard/merrgrafikunshitjeve/{iddyqani}', 'App\Http\Controllers\Globals\Dashboard@merrGrafikunShitjeve')->name('merrgrafikunshitjeve');
    Route::get('/dashboard/merrgrafikunblerjeve/{iddyqani}', 'App\Http\Controllers\Globals\Dashboard@merrGrafikunBlerjeve')->name('merrgrafikunblerjeve');
    Route::get('/dashboard/merrtegjithatotalet/{iddyqani}', 'App\Http\Controllers\Globals\Dashboard@merrTeGjithaTotalet')->name('merrtegjithatotalet');

    // Furnitoret.
    Route::post('/furnitoret/furnitoret', 'App\Http\Controllers\Furnitoret\Furnitoret@shtoFurnitor')->name('shtofurnitor')->middleware('permission:shtofurnitor');
    Route::get('/furnitoret/listofurnitoret', 'App\Http\Controllers\Furnitoret\Furnitoret@listoFurnitoret')->name('listofurnitor')->middleware('permission:listofurnitor');
    Route::get('/furnitoret/merrfurnitoret/{idDyqani}', 'App\Http\Controllers\Furnitoret\Furnitoret@merrFurnitoret')->name('merrfurnitor')->middleware('permission:listofurnitor');
    Route::patch('/furnitoret/furnitoret', 'App\Http\Controllers\Furnitoret\Furnitoret@perditesoFurnitor')->name('perditesofurnitor')->middleware('permission:perditesofurnitor');
    Route::delete('/furnitoret/furnitoret', 'App\Http\Controllers\Furnitoret\Furnitoret@fshijFurnitor')->name('fshijfurnitor')->middleware('permission:fshijfurnitor');
    Route::get('/furnitoret/filtrofunitoret/{iddyqani}', 'App\Http\Controllers\Furnitoret\Furnitoret@filtroFunitoret')->name('filtrofunitoret')->middleware('permission:listofurnitor');
    Route::get('/furnitoret/shkarkoskedarinshembullshtimexcelfurnitor', 'App\Http\Controllers\Furnitoret\Furnitoret@shkarkoSkedarinShembullFurnitor')->name('shkarkoskedarinshembullfurnitor')->middleware('permission:shtofurnitor');
    Route::post('/furnitoret/shtofurnitoremeexcel', 'App\Http\Controllers\Furnitoret\Furnitoret@shtoFurnitoreMeExcel')->name('shtofurnitoremeexcel')->middleware('permission:shtofurnitor');
    Route::patch('/furnitoret/perditesofurnitorenegrup', 'App\Http\Controllers\Furnitoret\Furnitoret@perditesoFurnitoreNeGrup')->name('perditesofurnitorenegrup')->middleware('permission:perditesofurnitor');
    Route::delete('/furnitoret/fshijtegjithefurnitoret', 'App\Http\Controllers\Furnitoret\Furnitoret@fshijTeGjitheFurnitoret')->name('fshijtegjithefurnitoret')->middleware('permission:fshijfurnitor');
    Route::delete('/furnitoret/fshijgrupfurnitoresh', 'App\Http\Controllers\Furnitoret\Furnitoret@fshijGrupFurnitoresh')->name('fshijgrupfurnitoresh')->middleware('permission:fshijfurnitor');
    Route::patch('/furnitoret/caktivizofurnitorin', 'App\Http\Controllers\Furnitoret\Furnitoret@caktivizoFurnitorin')->name('caktivizofurnitorin')->middleware('permission:perditesofurnitor');
    Route::patch('/furnitoret/aktivizoafurnitorin', 'App\Http\Controllers\Furnitoret\Furnitoret@aktivizoaFurnitorin')->name('aktivizoafurnitorin')->middleware('permission:perditesofurnitor');
    Route::get('/furnitoret/filtrofurnitoretselect2', 'App\Http\Controllers\Furnitoret\Furnitoret@filtroFurnitoretSelect2')->name('filtrofurnitorwtselect2')->middleware('permission:listofurnitor');

    // Profili furnitor.
    Route::get('/furnitoret/profilifurnitor/{id}', 'App\Http\Controllers\Furnitoret\Profili@shikoProfilin')->name('profilifurnitor')->middleware('permission:profilifurnitor');
    Route::get('/furnitoret/listofaturatfurnitorit/{id}/{startdata}/{enddata}/{gjendja}', 'App\Http\Controllers\Furnitoret\Profili@listoFaturat')->name('listofaturatfurnitor')->middleware('permission:listofaturathyrese');
    Route::get('/furnitoret/listotransakfurnitor/{id}/{startdata}/{enddata}', 'App\Http\Controllers\Furnitoret\Profili@listoTransaksionet')->name('listotransakfurnitor')->middleware('permission:listotransaksionetdalese');
    Route::patch('/furnitoret/perditesoprofil', 'App\Http\Controllers\Furnitoret\Profili@perditesoProfilin')->name('perditesoprofilinfurnitor');

    // Faturat Hyrese.
    // Lista faturave hyrese.
    Route::get('/furnitoret/faturat', 'App\Http\Controllers\Furnitoret\FaturaHyrese@listoFaturat')->name('listofaturathyrese')->middleware('permission:listofaturathyrese');
    Route::get('/furnitoret/merrfaturat/{iddyqani}/{startdata}/{enddata}/{gjendja}', 'App\Http\Controllers\Furnitoret\FaturaHyrese@merrFaturat')->name('merrfaturathyrese')->middleware('permission:listofaturathyrese');
    Route::get('/furnitoret/shikofaturen/{id}', 'App\Http\Controllers\Furnitoret\FaturaHyrese@shikoFaturen')->name('shikofaturenfurnitor')->middleware('permission:shikofaturenhyrese');

    // Per nje furnitor specifik.
    Route::get('/furnitoret/krijofature/{id}', 'App\Http\Controllers\Furnitoret\FaturaHyrese@krijoFatureIdFurnitor')->name('krijofaturefurnitor')->middleware('permission:shtofaturehyrese');
    Route::post('/furnitoret/prefaturen', 'App\Http\Controllers\Furnitoret\FaturaHyrese@shtoFatureIdFurnitor')->name('shtofaturehyrese')->middleware('permission:shtofaturehyrese');
    // Kur nuk kemi nje furnitor specifik.
    Route::get('/furnitoret/krijofature', 'App\Http\Controllers\Furnitoret\FaturaHyrese@krijoFature')->name('krijofaturen')->middleware('permission:shtofaturehyrese');
    // Veprime mbi faturat.
    Route::patch('/furnitoret/anullofaturen', 'App\Http\Controllers\Furnitoret\FaturaHyrese@anulloFaturen')->name('anullofaturefurnitor')->middleware('permission:anullofaturehyrese');
    Route::patch('/furnitoret/rikthefatureneanuluar', 'App\Http\Controllers\Furnitoret\FaturaHyrese@riktheAnullim')->name('riktheanullimfurnitor')->middleware('permission:riktheanullimhyrese');
    Route::get('/furnitoret/shumaperpagese/{id}', 'App\Http\Controllers\Furnitoret\FaturaHyrese@shumaPerpages')->name('shumaperpagesfurnitor')->middleware('permission:paguajfaturenhyrese');
    Route::get('/furnitoret/kontrolloshumen', 'App\Http\Controllers\Furnitoret\FaturaHyrese@kontrolloshumen')->name('kontrolloshumenfurnitor')->middleware('permission:paguajfaturenhyrese');
    Route::patch('/furnitoret/paguajfaturen', 'App\Http\Controllers\Furnitoret\FaturaHyrese@paguajFaturen')->name('paguajfaturenfurnitor')->middleware('permission:paguajfaturenhyrese');
    Route::delete('/furnitoret/fshijfature/', 'App\Http\Controllers\Furnitoret\FaturaHyrese@fshijFatureHyrese')->name('fshijfaturenfurnitor')->middleware('permission:fshijfaturenhyrese');
    Route::get('/furnitoret/merrfaturenmeid/{id}', 'App\Http\Controllers\Furnitoret\FaturaHyrese@merrFaturenMeId')->name('merrfaturenmeidfurnitor')->middleware('permission:shikofaturenhyrese');
    // Transaksionet.
    Route::get('/furnitoret/listotransaksionethyrese/{id}', 'App\Http\Controllers\Furnitoret\FaturaHyrese@listotransaksionethyrese')->name('listotransaksionethyrese')->middleware('permission:listotransaksionethyrese');
    Route::get('/furnitoret/listotransaksionethyrese/', 'App\Http\Controllers\Furnitoret\FaturaHyrese@listotransaksionet')->name('listotransaksionetfurnitor')->middleware('permission:listotransaksionethyrese');
    Route::get('/furnitoret/merrtransaksionethyrese/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Furnitoret\FaturaHyrese@merrtransaksionethyrese')->name('merrtransaksionethyrese')->middleware('permission:listotransaksionethyrese');

    // Klientet.
    Route::post('/klientet/klientet', 'App\Http\Controllers\Klientet\Klientet@shtoKlient')->name('shtoklient')->middleware('permission:shtoklient');
    Route::get('/klientet/listoklientet', 'App\Http\Controllers\Klientet\Klientet@listoKlientet')->name('listoklientet')->middleware('permission:listoklientet');
    Route::get('/klientet/merrklientet/{idDyqani}', 'App\Http\Controllers\Klientet\Klientet@merrKlientet')->name('merrklientet')->middleware('permission:listoklientet');
    Route::patch('/klientet/klientet', 'App\Http\Controllers\Klientet\Klientet@perditesoKlientin')->name('perditesoklient')->middleware('permission:perditesoklient');
    Route::patch('/klientet/caktivizoklientin', 'App\Http\Controllers\Klientet\Klientet@caktivizoKlientin')->name('caktivizoklientin')->middleware('permission:perditesoklient');
    Route::patch('/klientet/aktivizoaklientin', 'App\Http\Controllers\Klientet\Klientet@aktivizoaKlientin')->name('aktivizoaklientin')->middleware('permission:perditesoklient');
    Route::delete('/klientet/klientet', 'App\Http\Controllers\Klientet\Klientet@fshijKlient')->name('fshijklient')->middleware('permission:fshijklient');
    Route::get('/klientet/filtroklientet/{iddyqani}', 'App\Http\Controllers\Klientet\Klientet@filtroKlient')->name('filtroklientet')->middleware('permission:listoklientet');
    Route::get('/klientet/shkarkoskedarinshembullshtimexcelklient', 'App\Http\Controllers\Klientet\Klientet@shkarkoSkedarinShembullKlient')->name('shkarkoskedarinshembullklient')->middleware('permission:shtoklient');
    Route::post('/klientet/shtoklientemeexcel', 'App\Http\Controllers\Klientet\Klientet@shtoKlienteMeExcel')->name('shtoklientemeexcel')->middleware('permission:shtoklient');
    Route::patch('/klientet/perditesoklientenegrup', 'App\Http\Controllers\Klientet\Klientet@perditesoKlienteNeGrup')->name('perditesoklientenegrup')->middleware('permission:perditesoklient');
    Route::delete('/klientet/fshijtegjitheklientet', 'App\Http\Controllers\Klientet\Klientet@fshijTeGjitheKlientet')->name('fshijtegjitheklientet')->middleware('permission:fshijklient');
    Route::delete('/klientet/fshijgrupklientesh', 'App\Http\Controllers\Klientet\Klientet@fshijGrupKlientet')->name('fshijgrupklientet')->middleware('permission:fshijklient');
    Route::get('/klientet/filtroklientietselect2', 'App\Http\Controllers\Klientet\Klientet@filtroKlientetSelect2')->name('filtroklientietselect2')->middleware('permission:listoklientet');

    // Profili klient.
    Route::get('/klientet/profiliklient/{id}', 'App\Http\Controllers\Klientet\Profili@shikoProfilin')->name('profiliklient')->middleware('permission:profiliklient');
    Route::get('/klientet/listofaturatklientit/{id}/{startdata}/{enddata}/{gjendja}', 'App\Http\Controllers\Klientet\Profili@listoFaturat')->name('listofaturatklient');
    Route::get('/klientet/listotransakklientit/{id}/{startdata}/{enddata}', 'App\Http\Controllers\Klientet\Profili@listoTransaksionet')->name('listotransakklient');
    Route::patch('/klientet/perditesoprofil', 'App\Http\Controllers\Klientet\Profili@perditesoProfilin')->name('perditesoprofilinklient');

    // Faturat Dalese.
    // Shitje e shpejte.
    Route::get('/klientet/shitjeeshpejte', 'App\Http\Controllers\Klientet\ShitjeShpejte@krijoShitjeShpejte')->name('krijoshitjeshpejte')->middleware('permission:shitjeeshpejte');
    Route::get('/klientet/merrartikujt/{idDyqani}/{idKategorie}', 'App\Http\Controllers\Klientet\ShitjeShpejte@merrArtikujt')->name('merrartikujtkategoridyqan')->middleware('permission:listoartikujt');
    Route::post('/klientet/gjeneroshitjeeshpejte', 'App\Http\Controllers\Klientet\ShitjeShpejte@gjeneroShitjeEShpejte')->name('gjeneroshitjeeshpejte')->middleware('permission:shtofaturedalese');
    // Lista faturave dalese.
    Route::get('/klientet/faturat', 'App\Http\Controllers\Klientet\FaturaDalese@listoFaturat')->name('listofaturat')->middleware('permission:listofaturatdalese');
    Route::get('/klientet/merrfaturat/{iddyqani}/{startdata}/{enddata}/{gjendja}', 'App\Http\Controllers\Klientet\FaturaDalese@merrFaturat')->name('merrfaturat')->middleware('permission:listofaturatdalese');
    Route::get('/klientet/merrtotalinefaturave/{iddyqani}/{startdata}/{enddata}/{gjendja}', 'App\Http\Controllers\Klientet\FaturaDalese@merrTotalinEFaturave')->name('merrtotalinefaturave')->middleware('permission:listofaturatdalese');
    Route::get('/klientet/shikofaturen/{id}', 'App\Http\Controllers\Klientet\FaturaDalese@shikoFaturen')->name('shikofaturenklient')->middleware('permission:shikofaturendalese');
    // Faturat fiskale ne shitje.
    Route::get('/klientet/faturateprintuara', 'App\Http\Controllers\Klientet\FaturatFiskale@listoFaturat')->name('listofaturatfiskale')->middleware('permission:listofaturatdalese');
    Route::get('/klientet/merrfaturatfiskale/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Klientet\FaturatFiskale@merrFaturatFiskale')->name('merrfaturatfiskale')->middleware('permission:listofaturatdalese');
    Route::post('/klientet/ridergofaturenperfiskalizim', 'App\Http\Controllers\Klientet\FaturatFiskale@ridergoFaturenPerFiskalizim')->name('ridergofaturenperfiskalizim')->middleware('permission:shtofaturedalese');

    // Per nje klient specifik.
    Route::get('/klientet/krijofature/{id}', 'App\Http\Controllers\Klientet\FaturaDalese@krijoFatureIdklient')->name('krijofaturedaleseklient')->middleware('permission:shtofaturedalese');
    Route::post('/klientet/prefaturen', 'App\Http\Controllers\Klientet\FaturaDalese@shtoFatureIdklient')->name('shtofaturedalese')->middleware('permission:shtofaturedalese');
    // Kur nuk kemi nje klient specifik.
    Route::get('/klientet/krijofature', 'App\Http\Controllers\Klientet\FaturaDalese@krijoFature')->name('krijofaturedalese')->middleware('permission:shtofaturedalese');
    // Veprime mbi faturat.
    Route::patch('/klientet/anullofaturen', 'App\Http\Controllers\Klientet\FaturaDalese@anulloFaturen')->name('anullofatureklient')->middleware('permission:anullofaturedalese');
    Route::patch('/klientet/rikthefatureneanuluar', 'App\Http\Controllers\Klientet\FaturaDalese@riktheAnullim')->name('riktheanullimklient')->middleware('permission:riktheanullimdalese');
    Route::get('/klientet/shumaperpagese/{id}', 'App\Http\Controllers\Klientet\FaturaDalese@shumaPerpages')->name('shumaperpagesklient')->middleware('permission:paguajfaturendalese');
    Route::get('/klientet/kontrolloshumen', 'App\Http\Controllers\Klientet\FaturaDalese@kontrolloshumen')->name('kontrolloshumenklient')->middleware('permission:paguajfaturendalese');
    Route::get('/klientet/kontrollosasine', 'App\Http\Controllers\Klientet\FaturaDalese@kontrolloSasine')->name('kontrollosasine')->middleware('permission:lexogjendjemagazine');
    Route::get('/klientet/merrfaturenmeid/{id}', 'App\Http\Controllers\Klientet\FaturaDalese@merrFaturenMeId')->name('merrfaturenmeidklient')->middleware('permission:shikofaturendalese');
    Route::patch('/klientet/paguajfaturen', 'App\Http\Controllers\Klientet\FaturaDalese@paguajFaturen')->name('paguajfaturenklient')->middleware('permission:paguajfaturendalese');
    Route::delete('/klientet/fshijfature/', 'App\Http\Controllers\Klientet\FaturaDalese@fshijFaturen')->name('fshijfaturenklient')->middleware('permission:fshijfaturendalese');
    // Transaksionet Dalese.
    Route::get('/klientet/listotransaksionetdalese/{id}', 'App\Http\Controllers\Klientet\FaturaDalese@listoTransaksionetDalese')->name('listotransaksionetdalese');
    Route::get('/klientet/listotransaksionetdalese/', 'App\Http\Controllers\Klientet\FaturaDalese@listotransaksionet')->name('listotransaksionetklient')->middleware('permission:listotransaksionetdalese');
    Route::get('/klientet/merrtransaksionetdalese/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Klientet\FaturaDalese@merrTransaksionetDalese')->name('merrtransaksionetdalese')->middleware('permission:listotransaksionetdalese');

    // Magazina.
    // Dyqanet.
    Route::get('/magazina/dyqanet', 'App\Http\Controllers\Magazina\Dyqanet@krijoDyqan')->name('krijodyqan')->middleware('permission:listodyqanet');
    Route::get('/magazina/merradyqanet', 'App\Http\Controllers\Magazina\Dyqanet@merrDyqanet')->name('merrdyqanet')->middleware('permission:listodyqanet');
    Route::post('/magazina/dyqanet', 'App\Http\Controllers\Magazina\Dyqanet@shtoDyqan')->name('shtodyqan')->middleware('permission:shtodyqanin');
    Route::patch('/magazina/dyqanet', 'App\Http\Controllers\Magazina\Dyqanet@perditesoDyqanin')->name('perditesodyqanin')->middleware('permission:perditesodyqanin');
    Route::delete('/magazina/dyqanet', 'App\Http\Controllers\Magazina\Dyqanet@fshijDyqanin')->name('fshijdyqanin')->middleware('permission:fshijdyqanin');
    // Artikujt.
    Route::get('/magazina/artikujt', 'App\Http\Controllers\Magazina\Artikujt@krijoArtikull')->name('krijoartikull')->middleware('permission:listoartikujt');
    Route::post('/magazina/artikujt', 'App\Http\Controllers\Magazina\Artikujt@shtoArtikull')->name('shtoartikull')->middleware('permission:shtoartikull');
    Route::get('/magazina/merrartikujt/{idDyqani}', 'App\Http\Controllers\Magazina\Artikujt@merrArtikujt')->name('merrartikujt')->middleware('permission:listoartikujt');
    Route::patch('/magazina/artikujt', 'App\Http\Controllers\Magazina\Artikujt@perditesoArtikull')->name('perditesoartikull')->middleware('permission:perditesoartikull');
    Route::delete('/magazina/artikujt', 'App\Http\Controllers\Magazina\Artikujt@fshijArtikull')->name('fshijartikull')->middleware('permission:fshijartikull');
    Route::get('/magazina/filtroartikujt/{emri}/{idDyqani}', 'App\Http\Controllers\Magazina\Artikujt@filtroArtikujtMeEmer')->name('filtroartikujt')->middleware('permission:listoartikujt');
    Route::get('/magazina/merrnjeartikull/{id}', 'App\Http\Controllers\Magazina\Artikujt@merrNjeArtikull')->name('merrnjeartikull')->middleware('permission:listoartikujt');
    // Recetat.
    Route::get('/magazina/recetat', 'App\Http\Controllers\Magazina\Recetat@krijoRecete')->name('krijorecete')->middleware('permission:listorecetat');
    Route::get('/magazina/recetat/filtroartikujt/{tipi}', 'App\Http\Controllers\Magazina\Recetat@merrArtikujtPerRecete')->name('merrartikujtperrecete')->middleware('permission:shtorecete');

    // Gjendje magazine.
    Route::get('/magazina/gjendjemagazine', 'App\Http\Controllers\Magazina\Magazina@gjendjeMagazineView')->name('gjendjemagazine')->middleware('permission:lexogjendjemagazine');
    Route::get('/magazina/lexogjendjemagazine/{idDyqani}', 'App\Http\Controllers\Magazina\Magazina@gjendjeMagazine')->name('lexogjendjemagazine')->middleware('permission:lexogjendjemagazine');
    Route::get('/magazina/merrhistorikunehyrjevedaljeve/{idDyqani}/{startdata}/{enddata}/{tipi}', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@hyrjeDaljeMagazine')->name('hyejedaljemagazine')->middleware('permission:lexogjendjemagazine');
    Route::get('/magazina/merrhistorikuneshitjeblerje/{idDyqani}/{startdata}/{enddata}/{tipi}', 'App\Http\Controllers\Magazina\Magazina@shitjeBlerjeMagazine')->name('shitjeblerjemagazine')->middleware('permission:lexogjendjemagazine');
    Route::get('/magazina/merrhistorikunehyrjevedaljevemeid/{idartikull}', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@hyrjeDaljeMagazinePerNjeArtikull')->name('merrhistorikunehyrjevedaljevemeid')->middleware('permission:lexogjendjemagazine');
    Route::post('/magazina/shtosasi', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@shtoSasi')->name('shtosasi')->middleware('permission:futjemagazine');
    Route::post('/magazina/hiqsasi', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@hiqSasi')->name('hiqsasi')->middleware('permission:heqjemagazine');
    Route::get('/magazina/confirmosasine/{sasia}/{idarikulli}/{iddyqani}', 'App\Http\Controllers\Magazina\Magazina@confirmoSasine')->name('confirmosasine')->middleware('permission:heqjemagazine');
    Route::get('/magazina/shtohyrjedalje', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@shtoHyrjeDaljeView')->name('shtohyrjedaljeview')->middleware('permission:futjemagazine');
    Route::post('/magazina/shtohyrjedalje', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@shtoHyrjeDalje')->name('shtohyrjedalje')->middleware('permission:futjemagazine');
    Route::get('/magazina/rishikomagazinen', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@rishikoMagazinenView')->name('rishikomagazinenview')->middleware('permission:rishikimmagazine');
    Route::get('/magazina/merrgjendjenenjeartikulli/{idArtikulli}/{idDyqani}', 'App\Http\Controllers\Magazina\Magazina@merrGjendjenENjeArtikulli')->name('merrgjendjenenjeartikulli')->middleware('permission:lexogjendjemagazine');
    Route::post('/magazina/rishikomagazinen', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@rishikoMagazinen')->name('rishikomagazinen')->middleware('permission:rishikimmagazine');
    Route::post('/magazina/rishikosasineartikullit', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@rishikoSasineArtikullit')->name('rishikosasineartikullit')->middleware('permission:rishikimmagazine');
    Route::get('/magazina/shkarkoskedarinshembullrishikimmagazine', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@shkarkoSkedarinShembullRishikimMagazine')->name('shkarkoskedarinshembullrishikimmagazine')->middleware('permission:rishikimmagazine');
    Route::post('/magazina/rishikomagazinenmeexcel', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@rishikoMagazinenMeExcel')->name('rishikomagazinenmeexcel')->middleware('permission:rishikimmagazine');
    Route::get('/magazina/transferomagazinen', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@transferoMagazinenView')->name('transferomagazinenview')->middleware('permission:transferomagazinen');
    Route::post('/magazina/transferomagazinen', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@transferoMagazinen')->name('transferomagazinen')->middleware('permission:transferomagazinen');
    Route::post('/magazina/transferomagazinenartikullit', 'App\Http\Controllers\Magazina\HyrjeDaljeArtikuj@transferoMagazinenArtikullit')->name('transferomagazinenartikullit')->middleware('permission:transferomagazinen');
    Route::get('/magazina/shkarkoskedarinshembullshtimexcelartikull', 'App\Http\Controllers\Magazina\Artikujt@shkarkoSkedarinShembull')->name('shkarkoskedarinshembull')->middleware('permission:shtoartikull');
    Route::post('/magazina/shtoartikujmeexcel', 'App\Http\Controllers\Magazina\Artikujt@shtoArtikujMeExcel')->name('shtoartikujmeexcel')->middleware('permission:shtoartikull');
    Route::delete('/magazina/fshijartikujnegrup', 'App\Http\Controllers\Magazina\Artikujt@fshijArtikujNeGrup')->name('fshijartikujnegrup')->middleware('permission:fshijartikujnegrup');
    Route::delete('/magazina/fshijtegjitheartikujt', 'App\Http\Controllers\Magazina\Artikujt@fshijTeGjitheArtikujt')->name('fshijtegjitheartikujt')->middleware('permission:fshijartikujnegrup');
    Route::patch('/magazina/perditesoartikujnegrup', 'App\Http\Controllers\Magazina\Artikujt@perditesoArtikujNeGrup')->name('perditesoartikujnegrup')->middleware('permission:perditesoartikull');

    // Shpenzimet.
    Route::get('/shpenzimet/shpenzimet', 'App\Http\Controllers\Shpenzimet\Shpenzimet@krijoShpenzimet')->name('krijoshpenzimet')->middleware('permission:listoshpenzimet');
    Route::post('/shpenzimet/shpenzimet', 'App\Http\Controllers\Shpenzimet\Shpenzimet@shtoShpenzimet')->name('shtoshpenzim')->middleware('permission:shtoshpenzim');
    Route::get('/shpenzimet/listolshpenzimet/{iddyqani}/{startdata}/{enddata}/{kategoria}', 'App\Http\Controllers\Shpenzimet\Shpenzimet@listoShpenzimet')->name('listoshpenzimet')->middleware('permission:listoshpenzimet');
    Route::patch('/shpenzimet/shpenzimet', 'App\Http\Controllers\Shpenzimet\Shpenzimet@perditesoShpenzimet')->name('perditesoshepnzim')->middleware('permission:perditesoshepnzim');
    Route::delete('/shpenzimet/shpenzimet', 'App\Http\Controllers\Shpenzimet\Shpenzimet@fshijShpenzimet')->name('fshijshpenzim')->middleware('permission:fshijshpenzim');

    // Raportet.
    // Arketim shpenzime.
    Route::get('/raportet/arketimshpenzime', 'App\Http\Controllers\Raportet\RaportetArketimShpenzim@arketimShpenzime')->name('arketimShpenzime')->middleware('permission:arketimshpenzime');
    Route::get('/raportet/arketimshpenzimedate/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Raportet\RaportetArketimShpenzim@arketimShpenzimeDate')->name('arketimshpenzimedate')->middleware('permission:arketimshpenzimedate');
    // Me furnitor.
    Route::get('/raportet/grafikefurnitor', 'App\Http\Controllers\Raportet\RaportetMeFurnitor@meFurnitor')->name('grafikefurnitor')->middleware('permission:grafikefurnitor');
    Route::get('/raportet/grafikefurnitordate/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Raportet\RaportetMeFurnitor@raportetMeKoheMeFurnitor')->name('grafikefurnitordate')->middleware('permission:grafikefurnitordate');
    Route::get('/raportet/merrfurnitoretpergrafik/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Raportet\RaportetMeFurnitor@merrFurnitoretPerGrafik')->name('merrfurnitoretpergrafik')->middleware('permission:grafikefurnitor');
    // Me klient.
    Route::get('/raportet/grafikeklient', 'App\Http\Controllers\Raportet\RaportetMeKlient@meKlient')->name('grafikeklient')->middleware('permission:grafikeklient');
    Route::get('/raportet/grafikeklientdate/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Raportet\RaportetMeKlient@raportetMeKoheMeKlient')->name('grafikeklientdate')->middleware('permission:grafikeklientdate');
    Route::get('/raportet/merrklientetpergrafik/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Raportet\RaportetMeKlient@merrKlientetPerGrafik')->name('merrklientetpergrafik')->middleware('permission:grafikeklient');
    // Me artikull.
    Route::get('/raportet/raportartikujsh', 'App\Http\Controllers\Raportet\RaportetMeArtikull@raporteArtikujsh')->name('grafikeartikull')->middleware('permission:grafikeartikull');
    Route::get('/raportet/grafikeartikullcustomdate/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Raportet\RaportetMeArtikull@raportetMeCustomDateMeArtikull')->name('grafikeartikulldate')->middleware('permission:grafikeartikulldate');

    // Administratoret.
    Route::get('/adminet/shtoadmin', 'App\Http\Controllers\Adminet\Adminet@krijoAdmin')->name('krijoadmin')->middleware('permission:shtoadmin');
    Route::post('/adminet/adminet', 'App\Http\Controllers\Adminet\Adminet@shtoAdmin')->name('shtoadmin')->middleware('permission:shtoadmin');
    Route::get('/adminet/adminet', 'App\Http\Controllers\Adminet\Adminet@listoAdminet')->name('listoadminet')->middleware('permission:listoadminet');
    Route::get('/adminet/merradminet', 'App\Http\Controllers\Adminet\Adminet@merrAdminet')->name('merradminet')->middleware('permission:listoadminet');
    Route::get('/adminet/perditesoadmin/{id}', 'App\Http\Controllers\Adminet\Adminet@perditesoAdminView')->name('perditesoadminview')->middleware('permission:perditesoadmin');
    Route::patch('/adminet/adminet', 'App\Http\Controllers\Adminet\Adminet@perditesoAdmin')->name('perditesoadmin')->middleware('permission:perditesoadmin');
    Route::patch('/adminet/perditesofjalekalimadminet', 'App\Http\Controllers\Adminet\Adminet@ndryshoFjalekaliminAdminit')->name('ndryshoFjalekaliminAdminit')->middleware('permission:perditesoadmin');
    Route::delete('/adminet/adminet', 'App\Http\Controllers\Adminet\Adminet@fshijAdmin')->name('fshijadmin')->middleware('permission:fshijadmin');
    Route::get('/adminet/modifikoprivilegjeadminit/{id}', 'App\Http\Controllers\Adminet\Adminet@modifikoPrivilegjeAdminitView')->name('modifikoPrivilegjeAdminitView')->middleware('permission:modifikoprivilegjeadminit');
    Route::post('/adminet/modifikoprivilegjeadminit', 'App\Http\Controllers\Adminet\Adminet@modifikoPrivilegjeAdminit')->name('modifikoPrivilegjeAdminit')->middleware('permission:modifikoprivilegjeadminit');
    Route::post('/adminet/ndryshovlefshmerine', 'App\Http\Controllers\Adminet\Adminet@ndryshoVlefshmerine')->name('ndryshovlefshmerine')->middleware('permission:ndryshovlefshmerine');
    Route::patch('/adminet/caktivizoadministratorin', 'App\Http\Controllers\Adminet\Adminet@caktivizoAdministratorin')->name('caktivizoadministratorin')->middleware('permission:caktivizoadminin');
    Route::patch('/adminet/aktivizoadministratorin', 'App\Http\Controllers\Adminet\Adminet@aktivizoAdministratorin')->name('aktivizoadministratorin')->middleware('permission:aktivizoadminin');
    Route::post('/adminet/gjenerotokenfiskal', 'App\Http\Controllers\Adminet\Adminet@gjeneroTokenFiskal')->name('gjenerotokenfiskal')->middleware('permission:perditesoadmin');
    Route::post('/adminet/kycumeid', 'App\Http\Controllers\Adminet\Adminet@kycuNeLlogariMeId')->name('kycunellogarimeid')->middleware('permission:perditesoadmin');

    // Punonjesit.
    Route::get('/punonjesit/punonjesit', 'App\Http\Controllers\Puntoret\Punetoret@krijoPunonjes')->name('krijoPunonjes')->middleware('permission:shtopunetor');
    Route::post('/punonjesit/punonjesit', 'App\Http\Controllers\Puntoret\Punetoret@shtoPunonjes')->name('shtoPunonjes')->middleware('permission:shtopunetor');
    Route::get('/punonjesit/listopunonjesit', 'App\Http\Controllers\Puntoret\Punetoret@listoPunonjesit')->name('listoPunonjesit')->middleware('permission:listopunetoret');
    Route::get('/punonjesit/merrpunonjesit', 'App\Http\Controllers\Puntoret\Punetoret@merrPunonjesit')->name('merrPunonjesit')->middleware('permission:listopunetoret');
    Route::get('/punonjesit/perditesopunonjes/{id}', 'App\Http\Controllers\Puntoret\Punetoret@riktheViewPerditesimPunonjesi')->name('riktheviewperditesimpunonjesi')->middleware('permission:perditesopuntoret');
    Route::patch('/punonjesit/punonjesit', 'App\Http\Controllers\Puntoret\Punetoret@perditesoPunonjes')->name('perditesoPunonjes')->middleware('permission:perditesopuntoret');
    Route::delete('/punonjesit/punonjesit', 'App\Http\Controllers\Puntoret\Punetoret@fshijPunonjes')->name('fshijPunonjes')->middleware('permission:fshijpunetor');
    Route::patch('/punonjesit/caktivizopunonjesin', 'App\Http\Controllers\Puntoret\Punetoret@caktivizoPunonjesin')->name('caktivizopunonjesin')->middleware('permission:caktivizopunonjes');
    Route::patch('/punonjesit/aktivizopunonjesin', 'App\Http\Controllers\Puntoret\Punetoret@aktivizoPunonjesin')->name('aktivizopunonjesin')->middleware('permission:aktivizopunonjes');

    // Profili punonjesit.
    Route::get('/punonjesit/shikoprofilin/{id}', 'App\Http\Controllers\Puntoret\Profili@riktheViewProfiliPunonjesi')->name('riktheviewprofilipunonjesi')->middleware('permission:shikoprofilinpunonjes');
    Route::get('/punonjesit/merrfaturathyrese/{idpunonjes}/{startdata}/{enddata}/{gjendja}', 'App\Http\Controllers\Puntoret\Profili@merrFaturatHyrese')->name('merrfaturathyresepunonjeds')->middleware('permission:shikoprofilinpunonjes');
    Route::get('/punonjesit/merrfaturatdalese/{idpunonjes}/{startdata}/{enddata}/{gjendja}', 'App\Http\Controllers\Puntoret\Profili@merrFaturatDalese')->name('merrfaturatdalese')->middleware('permission:shikoprofilinpunonjes');
    Route::patch('/punonjesit/perditesoprofilin', 'App\Http\Controllers\Puntoret\Profili@perditesoProfilin')->name('perditesoprofilinpunonjes')->middleware('permission:perditesopuntoret');
    Route::patch('/punonjesit/perditesotedhenataksesitpop', 'App\Http\Controllers\Puntoret\Profili@perditesoAksesin')->name('perditesoaksesin')->middleware('permission:perditesopuntoret');

    // Konfigurimet.
    Route::get('/parametra/konfigurimet', 'App\Http\Controllers\Parametrat\Konfigurimet@konfigurimet')->name('listokonfigurime')->middleware('permission:listokonfigurime');
    Route::patch('/parametra/konfigurimet', 'App\Http\Controllers\Parametrat\Konfigurimet@perditesoConfig')->name('perditesokonfigurime')->middleware('permission:perditesokonfigurime');

    // Kategori Shpenzimesh.
    Route::get('/parametra/katshpenzime', 'App\Http\Controllers\Parametrat\KatShpenzime@krijoKatShpenzime')->name('krijokatshpenzime')->middleware('permission:listokatshpenzime');
    Route::get('/parametra/listkatshepnzime', 'App\Http\Controllers\Parametrat\KatShpenzime@listoKatShpenzime')->name('listokatshpenzime')->middleware('permission:listokatshpenzime');
    Route::post('/parametra/katshpenzime', 'App\Http\Controllers\Parametrat\KatShpenzime@shtoKatShpenzime')->name('shtokatshpenzime')->middleware('permission:shtokatshpenzime');
    Route::patch('/parametra/katshpenzime', 'App\Http\Controllers\Parametrat\KatShpenzime@perditesokatShpenzime')->name('perditesokatshpenzime')->middleware('permission:perditesokatshpenzime');
    Route::delete('/parametra/katshpenzime', 'App\Http\Controllers\Parametrat\KatShpenzime@fshijKatShpenzime')->name('fshijatshpenzime')->middleware('permission:fshijatshpenzime');
    
    // Llogarite bankare.
    Route::get('/parametra/llogaribankare', 'App\Http\Controllers\Parametrat\LlogariBankare@krijoLlogariBankare')->name('krijollogaribankare')->middleware('permission:listollogaribankare');
    Route::get('/parametra/listollogaribankare', 'App\Http\Controllers\Parametrat\LlogariBankare@listoLlogariBankare')->name('listollogaribankare')->middleware('permission:listollogaribankare');
    Route::post('/parametra/llogaribankare', 'App\Http\Controllers\Parametrat\LlogariBankare@shtoLlogariBankare')->name('shtollogaribankare')->middleware('permission:shtollogaribankare');
    Route::patch('/parametra/llogaribankare', 'App\Http\Controllers\Parametrat\LlogariBankare@perditesoLlogariBankare')->name('perditesollogaribankare')->middleware('permission:perditesollogaribankare');
    Route::delete('/parametra/llogaribankare', 'App\Http\Controllers\Parametrat\LlogariBankare@fshijLlogariBankare')->name('fshijllogaribankare')->middleware('permission:fshijllogaribankare');

    //  Njesite matese te artikullit.
    Route::get('/parametra/njesimateseartikulli', 'App\Http\Controllers\Parametrat\NjesiMateseArtikulli@krijonjesimateseartikulli')->name('krijonjesimateseartikulli')->middleware('permission:listonjesimateseartikulli');
    Route::get('/parametra/njesimateseartikulli/{id}', 'App\Http\Controllers\Parametrat\NjesiMateseArtikulli@listonjesimatesemeid')->name('listonjesimatesemeid')->middleware('permission:listonjesimateseartikulli');
    Route::get('/parametra/listonjesimateseartikulli', 'App\Http\Controllers\Parametrat\NjesiMateseArtikulli@listonjesimateseartikulli')->name('listonjesimateseartikulli')->middleware('permission:listonjesimateseartikulli');
    Route::post('/parametra/njesimateseartikulli', 'App\Http\Controllers\Parametrat\NjesiMateseArtikulli@shtonjesimateseartikulli')->name('shtonjesimateseartikulli')->middleware('permission:shtonjesimateseartikulli');
    Route::patch('/parametra/njesimateseartikulli', 'App\Http\Controllers\Parametrat\NjesiMateseArtikulli@perditesonjesimateseartikulli')->name('perditesonjesimateseartikulli')->middleware('permission:perditesonjesimateseartikulli');
    Route::delete('/parametra/njesimateseartikulli', 'App\Http\Controllers\Parametrat\NjesiMateseArtikulli@fshijnjesimateseartikulli')->name('fshijnjesimateseartikulli')->middleware('permission:fshijnjesimateseartikulli');
    
    // Metoda pageses.
    Route::get('/parametra/menyrapageses', 'App\Http\Controllers\Parametrat\MenyraPageses@krijoMenyrePagese')->name('krijomenyrepagese')->middleware('permission:listomenyrepagese');
    Route::get('/parametra/listomenyratepageses', 'App\Http\Controllers\Parametrat\MenyraPageses@listoMenyratePagese')->name('listomenyrepagese')->middleware('permission:listomenyrepagese');
    Route::post('/parametra/menyrapageses', 'App\Http\Controllers\Parametrat\MenyraPageses@shtoMenyrePagese')->name('shtomenyrepagese')->middleware('permission:shtomenyrepagese');
    Route::patch('/parametra/menyrapageses', 'App\Http\Controllers\Parametrat\MenyraPageses@perditesoMetodenePageses')->name('perditesomenyrepagese')->middleware('permission:perditesomenyrepagese');
    Route::delete('/parametra/menyrapageses', 'App\Http\Controllers\Parametrat\MenyraPageses@fshijMetodenePageses')->name('fshijmenyrepagese')->middleware('permission:fshijmenyrepagese');

    // Kategorite e artikullit.
    Route::get('/parametra/kategoriartikulli', 'App\Http\Controllers\Parametrat\KatArtikulli@krijoKatArtikulli')->name('krijokategoriartikulli')->middleware('permission:listokategoriartikulli');
    Route::get('/parametra/listokategoriartikulli', 'App\Http\Controllers\Parametrat\KatArtikulli@listoKatArtikulli')->name('listokategoriartikulli')->middleware('permission:listokategoriartikulli');
    Route::post('/parametra/kategoriartikulli', 'App\Http\Controllers\Parametrat\KatArtikulli@shtoKatArtikulli')->name('shtokategoriartikulli')->middleware('permission:shtokategoriartikulli');
    Route::patch('/parametra/kategoriartikulli', 'App\Http\Controllers\Parametrat\KatArtikulli@perditesokatArtikulli')->name('perditesokategoriartikulli')->middleware('permission:perditesokategoriartikulli');
    Route::delete('/parametra/kategoriartikulli', 'App\Http\Controllers\Parametrat\KatArtikulli@fshijKatArtikulli')->name('fshijkategoriartikulli')->middleware('permission:fshijkategoriartikulli');

    // Monedhat.
    Route::get('/parametra/monedhat', 'App\Http\Controllers\Parametrat\Monedhat@krijoMonedhe')->name('krijomonedhat')->middleware('permission:listomonedhat');
    Route::get('/parametra/monedhat/{kodi}', 'App\Http\Controllers\Parametrat\Monedhat@merrMonedhen')->name('listomonedhatkodi')->middleware('permission:listomonedhat');
    Route::get('/parametra/listomonedhat', 'App\Http\Controllers\Parametrat\Monedhat@listoMonedhat')->name('listomonedhat')->middleware('permission:listomonedhat');
    Route::post('/parametra/monedhat', 'App\Http\Controllers\Parametrat\Monedhat@shtoMonedhe')->name('shtomonedhe')->middleware('permission:shtomonedhe');
    Route::patch('/parametra/monedhat', 'App\Http\Controllers\Parametrat\Monedhat@perditesoMonedhe')->name('perditesomonedhe')->middleware('permission:perditesomonedhe');
    Route::delete('/parametra/monedhat', 'App\Http\Controllers\Parametrat\Monedhat@fshijMonedhe')->name('fshijmonedhe')->middleware('permission:fshijmonedhe');

    // Qytetet.
    Route::get('/parametra/qytetet', 'App\Http\Controllers\Parametrat\Qytetet@krijoQytet')->name('krijoqytetet')->middleware('permission:listoqytetet');
    Route::get('/parametra/listoqytetet', 'App\Http\Controllers\Parametrat\Qytetet@listoQytetet')->name('listoqytetet')->middleware('permission:listoqytetet');
    Route::post('/parametra/qytetet', 'App\Http\Controllers\Parametrat\Qytetet@shtoQytet')->name('shtoqytet')->middleware('permission:shtoqytet');
    Route::patch('/parametra/qytetet', 'App\Http\Controllers\Parametrat\Qytetet@perditesoQytet')->name('perditesoqytet')->middleware('permission:perditesoqytet');
    Route::delete('/parametra/qytetet', 'App\Http\Controllers\Parametrat\Qytetet@fshijQytet')->name('fshijqytet')->middleware('permission:fshijqytet');
    
    // Shtetet.
    Route::get('/parametra/shtetet', 'App\Http\Controllers\Parametrat\Shtetet@krijoShtet')->name('krijoshtetet')->middleware('permission:listoshtetet');
    Route::get('/parametra/listoshtetet', 'App\Http\Controllers\Parametrat\Shtetet@listoShtetet')->name('listoshtetet')->middleware('permission:listoshtetet');
    Route::post('/parametra/shtetet', 'App\Http\Controllers\Parametrat\Shtetet@shtoShtet')->name('shtoshtet')->middleware('permission:shtoshtet');
    Route::patch('/parametra/shtetet', 'App\Http\Controllers\Parametrat\Shtetet@perditesoShtet')->name('perditesoshtet')->middleware('permission:perditesoshtet');
    Route::delete('/parametra/shtetet', 'App\Http\Controllers\Parametrat\Shtetet@fshijShtet')->name('fshijshtet')->middleware('permission:fshijshtet');

    // Tvsh.
    Route::get('/parametra/tvsh', 'App\Http\Controllers\Parametrat\Tvsh@krijoTvsh')->name('krijotvsh')->middleware('permission:listotvsh');
    Route::get('/parametra/listotvsh', 'App\Http\Controllers\Parametrat\Tvsh@listoTvsh')->name('listotvsh')->middleware('permission:listotvsh');
    Route::post('/parametra/tvsh', 'App\Http\Controllers\Parametrat\Tvsh@shtoTvsh')->name('shtotvsh')->middleware('permission:shtotvsh');
    Route::patch('/parametra/tvsh', 'App\Http\Controllers\Parametrat\Tvsh@perditesoTvsh')->name('perditesotvsh')->middleware('permission:perditesotvsh');
    Route::delete('/parametra/tvsh', 'App\Http\Controllers\Parametrat\Tvsh@fshijTvsh')->name('fshijtvsh')->middleware('permission:fshijtvsh');

    // Rolet.
    Route::get('/parametra/rolet', 'App\Http\Controllers\Parametrat\Rolet@krijoRol')->name('krijorolet')->middleware('permission:krijorolet');
    Route::get('/parametra/listorolet', 'App\Http\Controllers\Parametrat\Rolet@listoRolet')->name('listorolet')->middleware('permission:listorolet');
    Route::post('/parametra/rolet', 'App\Http\Controllers\Parametrat\Rolet@shtoRolin')->name('shtorolet')->middleware('permission:krijorolet');
    Route::patch('/parametra/rolet', 'App\Http\Controllers\Parametrat\Rolet@perditesoRolin')->name('perditesorolet')->middleware('permission:perditesorolet');
    Route::delete('/parametra/rolet', 'App\Http\Controllers\Parametrat\Rolet@fshijRolin')->name('fshijrolet')->middleware('permission:fshijrolet');
    Route::get('/parametra/perditesoprivilegjetrolit/{id}', 'App\Http\Controllers\Parametrat\Rolet@perditesoPrivilegjetRolitView')->name('merrprivilegjeterolit')->middleware('permission:perditesoprivilegjetrolit');
    Route::post('/parametra/perditesoprivilegjetrolit', 'App\Http\Controllers\Parametrat\Rolet@perditesoPrivilegjetRolit')->name('perditesoprivilegjetrolit')->middleware('permission:perditesoprivilegjetrolit');
    // Privilegjet.
    Route::get('/parametra/privilegjet', 'App\Http\Controllers\Parametrat\Privilegjet@hapPrivilegjet')->name('shikoprivilegjet')->middleware('permission:shikoprivilegjet');
    Route::get('/parametra/listoprivilegjet', 'App\Http\Controllers\Parametrat\Privilegjet@listoPrivilegjet')->name('listoprivilegjet')->middleware('permission:listoprivilegjet');
    Route::post('/parametra/privilegjet', 'App\Http\Controllers\Parametrat\Privilegjet@perditesoPrivilegjin')->name('perditesoprivilegjet')->middleware('permission:perditesoprivilegjet');

    // Profili.
    Route::get('/profili/shikoprofilin', 'App\Http\Controllers\Globals\Profili@shikoProfilin')->name('shikoprofilin');
    Route::patch('/profili/perditesoprofil', 'App\Http\Controllers\Globals\Profili@perditesoProfilin')->name('perditesoprofilin');
    Route::patch('/profili/ndryshofjalekalim', 'App\Http\Controllers\Globals\Profili@ndryshoFjalekalimin')->name('ndryshofjalekalim');
    Route::post('/profili/ndryshofoto', 'App\Http\Controllers\Globals\Profili@ndryshoFoton')->name('ndryshofoto');

    // SEKSIONI I DHOMAVE
    // Parametrat.
    // Kategorite e dhomave.
    Route::get('/parametra/katdhomave', 'App\Http\Controllers\Parametrat\KategoriDhomash@krijoKategoriDhomash')->name('krijokategoridhome')->middleware('permission:listkatdhomave');
    Route::get('/parametra/listokategoridhome', 'App\Http\Controllers\Parametrat\KategoriDhomash@listoKategoriDhomash')->name('listokategoridhome')->middleware('permission:listkatdhomave');
    Route::post('/parametra/katdhomave', 'App\Http\Controllers\Parametrat\KategoriDhomash@shtoKategoriDhome')->name('shtokategoridhome')->middleware('permission:shtokatdhomave');
    Route::patch('/parametra/katdhomave', 'App\Http\Controllers\Parametrat\KategoriDhomash@perditesokatDhome')->name('perditesokategoridhome')->middleware('permission:perditesokatdhomave');
    Route::delete('/parametra/katdhomave', 'App\Http\Controllers\Parametrat\KategoriDhomash@fshijKategoriDhome')->name('fshijkategoridhome')->middleware('permission:fshijatdhomave');
    // Vaktet e rezervimit.
    Route::get('/parametra/vakterezervimi', 'App\Http\Controllers\Parametrat\VakteRezervimi@krijoVakteRezervimi')->name('krijovakterezervimi')->middleware('permission:listovaktetrezervimit');
    Route::get('/parametra/listovaktrezervimi', 'App\Http\Controllers\Parametrat\VakteRezervimi@listoVakteRezervimi')->name('listovakterezervimi')->middleware('permission:listovaktetrezervimit');
    Route::post('/parametra/vakterezervimi', 'App\Http\Controllers\Parametrat\VakteRezervimi@shtoVaktRezervimi')->name('shtovaktrezervimi')->middleware('permission:shtokatdhomave');
    Route::patch('/parametra/vakterezervimi', 'App\Http\Controllers\Parametrat\VakteRezervimi@perditesoVaktRezervimi')->name('perditesovaktrezervimi')->middleware('permission:perditesokatdhomave');
    Route::delete('/parametra/vakterezervimi', 'App\Http\Controllers\Parametrat\VakteRezervimi@fshiVaktRezervimi')->name('fshivaktrezervimi')->middleware('permission:fshijatdhomave');
    // Burimet e rezervimit.
    Route::get('/parametra/burimerezervimi', 'App\Http\Controllers\Parametrat\BurimeRezervimi@krijoBurimeRezervimi')->name('krijoburimerezervimi')->middleware('permission:listoburimerezervimi');
    Route::get('/parametra/listoburimerezervimi', 'App\Http\Controllers\Parametrat\BurimeRezervimi@listoBurimeRezervimi')->name('listoburimerezervimi')->middleware('permission:listoburimerezervimi');
    Route::post('/parametra/burimerezervimi', 'App\Http\Controllers\Parametrat\BurimeRezervimi@shtoBurimRezervimi')->name('shtoburimrezervimi')->middleware('permission:shtoburimrezervimi');
    Route::patch('/parametra/burimerezervimi', 'App\Http\Controllers\Parametrat\BurimeRezervimi@perditesoBurimRezervimi')->name('perditesoburimrezervimi')->middleware('permission:perditesoburimrezervimi');
    Route::delete('/parametra/burimerezervimi', 'App\Http\Controllers\Parametrat\BurimeRezervimi@fshijBurimRezervimi')->name('fshijburimrezervimi')->middleware('permission:fshijburimrezervimi');
    // Katet.
    Route::get('/parametra/katet', 'App\Http\Controllers\Parametrat\Katet@krijoKatet')->name('krijokatet')->middleware('permission:listkatet');
    Route::get('/parametra/listokatet/{iddyqani}', 'App\Http\Controllers\Parametrat\Katet@listoKatet')->name('listokatet')->middleware('permission:listkatet');
    Route::post('/parametra/katet', 'App\Http\Controllers\Parametrat\Katet@shtoKatin')->name('shtokatin')->middleware('permission:shtokatin');
    Route::patch('/parametra/katet', 'App\Http\Controllers\Parametrat\Katet@perditesoKatin')->name('perditesokatin')->middleware('permission:perditesokatin');
    Route::delete('/parametra/katet', 'App\Http\Controllers\Parametrat\Katet@fshijKatin')->name('fshijkatin')->middleware('permission:fshijatkatin');
    Route::post('/parametra/ndryshohapjen', 'App\Http\Controllers\Parametrat\Katet@ndryshoHapjen')->name('ndryshohapjen')->middleware('permission:perditesokatin');
    // Hoteli.
    // Dhomat.
    Route::get('/hoteli/dhomat', 'App\Http\Controllers\Hoteli\Dhomat@krijoDhomen')->name('krijodhomat')->middleware('permission:listdhomat');
    Route::get('/hoteli/merrdhomenmeid/{idDhome}', 'App\Http\Controllers\Hoteli\Dhomat@merrdDhomenMeId')->name('merrdhomenmeid')->middleware('permission:listdhomat');
    Route::get('/hoteli/merrdhomat/{idDyqani}', 'App\Http\Controllers\Hoteli\Dhomat@merrDhomatPerFilter')->name('merrdhomatperlistim')->middleware('permission:listdhomat');
    Route::post('/hoteli/dhomat', 'App\Http\Controllers\Hoteli\Dhomat@shtoDhome')->name('shtodhome')->middleware('permission:shtodhomen');
    Route::patch('/hoteli/dhomat', 'App\Http\Controllers\Hoteli\Dhomat@perditesoDhomen')->name('perditesodhomen')->middleware('permission:perditesodhomen');
    Route::delete('/hoteli/dhomat', 'App\Http\Controllers\Hoteli\Dhomat@fshijDhomen')->name('fshijdhomen')->middleware('permission:fshijatdhomen');
    Route::patch('/hoteli/ndryshogjendjenedhomes', 'App\Http\Controllers\Hoteli\Dhomat@ndryshoStatusinDhomes')->name('ndryshogjendjenedhomes')->middleware('permission:ndryshogjendjenedhomes');
    // Rezervimet.
    Route::get('/rezervimet/krijorezervime', 'App\Http\Controllers\Rezervimet\Rezervimet@krijoRezervime')->name('krijorezervime')->middleware('permission:shikokalendarinerezervimit');
    Route::get('/rezervimet/merrdhomat/{idhoteli}', 'App\Http\Controllers\Hoteli\Dhomat@merrDhomatPerKalendar')->name('merrdhomatperkalendar')->middleware('permission:shikokalendarinerezervimit');
    Route::post('/rezervimet/rezervimet', 'App\Http\Controllers\Rezervimet\Rezervimet@shtoRezervim')->name('shtorezervim')->middleware('permission:rezervodhomen');
    Route::get('/rezervimet/merrrezervimetsipasdatave/{idhoteli}/{dataFillimit}/{dataMbarimit}', 'App\Http\Controllers\Rezervimet\Rezervimet@merrRezervimetSipasDatave')->name('merrrezervimetsipasdatave')->middleware('permission:shikokalendarinerezervimit');
    Route::patch('/rezervimet/perditesoeventmedraganddrop', 'App\Http\Controllers\Rezervimet\Rezervimet@perditesoEventMeDragAndDrop')->name('perditesoeventmedraganddrop')->middleware('permission:perditesorezervimin');
    Route::get('/rezervimet/merrrezervimmeid/{idrezervimi}', 'App\Http\Controllers\Rezervimet\Rezervimet@merrRezervimMeId')->name('merrrezervimmeid')->middleware('permission:shikorezervimin');
    Route::get('/rezervimet/merrrezervimmeidperprintim/{idrezervimi}', 'App\Http\Controllers\Rezervimet\Rezervimet@merrRezervimMeIdPerPrintim')->name('merrrezervimmeidperprintim')->middleware('permission:listorezervimet');
    Route::patch('/rezervimet/rezervimet', 'App\Http\Controllers\Rezervimet\Rezervimet@perditesoRezervimin')->name('perditesorezervimin')->middleware('permission:perditesorezervimin');
    // Per te ndryshuar statusin e rezervimit.
    Route::patch('/rezervimedhoma/konfirmostatusinrezervimit', 'App\Http\Controllers\Rezervimet\RezervimDhoma@konfirmoStatusinRezervimit')->name('konfirmostatusinrezervimit')->middleware('permission:ndryshostatusinrezervimit');
    Route::patch('/rezervimedhoma/checkinstatusinrezervimit', 'App\Http\Controllers\Rezervimet\RezervimDhoma@checkinStatusinRezervimit')->name('checkinstatusinrezervimit')->middleware('permission:ndryshostatusinrezervimit');
    Route::patch('/rezervimedhoma/anullostatusinrezervimit', 'App\Http\Controllers\Rezervimet\RezervimDhoma@anulloStatusinRezervimit')->name('anullostatusinrezervimit')->middleware('permission:ndryshostatusinrezervimit');
    Route::patch('/rezervimedhoma/ikurpapaguarstatusrezervim', 'App\Http\Controllers\Rezervimet\RezervimDhoma@ikurPaPaguarStatusRezervim')->name('ikurpapaguarstatusrezervim')->middleware('permission:ndryshostatusinrezervimit');
    Route::patch('/rezervimedhoma/nepritjestatusrezervim', 'App\Http\Controllers\Rezervimet\RezervimDhoma@nePritjeStatusRezervim')->name('nepritjestatusrezervim')->middleware('permission:ndryshostatusinrezervimit');
    Route::patch('/rezervimedhoma/checkoutstatusinrezervimit', 'App\Http\Controllers\Rezervimet\RezervimDhoma@checkoutStatusinRezervimit')->name('checkoutstatusinrezervimit')->middleware('permission:ndryshostatusinrezervimit');
    // Shtojme porosi rezervimit.
    Route::get('/faturarezervimi/merrartikujt/{idDyqani}/{idKategorie}', 'App\Http\Controllers\Klientet\ShitjeShpejte@merrArtikujt')->name('merrartikujtdyqanporosirezervimi')->middleware('permission:shtoporosizervimit');
    Route::post('/faturarezervimi/shtoporosirezervimit', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@shtoPorosiRezervimit')->name('shtoporosirezervimit')->middleware('permission:shtoporosizervimit');
    Route::get('/faturarezervimi/merrrezervimmeid/{idrezervimi}', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@merrRezervimMeId')->name('merrrezervimmeidperfature')->middleware('permission:shtofaturerezervimi');
    // Shtojme fature rezervimit.
    Route::post('/faturarezervimi/gjenerofaturerezervimit', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@gjeneroFatureRezervimit')->name('gjenerofaturerezervimit')->middleware('permission:shtofaturerezervimi');
    Route::get('/faturarezervimi/merrfaturaterezervimit/{idrezervimi}', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@merrFaturatERezervimit')->name('merrfaturaterezervimit')->middleware('permission:listofaturatrezervimit');
    Route::get('/faturarezervimi/merrfaturenmeid/{idFature}', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@merrFaturenMeId')->name('merrfaturenmeidrezervimi')->middleware('permission:listofaturatrezervimit');
    // Listimi i rezervimeve.
    Route::get('/rezervimet/listorezervimet', 'App\Http\Controllers\Rezervimet\Rezervimet@listoRezervimet')->name('listorezervimet')->middleware('permission:listorezervimet');
    Route::get('/rezervimet/merrrezervimet/{startdata}/{enddata}/{hoteli}/{statusi}', 'App\Http\Controllers\Rezervimet\Rezervimet@merrRezervimet')->name('merrrezervimet')->middleware('permission:listorezervimet');
    Route::get('/rezervimedhoma/merrdhomaterezervimit/{idrezervimi}', 'App\Http\Controllers\Rezervimet\RezervimDhoma@merrDhomatERezervimit')->name('merrdhomaterezervimit')->middleware('permission:shikorezervimin');
    // Lista faturave te rezervimit.
    Route::get('/faturarezervimi/listofaturat', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@listoFaturat')->name('listofaturerezervimit')->middleware('permission:listofaturatrezervimit');
    Route::get('/faturarezervimi/merrfaturat/{startdata}/{enddata}/{idhoteli}/{gjendja}', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@merrFaturat')->name('merrfaturatrezervimeve')->middleware('permission:listofaturatrezervimit');
    Route::get('/faturarezervimi/merrtotalinefaturave/{startdata}/{enddata}/{idhoteli}/{gjendja}', 'App\Http\Controllers\Rezervimet\FaturaRezervimi@merrTotalinEFaturaveRezervimit')->name('merrtotalinefaturaverezervimit')->middleware('permission:listofaturatrezervimit');
    Route::patch('/faturarezervimi/anullofaturen', 'App\Http\Controllers\Klientet\FaturaDalese@anulloFaturen')->name('anullofaturerezervimi')->middleware('permission:anullofaturerezervimit');
    Route::patch('/faturarezervimi/rikthefatureneanuluar', 'App\Http\Controllers\Klientet\FaturaDalese@riktheAnullim')->name('riktheanullimrezervimi')->middleware('permission:riktheanullimrezervimit');
    Route::get('/faturarezervimi/shumaperpagese/{id}', 'App\Http\Controllers\Klientet\FaturaDalese@shumaPerpages')->name('shumaperpagesrezervimi')->middleware('permission:paguajfaturenrezervimit');
    Route::get('/faturarezervimi/kontrolloshumen', 'App\Http\Controllers\Klientet\FaturaDalese@kontrolloshumen')->name('kontrolloshumenrezervimi')->middleware('permission:paguajfaturenrezervimit');
    Route::patch('/faturarezervimi/paguajfaturen', 'App\Http\Controllers\Klientet\FaturaDalese@paguajFaturen')->name('paguajfaturenrezervimi')->middleware('permission:paguajfaturenrezervimit');
    // Faturat fiskale te rezervimit.
    Route::get('/faturarezervimi/faturateprintuara', 'App\Http\Controllers\Rezervimet\FaturatFiskale@listoFaturat')->name('listofaturatfiskalerezervim')->middleware('permission:listofaturatrezervimit');
    Route::get('/faturarezervimi/merrfaturatfiskale/{iddyqani}/{startdata}/{enddata}', 'App\Http\Controllers\Rezervimet\FaturatFiskale@merrFaturatFiskale')->name('merrfaturatfiskalerezervim')->middleware('permission:listofaturatrezervimit');
    Route::post('/klientet/ridergofaturenperfiskalizim', 'App\Http\Controllers\Klientet\FaturatFiskale@ridergoFaturenPerFiskalizim')->name('ridergofaturenperfiskalizim')->middleware('permission:listofaturatrezervimit');
    // Banaku i hotelit.
    Route::get('/banaku/porosirezervimi', 'App\Http\Controllers\Rezervimet\PorosiBanaku@krijoPorosiRezervimi')->name('krijoporosirezervimi')->middleware('permission:banakurezervimeve');
    Route::get('/banaku/filtrodhomatrezervuara/{iddyqani}', 'App\Http\Controllers\Rezervimet\PorosiBanaku@filtroDhomatRezervuara')->name('filtrodhomatrezervuara')->middleware('permission:banakurezervimeve');
    Route::post('/banaku/porosirezervimi', 'App\Http\Controllers\Rezervimet\PorosiBanaku@shtoPorosiRezervimi')->name('shtoporosirezervimi')->middleware('permission:banakurezervimeve');

    // Dashbordi i hotelit.
    Route::get('/dashboardhoteli/merrtegjithaveprimeterezervimeve/{iddyqani}', 'App\Http\Controllers\Globals\DashboardHoteli@merrTegjithaVeprimetERezervimeve')->name('merrtegjithaveprimeterezervimeve');
    Route::get('/dashboardhoteli/merrnumrinrezervimevesipasburimit/{iddyqani}', 'App\Http\Controllers\Globals\DashboardHoteli@merrNumrinRezervimeveSipasBurimit')->name('merrnumrinrezervimevesipasburimit');
    Route::get('/dashboardhoteli/merrdhomatezenasipaskateve/{iddyqani}', 'App\Http\Controllers\Globals\DashboardHoteli@merrDhomatEZenaSipasKateve')->name('merrdhomatezenasipaskateve');
    Route::get('/dashboardhoteli/merrcheckincheckout/{iddyqani}', 'App\Http\Controllers\Globals\DashboardHoteli@merrCheckinCheckout')->name('merrcheckincheckout');

    // Kalendar eventi.
    Route::get('/kalendari/eventet', 'App\Http\Controllers\Kalendari\KalendarEventi@shikoKalendarin')->name('shikokalendarin')->middleware('permission:shikokalendareventin');
    Route::post('/kalendari/eventet', 'App\Http\Controllers\Kalendari\KalendarEventi@shtoEventin')->name('shtoeventin')->middleware('permission:shtoeventnekalendar');
    Route::get('/kalendari/merreventetsipasdatave/{iddyqani}/{dataFillimit}/{dataMbarimit}', 'App\Http\Controllers\Kalendari\KalendarEventi@merrEventetSipasDatave')->name('merreventetsipasdatave')->middleware('permission:shikokalendareventin');
    Route::patch('/kalendari/eventet', 'App\Http\Controllers\Kalendari\KalendarEventi@peditesoEventin')->name('perditesoeventin')->middleware('permission:perditesoeventnekalendar');
    Route::delete('/kalendari/eventet', 'App\Http\Controllers\Kalendari\KalendarEventi@fshijEventin')->name('fshijeventin')->middleware('permission:fshijeventnekalendar');
    Route::patch('/kalendari/perditesoeventmedraganddrop', 'App\Http\Controllers\Kalendari\KalendarEventi@peditesoEventinMeDragAndDrop')->name('perditesoeventinmedraganddrop')->middleware('permission:perditesoeventnekalendar');
    Route::patch('/kalendari/caktivizoeventin', 'App\Http\Controllers\Kalendari\KalendarEventi@caktivizoEventin')->name('caktivizoeventin')->middleware('permission:perditesoeventnekalendar');


});

require __DIR__.'/auth.php';
