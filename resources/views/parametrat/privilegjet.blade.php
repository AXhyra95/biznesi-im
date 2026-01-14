@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header titullilartpr">
                            {{ __('perkthime.perditesoprivilegjet') }}
                        </div>
                        <div class="card-body">
                            <form id="formaprivilegji" method="POST" action="/parametra/privilegjet" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="privilegjixb">{{ __('perkthime.privilegjilb') }}</label>
                                            <input id="privilegjixb" type="text" class="form-control" placeholder="{{ __('perkthime.vendosprivilegjin') }}" name= "name" readonly required>
                                        </div>
                                        <div class="form-group">
                                            <label for="descxb">{{ __('perkthime.desclb') }}</label>
                                            <input id="descxb" type="text" class="form-control" placeholder="{{ __('perkthime.vendosdesc') }}" name= "desc" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="categoryxb">{{ __('perkthime.kateprivlabel') }}</label>
                                            <input id="categoryxb" type="text" class="form-control" placeholder="{{ __('perkthime.vendoskategpriv') }}" name= "category" required>
                                        </div>
                                        <button type="submit" class="btn btn-warning float-right butonisubm">{{ __('perkthime.peditesobtn') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listaprivilegjevet') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelaprivilegjeve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.privilegjilb') }}</th>
                                            <th>{{ __('perkthime.desclb') }}</th>
                                            <th>{{ __('perkthime.kateprivlabel') }}</th>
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

@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e privilegjeve
            $('#tabelaprivilegjeve').DataTable({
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
                    url: "/parametra/listoprivilegjet"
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
                        name: 'permissions.id'
                    },
                    { 
                        data: 'name', 
                        name: 'permissions.name'
                    },
                    { 
                        data: 'desc', 
                        name: 'permissions.desc'
                    },
                    { 
                        data: 'category', 
                        name: 'permissions.category'
                    },
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });

            $('#tabelaprivilegjeve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Fsunksion per te edituar privilegjin.
        function perditesoPrivilegjin(idprivilegji, name, desc, category) {
            
            $('#formaprivilegji').append($('<input>').attr('type', 'hidden').attr('name', 'idprivilegji').val(idprivilegji));   
            $('#privilegjixb').val(name);
            $('#descxb').val(desc);
            $('#categoryxb').val(category);
        }

    </script>
 
@endsection