@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row" style="width:100%;">
                                <div class="col-md-12 kokatabele">
                                    <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                    {{ __('perkthime.listaadmineve') }}
                                    <a href="/adminet/shtoadmin" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtobtnadmin') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="tabelaadministratoreve">
                                            <thead>
                                                <th style="min-width: 120px;" class="roundet-colona-pare">{{ __('perkthime.aksione') }}</th>
                                                <th scope="col">{{ __('perkthime.tabelanumer') }}</th>
                                                <th scope="col">{{ __('perkthime.statusiadministratorit') }}</th>
                                                <th scope="col">{{ __('perkthime.emermbiemer') }}</th>
                                                <th scope="col">{{ __('perkthime.emailprd') }}</th>
                                                <th scope="col">{{ __('perkthime.username') }}</th>
                                                <th scope="col">{{ __('perkthime.flefshmeriatxb') }}</th>
                                                <th scope="col">{{ __('perkthime.qytetiop') }}</th>
                                                <th scope="col">{{ __('perkthime.nrtelop') }}</th>
                                                <th scope="col">{{ __('perkthime.nipti') }}</th>
                                                <th scope="col" style="min-width: 100px;">{{ __('perkthime.lagjaop') }}</th>
                                                <th scope="col" style="min-width: 150px;">{{ __('perkthime.adresaop') }}</th>
                                                <th scope="col">{{ __('perkthime.krijuar') }}</th>
                                                <th scope="col" class="roundet-colona-fundit">{{ __('perkthime.dataperditesimit') }}</th>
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
        </div>
    </section>

    <!-- Modal per te ndryshuar vlefshmerine te administratorit. -->
    <div class="modal fade" id="idvlefshmeria" tabindex="-1" role="dialog" aria-labelledby="titulmodalvlefshmeria" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/adminet/ndryshovlefshmerine" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titulmodalvlefshmeria" class="modal-title titullimodal">{{ __('perkthime.ndryshovlefshmerine') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjevlefsherine') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="hidden" id="id_user" name="id_user">
                                    <label for="vlefshmeria">{{ __('perkthime.dataskadences') }}</label>
                                    <input id="vlefshmeria" type="date" class="form-control @error('vlefshmeria') is-invalid @enderror" placeholder="{{ __('perkthime.vendosdataskadences') }}" name="vlefshmeria" required>                                         
                                    @error('vlefshmeria')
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
                                    <label for="shenime">{{ __('perkthime.shenimeftr') }}</label>
                                    <textarea id="shenime" name="shenime" class="form-control" value="{{ old('shenime') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModal()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button  type="submit" class="btn btn-primary" >{{ __('perkthime.perfundobtm') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te gjeneruar token per programin fiskal. -->
    <div class="modal fade" id="idgjenerotoken" tabindex="-1" role="dialog" aria-labelledby="titulmodalgjenrotoken" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/adminet/gjenerotokenfiskal" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titulmodalgjenrotoken" class="modal-title titullimodal">{{ __('perkthime.gjenrotokentitullmodal') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjegjenrotoken') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="hidden" id="iduserfiskal" name="id_user">
                                    <label for="emailtxb">{{ __('perkthime.emailprd') }}</label>
                                    <input id="emailtxb" type="text" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="{{ __('perkthime.emailprdplc') }}" required>
                                    @error('email')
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
                                    <label for="passwordtxb">{{ __('perkthime.fjalekalimiprd') }}</label>
                                    <input id="passwordtxb" type="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="{{ __('perkthime.fjalekalimiprdplc') }}" required>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModal()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button  type="submit" class="btn btn-primary" >{{ __('perkthime.perfundobtm') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/adminet/adminet">
        @csrf
        @method('delete')
    </form>

    {{-- Forma per ta caktivizuar --}}
    <form id="formapercaktivizon" method="POST" action="/adminet/caktivizoadministratorin">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per ta aktivizuar --}}
    <form id="formaperaktivizon" method="POST" action="/adminet/aktivizoadministratorin">
        @csrf  
        @method('patch')
    </form>

    {{-- Forma per tu kycur tek nje llogari tjeter. --}}
    <form method="POST" id="formpertukycur" action="/adminet/kycumeid">
        @csrf
        <input type="hidden" name="id_user" id="userperlogin">
    </form>

@endsection

@section('scripts')

    <script>

        $(document).ready(function(){
            //Inicializon tabelen e administratoreve.
            $('#tabelaadministratoreve').DataTable({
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
                bFilter: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "/adminet/merradminet"
                },
                search: {
                    "regex": true
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    {
                        sortable: false,
                        targets: [10]
                    }
                ],
                columns: [
                    {
                        data: 'action',
                        name: 'action',
                        className: "tabela-kolona-buttonat"
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'users.id'
                    },
                    {
                        data: 'statusi',
                        name: 'statusi'
                    },
                    {
                        data: 'admini',
                        name: 'fullname'
                    },
                    { 
                        data: 'email',
                        name: 'users.email'
                    },
                    { 
                        data: 'username',
                        name: 'users.username'
                    },
                    { 
                        data: 'vlefshmeria',
                        name: 'users.vlefshmeria'
                    },
                    { 
                        data: 'qyteti',
                        name: 'para_qytetet.qyteti'
                    },
                    { 
                        data: 'telefon',
                        name: 'users.telefon'
                    },
                    {
                        data: 'nipti',
                        name: 'users.nipti'
                    },
                    {
                        data: 'lagja',
                        name: 'users.lagja'
                    },
                    {
                        data: 'adresa',
                        name: 'users.adresa'
                    },
                    {
                        data: 'created_at',
                        name: 'users.created_at'
                    },
                    {
                        data: 'updated_at',
                        name: 'users.updated_at',
                        className: "tabela-kolona-buttonat"
                    },
                ]
            });

            $('#tabelaadministratoreve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });
        
        // Funksion per te fshire administratorin.
        function fshijAdmin(idUser) {

            swal({
                title: "{{ __('perkthime.fshijmsgadmin') }}",
                text: "{{ __('perkthime.fshijmsggjeteadmin') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idadmin').val(idUser));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

        // Hap modalin per te ndryshuar vlefshmerine e administratorin.
        function ndryshoVlefshmerine(idUser) {
            $('#id_user').val(idUser);
            $('#idvlefshmeria').modal('show');
        }

        // Mbyll modalin.
        function mbyllModal() {
            $('#idvlefshmeria').modal('hide');
        }

        // Funksion per te caktivizuar administratorin.
        function caktivizoPerdorues(idUser) {

            swal({
                title: "{{ __('perkthime.caktivizomsgadmin') }}",
                text: "{{ __('perkthime.caktivizomsggjeteadmin') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formapercaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idadmin').val(idUser));   
                    $('#formapercaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pocaktivizoje') }}");

        }

        // Funksion per te aktivizuar administratorin.
        function aktivizoPerdorues(idUser) {

            swal({
                title: "{{ __('perkthime.aktivizomsgadmin') }}",
                text: "{{ __('perkthime.aktivizomsggjeteadmin') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formaperaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idadmin').val(idUser));   
                    $('#formaperaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poaktivizoje') }}");

        }

        // Hap modalin per te gjeneruar token per programin fiskal.
        function gjeneroTokenModal(idUser) {
            $('#iduserfiskal').val(idUser);
            $('#idgjenerotoken').modal('show');
        }

        // Aktivizon formen per tu kycur ne nje llogari tjter.
        function kycuNeLlogari(idUser) {
            $('#userperlogin').val(idUser);
            $('#formpertukycur').submit();
        }


    </script>
 
@endsection