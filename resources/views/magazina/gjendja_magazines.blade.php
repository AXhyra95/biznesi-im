@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            {{-- Listojme te gjithe artikujt  --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="col-md-12 kokatabele">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                <label class="mt-1">{{ __('perkthime.listatotalartikujve') }}</label>
                                @can('transferomagazinen') <a href="/magazina/transferomagazinen" class="btn btn-primary buton-header-border float-right ml-2 mt-1">{{ __('perkthime.transferomagazinenbtn') }}</a> @endcan
                                @can('rishikimmagazine') <a href="/magazina/rishikomagazinen" class="btn btn-primary buton-header-border float-right ml-2 mt-1">{{ __('perkthime.rishikomagazinenbtn') }}</a> @endcan
                                @can('futjemagazine') <a href="/magazina/shtohyrjedalje" class="btn btn-primary buton-header-border float-right ml-2 mt-1">{{ __('perkthime.shtohyrjedalje') }}</a> @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fitromedyqanid">{{ __('perkthime.fitromedyqan') }}</label>
                                        <select id="fitromedyqanid" class="form-control fitromedyqanid">                                              
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="gjendjamagazines" style="width: 100%;">
                                        <thead>
                                            <th style="min-width: 120px;" class="roundet-colona-pare">{{ __('perkthime.aksione') }}</th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.artikulli') }}</th>
                                            <th>{{ __('perkthime.sasiahyrese') }}</th>
                                            <th>{{ __('perkthime.sasiadalese') }}</th>
                                            <th>{{ __('perkthime.sasiagjendje') }}</th>
                                            <th>{{ __('perkthime.njesiamatesebaze') }}</th>
                                            <th>{{ __('perkthime.kategoriartikulli') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.barkodiart') }}</th>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Listojme historikun hyrjeve daljeve te artikujve --}}
            <div class="row">
                <div class="col-md-12">                    
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listaelvz') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="fitromedyqanidhyrjedalje">{{ __('perkthime.fitromedyqan') }}</label>
                                        <select id="fitromedyqanidhyrjedalje" class="form-control fitromedyqanid">                                              
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="reportrangelevizjet">{{ __('perkthime.filtromedate') }}</label>
                                        <div class="form-control" id="reportrangelevizjet" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                            <i class="fa fa-calendar"></i>&nbsp;
                                            <span></span> <i class="fa fa-caret-down"></i>
                                            <input type="hidden" id="startrangelevizjet">
                                            <input type="hidden" id="endrangelevizjet">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="fitrometiplevizjeje">{{ __('perkthime.filtrometip') }}</label>
                                        <select id="fitrometiplevizjeje" class="form-control">
                                            <option value="0" selected>{{__('perkthime.tegjitha')}}</option>
                                            <option value="1">{{__('perkthime.hyrjetipi')}}</option>
                                            <option value="2">{{__('perkthime.daljetipi')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelalevizjeve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.dtlv') }}</th>
                                            <th>{{ __('perkthime.artikulli') }}</th>
                                            <th>{{ __('perkthime.sasiaart') }}</th>
                                            <th>{{ __('perkthime.njesiamatese') }}</th>
                                            <th>{{ __('perkthime.gjendjahd') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.pershkrimiart') }}</th>
                                        </thead>
                                        <tbody>                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Listojme historikun e shitjeve dhe blerjeve te artikujve --}}
            <div class="row">
                <div class="col-md-12">                    
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listojmehistorikuneshitjeveteartikujve') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="fitromedyqanidshitjeblerje">{{ __('perkthime.fitromedyqan') }}</label>
                                        <select id="fitromedyqanidshitjeblerje" class="form-control fitromedyqanid">                                              
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="reportrangeshitjeblerje">{{ __('perkthime.filtromedate') }}</label>
                                        <div class="form-control" id="reportrangeshitjeblerje" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                            <i class="fa fa-calendar"></i>&nbsp;
                                            <span></span> <i class="fa fa-caret-down"></i>
                                            <input type="hidden" id="startrangeshitjeblerje">
                                            <input type="hidden" id="endrangeshitjeblerje">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="fitrometipshitjeblerje">{{ __('perkthime.filtrometip') }}</label>
                                        <select id="fitrometipshitjeblerje" class="form-control">
                                            <option value="0" selected>{{__('perkthime.tegjitha')}}</option>
                                            <option value="1">{{__('perkthime.blerje')}}</option>
                                            <option value="2">{{__('perkthime.shitje')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelashitjeblerjeve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.dtlv') }}</th>
                                            <th>{{ __('perkthime.artikulli') }}</th>
                                            <th>{{ __('perkthime.sasiaart') }}</th>
                                            <th>{{ __('perkthime.gjendjahd') }}</th>
                                            <th>{{ __('perkthime.cmimiftr') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.totalitable') }}</th>
                                        </thead>
                                        <tbody>                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal per shtimin e sasise se nje artikulli ne magazine -->
    <div class="modal fade" id="idshtosasi" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtosasi" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/magazina/shtosasi" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtosasi" class="modal-title titullimodal">{{ __('perkthime.modaltitullshtosasi') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeshtosasine') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="sasia">{{ __('perkthime.sasiaart') }}</label>
                                    <input id="sasia" type="number" value="{{ old('sasia') }}" class="form-control @error('sasia') is-invalid @enderror" placeholder="{{ __('perkthime.sasiaart') }}" name="sasia" required>
                                    <input type="hidden" id="idartikull" name="id_artikull">
                                    <input type="hidden" id="iddyqanishtosasi" name="id_dyqani">
                                    @error('sasia')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pershkrimisasi">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimisasi" class="form-control" placeholder="{{ __('perkthime.plchlernjeshenim') }}" value="{{ old('pershkrimi') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinShtim()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.butonmodalsasia') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per heqjen e sasise se nje artikulli ne magazine -->
    <div class="modal fade" id="idhiqsasi" tabindex="-1" role="dialog" aria-labelledby="titullimodalhiqsasi" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/magazina/hiqsasi" autocomplete="off">
                    @csrf 
                    <div id="modalsasiart" class="modal-header bg-primary">
                        <h5 id="titullimodalhiqsasi" class="modal-title titullimodal">{{ __('perkthime.modaltitullhiqsasi') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjehiqsasine') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="sasiah">{{ __('perkthime.sasiaart') }}</label>
                                    <input id="sasiah" type="number" value="{{ old('sasia') }}" onkeyup="merrsasine()" class="form-control @error('sasia') is-invalid @enderror" placeholder="{{ __('perkthime.sasiaart') }}" name="sasia" required>
                                    <input id= "idartikullhs" type="hidden" name="id_artikull">
                                    <input id="iddyqanihiqsasi" type="hidden" name="id_dyqani">
                                    @error('sasia')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pershkrimisasih">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimisasih" class="form-control" placeholder="{{ __('perkthime.plchlernjeshenim') }}" value="{{ old('pershkrimi') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinHeqje()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.butonmodalhsasia') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per rishikimin e sasise se nje artikulli ne magazine -->
    <div class="modal fade" id="idrishikosasi" tabindex="-1" role="dialog" aria-labelledby="titullimodalrishikosasi" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/magazina/rishikosasineartikullit" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalrishikosasi" class="modal-title titullimodal">{{ __('perkthime.modaltitullrishikosasi') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjerishikosasine') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="sasiaaktuale">{{ __('perkthime.sasiaaktuale') }}</label>
                                    <input id="sasiaaktuale" type="number" name="sasia_aktuale" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="sasiarishikim">{{ __('perkthime.sasiakorrekte') }}</label>
                                    <input id="sasiarishikim" type="number" value="{{ old('sasia') }}" class="form-control @error('sasia') is-invalid @enderror" placeholder="{{ __('perkthime.vendossasiakorrekte') }}" name="sasia" required>
                                    <input type="hidden" id="idartikullrishikim" name="id_artikull">
                                    <input type="hidden" id="iddyqanirishikosasi" name="id_dyqani">
                                    @error('sasia')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pershkrimisasirishikim">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimisasirishikim" class="form-control" placeholder="{{ __('perkthime.plchlernjeshenim') }}" value="{{ old('pershkrimi') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinRishikim()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.butonmodalsasiarishikim') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te transferuar gjendjen e nje artikulli nga nje dyqan ne nje dyqan tjeter. -->
    <div class="modal fade" id="idtrasnferogjendje" tabindex="-1" role="dialog" aria-labelledby="titullimodaltransferogjendje" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/magazina/transferomagazinenartikullit" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodaltransferogjendje" class="modal-title titullimodal">{{ __('perkthime.titullimodaltransferogjendje') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjetransferogjendjen') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="iddyqanidergues">{{ __('perkthime.dyqanidergues') }}</label>
                                    <input type="hidden" id="iddyqanidergueshiden" name="id_dyqani_dergues">
                                    <select id="iddyqanidergues" class="form-control" disabled>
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
                                    <label for="iddyqaniprites">{{ __('perkthime.dyqaniprites') }}</label>
                                    <select id="iddyqaniprites" class="form-control" name="id_dyqani_prites" required>
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sasiaaktualetransferim">{{ __('perkthime.sasiaaktuale') }}</label>
                                    <input id="sasiaaktualetransferim" type="number" name="sasia_aktuale" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sasiatransferim">{{ __('perkthime.sasiapertransferim') }}</label>
                                    <input id="sasiatransferim" type="number" value="{{ old('sasia') }}" class="form-control @error('sasia') is-invalid @enderror" placeholder="{{ __('perkthime.vendossasiakorrekte') }}" name="sasia" min="0" required>
                                    <input type="hidden" id="idartikulltransferim" name="id_artikull">
                                    @error('sasia')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pershkrimisasitransferim">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea rows="1" id="pershkrimisasitransferim" class="form-control" placeholder="{{ __('perkthime.plchlernjeshenim') }}" value="{{ old('pershkrimi') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinETransferimit()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.butonmodalsasiatransferim') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    <script>

        // Marrim dyqanet me nje variabel, gjithashtu deklarojme emrat e tabealve.
        let merrDyqanet = @php echo $dyqanet @endphp;
        let tabelaGjendjesArtikullit;
        let tableHyejeDaljeve;
        let tableShitjeBlerjeve;

        $(function() {

            // Filtri me date per levizjet e artikujve.
            var startLevizjet = localStorage.getItem("startdatelevizjet") ? moment(localStorage.getItem("startdatelevizjet")) : moment();
            var endLevizjet = localStorage.getItem("enddatelevizjet") ? moment(localStorage.getItem("enddatelevizjet")) : moment();

            function cbLevizjet(startLevizjet, endLevizjet) {
                localStorage.setItem("startdatelevizjet", startLevizjet.format('YYYY-MM-DD'));
                localStorage.setItem("enddatelevizjet", endLevizjet.format('YYYY-MM-DD'));
                $('#startrangelevizjet').val(startLevizjet.format('YYYY-MM-DD'));
                $('#endrangelevizjet').val(endLevizjet.format('YYYY-MM-DD'));
                $('#reportrangelevizjet span').html(startLevizjet.format('YYYY-MM-DD') + ' - ' + endLevizjet.format('YYYY-MM-DD'));
                if (tableHyejeDaljeve) {
                    tableHyejeDaljeve.ajax.url("/magazina/merrhistorikunehyrjevedaljeve/" + $('#fitromedyqanid').val() + '/' + $('#startrangelevizjet').val() + "/" + $('#endrangelevizjet').val() + "/" + $('#fitrometiplevizjeje').val()).load();
                }
            }

            $('#reportrangelevizjet').daterangepicker({
                startDate: startLevizjet,
                endDate: endLevizjet,
                ranges: {
                    '{{ __('perkthime.sotdatepicker') }}': [moment(), moment()],
                    '{{ __('perkthime.djedatepicker') }}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '{{ __('perkthime.ditetefundit7datepicker') }}': [moment().subtract(6, 'days'), moment()],
                    '{{ __('perkthime.ditetefundit30datepicker') }}': [moment().subtract(29, 'days'), moment()],
                    '{{ __('perkthime.kymuajdatepicker') }}': [moment().startOf('month'), moment().endOf('month')],
                    // '{{ __('perkthime.muajifunditdatepicker') }}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    '{{ __('perkthime.muajtefundit6datepicker') }}': [moment().subtract(6, 'month'), moment()],
                    '{{ __('perkthime.vitifunditdatepicker') }}': [moment().subtract(1, 'years'), moment()]
                },
                locale: {
                    "format": "YYYY-MM-DD",
                    "separator": " - ",
                    "applyLabel": "{{ __('perkthime.aplikodatepicker') }}",
                    "cancelLabel": "{{ __('perkthime.anullodatepicker') }}",
                    "fromLabel": "{{ __('perkthime.ngadatepicker') }}",
                    "toLabel": "{{ __('perkthime.tekdatepicker') }}",
                    "customRangeLabel": "{{ __('perkthime.mediapazonedatepicker') }}",
                    "daysOfWeek": [
                        "{{ __('perkthime.henedatepicker') }}",
                        "{{ __('perkthime.martedatepicker') }}",
                        "{{ __('perkthime.merkuredatepicker') }}",
                        "{{ __('perkthime.ejtedatepicker') }}",
                        "{{ __('perkthime.premtedatepicker') }}",
                        "{{ __('perkthime.shtunedatepicker') }}",
                        "{{ __('perkthime.djeledatepicker') }}"
                    ],
                    "monthNames": [
                        "{{ __('perkthime.janaredatepicker') }}",
                        "{{ __('perkthime.shkurtdatepicker') }}",
                        "{{ __('perkthime.marsdatepicker') }}",
                        "{{ __('perkthime.prilldatepicker') }}",
                        "{{ __('perkthime.majdatepicker') }}",
                        "{{ __('perkthime.qershordatepicker') }}",
                        "{{ __('perkthime.korrikdatepicker') }}",
                        "{{ __('perkthime.gushtdatepicker') }}",
                        "{{ __('perkthime.shtatordatepicker') }}",
                        "{{ __('perkthime.tetordatepicker') }}",
                        "{{ __('perkthime.nentordatepicker') }}",
                        "{{ __('perkthime.dhjetordatepicker') }}"
                    ],
                    "firstDay": 1
                }
            }, cbLevizjet);

            cbLevizjet(startLevizjet, endLevizjet);

            // Filtri me date per blerjeshitjeve e artikujve.
            var startShitjeBlerje = localStorage.getItem("startdateshitjeblerje") ? moment(localStorage.getItem("startdateshitjeblerje")) : moment();
            var endShitjeBlerje = localStorage.getItem("enddateshitjeblerje") ? moment(localStorage.getItem("enddateshitjeblerje")) : moment();

            function cbShitjeBlerje(startShitjeBlerje, endShitjeBlerje) {
                localStorage.setItem("startdateshitjeblerje", startShitjeBlerje.format('YYYY-MM-DD'));
                localStorage.setItem("enddateshitjeblerje", endShitjeBlerje.format('YYYY-MM-DD'));
                $('#startrangeshitjeblerje').val(startShitjeBlerje.format('YYYY-MM-DD'));
                $('#endrangeshitjeblerje').val(endShitjeBlerje.format('YYYY-MM-DD'));
                $('#reportrangeshitjeblerje span').html(startShitjeBlerje.format('YYYY-MM-DD') + ' - ' + endShitjeBlerje.format('YYYY-MM-DD'));
                if (tableShitjeBlerjeve) {
                    tableShitjeBlerjeve.ajax.url("/magazina/merrhistorikuneshitjeblerje/" + $('#fitromedyqanid').val() + '/' + $('#startrangeshitjeblerje').val() + "/" + $('#endrangeshitjeblerje').val() + "/" + $('#fitrometipshitjeblerje').val()).load();
                }
            }

            $('#reportrangeshitjeblerje').daterangepicker({
                startDate: startShitjeBlerje,
                endDate: endShitjeBlerje,
                ranges: {
                    '{{ __('perkthime.sotdatepicker') }}': [moment(), moment()],
                    '{{ __('perkthime.djedatepicker') }}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '{{ __('perkthime.ditetefundit7datepicker') }}': [moment().subtract(6, 'days'), moment()],
                    '{{ __('perkthime.ditetefundit30datepicker') }}': [moment().subtract(29, 'days'), moment()],
                    '{{ __('perkthime.kymuajdatepicker') }}': [moment().startOf('month'), moment().endOf('month')],
                    // '{{ __('perkthime.muajifunditdatepicker') }}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    '{{ __('perkthime.muajtefundit6datepicker') }}': [moment().subtract(6, 'month'), moment()],
                    '{{ __('perkthime.vitifunditdatepicker') }}': [moment().subtract(1, 'years'), moment()]
                },
                locale: {
                    "format": "YYYY-MM-DD",
                    "separator": " - ",
                    "applyLabel": "{{ __('perkthime.aplikodatepicker') }}",
                    "cancelLabel": "{{ __('perkthime.anullodatepicker') }}",
                    "fromLabel": "{{ __('perkthime.ngadatepicker') }}",
                    "toLabel": "{{ __('perkthime.tekdatepicker') }}",
                    "customRangeLabel": "{{ __('perkthime.mediapazonedatepicker') }}",
                    "daysOfWeek": [
                        "{{ __('perkthime.henedatepicker') }}",
                        "{{ __('perkthime.martedatepicker') }}",
                        "{{ __('perkthime.merkuredatepicker') }}",
                        "{{ __('perkthime.ejtedatepicker') }}",
                        "{{ __('perkthime.premtedatepicker') }}",
                        "{{ __('perkthime.shtunedatepicker') }}",
                        "{{ __('perkthime.djeledatepicker') }}"
                    ],
                    "monthNames": [
                        "{{ __('perkthime.janaredatepicker') }}",
                        "{{ __('perkthime.shkurtdatepicker') }}",
                        "{{ __('perkthime.marsdatepicker') }}",
                        "{{ __('perkthime.prilldatepicker') }}",
                        "{{ __('perkthime.majdatepicker') }}",
                        "{{ __('perkthime.qershordatepicker') }}",
                        "{{ __('perkthime.korrikdatepicker') }}",
                        "{{ __('perkthime.gushtdatepicker') }}",
                        "{{ __('perkthime.shtatordatepicker') }}",
                        "{{ __('perkthime.tetordatepicker') }}",
                        "{{ __('perkthime.nentordatepicker') }}",
                        "{{ __('perkthime.dhjetordatepicker') }}"
                    ],
                    "firstDay": 1
                }
            }, cbShitjeBlerje);

            cbShitjeBlerje(startShitjeBlerje, endShitjeBlerje);
        });

        // Shfaq gjendjen e magazines
        $(document).ready(function(){

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                let merrDyqanin = merrDyqanet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
                if (merrDyqanin) {
                    $('#fitromedyqanid').val(merrDyqanin ? merrDyqanin.id : merrDyqanet[0].id);
                } else {
                    $('#fitromedyqanid').val(merrDyqanet[0].id);
                    localStorage.setItem("dyqanizgjedhur", merrDyqanet[0].id);
                }
            } else {
                $('#fitromedyqanid').val(merrDyqanet[0].id);
                localStorage.setItem("dyqanizgjedhur", merrDyqanet[0].id);
            }
            
            //Inicializon tabelen e gjendjes se magazines
            tabelaGjendjesArtikullit = $('#gjendjamagazines').DataTable({
                language: {
                    search: "{{ __('perkthime.filterdatatable') }}",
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
                },
                processing: true,
                serverSide: true,	
                responsive: true,
                scrollX: true,
                scrollCollapse: true,
                scrollY: '100vh',
                ajax: {
                    url: "/magazina/lexogjendjemagazine/" + $('#fitromedyqanid').val()
                },
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, '{{ __('perkthime.tegjithe') }}']
                ],
                order: [[ 1, "desc" ]],
                columnDefs: [
                    {
                        sortable: false,
                        targets: [0]
                    }
                ],
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5, 6, 7, 8]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listatotalartikujve') }}',
                        title: merrDyqanet.find(dyqani => { return dyqani.id == $('#fitromedyqanid').val()}).dyqani
                    },
                ],
                columns: [
                    {
                        data: 'action', 
                        name: 'action'
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'artikujt.id'
                    },
                    {
                        data: 'artikulli', 
                        name: 'artikujt.artikulli'
                    },
                    {
                        data: 'totaliHyrjeve',
                        name: 'totaliHyrjeve'
                    },
                    {
                        data: 'totaliDaljeve',
                        name: 'totaliDaljeve'
                    },
                    {
                        data: 'sasiaGjendje',
                        name: 'sasiaGjendje'
                    },
                    {
                        data: 'njesia',
                        name: 'artikuj_njesi_matese.njesia'
                    },
                    	
                    {
                        data: 'kategoria', 
                        name: 'artikujt_kategori.kategoria'
                    },
                    {
                        data: 'barkodi',
                        name: 'artikujt.barkodi',
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });

            $('#gjendjamagazines tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            //Inicializon tabelen e historikut te futjeve te artikujve ne magazine
            tableHyejeDaljeve = $('#tabelalevizjeve').DataTable({
                language: {
                    search: "{{ __('perkthime.filterdatatable') }}",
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
                },
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: { 
                    url: "/magazina/merrhistorikunehyrjevedaljeve/" + $('#fitromedyqanid').val() + '/' + $('#startrangelevizjet').val() + "/" + $('#endrangelevizjet').val() + "/" + $('#fitrometiplevizjeje').val()
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    {
                        sortable: false, 
                        targets: [6] 
                    }
                ],
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'artikuj_hyrje_dalje.id'
                    },
                    {
                        data: 'created_at', 
                        name: 'artikuj_hyrje_dalje.created_at'
                    },
                    {
                        data: 'artikulli', 
                        name: 'artikujt.artikulli'
                    },
                    {
                        data: 'sasia', 
                        name: 'artikuj_hyrje_dalje.sasia'
                    },
                    {
                        data: 'njesia', 
                        name: 'artikuj_njesi_matese.njesia'
                    },
                    {
                        data: 'gjendja', 
                        name: 'tipi_hyrje_dalje.tipi'
                    },
                    {
                        data: 'pershkrimi', 
                        name: 'artikuj_hyrje_dalje.pershkrimi'
                    }
                ]
            });

            $('#tabelalevizjeve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur filtrojme me tip levizjesh.
            $('#fitrometiplevizjeje').change(function (e) {
                tableHyejeDaljeve.ajax.url("/magazina/merrhistorikunehyrjevedaljeve/" + $('#fitromedyqanid').val() + '/' + $('#startrangelevizjet').val() + "/" + $('#endrangelevizjet').val() + "/" + $('#fitrometiplevizjeje').val()).load();
            });

            //Inicializon tabelen e shitje blerjeve te artikujve.
            tableShitjeBlerjeve = $('#tabelashitjeblerjeve').DataTable({
                language: {
                    search: "{{ __('perkthime.filterdatatable') }}",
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
                },
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "/magazina/merrhistorikuneshitjeblerje/" + $('#fitromedyqanid').val() + '/' + $('#startrangeshitjeblerje').val() + "/" + $('#endrangeshitjeblerje').val() + "/" + $('#fitrometipshitjeblerje').val()
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    {
                        sortable: false, 
                        targets: [3] 
                    }
                ],
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'id'
                    },
                    {
                        data: 'created_at', 
                        name: 'created_at'
                    },
                    {
                        data: 'artikulli', 
                        name: 'artikullifilter'
                    },
                    {
                        data: 'sasia', 
                        name: 'sasia'
                    },
                    {
                        data: 'tipi', 
                        name: 'tipi'
                    },
                    {
                        data: 'cmimi', 
                        name: 'cmimi'
                    },
                    {
                        data: 'totali', 
                        name: 'totali'
                    }
                ]
            });

            $('#tabelashitjeblerjeve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur filtrojme me tip shitje blerje.
            $('#fitrometipshitjeblerje').change(function (e) {
                tableShitjeBlerjeve.ajax.url("/magazina/merrhistorikuneshitjeblerje/" + $('#fitromedyqanid').val() + '/' + $('#startrangeshitjeblerje').val() + "/" + $('#endrangeshitjeblerje').val() + "/" + $('#fitrometipshitjeblerje').val()).load();
            });

            // Kur ndryshojme dyqanin.
            $('.fitromedyqanid').change(function (e) {
                $('.fitromedyqanid').val(e.target.value);
                localStorage.setItem("dyqanizgjedhur", e.target.value);
                tabelaGjendjesArtikullit.ajax.url("/magazina/lexogjendjemagazine/" + e.target.value).load();
                tableHyejeDaljeve.ajax.url("/magazina/merrhistorikunehyrjevedaljeve/" + e.target.value + '/' + $('#startrangelevizjet').val() + "/" + $('#endrangelevizjet').val() + "/" + $('#fitrometiplevizjeje').val()).load();
                tableShitjeBlerjeve.ajax.url("/magazina/merrhistorikuneshitjeblerje/" + e.target.value + '/' + $('#startrangeshitjeblerje').val() + "/" + $('#endrangeshitjeblerje').val() + "/" + $('#fitrometipshitjeblerje').val()).load();
            });

        });

        // Hapim modalin per te shtuar sasi.
        function shtoSasi(id) {
            $('#iddyqanishtosasi').val(localStorage.getItem("dyqanizgjedhur"));
            $('#idshtosasi').modal('show');
            $('#idartikull').val(id);
        }

        // Anullon shtimin e sasis.
        function mbyllModalinShtim() {
            $('#pershkrimisasi').val("");
            $('#iddyqanishtosasi').val("");
            $('#sasia').val("");
            $('#idartikull').val("");
            $('#idshtosasi').modal('hide');
        }

        // Hap modalin per te hequr sasi.
        function hiqSasi(id) {
            $('#iddyqanihiqsasi').val(localStorage.getItem("dyqanizgjedhur"));
            $('#idhiqsasi').modal('show');
            $('#idartikullhs').val(id);
        }

        // Hap modalin per te rishikuar sasine e nje artikulli ne magazine.
        function rishikoSasine(id, gjendja) {
            $('#idrishikosasi').modal('show');
            $('#sasiaaktuale').val(gjendja);
            $('#idartikullrishikim').val(id);
            $('#iddyqanirishikosasi').val(localStorage.getItem("dyqanizgjedhur"));
        }

        // Anullon heqjen e sasis.
        function mbyllModalinRishikim() {
            $('#pershkrimisasirishikim').val("");
            $('#sasiaaktuale').val("");
            $('#idartikullrishikim').val("");
            $('#iddyqanirishikosasi').val("");
            $('#idrishikosasi').modal('hide');
        }

        // Anullon heqjen e sasis.
        function mbyllModalinHeqje() {
            $('#pershkrimisasih').val("");
            $('#iddyqanihiqsasi').val("");
            $('#sasiah').val("");
            $('#idartikullhs').val("");
            $('#idhiqsasi').modal('hide');
        }

        // Confirmo sasine kur heqim.
        function merrsasine() {

            let sasia = $('#sasiah').val();
            let idarikulli = $('#idartikullhs').val();
            $.ajax({
                url: "/magazina/confirmosasine/" + sasia + "/" + idarikulli + "/" + localStorage.getItem("dyqanizgjedhur"),
                method: 'GET',
                success: function(data) {
                    $( ".strongamount" ).remove();
                    if (data != 1) {
                        $('#sasiah').after('<strong class="strongamount">{{ __('perkthime.sasipamjaft') }}</strong>');
                        $('#sasiah').attr('class', 'form-control is-invalid');
                        $('#sasiah').val('');
                    }
                }
            });
        }

        // Hap modalin per te transferuar gjendjen e nje artikulli nga nje dyqan ne nje dyqan tjeter..
        function transferoGjendjenArtikullit(id, gjendja) {
            $('#idtrasnferogjendje').modal('show');
            $('#sasiaaktualetransferim').val(gjendja);
            $('#sasiatransferim').prop('max', gjendja).val(gjendja);
            $('#idartikulltransferim').val(id);
            $('#iddyqanidergues').val(localStorage.getItem("dyqanizgjedhur"));
            $('#iddyqanidergueshiden').val(localStorage.getItem("dyqanizgjedhur"));
            var sel = $("select#iddyqaniprites");
            sel.find("option[value="+localStorage.getItem('dyqanizgjedhur')+"]").remove();
        }

        // Anullon transferimin.
        function mbyllModalinETransferimit() {
            $('#pershkrimisasitransferim').val("");
            $('#iddyqaniprites').val("");
            $('#sasiatransferim').val("");
            $('#idartikulltransferim').val("");
            $('#sasiaaktualetransferim').val("");
            $('#idtrasnferogjendje').modal('hide');
        }

    </script>
 
@endsection