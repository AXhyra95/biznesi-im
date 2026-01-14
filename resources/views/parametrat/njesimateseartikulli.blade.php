@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header titullilart">
                            {{ __('perkthime.krijonjesimatese') }}
                        </div>
                        <div class="card-body">
                            <form id="formanjesitematese" method="POST" action="/parametra/njesimateseartikulli" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="zgjidhnjesinematese">{{ __('perkthime.zgjidhnjesinematese') }}</label>
                                            <select class="form-control" id="zgjidhnjesinematese" name="kodi" style="width: 100%;" required>
                                                <option value="0">{{ __('perkthime.zgjidhnjesinematese') }}</option>
                                                @foreach ($njesiteMatese as $njesiaMatese)
                                                    <option value="{{$njesiaMatese->value}}">{{$njesiaMatese->text}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="njesimatesetxb">{{ __('perkthime.njesimateset') }}</label>
                                            <input id="njesimatesetxb" type="text" class="form-control" placeholder="{{ __('perkthime.njesimateset') }}" name= "njesia" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="simbolitxb">{{ __('perkthime.simboli') }}</label>
                                            <input id="simbolitxb" type="text" class="form-control" placeholder="{{ __('perkthime.simboli') }}" name= "simboli" required>
                                        </div>
                                        <button id="butonisubnjemat" type="submit" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnnjemat') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listanjesivematese') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelanjesivematese" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.njesiamatese') }}</th>
                                            <th>{{ __('perkthime.simboli') }}</th>
                                            <th>{{ __('perkthime.kodinjesisematese') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/njesimateseartikulli">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            $('#zgjidhnjesinematese').select2({
                placeholder: "{{ __('perkthime.plcemrimonedhes') }}",
                allowClear: true,
                theme: "bootstrap4"
            });

            // Kur zgjedhim njesine matese vendosim te dhenat.
            $('#zgjidhnjesinematese').change(() => {

                if ($("#zgjidhnjesinematese option:selected").val() != "0") {
                    $('#simbolitxb').val($("#zgjidhnjesinematese option:selected").text());
                    $('#njesimatesetxb').val($("#zgjidhnjesinematese option:selected").text());
                } else {
                    $('#simbolitxb').val("");
                    $('#njesimatesetxb').val("");
                }
                
            })

            //Inicializon tabelen e monedhave
            $('#tabelanjesivematese').DataTable({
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
                    url: "/parametra/listonjesimateseartikulli"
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
                        name: 'artikuj_njesi_matese.id'
                    },
                    { 
                        data: 'njesia',
                        name: 'artikuj_njesi_matese.njesia'
                    },
                    { 
                        data: 'simboli',
                        name: 'artikuj_njesi_matese.simboli'
                    },
                    { 
                        data: 'kodi',
                        name: 'artikuj_njesi_matese.kodi'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });	

            $('#tabelanjesivematese tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Funksion per te edituar njesite matese
        function editoNjesiMateseArtikulli(idnjesiamatese, njesia, simboli) {
          
            $('.titullilart').html("{{ __('perkthime.perditesotltnjemat') }}");

            $('#formanjesitematese').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(idnjesiamatese));   
            $('#formanjesitematese').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            
            $('#njesimatesetxb').val(njesia);
            $('#simbolitxb').val(simboli);

            $('#butonisubnjemat').html("{{ __('perkthime.peditesobtn') }}")
            $('#butonisubnjemat').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire njesine matese
        function fshijNjesimateseArtikulli(idnjesiamatese) {

            swal({
                title: "{{ __('perkthime.fshijmsgnjemat') }}",
                text: "{{ __('perkthime.fshijmsggjetenjesmat') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(idnjesiamatese));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

    </script>
 
@endsection