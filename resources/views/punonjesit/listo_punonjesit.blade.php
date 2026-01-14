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
                                    {{ __('perkthime.listapunonjesve') }}
                                    <a href="/punonjesit/punonjesit" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtobtnopr') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelapunonjesve" style="width: 100%;">
                                        <thead>
                                            <th  style="min-width: 100px;" class="roundet-colona-pare">{{ __('perkthime.aksione') }}</th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.statusiadministratorit') }}</th>
                                            <th>{{ __('perkthime.emerop') }}</th>
                                            <th>{{ __('perkthime.mbiemrop') }}</th>
                                            <th>{{ __('perkthime.rolilb') }}</th>
                                            <th>{{ __('perkthime.dyqanettabele') }}</th>
                                            <th>{{ __('perkthime.emerprd') }}</th>
                                            <th>{{ __('perkthime.emailprd') }}</th>
                                            <th>{{ __('perkthime.qytetiop') }}</th>
                                            <th>{{ __('perkthime.nrtelop') }}</th>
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

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/punonjesit/punonjesit">        
        @csrf  
        @method('delete')
    </form>

    {{-- Forma per ta caktivizuar --}}
    <form id="formapercaktivizon" method="POST" action="/punonjesit/caktivizopunonjesin">
        @csrf  
        @method('patch')
    </form>

    {{-- Forma per ta aktivizuar --}}
    <form id="formaperaktivizon" method="POST" action="/punonjesit/aktivizopunonjesin">
        @csrf  
        @method('patch')
    </form>

@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e punonjesve
            $('#tabelapunonjesve').DataTable({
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
                    url: "/punonjesit/merrpunonjesit"
                },
                order: [[ 0, "desc" ]],
                sort: false,
                columns: [
                    {
                        data: 'action', 
                        name: 'action', 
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
                        data: 'emer', 
                        name: 'users.emer'
                    },
                    { 
                        data: 'mbiemer', 
                        name: 'users.mbiemer'
                    },
                    { 
                        data: 'desc', 
                        name: 'roles.desc'
                    },
                    {
                        data: 'dyqanet',
                        name: 'dyqanet'
                    },
                    { 
                        data: 'username', 
                        name: 'users.username'
                    },
                    { 
                        data: 'email', 
                        name: 'users.email'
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
                        data: 'updated_at',
                        name: 'users.updated_at'
                    },
                    {
                        data: 'created_at',
                        name: 'users.created_at',
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });

            $('#tabelapunonjesve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Funksion per te fshire punonjesin
        function fshijPunonjes(idUser) {

            swal({
                title: "{{ __('perkthime.fshijmsgpn') }}",
                text: "{{ __('perkthime.fshijmsggjetepn') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idpunonjesiperfshirje').val(idUser));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

        // Funksion per te caktivizuar punonjesin.
        function caktivizoPerdorues(idUser) {

            swal({
                title: "{{ __('perkthime.caktivizomspunonjes') }}",
                text: "{{ __('perkthime.caktivizomsggjepunonjes') }}",
                icon: 'info',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formapercaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idPunonjes').val(idUser));   
                    $('#formapercaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pocaktivizoje') }}");

        }

         // Funksion per te aktivizuar punonjsin.
        function aktivizoPerdorues(idUser) {

            swal({
                title: "{{ __('perkthime.aktivizomspunonjes') }}",
                text: "{{ __('perkthime.aktivizomsggjepunonjs') }}",
                icon: 'info',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) {
                    $('#formaperaktivizon').append($('<input>').attr('type', 'hidden').attr('name', 'idPunonjes').val(idUser));   
                    $('#formaperaktivizon').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poaktivizoje') }}");

        }

    </script>
 
@endsection