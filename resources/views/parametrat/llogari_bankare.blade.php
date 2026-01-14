@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form id="formallogaribankare" method="POST" action="/parametra/llogaribankare" autocomplete="off">
                        @csrf 
                        <div class="card">
                            <div class="card-header titullilart">
                                {{ __('perkthime.krijollogaribankare') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="llogabanktxb">{{ __('perkthime.emribank') }}</label>
                                            <input id="llogabanktxb" type="text" class="form-control @error('emri_bankes') is-invalid @enderror" value="{{ old('emri_bankes') }}" placeholder="{{ __('perkthime.emribank') }}" name= "emri_bankes" required>
                                            @error('emri_bankes')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="emrilloga">{{ __('perkthime.emrilloga') }}</label>
                                            <input id="emrilloga" type="text" class="form-control @error('emri_llogaris') is-invalid @enderror" value="{{ old('emri_llogaris') }}" placeholder="{{ __('perkthime.emrilloga') }}" name= "emri_llogaris" required>
                                            @error('emri_llogaris')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                        <div class="form-group">
                                            <label for="idiban">{{ __('perkthime.iban') }}</label>
                                            <input id="idiban" type="text" class="form-control @error('iban') is-invalid @enderror" value="{{ old('iban') }}" placeholder="{{ __('perkthime.iban') }}" name= "iban" required>
                                            @error('iban')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                        <div class="form-group">
                                            <label for="nrllogarie">{{ __('perkthime.nrllogarie') }}</label>
                                            <input id="nrllogarie" type="number" class="form-control @error('nr_llogaris') is-invalid @enderror" value="{{ old('nr_llogaris') }}" placeholder="{{ __('perkthime.nrllogarie') }}" name= "nr_llogaris" required>
                                            @error('nr_llogaris')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                        <div class="form-group">
                                            <label for="monedhalgr">{{ __('perkthime.monedhalgr') }}</label>
                                            <select id="monedhalgr" name="id_monedha" class="form-control " required>
                                                @foreach ($monedhat as $monedhe)
                                                    <option value="{{ $monedhe->id }}">{{ $monedhe->kodi }}</option>
                                                @endforeach
                                            </select>
                                            @error('id_monedha')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button id="butonisubm" type="submit" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnllgbk') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listallogban') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelallogarivebankare" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.emribank') }}</th>
                                            <th>{{ __('perkthime.emrilloga') }}</th>
                                            <th>{{ __('perkthime.iban') }}</th>
                                            <th>{{ __('perkthime.nrllogarie') }}</th>
                                            <th>{{ __('perkthime.monedhalgr') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/llogaribankare">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e llogarive bankare
            $('#tabelallogarivebankare').DataTable({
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
                    url: "/parametra/listollogaribankare"
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    { 
                        sortable: false, 
                        targets: [6] 
                    }
                ],        
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'para_llogaria_bankare.id'
                    },
                    { 
                        data: 'emri_bankes', 
                        name: 'para_llogaria_bankare.emri_bankes'
                    },
                    { 
                        data: 'emri_llogaris', 
                        name: 'para_llogaria_bankare.emri_llogaris'
                    },
                    { 
                        data: 'iban', 
                        name: 'para_llogaria_bankare.iban'
                    },
                    { 
                        data: 'nr_llogaris', 
                        name: 'para_llogaria_bankare.nr_llogaris'
                    },
                    { 
                        data: 'kodi', 
                        name: 'para_monedhat.kodi'
                    },	                  		
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });	

            $('#tabelallogarivebankare tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Funksion per te edituar llogarin bankare
        function editoLlogarineBankare(id, emri_bankes, emri_llogaris, iban, nr_llogaris, idmonedhe) {
          
            $('.titullilart').html("{{ __('perkthime.titullperditesollogarban') }}");

            $('#formallogaribankare').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
            $('#formallogaribankare').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            
            $('#llogabanktxb').val(emri_bankes);
            $('#emrilloga').val(emri_llogaris);
            $('#idiban').val(iban);
            $('#nrllogarie').val(nr_llogaris);
            $('#monedhalgr').val(idmonedhe);

            $('#butonisubm').html("{{ __('perkthime.peditesobtn') }}")
            $('#butonisubm').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire llogarin bankare
        function fshijLlogarineBankare(id) {

            swal({
                title: "{{ __('perkthime.fshijmsglgrbnk') }}",
                text: "{{ __('perkthime.fshijmsggjetelgrbnk') }}",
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

    {{-- Ketu javascript --}}
 
@endsection