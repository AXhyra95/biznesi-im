@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form method="post" action="/magazina/transferomagazinen" autocomplete="off">
                        @csrf
                        <div class="card" id="cardfaturedalese">
                            <div class="card-header">
                                <div class="col-md-12 kokatabele">
                                    <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                    {{ __('perkthime.transferomagazinentitull') }}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="iddyqanidergues">{{ __('perkthime.dyqanidergues') }}</label>
                                            <select id="iddyqanidergues" class="form-control" name="id_dyqani_dergues">
                                                @foreach ($dyqanet  as $dyqani)
                                                    <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="iddyqaniprites">{{ __('perkthime.dyqaniprites') }}</label>
                                            <select id="iddyqaniprites" class="form-control" name="id_dyqani_prites">
                                                @foreach ($dyqanet  as $dyqani)
                                                    <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                @endforeach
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
                                                        <th style="min-width: 120px;" class="roundet-colona-pare" scope="col">{{ __('perkthime.artikulli') }}</th>
                                                        <th style="min-width: 140px;" scope="col">{{ __('perkthime.gjendjaaktuale') }}</th>
                                                        <th style="min-width: 140px;" scope="col">{{ __('perkthime.sasiapertransferim') }}</th>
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
                                                                    <input type="number" class="form-control" name="gjendjaAktuale[]" id="gjendjaaktuale-0" readonly required>
                                                                    <div class="input-group-append">
                                                                        <input class="input-group-text" style="max-width: 70px;" type="text" id="njesiamateseegjendjesaktuale-0" readonly="true">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group">
                                                                <div class="input-group">
                                                                    <input type="number"  onClick="this.select();" step="0.00000001" class="form-control" name="sasia[]" id="sasiaftrbaze-0" required min="0">
                                                                    <div class="input-group-append">
                                                                        <input class="input-group-text" style="max-width: 70px;" type="text" id="njesiamatesebaze-0" readonly="true">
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

        $(document).ready(function(){

            // Marrim dyqanen ne nje variabel.
            let dyqanet = @php echo $dyqanet @endphp

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                $('#iddyqanidergues').val(localStorage.getItem("dyqanizgjedhur"));
                var sel = $("select#iddyqaniprites");
                sel.find("option[value="+localStorage.getItem('dyqanizgjedhur')+"]").remove();
            }

            // Kur zgjedhim tek dyqani dergues e heqim si mundesi tek dyqani prites.
            $('#iddyqanidergues').change(function (e) {
                let optionHtml = '';
                dyqanet.forEach(dyqani => {
                    if (dyqani.id != $('#iddyqanidergues').val()) {
                        optionHtml += '<option value="'+dyqani.id+'">'+dyqani.dyqani+'</option>';
                    }
                    $('#iddyqaniprites').html(optionHtml);
                });
                $('.shtoartikuj').remove();
                document.getElementById("trupitabelesartikujid").innerHTML = '<tr class="shtoartikuj" id="idshtoartikuj-0"><td><div id="tabelartikuj"><input id="idartikull-0" type="hidden" name="id_artikull[]"><input class="form-control" type="text" id="zgjidhartikullin-0" onclick="merrArtikujt(0)" onkeyup="zgjidhArtikullin(0)" placeholder="{{ __('perkthime.zgjidhartikulli') }}" class="form-control" value="" ><input type="hidden" id="rregullator" value="0"><div id="myUL-0" class="list-group kerkimi-artikuj"></div></div></td><td><div class="form-group"><div class="input-group"><input type="number" class="form-control" name="gjendjaAktuale[]" id="gjendjaaktuale-0" readonly required><div class="input-group-append"><input class="input-group-text" style="max-width: 70px;" type="text" id="njesiamateseegjendjesaktuale-0" readonly="true"></div></div></div></td><td><div class="form-group"><div class="input-group"><input type="number" class="form-control" onClick="this.select();" step="0.00000001" id="sasiaftrbaze-0" name="sasia[]" required min="0"><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesebaze-0" readonly="true"></div></div></div></td><td><div class="form-group"><div class="input-group"><textarea id="pershkrimisasi-0" class="form-control" name="pershkrimi[]" style="max-height: 42px;"></textarea></div></div></td><td><div><button type="button" class="btn btn-danger mt-1" onclick="hiqartikull(0)" disabled><i class="fas fa-minus-circle"></i></button></div></td></tr>';
            });

            // Kur klikojme ne fushe heqim artikut e shfaqur si liste ter te zgjedhue.
            $('#cardfaturedalese').click((e) => {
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

            $('#idshtoartikuj-'+merrIndeksinMeTeMadh).after('<tr class="shtoartikuj" id="idshtoartikuj-'+y+'"><td><div  id="tabelartikuj"><input id="idartikull-'+y+'" type="hidden" name="id_artikull[]"><input class="form-control" type="text" id="zgjidhartikullin-'+y+'" onclick="merrArtikujt('+y+')" onkeyup="zgjidhArtikullin('+y+')" placeholder="{{ __('perkthime.zgjidhartikulli') }}" class="form-control" value="" ><div id="myUL-'+y+'" class="list-group kerkimi-artikuj"></div></div></td><td><div class="form-group"><div class="input-group"><input type="number" class="form-control" name="gjendjaAktuale[]" id="gjendjaaktuale-'+y+'" readonly required><div class="input-group-append"><input class="input-group-text" style="max-width: 70px;" type="text" id="njesiamateseegjendjesaktuale-'+y+'" readonly="true"></div></div></div></td><td><div class="form-group"><div class="input-group"><input type="number" class="form-control" onClick="this.select();" step="0.00000001" id="sasiaftrbaze-'+y+'" name="sasia[]" required min="0"><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesebaze-'+y+'" readonly="true"></div></div></div></td><td><div class="form-group"><div class="input-group"><textarea id="pershkrimisasi-'+y+'" class="form-control" name="pershkrimi[]" style="max-height: 42px;"></textarea></div></div></td><td><div><button type="button" class="btn btn-danger mt-1" onclick="hiqartikull('+y+')"><i class="fas fa-minus-circle"></i></button></div></td></tr>');
            rregullator ++;
            $('#rregullator').val(rregullator);
        }

        // Tabela.
        // Kur klikojme imputin e artikullit, shfaqim pese artikujt e pare si parazgjedhje.
        function merrArtikujt(x) {

            let vlera = 'null';
            $.ajax({
                url: "/magazina/filtroartikujt/" + vlera + "/" + $('#iddyqanidergues').val(),
                method: 'GET',
                success: function(data) {
                    let getelement = '';
                    data.forEach(element => {
                        getelement+= '<a class="list-group-item list-group-item-action" id="idlistartikull-'+element.id+'" onclick="merridartikull('+element.id+', '+"'"+ element.njeamateseshitje +"'"+', '+x+')">'+element.artikulli+'</a>';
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
                    url: "/magazina/filtroartikujt/" + vlera + "/" + $('#iddyqanidergues').val(),
                    method: 'GET',
                    success: function(data) {
                        let getelement = '';
                        data.forEach(element => {
                            getelement+= '<a class="list-group-item list-group-item-action" id="idlistartikull-'+element.id+'" onclick="merridartikull('+element.id+', '+"'"+ element.njeamateseshitje +"'"+', '+x+')">'+element.artikulli+'</a>';
                        });
                        $('#myUL-'+x+'').html(getelement);
                    }
                });
            }
        }

        // Tabela.
        // Kur klikojme njerin nga artikujt qe na eshte shfaqur.
        function merridartikull(id, njeamateseshitje, x) {

            $.ajax({
                url: "/magazina/merrgjendjenenjeartikulli/" + id + "/" + $('#iddyqanidergues').val(),
                method: 'GET',
                success: function(data) {
                    let emerartikulli = $('#idlistartikull-'+id+'').html();
                    $('#zgjidhartikullin-'+x+'').val(emerartikulli);
                    $('#idartikull-'+x+'').val(id);
                    $('#myUL-'+x+'').html('');

                    $('#gjendjaaktuale-' + x).val(data);
                    $('#sasiaftrbaze-' + x).prop('max', data).val(data);
                    $('#njesiamateseegjendjesaktuale-'+x+'').val(njeamateseshitje);
                    $('#njesiamatesebaze-'+x+'').val(njeamateseshitje);
                }
            });
           
        }

        // Tabeia.
        // Kur klikojme butonin me simbolin 'minus'.
        function hiqartikull(x) {
            $('#idshtoartikuj-'+x+'').remove();
        }

    </script> 
@endsection