@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            {{-- Kardsat e shtimit --}}
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 col-xl-3">
                    <a href="/klientet/krijofature">
                        <div class="card card-statistic-1" style="background: #e4e4e4;">
                            <div class="card-icon korrier-dash-card" style="margin: 18px 15px 10px 10px !important;">
                                <i class="fas fa-plus" style="vertical-align: 0;"></i>
                            </div>
                            <div class="card-wrap">
                                <div style="padding: 48px;">
                                    <div class="text-right">
                                        <h6 class="font-light mb-0" style="color: #666666;">
                                            {{ __('perkthime.gjeneroshitje') }}
                                        </h6>
                                        <span class="text-muted"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 col-xl-3">
                    <a href="/furnitoret/krijofature">
                        <div class="card card-statistic-1" style="background: #e4e4e4;">
                            <div class="card-icon korrier-dash-card" style="margin: 18px 15px 10px 10px !important;">
                                <i class="fas fa-plus" style="vertical-align: 0;"></i>
                            </div>
                            <div class="card-wrap">
                                <div style="padding: 48px;">
                                    <div class="text-right">
                                        <h6 class="font-light mb-0" style="color: #666666;">
                                            {{ __('perkthime.bejfurnizim') }}
                                        </h6>
                                        <span class="text-muted"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 col-xl-3">
                    <a href="/klientet/listoklientet">
                        <div class="card card-statistic-1" style="background: #e4e4e4;">
                            <div class="card-icon korrier-dash-card" style="margin: 18px 15px 10px 10px !important;">
                                <i class="fas fa-plus" style="vertical-align: 0;"></i>
                            </div>
                            <div class="card-wrap">
                                <div style="padding: 48px;">
                                    <div class="text-right">
                                        <h6 class="font-light mb-0" style="color: #666666;">
                                            {{ __('perkthime.hapklient') }}
                                        </h6>
                                        <span class="text-muted"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-3 col-xl-3">
                    <a href="/furnitoret/listofurnitoret">
                        <div class="card card-statistic-1" style="background: #e4e4e4;">
                            <div class="card-icon korrier-dash-card" style="margin: 18px 15px 10px 10px !important;">
                                <i class="fas fa-plus" style="vertical-align: 0;"></i>
                            </div>
                            <div class="card-wrap">
                                <div style="padding: 48px;">
                                    <div class="text-right">
                                        <h6 class="font-light mb-0" style="color: #666666;">
                                            {{ __('perkthime.hapfurnitor') }}
                                        </h6>
                                        <span class="text-muted"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            {{-- Filtri me dyqan. --}}
            <div class="row">
                {{-- filter me dyqanet --}}
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                    <div class="form-group">
                        <b>{{ __('perkthime.plceemridyqanit') }}</b>
                        <select id="iddyqani" class="form-control">
                            @foreach ($dyqanet  as $dyqani)
                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            {{-- Grafiket --}}
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.raporteshitje') }}</span>
                            </h4>                            
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="idgrafikuklient" style="width: 100%; height: 500px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.raportefurnizim') }}</span>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="idgrafikufurnitor" style="width: 100%; height: 500px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Kardsad e raporteve --}}
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #13119ebd; color: #fff;">
                            <i class="fas fa-file-invoice-dollar" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-20">
                                <div class="text-right">
                                    <span id="shumadalesehtml" class="text-muted">{{ __('perkthime.totalfaturatdalese') }}</span>
                                    {{-- <br>
                                    @foreach ($shumadalese as $fature)
                                        <span style="color: #ea5455;">{{ number_format($fature->shumadalese, 2) }} {{ $fature->kodi}} <b></b></span> <br>
                                    @endforeach --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #13710da1; color: #fff;">
                            <i class="fas fa-file-invoice" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-20">
                                <div class="text-right">
                                    <span id="shumahyresehtml" class="text-muted">{{ __('perkthime.totalfaturathyrese') }}</span>
                                    {{-- <br>
                                    @foreach ($shumahyrese as $fature)
                                        <span style="color: #ea5455;">{{ number_format($fature->shumahyrese, 2) }} {{ $fature->kodi}} <b></b></span><br>
                                    @endforeach --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #dc3a49d4; color: #fff;">
                            <i class="fas fa-flag" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-20">
                                <div class="text-right">
                                    <span id="diferencahtml" class="text-muted">{{ __('perkthime.tataldebite') }}</span>
                                    {{-- <br>
                                    @foreach ($diferenca as $diferenc)
                                        <span style="color: #ea5455;">{{ number_format($diferenc['shuma'], 2) }} {{ $diferenc['kodi']}} <b></b></span><br>
                                    @endforeach --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #e6b72abd; color: #fff;">
                            <i class="fas fa-minus-circle" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-20">
                                <div class="text-right">
                                    <span id="shpenzimetditorehtml" class="text-muted">{{ __('perkthime.shpenzimedash') }}</span>
                                    {{-- <br>
                                    @foreach ($shpenzimetditore as $shpenzim)
                                        <span style="color: #ea5455;">{{ number_format($shpenzim->shpenzimet, 2) }} {{ $shpenzim->kodi}} <b></b></span><br>
                                    @endforeach --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             {{-- Tabela artikujve me te shitur. --}}
             <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                {{ __('perkthime.artikujtmeteshitur') }}
                            </h4>                            
                        </div>
                        <div class="card-body">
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
            {{-- Tabela faturave --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                {{ __('perkthime.listafaturave') }}
                            </h4>                            
                        </div>
                        <div class="card-body">
                            <table class="table table-striped" id="tabelafaturave" style="width: 100%;">
                                <thead>
                                    <th class="roundet-colona-pare"></th>
                                    <th>{{ __('perkthime.tabelanumer') }}</th>
                                    <th>{{ __('perkthime.datakrijimit') }}</th>
                                    <th>{{ __('perkthime.datapagimit') }}</th>
                                    <th>{{ __('perkthime.nrifatures') }}</th>
                                    <th>{{ __('perkthime.klienti') }}</th>
                                    <th>{{ __('perkthime.shumatotale') }}</th>
                                    <th>{{ __('perkthime.shumapaguar') }}</th>
                                    <th class="roundet-colona-fundit">{{ __('perkthime.gjendjafat') }}</th>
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

    <script src="{{ asset('bundles/charts/core.js') }}"></script>
    <script src="{{ asset('bundles/charts/charts.js') }}"></script>
    <script src="{{ asset('bundles/charts/animated.js') }}"></script>

    <script>

        // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
        let dyqanet = @php echo $dyqanet; @endphp

        if (localStorage.getItem("dyqanizgjedhur")) {
            let merrDyqanin = dyqanet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
            if (merrDyqanin) {
                $('#iddyqani').val(merrDyqanin.id);
            } else {
                $('#iddyqani').val(dyqanet[0].id);
                localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
            }
        } else {
            $('#iddyqani').val(dyqanet[0].id);
            localStorage.setItem("dyqanizgjedhur", dyqanet[0].id);
        }

        var grafikuShitjeve;

        am4core.ready(function() {
        
            am4core.useTheme(am4themes_animated);
            grafikuShitjeve = am4core.create('idgrafikuklient', am4charts.XYChart)
            grafikuShitjeve.colors.step = 2;
            grafikuShitjeve.hiddenState.properties.opacity = 0;
            grafikuShitjeve.logo.height = -15000;
            grafikuShitjeve.paddingBottom = 0;

            grafikuShitjeve.scrollbarX = new am4core.Scrollbar();
            
            grafikuShitjeve.legend = new am4charts.Legend()
            grafikuShitjeve.legend.position = 'top'
            grafikuShitjeve.legend.paddingBottom = 20
            grafikuShitjeve.legend.labels.template.maxWidth = 95
            
            var xAxis = grafikuShitjeve.xAxes.push(new am4charts.CategoryAxis())
            xAxis.dataFields.category = 'category'
            xAxis.renderer.cellStartLocation = 0.1
            xAxis.renderer.cellEndLocation = 0.9
            xAxis.renderer.grid.template.location = 0;
            
            var yAxis = grafikuShitjeve.yAxes.push(new am4charts.ValueAxis());
            yAxis.min = 0;
            
            function createSeries(value, name) {
                var series = grafikuShitjeve.series.push(new am4charts.ColumnSeries())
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

            createSeries('first', 'Total fatura');
            createSeries('second', 'Arkëtime');
            createSeries('third', 'Debiti');

            function arrangeColumns() {
            
                var series = grafikuShitjeve.series.getIndex(0);
            
                var w = 1 - xAxis.renderer.cellStartLocation - (1 - xAxis.renderer.cellEndLocation);
                if (series.dataItems.length > 1) {
                    var x0 = xAxis.getX(series.dataItems.getIndex(0), "categoryX");
                    var x1 = xAxis.getX(series.dataItems.getIndex(1), "categoryX");
                    var delta = ((x1 - x0) / grafikuShitjeve.series.length) * w;
                    if (am4core.isNumber(delta)) {
                        var middle = grafikuShitjeve.series.length / 2;
            
                        var newIndex = 0;
                        grafikuShitjeve.series.each(function(series) {
                            if (!series.isHidden && !series.isHiding) {
                                series.dummyData = newIndex;
                                newIndex++;
                            }
                            else {
                                series.dummyData = grafikuShitjeve.series.indexOf(series);
                            }
                        })
                        var visibleCount = newIndex;
                        var newMiddle = visibleCount / 2;
            
                        grafikuShitjeve.series.each(function(series) {
                            var trueIndex = grafikuShitjeve.series.indexOf(series);
                            var newIndex = series.dummyData;
            
                            var dx = (newIndex - trueIndex + middle - newMiddle) * delta
            
                            series.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                            series.bulletsContainer.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                        })
                    }
                }
            }
        });

        var grafikuBlerjeve;

        am4core.ready(function() {
        
            am4core.useTheme(am4themes_animated);
            grafikuBlerjeve = am4core.create('idgrafikufurnitor', am4charts.XYChart)
            grafikuBlerjeve.colors.step = 2;
            grafikuBlerjeve.hiddenState.properties.opacity = 0;
            grafikuBlerjeve.logo.height = -15000;
            grafikuBlerjeve.paddingBottom = 0;
            grafikuBlerjeve.scrollbarX = new am4core.Scrollbar();
            grafikuBlerjeve.legend = new am4charts.Legend()
            grafikuBlerjeve.legend.position = 'top'
            grafikuBlerjeve.legend.paddingBottom = 20
            grafikuBlerjeve.legend.labels.template.maxWidth = 95

            var xAxis = grafikuBlerjeve.xAxes.push(new am4charts.CategoryAxis())
            xAxis.dataFields.category = 'category'
            xAxis.renderer.cellStartLocation = 0.1
            xAxis.renderer.cellEndLocation = 0.9
            xAxis.renderer.grid.template.location = 0;

            var yAxis = grafikuBlerjeve.yAxes.push(new am4charts.ValueAxis());
            yAxis.min = 0;

            function createSeries1(value, name) {
                var series = grafikuBlerjeve.series.push(new am4charts.ColumnSeries())
                series.dataFields.valueY = value
                series.dataFields.categoryX = 'category'
                series.name = name
            
                series.events.on("hidden", arrangeColumns1);
                series.events.on("shown", arrangeColumns1);
            
                var bullet = series.bullets.push(new am4charts.LabelBullet())
                bullet.interactionsEnabled = false
                bullet.dy = 30;
                bullet.label.text = '{valueY}'
                bullet.label.fill = am4core.color('#ffffff')
            
                return series;
            }

            createSeries1('first', 'Total fatura');
            createSeries1('second', 'Pagesa');
            createSeries1('third', 'Krediti');

            function arrangeColumns1() {

                var series = grafikuBlerjeve.series.getIndex(0);
                var w = 1 - xAxis.renderer.cellStartLocation - (1 - xAxis.renderer.cellEndLocation);
                if (series.dataItems.length > 1) {
                    var x0 = xAxis.getX(series.dataItems.getIndex(0), "categoryX");
                    var x1 = xAxis.getX(series.dataItems.getIndex(1), "categoryX");
                    var delta = ((x1 - x0) / grafikuBlerjeve.series.length) * w;
                    if (am4core.isNumber(delta)) {
                        var middle = grafikuBlerjeve.series.length / 2;
                        var newIndex = 0;
                        grafikuBlerjeve.series.each(function(series) {
                            if (!series.isHidden && !series.isHiding) {
                                series.dummyData = newIndex;
                                newIndex++;
                            }
                            else {
                                series.dummyData = grafikuBlerjeve.series.indexOf(series);
                            }
                        })
                        var visibleCount = newIndex;
                        var newMiddle = visibleCount / 2;
                        grafikuBlerjeve.series.each(function(series) {
                            var trueIndex = grafikuBlerjeve.series.indexOf(series);
                            var newIndex = series.dummyData;
                            var dx = (newIndex - trueIndex + middle - newMiddle) * delta
                            series.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                            series.bulletsContainer.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                        });
                    }
                }
            }
        });

        $(document).ready(async function(){

            document.getElementById("overlay").style.display = "block";

            // Nese nuk eshte fiksuar asnje date vendosim bydefault daten e sotme.
            if (!localStorage.getItem("startdate")) localStorage.setItem("startdate", moment().format('YYYY-MM-DD'));
            if (!localStorage.getItem("enddate")) localStorage.setItem("enddate", moment().format('YYYY-MM-DD'));

            // Mrrim te dhenat per grafikun e shitjeve.
            await $.ajax({
                url: "/dashboard/merrgrafikunshitjeve/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(data) {
                    let tmp = []
                    data.forEach(element => {
                        tmp.push({
                            category: element.kodi,
                            first: element.totali,
                            second: element.arketimet,
                            third: element.debiti
                        });
                    });
                    grafikuShitjeve.data = tmp;
                }
            });
            // Marrim te dhenat per grafikun e blerjeve.
            await $.ajax({
                url: "/dashboard/merrgrafikunblerjeve/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(data) {
                    let tmp = []
                    data.forEach(element => {
                        tmp.push({
                            category: element.kodi,
                            first: element.totali,
                            second: element.arketimet,
                            third: element.debiti
                        });
                    });
                    grafikuBlerjeve.data = tmp;
                }
            });
            // Marrim te dhenat per kardsat.
            await $.ajax({
                url: "/dashboard/merrtegjithatotalet/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(data) {
                    $('.te-gjitha-raportet').remove();
                    let shumadalesehtml = '';
                    if (data.shumadalese.length > 0) {
                        data.shumadalese.forEach(element => {
                            shumadalesehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shumadalese)} ${element.kodi}</span>`;
                        });
                    } else {
                        shumadalesehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                    }
                    $('#shumadalesehtml').after(shumadalesehtml);

                    let shumahyresehtml = '';
                    if (data.shumahyrese.length > 0) {
                        data.shumahyrese.forEach(element => {
                            shumahyresehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shumahyrese)} ${element.kodi}</span>`;
                        });
                    } else {
                        shumahyresehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                    }
                    $('#shumahyresehtml').after(shumahyresehtml);

                    let diferencahtml = '';
                    if (data.diferenca.length > 0) {
                        data.diferenca.forEach(element => {
                            diferencahtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shuma)} ${element.kodi}</span>`;
                        });
                    } else {
                        diferencahtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                    }
                    $('#diferencahtml').after(diferencahtml);

                    let shpenzimetditorehtml = '';
                    if (data.shpenzimetditore.length > 0) {
                        data.shpenzimetditore.forEach(element => {
                            shpenzimetditorehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shpenzimet)} ${element.kodi}</span>`;
                        });
                    } else {
                        shpenzimetditorehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                    }
                    $('#shpenzimetditorehtml').after(shpenzimetditorehtml);
                }
            });

            // Merr 5 artikujt me tr shitur.
            let tabelaEArtikujveTeShitur = $('#tabelaartikujveteshitur').DataTable({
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
                "bPaginate":false,
                "bLengthChange":false,
                "bFilter":false,
                "bSort":false,
                "bInfo":false,
                processing: true,
                serverSide: true,
                scrollX: true,
                scrollCollapse: true,
                ajax: {
                    url: "/dashboard/merrartikujtmeteshitur/" + $('#iddyqani').val()
                },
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

            // Inicializon tabelen e faturave.
            let tableFaturave = $('#tabelafaturave').DataTable({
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
                "bPaginate":false,
                "bLengthChange":false,
                "bFilter":false,
                "bSort":false,
                "bInfo":false,
                processing: true,
                serverSide: true,
                scrollX: true,
                scrollCollapse: true,
                ajax: { 
                    url: "/dashboard/merrfatura/" + $('#iddyqani').val()
                },
                order: [[ 2, "desc" ]],
                columnDefs: [
                    {
                        sortable: false,
                        targets: [0, 5, 7, 8] 
                    },
                    {
                        searchable: false,
                        targets:[0, 8]
                    }
                ],
                columns: [
                    {
                        className: 'dt-control',
                        orderable: false,
                        data: null,
                        defaultContent: ''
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
                        data: 'klienti', 
                        name: 'fullname',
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
                        data: 'gjendja', 
                        name: 'faturat_gjendje.gjendje'
                    }
                ]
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

            // Kur zgjedhim me dyqan.
            $('#iddyqani').change(async function (e) {

                document.getElementById("overlay").style.display = "block";

                tableFaturave.ajax.url("/dashboard/merrfatura/" + $('#iddyqani').val()).load();
                tabelaEArtikujveTeShitur.ajax.url("/dashboard/merrartikujtmeteshitur/" + $('#iddyqani').val()).load();
            
                // Mrrim te dhenat per grafikun e shitjeve.
                await $.ajax({
                    url: "/dashboard/merrgrafikunshitjeve/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(data) {
                        let tmp = []
                        data.forEach(element => {
                            tmp.push({
                                category: element.kodi,
                                first: element.totali,
                                second: element.arketimet,
                                third: element.debiti
                            });
                        });
                        grafikuShitjeve.data = tmp;
                    }
                });
                // Marrim te dhenat per grafikun e blerjeve.
                await $.ajax({
                    url: "/dashboard/merrgrafikunblerjeve/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(data) {
                        let tmp = []
                        data.forEach(element => {
                            tmp.push({
                                category: element.kodi,
                                first: element.totali,
                                second: element.arketimet,
                                third: element.debiti
                            });
                        });
                        grafikuBlerjeve.data = tmp;
                    }
                });
                // Marrim te dhenat per kardsat.
                await $.ajax({
                    url: "/dashboard/merrtegjithatotalet/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(data) {
                        $('.te-gjitha-raportet').remove();
                        let shumadalesehtml = '';
                        if (data.shumadalese.length > 0) {
                            data.shumadalese.forEach(element => {
                                shumadalesehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shumadalese)} ${element.kodi}</span>`;
                            });
                        } else {
                            shumadalesehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                        }
                        $('#shumadalesehtml').after(shumadalesehtml);

                        let shumahyresehtml = '';
                        if (data.shumahyrese.length > 0) {
                            data.shumahyrese.forEach(element => {
                                shumahyresehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shumahyrese)} ${element.kodi}</span>`;
                            });
                        } else {
                            shumahyresehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                        }
                        $('#shumahyresehtml').after(shumahyresehtml);

                        let diferencahtml = '';
                        if (data.diferenca.length > 0) {
                            data.diferenca.forEach(element => {
                                diferencahtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shuma)} ${element.kodi}</span>`;
                            });
                        } else {
                            diferencahtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                        }
                        $('#diferencahtml').after(diferencahtml);

                        let shpenzimetditorehtml = '';
                        if (data.shpenzimetditore.length > 0) {
                            data.shpenzimetditore.forEach(element => {
                                shpenzimetditorehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(element.shpenzimet)} ${element.kodi}</span>`;
                            });
                        } else {
                            shpenzimetditorehtml += `<br class="te-gjitha-raportet"><span class="te-gjitha-raportet" style="color: #ea5455;">${formatPrice(0)}</span>`;
                        }
                        $('#shpenzimetditorehtml').after(shpenzimetditorehtml);
                    }
                });
                document.getElementById("overlay").style.display = "none";

            });
            document.getElementById("overlay").style.display = "none";

        });

    </script>

@endsection