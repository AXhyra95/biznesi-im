@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="col-md-12 kokatabele">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.listadyqaneve') }}
                                @can('shtodyqanin')<button onclick="shtoDyqanModal()" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtoadyqan') }}</button>@endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped" id="tabeladyqaneve" style="width: 100%;">
                                <thead>
                                    <th class="roundet-colona-pare">{{ __('perkthime.aksione') }}</th>
                                    <th>{{ __('perkthime.tabelanumer') }}</th>
                                    <th>{{ __('perkthime.emridyqanit') }}</th>
                                    <th>{{ __('perkthime.njesiabiznesit') }}</th>
                                    <th>{{ __('perkthime.qytetiop') }}</th>
                                    <th>{{ __('perkthime.adresadyqanit') }}</th>
                                    <th>{{ __('perkthime.nrtelop') }}</th>
                                    <th>{{ __('perkthime.pershkrimiart') }}</th>
                                    <th class="roundet-colona-fundit">{{ __('perkthime.datashtimit') }}</th>
                                </thead>
                                <tbody>                                            
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal per shtimin e nje dyqani ne sistem -->
    <div class="modal fade" id="idshtodyqan" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtimdyqani" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formadyqanit" method="POST" action="/magazina/dyqanet" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtimdyqani" class="modal-title titullimodal">{{ __('perkthime.krijodyqan') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="emridyqanit">{{ __('perkthime.emridyqanit') }}</label>
                                    <input id="emridyqanit" type="text" value="{{ old('dyqani') }}" class="form-control @error('dyqani') is-invalid @enderror"placeholder="{{ __('perkthime.vendosemrindyqanit') }}" name="dyqani" required>
                                    @error('dyqani')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="njesiabiznesit">{{ __('perkthime.njesiabiznesit') }}</label>
                                    <input id="njesiabiznesit" type="text" class="form-control" placeholder="{{ __('perkthime.vendosnjesineebiznesit') }}" name="njesia_biznesit">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
                                    <select name="id_qytetit" id="qytetiselect" class="form-control" value="{{ old('id_qytetit') }}">
                                        @foreach ($qytetet  as $qyteti)
                                            <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="adresadyqanit">{{ __('perkthime.adresadyqanit') }}</label>
                                    <input id="adresadyqanit" type="text" value="{{ old('adresa') }}" class="form-control @error('adresa') is-invalid @enderror" placeholder="{{ __('perkthime.vendosadresendyqanit') }}" name="adresa" required>
                                    @error('adresa')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                    <input id="numer_telefonitxb" type="number" class="form-control" value="{{ old('telefon') }}" placeholder="{{ __('perkthime.vendosnrtelefoni') }}" name= "telefon">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="pershkrimi">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimi" class="form-control" value="{{ old('pershkrimi') }}" placeholder="{{ __('perkthime.vendospershkrimin') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminDyqanit()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button id="btnshtodyqan" type="submit" class="btn btn-primary float-right">{{ __('perkthime.shtobtndyqan') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/magazina/dyqanet">        
        @csrf  
        @method('delete')
    </form>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Inicializon tabelen e dyqaneve.
            $('#tabeladyqaneve').DataTable({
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
                    url: "/magazina/merradyqanet"
                },
                order: [[ 8, "desc" ]],
                columnDefs: [
                    { 
                        sortable: false,
                        targets: [0]
                    }
                ],        
                columns: [
                    {
                        data: 'action',
                        name: 'action',
                        className: "tabela-artikujve-butonat"
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'dyqanet.id'
                    },
                    {
                        data: 'dyqani',
                        name: 'dyqanet.dyqani'
                    },	
                    {
                        data: 'njesia_biznesit',
                        name: 'dyqanet.njesia_biznesit'
                    },
                    {
                        data: 'qyteti',
                        name: 'para_qytetet.qyteti'
                    },
                    {
                        data: 'adresa',
                        name: 'dyqanet.adresa'
                    },
                    {
                        data: 'telefon',
                        name: 'dyqanet.telefon'
                    },
                    {
                        data: 'pershkrimi',
                        name: 'dyqanet.pershkrimi'
                    },
                    {
                        data: 'created_at',
                        name: 'dyqanet.created_at'
                    }
                ]
            });

            $('#tabeladyqaneve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur klikojme butonin per te shtuar DYQANIN.
            $('#formadyqanit').submit(function (e) {
                $('#btnshtodyqan').prop('disabled', true);
            });
        });

        // Hap modalin per te shtuar nje dyqan.
        function shtoDyqanModal() {
            $('#idshtodyqan').modal('show');
        }

        // Anullon shtimin  nje dyqani.
        function anulloShtiminDyqanit() {
            $('#idshtodyqan').modal('hide');
        }

        // Funksion per te edituar dyqanin
        function editoDyqanin(iddyqani, dyqani, njesia_biznesit, id_qytetit, adresa, telefon, pershkrimi) {
            
            $('#titullimodalshtimdyqani').html("{{ __('perkthime.perditesodyqanin') }}");
            $('#formadyqanit').append($('<input>').attr('type', 'hidden').attr('name', 'iddyqani').val(iddyqani));   
            $('#formadyqanit').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));
            $('#emridyqanit').val(dyqani);
            $('#njesiabiznesit').val(njesia_biznesit);
            $('#qytetiselect').val(id_qytetit);
            $('#adresadyqanit').val(adresa);
            $('#numer_telefonitxb').val(telefon);
            $('#pershkrimi').val(pershkrimi);
            $('#btnshtodyqan').html("{{ __('perkthime.perditesodyqanin') }}");
            $('#btnshtodyqan').attr('class', 'btn btn-warning float-right');
            $('#idshtodyqan').modal('show');
        }

        // Funksion per te fshire dyqanin.
        function fshijDyqanin(iddyqani) {

            swal({
                title: "{{ __('perkthime.fshijmsgdyqan') }}",
                text: "{{ __('perkthime.fshijmsggjetedyqan') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'iddyqaniperfshirje').val(iddyqani));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}");
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

    </script> 
@endsection