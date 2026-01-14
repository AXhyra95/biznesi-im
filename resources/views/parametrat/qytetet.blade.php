@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header titullilartpr" >
                            {{ __('perkthime.krijoqytetet') }}
                        </div>
                        <div class="card-body">
                            <form id="formaqyteti" method="POST" action="/parametra/qytetet" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="shtetiselect">{{ __('perkthime.zgjidhshtetin') }}</label>
                                            <select name="idshteti" id="shtetiselect" class="form-control">
                                                <option id="idshteti">{{ __('perkthime.zgjidhshtetin') }}</option>
                                                @foreach ($shtetet  as $shteti)
                                                    <option value="{{$shteti->id}}">{{$shteti->shteti}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="qytetitxb">{{ __('perkthime.qyteti') }}</label>
                                            <input id="qytetitxb" type="text" class="form-control" placeholder="{{ __('perkthime.qyteti') }}" name= "qyteti" required>
                                        </div>
                                        <button type="submit" id="butonisubm" class="btn btn-primary float-right">{{ __('perkthime.shtobtnqt') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                    <div class="card">
                        <div class="card-header kokatabele">
                            {{ __('perkthime.listaqytetet') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelaqyteteve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.shteti') }}</th>
                                            <th>{{ __('perkthime.qyteti') }}</th>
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
    <form id="formaperfshirje" method="POST" action="/parametra/qytetet">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e shteteve
            $('#tabelaqyteteve').DataTable({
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
                    url: "/parametra/listoqytetet"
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
                        name: 'para_qytetet.id'
                    },
                    { 
                        data: 'shteti', 
                        name: 'para_shtetet.shteti'
                    },	
                    { 
                        data: 'qyteti', 
                        name: 'para_qytetet.qyteti'
                    },	                  		
                    {
                        data: 'action', 
                        name: 'action', 
                        className: "tabela-kolona-buttonat"
                    },
                ],
            });	

            $('#tabelaqyteteve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        });

        // Funksion per te edituar qyteti
        function editoQytetin(idqyteti, idshteti, qyteti) {
            
            $('.titullilartpr').html("{{ __('perkthime.perditesotltqt') }}");

            $('#formaqyteti').append($('<input>').attr('type', 'hidden').attr('name', 'idqyteti').val(idqyteti));   
            $('#formaqyteti').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));   

            $('#shtetiselect').val(idshteti);
            $('#qytetitxb').val(qyteti);

            $('#butonisubm').html("{{ __('perkthime.peditesobtnqt') }}")
            $('#butonisubm').attr('class', 'btn btn-warning float-right')

        }

        // Funksion per te fshire qytetin
        function fshijQytetin(idqyteti) {

            swal({
                title: "{{ __('perkthime.fshijmsgqt') }}",
                text: "{{ __('perkthime.fshijmsggjeteqt') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idqytetiperfshirje').val(idqyteti));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

    </script>
 
@endsection