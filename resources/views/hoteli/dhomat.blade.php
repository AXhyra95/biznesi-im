@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="col-md-12 kokatabele">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.listadhomave') }}
                                @can('shtokatin')
                                    <button class="btn btn-primary buton-header-border float-right" onclick="shtoNjeKat()">{{ __('perkthime.shtokatebtn') }}</>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="max-height: 80px; overflow: auto; background-color: #f9f7f7;">
                                {{-- <div class="card-body mt-n3 mb-n3"> --}}
                                    @foreach ($dyqanet  as $dyqani)
                                        <label>
                                            <input type="radio" id="iddyqani-{{$dyqani->id}}" name="iddyqani" value="{{$dyqani->id}}" class="card-dyqani-element" />
                                            <div class="card card-dyqani">
                                                <div class="card-body">
                                                    {{$dyqani->dyqani}}
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                {{-- </div> --}}
                            </div>
                            <div class="list-group mt-3">
                                @foreach ($katet as $kati)
                                    <div class="list-group-item list-katet shfaqkatet-{{$kati->id_dyqani}}">
                                        <div class="row no-gutters mb-n1">
                                            <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10" data-toggle="collapse" data-target="#collapsekatet-{{$kati->id}}" aria-controls="collapsekatet-{{$kati->id}}" onclick="hapKatin({{$kati->id}})">
                                                <div class="row">
                                                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                                        <input type="hidden" value="{{$kati->hapur}}" id="hapurinputid-{{$kati->id}}">
                                                        @if ($kati->hapur)
                                                            <i id="iconarrowkati-{{$kati->id}}" class="fa fa-chevron-down" aria-hidden="true"></i>
                                                        @else
                                                            <i id="iconarrowkati-{{$kati->id}}" class="fa fa-chevron-right" aria-hidden="true"></i>
                                                        @endif
                                                    </div>
                                                    <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4 col-xl-4 font-kati">
                                                        {{$kati->kati}}
                                                    </div>
                                                    <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                        {{$kati->pershkrimi}}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                                        @can('shtodhomen')
                                                            <button type="button" class="btn btn-primary btn-sm float-right" onclick="shtoDhome({{$kati->id}})">{{ __('perkthime.shtodhome') }}</button>
                                                        @endcan
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="collapse @if($kati->hapur) show @endif" id="collapsekatet-{{$kati->id}}">
                                        <ul class="list-group">
                                            @forelse ($kati->dhomatEKatit as $dhoma)
                                                <li class="list-group-item list-dhomat mt-1 shfaqkatet-{{$kati->id_dyqani}}">
                                                    <div class="row no-gutters mb-n1">
                                                        <div class="col-xs-10 col-sm-10 col-md-10 col-lg-10 col-xl-10">
                                                            <div class="row no-gutters mb-n1 bd-callout mt-0" style="border-left-color: {{$dhoma->ngjyra}};">
                                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                                                    <b>{{$dhoma->dhoma}}</b>
                                                                </div>
                                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                                                    {{$dhoma->cmimi}} {{$dhoma->monedha->kodi}}
                                                                </div>
                                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                                                    {{$dhoma->tvsh->vlera}} % {{$dhoma->tvsh->kodi}}
                                                                </div>
                                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                                                    {{$dhoma->kategoria ? $dhoma->kategoria->kategoria : ""}}
                                                                </div>
                                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                                                    @if($dhoma->id_gjendje == 1) 
                                                                        {{ __('perkthime.statusepaster') }}
                                                                    @elseif($dhoma->id_gjendje == 2)
                                                                        {{ __('perkthime.statusepapaster') }}
                                                                    @elseif($dhoma->id_gjendje == 3)
                                                                        {{ __('perkthime.statusdukepastruar') }}
                                                                    @endif
                                                                </div>
                                                                <div class="col-xs-12 col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                                                    {{$dhoma->pershkrimi}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                                            @can('ndryshogjendjenedhomes')
                                                                <button type="button" class="btn btn-sm btn-info float-right ml-1" onclick="perditesoGjendjenEDhomes({{$dhoma->id}}, '{{$dhoma->dhoma}}', {{$dhoma->id_gjendje}})" data-toggle="tooltip" data-original-title="{{__('perkthime.tltperditesogjendjendhomen')}}">
                                                                    <i class="fa fa-cog"></i>
                                                                </button>
                                                            @endcan
                                                            @can('fshijatdhomen')
                                                                <button type="button" class="btn btn-sm btn-danger float-right ml-1" onclick="fshijDhomen({{$dhoma->id}})" data-toggle="tooltip" data-original-title="{{__('perkthime.tltfshijbtndhome')}}">
                                                                    <i class="far fa-trash-alt"></i>
                                                                </button>
                                                            @endcan
                                                            @can('perditesodhomen')
                                                                <button type="button" class="btn btn-sm btn-warning float-right" onclick="perditesoDhomen({{$dhoma->id}})" data-toggle="tooltip" data-original-title="{{__('perkthime.tltperditesodhomen')}}">
                                                                    <i class="far fa-edit"></i>
                                                                </button>
                                                            @endcan
                                                        </div>
                                                    </div>
                                                </li>
                                            @empty
                                                <li class="list-group-item asnje-dhome mt-1 text-center shfaqkatet-{{$kati->id_dyqani}}" style="background-color: #f4f4f4; border: none;">
                                                    {{ __('perkthime.asnjedhome') }}
                                                </li>
                                            @endforelse
                                        </ul>
                                    </div>
                                @endforeach
                                <li class="list-group-item text-center" id="asnjekatid" style="background-color: #eeeeee; border: none; display: none;">
                                    {{ __('perkthime.asnjekat') }}
                                </li>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal per shtimin e nje kati ne sistem -->
    <div class="modal fade" id="idshtokat" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtikati" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formakatit" method="POST" action="/parametra/katet" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtikati" class="modal-title titullimodal">{{ __('perkthime.krijokattitullmodal') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="katiid">{{ __('perkthime.kati') }}</label>
                                    <input id="katiid" type="text" class="form-control" placeholder="{{ __('perkthime.vendoskatin') }}" name= "kati" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="iddyqani">{{ __('perkthime.percaktohotelin') }}</label>
                                    <select name="id_dyqani" id="iddyqani" class="form-control" required>
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pershkrimikatit">{{ __('perkthime.pershkrimish') }}</label>
                                    <textarea name="pershkrimi" id="pershkrimikatit" cols="30" rows="10" class="form-control" placeholder="{{ __('perkthime.vendospershkrimin') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminKatit()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button id="btnshtokat" type="submit" class="btn btn-primary float-right">{{ __('perkthime.shtobtnkatin') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per shtimin e nje dhome ne sistem -->
    <div class="modal fade" id="idshtodhome" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtimdhome" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formadhomes" method="POST" action="/hoteli/dhomat" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtimdhome" class="modal-title titullimodal">{{ __('perkthime.krijodhome') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <input type="hidden" id="idkatit" name="id_kati">
                                    <label for="emridhomes">{{ __('perkthime.emridhomes') }}</label>
                                    <input id="emridhomes" type="text" value="{{ old('dhoma') }}" class="form-control @error('dhoma') is-invalid @enderror"placeholder="{{ __('perkthime.emridhomesplc') }}" name="dhoma" required>
                                    @error('dhoma')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="id_kategorie">{{ __('perkthime.kategoriadhomes') }}</label>
                                    <select name="id_kategorie" id="id_kategorie" class="form-control" value="{{ old('id_kategorie') }}" required>
                                        @foreach ($kategorite as $key => $kategoria)
                                            @if ($key == 0)
                                                <option value="{{$kategoria->id}}" selected>{{ $kategoria->kategoria }}</option>
                                            @else
                                                <option value="{{$kategoria->id}}">{{ $kategoria->kategoria }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="cmimidhomes">{{ __('perkthime.cmimidhomes') }}</label>
                                    <input id="cmimidhomes" onClick="this.select();" type="text" value="0" class="form-control @error('cmimi') is-invalid @enderror" placeholder="{{ __('perkthime.vendoscmimidhomes') }}" name="cmimi" required>
                                    @error('cmimi')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="monedhasle">{{ __('perkthime.monedhashpe') }}</label>
                                    <select name="id_monedha" id="monedhasle" class="form-control" value="{{ old('id_monedha') }}">                                              
                                        @foreach ($monedhat as $monedha)
                                            <option value="{{$monedha->id}}">{{$monedha->kodi}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="idtvsh">{{ __('perkthime.tvshja') }}</label>
                                    <select name="id_tvsh" id="idtvsh" class="form-control" value="{{ old('id_tvsh') }}">                                              
                                        @foreach ($tvshte  as $tvshja)
                                            <option value="{{$tvshja->id}}">{{$tvshja->vlera}}% - {{$tvshja->kodi}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="percaktongjyren">{{ __('perkthime.percaktongjyren') }}</label>
                                    <input id="percaktongjyren" type="color" class="form-control @error('ngjyra') is-invalid @enderror" value="#f1f1f1" name="ngjyra" required>
                                    @error('ngjyra')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <div class="form-group">
                                    <label for="pershkrimi">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimi" class="form-control" value="{{ old('pershkrimi') }}" placeholder="{{ __('perkthime.vendospershkrimin') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminDhomen()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button id="btnshtodhomeedit" type="submit" class="btn btn-primary float-right">{{ __('perkthime.shtobtndhomen') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/hoteli/dhomat">        
        @csrf  
        @method('delete')
    </form>

    {{-- Forma per te ndryshuar statusin e dhomes--}}
    <form id="ndryshogjendjenedhomesform" method="POST" action="/hoteli/ndryshogjendjenedhomes">
        @csrf  
        @method('patch')
    </form>

@endsection

@section('scripts')

    <script>

        let dyqanet = @php echo $dyqanet; @endphp

        $(document).ready(function(){
            // Fshehim te gjitha katet.
            $('.list-katet').hide();
            $('.list-dhomat').hide();
            $('.asnje-dhome').hide();

            // Selektojme automatikisht dyqanin qe eshte ruajtur ne localstorage.
            if (localStorage.getItem("dyqanizgjedhur")) {
                let merrDyqanin = dyqanet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
                if (!merrDyqanin) {
                    localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
                }
            } else {
                localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
            }

            let idDyqani = localStorage.getItem("dyqanizgjedhur");
            $("#iddyqani-"+idDyqani).attr('checked', 'checked');
            // Shaqim vetem katet qe jane pjese e ketij dyqani.
            $('.shfaqkatet-'+idDyqani).show();
            // Nese dyqani nuk ka kate.
            if ($('.list-katet:visible').length == 0) {
                $('#asnjekatid').show();
            }

            // Kur zgjedhim me dyqan.
            $("input[name=iddyqani]").click(function() {
                localStorage.setItem("dyqanizgjedhur", $("input[name=iddyqani]:checked").val());
                // Fshehim te gjitha katet.
                $('.list-katet').hide();
                $('.list-dhomat').hide();
                $('.asnje-dhome').hide();
                // Shaqim vetem katet qe jane pjese e ketij dyqani.
                $('.shfaqkatet-'+$("input[name=iddyqani]:checked").val()).show();

                // Nese dyqani nuk ka kate.
                if ($('.list-katet:visible').length == 0) {
                    $('#asnjekatid').show();
                } else {
                    $('#asnjekatid').hide();
                }
            });

            // Kur klikojme butonin per te shtuar eventin.
            $('#formadhomes').submit(function (e) {
                $('#btnshtodhomeedit').prop('disabled', true);
            });

            // Kur klikojme butonin per te shtuar eventin.
            $('#formakatit').submit(function (e) {
                $('#btnshtokat').prop('disabled', true);
            });
        });

        // Hap modalin per te shtuar nje dyqan.
        function shtoNjeKat(id_kati) {
            $('#iddyqani').val(localStorage.getItem("dyqanizgjedhur"))
            $('#idshtokat').modal('show');
        }

        // Anullon shtimin e nje kati.
        function anulloShtiminKatit() {
            $('#idshtokat').modal('hide');
        }

        // Hap modalin per te shtuar nje dhome.
        function shtoDhome(id_kati) {
            $('#idkatit').val(id_kati);
            $('#formadhomes').append($('<input>').attr('type', 'hidden').attr('name', 'iddhome').val());   
            $('#formadhomes').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('POST'));
            $('#titullimodalshtimdhome').html("{{ __('perkthime.krijodhome') }}");
            $('#emridhomes').val("");
            // $('#id_kategorie').val("");
            $('#cmimidhomes').val("");
            $('#percaktongjyren').val("#f1f1f1");
            $('#pershkrimi').val("");
            $('#btnshtodhomeedit').html("{{ __('perkthime.shtobtndhomen') }}");
            $('#btnshtodhomeedit').attr('class', 'btn btn-primary float-right');
            $('#idshtodhome').modal('show');
        }

        // Anullon shtimin  nje dhome.
        function anulloShtiminDhomen() {
            $('#formadhomes').append($('<input>').attr('type', 'hidden').attr('name', 'iddhome').val());   
            $('#formadhomes').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('POST'));
            $('#titullimodalshtimdhome').html("{{ __('perkthime.krijodhome') }}");
            $('#emridhomes').val("");
            // $('#id_kategorie').val("");
            $('#cmimidhomes').val("");
            $('#monedhasle').val("");
            $('#percaktongjyren').val("#f1f1f1");
            $('#pershkrimi').val("");
            $('#btnshtodhomeedit').html("{{ __('perkthime.shtobtndhomen') }}");
            $('#btnshtodhomeedit').attr('class', 'btn btn-primary float-right');
            $('#idshtodhome').modal('hide');
        }

        // Kur hapim nje kat, ndryshojme fushen "hapur", true/false.
        function hapKatin(idKati) {

            document.getElementById("overlay").style.display = "block";
            let vleraEHapjesSKatit = $("#hapurinputid-"+idKati).val();
            $("#hapurinputid-"+idKati).val(vleraEHapjesSKatit == 1 ? 0 : 1);
            if (vleraEHapjesSKatit == 0) {
                $("#iconarrowkati-"+idKati).addClass("fa fa-chevron-down");
            } else {
                $("#iconarrowkati-"+idKati).addClass("fa fa-chevron-right");
            }

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '/parametra/ndryshohapjen',
                data: {
                    idKati: idKati,
                    hapur: vleraEHapjesSKatit == 1 ? 0 : 1
                },
                method: 'POST',
                dataType: 'json',
                success: function(data){
                    document.getElementById("overlay").style.display = "none";
                },
                error: function(data){
                    console.log('error');
                    document.getElementById("overlay").style.display = "none";
                }
            });
        }

        // Funksion per te edituar dhomen.
        function perditesoDhomen(idDhome) {

            document.getElementById("overlay").style.display = "block";
            // Merr dhomen nga databaza me id dhome.
            $.ajax({
                url: "/hoteli/merrdhomenmeid/" + idDhome,
                method: 'GET',
                success: function(data) {
                    $('#formadhomes').append($('<input>').attr('type', 'hidden').attr('name', 'iddhome').val(idDhome));   
                    $('#formadhomes').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));
                    $('#titullimodalshtimdhome').html("{{ __('perkthime.perditesdhomen') }}");
                    $('#emridhomes').val(data.dhoma);
                    $('#id_kategorie').val(data.id_kategorie);
                    $('#cmimidhomes').val(data.cmimi);
                    $('#percaktongjyren').val(data.ngjyra);
                    $('#monedhasle').val(data.id_monedha);
                    $('#idtvsh').val(data.id_tvsh);
                    $('#pershkrimi').val(data.pershkrimi);
                    $('#btnshtodhomeedit').html("{{ __('perkthime.perditesdhomen') }}");
                    $('#btnshtodhomeedit').attr('class', 'btn btn-warning float-right');
                    $('#idshtodhome').modal('show');
                    document.getElementById("overlay").style.display = "none";
                }
            });
        }

        // Funksion per te fshire dhomen.
        function fshijDhomen(idDhome) {

            swal({
                title: "{{ __('perkthime.fshijmsgdhome') }}",
                text: "{{ __('perkthime.fshijmsggjetedhome') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'iddhomaperfshirje').val(idDhome));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}");
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

        // Ndrysho statusin e dhomes (e paster, e pa paster ...)
        function perditesoGjendjenEDhomes(id_dhome, dhoma, id_gjendje) {
            
            let divRow = document.createElement("div");
            divRow.setAttribute("class", "row");
            let divCol8 = document.createElement("div");
            divCol8.setAttribute("class", "col-md-8");
            let divCol2 = document.createElement("div");
            divCol2.setAttribute("class", "col-md-2");
            let divCol2x = document.createElement("div");
            divCol2x.setAttribute("class", "col-md-2");
            let divPerform = document.createElement("div");
            divPerform.setAttribute("class", "form-group");
            var selectList = document.createElement("select");
            selectList.setAttribute("class", "form-control");
            selectList.setAttribute("id", "gjendjedhomes");

            let optionsGjendjeDhome = [
                {text: "{{ __('perkthime.statusepaster')}}", value: 1},
                {text: "{{ __('perkthime.statusepapaster')}}", value: 2},
                {text: "{{ __('perkthime.statusdukepastruar')}}", value: 3}
            ]
            for (var i = 0; i < optionsGjendjeDhome.length; i++) {
                var option = document.createElement("option");
                option.value = optionsGjendjeDhome[i].value;
                option.text = optionsGjendjeDhome[i].text;
                if (optionsGjendjeDhome[i].value == id_gjendje) option.selected = true;
                selectList.appendChild(option);
            }

            divPerform.appendChild(selectList);
            divCol8.appendChild(divPerform);
            divRow.appendChild(divCol2x);
            divRow.appendChild(divCol8);
            divRow.appendChild(divCol2);

            swal({
                title: "{{ __('perkthime.ndryshogjendjendhomes') }} "+ dhoma,
                icon: 'info',
                buttons: true,
                content: divRow,
            }).then((ndryshoje) => {
                if (ndryshoje){
                    $('#ndryshogjendjenedhomesform').append($('<input>').attr('type', 'hidden').attr('name', 'id_dhoma').val(id_dhome));   
                    $('#ndryshogjendjenedhomesform').append($('<input>').attr('type', 'hidden').attr('name', 'id_gjendje').val($('#gjendjedhomes').val()));   
                    $('#ndryshogjendjenedhomesform').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.anullogjendjedhomebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.konfimtogjendjedhomebtn') }}");
        }

    </script>

    <style>
        /* Per dyqanet. */
        .card-dyqani-element {
            display: none;
        }
        .card-dyqani:hover {
            cursor: pointer;
            box-shadow: 0 0 1px 1px #3fb0e4;
        }
        .card-dyqani-element:checked + .card-dyqani {
            box-shadow: 0 0 2px 3px #3fb0e4;
        }
        .card-dyqani {
            margin-top: 5px;
            margin-bottom: -2px;
            margin-left: 5px;
            background-color: rgb(214, 214, 212);
        }
        /* Shkrimi i emrit te katit. */
        .font-kati {
            font-size: 16px;
            font-weight: 700;
        }

        /* Background per listen e katit. */
        .list-katet {
            cursor: pointer;
            background-color: rgb(241, 241, 241);
            box-shadow: 1px 3px 2px 1px rgba(163, 163, 163, 0.8);
        }

        /* Background per listen e dhomave. */
        .list-dhomat{
            background-color: rgb(242, 236, 236);
        }

    </style>
@endsection