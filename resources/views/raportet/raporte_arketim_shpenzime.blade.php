@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header titullilart">
                            <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                            {{ __('perkthime.raportetarketimeshpenzime') }}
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
                        </div>
                    </div>
                </div>
            </div>
            {{-- Shpenzimet. --}}
            <div class="card mt-n2">
                <div class="card-header titullilart">
                    {{ __('perkthime.shpenzimet') }}
                </div>
                <div class="card-body" style="background-color: #ededed">
                    <div class="row" id="idshpenzimet">
                    </div>
                </div>
            </div>
            {{-- Arketimet --}}
            <div class="card mt-n2">
                <div class="card-header titullilart">
                    {{ __('perkthime.arketimet') }}
                </div>
                <div class="card-body" style="background-color: #ededed">
                    <div class="row" id="idarketimet">
                    </div>
                </div>
            </div>
            {{-- Fitim/humbje --}}
            <div class="card mt-n2">
                <div class="card-header titullilart">
                    {{ __('perkthime.fitimhumbje') }}
                </div>
                <div class="card-body" style="background-color: #ededed">
                    <div class="row" id="idfitimhumbje">
                    </div>
                </div>
            </div>
            {{-- Per tu mbledhur --}}
            <div class="card mt-n2">
                <div class="card-header titullilart">
                    {{ __('perkthime.pertumbledhur') }}
                </div>
                <div class="card-body" style="background-color: #ededed">
                    <div class="row" id="idpertumbledhur">
                    </div>  
                </div>
            </div>
            {{-- Per tu paguar --}}
            <div class="card mt-n2">
                <div class="card-header titullilart">
                    {{ __('perkthime.pertupaguarraporte') }}
                </div>
                <div class="card-body" style="background-color: #ededed">
                    <div class="row" id="idpertupaguar">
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

        $(async function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            async function cb(start, end) {
                document.getElementById("overlay").style.display = "block";
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));

                await $.ajax({
                    url: "/raportet/arketimshpenzimedate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val(),
                    method: 'GET',
                    success: function(data) {
                        let arketimet = '';
                        let shpenzimet = '';
                        let fitimhumbje = '';
                        let pertumbledhu = '';
                        let pertupagua = '';
                        // Arketimet.
                        if (data.arketimet.length > 0) {
                            data.arketimet.forEach(arketimi => {
                                if (arketimi.shumadalese > 0) {
                                    arketimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #13710da1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+ formatPrice(arketimi.shumadalese) +' '+arketimi.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            arketimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #13710da1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idarketimet').html(arketimet);

                        // Shpezimet.
                        if (data.shpenzimet.length > 0) {
                             data.shpenzimet.forEach(shpenzimi => {
                                if (shpenzimi.shuma > 0) {
                                    shpenzimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+ formatPrice(shpenzimi.shuma) +' '+shpenzimi.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            shpenzimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idshpenzimet').html(shpenzimet);

                        // Shpenzim / fitimet.
                        if (data.shpenzimfitim.length > 0) {
                            data.shpenzimfitim.forEach(shpenzimfitim => {
                                if (shpenzimfitim.shuma > 0) {
                                    fitimhumbje += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #52210ba1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+formatPrice(shpenzimfitim.shuma)+' '+shpenzimfitim.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            fitimhumbje += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #52210ba1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idfitimhumbje').html(fitimhumbje);

                        // Per to mbledhur.
                        if (data.pertumbledhur.length > 0) {
                            data.pertumbledhur.forEach(pertumbledhur => {
                                if (pertumbledhur.debiti > 0) {
                                    pertumbledhu += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #10bcd3a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+formatPrice(pertumbledhur.debiti)+' '+pertumbledhur.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            pertumbledhu += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #10bcd3a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idpertumbledhur').html(pertumbledhu);

                        // Per to paguar.
                        if (data.pertupaguar.length > 0) {
                            data.pertupaguar.forEach(pertupaguar => {
                                if (pertupaguar.krediti > 0) {
                                    pertupagua += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+formatPrice(pertupaguar.krediti)+' '+pertupaguar.kodi+'<b></b></span></div></div></div></div>  </div>';
                                }
                            });
                        } else {
                            pertupagua += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div> </div>';
                        }
                        $('#idpertupaguar').html(pertupagua);
                    }
                });

                document.getElementById("overlay").style.display = "none";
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

            await cb(start, end);

            // Kur zgjedhim me dyqan.
            $('#iddyqani').change(async function (e) {
                document.getElementById("overlay").style.display = "block";
                await $.ajax({
                    url: "/raportet/arketimshpenzimedate/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val(),
                    method: 'GET',
                    success: function(data) {
                        let arketimet = '';
                        let shpenzimet = '';
                        let fitimhumbje = '';
                        let pertumbledhu = '';
                        let pertupagua = '';
                        // Arketimet.
                        if (data.arketimet.length > 0) {
                            data.arketimet.forEach(arketimi => {
                                if (arketimi.shumadalese > 0) {
                                    arketimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #13710da1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+ formatPrice(arketimi.shumadalese) +' '+arketimi.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            arketimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #13710da1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idarketimet').html(arketimet);

                        // Shpezimet.
                        if (data.shpenzimet.length > 0) {
                             data.shpenzimet.forEach(shpenzimi => {
                                if (shpenzimi.shuma > 0) {
                                    shpenzimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+ formatPrice(shpenzimi.shuma) +' '+shpenzimi.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            shpenzimet += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idshpenzimet').html(shpenzimet);

                        // Shpenzim / fitimet.
                        if (data.shpenzimfitim.length > 0) {
                            data.shpenzimfitim.forEach(shpenzimfitim => {
                                if (shpenzimfitim.shuma > 0) {
                                    fitimhumbje += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #52210ba1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+formatPrice(shpenzimfitim.shuma)+' '+shpenzimfitim.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            fitimhumbje += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #52210ba1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idfitimhumbje').html(fitimhumbje);

                        // Per to mbledhur.
                        if (data.pertumbledhur.length > 0) {
                            data.pertumbledhur.forEach(pertumbledhur => {
                                if (pertumbledhur.debiti > 0) {
                                    pertumbledhu += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #10bcd3a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+formatPrice(pertumbledhur.debiti)+' '+pertumbledhur.kodi+'<b></b></span></div></div></div></div></div>';
                                }
                            });
                        } else {
                            pertumbledhu += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #10bcd3a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div></div>';
                        }
                        $('#idpertumbledhur').html(pertumbledhu);

                        // Per to paguar.
                        if (data.pertupaguar.length > 0) {
                            data.pertupaguar.forEach(pertupaguar => {
                                if (pertupaguar.krediti > 0) {
                                    pertupagua += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">'+formatPrice(pertupaguar.krediti)+' '+pertupaguar.kodi+'<b></b></span></div></div></div></div>  </div>';
                                }
                            });
                        } else {
                            pertupagua += '<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"><div class="card card-statistic-1"><div class="card-icon" style="margin: 18px 15px 10px 10px !important; background: #f31717a1; color: #fff;"><i class="fas fa-file-invoice" style="vertical-align: 0;"></i></div><div class="card-wrap"><div class="padding-20"><div class="text-right"><h3 class="font-light mb-0"></h3><br><span style="color: #ea5455;">0.00<b></b></span></div></div></div></div> </div>';
                        }
                        $('#idpertupaguar').html(pertupagua);
                    }
                });
                document.getElementById("overlay").style.display = "none";
            });
        });

    </script>
 
@endsection