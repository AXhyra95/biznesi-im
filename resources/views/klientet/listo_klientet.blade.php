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
                                    {{ __('perkthime.listaklienteve') }}
                                </div>
                                <div class="col-md-3">
                                    @can('shtoklient')
                                        <button onclick="shtoKlientModal()" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtoklientbrn') }}</button>
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    @can('shtoklient')
                                        <button type="button" onclick="shtoKlienteMeExcelModal()" class="btn btn-outline-primary mt-1">{{ __('perkthime.shtonegrup') }}</button>
                                    @endcan
                                    @can('perditesoklient')
                                        <button type="button" onclick="perditesoKlienteNeGrup()" class="btn btn-outline-primary mt-1">{{ __('perkthime.perditesonegrup') }}</button>
                                    @endcan
                                    @can('fshijklientenegrup')
                                        <button type="button" id="butonfshijklientenegrup" class="btn btn-outline-primary mt-1">{{ __('perkthime.fshijnegrup') }}</button>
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
                                    <table class="table table-striped" id="tabelaklienteve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th  style="min-width: 90px;">{{ __('perkthime.aksione') }}</th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.statusiadministratorit') }} </th>
                                            <th>{{ __('perkthime.dyqanettabele') }}</th>
                                            <th>{{ __('perkthime.emerop') }} </th>
                                            <th>{{ __('perkthime.mbiemrop') }}</th>
                                            <th>{{ __('perkthime.kompaniafnt') }}</th>
                                            <th>{{ __('perkthime.menyraidentifikimit') }}</th>
                                            <th>{{ __('perkthime.niptiid') }}</th>
                                            <th>{{ __('perkthime.qytetiop') }}</th>
                                            <th>{{ __('perkthime.shtetiprofil') }}</th>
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

    <!-- Modal per shtimin e nje klienti ne sistem dhe te perditesimit -->
    <div class="modal fade" id="idshtoklientmodal" tabindex="-1" data-backdrop="static" role="dialog" aria-labelledby="titullimodalshtimaklienti" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="shtoklientform" method="POST" action="/klientet/klientet" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtimaklienti" class="modal-title titullimodal">{{ __('perkthime.shtoklientbrn') }}</h5>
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
                                    <label for="menyraidentifikimit">{{ __('perkthime.menyraidentifikimit') }}</label>
                                    <select name="menyra_identifikimit" id="menyraidentifikimit" class="form-control">
                                    </select>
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
                                    <label for="idqyteti">{{ __('perkthime.qytetiop') }}</label>
                                    <input id="idqyteti" type="text" class="form-control" value="{{ old('qyteti') }}" placeholder="{{ __('perkthime.vendosqytetin') }}" name= "qyteti" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                <div class="form-group">
                                    <label for="shtetiklientit">{{ __('perkthime.shtetiklientit') }}</label>
                                    <select class="form-control" id="shtetiklientit" name="shteti" required>
                                        @foreach ($shtetet as $shteti)
                                            <option value="{{$shteti->text}}">{{$shteti->text}}</option>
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
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminEKlientit()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="button" id="shtoklientbuton" onclick="shtoKlient()" class="btn btn-primary float-right">{{ __('perkthime.shtoklientbrn') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per shtimin e klienteve me excel. -->
    <div class="modal fade" id="idshtoklientemeexcel" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtoklientemeexcel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="shtoklientemeexcelform" method="POST" action="{{ route('shtoklientemeexcel') }}" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtoklientemeexcel" class="modal-title titullimodal">{{ __('perkthime.modaltitullshtoklientemeexcel') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeshtoklientemeexcel1') }}</p>
                        <a href="/klientet/shkarkoskedarinshembullshtimexcelklient" class="btn btn-outline-secondary btn-sm">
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
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinShtimKlienteMeExcel()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary" id="shtoKlienteMeExcelSubmit">{{ __('perkthime.butonmodalshtoklientet') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te perditesuar ne grup klintet -->
    <div class="modal fade" id="idperditesoklientenegrup" tabindex="-1" role="dialog" aria-labelledby="titullimodalperditesoklientenegrup" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="idperditesoklientenegrupform" method="POST" action="/klientet/perditesoklientenegrup" autocomplete="off">
                    @csrf
                    @method('patch')
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalperditesoklientenegrup" class="modal-title titullimodal">{{ __('perkthime.titullimodalperditesoklientenegrup') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeperditesoklientetnegrup') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="iddyqanetperditesonegrupkliente">{{ __('perkthime.percaktodyqanin') }}</label>
                                    <select name="iddyqanet[]" id="iddyqanetperditesonegrupkliente" class="form-control @error('iddyqanet') is-invalid @enderror"  multiple="multiple" required>                                              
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
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinPerditesoKlienteNeGrup()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.perditesobtn') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/klientet/klientet">        
        @csrf
        @method('delete')
    </form>

    {{-- Forma per fshire te gjithe klientet --}}
    <form id="formapertefshiretegjitheklientet" method="POST" action="/klientet/fshijtegjitheklientet">
        @csrf
        @method('delete')
    </form>

    {{-- Forma per ta fshire nje grup klientesh --}}
    <form id="formaperfshiregrupklientesh" method="POST" action="/klientet/fshijgrupklientesh">
        @csrf
        @method('delete')
    </form>

    {{-- Forma per ta caktivizuar --}}
    <form id="formapercaktivizon" method="POST" action="/klientet/caktivizoklientin">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per ta aktivizuar --}}
    <form id="formaperaktivizon" method="POST" action="/klientet/aktivizoaklientin">
        @csrf
        @method('patch')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            let menyratEIdentifikimit = [];

            @foreach ($menyratEIdentifikimit  as $menyraIdentifikimit)
                menyratEIdentifikimit.push('@php echo $menyraIdentifikimit @endphp')
            @endforeach

            let menyratEIdentifikimitHtml = "";
            for (let index = 0; index < menyratEIdentifikimit.length; index++) {
                menyratEIdentifikimitHtml += `<option value="${menyratEIdentifikimit[index]}">${menyraIdentifikimitText(menyratEIdentifikimit[index])}</option>`;
            }

            let dyqanet = @php echo $dyqanet; @endphp

            $('#menyraidentifikimit').html(menyratEIdentifikimitHtml);

            // Shteti kur shtohet nje klient.
            $('#shtetiklientit').select2({
                placeholder: "{{ __('perkthime.plczgjidhshtetin') }}",
                theme: 'bootstrap4',
                dropdownParent: $("#idshtoklientmodal"),
            });

            // Dyqanet kur shtohet nje klient.
            $('#iddyqanet').select2({
                multiple: true,
                placeholder: "{{ __('perkthime.plceemridyqanit') }}",
                allowClear: true,
                width: 'resolve',
                tags: true
            });

            // Dyqanet kur artikujt perditesohen ne grup.
            $('#iddyqanetperditesonegrupkliente').select2({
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

            // Kur klientet qe shtohen me excel nuk jane shtuar plotesisht, atehere hapim nje modal dhe shfaqim klientet e pa shtuar.
            @if (Session::has('teShtuarPjeserisht'))
                let artikujtEPaShtuar = "@php echo Session::get('teShtuarPjeserisht'); @endphp";
                swal({
                    title: "{{ __('perkthime.disaklienteishtuarexcel') }}",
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

            // Inicializon tabelen e punonjesve.
            let tabelaKlienteve = $('#tabelaklienteve').DataTable({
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
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listaklienteve') }}',
                        title: '{{ __('perkthime.listaklienteve') }}'
                    }
                ],
                ajax: {
                    url: "/klientet/merrklientet/" + $('#fitromedyqanid').val()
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
                        name: 'klientet.id',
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
                        name: 'klientet.id'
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
                        name: 'klientet.emer'
                    },
                    {
                        data: 'mbiemer',
                        name: 'klientet.mbiemer'
                    },
                    {
                        data: 'kompania',
                        name: 'klientet.kompania'
                    },
                    {
                        data: 'menyraIdentifikimit',
                        name: 'menyraIdentifikimit'
                    }, 
                    {
                        data: 'nipti',
                        name: 'klientet.nipti'
                    },
                    {
                        data: 'qyteti',
                        name: 'klientet.qyteti'
                    },
                    {
                        data: 'shteti',
                        name: 'klientet.shteti'
                    },
                    {
                        data: 'adresa',
                        name: 'klientet.adresa'
                    },
                    {
                        data: 'telefon',
                        name: 'klientet.telefon'
                    },
                    {
                        data: 'email',
                        name: 'klientet.email'
                    },
                    {
                        data: 'updated_at',
                        name: 'klientet.updated_at',
                        render: function (data, type, row, meta) {
                            return moment(data).format('YYYY/MM/DD - hh:mm:ss')
                        },
                    },
                    {
                        data: 'created_at',
                        name: 'klientet.created_at',
                        render: function (data, type, row, meta) {
                            return moment(data).format('YYYY/MM/DD - hh:mm:ss')
                        },
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });

            $('#tabelaklienteve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur filtrojme me dyqan.
            $('#fitromedyqanid').change(function (e) {
                tabelaKlienteve.ajax.url("/klientet/merrklientet/" + $('#fitromedyqanid').val()).load();
            });

            // Kur klikojme butonin per te fshire ne grup klientet.
            $('#butonfshijklientenegrup').on('click', function(e){

                var rows_selected = tabelaKlienteve.column(0).checkboxes.selected();
                if (rows_selected.length > 0) {
                    swal({
                        title: "{{ __('perkthime.fshijklienteteselektuar') }}",
                        text: "{{ __('perkthime.fshijmsggjeteklienrtnegrup') }}",
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((dotafshij) => {
                        if (dotafshij) {
                            $.each(rows_selected, function(index, rowId){
                                // Mbush formen me idte e klienteve.
                                $('#formaperfshiregrupklientesh').append($('<input>').attr('type', 'hidden').attr('name', 'idklienti[]').val(rowId));
                            });
                            $('#formaperfshiregrupklientesh').submit();
                        }
                    });
                    $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                    $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
                } else {

                    swal({
                        title: "{{ __('perkthime.fshijklienttegjithe') }}",
                        text: "{{ __('perkthime.fshijmsggjetetegjitheklientet') }}",
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((dotafshij) => {
                        if (dotafshij) {
                            $('#formapertefshiretegjitheklientet').submit();
                        }
                    });
                    $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                    $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
                }
            });

            // Kur confirmojme modalin per te perditesuar ne grup klientet.
            $('#idperditesoklientenegrupform').on('submit', function(e){
                var rows_selected = tabelaKlienteve.column(0).checkboxes.selected();
                if (rows_selected.length > 0) {
                    $.each(rows_selected, function(index, rowId){
                        // Mbush formen me idte e klienteve.
                        $('#idperditesoklientenegrupform').append($('<input>').attr('type', 'hidden').attr('name', 'idKlienteve[]').val(rowId));
                    });
                }
            });

            // Kur confirmojme modalin per te perditesuar te gjithe klientet.
            $('#shtoklientemeexcelform').on('submit', function(e){
                $('#shtoKlienteMeExcelSubmit').prop('disabled', true);
            });
        });

        // Hap modalin per te shtuar nje klient.
        function shtoKlientModal() {
            $('#titullimodalshtimaklienti').html("{{ __('perkthime.shtoklientbrn') }}");
            $('#emertxb').val('');
            $('#mbiemertxb').val('');
            $('#emailtxb').val('');
            $('#kompaniaxb').val('');
            $('#niptitxb').val('');
            $('#menyraidentifikimit').val('NUIS')
            $('#numer_telefonitxb').val('');
            $('#idqyteti').val('');
            $('#adresatxb').val('');
            $("#iddyqanet").val([localStorage.getItem("dyqanizgjedhur")]).trigger('change');
            $('#shtoklientform').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('POST'));
            $('#shtoklientbuton').html("{{ __('perkthime.shtoklientbrn') }}");
            $('#shtoklientbuton').attr('class', 'btn btn-primary float-right');
            $('#idshtoklientmodal').modal('show');
        }

        //Anullon shtimin  nje klienti.
        function anulloShtiminEKlientit() {
            $('#idshtoklientmodal').modal('hide');
        }

        // Shto klientin.
        function shtoKlient() {

            if (!$('#emertxb').val()) $('#emertxb').addClass( "is-invalid" );
            if (!$('#mbiemertxb').val()) $('#mbiemertxb').addClass( "is-invalid" );
            if (!$('#iddyqanet').val().length > 0) $('#iddyqanet').addClass( "is-invalid" );

            if ($('#emertxb').val() && $('#mbiemertxb').val() && $('#iddyqanet').val().length > 0) {
                $('#shtoklientbuton').prop('disabled', true);
                $('#shtoklientform').submit();
            }
        }

        // Funksion per te edituar klientin.
        function perditesoKlientin(idKlient, email, emer, mbiemer, qyteti, shteti, adresa, kompania, nipti, menyraIdentifikimit, telefon, dyqanet) {
            
            $('#titullimodalshtimaklienti').html("{{ __('perkthime.perditesobtnkl') }}");
            $('#shtoklientform').append($('<input>').attr('type', 'hidden').attr('name', 'idklienti').val(idKlient));   
            $('#shtoklientform').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));
            $('#emertxb').val(emer);
            $('#mbiemertxb').val(mbiemer);
            $('#emailtxb').val(email);
            $('#kompaniaxb').val(kompania);
            $('#menyraidentifikimit').val(menyraIdentifikimit);
            $('#niptitxb').val(nipti);
            $('#numer_telefonitxb').val(telefon);
            $('#adresatxb').val(adresa);
            $('#idqyteti').val(qyteti);
            let merrdyqanet = [];
            let dyqanetNeVektor = dyqanet.split(',');

            for (let index = 0; index < dyqanetNeVektor.length; index++) {
                merrdyqanet.push(dyqanetNeVektor[index].match(/\d+/)[0]);
            }
            
            $('#shtetiklientit').val(shteti).trigger('change');
            $("#iddyqanet").val(merrdyqanet).trigger('change');
            $('#shtoklientbuton').html("{{ __('perkthime.peditesobtn') }}");
            $('#shtoklientbuton').attr('class', 'btn btn-warning float-right');
            $('#idshtoklientmodal').modal('show');
        }

        // Funksion per te fshire klientin
        function fshijKlient(idUser) {

            swal({
                title: "{{ __('perkthime.fshijmsgkl') }}",
                text: "{{ __('perkthime.fshijmsggjetekl') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idklientperfshirje').val(idUser));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

        // Funksion per te caktivizuar klientin.
        function caktivizoKlientin(idKlient) {

            swal({
                title: "{{ __('perkthime.caktivizomsgklient') }}",
                text: "{{ __('perkthime.caktivizomsggjeteklient') }}",
                icon: 'info',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formapercaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idKlient').val(idKlient));   
                    $('#formapercaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pocaktivizoje') }}");

        }

        // Funksion per te aktivizuar klientin.
        function aktivizoKlient(idKlient) {

            swal({
                title: "{{ __('perkthime.aktivizomsgklient') }}",
                text: "{{ __('perkthime.aktivizomsggjeteklient') }}",
                icon: 'info',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formaperaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idKlient').val(idKlient));   
                    $('#formaperaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poaktivizoje') }}");

        }

        // Hap modalin per te shtuar kliente me excel.
        function shtoKlienteMeExcelModal(id) {
            $('#idshtoklientemeexcel').modal('show');
        }

        // Mbyll modalin per te shtuar kliente me excel.
        function mbyllModalinShtimKlienteMeExcel(id) {
            $('#idshtoklientemeexcel').modal('hide');
        }

        // Hap modalin per te perditesuar kliente ne grup.
        function perditesoKlienteNeGrup() {
            $('#idperditesoklientenegrup').modal('show');
        }

        // Mbyll modalin per te perditesuar kliente ne grup.
        function mbyllModalinPerditesoKlienteNeGrup() {
            $('#idperditesoklientenegrup').modal('hide');
        }

    </script>
 
@endsection