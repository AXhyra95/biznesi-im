@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header titullilart">
                            <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                            {{ __('perkthime.raportetmebazeartikulli') }}
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label>{{ __('perkthime.filtromedate') }}</label>
                                        <div class="form-control" id="reportrange" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #969595;">
                                            <i class="fa fa-calendar"></i>&nbsp;
                                            <span></span> <i class="fa fa-caret-down"></i>
                                            <input type="hidden" id="startrange">
                                            <input type="hidden" id="endrange">
                                        </div>
                                    </div>
                                </div>
                                {{-- filter me dyqanet --}}
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="iddyqani">{{ __('perkthime.plceemridyqanit') }}</label>
                                        <select id="iddyqani" name="id_dyqani" class="form-control">                                              
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <table class="table table-striped" id="tabelaartikujveteshitur" style="width: 100%;">
                                <thead>
                                    <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                    <th>{{ __('perkthime.artikulli') }}</th>
                                    <th>{{ __('perkthime.sasiaeshitur') }}</th>
                                    <th>{{ __('perkthime.cmimireference') }}</th>
                                    <th class="roundet-colona-fundit">{{ __('perkthime.shumatotale') }}</th>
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
    
@endsection

@section('scripts')

    <script>

        // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
        if (localStorage.getItem("dyqanizgjedhur")) {
            $('#iddyqani').val(localStorage.getItem("dyqanizgjedhur"));
        } else {
            let dyqanet = @php echo $dyqanet; @endphp

            $('#iddyqani').val(dyqanet[0].id);
        }

        let tabelaEArtikujveTeShitur;

        $(function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            function cb(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tabelaEArtikujveTeShitur) {
                    tabelaEArtikujveTeShitur.ajax.url("/raportet/grafikeartikullcustomdate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()).load();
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

        $(document).ready(function(){

            //Inicializon tabelen e punonjesve
            tabelaEArtikujveTeShitur = $('#tabelaartikujveteshitur').DataTable({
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
                scrollX: true,
                scrollCollapse: true,
                scrollY: '100vh',
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, '{{ __('perkthime.tegjithe') }}']
                ],
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        text:"{{ __('perkthime.shkarkomeexcel') }}",
                        filename: "{{ __('perkthime.raportetmebazeartikulli') }}",
                        title: "{{ __('perkthime.raportetmebazeartikulli') }}",
                    },
                ],
                ajax: {
                    url: "/raportet/grafikeartikullcustomdate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()
                },
                order: [[ 0, "desc" ]],
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'artikujt.id'
                    },
                    {
                        data: 'artikulli',
                        name: 'artikujt.artikulli'
                    },
                    {
                        data: 'sasiatotale', 
                        name: 'sasiatotale'
                    },
                    {
                        data: 'cmimiMesatar', 
                        name: 'cmimiMesatar'
                    },
                    {
                        data: 'shumatotale', 
                        name: 'shumatotale'
                    }
                ]
            });

            $('#tabelaartikujveteshitur tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur zgjedhim me dyqan.
            $('#iddyqani').change(async function (e) {
                tabelaEArtikujveTeShitur.ajax.url("/raportet/grafikeartikullcustomdate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()).load();
            });
        });

    </script>
 
@endsection