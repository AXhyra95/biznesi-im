@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header titullilartpr">
                            {{ __('perkthime.krijotippagese') }}
                        </div>
                        <div class="card-body">
                            <form id="formamenyrepagese" method="POST" action="/parametra/menyrapageses" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="menyrepagesetxb">{{ __('perkthime.menyrapageses') }}</label>
                                            <select id="menyrepagesetxb" class="form-control" name= "tipi_pageses" style="width: 100%;" required>
                                                @foreach ($menyrateELira as $menyraPageses)
                                                    <option value="{{$menyraPageses->value}}">{{$menyraPageses->text}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary float-right butonisubm">{{ __('perkthime.shtobtnmnpg') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listashtet') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelamenyrepagese" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.menyrapageses') }}</th>
                                            <th>{{ __('perkthime.tipipageses') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/menyrapageses">  
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e menyres se pageses
            $('#tabelamenyrepagese').DataTable({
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
                    url: "/parametra/listomenyratepageses"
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
                        name: 'para_tip_pagese.id'
                    },
                    { 
                        data: 'pershkrimi_pageses', 
                        name: 'para_tip_pagese.pershkrimi_pageses'
                    },
                    { 
                        data: 'tipi_pageses', 
                        name: 'para_tip_pagese.tipi_pageses'
                    },
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });

            $('#tabelamenyrepagese tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Fsunksion per te edituar menyren e pageses
        function editometodepagese(idmendyrepagese, menyrapageses) {
            
            $('.titullilartpr').html("{{ __('perkthime.perditesotltmnpg') }}");
            
            $('#formamenyrepagese').append($('<input>').attr('type', 'hidden').attr('name', 'idtipipageses').val(idmendyrepagese));   
            $('#formamenyrepagese').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   
            
            $('#menyrepagesetxb').val(menyrapageses);

            $('.butonisubm').html("{{ __('perkthime.peditesobtnmnpg') }}")
            $('.butonisubm').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire menyren e pageses
        function fshijmetodepagese(idmenyrepagese) {

            swal({
                title: "{{ __('perkthime.fshijmsgmenyrepagese') }}",
                text: "{{ __('perkthime.fshijmsggjetemenyrepagese') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idtippageseperfshirje').val(idmenyrepagese));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

    </script>
 
@endsection