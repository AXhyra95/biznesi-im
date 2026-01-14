@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <form id="formakategorishp" method="POST" action="/parametra/katshpenzime" autocomplete="off">
                        @csrf
                        <div class="card">
                            <div class="card-header titullilartpr">
                                {{ __('perkthime.krijokategorishpenzimesh') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="kategoria">{{ __('perkthime.kategoriash') }}</label>
                                            <input id="kategoria" type="text" class="form-control" placeholder="{{ __('perkthime.vendoskategorin') }}" name= "kategoria" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="pershkrimi">{{ __('perkthime.pershkrimish') }}</label>
                                            <textarea name="pershkrimi" id="pershkrimi" cols="30" rows="10" class="form-control" placeholder="{{ __('perkthime.vendospershkrimin') }}"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" id="butonisubm" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnksh') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listakategshp') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelakategorishpenzimesh" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.kategoriash') }}</th>
                                            <th>{{ __('perkthime.pershkrimish') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/katshpenzime">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e monedhave
            $('#tabelakategorishpenzimesh').DataTable({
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
                    url: "/parametra/listkatshepnzime"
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
                        name: 'shpenzime_kategori.id'
                    },
                    { 
                        data: 'kategoria', 
                        name: 'shpenzime_kategori.kategoria'
                    },	 
                    { 
                        data: 'pershkrimi', 
                        name: 'shpenzime_kategori.pershkrimi'
                    },                 		
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });	

            $('#tabelakategorishpenzimesh tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Funksion per te edituar kategorin e shpenzimeve
        function editoKategorinShpenzim(id, kategoria, pershkrimi) {
          
            $('.titullilartpr').html("{{ __('perkthime.perditesotltktsh') }}");

            $('#formakategorishp').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
            $('#formakategorishp').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            
            $('#kategoria').val(kategoria);
            $('#pershkrimi').val(pershkrimi);

            $('#butonisubm').html("{{ __('perkthime.peditesobtn') }}")
            $('#butonisubm').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire kategorin e shpenzimeve
        function fshijKategorinShpenzim(id) {

            swal({
                title: "{{ __('perkthime.fshijmsgktsh') }}",
                text: "{{ __('perkthime.fshijmsggjetektsh') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

    </script>
 
@endsection