@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            {{-- Filtri me dyqan. --}}
            <div class="row">
                {{-- Butonat per shtim. --}}
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                    <button class="btn btn-outline-primary btn-lg mt-2" onclick="bejRezervim()"><i class="fas fa-hotel"></i> {{ __('perkthime.bejrezervimdashord') }}</button>
                </div>
                {{-- filter me dyqanet --}}
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 mt-3 mb-n1">
                    <div class="form-group">
                        <select id="iddyqani" class="form-control">
                            @foreach ($dyqanet  as $dyqani)
                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            {{-- Kardsad e raporteve --}}
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #fba69c; color: #fff;">
                            <i class="fas fa-plane-arrival" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-30">
                                <div class="text-right">
                                    <span id="checkinhtml" class="text-muted">{{ __('perkthime.checkindashbuard') }}</span>
                                    <h6 class="font-extrabold mb-0 te-gjitha-raportet">0</h6>
                                    <small class="d-flex text-muted">{{ __('perkthime.sotrezervimet') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #79c8df; color: #fff;">
                            <i class="fas fa-plane-departure" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-30">
                                <div class="text-right">
                                    <span id="checkouthtml" class="text-muted">{{ __('perkthime.checkoutdashboard') }}</span>
                                    <h6 class="font-extrabold mb-0 te-gjitha-raportet">0</h6>
                                    <small class="d-flex text-muted">{{ __('perkthime.sotrezervimet') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #4ca64c; color: #fff;">
                            <i class="fa fa-calendar-check" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-30">
                                <div class="text-right">
                                    <span id="konfirmuarhtml" class="text-muted">{{ __('perkthime.tekonfirmuardashbuard') }}</span>
                                    <h6 class="font-extrabold mb-0 te-gjitha-raportet">0</h6>
                                    <small class="d-flex text-muted">{{ __('perkthime.sotrezervimet') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="card card-statistic-1">
                        <div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f9e374; color: #fff;">
                            <i class="fa fa-hourglass-start" style="vertical-align: 0;"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="padding-30">
                                <div class="text-right">
                                    <span id="nepritjehtml" class="text-muted">{{ __('perkthime.nepritjedashbuard') }}</span>
                                    <h6 class="font-extrabold mb-0 te-gjitha-raportet">0</h6>
                                    <small class="d-flex text-muted">{{ __('perkthime.sotrezervimet') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Grafiku per burimet e rezervimeve dhe nr e dhomave te zena ne kete moment. --}}
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.grafikusipasburimit') }}</span>
                            </h4>                            
                        </div>
                        <div class="card-body">
                            <div id="idgrafikuburimeveterezervimit" style="width: 100%; height: 200px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.dhomatezenaraport') }}</span>
                            </h4>
                        </div>
                        <div class="card-body" id="progresdhomatezena" style="width: 100%; height: 240px; overflow-y: auto;"></div>
                    </div>
                </div>
            </div>
            {{-- Tabelat per checkin dhe checkout te cilet jane per tu kryer. --}}
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.checkindashboardpertukryer') }}</span>
                            </h4>                            
                        </div>
                        <div class="card-body" style="max-height: 400px !important; overflow: auto;">
                            <table class="table table-striped table-hover" width="100%">
                                <thead>
                                    <th class="roundet-colona-pare">{{ __('perkthime.dhomaevent') }}</th>
                                    <th>{{ __('perkthime.rezervimitabeldashboard') }}</th>
                                    <th>{{ __('perkthime.datatabeledashboard') }}</th>
                                    <th>{{ __('perkthime.klienti') }}</th>
                                    <th class="roundet-colona-fundit">{{ __('perkthime.totaliartkullrezervim') }}</th>
                                </thead>
                                <tbody id="checkintabledashboardpertubere">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.checoutdashboardpertukryer') }}</span>
                            </h4>
                        </div>
                        <div class="card-body" style="max-height: 400px !important; overflow: auto;">
                            <table class="table table-striped table-hover" width="100%">
                                <thead>
                                    <th class="roundet-colona-pare">{{ __('perkthime.dhomaevent') }}</th>
                                    <th>{{ __('perkthime.rezervimitabeldashboard') }}</th>
                                    <th>{{ __('perkthime.datatabeledashboard') }}</th>
                                    <th>{{ __('perkthime.klienti') }}</th>
                                    <th class="roundet-colona-fundit">{{ __('perkthime.totaliartkullrezervim') }}</th>
                                </thead>
                                <tbody id="checkouttabledashboardpertubere">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Tabelat per checkin dhe checkout. --}}
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.checkindashboard') }}</span>
                            </h4>                            
                        </div>
                        <div class="card-body" style="max-height: 400px !important; overflow: auto;">
                            <table class="table table-striped table-hover" width="100%">
                                <thead>
                                    <th class="roundet-colona-pare">{{ __('perkthime.rezervimitabeldashboard') }}</th>
                                    <th>{{ __('perkthime.datatabeledashboard') }}</th>
                                    <th>{{ __('perkthime.klienti') }}</th>
                                    <th class="roundet-colona-fundit">{{ __('perkthime.totaliartkullrezervim') }}</th>
                                </thead>
                                <tbody id="checkintabledashboard">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>
                                <span>{{ __('perkthime.checoutdashboard') }}</span>
                            </h4>
                        </div>
                        <div class="card-body" style="max-height: 400px !important; overflow: auto;">
                            <table class="table table-striped table-hover" width="100%">
                                <thead>
                                    <th class="roundet-colona-pare">{{ __('perkthime.rezervimitabeldashboard') }}</th>
                                    <th>{{ __('perkthime.datatabeledashboard') }}</th>
                                    <th>{{ __('perkthime.klienti') }}</th>
                                    <th class="roundet-colona-fundit">{{ __('perkthime.totaliartkullrezervim') }}</th>
                                </thead>
                                <tbody id="checkouttabledashboard">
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

        $(document).ready(async function(){

            // Create chart instance
            let chart = am4core.create("idgrafikuburimeveterezervimit", am4charts.PieChart);
            let pieSeries = chart.series.push(new am4charts.PieSeries());
            var label = pieSeries.createChild(am4core.Label);
            var slice = pieSeries.slices.template;
            pieSeries.dataFields.value = "nr_rezervimeve";
            pieSeries.dataFields.category = "burimi";
            pieSeries.dataFields.hidden = "hidden";
            pieSeries.dataFields.hidden = "hidden";

            chart.legend = new am4charts.Legend();
            chart.legend.position = "right";
            chart.innerRadius = am4core.percent(30);
            label.horizontalCenter = "middle";
            label.verticalCenter = "middle";

            // Nese nuk eshte fiksuar asnje date vendosim bydefault daten e sotme.
            if (!localStorage.getItem("startdate")) localStorage.setItem("startdate", moment().format('YYYY-MM-DD'));
            if (!localStorage.getItem("enddate")) localStorage.setItem("enddate", moment().format('YYYY-MM-DD'));

            document.getElementById("overlay").style.display = "block";

            // Marrim te dhenat per kardsat.
            await $.ajax({
                url: "/dashboardhoteli/merrtegjithaveprimeterezervimeve/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(data) {
                    $('.te-gjitha-raportet').remove();
                    $('#checkinhtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].check_in : 0}</h6>`);
                    $('#checkouthtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].check_out : 0}</h6>`);
                    $('#konfirmuarhtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].te_konfirmuara : 0}</h6>`);
                    $('#nepritjehtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].ne_pritje : 0}</h6>`);
                }
            });

            // Marrim te dhenat per burimet e rezervimeve.
            await $.ajax({
                url: "/dashboardhoteli/merrnumrinrezervimevesipasburimit/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(data) {
                    if (data.length > 0) {
                        chart.data = data;
                        label.text = data.length;
                        // Disable ticks and labels
                        pieSeries.labels.template.disabled = true;
                        pieSeries.ticks.template.disabled = true;
                    } else {
                        chart.data = [{
                            "burimi": "{{ __('perkthime.asnjerezervim') }}",
                            "disabled": true,
                            "nr_rezervimeve": 100,
                            "color": am4core.color("#dadada"),
                            "opacity": 0.3,
                            "tooltip": ""
                        }];
                        // Disable ticks and labels
                        pieSeries.labels.template.disabled = true;
                        pieSeries.ticks.template.disabled = true;
                        label.text = "0";
                        /* Set up slice appearance */
                        slice.propertyFields.fill = "color";
                        slice.propertyFields.fillOpacity = "opacity";
                        slice.propertyFields.stroke = "color";
                        slice.propertyFields.strokeDasharray = "strokeDasharray";
                        slice.propertyFields.tooltipText = "tooltip";
                    }

                }
            });

            // Marrim numrin e dhomave te zena te grupuara sipas kateve.
            await $.ajax({
                url: "/dashboardhoteli/merrdhomatezenasipaskateve/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(katet) {
                    let katetProgresHtml = ``;
                    for (const kati of katet) {
                        katetProgresHtml += `
                            <div class="progress-wrapper mb-2">
                                <div class="progress-info">
                                    <div class="h6 mb-0">${kati.kati}</div>
                                    <div class="float-right"><b class="ml-2">${kati.nr_dhomave}</b></div>
                                </div>
                                <div class="progress mb-0">
                                    <div class="progress-bar bg-info" role="progressbar" aria-valuenow="${kati.nr_dhomave_te_zena}" aria-valuemin="0" aria-valuemax="${kati.nr_dhomave}" style="width: ${parseInt(kati.nr_dhomave_te_zena) * 100 / parseInt(kati.nr_dhomave)}%;"><b>${kati.nr_dhomave_te_zena}</b></div>
                                </div>
                            </div>
                        `;
                    }
                    $('#progresdhomatezena').html(katetProgresHtml);
                }
            });

            // Marrim listen e ceckin dhe checkout.
            await $.ajax({
                url: "/dashboardhoteli/merrcheckincheckout/" + $('#iddyqani').val(),
                method: 'GET',
                success: function(data) {
                    let checkinData = data ? data.checkinList : [];
                    let checkoutData = data ? data.checkoutList : [];
                    let checkInPerTuBereList = data ? data.checkInPerTuBereList : [];
                    let checkOutPerTuBereList = data ? data.checkOutPerTuBereList : [];
                    let checkinTableHtml = ``;
                    for (const checkin of checkinData) {
                        checkinTableHtml += `
                            <tr>
                                <td>${checkin.numri_rezervimit}</td>
                                <td>${checkin.checkin}</td>
                                <td>${checkin.emri_klientit_dhome} ${checkin.mbiemri_klientit_dhome}</td>
                                <td>${formatPrice(checkin.vlera_me_tvsh)} ${checkin.kodi}</td>
                            </tr>
                        `;
                    }
                    $('#checkintabledashboard').html(checkinTableHtml);
                    let checkoutTableHtml = ``;
                    for (const checkout of checkoutData) {
                        checkoutTableHtml += `
                            <tr>
                                <td>${checkout.numri_rezervimit}</td>
                                <td>${checkout.checkout}</td>
                                <td>${checkout.emri_klientit_dhome} ${checkout.mbiemri_klientit_dhome}</td>
                                <td>${formatPrice(checkout.vlera_me_tvsh)} ${checkout.kodi}</td>
                            </tr>
                        `;
                    }
                    $('#checkouttabledashboard').html(checkoutTableHtml);
                    let checkInPerTuBereTableHtml = ``;
                    for (const checkInPerTuBere of checkInPerTuBereList) {
                        let kaKaluarData = "table-info";
                        if (new Date(checkInPerTuBere.checkin) < new Date(moment().format('YYYY-MM-DD'))) {
                            kaKaluarData = "table-danger";
                        }
                        checkInPerTuBereTableHtml += `
                            <tr class="${kaKaluarData}">
                                <td>${checkInPerTuBere.dhoma} (${checkInPerTuBere.kati})</td>
                                <td>${checkInPerTuBere.numri_rezervimit}</td>
                                <td>${checkInPerTuBere.checkin}</td>
                                <td>${checkInPerTuBere.emri_klientit_dhome} ${checkInPerTuBere.mbiemri_klientit_dhome}</td>
                                <td>${formatPrice(checkInPerTuBere.vlera_me_tvsh)} ${checkInPerTuBere.kodi}</td>
                            </tr>
                        `;
                    }
                    $('#checkintabledashboardpertubere').html(checkInPerTuBereTableHtml);
                    let checkOutPerTuBereTableHtml = ``;
                    for (const checkOutPerTuBere of checkOutPerTuBereList) {
                        let kaKaluarData = "table-info";
                        if (new Date(checkOutPerTuBere.checkout) < new Date(moment().format('YYYY-MM-DD'))) {
                            kaKaluarData = "table-danger";
                        }
                        checkOutPerTuBereTableHtml += `
                            <tr class="${kaKaluarData}">
                                <td>${checkOutPerTuBere.dhoma} (${checkOutPerTuBere.kati})</td>
                                <td>${checkOutPerTuBere.numri_rezervimit}</td>
                                <td>${checkOutPerTuBere.checkout}</td>
                                <td>${checkOutPerTuBere.emri_klientit_dhome} ${checkOutPerTuBere.mbiemri_klientit_dhome}</td>
                                <td>${formatPrice(checkOutPerTuBere.vlera_me_tvsh)} ${checkOutPerTuBere.kodi}</td>
                            </tr>
                        `;
                    }
                    $('#checkouttabledashboardpertubere').html(checkOutPerTuBereTableHtml);
                }
            });

            document.getElementById("overlay").style.display = "none";

            // Kur zgjedhim me dyqan.
            $('#iddyqani').change(async function (e) {

                document.getElementById("overlay").style.display = "block";

                // Marrim te dhenat per kardsat.
                await $.ajax({
                    url: "/dashboardhoteli/merrtegjithaveprimeterezervimeve/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(data) {
                        $('.te-gjitha-raportet').remove();
                        $('#checkinhtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].check_in : 0}</h6>`);
                        $('#checkouthtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].check_out : 0}</h6>`);
                        $('#konfirmuarhtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].te_konfirmuara : 0}</h6>`);
                        $('#nepritjehtml').after(`<h6 class="font-extrabold mb-0 te-gjitha-raportet">${data[0] ? data[0].ne_pritje : 0}</h6>`);
                    }
                });

                // Marrim te dhenat per burimet e rezervimeve.
                await $.ajax({
                    url: "/dashboardhoteli/merrnumrinrezervimevesipasburimit/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(data) {
                        if (data.length > 0) {
                            chart.data = data;
                            label.text = data.length;
                            // Disable ticks and labels
                            pieSeries.labels.template.disabled = true;
                            pieSeries.ticks.template.disabled = true;
                        } else {
                            chart.data = [{
                                "burimi": "{{ __('perkthime.asnjerezervim') }}",
                                "disabled": true,
                                "nr_rezervimeve": 100,
                                "color": am4core.color("#dadada"),
                                "opacity": 0.3,
                                "tooltip": ""
                            }];
        
                            label.text = "0";
                            /* Set up slice appearance */
                            slice.propertyFields.fill = "color";
                            slice.propertyFields.fillOpacity = "opacity";
                            slice.propertyFields.stroke = "color";
                            slice.propertyFields.strokeDasharray = "strokeDasharray";
                            slice.propertyFields.tooltipText = "tooltip";
                            // Disable ticks and labels
                            pieSeries.labels.template.disabled = true;
                            pieSeries.ticks.template.disabled = true;
                        }
                    }
                });

                // Marrim numrin e dhomave te zena te grupuara sipas kateve.
                await $.ajax({
                    url: "/dashboardhoteli/merrdhomatezenasipaskateve/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(katet) {
                        let katetProgresHtml = ``;
                        for (const kati of katet) {
                            katetProgresHtml += `
                                <div class="progress-wrapper mb-2">
                                    <div class="progress-info">
                                        <div class="h6 mb-0">${kati.kati}</div>
                                        <div class="float-right"><b class="ml-2">${kati.nr_dhomave}</b></div>
                                    </div>
                                    <div class="progress mb-0">
                                        <div class="progress-bar bg-info" role="progressbar" aria-valuenow="${kati.nr_dhomave_te_zena}" aria-valuemin="0" aria-valuemax="${kati.nr_dhomave}" style="width: ${parseInt(kati.nr_dhomave_te_zena) * 100 / parseInt(kati.nr_dhomave)}%;"><b>${kati.nr_dhomave_te_zena}</b></div>
                                    </div>
                                </div>
                            `;
                        }
                        $('#progresdhomatezena').html(katetProgresHtml);
                    }
                });

                //  Marrim listen e cechin dhe checkout.
                await $.ajax({
                    url: "/dashboardhoteli/merrcheckincheckout/" + $('#iddyqani').val(),
                    method: 'GET',
                    success: function(data) {
                        let checkinData = data ? data.checkinList : [];
                        let checkoutData = data ? data.checkoutList : [];
                        let checkInPerTuBereList = data ? data.checkInPerTuBereList : [];
                        let checkOutPerTuBereList = data ? data.checkOutPerTuBereList : [];
                        let checkinTableHtml = ``;
                        for (const checkin of checkinData) {
                            checkinTableHtml += `
                                <tr>
                                    <td>${checkin.numri_rezervimit}</td>
                                    <td>${checkin.checkin}</td>
                                    <td>${checkin.emri_klientit_dhome} ${checkin.mbiemri_klientit_dhome}</td>
                                    <td>${formatPrice(checkin.vlera_me_tvsh)} ${checkin.kodi}</td>
                                </tr>
                            `;
                        }
                        $('#checkintabledashboard').html(checkinTableHtml);
                        let checkoutTableHtml = ``;
                        for (const checkout of checkoutData) {
                            checkoutTableHtml += `
                                <tr>
                                    <td>${checkout.numri_rezervimit}</td>
                                    <td>${checkout.checkout}</td>
                                    <td>${checkout.emri_klientit_dhome} ${checkout.mbiemri_klientit_dhome}</td>
                                    <td>${formatPrice(checkout.vlera_me_tvsh)} ${checkout.kodi}</td>
                                </tr>
                            `;
                        }
                        $('#checkouttabledashboard').html(checkoutTableHtml);
                        let checkInPerTuBereTableHtml = ``;
                        for (const checkInPerTuBere of checkInPerTuBereList) {
                            let kaKaluarData = "table-info";
                            if (new Date(checkInPerTuBere.checkin) < new Date(moment().format('YYYY-MM-DD'))) {
                                kaKaluarData = "table-danger";
                            }
                            checkInPerTuBereTableHtml += `
                                <tr class="${kaKaluarData}">
                                    <td>${checkInPerTuBere.dhoma} (${checkInPerTuBere.kati})</td>
                                    <td>${checkInPerTuBere.numri_rezervimit}</td>
                                    <td>${checkInPerTuBere.checkin}</td>
                                    <td>${checkInPerTuBere.emri_klientit_dhome} ${checkInPerTuBere.mbiemri_klientit_dhome}</td>
                                    <td>${formatPrice(checkInPerTuBere.vlera_me_tvsh)} ${checkInPerTuBere.kodi}</td>
                                </tr>
                            `;
                        }
                        $('#checkintabledashboardpertubere').html(checkInPerTuBereTableHtml);
                        let checkOutPerTuBereTableHtml = ``;
                        for (const checkOutPerTuBere of checkOutPerTuBereList) {
                            let kaKaluarData = "table-info";
                            if (new Date(checkOutPerTuBere.checkout) < new Date(moment().format('YYYY-MM-DD'))) {
                                kaKaluarData = "table-danger";
                            }
                            checkOutPerTuBereTableHtml += `
                                <tr class="${kaKaluarData}">
                                    <td>${checkOutPerTuBere.dhoma} (${checkOutPerTuBere.kati})</td>
                                    <td>${checkOutPerTuBere.numri_rezervimit}</td>
                                    <td>${checkOutPerTuBere.checkout}</td>
                                    <td>${checkOutPerTuBere.emri_klientit_dhome} ${checkOutPerTuBere.mbiemri_klientit_dhome}</td>
                                    <td>${formatPrice(checkOutPerTuBere.vlera_me_tvsh)} ${checkOutPerTuBere.kodi}</td>
                                </tr>
                            `;
                        }
                        $('#checkouttabledashboardpertubere').html(checkOutPerTuBereTableHtml);
                    }
                });

                document.getElementById("overlay").style.display = "none";

            });

        });

        // Dergon ne view per te kryer rezervim.
        function bejRezervim() {
            window.location = '/rezervimet/krijorezervime';
        }

    </script>

@endsection