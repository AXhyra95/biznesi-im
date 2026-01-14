@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row" style="width:100%;">
                                <div class="col-md-9 kokatabele">
                                    <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                    {{ __('perkthime.listafurnitoreve') }}
                                </div>
                                <div class="col-md-3">
                                    @can('shtofurnitor')
                                        <button onclick="shtoFurnitorModal()" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtofurnitor') }}</button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    @can('shtofurnitor')
                                        <button type="button" onclick="shtoFurnitoreMeExcelModal()" class="btn btn-outline-primary mt-1">{{ __('perkthime.shtonegrup') }}</button>
                                    @endcan
                                    @can('perditesofurnitor')
                                        <button type="button" onclick="perditesoFurnitoreNeGrup()" class="btn btn-outline-primary mt-1">{{ __('perkthime.perditesonegrup') }}</button>
                                    @endcan
                                    @can('fshijfurnitorenegrup')
                                        <button type="button" id="butonfshijfurnitorenegrup" class="btn btn-outline-primary mt-1">{{ __('perkthime.fshijnegrup') }}</button>
                                    @endcan
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="fitromedyqanid">{{ __('perkthime.fitromedyqan') }}</label>
                                        <select id="fitromedyqanid" class="form-control">                                              
                                            <option selected value="0">{{__('perkthime.tegjitha')}}</option>
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelafurnitoreve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th  style="min-width: 90px;">{{ __('perkthime.aksione') }}</th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.statusiadministratorit') }} </th>
                                            <th>{{ __('perkthime.dyqanettabele') }}</th>
                                            <th>{{ __('perkthime.emerop') }} </th>
                                            <th>{{ __('perkthime.mbiemrop') }}</th>
                                            <th>{{ __('perkthime.kompaniafnt') }}</th>
                                            <th>{{ __('perkthime.nipti') }}</th>
                                            <th>{{ __('perkthime.qytetiop') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.adresaop') }}</th>
                                            <th>{{ __('perkthime.nrtelop') }}</th>
                                            <th>{{ __('perkthime.emailprd') }}</th>
                                            <th>{{ __('perkthime.dataperditesimit') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.krijuar') }}</th>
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

    <!-- Modal per shtimin e nje furnitori ne sistem dhe te perditesimit -->
    <div class="modal fade" id="idshtofurnitormodal" tabindex="-1" data-backdrop="static" role="dialog" aria-labelledby="titullimodalshtimafurnitori" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="shtofurnitorform" method="POST" action="/furnitoret/furnitoret" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtimafurnitori" class="modal-title titullimodal">{{ __('perkthime.shtofurnitor') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="emertxb">{{ __('perkthime.emerop') }}</label>
                                    <input id="emertxb" type="text" class="form-control @error('emer') is-invalid @enderror" value="{{ old('emer') }}" placeholder="{{ __('perkthime.vendosemrin') }}" name="emer" required>
                                    @error('emer')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
                                    <input id="mbiemertxb" type="text" class="form-control" value="{{ old('mbiemer') }}" placeholder="{{ __('perkthime.vendosmbiemrin') }}" name= "mbiemer" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="emailtxb">{{ __('perkthime.emailprd') }}</label>
                                    <input id="emailtxb" type="email" value="{{ old('email') }}" class="form-control" name="email" placeholder="{{ __('perkthime.vendosemail') }}">
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="kompaniaxb">{{ __('perkthime.kompaniafnt') }}</label>
                                    <input id="kompaniaxb" type="text" class="form-control" value="{{ old('kompania') }}" placeholder="{{ __('perkthime.vendoskompanin') }}" name= "kompania">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="niptitxb">{{ __('perkthime.nipti') }}</label>
                                    <input id="niptitxb" type="text" class="form-control" value="{{ old('nipti') }}" placeholder="{{ __('perkthime.vendosniptin') }}" name= "nipti">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                    <input id="numer_telefonitxb" type="number" class="form-control" value="{{ old('telefon') }}" placeholder="{{ __('perkthime.vendosnrtelefoni') }}" name= "telefon">
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
                                    <select name="id_qyteti" id="qytetiselect" class="form-control" value="{{ old('id_qyteti') }}">
                                        @foreach ($qytetet  as $qyteti)
                                            <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
                                    <input id="adresatxb" type="text" class="form-control" value="{{ old('adresa') }}" placeholder="{{ __('perkthime.vendosadresen') }}" name= "adresa">
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="iddyqanet">{{ __('perkthime.percaktodyqanin') }}</label>
                                    <select name="iddyqanet[]" id="iddyqanet" class="form-control @error('iddyqanet') is-invalid @enderror"  multiple="multiple" required>
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                    @error('iddyqanet')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminEFurnitorit()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="button" id="shtofurnitorbuton" onclick="shtoFurnitor()" class="btn btn-primary float-right">{{ __('perkthime.shtofurnitor') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per shtimin e furnitoreve me excel. -->
    <div class="modal fade" id="idshtofurnitoremeexcel" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtofurnitoremeexcel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="shtofurnitoremeexcelform" method="POST" action="{{ route('shtofurnitoremeexcel') }}" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtofurnitoremeexcel" class="modal-title titullimodal">{{ __('perkthime.modaltitullshtofurnitoremeexcel') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeshtofurnitoremeexcel1') }}</p>
                        <a href="/furnitoret/shkarkoskedarinshembullshtimexcelfurnitor" class="btn btn-outline-secondary btn-sm">
                            <i class="fa fa-download mr-2" aria-hidden="true"></i>
                            {{ __('perkthime.shkarkoskedarinshembull') }}
                        </a>
                        <div class="alert alert-warning mt-2" role="alert">
                            <p><strong>{{ __('perkthime.vinire') }}</strong>{{ __('perkthime.modalpermbajtjeshtoartikujmeexcel2') }}
                                <br>
                                "
                                <u>{{ __('perkthime.emeriedit') }}</u>,
                                <u>{{ __('perkthime.mbiemeredit') }}</u>,
                                <u>{{ __('perkthime.dyqanetsb') }}</u>
                                ".
                            </p>
                        </div>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="selectofileexcel" name="skedari_excel" accept=".xlsx,.xls" required>
                            <label class="custom-file-label" for="selectofileexcel">{{ __('perkthime.selectofileexcel') }}</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinShtimFurnitoreMeExcel()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary" id="shtoFurnitoreMeExcelSubmit">{{ __('perkthime.butonmodalshtofurnitoret') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te perditesuar ne grup furnitoret -->
    <div class="modal fade" id="idperditesofurnitorenegrup" tabindex="-1" role="dialog" aria-labelledby="titullimodalperditesofurnitorenegrup" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="idperditesofurnitorenegrupform" method="POST" action="/furnitoret/perditesofurnitorenegrup" autocomplete="off">
                    @csrf
                    @method('patch')
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalperditesofurnitorenegrup" class="modal-title titullimodal">{{ __('perkthime.titullimodalperditesofurnitorenegrup') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeperditesofurnitortnegrup') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="iddyqanetperditesonegrupfurnitore">{{ __('perkthime.percaktodyqanin') }}</label>
                                    <select name="iddyqanet[]" id="iddyqanetperditesonegrupfurnitore" class="form-control @error('iddyqanet') is-invalid @enderror"  multiple="multiple" required>                                              
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                    @error('iddyqanet')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinPerditesoFurnitoreNeGrup()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.perditesobtn') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/furnitoret/furnitoret">        
        @csrf
        @method('delete')
    </form>

    {{-- Forma per fshire te gjithe furnitoret --}}
    <form id="formapertefshiretegjithefurnitoret" method="POST" action="/furnitoret/fshijtegjithefurnitoret">
        @csrf
        @method('delete')
    </form>

    {{-- Forma per ta fshire nje grup furnitoresh --}}
    <form id="formaperfshiregrupfurnitoresh" method="POST" action="/furnitoret/fshijgrupfurnitoresh">
        @csrf
        @method('delete')
    </form>

    {{-- Forma per ta caktivizuar --}}
    <form id="formapercaktivizon" method="POST" action="/furnitoret/caktivizofurnitorin">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per ta aktivizuar --}}
    <form id="formaperaktivizon" method="POST" action="/furnitoret/aktivizoafurnitorin">
        @csrf
        @method('patch')
    </form>
    
@endsection

@section('scripts')

    <script>

        let dyqanet = @php echo $dyqanet; @endphp

        $(document).ready(function(){

            // Dyqanet kur shtohet nje furnitor.
            $('#iddyqanet').select2({
                multiple: true,
                placeholder: "{{ __('perkthime.plceemridyqanit') }}",
                allowClear: true,
                width: 'resolve',
                tags: true
            });

            // Dyqanet kur artikujt perditesohen ne grup.
            $('#iddyqanetperditesonegrupfurnitore').select2({
                multiple: true,
                placeholder: "{{ __('perkthime.plceemridyqanit') }}",
                allowClear: true,
                width: 'resolve',
                tags: true
            });

            // Marrim emrin e skedarit excel qe ngarkohet dhe i vendosim emrin.
            $('#selectofileexcel').on('change',function(){
                //get the file name
                var fileName = $(this).val();
                //replace the "Choose a file" label
                $(this).next('.custom-file-label').html(fileName.split(""));
            });

            // Kur furnitoret qe shtohen me excel nuk jane shtuar plotesisht, atehere hapim nje modal dhe shfaqim furnitoret e pa shtuar.
            @if (Session::has('teShtuarPjeserisht'))
                let artikujtEPaShtuar = "@php echo Session::get('teShtuarPjeserisht'); @endphp";
                swal({
                    title: "{{ __('perkthime.disafurnitoreishtuarexcel') }}",
                    text: artikujtEPaShtuar,
                    showCancelButton: false,
                    icon: 'info',
                    buttons: {
                        cancel: "{{ __('perkthime.mbyllmodalhyrjedalje') }}",
                    },
                    dangerMode: false
                })
            @endif

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                let merrDyqanin = dyqanet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
                if (merrDyqanin) {
                    $('#fitromedyqanid').val(merrDyqanin ? merrDyqanin.id : dyqanet[0].id);
                } else {
                    $('#fitromedyqanid').val(dyqanet[0].id);
                    localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
                }
            } else {
                $('#fitromedyqanid').val(dyqanet[0].id);
                localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
            }

            //Inicializon tabelen e punonjesve
            let tabelaFurnitoreve = $('#tabelafurnitoreve').DataTable({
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
                scrollX: true,
                scrollCollapse: true,
                scrollY: '100vh',
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "{{ __('perkthime.tegjithe') }}"]
                ],
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listafurnitoreve') }}',
                        title: '{{ __('perkthime.listafurnitoreve') }}'
                    }
                ],
                ajax: {
                    url: "/furnitoret/merrfurnitoret/" + $('#fitromedyqanid').val()
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    {
                        sortable: false, 
                        targets: [0, 1]
                    },
                    {
                        targets: 0,
                        checkboxes: {
                            selectRow: true
                        }
                    }
                ],
                select: {
                    style: 'multi'
                },
                columns: [
                    {
                        data: "id",
                        name: 'furnitoret.id',
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'furnitoret.id'
                    },
                    {
                        data: 'statusi',
                        name: 'statusi'
                    },
                    {
                        data: 'dyqanet',
                        name: 'dyqanet'
                    },
                    {
                        data: 'emer',
                        name: 'furnitoret.emer'
                    },
                    {
                        data: 'mbiemer',
                        name: 'furnitoret.mbiemer'
                    },
                    {
                        data: 'kompania',
                        name: 'furnitoret.kompania'
                    },
                    {
                        data: 'nipti',
                        name: 'furnitoret.nipti'
                    },   
                    {
                        data: 'qyteti',
                        name: 'para_qytetet.qyteti'
                    },
                    {
                        data: 'adresa',
                        name: 'furnitoret.adresa'
                    },
                    {
                        data: 'telefon',
                        name: 'furnitoret.telefon'
                    },
                    {
                        data: 'email',
                        name: 'furnitoret.email'
                    },
                    {
                        data: 'updated_at',
                        name: 'furnitoret.updated_at',
                        render: function (data, type, row, meta) {
                            return moment(data).format('YYYY/MM/DD - hh:mm:ss')
                        },
                    },
                    {
                        data: 'created_at',
                        name: 'furnitoret.created_at',
                        render: function (data, type, row, meta) {
                            return moment(data).format('YYYY/MM/DD - hh:mm:ss')
                        },
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });

            $('#tabelafurnitoreve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur filtrojme me dyqan.
            $('#fitromedyqanid').change(function (e) {
                tabelaFurnitoreve.ajax.url("/furnitoret/merrfurnitoret/" + $('#fitromedyqanid').val()).load();
            });

            // Kur klikojme butonin per te fshire ne grup furnitoret.
            $('#butonfshijfurnitorenegrup').on('click', function(e){

                var rows_selected = tabelaFurnitoreve.column(0).checkboxes.selected();
                if (rows_selected.length > 0) {
                    swal({
                        title: "{{ __('perkthime.fshijfurnitoreteselektuar') }}",
                        text: "{{ __('perkthime.fshijmsggjetefurnitortnegrup') }}",
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((dotafshij) => {
                        if (dotafshij) {
                            $.each(rows_selected, function(index, rowId){
                                // Mbush formen me idte e furnitoreve.
                                $('#formaperfshiregrupfurnitoresh').append($('<input>').attr('type', 'hidden').attr('name', 'idfurnitori[]').val(rowId));
                            });
                            $('#formaperfshiregrupfurnitoresh').submit();
                        }
                    });
                    $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                    $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
                } else {

                    swal({
                        title: "{{ __('perkthime.fshijfurnitortegjithe') }}",
                        text: "{{ __('perkthime.fshijmsggjetetegjithefurnitoret') }}",
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((dotafshij) => {
                        if (dotafshij) {
                            $('#formapertefshiretegjithefurnitoret').submit();
                        }
                    });
                    $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                    $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
                }
            });

            // Kur confirmojme modalin per te perditesuar ne grup furnitoret.
            $('#idperditesofurnitorenegrupform').on('submit', function(e){
                var rows_selected = tabelaFurnitoreve.column(0).checkboxes.selected();
                if (rows_selected.length > 0) {
                    $.each(rows_selected, function(index, rowId){
                        // Mbush formen me idte e furnitoreve.
                        $('#idperditesofurnitorenegrupform').append($('<input>').attr('type', 'hidden').attr('name', 'idFurnitoreve[]').val(rowId));
                    });
                }
            });

            // Kur confirmojme modalin per te perditesuar te gjithe furnitoret.
            $('#shtofurnitoremeexcelform').on('submit', function(e){
                $('#shtoFurnitoreMeExcelSubmit').prop('disabled', true);
            });
        });

        // Hap modalin per te shtuar nje furnitor.
        function shtoFurnitorModal() {
            $('#titullimodalshtimafurnitori').html("{{ __('perkthime.shtofurnitor') }}");
            $('#emertxb').val('');
            $('#mbiemertxb').val('');
            $('#emailtxb').val('');
            $('#kompaniaxb').val('');
            $('#niptitxb').val('');
            $('#numer_telefonitxb').val('');
            $('#adresatxb').val('');
            $("#iddyqanet").val([localStorage.getItem("dyqanizgjedhur")]).trigger('change');
            $('#shtofurnitorform').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('POST'));
            $('#shtofurnitorbuton').html("{{ __('perkthime.shtofurnitor') }}");
            $('#shtofurnitorbuton').attr('class', 'btn btn-primary float-right');
            $('#idshtofurnitormodal').modal('show');
        }

        //Anullon shtimin  nje furnitori.
        function anulloShtiminEFurnitorit() {
            $('#idshtofurnitormodal').modal('hide');
        }

        // Shto furnitorin.
        function shtoFurnitor() {

            if (!$('#emertxb').val()) $('#emertxb').addClass( "is-invalid" );
            if (!$('#mbiemertxb').val()) $('#mbiemertxb').addClass( "is-invalid" );
            if (!$('#iddyqanet').val().length > 0) $('#iddyqanet').addClass( "is-invalid" );

            if ($('#emertxb').val() && $('#mbiemertxb').val() && $('#iddyqanet').val().length > 0) {
                $('#shtofurnitorbuton').prop('disabled', true);
                $('#shtofurnitorform').submit();
            }
        }

        // Funksion per te edituar furnitorin.
        function perditesoFurnitorin(idFurnitor, email, emer, mbiemer, id_qyteti, adresa, kompania, nipti, telefon, dyqanet) {
            $('#titullimodalshtimafurnitori').html("{{ __('perkthime.perditesofurnitorin') }}");
            $('#shtofurnitorform').append($('<input>').attr('type', 'hidden').attr('name', 'idfurnitori').val(idFurnitor));   
            $('#shtofurnitorform').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));
            $('#emertxb').val(emer);
            $('#mbiemertxb').val(mbiemer);
            $('#emailtxb').val(email);
            $('#kompaniaxb').val(kompania);
            $('#niptitxb').val(nipti);
            $('#numer_telefonitxb').val(telefon);
            $('#adresatxb').val(adresa);
            $('#qytetiselect').val(id_qyteti);
            let merrdyqanet = [];
            let dyqanetNeVektor = dyqanet.split(',');
            for (let index = 0; index < dyqanetNeVektor.length; index++) {
                merrdyqanet.push(dyqanetNeVektor[index].match(/\d+/)[0]);
            }
            $("#iddyqanet").val(merrdyqanet).trigger('change');
            $('#shtofurnitorbuton').html("{{ __('perkthime.peditesobtn') }}");
            $('#shtofurnitorbuton').attr('class', 'btn btn-warning float-right');
            $('#idshtofurnitormodal').modal('show');
        }

        // Funksion per te fshire furnitorin
        function fshijFurnitor(idUser) {

            swal({
                title: "{{ __('perkthime.fshijmsgfon') }}",
                text: "{{ __('perkthime.fshijmsggjetefun') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idfurnitorperfshirje').val(idUser));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

        // Funksion per te caktivizuar furnitorin.
        function caktivizoFurnitorin(idFurnitor) {

            swal({
                title: "{{ __('perkthime.caktivizomsgfurnitor') }}",
                text: "{{ __('perkthime.caktivizomsggjetefurnitor') }}",
                icon: 'info',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formapercaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idFurnitor').val(idFurnitor));   
                    $('#formapercaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pocaktivizoje') }}");

        }

        // Funksion per te aktivizuar furnitorin.
        function aktivizoFurnitorin(idFurnitor) {

            swal({
                title: "{{ __('perkthime.aktivizomsgfurnitor') }}",
                text: "{{ __('perkthime.aktivizomsggjetefurnitor') }}",
                icon: 'info',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formaperaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idFurnitor').val(idFurnitor));   
                    $('#formaperaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poaktivizoje') }}");

        }

        // Hap modalin per te shtuar furnitore me excel.
        function shtoFurnitoreMeExcelModal(id) {
            $('#idshtofurnitoremeexcel').modal('show');
        }

        // Mbyll modalin per te shtuar furnitore me excel.
        function mbyllModalinShtimFurnitoreMeExcel(id) {
            $('#idshtofurnitoremeexcel').modal('hide');
        }

        // Hap modalin per te perditesuar furnitore ne grup.
        function perditesoFurnitoreNeGrup() {
            $('#idperditesofurnitorenegrup').modal('show');
        }

        // Mbyll modalin per te perditesuar furnitore ne grup.
        function mbyllModalinPerditesoFurnitoreNeGrup() {
            $('#idperditesofurnitorenegrup').modal('hide');
        }

    </script>
 
@endsection