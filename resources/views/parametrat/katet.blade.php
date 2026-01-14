@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <form id="formakatet" method="POST" action="/parametra/katet" autocomplete="off">
                        @csrf
                        <div class="card">
                            <div class="card-header titullilartpr">
                                {{ __('perkthime.krijokatet') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="katiid">{{ __('perkthime.kati') }}</label>
                                            <input id="katiid" type="text" class="form-control" placeholder="{{ __('perkthime.vendoskatin') }}" name= "kati" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="iddyqani">{{ __('perkthime.percaktohotelin') }}</label>
                                            <select name="id_dyqani" id="iddyqani" class="form-control" required>
                                                @foreach ($dyqanet  as $dyqani)
                                                    <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                @endforeach
                                            </select>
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
                                <button type="submit" id="butonisubm" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnkatin') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listakatet') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="fitromehotel">{{ __('perkthime.fitromehotel') }}</label>
                                        <select id="fitromehotel" class="form-control">                                              
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelakateve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.hotelikatit') }}</th>
                                            <th>{{ __('perkthime.kati') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/katet">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                $('#iddyqani').val(localStorage.getItem("dyqanizgjedhur"));
                $('#fitromehotel').val(localStorage.getItem("dyqanizgjedhur"));
            }

            // Kur zgjedhim dyqanin e ruajm ne local storage.
            $('#iddyqani').change(function (e) {
                localStorage.setItem("dyqanizgjedhur", $('#iddyqani').val());
            });

            //Inicializon tabelen e kateve.
            let tableKatet = $('#tabelakateve').DataTable({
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
                    url: "/parametra/listokatet/" + localStorage.getItem("dyqanizgjedhur")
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
                        name: 'katet.id'
                    },
                    { 
                        data: 'dyqani', 
                        name: 'dyqanet.dyqani'
                    },
                    {
                        data: 'kati', 
                        name: 'katet.kati'
                    },
                    { 
                        data: 'pershkrimi', 
                        name: 'katet.pershkrimi'
                    },
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });	

            $('#tabelakateve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur filtrojme me dyqan.
            $('#fitromehotel').change(function (e) {
                localStorage.setItem("dyqanizgjedhur", $('#fitromehotel').val());
                tableKatet.ajax.url("/parametra/listokatet/" + localStorage.getItem("dyqanizgjedhur")).load();
            });
        });

        // Funksion per te edituar katin.
        function editoKatin(id, id_dyqani, kati, pershkrimi) {
          
            $('.titullilartpr').html("{{ __('perkthime.perditesotltkatin') }}");

            $('#formakatet').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
            $('#formakatet').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            
            $('#katiid').val(kati);
            $('#iddyqani').val(id_dyqani);
            $('#pershkrimi').val(pershkrimi);

            $('#butonisubm').html("{{ __('perkthime.peditesobtnkati') }}")
            $('#butonisubm').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire katin.
        function fshijKatin(id) {

            swal({
                title: "{{ __('perkthime.fshijmsgkatin') }}",
                text: "{{ __('perkthime.fshijmsggjetekate') }}",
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