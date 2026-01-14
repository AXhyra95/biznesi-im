@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header titullilartpr" id="titullilartpr">
                            {{ __('perkthime.krijomonedhe') }}
                        </div>
                        <div class="card-body">
                            <form id="formamonedha" method="POST" action="/parametra/monedhat" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="monedhatxb">{{ __('perkthime.monedha') }}</label>
                                            <input type="hidden" id="emrimonedhes" name="monedha">
                                            <select class="form-control @error('monedha') is-invalid @enderror" id="merrmonedhen" style="width: 100%;" required>
                                                <option></option>
                                                @foreach ($monedhat as $monedha)
                                                    <option value="{{$monedha->code}}">{{$monedha->name}}</option>
                                                @endforeach
                                            </select>
                                            @error('monedha')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="form-group mb-2 @error('kodi') has-danger @enderror">
                                            <label for="kodimonedhes" class="form-label">{{ __('perkthime.kodimonedhes') }}</label>
                                            <input type="text" class="form-control @error('kodi') is-invalid @enderror" id="kodimonedhes" placeholder="{{ __('perkthime.plckodimonedhes') }}" name="kodi" autocomplete="off" required readonly>
                                            @error('kodi')
                                                <div class="error text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group mb-2 @error('simboli') has-danger @enderror">
                                            <label for="simbolimonedhes" class="form-label">{{ __('perkthime.simbolimonedhes') }}</label>
                                            <input type="text" class="form-control @error('simboli') is-invalid @enderror" id="simbolimonedhes" placeholder="{{ __('perkthime.plcsimbolimonedhes') }}" name="simboli" autocomplete="off" required readonly>
                                            @error('simboli')
                                                <div class="error text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-group @error('kursi_kembimit') has-danger @enderror">
                                            <label for="kursikembimit" class="form-label">{{ __('perkthime.kursikembimit') }}</label>
                                            <input type="number" class="form-control @error('kursi_kembimit') is-invalid @enderror" step=".01" id="kursikembimit" value="1.00" placeholder="{{ __('perkthime.plckursikembimit') }}" name="kursi_kembimit" accept="" autocomplete="off" required>
                                            @error('kursi_kembimit')
                                                <div class="error text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <button id="butonisubm" type="submit" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnmn') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listamonedhat') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelamonedhat" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th class="fw-bold" scope="col">{{ __('perkthime.emrimonedhes') }}</th>
                                            <th class="fw-bold" scope="col">{{ __('perkthime.kodimonedhes') }}</th>
                                            <th class="fw-bold" scope="col">{{ __('perkthime.simbolimonedhes') }}</th>
                                            <th class="fw-bold" scope="col">{{ __('perkthime.kursikembimit') }}</th>
                                            <th style="min-width: 70px;" class="roundet-colona-fundit">{{ __('perkthime.aksione') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/monedhat">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            $('#merrmonedhen').select2({
                placeholder: "{{ __('perkthime.plcemrimonedhes') }}",
                allowClear: true,
                theme: "bootstrap4"
            });

            // Kur zgjedhim monedhen bejme kerkese ne server per marrjen e te dhenave te tj
            $('#merrmonedhen').change(() => {

                if ($('#merrmonedhen').val()) {
                    $.ajax({
                        url: "/parametra/monedhat/" + $('#merrmonedhen').val(),
                        method: 'GET',
                        success: function(data) {
                            $('#emrimonedhes').val(data.name);
                            $('#kodimonedhes').val(data.code);
                            $('#simbolimonedhes').val(data.symbol);
                        }
                    });
                } else {
                    $('#emrimonedhes').val("");
                    $('#kodimonedhes').val("");
                    $('#simbolimonedhes').val("");
                }
                
            });

            $('#tabelamonedhat').DataTable({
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
                    url: "/parametra/listomonedhat"
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    { 
                        sortable: false,
                        targets: [5] 
                    }
                ],  
                serverSide: true,
                processing: true,
                aaSorting:[[0,"desc"]],
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'para_monedhat.id'
                    },
                    {
                        data: 'monedha',
                        name: 'para_monedhat.monedha'
                    },
                    {
                        data: 'kodi',
                        name: 'para_monedhat.kodi'
                    },
                    {
                        data: 'simboli',
                        name: 'para_monedhat.simboli'
                    },
                    {
                        data: 'kursi_kembimit',
                        name: 'para_monedhat.kursi_kembimit'
                    },
                    {
                        data: 'action', 
                        name: 'action',
                        className: 'tabela-kolona-buttonat'
                    }
                    
                ]
            });

            $('#tabelamonedhat tbody').on('click', 'tr', function () {
                $(this).toggleClass('selected');
            } );

        });

        // Funksion që mundëson perditesimin e monedhes
        function editoMonedhen(id, emri, kodi, simboli, kursi_kembimit) {
            
            $('#titullilartpr').html("{{ __('perkthime.perditesotltmn') }}");
            $('#formamonedha').append($('<input>').attr('type', 'hidden').attr('name', 'idmonedha').val(id));   
            $('#formamonedha').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));    
            $('#merrmonedhen').val(kodi);
            $('#merrmonedhen').attr('disabled','disabled');
            $('#merrmonedhen').trigger('change');
           
            $('#kodimonedhes').val(kodi);
            $('#simbolimonedhes').val(simboli);
            $('#kursikembimit').val(kursi_kembimit);
           
            $('#butonisubm').html("{{ __('perkthime.peditesobtn') }}");
            $('#butonisubm').attr('class', 'btn btn-warning mb-2 float-right');

        }

        // Funksion per te fshire monedhen
        function fshijMonedhen(idmonedha) {

            swal({
                title: "{{ __('perkthime.fshijmsgmn') }}",
                text: "{{ __('perkthime.fshijmsggjetemn') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idmonedhaperfshirje').val(idmonedha));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

    </script>
 
@endsection