@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row" style="width:100%;">
                                <div class="col-md-12 kokatabele">
                                    <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                    {{ __('perkthime.listafaturavedalese') }}
                                    <a href="/klientet/krijofature" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtofat') }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="reportrange">{{ __('perkthime.filtromedate') }}</label>
                                        <div class="form-control" id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                            <i class="fa fa-calendar"></i>&nbsp;
                                            <span></span> <i class="fa fa-caret-down"></i>
                                            <input type="hidden" id="startrange">
                                            <input type="hidden" id="endrange">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="iddyqani">{{ __('perkthime.fitromedyqan') }}</label>
                                        <select id="iddyqani" class="form-control">                                              
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="fitromegjendjefature">{{ __('perkthime.filtromegjendjefature') }}</label>
                                        <select id="fitromegjendjefature" class="form-control">
                                            <option value="0" selected>{{__('perkthime.tegjitha')}}</option>
                                            <option value="3">{{__('perkthime.statusgjendjefaturepaguar')}}</option>
                                            <option value="2">{{__('perkthime.statusgjendjefaturepjeserisht')}}</option>
                                            <option value="1">{{__('perkthime.statusgjendjefaturepapaguar')}}</option>
                                            <option value="4">{{__('perkthime.statusgjendjefatureanulluar')}}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-striped" id="tabelafaturave" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th style="min-width: 86px;">{{ __('perkthime.aksione') }} </th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datakrijimit') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datapagimit') }}</th>
                                            <th>{{ __('perkthime.nrifatures') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.gjendjafat') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.klienti') }}</th>
                                            <th style="min-width: 80px;">{{ __('perkthime.shumatotale') }}</th>
                                            <th>{{ __('perkthime.shumapaguar') }}</th>
                                            <th>{{ __('perkthime.nentotapatvshlift') }}</th>
                                            <th style="min-width: 60px;">{{ __('perkthime.nentotalift') }}</th>
                                            <th>{{ __('perkthime.zbritjaextra') }}</th>
                                            <th>{{ __('perkthime.transporti') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.punonjesitransaksio') }}</th>
                                            <th style="min-width: 130px;" class="roundet-colona-fundit">{{ __('perkthime.shenimeftr') }}</th>
                                        </thead>
                                        <tbody>                                            
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="8"> </th>
                                                <th> </th>
                                            </tr>
                                        </tfoot>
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
    <form id="formaperfshirje" method="POST" action="/klientet/fshijfature">        
        @csrf
        @method('delete')
    </form>

    <!-- Modal per te paguar faturen -->
    <div class="modal fade" id="idpaguajfaturen" tabindex="-1" role="dialog" aria-labelledby="titulmodalpaguajfaturen" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/klientet/paguajfaturen" autocomplete="off">
                    @csrf @method('patch')
                    <div class="modal-header bg-primary">
                        <h5 id="titulmodalpaguajfaturen" class="modal-title titullimodal">{{ __('perkthime.paguajfaturen') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeaplzb') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="totalifatures">{{ __('perkthime.shumatotale') }} <span class="shumamonedhe"></span></label>
                                    <input type="hidden" id="id_fature" name="id_fature">
                                    <input id="totalifatures" type="number" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" id="containetmenyrepagese">
                                    <label for="monedhafoatures">{{ __('perkthime.menyrapageses') }}</label>
                                    <div class="form-group">
                                        <select id="gjendjafatures" name="id_tip_pagese" class="form-control" value="{{ old('id_tip_pagese') }}">
                                            @foreach ($menyra_pageses as $key => $menyre_pagese)
                                                @if ($key == 0)
                                                    <option selected value="{{$menyre_pagese->id}}">{{$menyre_pagese->pershkrimi_pageses}} </option>
                                                @else 
                                                    <option value="{{$menyre_pagese->id}}">{{$menyre_pagese->pershkrimi_pageses}} </option>
                                                @endif                                                                                
                                            @endforeach
                                        </select>
                                    </div>
                                </div>                
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="data_pageses">{{ __('perkthime.datapageses') }}</label>
                                    <input id="data_pageses" type="date" class="form-control @error('data_pageses') is-invalid @enderror" placeholder="{{ __('perkthime.datapageses') }}" name="data_pageses" required>                                         
                                    @error('data_pageses')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror  
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pertupaguar">{{ __('perkthime.pertupaguar') }} <span class="shumamonedhe"></span></label>
                                    <input id="pertupaguar" onClick="this.select();" step="0.00000001" type="number" value="{{ old('pertupaguar') }}" class="form-control" placeholder="{{ __('perkthime.pertupaguar') }}" name="pertupaguar" required>                                        
                                    <span id="spampershumepagese"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="shenimetransaksion">{{ __('perkthime.shenimetransa') }}</label>
                                    <textarea id="shenimetransaksion" name="shenime" class="form-control" value="{{ old('shenime') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModal()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button  type="submit" class="btn btn-primary" >{{ __('perkthime.paguajfaturen') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta anulluar --}}
    <form id="formaperanullimin" method="POST" action="/klientet/anullofaturen">
        @csrf  
        @method('patch')
    </form>

    {{-- Forma per te rikthyer faturen e anulluar--}}
    <form id="formaperterikthyefanulluar" method="POST" action="/klientet/rikthefatureneanuluar">
        @csrf  
        @method('patch')
    </form>

@endsection

@section('scripts')

    <script>

        let tableFaturave;

        let konfigurimet = @php echo $konfigurimet; @endphp

        let llogaritebankare = @php echo $llogaritebankare; @endphp

        let dyqanet = @php echo $dyqanet; @endphp

        $(function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            function cb(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tableFaturave) {
                    tableFaturave.ajax.url("/klientet/merrfaturat/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val()).load();
                }
            }

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    '{{ __('perkthime.sotdatepicker') }}': [moment(), moment()],
                    '{{ __('perkthime.djedatepicker') }}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '{{ __('perkthime.ditetefundit7datepicker') }}': [moment().subtract(6, 'days'), moment()],
                    '{{ __('perkthime.ditetefundit30datepicker') }}': [moment().subtract(29, 'days'), moment()],
                    '{{ __('perkthime.kymuajdatepicker') }}': [moment().startOf('month'), moment().endOf('month')],
                    // '{{ __('perkthime.muajifunditdatepicker') }}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    '{{ __('perkthime.muajtefundit6datepicker') }}': [moment().subtract(6, 'month'), moment()],
                    '{{ __('perkthime.vitifunditdatepicker') }}': [moment().subtract(1, 'years'), moment()]
                },
                locale: {
                    "format": "YYYY-MM-DD",
                    "separator": " - ",
                    "applyLabel": "{{ __('perkthime.aplikodatepicker') }}",
                    "cancelLabel": "{{ __('perkthime.anullodatepicker') }}",
                    "fromLabel": "{{ __('perkthime.ngadatepicker') }}",
                    "toLabel": "{{ __('perkthime.tekdatepicker') }}",
                    "customRangeLabel": "{{ __('perkthime.mediapazonedatepicker') }}",
                    "daysOfWeek": [
                        "{{ __('perkthime.henedatepicker') }}",
                        "{{ __('perkthime.martedatepicker') }}",
                        "{{ __('perkthime.merkuredatepicker') }}",
                        "{{ __('perkthime.ejtedatepicker') }}",
                        "{{ __('perkthime.premtedatepicker') }}",
                        "{{ __('perkthime.shtunedatepicker') }}",
                        "{{ __('perkthime.djeledatepicker') }}"
                    ],
                    "monthNames": [
                        "{{ __('perkthime.janaredatepicker') }}",
                        "{{ __('perkthime.shkurtdatepicker') }}",
                        "{{ __('perkthime.marsdatepicker') }}",
                        "{{ __('perkthime.prilldatepicker') }}",
                        "{{ __('perkthime.majdatepicker') }}",
                        "{{ __('perkthime.qershordatepicker') }}",
                        "{{ __('perkthime.korrikdatepicker') }}",
                        "{{ __('perkthime.gushtdatepicker') }}",
                        "{{ __('perkthime.shtatordatepicker') }}",
                        "{{ __('perkthime.tetordatepicker') }}",
                        "{{ __('perkthime.nentordatepicker') }}",
                        "{{ __('perkthime.dhjetordatepicker') }}"
                    ],
                    "firstDay": 1
                }
            }, cb);

            cb(start, end);
        });

        $(document).ready(function() {

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                let merrDyqanin = dyqanet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
                if (merrDyqanin) {
                    $('#iddyqani').val(merrDyqanin ? merrDyqanin.id : dyqanet[0].id);
                } else {
                    $('#iddyqani').val(dyqanet[0].id);
                    localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
                }
            } else {
                $('#iddyqani').val(dyqanet[0].id);
                localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
            }

            // Inicializon tabelen e faturave.
            tableFaturave = $('#tabelafaturave').DataTable({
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
                scrollX: true,
                scrollCollapse: true,
                scrollY: '100vh',
                ajax: {
                    url: "/klientet/merrfaturat/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val()
                },
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "{{ __('perkthime.tegjithe') }}"]
                ],
                order: [[ 2, "desc" ]],
                columnDefs: [
                    {
                        sortable: false,
                        targets: [0, 1, 6, 7, 9]
                    },
                    {
                        searchable: false,
                        targets:[0]
                    }
                ],
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listafaturavedalese') }}',
                        title: 'Lista faturave'
                    },
                ],
                columns: [
                    {
                        className: 'dt-control',
                        orderable: false,
                        data: null,
                        defaultContent: ''
                    },
                    {
                        data: 'action', 
                        name: 'action'
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'faturat_dalese.id'
                    },
                    {
                        data: 'datakrijimit', 
                        name: 'faturat_dalese.created_at'
                    },
                    {
                        data: 'data_fatures', 
                        name: 'faturat_dalese.data_fatures'
                    },
                    {
                        data: 'numer_fature', 
                        name: 'faturat_dalese.numer_fature'
                    },
                    {
                        data: 'gjendja', 
                        name: 'gjendja'
                    },
                    {
                        data: 'klienti', 
                        name: 'klientfilter',
                    },
                    {
                        data: 'shumatotale', 
                        name: 'faturat_dalese.total'
                    },
                    {
                        data: 'shumapaguar', 
                        name: 'shumapaguar'
                    },
                    {
                        data: 'nentotalipatvsh',
                        name: 'faturat_dalese.nentotal_patvsh'
                    },
                    {
                        data: 'nentotalimetvsh',
                        name: 'faturat_dalese.nentotal'
                    },
                    {
                        data: 'kostotransporti',
                        name: 'faturat_dalese.transporti'
                    },
                    {
                        data: 'zbritjeextra',
                        name: 'faturat_dalese.zbritja_ekstra'
                    },
                    {
                        data: 'punonjes',
                        name: 'punonjesfilter'
                    },
                    {
                        data: 'shenime',
                        name: 'faturat_dalese.shenime',
                        className: "tabela-kolona-buttonat"
                    }
                ],
                footerCallback: async function (row, data, start, end, display) {
                    let api = this.api();
                    await $.ajax({
                        url: "/klientet/merrtotalinefaturave/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val(),
                        method: 'GET',
                        success: function(data) {

                            let totaliText = "";
                            let totaliPaguarText = "";
                            for (const element of data) {
                                totaliText += formatPrice(element.totali ? element.totali : 0) + " " + element.kodi + " / ";
                                totaliPaguarText += formatPrice(element.totalipaguar ? element.totalipaguar : 0) + " " + element.kodi + " / ";
                            }
                            if(totaliPaguarText) totaliPaguarText = totaliPaguarText.substring(0, totaliPaguarText.length - 2);
                            else totaliPaguarText = "0.00";
                            if(totaliText) totaliText = totaliText.substring(0, totaliText.length - 2);
                            else totaliText = "0.00";
                            api.column(0).footer().innerHTML = "{{ __('perkthime.totalifaturavetablefuter') }} " + totaliText + "<br>" + "{{ __('perkthime.totalifaturavetablefuterpaguar') }} " + totaliPaguarText;
                        }
                    });
                }
            });

            $('#tabelafaturave tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Array to track the ids of the details displayed rows
            const detailRows = [];
            tableFaturave.on('click', 'tbody td.dt-control', function () {
                let tr = event.target.closest('tr');
                let row = tableFaturave.row(tr);
                let idx = detailRows.indexOf(tr.id);
                if (row.child.isShown()) {
                    tr.classList.remove('dt-hasChild');
                    row.child.hide();
                    // Remove from the 'open' array
                    detailRows.splice(idx, 1);
                } else {
                    tr.classList.add('dt-hasChild');
                    row.child(row.data().tabeleArtikujt).show();
                    // Add to the 'open' array
                    if (idx === -1) {
                        detailRows.push(tr.id);
                    }
                }
            });

            // Kur zgjedhim me gjendje fature.
            $('#fitromegjendjefature').change(function (e) {
                tableFaturave.ajax.url("/klientet/merrfaturat/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val()).load();
            });

            // Kur zgjedhim me dyqan.
            $('#iddyqani').change(function (e) {
                tableFaturave.ajax.url("/klientet/merrfaturat/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val()).load();
            });

        });

        // Funksion per te anulluar faturen
        function anulloFaturen(id) {

            swal({
                title: "{{ __('perkthime.anullomsgft') }}",
                text: "{{ __('perkthime.anullomsggjeteft') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperanullimin').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperanullimin').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poanullojebtn') }}");

        }

        // Paguaj faturen
        function paguajFaturen(id) {

            $('#id_fature').val(id);
            let today = new Date().toISOString().split('T')[0];
            $('#data_pageses').val(today);

            $.ajax({
                url: "/klientet/shumaperpagese/" + id,
                method: 'GET',
                success: function(data) {
                    $('.shumamonedhe').html(data[0].kodi);
                    $('#totalifatures').val(data[0].total);
                    if (data[0].vleraperpagese != null) {
                        $('#pertupaguar').val(data[0].vleraperpagese);
                    } else {
                        $('#pertupaguar').val(data[0].total);
                    }
                }
            });
            $('#idpaguajfaturen').modal('show');
        }

        // Rikthe faturen e anulluar
        function riktheFaturenEAnuluar(id) {

            swal({
                title: "{{ __('perkthime.riktheanulluarmsgft') }}",
                text: "{{ __('perkthime.riktheanulluarmsggjeteft') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperterikthyefanulluar').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperterikthyefanulluar').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.porikthejebtn') }}");

        }

        // Mbyll modalin
        function mbyllModal() {
            $('#idpaguajfaturen').modal('hide');
        }

        // Funksion per te fshire furnitorin
        function fshijFaturen(id) {

            swal({
                title: "{{ __('perkthime.fshijmsgfat') }}",
                text: "{{ __('perkthime.fshijmsggjetefat') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

        $('#pertupaguar').keyup(function(event) {
  
            $.ajax({
                url: "/klientet/kontrolloshumen",
                method: 'GET',
                data:{id: $('#id_fature').val(), pertupaguar: event.target.value},
                success: function(data) {
                    if (data == 1) {
                        $('#spampershumepagese').html('');
                    } else {
                        $('#spampershumepagese').html(' <strong class="switalert">{{ __('perkthime.spamvlerameemadhe') }}</strong>');
                        $('#pertupaguar').val(0);
                    }
                }
            });
        });

        // Hap preview per te printuar faturen.
        async function printoFaturen(idFature) {

            let defaultName = '_blank',
            defaultSpecs = [],
            defaultReplace = true,
            defaultStyles = [];
            let name = defaultName, specs = defaultSpecs, replace = defaultReplace, styles = defaultStyles;

            // Html per logon e fatures.
            var logoImage = new Image();
            let emriLogos = konfigurimet.find(konfigurimi => {return konfigurimi.tipi == 'logo_fature'}).vlera;
            let merrUrlELogos = "{{asset('public/img/konfigurime/')}}";
            merrUrlELogos += "/" + emriLogos;
            logoImage.src = merrUrlELogos;
            logoImage.style = "width: 130px; height: 50px;";
            let GetQrcodeHtml = `<div style="align-items: left; display: flex; justify-content: start;">${logoImage.outerHTML}</div>`;

            // Marrim te dhenat e konfigurimeve.
            let emrikompanis = "", niptikompanis = "", tlfkompanis = "", emailkompanis = "", adresakompanis = "";
            for (let index = 0; index < konfigurimet.length; index++) {
                if (konfigurimet[index].tipi == 'subjekti_tregtar') emrikompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'nuis') niptikompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'telefon') tlfkompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'email') emailkompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'adresa') adresakompanis = konfigurimet[index].vlera;
            }

            // Mbushim tabelen e llogarive bankare.
            let tabelaLlogariveBankare = `<table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
            <tr>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.emribankes") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.emrillog") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.iban") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.nrlloga") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.monedhall") }}</th>
            </tr>`;
            for (let index = 0; index < llogaritebankare.length; index++) {
                tabelaLlogariveBankare += `
                <tr>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].emri_bankes}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].emri_llogaris}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].iban}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].nr_llogaris}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].kodi}</td>
                </tr>`;
            }
            tabelaLlogariveBankare += '</table>';

            const url = '';
            const win = await openWindow(url, name, specs);
            $.ajax({
                url: "/klientet/merrfaturenmeid/" + idFature,
                method: 'GET',
                success: async function(data) {

                    // Mbushim tabelen e artikujve.
                    let tabelaArtikujve = `
                        <table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
                        <tr>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.nrfaturenpdf") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.artikulli") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.sasiamuajvbaze") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.njesiamatesepdf") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimipatvshftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimiftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.zbritjaftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalipatvshtable") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalitable") }}</th>
                        </tr>`;
                    for (let index = 0; index < data.artikujt.length; index++) {
                        tabelaArtikujve += `
                            <tr>
                                <td style="border: 1px solid black; padding: 5px;">${index + 1}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].artikulli}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].sasia}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].njesibaze}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].zbritje)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_artikull_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_artikull)}</td>
                            </tr>
                        `;
                    }
                    tabelaArtikujve += '</table>';
                    win.document.write(`
                        <html>
                            <head>
                                <title>{{ __('perkthime.printofaturen') }}</title>
                            </head>
                            <body>
                                ${GetQrcodeHtml}
                                <div style="text-align: center; display: flex; flex-direction: column; margin-top: -10px;">
                                    <h3 style="text-transform: uppercase;">{{ __('perkthime.titullifaturenshitje') }}</h3>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; padding: 0px;">
                                    <div>
                                        <table style="width: 100%;">
                                            <tr><td>{{ __('perkthime.nrfatura') }}</td><td>${data.fatura.numer_fature}</td></tr>
                                            <tr><td>{{ __('perkthime.dyqani') }}</td><td>${data.fatura.dyqani}</td></tr>
                                            <tr><td>{{ __('perkthime.datalsh') }}</td><td>${moment(data.fatura.created_at).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.datapag') }}</td><td>${moment(data.fatura.data_fatures).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.monedhalgr') }}</td><td>${data.fatura.kodi}</td></tr>
                                        </table>
                                    </div>
                                    <div></div>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; margin-top: 20px; border: 1px solid black">
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.infklientit') }}</b>
                                        <div>{{ __('perkthime.emrikompanis') }}: ${data.fatura.emerklienti ? data.fatura.emerklienti : ""} ${data.fatura.mbiemerklienti ? data.fatura.mbiemerklienti : ""}</div>
                                        <div>{{ __('perkthime.niptiklj') }}: ${data.fatura.niptklienti ? data.fatura.niptklienti : ""}</div>
                                        <div>{{ __('perkthime.tlffurni') }}: ${data.fatura.telefonklienti ? data.fatura.telefonklienti : ""}</div>
                                        <div>{{ __('perkthime.emailfurn') }}: ${data.fatura.emailklienti ? data.fatura.emailklienti : ""}</div>
                                        <div>{{ __('perkthime.adresafurn') }}: ${data.fatura.adresaklienti ? data.fatura.adresaklienti : ""}</div>
                                    </div>
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.infkompanis') }}</b>
                                        <div>{{ __('perkthime.emrikompanis') }}: ${emrikompanis ? emrikompanis : ""}</div>
                                        <div>{{ __('perkthime.niptikompanis') }}: ${niptikompanis ? niptikompanis : ""}</div>
                                        <div>{{ __('perkthime.tlfkompanis') }}: ${tlfkompanis ? tlfkompanis : ""}</div>
                                        <div>{{ __('perkthime.emailkompanis') }}: ${emailkompanis ? emailkompanis : ""}</div>
                                        <div>{{ __('perkthime.adresakompanis') }}: ${adresakompanis ? adresakompanis : ""}</div>
                                    </div>
                                </div>
                                ${tabelaArtikujve}
                                <div style="display: grid; grid-template-columns: auto auto auto; gap: 10px; margin-top: 20px;">
                                    <div style="grid-column-start: 1; grid-column-end: 3;">
                                        <p>{{ __('perkthime.shenimeftr') }}: ${data.fatura.shenime ? data.fatura.shenime : ""}
                                    </div>
                                    <div style="text-align: right; padding: 10px;">
                                        <div>{{ __('perkthime.nentotapatvshlift') }}: ${formatPrice(data.fatura.nentotal_patvsh)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.nentotalift') }}: ${formatPrice(data.fatura.nentotal)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.zbritjaextra') }}: ${formatPrice(data.fatura.zbritja_ekstra)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.transporti') }}: ${formatPrice(data.fatura.transporti)} ${data.fatura.kodi}</div>
                                        <div><b>{{ __('perkthime.shumatotale') }}: ${formatPrice(data.fatura.total)} ${data.fatura.kodi}</b></div>
                                    </div>
                                </div>
                                <div>${tabelaLlogariveBankare}</div>
                            </body>
                        </html>
                    `);

                    await new Promise(r => setTimeout(r, 100));
                    win.print();
                    win.close();
                }
            });
        }

    </script>

    <style>
        .aline-center {
            text-align: center;
        }
    </style>
 
@endsection