@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header titullilartpr">
                            {{ __('perkthime.krijorolet') }}
                        </div>
                        <div class="card-body">
                            <form id="formaroli" method="POST" action="/parametra/rolet" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="rolixb">{{ __('perkthime.rolilb') }}</label>
                                            <input id="rolixb" type="text" class="form-control" placeholder="{{ __('perkthime.vendosrolin') }}" name= "name" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="descxb">{{ __('perkthime.desclb') }}</label>
                                            <input id="descxb" type="text" class="form-control" placeholder="{{ __('perkthime.vendosdesc') }}" name= "desc" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtorolinbtn') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listarolevet') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelaroleve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.rolilb') }}</th>
                                            <th>{{ __('perkthime.desclb') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/rolet">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function() {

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
                    },
                },
                processing: true,
                serverSide: true,	
                responsive: true,			
                ajax: { 
                    url: "/parametra/listorolet"
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    { 
                        sortable: false, 
                        targets: [2] 
                    }
                ],        
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'roles.id'
                    },
                    { 
                        data: 'name', 
                        name: 'roles.name'
                    },
                    { 
                        data: 'desc', 
                        name: 'roles.desc'
                    },
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });

            $('#tabelaroleve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Fsunksion per te edituar rolin.
        function editoRolin(idroli, name, desc) {
            
            $('.titullilart').html("{{ __('perkthime.perditesotrolin') }}");
            $('#formaroli').append($('<input>').attr('type', 'hidden').attr('name', 'idroli').val(idroli));   
            $('#formaroli').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            $('#rolixb').val(name);
            $('#descxb').val(desc);
            $('.butonisubm').html("{{ __('perkthime.peditesobtn') }}");
            $('.butonisubm').attr('class', 'btn btn-warning float-right');
        }

        // Funksion per te fshire rolin.
        function fshijRolin(idroli) {

            swal({
                title: "{{ __('perkthime.fshijmsgrol') }}",
                text: "{{ __('perkthime.fshijmsggjeterol') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idroli').val(idroli));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

    </script>
 
@endsection