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
                                {{ __('perkthime.listarecetave') }}
                                @can('shtorecete')<button onclick="shtoReceteModal()" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtorecetemodalbtn') }}</button>@endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal per shtimin e nje recete ne sistem -->
    <div class="modal fade" id="idshtorecete" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtimrecete" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="formarecete" method="POST" action="/magazina/recetat" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtimrecete" class="modal-title titullimodal">{{ __('perkthime.krijorecete') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="artikulliiperbere">{{ __('perkthime.zgjidhartikullineperbere') }}</label>
                                    <input type="hidden" id="idartikulliperbere">
                                    <input class="form-control" type="text" onclick="merrArtikujtEPerbere(2)" id="artikulliiperbere" placeholder="{{ __('perkthime.filtroartikullineperbere') }}" style="cursor: pointer" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminRecetes()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button id="btnshtorecete" type="submit" class="btn btn-primary float-right">{{ __('perkthime.shtorecetemodalbtn') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    1734819618467

    1734824339897

    1734819618467

    1734824084172

    1734819618467

    1734824419362

    <!-- Modal i cili shfaq tabelen e artikujve per te filtruar nje artikull -->
    <div class="modal fade" id="zgjidhartikullmmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close mb-1" onclick="anulloFiltriminEArtikullit()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="form-group mb-0 mt-n1">
                        <input type="hidden" id="ruajitipineartikullit">
                        <input type="text" id="kerkoperartikull" placeholder="{{ __('perkthime.filtronjeartikull') }}" class="form-control form-control-lg" style="border: 3px solid #0f93a4;" autofocus>
                    </div>
                    <table id="tabelaartikullitperfilter" class="table table-hover" width="100%">
                        <thead>
                            <th style="min-width: 150px;">{{ __('perkthime.artikulli') }}</th>
                            <th>{{ __('perkthime.barkodiart') }}</th>
                            <th>{{ __('perkthime.cmimishitjes') }}</th>
                            <th>{{ __('perkthime.sasiagjendjeart') }}</th>
                        </thead>
                        <tbody style="cursor:pointer">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){
            let tabelaArtikujve;
            $('#ruajitipineartikullit').val(2);
            // Inicializon tabelen e artikujve per filter.
            tabelaArtikujve = $('#tabelaartikullitperfilter').DataTable({
                language: {
                    search: "",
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
                    select: {
                        rows: "%d {{ __('perkthime.rreshtateselektruar') }}"
                    }
                },
                "bLengthChange":false,
                "bSort":false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "/magazina/recetat/filtroartikujt/" + $('#ruajitipineartikullit').val()
                },
                columns: [
                    {
                        data: 'artikulli',
                        name: 'artikujt.artikulli'
                    },
                    {
                        data: 'barkodi',
                        name: 'artikujt.barkodi'
                    },
                    {
                        data: 'cmimi_ref_dalje',
                        name: 'artikujt.cmimi_ref_dalje',
                        'render': function(data, type, full, meta){
                            return '<div>'+formatPrice(full.cmimi_ref_dalje)+ ' '+full.kodi+'</div>';
                        }
                    },
                    {
                        data: 'sasiaGjendje',
                        name: 'sasiaGjendje',
                        'render': function(data, type, full, meta){
                            let html = "";
                            if (data > 0) {
                                html += '<span class="ml-2 statusfature2">'+data+' '+full.simboli+'</span>';
                            } else if(data == 0) {
                                html += '<span class="ml-2 statusfature3">'+data+' '+full.simboli+'</span>';
                            } else if(data < 0) {
                                html += '<span class="ml-2 statusfature1">'+data+' '+full.simboli+'</span>';
                            }
                            return html;
                        }
                    }
                ]
            });

            // Ve ne pune inputin kur kerkojme me emer artikulli.
            $('#kerkoperartikull').keyup(function() {
                tabelaArtikujve.search($(this).val()).draw();
            });

            // Kur klikojme nje artikull.
            $('#tabelaartikullitperfilter tbody').on( 'click', 'tr', function () {
                let artikulli = tabelaArtikujve.row( this ).data();
                $('#artikulliiperbere').val(artikulli.artikulli);
                $('#idartikulliperbere').val(artikulli.id);
                anulloFiltriminEArtikullit();
            });
        });

        // Kur klikojme imputin e artikullit, shfaqim pese artikujt e pare si parazgjedhje.
        function merrArtikujtEPerbere(tipi) {
            $('#zgjidhartikullmmodal').modal('show');
            $('#ruajitipineartikullit').val(tipi);
        }

        // Mbyll modalin per te listuar artikujt.
        function anulloFiltriminEArtikullit() {
            $('#zgjidhartikullmmodal').modal('hide');
            $('#ruajitipineartikullit').val("");
        }

        // Hap modalin per te shtuar nje recete.
        function shtoReceteModal() {
            $('#idshtorecete').modal('show');
        }

        // Anullon shtimin e recetes.
        function anulloShtiminRecetes() {
            $('#idshtorecete').modal('hide');
        }

    </script>

    <style>
        .dataTables_filter {
            display: none;
        }

        .artikulliiperbere {
            cursor: pointer;
        }
    </style>
@endsection