@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <form id="formakategoriart" method="POST" action="/parametra/kategoriartikulli" autocomplete="off">
                        @csrf
                        <div class="card">
                            <div class="card-header titullilartpr">
                                {{ __('perkthime.krijokategoriartikulli') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="kategoria">{{ __('perkthime.kategoriaart') }}</label>
                                            <input id="kategoria" type="text" class="form-control" placeholder="{{ __('perkthime.kategoriaart') }}" name= "kategoria" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="pershkrimi">{{ __('perkthime.pershkrimish') }}</label>
                                            <textarea name="pershkrimi" id="pershkrimi" cols="30" rows="10" class="form-control" placeholder="{{ __('perkthime.pershkrimiart') }}"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" id="butonisubm" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnkart') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listakategart') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelakategoriartikulli" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.kategoriaartikullit') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/kategoriartikulli">        
        @csrf
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e monedhave
            $('#tabelakategoriartikulli').DataTable({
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
                    url: "/parametra/listokategoriartikulli"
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
                        name: 'artikujt_kategori.id'
                    },
                    { 
                        data: 'kategoria', 
                        name: 'artikujt_kategori.kategoria'
                    },	 
                    { 
                        data: 'pershkrimi', 
                        name: 'artikujt_kategori.pershkrimi'
                    },                 		
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });	

            $('#tabelakategoriartikulli tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Funksion per te edituar kategorin e artikullit
        function editoKategorinArtikulli(id, kategoria, pershkrimi) {
          
            $('.titullilartpr').html("{{ __('perkthime.perditesotltktart') }}");

            $('#formakategoriart').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
            $('#formakategoriart').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            
            $('#kategoria').val(kategoria);
            $('#pershkrimi').val(pershkrimi);

            $('#butonisubm').html("{{ __('perkthime.peditesobtn') }}")
            $('#butonisubm').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire kategorin e artikullit
        function fshijKategorinArtikulli(id) {

            swal({
                title: "{{ __('perkthime.fshijmsgkatart') }}",
                text: "{{ __('perkthime.fshijmsggjetektart') }}",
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