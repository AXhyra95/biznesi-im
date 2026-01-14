@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header titullilart">
                            {{ __('perkthime.krijotvsh') }}
                        </div>
                        <div class="card-body">
                            <form id="formatvsh" method="POST" action="/parametra/tvsh" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="vleratvshxb">{{ __('perkthime.vleratvsh') }}</label>                                            
                                            <div class="input-group">
                                                <input id="vleratvshxb" type="number" class="form-control" placeholder="{{ __('perkthime.vendosvlerentvsh') }}" name= "vlera" required>
                                                <div class="input-group-append">
                                                    <input class="input-group-text" style="max-width: 50px;" type="text" value="%" readonly="true">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="koditvsh">{{ __('perkthime.koditvsh') }}</label>
                                            <input id="koditvsh" type="text" class="form-control" placeholder="{{ __('perkthime.vendoskodintvsh') }}" name= "kodi" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="perjashtuarngatvsh">{{ __('perkthime.perjashtuarngatvsh') }}</label>
                                            <select class="form-control" id="perjashtuarngatvsh" name="perjashtimitvsh" style="width: 100%;">
                                                <option value="">{{ __('perkthime.epapaerjashtuar') }}</option>
                                                <option value="TYPE_1">{{ __('perkthime.tipi1') }}</option>
                                                <option value="TYPE_2">{{ __('perkthime.tipi2') }}</option>
                                                <option value="MARGIN_SCHEME_309">{{ __('perkthime.skemamarzhitagjentudhetim') }}</option>
                                                <option value="MARGIN_SCHEME_I">{{ __('perkthime.skemamarzhitvepraarti') }}</option>
                                                <option value="MARGIN_SCHEME_F">{{ __('perkthime.skemamarzhitmarllateperdorur') }}</option>
                                                <option value="MARGIN_SCHEME_J">{{ __('perkthime.skemamarzhitartikujtkoleksionantike') }}</option>
                                                <option value="TAX_FREE">{{ __('perkthime.patakse') }}</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtotvshbtn') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listatvsh') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelaroleve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.vleratvsh') }}</th>
                                            <th>{{ __('perkthime.koditvsh') }}</th>
                                            <th>{{ __('perkthime.perjashtuarngatvsh') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.aksione') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/tvsh">        
        @csrf
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function() {

            // Kodin e tvsh e ben upercase.
            $("#koditvsh").keyup(function() {
                this.value = this.value.toLocaleUpperCase();
            });

            // Inicializon tabelen e roleve.
            $('#tabelaroleve').DataTable({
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
                    }
                },
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "/parametra/listotvsh"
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
                        name: 'para_tvsh.id'
                    },
                    { 
                        data: 'vlera', 
                        name: 'para_tvsh.vlera'
                    },
                    { 
                        data: 'kodi', 
                        name: 'para_tvsh.kodi'
                    },
                    { 
                        data: 'perjashtimitvsh', 
                        name: 'para_tvsh.perjashtimitvsh'
                    },
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });

            $('#tabelaroleve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Fsunksion per te edituar tvsh.
        function editoTvsh(idtvsh, vlera, kodi, perjashtuarngatvsh) {
            
            $('.titullilart').html("{{ __('perkthime.perditesottvsh') }}");
            $('#formatvsh').append($('<input>').attr('type', 'hidden').attr('name', 'idtvsh').val(idtvsh));   
            $('#formatvsh').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            $('#vleratvshxb').val(vlera);
            $('#perjashtuarngatvsh').val(perjashtuarngatvsh);
            $('#koditvsh').val(kodi);
            $('.butonisubm').html("{{ __('perkthime.peditesobtn') }}");
            $('.butonisubm').attr('class', 'btn btn-warning float-right');
        }

        // Funksion per te fshire tvsh.
        function fshijTvsh(idtvsh) {

            swal({
                title: "{{ __('perkthime.fshijmsgtvsh') }}",
                text: "{{ __('perkthime.fshijmsggjetetvsh') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idtvsh').val(idtvsh));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

    </script>
 
@endsection