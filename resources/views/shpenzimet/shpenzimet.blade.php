@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header kokatabele">
                            <div style="width:100%;" class="row">
                                <div class="col-md-12">
                                    <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                    {{ __('perkthime.listashpenzimeve') }}
                                    <button id="butonsubjekt" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.butonshtoshpen') }}</button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="reportrangeshpenzimet">{{ __('perkthime.filtromedate') }}</label>
                                        <div class="form-control" id="reportrangeshpenzimet" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                            <i class="fa fa-calendar"></i>&nbsp;
                                            <span></span> <i class="fa fa-caret-down"></i>
                                            <input type="hidden" id="startrange">
                                            <input type="hidden" id="endrange">
                                        </div>
                                    </div>
                                </div>
                                {{-- filter me dyqanet --}}
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="iddyqani">{{ __('perkthime.plceemridyqanit') }}</label>
                                        <select id="iddyqani" class="form-control">
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="fitromekategorishpenzimesh">{{ __('perkthime.fitromekategorishpenzimesh') }}</label>
                                        <select id="fitromekategorishpenzimesh" class="form-control">
                                            <option value="0" selected>{{__('perkthime.tegjitha')}}</option>
                                            @foreach ($kategorite as $key => $kategoria)
                                                <option value="{{$kategoria->id}}">{{$kategoria->kategoria}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelashpenzimeve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.aksione') }}</th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.kategoriash') }}</th>
                                            <th>{{ __('perkthime.shumashp') }}</th>
                                            <th>{{ __('perkthime.datashtimit') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.pershkrshp') }}</th>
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

    <!-- Modal per te shtuar shpenzimet-->
    <div class="modal fade" id="idashtoshpenzime" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtoshpenzim" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <form id="formashpenzimeve" class="needs-validation" method="POST" action="/shpenzimet/shpenzimet" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtoshpenzim" class="modal-title titullimodal">{{ __('perkthime.modaltitullashtoshp') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeshpenzi') }}</p>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="iddyqanishtoshpenzim">{{ __('perkthime.plceemridyqanit') }}</label>
                                    <select id="iddyqanishtoshpenzim" name="id_dyqani" class="form-control">                                              
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="kategoriashpenimit">{{ __('perkthime.kategoriashpenimit') }}</label>
                                    <select id="kategoriashpenimit" name="id_kategorie" class="form-control" value="{{ old('id_kategorie') }}">
                                        @foreach ($kategorite as $key => $kategoria)
                                            @if ($key == 0)
                                                <option selected value="{{$kategoria->id}}">{{$kategoria->kategoria}} </option>
                                            @else
                                                <option value="{{$kategoria->id}}">{{$kategoria->kategoria}} </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('id_kategorie')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="shuma">{{ __('perkthime.shumashp') }}</label>
                                    <input id="shuma" type="number" value="{{ old('vlera') }}" class="form-control @error('vlera') is-invalid @enderror"
                                        placeholder="{{ __('perkthime.shumashp') }}" name="vlera" required>
                                    @error('vlera')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="monedhashpenimit">{{ __('perkthime.monedhashpe') }}</label>
                                    <select id="monedhashpenimit" name="id_monedhe" class="form-control" value="{{ old('id_monedhe') }}">
                                        @foreach ($monedhat as $key => $monedha)
                                            @if ($key == 0)
                                                <option selected value="{{$monedha->id}}">{{$monedha->kodi}} </option>
                                            @else
                                                <option value="{{$monedha->id}}">{{$monedha->kodi}} </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('id_monedhe')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <div class="form-group">
                                    <label for="pershkrimi">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimi" class="form-control" aria-label="With textarea" value="{{ old('shenime') }}" name="shenime"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModalShtim()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary" >{{ __('perkthime.butonmodalshtoshpenzimin') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te edituar shpenzimet-->
    <div class="modal fade" id="ideditoshpenzime" tabindex="-1" role="dialog" aria-labelledby="titullimodalperditesoshpenzim" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <form id="formashpenzimeve" class="needs-validation" novalidate="" method="POST" action="/shpenzimet/shpenzimet" autocomplete="off">
                    @csrf @method('patch')
                    <div  class="modal-header bg-warning">
                        <h5 id="titullimodalperditesoshpenzim" class="modal-title titullimodal">{{ __('perkthime.perditesoshpenzi') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeperdshpenzi') }}</p>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="iddyqanieditshpenzim">{{ __('perkthime.plceemridyqanit') }}</label>
                                    <select id="iddyqanieditshpenzim" name="id_dyqani" class="form-control">                                              
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="kategoriashpenimitpr">{{ __('perkthime.kategoriashpenimit') }}</label>
                                    <select id="kategoriashpenimitpr" name="id_kategorie" class="form-control" value="{{ old('id_kategorie') }}">
                                        @foreach ($kategorite as $key => $kategoria)
                                            @if ($key == 0)
                                                <option selected value="{{$kategoria->id}}">{{$kategoria->kategoria}} </option>
                                            @else 
                                                <option value="{{$kategoria->id}}">{{$kategoria->kategoria}} </option>
                                            @endif                                                                                
                                        @endforeach
                                    </select>
                                    @error('id_kategorie')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="shuma">{{ __('perkthime.shumashp') }}</label>
                                    <input type="hidden" name="id" id="idshpenzimiper">
                                    <input id="shumaper" type="number" value="{{ old('vlera') }}" class="form-control @error('vlera') is-invalid @enderror"
                                        placeholder="{{ __('perkthime.shumashp') }}" name="vlera" required>
                                    @error('vlera')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="monedhashpenimitpr">{{ __('perkthime.monedhashpe') }}</label>
                                    <select id="monedhashpenimitpr" name="id_monedhe" class="form-control" value="{{ old('id_monedhe') }}">
                                        @foreach ($monedhat as $key => $monedha)
                                            @if ($key == 0)
                                                <option selected value="{{$monedha->id}}">{{$monedha->kodi}} </option>
                                            @else 
                                                <option value="{{$monedha->id}}">{{$monedha->kodi}} </option>
                                            @endif                                                                                
                                        @endforeach
                                    </select>
                                    @error('id_monedhe')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror                                                
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                <div class="form-group">
                                    <label for="pershkrimi">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimiper" class="form-control" aria-label="With textarea" value="{{ old('shenime') }}" name="shenime"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModalperdi()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-warning">{{ __('perkthime.butonmodalperditesoshten') }}</button>
                    </div>                    
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/shpenzimet/shpenzimet">        
        @csrf
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        let tableShpenzimeve;

        // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
        if (localStorage.getItem("dyqanizgjedhur")) {
            $('#iddyqani').val(localStorage.getItem("dyqanizgjedhur"));
            $('#iddyqanishtoshpenzim').val(localStorage.getItem("dyqanizgjedhur")); 
        } else {
            let dyqanet = @php echo $dyqanet; @endphp

            $('#iddyqani').val(dyqanet[0].id);
            $('#iddyqanishtoshpenzim').val(dyqanet[0].id);
        }

        $(function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            function cb(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrangeshpenzimet span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tableShpenzimeve) {
                    tableShpenzimeve.ajax.url("/shpenzimet/listolshpenzimet/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromekategorishpenzimesh').val()).load();
                }
            }

            $('#reportrangeshpenzimet').daterangepicker({
                startDate: start,
                endDate: end,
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
            }, cb);

            cb(start, end);
        });

        $(document).ready(function(){

            // Inicializon tabelen e shpenzimeve.
            tableShpenzimeve = $('#tabelashpenzimeve').DataTable({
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
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, '{{ __('perkthime.tegjithe') }}']
                ],
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [1, 2, 3, 4, 5]
                        },
                        text:"{{ __('perkthime.shkarkomeexcel') }}",
                        filename: "{{ __('perkthime.listashpenzimeve') }}",
                        title: "{{ __('perkthime.listashpenzimeve') }}",
                    },
                ],
                ajax: { 
                    url: "/shpenzimet/listolshpenzimet/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromekategorishpenzimesh').val()
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    { 
                        sortable: false, 
                        targets: [0] 
                    }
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
                        name: 'shpenzimet_ditore.id'
                    },
                    { 
                        data: 'kategoria', 
                        name: 'shpenzime_kategori.kategoria'
                    },
                    { 
                        data: 'vlera', 
                        name: 'shpenzimet_ditore.vlera'
                    },
                    { 
                        data: 'created_at',
                        name: 'shpenzimet_ditore.created_at'
                    },
                    { 
                        data: 'shenime',
                        name: 'shpenzimet_ditore.shenime',
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });	

            $('#tabelashpenzimeve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur zgjedhim me kategori shpenzimesh.
            $('#fitromekategorishpenzimesh').change(function (e) {
                tableShpenzimeve.ajax.url("/shpenzimet/listolshpenzimet/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromekategorishpenzimesh').val()).load();
            });

            // Kur zgjedhim me kategori shpenzimesh.
            $('#iddyqani').change(function (e) {
                tableShpenzimeve.ajax.url("/shpenzimet/listolshpenzimet/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromekategorishpenzimesh').val()).load();
            });
        
        });

        // Hapim modalin per te shtuar nje shpenzim
        $('#butonsubjekt').click(function () {
            $('#idashtoshpenzime').modal('show');
        })

        // Funksion per te edituar nje shpenzim
        function editoShpenzomet(id, idDyqani, idKategorie, idmonedha, kategoria, pershkrimi, shuma) {
            $('#iddyqanieditshpenzim').val(idDyqani);
            $('#kategoriashpenimitpr').val(idKategorie);
            $('#monedhashpenimitpr').val(idmonedha);
            $('#shumaper').val(shuma);
            $('#pershkrimiper').html(pershkrimi);
            $('#idshpenzimiper').val(id);
            $('#ideditoshpenzime').modal('show');
        }

        // Funksion per te fshire subjektin
        function fshijShpenzimet(id) {
            swal({
                title: "{{ __('perkthime.fshijmsgshpen') }}",
                text: "{{ __('perkthime.fshijmsggjeteshpen') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

        // Anullon shtimin e shpenzimit.
        function mbyllModalShtim() {
            $('#idashtoshpenzime').modal('hide');
        }

        // Anullon perditesimin e shpenzimit.
        function mbyllModalperdi() {
            $('#ideditoshpenzime').modal('hide');
        } 
    </script>
 
@endsection