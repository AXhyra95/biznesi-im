@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header titullilart">
                            <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                            {{ __('perkthime.raportetmebazefurnitori') }}
                        </div>
                        <div class="card-body">
                            {{-- Filtrat me date dhe dyqan. --}}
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
                            {{-- Grafiku furnitorit. --}}
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <div id="grafikufurnitoreve" style="width: 100%; height: 500px;"></div>
                                </div>
                            </div>
                            {{-- Tabela furnitorit --}}
                            <hr>
                            <div class="row mt-2">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <table class="table table-striped" id="tabelaraportevetefurnitoreve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.klienti') }}</th>
                                            <th>{{ __('perkthime.shumatotale') }}</th>
                                            <th>{{ __('perkthime.totaliarketimeve') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.totalidebitit') }}</th>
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

@endsection

@section('scripts')

    <script src="{{ asset('bundles/charts/core.js') }}"></script>
    <script src="{{ asset('bundles/charts/charts.js') }}"></script>
    <script src="{{ asset('bundles/charts/animated.js') }}"></script>

    <script>

        // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
        if (localStorage.getItem("dyqanizgjedhur")) {
            $('#iddyqani').val(localStorage.getItem("dyqanizgjedhur"));
        } else {
            let dyqanet = @php echo $dyqanet; @endphp

            $('#iddyqani').val(dyqanet[0].id);
        }

        let tabelaERaportitMeFurnitor;

        $(function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            async function cb(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                await merrTeDhenatPerGrafik();
                if (tabelaERaportitMeFurnitor) {
                    tabelaERaportitMeFurnitor.ajax.url("/raportet/grafikefurnitordate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()).load();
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
            //Inicializon tabelen e raporteve te fuenitoreve.
            tabelaERaportitMeFurnitor = $('#tabelaraportevetefurnitoreve').DataTable({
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
                        filename: "{{ __('perkthime.raportetmebazefurnitori') }}",
                        title: "{{ __('perkthime.raportetmebazefurnitori') }}",
                    }
                ],
                ajax: {
                    url: "/raportet/grafikefurnitordate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()
                },
                order: [[ 0, "desc" ]],
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'furnitoret.id'
                    },
                    {
                        data: 'furnitori',
                        name: 'furnitorfilter'
                    },
                    {
                        data: 'shumatotale',
                        name: 'shumatotale'
                    },
                    {
                        data: 'arketimet',
                        name: 'arketimet'
                    },
                    {
                        data: 'debiti',
                        name: 'debiti'
                    }
                ]
            });

            $('#tabelaraportevetefurnitoreve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur zgjedhim me dyqan.
            $('#iddyqani').change(async function (e) {
                await merrTeDhenatPerGrafik();
                tabelaERaportitMeFurnitor.ajax.url("/raportet/grafikefurnitordate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()).load();
            });
        });

        var chart;

        am4core.ready(async function() {

            am4core.useTheme(am4themes_animated);
            chart = am4core.create('grafikufurnitoreve', am4charts.XYChart)
            chart.colors.step = 2;

            chart.hiddenState.properties.opacity = 0;
            chart.logo.height = -15000;
            chart.paddingBottom = 0;

            chart.scrollbarX = new am4core.Scrollbar();
            
            chart.legend = new am4charts.Legend()
            chart.legend.position = 'top'
            chart.legend.paddingBottom = 20
            chart.legend.labels.template.maxWidth = 95
            
            var xAxis = chart.xAxes.push(new am4charts.CategoryAxis())
            xAxis.dataFields.category = 'category'
            xAxis.renderer.cellStartLocation = 0.1
            xAxis.renderer.cellEndLocation = 0.9
            xAxis.renderer.grid.template.location = 0;
            
            var yAxis = chart.yAxes.push(new am4charts.ValueAxis());
            yAxis.min = 0;

            function createSeries(value, name) {
                var series = chart.series.push(new am4charts.ColumnSeries())
                series.dataFields.valueY = value
                series.dataFields.categoryX = 'category'
                series.name = name
            
                series.events.on("hidden", arrangeColumns);
                series.events.on("shown", arrangeColumns);
            
                var bullet = series.bullets.push(new am4charts.LabelBullet())
                bullet.interactionsEnabled = false
                bullet.dy = 30;
                bullet.label.text = '{valueY}'
                bullet.label.fill = am4core.color('#ffffff')
            
                return series;
            }

            createSeries('first', 'Total');
            createSeries('second', 'Pagesa');
            createSeries('third', 'Krediti');
            
            function arrangeColumns() {
            
                var series = chart.series.getIndex(0);
            
                var w = 1 - xAxis.renderer.cellStartLocation - (1 - xAxis.renderer.cellEndLocation);
                if (series.dataItems.length > 1) {
                    var x0 = xAxis.getX(series.dataItems.getIndex(0), "categoryX");
                    var x1 = xAxis.getX(series.dataItems.getIndex(1), "categoryX");
                    var delta = ((x1 - x0) / chart.series.length) * w;
                    if (am4core.isNumber(delta)) {
                        var middle = chart.series.length / 2;
            
                        var newIndex = 0;
                        chart.series.each(function(series) {
                            if (!series.isHidden && !series.isHiding) {
                                series.dummyData = newIndex;
                                newIndex++;
                            }
                            else {
                                series.dummyData = chart.series.indexOf(series);
                            }
                        })
                        var visibleCount = newIndex;
                        var newMiddle = visibleCount / 2;
            
                        chart.series.each(function(series) {
                            var trueIndex = chart.series.indexOf(series);
                            var newIndex = series.dummyData;
            
                            var dx = (newIndex - trueIndex + middle - newMiddle) * delta
            
                            series.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                            series.bulletsContainer.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                        })
                    }
                }
            }

        });

        // Merr te dhenat e furnitorit per grafikun.
        async function merrTeDhenatPerGrafik() {
            document.getElementById("overlay").style.display = "block";
            await $.ajax({
                url: "/raportet/merrfurnitoretpergrafik/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val(),
                method: 'GET',
                success: function(furnitoret) {
                    let teDhenat = [];
                    for (const furnitori of furnitoret) {
                        teDhenat.push({
                            category: furnitori.emer + " " + furnitori.mbiemer + " - " + furnitori.kodi,
                            first: furnitori.totali,
                            second: furnitori.arketimet,
                            third: furnitori.debiti
                        });
                    }
                    chart.data = teDhenat;
                    document.getElementById("overlay").style.display = "none";
                }
            });
        }

    </script>
 
@endsection