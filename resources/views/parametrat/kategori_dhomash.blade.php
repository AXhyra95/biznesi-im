@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <form id="formakategoridhome" method="POST" action="/parametra/katdhomave" autocomplete="off">
                        @csrf
                        <div class="card">
                            <div class="card-header titullilartpr">
                                {{ __('perkthime.krijokategoridhomash') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mt-n2">
                                        <div class="form-group">
                                            <label for="kategoria">{{ __('perkthime.kategoriash') }}</label>
                                            <input id="kategoria" type="text" class="form-control" placeholder="{{ __('perkthime.vendoskategorin') }}" name= "kategoria" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-n3">
                                        <div class="form-group">
                                            <label for="pershkrimi">{{ __('perkthime.pershkrimish') }}</label>
                                            <textarea name="pershkrimi" id="pershkrimi" cols="30" rows="10" class="form-control" placeholder="{{ __('perkthime.vendospershkrimin') }}"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="monedhasle">{{ __('perkthime.monedhashpe') }}</label>
                                            <select name="id_monedha" id="monedhasle" class="form-control" value="{{ old('id_monedha') }}">                                              
                                                @foreach ($monedhat as $monedha)
                                                    <option value="{{$monedha->id}}">{{$monedha->kodi}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-n3">
                                        <div class="form-group">
                                            <label for="vleraekstraperterritur">{{ __('perkthime.vleraexperterritur') }}</label>
                                            <input id="vleraekstraperterritur" onClick="this.select();" type="text" value="0" class="form-control @error('ekstra_te_rritur') is-invalid @enderror" placeholder="{{ __('perkthime.vendosvlerenexperterritur') }}" name="ekstra_te_rritur" required>
                                            @error('ekstra_te_rritur')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-n3">
                                        <div class="form-group">
                                            <label for="vleraekstraperterinje">{{ __('perkthime.vleraekstraperterinje') }}</label>
                                            <input id="vleraekstraperterinje" onClick="this.select();" type="text" value="0" class="form-control @error('ekstra_te_rinje') is-invalid @enderror" placeholder="{{ __('perkthime.vendosvlerenexperterinje') }}" name="ekstra_te_rinje" required>
                                            @error('ekstra_te_rinje')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-n3">
                                        <div class="form-group">
                                            <label for="vleraexperfemije">{{ __('perkthime.vleraexperfemije') }}</label>
                                            <input id="vleraexperfemije" onClick="this.select();" type="text" value="0" class="form-control @error('ekstra_femije') is-invalid @enderror" placeholder="{{ __('perkthime.vendosvlerenexperfemije') }}" name="ekstra_femije" required>
                                            @error('ekstra_femije')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-n3">
                                        <div class="form-group">
                                            <label for="vleraexperfoshnja">{{ __('perkthime.vleraexperfoshnja') }}</label>
                                            <input id="vleraexperfoshnja" onClick="this.select();" type="text" value="0" class="form-control @error('ekstra_foshnja') is-invalid @enderror" placeholder="{{ __('perkthime.vendosvlerenexperfoshnja') }}" name="ekstra_foshnja" required>
                                            @error('ekstra_foshnja')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer mt-n5">
                                <button type="submit" id="butonisubm" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnkdhomave') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listakategsdhomave') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelakategoridhomash" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.kategoriash') }}</th>
                                            <th>{{ __('perkthime.pershkrimish') }}</th>
                                            <th>{{ __('perkthime.monedhashpe') }}</th>
                                            <th>{{ __('perkthime.vleraexperterritur') }}</th>
                                            <th>{{ __('perkthime.vleraekstraperterinje') }}</th>
                                            <th>{{ __('perkthime.vleraexperfemije') }}</th>
                                            <th>{{ __('perkthime.vleraexperfoshnja') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/katdhomave">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e monedhave
            $('#tabelakategoridhomash').DataTable({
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
                    url: "/parametra/listokategoridhome"
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    { 
                        sortable: false, 
                        targets: [7] 
                    }
                ],
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'kategori_dhomash.id'
                    },
                    {
                        data: 'kategoria', 
                        name: 'kategori_dhomash.kategoria'
                    },	 
                    {
                        data: 'pershkrimi', 
                        name: 'kategori_dhomash.pershkrimi'
                    },
                    {
                        data: 'kodi', 
                        name: 'para_monedhat.kodi'
                    },
                    {
                        data: 'ekstra_te_rritur', 
                        name: 'kategori_dhomash.ekstra_te_rritur'
                    },
                    {
                        data: 'ekstra_te_rinje', 
                        name: 'kategori_dhomash.ekstra_te_rinje'
                    },
                    {
                        data: 'ekstra_femije', 
                        name: 'kategori_dhomash.ekstra_femije'
                    },
                    {
                        data: 'ekstra_foshnja', 
                        name: 'kategori_dhomash.ekstra_foshnja'
                    },
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });	

            $('#tabelakategoridhomash tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Funksion per te edituar kategorin e dhomes.
        function editoKategorinDhomes(id, kategoria, id_monedha, ekstra_te_rritur, ekstra_femije, ekstra_foshnja, ekstra_te_rinje, pershkrimi) {

            $('.titullilartpr').html("{{ __('perkthime.perditesotltktdhome') }}");

            $('#formakategoridhome').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
            $('#formakategoridhome').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   

            $('#kategoria').val(kategoria);
            $('#monedhasle').val(id_monedha);
            $('#vleraekstraperterritur').val(ekstra_te_rritur);
            $('#vleraekstraperterinje').val(ekstra_femije);
            $('#vleraexperfemije').val(ekstra_foshnja);
            $('#vleraexperfoshnja').val(ekstra_te_rinje);
            $('#pershkrimi').val(pershkrimi);

            $('#butonisubm').html("{{ __('perkthime.peditesobtndhome') }}")
            $('#butonisubm').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire kategorin e dhomes.
        function fshijKategorinDhomes(id) {

            swal({
                title: "{{ __('perkthime.fshijmsgktdhome') }}",
                text: "{{ __('perkthime.fshijmsggjetektdhome') }}",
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