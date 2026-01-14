@extends('layouts.app')

@section('content')
    
    <section class="section">
        <div class="section-body">
            <div class="page-content">
                <div class="card">
                    <div class="card-body">
                        <form method="post" id="shitjeeshpejteform" action="/klientet/gjeneroshitjeeshpejte" autocomplete="off">
                            @csrf
                            <div class="row no-gutters">
                                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8 articles-content">
                                    <div style="max-height: 80px; overflow: auto; background-color: #f9f7f7;">
                                        <label>
                                            <input type="radio" name="kategoriid" class="card-kategori-element" value="0" checked/>
                                            <span class="badge card-kategori">
                                                {{ __('perkthime.tegjitha') }}
                                            </span>
                                        </label>
                                        @foreach ($kategorite  as $kategoria)
                                            <label>
                                                <input type="radio" name="kategoriid" value="{{$kategoria->id}}" class="card-kategori-element" />
                                                <span class="badge card-kategori">
                                                    {{$kategoria->kategoria}}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="row no-gutters mt-2 mb-n3">
                                        <div class="col-md-7">
                                            <div class="form-group mr-1">
                                                <input type="text" id="kerkoperartikuj" placeholder="{{ __('perkthime.filterdatatable') }}" class="form-control" autofocus>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group mr-1">
                                                <select id="fitromedyqanid" name="id_dyqani" class="form-control">                                              
                                                    @foreach ($dyqanet  as $dyqani)
                                                        <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <table id="gjendjamagazines" class="table cards table-hover" width="100%">
                                        <thead>
                                            <th>{{ __('perkthime.artikulli') }}</th>
                                            <th>{{ __('perkthime.sasiagjendje') }}</th>
                                            <th>{{ __('perkthime.barkodiart') }}</th>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4" style="background-color: #f9f7f7;">
                                    <div class="calculater-content">
                                        {{-- Kur zgjedhim klientin --}}
                                        <div class="form-group position-relative">
                                            <input class="form-control" type="text" id="zgjithklientin" placeholder="{{ __('perkthime.zgjithklientin') }}" data-toggle="modal" data-target="#zgjidhklientmmodal" style="cursor: pointer" readonly>
                                            <input  type="hidden" id="id_klienti" name="id_klienti">
                                            <span class="form-clear d-none"><i class="fa fa-times"></i></span>
                                        </div>
                                        {{-- Gjendja e fatures dhe menyra pageses. --}}
                                        <div class="row no-gutters mt-n4">
                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                <div class="form-group">
                                                    <select id="gjendjafatures" name="id_gjendje" class="form-control" value="{{ old('id_gjendje') }}">
                                                        @foreach ($gjendja as $key => $gjendje)
                                                            @if ($gjendje->id == 1)
                                                                <option selected value="{{$gjendje->id}}">{{$gjendje->gjendje}} </option>
                                                            @elseif ($gjendje->id == 3)
                                                                <option value="{{$gjendje->id}}">{{$gjendje->gjendje}} </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                <div class="form-group" id="containetmenyrepagese">
                                                    <select id="menyrapageses" name="id_tip_pagese" class="form-control" value="{{ old('id_tip_pagese') }}">
                                                        @foreach ($menyra_pageses as $key => $menyre_pagese)
                                                            @if ($key == 0)
                                                                <option selected value="{{$menyre_pagese->id}}">{{$menyre_pagese->pershkrimi_pageses}} </option>
                                                            @else 
                                                                <option value="{{$menyre_pagese->id}}">{{$menyre_pagese->pershkrimi_pageses}} </option>
                                                            @endif                                                                                
                                                        @endforeach
                                                    </select>
                                                </div>                
                                            </div>
                                        </div>
                                        {{-- Monedha --}}
                                        <div class="form-group mt-n4">
                                            <div class="input-group">
                                                <select id="idmonedha" name="id_monedhe" class="form-control" value="{{ old('id_monedhe') }}">
                                                    @foreach ($monedha as $key => $monedh)
                                                        <option value="{{$monedh->id}}">{{$monedh->kodi}}</option>
                                                    @endforeach
                                                </select>
                                                <div class="input-group-append">
                                                    <input class="input-group-text" onClick="this.select();" style="max-width: 100px;" type="number" id="kursi_kembimit" name="kursi_kembimit">
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Elementi i cili mban shporten e artikujve --}}
                                        <ul class="list-group mt-n3" id="accordion" style="border-top: 3px solid rgb(199, 198, 198);">
                                            <li class="list-group-item text-center" style="background-color: #eeeeee; border: none;" id="lipaartikull">
                                                {{ __('perkthime.asnjeartikull') }}
                                            </li>
                                            <div class="row" id="totalifatures">
                                                <div class="col-md-12">
                                                    <input id="shumatotale" type="hidden" name="total" value="0">
                                                    <input id="nentotalipatvsh" type="hidden" name="nentotal_patvsh">
                                                    <input type="hidden" id="nentotali" name="nentotal">
                                                    <input type="hidden" id="idzbritjeextra" name="zbritja_ekstra" value="0">
                                                </div>
                                            </div>
                                        </ul>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-8">
                                            {{-- Inputi ku vendoset shuma e monedhes. --}}
                                            <div class="form-group ml-2">
                                                <input class="form-control" type="number" onClick="this.select();" id="shumamonedhes" value="0.00">
                                                <input type="hidden" name="eshte_fiskale" id="eshtefiskaleid">
                                            </div>
                                        </div>
                                        <div class="col-md-4 mt-n1">
                                            <div>{{ __('perkthime.kusuri') }}</div>
                                            <div id="labelkusuri">0.00</div>
                                        </div>
                                    </div>
                                    @if (!Auth::user()->fiskal_token)
                                        {{-- Butoni pageses. --}}
                                        <button type="button" onclick="gjeneroFaturen()" class="btn btn-primary btn-lg ml-2 mb-1 gjenero-faturen-buton-pa-printim" id="gjenerofaturen" disabled>
                                            {{ __('perkthime.paguajshitjeshpejt') }}
                                            <b id="labelshumatotale"> (0.00 <span class="monedha-zgjedhur"></span>)</b>
                                        </button>
                                    @else
                                        <div class="row no-gutters">
                                            <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10">
                                                {{-- Butoni pageses. --}}
                                                <button type="button" onclick="gjeneroFaturen()" class="btn btn-primary btn-lg ml-2 mb-1 gjenero-faturen-buton" id="gjenerofaturen" disabled>
                                                    {{ __('perkthime.paguajshitjeshpejt') }}
                                                    <b id="labelshumatotale"> (0.00 <span class="monedha-zgjedhur"></span>)</b>
                                                </button>
                                            </div>
                                            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                                <button id="printofaturenbuton" type="button" onclick="fiskalizoFaturen()" class="btn btn-lg mb-1 gjenero-faturen-buton" style="background-color: #1c5376; color: #fff" disabled>
                                                    <i class="fa fa-print" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal me numra per te vendosur sasine apo cmimin -->
    <div class="modal fade" id="tastjerenumra" tabindex="-1" role="dialog" aria-labelledby="titulmodaltastjerenumra" aria-hidden="true">
        <div class="modal-dialog" id="tastjerenumradocument" role="document">
            <div class="modal-content">
                <div class="modal-header justify-content-center bg-primary">
                    <h5 id="titulmodaltastjerenumra" class="modal-title titullimodal"></h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <input type="hidden" id="idartikullitastjere">
                                <input type="hidden" id="tipiveprimitmetastjeren">
                                <input id="vleratastjere" type="text" onClick="this.select();" step="0.00000001" class="form-control" style="text-align:center; font-size: 24px;">
                            </div>
                        </div>
                    </div>
                    <div class="key-container">
                        @foreach ([1,2,3,4,5,6,7,8,9] as $key => $n)
                            <div onclick="vendosVlerenETastjeres({{$n}})">
                                <div class="key" id="elementbuton{{$n}}">
                                    {{$n}}
                                </div>
                            </div>
                        @endforeach
                        <div onclick="vendosVlerenETastjeres('pike')">
                            <div class="key" id="elementbutonpike">
                                .
                            </div>
                        </div>
                        <div onclick="vendosVlerenETastjeres(0)">
                            <div class="key" id="elementbuton0">
                                0
                            </div>
                        </div>
                        <div onclick="vendosVlerenETastjeres('hiq')">
                            <div class="key" id="elementbutonhiq">
                                <img src="{{asset('public/img/ibackspace.png')}}"  style="width: 30px;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModal()">{{ __('perkthime.mbyllmodal') }}</button>
                    <button  type="submit" class="btn btn-primary" onclick="konfirmoModalinTastjere()">{{ __('perkthime.konfirmosasine') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal i cili shfaq tabelen e klienteve per te filtruar nje klient -->
    <div class="modal fade" id="zgjidhklientmmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close mb-1" onclick="anulloFiltriminEKlientit()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="form-group mb-0 mt-n1">
                        <input type="text" id="kerkoperklient" placeholder="{{ __('perkthime.filtronjeklient') }}" class="form-control form-control-lg" style="border: 3px solid #0f93a4;" autofocus>
                    </div>
                    <table id="tabelaklientitperfilter" class="table table-hover" width="100%">
                        <thead>
                            <th>{{ __('perkthime.emriklientit') }}</th>
                            <th>{{ __('perkthime.mbiemriklientit') }}</th>
                            <th>{{ __('perkthime.numripersonal') }}</th>
                            <th>{{ __('perkthime.emailprd') }}</th>
                            <th>{{ __('perkthime.qytetiop') }}</th>
                        </thead>
                        <tbody style="cursor:pointer">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    <script>

        // Mbushim nje vektor javascript me monedha.
        let monedhat = @php echo $monedha; @endphp

        // Marrim mendyrat e pageses.
        let menyraPagesave = @php echo $menyra_pageses; @endphp

        let dyqanet = @php echo $dyqanet; @endphp

        $(document).ready(function () {

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                let merrDyqanin = dyqanet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
                if (merrDyqanin) {
                    $('#fitromedyqanid').val(merrDyqanin.id);
                } else {
                    $('#fitromedyqanid').val(dyqanet[0].id);
                    localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
                }
            } else {
                $('#fitromedyqanid').val(dyqanet[0].id);
                localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
            }

            // Vendosim ne sistem monedhen qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("monedhazgjedhur")) { 
                let merrMonedhen = monedhat.find(monedha => {return monedha.id == localStorage.getItem("monedhazgjedhur")});
                $('.monedha-zgjedhur').html(merrMonedhen ? merrMonedhen.kodi : monedhat[0].kodi);
                $('#idmonedha').val(merrMonedhen ? merrMonedhen.id : monedhat[0].id);
            } else {
                $('#idmonedha').val(monedhat[0].id);
                $('.monedha-zgjedhur').html(monedhat[0].kodi);
                localStorage.setItem("monedhazgjedhur", monedhat[0].id);
            }

            // Vendosim ne sistem gjendjen e fatures qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("gjendjafatures")) {
                $('#gjendjafatures').val(localStorage.getItem("gjendjafatures"));
                if ($('#gjendjafatures').val() == 3) {
                    $('#menyrapageses').val(menyraPagesave[0].id);
                    $('#menyrapageses').prop('disabled', false);
                }
                if ($('#gjendjafatures').val() == 1) {
                    $('#menyrapageses').val('');
                    $('#menyrapageses').prop('disabled', true);
                }
            } else {
                $('#gjendjafatures').val(3);
                $('#menyrapageses').val(menyraPagesave[0].id);
                $('#menyrapageses').prop('disabled', false);
                localStorage.setItem("gjendjafatures", $('#gjendjafatures').val());
            }

            // Kur ndryshojme gjendjen e fatures.
            $('#gjendjafatures').change(function (e) {
                localStorage.setItem("gjendjafatures", $('#gjendjafatures').val());
                if ($('#gjendjafatures').val() == 3) {
                    $('#menyrapageses').val(menyraPagesave[0].id);
                    $('#menyrapageses').prop('disabled', false);
                }
                if ($('#gjendjafatures').val() == 1) {
                    $('#menyrapageses').val('');
                    $('#menyrapageses').prop('disabled', true);
                }
            });

            // Vendoset ne sfond monedha e parazgjedhur.
            monedhat.forEach(mon => {
                if($('#idmonedha').val() == mon.id) {
                    $('#kursi_kembimit').val(mon.kursi_kembimit);
                    if (mon.kodi == 'ALL') {
                        $('#kursi_kembimit').prop('readonly', true);                        
                    }
                }
            });

            // Kur ndryshjme monedhen.
            $('#idmonedha').change(function (e) {
                localStorage.setItem("monedhazgjedhur", $('#idmonedha').val());
                // Marrim monedhen.
                let merrMonedhen = monedhat.find(monedha => {return monedha.id == $('#idmonedha').val()});
                $('#kursi_kembimit').val(merrMonedhen.kursi_kembimit);

                if (merrMonedhen.kodi == 'ALL') {
                    $('#kursi_kembimit').prop('readonly', true);                        
                } else {
                    $('#kursi_kembimit').prop('readonly', false);
                }
                $('.monedha-zgjedhur').html(merrMonedhen.kodi);
                let artikujt = document.getElementsByClassName('id-artikullit');
                for (const artikulli of artikujt) {
                    let sasia = $('#sasia-'+artikulli.value).val();
                    let cmimiAll = $('#cmiminall-'+artikulli.value).val();
                    let cmimiVjeter = $('#cmimi-'+artikulli.value).val();
                    let cmimiRi = (cmimiAll / merrMonedhen.kursi_kembimit);
                    $('#cmimilabel-'+artikulli.value).html(formatPrice(cmimiRi));
                    let zbritjaVjeter =  $('#zbritja-'+artikulli.value).val();
                    let zbritjaRe = parseFloat(zbritjaVjeter) * parseFloat(cmimiRi) / parseFloat(cmimiVjeter);
                    $('#labelzbritjaartikullit-'+artikulli.value).html(zbritjaRe > 0 ? '(' + formatPrice(zbritjaRe) +')' : "");
                    let tvsh = $('#vleratvsh-'+artikulli.value).val();
                    let cmimiPaTvsh = cmimiRi / (1 + (tvsh / 100));
                    $('#cmimipatvsh-'+artikulli.value).val(formatPrice(cmimiPaTvsh));
                    $('#cmimi-'+artikulli.value).val(formatPrice(cmimiRi));
                    $('#zbritja-'+artikulli.value).val(formatPrice(zbritjaRe));
                    let totali = cmimiRi * parseFloat(sasia) - zbritjaRe;
                    $('#labeltotali-'+artikulli.value).html(formatPrice(totali));
                    let totaliPaTvsh = totali / (1 + (tvsh / 100));
                    $('#totali-'+artikulli.value).val(formatPrice(totali));
                    $('#totalvlerapatvsh-'+artikulli.value).val(formatPrice(totaliPaTvsh));
                }
                llogaritTotalin();
            });

            // Kur ndryshojme kursin e kembimit.
            $('#kursi_kembimit').keyup(function(event) {
                // Marrim artikujt.
                let artikujt = document.getElementsByClassName('id-artikullit');
                for (const artikulli of artikujt) {
                    let sasia = $('#sasia-'+artikulli.value).val();
                    let cmimiAll = $('#cmiminall-'+artikulli.value).val();
                    let cmimiVjeter = $('#cmimi-'+artikulli.value).val();
                    let cmimiRi = (cmimiAll / parseFloat($('#kursi_kembimit').val()));
                    $('#cmimilabel-'+artikulli.value).html(formatPrice(cmimiRi));
                    let zbritjaVjeter =  $('#zbritja-'+artikulli.value).val();
                    let zbritjaRe = parseFloat(zbritjaVjeter) * parseFloat(cmimiRi) / parseFloat(cmimiVjeter);
                    $('#labelzbritjaartikullit-'+artikulli.value).html(zbritjaRe > 0 ? '(' + formatPrice(zbritjaRe) +')' : "");
                    let tvsh = $('#vleratvsh-'+artikulli.value).val();
                    let cmimiPaTvsh = cmimiRi / (1 + (tvsh / 100));
                    $('#cmimipatvsh-'+artikulli.value).val(formatPrice(cmimiPaTvsh));
                    $('#cmimi-'+artikulli.value).val(formatPrice(cmimiRi));
                    $('#zbritja-'+artikulli.value).val(formatPrice(zbritjaRe));
                    let totali = cmimiRi * parseFloat(sasia) - zbritjaRe;
                    $('#labeltotali-'+artikulli.value).html(formatPrice(totali));
                    let totaliPaTvsh = totali / (1 + (tvsh / 100));
                    $('#totali-'+artikulli.value).val(formatPrice(totali));
                    $('#totalvlerapatvsh-'+artikulli.value).val(formatPrice(totaliPaTvsh));
                }
                llogaritTotalin();
            });

            //Inicializon tabelen e gjendjes se magazines
            let tabelaArtikujve = $('#gjendjamagazines').DataTable({
                language: {
                    search: "",
                    emptyTable: "{{ __('perkthime.skatedhenanetabele') }}",
                    info: "{{ __('perkthime.poshfaqen') }} _START_ {{ __('perkthime.deri') }} _END_ {{ __('perkthime.nga') }} _TOTAL_  {{ __('perkthime.hyrje') }}",
                    infoEmpty: "{{ __('perkthime.infoshfaq0nga0') }}",
                    lengthMenu:"{{ __('perkthime.shfaq') }} _MENU_ {{ __('perkthime.hyrje') }}",
                    zeroRecords: "{{ __('perkthime.nukugjendasjerekord') }}",
                    infoFiltered:"({{ __('perkthime.filtruarnga') }} _MAX_ {{ __('perkthime.hyrjenetotal') }})",
                    loadingRecords: "{{ __('perkthime.pongarkohen') }}",
                    paginate: {
                        first: "{{ __('perkthime.epara') }}",
                        last: "{{ __('perkthime.efundit') }}",
                        next: "{{ __('perkthime.tjetra') }}",
                        previous: "{{ __('perkthime.emëparshme') }}"
                    },
                    select: {
                        rows: "%d {{ __('perkthime.rreshtateselektruar') }}"
                    }
                },
                processing: true,
                serverSide: true,
                ajax: {
                    url: "/klientet/merrartikujt/" + $('#fitromedyqanid').val() + '/' + $("input[name=kategoriid]:checked").val()
                },
                lengthMenu: [
                    [50, 100, -1],
                    [50, 100, '{{ __('perkthime.tegjithe') }}']
                ],
                "bLengthChange" : false,
                scrollCollapse: true,
                // scrollY: '350px',
                ordering: false,
		        autoWidth: true,
                columns: [
                    {
                        data: 'artikulli',
                        name: 'artikujt.artikulli',
                        'className': 'emri-artikullit',
                        'render': function(data, type, full, meta){
                            return '<div class="emri-artikullit-strukture">'+data+'</div><div>'+formatPrice(full.cmimi_ref_dalje)+ ' '+full.kodi+'</div>';
                        }
                    },
                    {
                        data: 'sasiaGjendje',
                        name: 'sasiaGjendje',
                        'render': function(data, type, full, meta){
                            let html = "";
                            if (data > 0) {
                                html += '<i class="fa fa-cart-arrow-down" aria-hidden="true"> </i><span class="ml-2 statusfature2">'+data+' '+full.simboli+'</span>';
                            } else if(data == 0) {
                                html += '<i class="fa fa-cart-arrow-down" aria-hidden="true"> </i><span class="ml-2 statusfature3">'+data+' '+full.simboli+'</span>';
                            } else if(data < 0) {
                                html += '<i class="fa fa-cart-arrow-down" aria-hidden="true"> </i><span class="ml-2 statusfature1">'+data+' '+full.simboli+'</span>';
                            }
                            return html;
                        }
                    },
                    {
                        data: 'barkodi',
                        name: 'artikujt.barkodi',
                        'className': 'barkodi-artikullit',
                        'render': function(data, type, full, meta){
                            let html = "";
                            if (data) {
                                html = '<i class="fa fa-barcode" aria-hidden="true"></i><label class="ml-2">'+ data.substring(0, 23) +'</label>';
                            } else {
                                html = '<i class="fa fa-barcode" aria-hidden="true"></i><label class="ml-2">--</label>';
                            }
                            return html;
                        }
                    }
                ]
            });

            // Kur klikojme nje artikull.
            $('#gjendjamagazines tbody').on( 'click', 'tr', async function (row) {
                var artikulli = $('#gjendjamagazines').DataTable().row(this).data();
                await shtoArtikullNeShporte(artikulli)
            });

            // Ve ne pune inputin kur kerkojme me emer artikulli.
            $('#kerkoperartikuj').keyup(async function() {
                await tabelaArtikujve.search($(this).val()).draw();
                setTimeout(() => {
                    console.log(tabelaArtikujve.context[0].aoData);
                }, 500);
            });

            // Kur zgjedhim me kategori.
            $("input[name=kategoriid]").click(function() {
                tabelaArtikujve.ajax.url("/klientet/merrartikujt/" + $('#fitromedyqanid').val() + '/' + $("input[name=kategoriid]:checked").val()).load();
            });

            // Kur filtrojme me dyqan.
            $('#fitromedyqanid').change(function (e) {
                localStorage.setItem("dyqanizgjedhur", $('#fitromedyqanid').val());
                tabelaArtikujve.ajax.url("/klientet/merrartikujt/" + $('#fitromedyqanid').val() + '/' + $("input[name=kategoriid]:checked").val()).load();
            });

            //Inicializon tabelen e klienteve per filter.
            let tabelaKlienteve = $('#tabelaklientitperfilter').DataTable({
                language: {
                    search: "",
                    emptyTable: "{{ __('perkthime.skatedhenanetabele') }}",
                    info: "{{ __('perkthime.poshfaqen') }} _START_ {{ __('perkthime.deri') }} _END_ {{ __('perkthime.nga') }} _TOTAL_  {{ __('perkthime.hyrje') }}",
                    infoEmpty: "{{ __('perkthime.infoshfaq0nga0') }}",
                    lengthMenu:"{{ __('perkthime.shfaq') }} _MENU_ {{ __('perkthime.hyrje') }}",
                    zeroRecords: "{{ __('perkthime.nukugjendasjerekord') }}",
                    infoFiltered:"({{ __('perkthime.filtruarnga') }} _MAX_ {{ __('perkthime.hyrjenetotal') }})",
                    loadingRecords: "{{ __('perkthime.pongarkohen') }}",
                    paginate: {
                        first: "{{ __('perkthime.epara') }}",
                        last: "{{ __('perkthime.efundit') }}",
                        next: "{{ __('perkthime.tjetra') }}",
                        previous: "{{ __('perkthime.emëparshme') }}"
                    },
                    select: {
                        rows: "%d {{ __('perkthime.rreshtateselektruar') }}"
                    }
                },
                "bLengthChange":false,
                "bSort":false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "/klientet/filtroklientet/" + localStorage.getItem("dyqanizgjedhur")
                },
                columns: [
                    {
                        data: 'emer',
                        name: 'klientet.emer'
                    },
                    {
                        data: 'mbiemer',
                        name: 'klientet.mbiemer'
                    },
                    {
                        data: 'nipti',
                        name: 'klientet.nipti'
                    },
                    {
                        data: 'adresa',
                        name: 'klientet.adresa'
                    },
                    {
                        data: 'qyteti_text',
                        name: 'klientet.qyteti'
                    }
                ]
            });

            // Kur klikojme nje klinent
            $('#tabelaklientitperfilter tbody').on( 'click', 'tr', function () {
                let client = tabelaKlienteve.row( this ).data();
                $('#zgjithklientin').val(client.emer+ ' '+client.mbiemer );
                $('#id_klienti').val(client.id);
                anulloFiltriminEKlientit();
            });

             // Ve ne pune inputin kur kerkojme me emer klienti.
            $('#kerkoperklient').keyup(function() {
                tabelaKlienteve.search($(this).val()).draw();
            });

            // Kur hapim modalin per filtrimin e klientit e vendosim fokusin tek inputi i filtrimit.
            $('#zgjidhklientmmodal').on('shown.bs.modal', function() {
                $('#kerkoperklient').trigger('focus');
            });

            // Vendos ose heq mundesin per te hequr klientin nga inputi.
            $('.position-relative :input').on('keydown focus', function() {
                if ($(this).val().length > 0) {
                    $(this).nextAll('.form-clear').removeClass('d-none');
                }
            }).on('keydown keyup blur', function() {
                if ($(this).val().length === 0) {
                    $(this).nextAll('.form-clear').addClass('d-none');
                }
            });
            $('.form-clear').on('click', function() {
                $(this).addClass('d-none').prevAll(':input').val('');
                $('#id_klienti').val("");
            });
        });


        // Mbyll modalin per te listuar klientet dhe per te zgjedhur nje per shitje.
        function anulloFiltriminEKlientit() {
            $('#zgjidhklientmmodal').modal('hide');
        }

        // Shton artikullin ne shporte.
        async function shtoArtikullNeShporte(artikulli) {

            // Nese artikulli nuk eshte shtuar ne shporte atehere e shtojme artikullin.
            if (!$('#idartikulli-'+artikulli.id).val()) {
                let merrMonedhenEArtikullit = monedhat.find(monedha => {return monedha.id == artikulli.id_monedha});
                let merrMonedhenNeShitje = monedhat.find(monedha => {return monedha.id == $('#idmonedha').val()});

                let llogaritCmiminNeAll = 0;
                let llogaritjaCmimit = 0;
                if (merrMonedhenEArtikullit.kodi != merrMonedhenNeShitje.kodi) {
                    llogaritCmiminNeAll = parseFloat(artikulli.cmimi_ref_dalje) * parseFloat(merrMonedhenEArtikullit.kursi_kembimit);
                    llogaritjaCmimit = parseFloat(llogaritCmiminNeAll) / parseFloat($('#kursi_kembimit').val());
                } else {
                    llogaritCmiminNeAll = parseFloat(artikulli.cmimi_ref_dalje) * parseFloat($('#kursi_kembimit').val());
                    llogaritjaCmimit = artikulli.cmimi_ref_dalje;
                }
                let cmimiPaTvsh = (llogaritjaCmimit / (1 + (parseFloat(artikulli.vleratvsh) / 100))).toFixed(2)
                let sasia = 1;
                let totali = llogaritjaCmimit;
    
                $('#totalifatures').before(`
                    <li class="list-group-item lista-artikujve" style="border-bottom: 2px solid lightgrey;" id="liartikulli-${artikulli.id}">
                        <div class="row mt-n2">
                            <div class="col-md-8" id="heading-${artikulli.id}" data-toggle="collapse" data-target="#collapse-${artikulli.id}" aria-expanded="true" aria-controls="collapse-${artikulli.id}">
                                <input type="hidden" class="id-artikullit" name="id_artikulli[]" id="idartikulli-${artikulli.id}" value="${artikulli.id}">
                                ${artikulli.artikulli.substring(0, 30)}
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn btn-sm btn-outline-secondary btn-floating float-right" onclick="hiqeArtikullin(${artikulli.id})">
                                    <i class="fa fa-trash"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success btn-floating float-right" onclick="rriteSasine(${artikulli.id})">
                                    <i class="fa fa-plus"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-floating float-right" onclick="zbriteSasine(${artikulli.id})">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row mb-n4 mt-n1">
                            <div class="col-md-8">
                                <label id="sasialabel-${artikulli.id}">${sasia}</label>
                                <label id="njesia-${artikulli.id}">${artikulli.simboli}</label> X 
                                <span class="monedha-zgjedhur">${merrMonedhenNeShitje.kodi}</span> 
                                <label id="cmimilabel-${artikulli.id}">${formatPrice(llogaritjaCmimit)}</label>
                                <label id="labelzbritjaartikullit-${artikulli.id}"></label>
                                <input type="hidden" name="sasia[]" id="sasia-${artikulli.id}" value="${sasia}">
                                <input type="hidden" id="vleratvsh-${artikulli.id}" value="${artikulli.vleratvsh}">
                                <input type="hidden" id="cmiminall-${artikulli.id}" value="${llogaritCmiminNeAll}">
                                <input type="hidden" name="cmimi_patvsh[]" id="cmimipatvsh-${artikulli.id}" value="${cmimiPaTvsh}">
                                <input type="hidden" name="cmimi[]" id="cmimi-${artikulli.id}" value="${llogaritjaCmimit}">
                                <input type="hidden" name="zbritje[]" id="zbritja-${artikulli.id}" value="0">
                            </div>
                            <div class="col-md-4">
                                <b class="float-right"><span class="monedha-zgjedhur">${merrMonedhenNeShitje.kodi}</span> <label id="labeltotali-${artikulli.id}"> ${formatPrice(totali)}</label></b>
                                <input type="hidden" class="totalitable" id="totali-${artikulli.id}" name="total_artikull[]" value="${totali}">
                                <input type="hidden" class="totalipatvshtable" id="totalvlerapatvsh-${artikulli.id}" name="total_artikull_patvsh[]" value="${cmimiPaTvsh}">
                            </div>
                        </div>
                        <div id="collapse-${artikulli.id}" class="collapse" aria-labelledby="heading-${artikulli.id}" data-parent="#accordion">
                            <div class="row mt-3 mb-n2">
                                <div class="col-md-4 text-center py-1 border-col" onclick="hapModalTastiere(${artikulli.id}, 'sasia')">
                                    {{ __('perkthime.sasiaart') }}
                                </div>
                                <div class="col-md-4 text-center py-1 border-col" onclick="hapModalTastiere(${artikulli.id}, 'cmimi')">
                                    {{ __('perkthime.cmimishitjeshp') }}
                                </div>
                                <div class="col-md-4 text-center py-1 border-col-zb" onclick="hapModalTastiere(${artikulli.id}, 'zbritja')">
                                    {{ __('perkthime.zbritjaftr') }}
                                </div>
                            </div>
                        </div>
                    </li>
                `)
            } else { // Nese artikulli eshte shtuar ne shporte atehere modifikojme vetem sasine.
                let sasiaArtikullit = parseFloat($('#sasia-'+artikulli.id).val()) + 1;
                let cmimiArtikullit = parseFloat($('#cmimi-'+artikulli.id).val());
                let vleratvsh = parseFloat($('#vleratvsh-'+artikulli.id).val());

                let zbritjaArtikullit = parseFloat($('#zbritja-'+artikulli.id).val());
                $('#sasia-'+artikulli.id).val(sasiaArtikullit);
                $('#sasialabel-'+artikulli.id).html(sasiaArtikullit);
                let totali = sasiaArtikullit * cmimiArtikullit - zbritjaArtikullit;
                let totalvlerapatvsh = (totali / (1 + (vleratvsh / 100))).toFixed(2)
                $('#totali-'+artikulli.id).val(totali);
                $('#totalvlerapatvsh-'+artikulli.id).val(totalvlerapatvsh);
                $('#labeltotali-'+artikulli.id).html(formatPrice(totali));
            }
            llogaritTotalin();
        }

        // Kur klikojme butonin minus per zbritjen e sasise se artikullit.
        function zbriteSasine(idArtikulli) {
            if (parseFloat($('#sasia-'+idArtikulli).val()) > 1) {
                let sasiaArtikullit = parseFloat($('#sasia-'+idArtikulli).val()) -1;
                let cmimiArtikullit = parseFloat($('#cmimi-'+idArtikulli).val());
                let zbritjaArtikullit = parseFloat($('#zbritja-'+idArtikulli).val());
                $('#sasia-'+idArtikulli).val(sasiaArtikullit);
                $('#sasialabel-'+idArtikulli).html(sasiaArtikullit);
                let totali = sasiaArtikullit * cmimiArtikullit - zbritjaArtikullit;
                let vleratvsh = parseFloat($('#vleratvsh-'+idArtikulli).val());
                let totalvlerapatvsh = (totali / (1 + (vleratvsh / 100))).toFixed(2);
                $('#totalvlerapatvsh-'+idArtikulli).val(totalvlerapatvsh);
                $('#totali-'+idArtikulli).val(totali);
                $('#labeltotali-'+idArtikulli).html(formatPrice(totali));
                llogaritTotalin();
            }
        }

        // Kur klikojme butonin plus per rritjen e sasise se artikullit.
        function rriteSasine(idArtikulli) {
            let sasiaArtikullit = parseFloat($('#sasia-'+idArtikulli).val()) +1;
            let cmimiArtikullit = parseFloat($('#cmimi-'+idArtikulli).val());
            let zbritjaArtikullit = parseFloat($('#zbritja-'+idArtikulli).val());
            $('#sasia-'+idArtikulli).val(sasiaArtikullit);
            $('#sasialabel-'+idArtikulli).html(sasiaArtikullit);
            let totali = sasiaArtikullit * cmimiArtikullit - zbritjaArtikullit;
            let vleratvsh = parseFloat($('#vleratvsh-'+idArtikulli).val());
            let totalvlerapatvsh = (totali / (1 + (vleratvsh / 100))).toFixed(2);
            $('#totalvlerapatvsh-'+idArtikulli).val(totalvlerapatvsh);
            $('#totali-'+idArtikulli).val(totali);
            $('#labeltotali-'+idArtikulli).html(formatPrice(totali));
            llogaritTotalin();
        }

        // Heqim nje artikull.
        function hiqeArtikullin(idArtikulli) {
            $("#liartikulli-"+ idArtikulli).remove();
            llogaritTotalin();
        }

        // Hapim modalin e tastjeres per te vendosur sasine.
        function hapModalTastiere(idArtikulli, tipi) {
            if(tipi == 'sasia') $('#titulmodaltastjerenumra').html("{{ __('perkthime.vendossasine') }}");
            else if(tipi == 'cmimi') $('#titulmodaltastjerenumra').html("{{ __('perkthime.vendoscmimin') }}");
            else if(tipi == 'zbritja') $('#titulmodaltastjerenumra').html("{{ __('perkthime.vendoszbritjen') }}");
            $('#tipiveprimitmetastjeren').val(tipi);
            $('#tastjerenumra').on('shown.bs.modal', function () {
                $('#vleratastjere').trigger('focus')
            });
            $('#idartikullitastjere').val(idArtikulli);
            $('#tastjerenumra').modal('show');
        }

        // Mbyll modalin e tastjeres.
        function mbyllModal() {
            $('#vleratastjere').val('');
            $('#titulmodaltastjerenumra').html('');
            $('#idartikullitastjere').val('');
            $('#tastjerenumra').modal('hide');
        }

        // Kur klikohen butonat e tastjeres per te ndryshuar sasine ose cmimin dhe zbritjen.
        function vendosVlerenETastjeres(vlera) {

            $('#elementbuton'+vlera).addClass("active-pass");

            $('#vleratastjere').trigger('focus');
            let merrVleren;
            if (vlera != 'pike' && vlera != 'hiq') {
                merrVleren = $('#vleratastjere').val() + vlera;
                $('#vleratastjere').val(merrVleren);
            } else if(vlera == 'pike') {
                let kaPike = false;
                for (const karakter of $('#vleratastjere').val()) {
                    if (karakter == '.') {
                        kaPike = true;
                    }
                }
                if (!kaPike) {
                    merrVleren = Number($('#vleratastjere').val()) + '.';
                    $('#vleratastjere').val(merrVleren);
                }
            } else if(vlera == 'hiq') {
                $('#vleratastjere').val($('#vleratastjere').val().slice(0, -1));
            }
            setTimeout(() => {
                $('#elementbuton'+vlera).removeClass("active-pass");
            }, 100);

        }

        // Konfirmojme modalin e tastjeres kur bejme ndryshimin e cmimit, sasise, ose zbritjes.
        function konfirmoModalinTastjere() {
            let merrVleren =  $('#vleratastjere').val();
            if (merrVleren) {
                let idArtikulli = $('#idartikullitastjere').val();
                let vleratvsh = parseFloat($('#vleratvsh-'+idArtikulli).val());
                let kursiKkembimit = $('#kursi_kembimit').val();
                if ($('#tipiveprimitmetastjeren').val() == 'sasia') { // Nese kemi ndryshuar sasine.
                    $('#sasia-'+idArtikulli).val(parseFloat(merrVleren));
                    $('#sasialabel-'+idArtikulli).html(merrVleren);
                    let cmimiArtikullit = parseFloat($('#cmimi-'+idArtikulli).val());
                    let zbritjaArtikullit = parseFloat($('#zbritja-'+idArtikulli).val());
                    let totali = parseFloat(merrVleren) * cmimiArtikullit - zbritjaArtikullit;
                    let totalvlerapatvsh = (totali / (1 + (vleratvsh / 100))).toFixed(2);
                    $('#totalvlerapatvsh-'+idArtikulli).val(totalvlerapatvsh);
                    $('#totali-'+idArtikulli).val(totali);
                    $('#labeltotali-'+idArtikulli).html(formatPrice(totali));
                } else if($('#tipiveprimitmetastjeren').val() == 'cmimi') { // Nese kemi ndryshuar cmimin.
                    $('#cmimi-'+idArtikulli).val(parseFloat(merrVleren));
                    $('#cmiminall-'+idArtikulli).val(parseFloat(merrVleren) * parseFloat(kursiKkembimit));
                    let cmimiPaTvsh = (merrVleren / (1 + (parseFloat(vleratvsh) / 100))).toFixed(2)
                    $('#cmimipatvsh-'+idArtikulli).val(parseFloat(cmimiPaTvsh));
                    $('#cmimilabel-'+idArtikulli).html(formatPrice(merrVleren));
                    let sasiaArtikullit = parseFloat($('#sasia-'+idArtikulli).val());
                    let zbritjaArtikullit = parseFloat($('#zbritja-'+idArtikulli).val());
                    let totali = parseFloat(merrVleren) * sasiaArtikullit - zbritjaArtikullit;
                    let totalvlerapatvsh = (totali / (1 + (vleratvsh / 100))).toFixed(2);
                    $('#totalvlerapatvsh-'+idArtikulli).val(totalvlerapatvsh);
                    $('#totali-'+idArtikulli).val(totali);
                    $('#labeltotali-'+idArtikulli).html(formatPrice(totali));
                } else if($('#tipiveprimitmetastjeren').val() == 'zbritja') { // Nese kemi ndryshuar zbritjen.
                    $('#zbritja-'+idArtikulli).val(parseFloat(merrVleren));
                    $('#labelzbritjaartikullit-'+idArtikulli).html('(-' + formatPrice(merrVleren) + ')');
                    let cmimiArtikullit = parseFloat($('#cmimi-'+idArtikulli).val());
                    let sasiaArtikullit = parseFloat($('#sasia-'+idArtikulli).val());
                    let totali = cmimiArtikullit * sasiaArtikullit - parseFloat(merrVleren);
                    let totalvlerapatvsh = (totali / (1 + (vleratvsh / 100))).toFixed(2);
                    $('#totalvlerapatvsh-'+idArtikulli).val(totalvlerapatvsh);
                    $('#totali-'+idArtikulli).val(totali);
                    $('#labeltotali-'+idArtikulli).html(formatPrice(totali));
                }
                llogaritTotalin();
            }

            mbyllModal();
        }

        // Kryen llogaritjet e totalit te fatures.
        function llogaritTotalin() {

            // Kur shtojme nje artikull fshehim elementin e listes "Asnje artikull".
            let listaArtikujve = document.getElementsByClassName("lista-artikujve");
            if (listaArtikujve.length > 0) {
                $('#gjenerofaturen').prop('disabled', false);
                $('#printofaturenbuton').prop('disabled', false);
                $('#lipaartikull').hide();
            } else { // Kur artikulli qe hiqet eshte i fundit atehere e shfaqim elementin e listes "Asnje artikull".
                $('#gjenerofaturen').prop('disabled', true);
                $('#printofaturenbuton').prop('disabled', true);
                $('#lipaartikull').show();
           }

            let monedha = $("#idmonedha option:selected").text();
            let totalfature = document.getElementsByClassName("totalitable");
            let totalpatvshfature = document.getElementsByClassName("totalipatvshtable");
            let shuma = 0;
            let shumapatvsh = 0;
            for (let index = 0; index < totalfature.length; index++) {
                shuma += parseFloat(totalfature[index].value);
                shumapatvsh += parseFloat(totalpatvshfature[index].value);
            }
            let zbritjeextra = $('#idzbritjeextra').val();
            if (zbritjeextra) {
                zbritjeextra = 0;
            }

            let totalshuma = parseFloat(shuma) - parseFloat(zbritjeextra);
            $('#shumamonedhes').val(totalshuma.toFixed(2));
            $('#labelshumatotale').html('(' + formatPrice(totalshuma) + ' <span class="monedha-zgjedhur">'+ monedha +'</span>)');
            $('#nentotalipatvsh').val(shumapatvsh.toFixed(2));
            $('#nentotali').val(shuma.toFixed(2));
            $('#shumatotale').val(totalshuma.toFixed(2));
            $('#labelkusuri').html(0.00);
        }

        // Kur kerkojme klientin.
        $('#shumamonedhes').keyup(function(event) {
            let kusuri = parseFloat($('#shumamonedhes').val() ? $('#shumamonedhes').val() : 0) - parseFloat($('#shumatotale').val());
            if (kusuri > 0) $('#labelkusuri').html('<span class="statusfature2">'+formatPrice(kusuri) + '</span>');
            if (kusuri < 0) $('#labelkusuri').html('<span class="statusfature1">'+formatPrice(kusuri) + '</span>');
        });

        // Gjeneron faturen.
        function gjeneroFaturen() {
            $('#eshtefiskaleid').val(false);
            $('#gjenerofaturen').prop('disabled', true);
            $('#printofaturenbuton').prop('disabled', true);
            $('#shitjeeshpejteform').submit();
        }

        // Fiskalizon faturen.
        function fiskalizoFaturen() {
            $('#eshtefiskaleid').val(true);
            $('#gjenerofaturen').prop('disabled', true);
            $('#printofaturenbuton').prop('disabled', true);
            $('#shitjeeshpejteform').submit();
        }

    </script>

    <style>

        /* Foramtojne kardsat e artikujve. */
        .cards tbody tr {
            cursor: pointer;
            background-color: #e6e6e6;
            float: left;
            width: 158px;
            margin: 0.5rem;
            border: 0.0625rem solid rgba(0, 0, 0, .125);
            border-radius: .25rem;
            box-shadow: 0.25rem 0.25rem 0.5rem rgba(0, 0, 0, 0.25);
        }
        .emri-artikullit {
            text-align: center;
            background-color: rgb(205, 206, 206);
        }
        .barkodi-artikullit {
            margin-top: -15px;
            margin-bottom: -10px;
        }
        .cards tbody td {
            display: block;
        }
        .cards thead {
            display: none;
        }
        .cards td:before {
            content: attr(data-label);
            position: relative;
            float: left;
            color: #808080;
            min-width: 4rem;
            margin-left: 0;
            margin-right: 1rem;
            text-align: left;   
        }
        tr.selected td:before {
            color: #CCC;
        }
        .emri-artikullit-strukture {
            height: 40px;
            overflow: scroll;
            scrollbar-width: none !important;
        }
        /* Per kategorite e artikujve. */
        .card-kategori-element {
            display: none;
        }
        .card-kategori:hover {
            cursor: pointer;
            box-shadow: 0 0 1px 1px #3fb0e4;
        }
        .card-kategori-element:checked + .card-kategori {
            box-shadow: 0 0 2px 3px #3fb0e4;
        }
        .card-kategori {
            margin: 5px;
            background-color: #d6d6d4;
            /* color: white; */
            font-size: 15px;
            height: 30px;
            width: 150px;
            overflow: auto;
            scrollbar-width: none !important;
        }
        /* Per filtrin e datatable. */
        .dataTables_filter {
            display: none;
        }
        /* Vendosim madhesine e cardsit te artikujve aq sa eshte madhesia e ekranit */
        .articles-content {
            height: calc(76.5vh);
            overflow: auto;
            overflow-x: hidden;
            scrollbar-width: none !important;
        }
        /* Vendosim madhesine e panelit te llogaritjes aq sa eshte madhesia e ekranit */
        .calculater-content {
            height: calc(59vh);
            overflow-y: auto;
        }
        /* Butonat e vegjel tek shporta. */
        .btn-floating {
            border-radius: 50%;
            height: 25px;
            width: 25px;
        }
        /* Border per butonat e ndryshimit te sasise, cmimit dhe zbritjes. */
        .border-col {
            cursor: pointer;
            border-right: 1px solid lightgrey;
            border-bottom: 1px solid lightgrey;
            border-top: 2px solid lightgrey;
        }
        .border-col-zb {
            cursor: pointer;
            border-top: 2px solid lightgrey;
            border-bottom: 1px solid lightgrey;
        }
        .border-col:hover {
            background-color: #dbd8d8;
        }
        .border-col-zb:hover {
            background-color: #dbd8d8;
        }
        /* Formaton butonat e numrave per tasteren */
        .key {
            justify-self: center;
            width: 7rem;
            height: 7rem;
            border: 1px solid #d6d6d6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
            font-size: 1.2rem;

            background: transparent;
            background-position: center;
            color: #474747;
            cursor: pointer;

            transition: all 0.1s ease;
        }
        .key:hover {
            background-color: #fbfbfb;
        }
        /* Ve ne dukje butonin e tastjeres kur klikohet */
        .active-pass {
            color: #fff;
            transform: scale3d(1.1, 1.1, 1.1);
            background-color: rgb(65, 182, 232) !important;
        }
        .key-container {
            display: grid;
            grid-template-columns: repeat(3, 0fr);
            gap: 0.35rem;
            justify-content: center;
            align-content: center;
        }
        .key-container div {
            padding: 0rem;
        }
        /* Percakton gjersin e modalit. */
        #tastjerenumradocument {
            max-width: 400px;
        }
        /* butoni i shtimit te fatures. */
        .gjenero-faturen-buton {
            position: absolute;
            bottom: -25px;
            width: 95%;
            color: white;
            font-size:17px !important;
        }
        .gjenero-faturen-buton-pa-printim {
            position: absolute;
            bottom: 0px;
            width: 95%;
            color: white;
            font-size:17px !important;
        }

    </style>
 
@endsection