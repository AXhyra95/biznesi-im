@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="/magazina/shtohyrjedalje" autocomplete="off">
                        @csrf
                        <div class="card"  id="cardrishikomagazinen">
                            <div class="row card-header">
                                <div class="col-md-12 kokatabele">
                                    <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                    {{ __('perkthime.shtohyrjedaljenemagazine') }}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="iddyqani">{{ __('perkthime.plceemridyqanit') }}</label>
                                            <select id="iddyqani" class="form-control" name="id_dyqani">                                              
                                                @foreach ($dyqanet  as $dyqani)
                                                    <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="llojiilevizjez">{{ __('perkthime.llojiilevizjez') }}</label>
                                            <select id="llojiilevizjez" class="form-control" name="id_tipi">
                                                <option value="1" selected>{{__('perkthime.hyrjetipi')}}</option>
                                                <option value="2">{{__('perkthime.daljetipi')}}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="preventiv-row">            
                                            <table class="table table-md table-responsive">
                                                <thead>
                                                    <tr>
                                                        <th class="roundet-colona-pare" style="min-width: 120px;" scope="col">{{ __('perkthime.artikulli') }}</th>
                                                        <th style="min-width: 140px;" scope="col">{{ __('perkthime.sasiamuajvbaze') }}</th>
                                                        <th style="min-width: 140px;" class="sasiakonvertuese" scope="col">{{ __('perkthime.sasiamuajvkonvertuese') }}</th>
                                                        <th style="min-width: 130px;" scope="col">{{ __('perkthime.shenimeftr') }}</th>
                                                        <th class="roundet-colona-fundit" scope="col">{{ __('perkthime.butonhiq') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="trupitabelesartikujid">
                                                    <tr class="shtoartikuj" id="idshtoartikuj-0">
                                                        <td>
                                                            <div>
                                                                <input id="idartikull-0" type="hidden" name="id_artikull[]">                                                            
                                                                <input class="form-control" type="text" id="zgjidhartikullin-0" onclick="merrArtikujt(0)" onkeyup="zgjidhArtikullin(0)" placeholder="{{ __('perkthime.zgjidhartikulli') }}" required>
                                                                <div id="myUL-0" class="list-group kerkimi-artikuj">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <input type="hidden" id="rregullator" value="0">
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="input-group">
                                                                    <input type="number"  onClick="this.select();" step="0.00000001" class="form-control" name="sasia[]" id="sasiaftrbaze-0" required onkeyup="merrSasineBaze(0)" value="0" >
                                                                    <input id="idmaredhenja-0" type="hidden">
                                                                    <div class="input-group-append">
                                                                        <input class="input-group-text" style="max-width: 70px;" type="text" id="njesiamatesebaze-0" readonly="true">
                                                                    </div>
                                                                </div>
                                                                <span class="spampersasine-0"></span>
                                                            </div>
                                                        </td>
                                                        <td class="sasiakonvertuese">
                                                            <div class="form-group">
                                                                <div class="input-group">
                                                                    <input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia_konvertuese[]" id="sasiaftrkonveruese-0" required onkeyup="merrSasineKonvertuese(0)" value="0" >
                                                                    <div class="input-group-append">
                                                                        <input type="text" class="input-group-text" style="max-width: 70px;" id="njesiamatesekonveruese-0" readonly="true">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="input-group">
                                                                    <textarea id="pershkrimisasi-0" class="form-control" name="pershkrimi[]" style="max-height: 42px;"></textarea>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <button class="btn btn-danger" disabled><i class="fas fa-minus-circle"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div style="margin-top: -20px; margin-left: -5px;" class="row">
                                                <div class="col-md-12">
                                                    <button type="button"  class="btn btn-success" onclick="shtoartikull()"><i class="fas fa-plus"></i></button>                                        
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group">
                                    <button id="butonisubm" type="submit" class="btn btn-primary float-right">{{ __('perkthime.perfundobtm') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')

    <script>

        // Marrim nga konfigurimet nese eshte lejuar te shfaqet sasia konvertuese apo jo.
        let sasiaKonvertuese = @php echo $sasiaKonvertuese; @endphp

        if (sasiaKonvertuese ) {
            $('.sasiakonvertuese').show();
        } else {
            $('.sasiakonvertuese').hide();
        }

        $(document).ready(function() {

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                $('#iddyqani').val(localStorage.getItem("dyqanizgjedhur"));
            }

            // Kur ndryshojme dyqanin i bejme rifresh shportes se artikujve.
            $('#iddyqani').change(function (e) {
                $('.shtoartikuj').remove();
                document.getElementById("trupitabelesartikujid").innerHTML = '<tr class="shtoartikuj" id="idshtoartikuj-0"><td><div  id="tabelartikuj"><input id="idartikull-0" type="hidden" name="id_artikull[]"><input class="form-control" type="text" id="zgjidhartikullin-0" onclick="merrArtikujt(0)" onkeyup="zgjidhArtikullin(0)" placeholder="{{ __('perkthime.zgjidhartikulli') }}" class="form-control" value="" ><div id="myUL-0" class="list-group kerkimi-artikuj"></div></div></td><td><div class="form-group"><div class="input-group"><input id="idmaredhenja-0" type="hidden"><input type="number" class="form-control" onClick="this.select();" step="0.00000001" id="sasiaftrbaze-0" name="sasia[]" required onkeyup="merrSasineBaze(0)" value="0"><input type="hidden" id="rregullator" value="0"><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesebaze-0" readonly="true"></div></div></div></td><td class="sasiakonvertuese"><div class="form-group"><div class="input-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia_konvertuese[]" id="sasiaftrkonveruese-0" onkeyup="merrSasineKonvertuese(0)" value="0" ><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesekonveruese-0" readonly="true"></div></div></div></td><td><div class="form-group"><div class="input-group"><textarea id="pershkrimisasi-0" class="form-control" name="pershkrimi[]" style="max-height: 42px;"></textarea></div></div></td><td><div><button type="button" class="btn btn-danger mt-1" onclick="hiqartikull(0)" disabled><i class="fas fa-minus-circle"></i></button></div></td></tr>';
                if (sasiaKonvertuese ) {
                    $('.sasiakonvertuese').show();
                } else {
                    $('.sasiakonvertuese').hide();
                }
            });

            // Kur klikojme ne fushe heqim artikut e shfaqur si liste ter te zgjedhue gjithashtu dhe klientet.
            $('#cardrishikomagazinen').click((e) => {
                if (e.target.id) {
                    if (!e.target.id.includes('zgjidhartikullin') && !e.target.id.includes('idlistartikull')) {
                        let artikujtEShfaqur = document.getElementsByClassName("kerkimi-artikuj");
                        for (let index = 0; index < artikujtEShfaqur.length; index++) {
                            $('#' + artikujtEShfaqur[index].id).html('');
                        }
                    }
                } else {
                    let artikujtEShfaqur = document.getElementsByClassName("kerkimi-artikuj");
                    for (let index = 0; index < artikujtEShfaqur.length; index++) {
                        $('#' + artikujtEShfaqur[index].id).html('');
                    }
                }
                
            });
        });

        // Tabeia.
        // Kur klikojme butonin per te shtuar nje rresht te ri per te marre nje artikull tjeter.
        function shtoartikull() {

            let rregullator = $('#rregullator').val();
            let y = parseInt(rregullator) + 1;
            let rreshtTr = document.getElementsByClassName("shtoartikuj");
            let merrIndeksinMeTeMadh = 0;
            for (let index = 0; index < rreshtTr.length; index++) {
                const indextr = rreshtTr[index].id.split('-');
                if (parseInt(indextr[1]) > merrIndeksinMeTeMadh) {
                    merrIndeksinMeTeMadh = indextr[1];
                }
            }
            $('#idshtoartikuj-'+merrIndeksinMeTeMadh+'').after('<tr class="shtoartikuj" id="idshtoartikuj-'+y+'"><td><div  id="tabelartikuj"><input id="idartikull-'+y+'" type="hidden" name="id_artikull[]"><input class="form-control" type="text" id="zgjidhartikullin-'+y+'" onclick="merrArtikujt('+y+')" onkeyup="zgjidhArtikullin('+y+')" placeholder="{{ __('perkthime.zgjidhartikulli') }}" class="form-control" value="" ><div id="myUL-'+y+'" class="list-group kerkimi-artikuj"></div></div></td><td><div class="form-group"><div class="input-group"><input id="idmaredhenja-'+y+'" type="hidden"><input type="number" class="form-control" onClick="this.select();" step="0.00000001" id="sasiaftrbaze-'+y+'" name="sasia[]" required onkeyup="merrSasineBaze('+y+')" value="0"><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesebaze-'+y+'" readonly="true"></div></div></div></td><td class="sasiakonvertuese"><div class="form-group"><div class="input-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia_konvertuese[]" id="sasiaftrkonveruese-'+y+'" onkeyup="merrSasineKonvertuese('+y+')" value="0" ><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesekonveruese-'+y+'" readonly="true"></div></div></div></td><td><div class="form-group"><div class="input-group"><textarea id="pershkrimisasi-'+y+'" class="form-control" name="pershkrimi[]" style="max-height: 42px;"></textarea></div></div></td><td><div><button type="button" class="btn btn-danger mt-1" onclick="hiqartikull('+y+')"><i class="fas fa-minus-circle"></i></button></div></td></tr>');
            if (sasiaKonvertuese ) {
                $('.sasiakonvertuese').show();
            } else {
                $('.sasiakonvertuese').hide();
            }
            rregullator ++;
            $('#rregullator').val(rregullator);
        }

        // Tabela.
        // Kur klikojme imputin e artikullit, shfaqim pese artikujt e pare si parazgjedhje.
        function merrArtikujt(x) {

            let vlera = 'null';
            $.ajax({
                url: "/magazina/filtroartikujt/" + vlera + "/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(data) {
                    let getelement = '';
                    data.forEach(element => {
                        getelement+= '<a class="list-group-item list-group-item-action" id="idlistartikull-'+element.id+'" onclick="merridartikull('+element.id+', '+element.maredhenja+', '+"'"+ element.njeamateseshitje +"'"+','+"'"+ element.njesiamatesefurnizim +"'"+', '+x+')">'+element.artikulli+'</a>';
                    });
                    $('#myUL-'+x+'').html(getelement);
                    let artikujtEShfaqur = document.getElementsByClassName("kerkimi-artikuj");
                    for (let index = 0; index < artikujtEShfaqur.length; index++) {
                        if (artikujtEShfaqur[index].id != 'myUL-'+ x) {
                            $('#' + artikujtEShfaqur[index].id).html('');
                        }
                    }
                }
            });
        }

        // Tabela.
        //  Kur klikojme inputin e artikullit dhe i filtrajme me emer.
        function zgjidhArtikullin(x) {

            let vlera = $('#zgjidhartikullin-'+x+'').val();
            $('#myUL-'+x+'').html('');
            if (vlera.length > 0) {
                
                $.ajax({
                    url: "/magazina/filtroartikujt/" + vlera + "/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(data) {
                        let getelement = '';
                        data.forEach(element => {
                            getelement+= '<a class="list-group-item list-group-item-action" id="idlistartikull-'+element.id+'" onclick="merridartikull('+element.id+', '+element.maredhenja+', '+"'"+ element.njeamateseshitje +"'"+','+"'"+ element.njesiamatesefurnizim +"'"+', '+x+')">'+element.artikulli+'</a>';
                        });
                        $('#myUL-'+x+'').html(getelement);
                    }
                });
            }
        }

        // Tabela.
        // Kur klikojme njerin nga artikujt qe na eshte shfaqur.
        function merridartikull(id, maredhenja, njeamateseshitje, njesiamatesefurnizim, x) {

            let emerartikulli = $('#idlistartikull-'+id+'').html();
            $('#zgjidhartikullin-'+x+'').val(emerartikulli);
            $('#idartikull-'+x+'').val(id);
            $('#myUL-'+x+'').html('');

            $('#sasiaftrkonveruese-'+x+'').val(1 / maredhenja);
            $('#sasiaftrbaze-' + x).val(1);
            $('#idmaredhenja-'+x+'').val(maredhenja);
            $('#njesiamatesebaze-'+x+'').val(njeamateseshitje);
            $('#njesiamatesekonveruese-'+x+'').val(njesiamatesefurnizim);
            merrSasineBaze(x);
        }

        // Tabeia.
        // Kur vendosim sasine e artikullit.
        function merrSasineBaze(index) {
            
            let idArtikull = $('#idartikull-'+index+'').val();
            let maredhenja = $('#idmaredhenja-'+index+'').val();
            if (!idArtikull == "") {                
                let sasia = $('#sasiaftrbaze-'+index+'').val();
                $('#sasiaftrkonveruese-'+index+'').val(sasia / maredhenja);
            } else {               
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#sasiaftrbaze-'+index+'').val(1);
            }            
        }

        // Tabeia.
        // Kur vendosim sasine e artikullit.
        function merrSasineKonvertuese(index) {
            
            let idArtikull = $('#idartikull-'+index+'').val();
            let maredhenja = $('#idmaredhenja-'+index+'').val();
            if (!idArtikull == "") {
                let sasiakonvertuese = $('#sasiaftrkonveruese-'+index+'').val();
                $('#sasiaftrbaze-'+index+'').val(sasiakonvertuese * maredhenja);
                let sasiabaze = $('#sasiaftrbaze-'+index+'').val();
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#sasiaftrbaze-'+index+'').val(1);
            }
        }

        // Tabeia.
        // Kur klikojme butonin me simbolin 'minus'.
        function hiqartikull(x) {
            $('#idshtoartikuj-'+x+'').remove();
            llogaritja();
        }

    </script> 
@endsection