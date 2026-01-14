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
                            </div>
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-striped" id="tabelafaturave" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th style="min-width: 70px;">{{ __('perkthime.aksione') }} </th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.nrifatures') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.datafatures') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.statusifiskalizimit') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.klienti') }}</th>
                                            <th>{{ __('perkthime.niptiid') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.totalimetvsh') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.totalitvsh') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.totalipatvsh') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.llojifatures') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.punonjesitransaksio') }}</th>
                                            <th>{{ __('perkthime.nslf') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.nivf') }}</th>
                                            <th style="min-width: 100px;" class="roundet-colona-fundit">{{ __('perkthime.eic') }}</th>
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

    <!-- Modal per te riderguar faturen -->
    <div class="modal fade" id="idridergofaturenfiskalizim" tabindex="-1" role="dialog" aria-labelledby="titulmodalridergofaturenperfiskalizim" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="ridergofatureperfiskalizimform" method="POST" action="/klientet/ridergofaturenperfiskalizim" autocomplete="off">
                    @csrf @method('post')
                    <div class="modal-header bg-primary">
                        <h5 id="titulmodalridergofaturenperfiskalizim" class="modal-title titullimodal">{{ __('perkthime.ridergoperfiskalizim') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeklientipasaktfiskal') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="hidden" name="id_fature" id="idfatureele">
                                    <label for="filtroklientin">{{ __('perkthime.zgjithklientin') }}</label>
                                    <select id="filtroklientin" name="klienti" class="form-control"></select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModal()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button  type="submit" id="butonridergofaturefiskalizim" class="btn btn-primary" >{{ __('perkthime.ridergobuton') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="qrcode"></div>

@endsection

@section('scripts')

    <script>

        let tableFaturave;

        let konfigurimet = @php echo $konfigurimet; @endphp

        let llogaritebankare = @php echo $llogaritebankare; @endphp

        let dyqanet = @php echo $dyqanet; @endphp

        // Rikthehet mesazhi kur fatura nk fiskalizohet pasi ridergohet..
        @if (Session::has('faturanukufiskalizua'))
            let mesazhiTatimeve = "@php echo Session::get('faturanukufiskalizua'); @endphp";
            swal({
                title: "{{ __('perkthime.faturanukufiskalizua') }}",
                text: "{{ __('perkthime.mesazhifiskalizim') }}: " + mesazhiTatimeve,
                icon: 'info',
                dangerMode: false
            });
        @endif

        // Mesazhi kur fatura fiskalizohet me sukses.
        @if (Session::has('faturaufiskalizua'))
            let idFature = "@php echo Session::get('faturaufiskalizua'); @endphp";
            swal({
                title: "{{ __('perkthime.suksesfiskalizim') }}",
                text: "{{ __('perkthime.faturaufiskalizua') }}",
                icon: 'success',
                buttons: {
                    catch: {
                        text: "{{ __('perkthime.printofat') }}",
                        value: "printofaturen",
                    },
                    cancel: "{{ __('perkthime.mbyllmodalhyrjedalje') }}",
                },
                dangerMode: false
            }).then((value) => {
                switch (value) {
                    case "printofaturen":
                    printoFaturen(idFature);
                    break;
                }
            });
        @endif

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
                    tableFaturave.ajax.url("/klientet/merrfaturatfiskale/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()).load();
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

            // Ben te mundur shkrimin ne input kur hapet modali.
            $('#idridergofaturenfiskalizim').on('shown.bs.modal', function() {
                $(document).off('focusin.modal');
            });

            // Aktivizojme select 2 per filtrimin e klienteve kur ridergojme faturen e pa fiskalizuar.
            $('#filtroklientin').select2({
                theme: "bootstrap4",
                placeholder: "{{ __('perkthime.plcefiltroklj') }}",
                ajax: {
                    url: '/klientet/filtroklientietselect2',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }
            });

            // Kur vendosim mausin mbi statusin e ftures therrasim metoden per te shfaqur toltipin me permbajtjen e statusit.
            $('body').on('mouseover', '.statusfature1', function (e) {
                e.stopPropagation();
                $(e.currentTarget).popover('show');
            });

            // Vendosim ne sistem dyqanin qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("dyqanizgjedhur")) {
                let merrDyqanin = dyqanet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
                if (merrDyqanin) {
                    $('#iddyqani').val(merrDyqanin ? merrDyqanin.id : dyqanet[0].id);
                } else {
                    $('#iddyqani').val(dyqanet[0].id);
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
                    url: "/klientet/merrfaturatfiskale/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()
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
                        targets:[0, 1, 2, 4, 5]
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
                        data: 'numer_fiskal', 
                        name: 'faturat_dalese.numer_fiskal'
                    },
                    {
                        data: 'datafatures', 
                        name: 'faturat_dalese.created_at'
                    },
                    {
                        data: 'starusifiskalizimit', 
                        name: 'starusifiskalizimit',
                    },
                    {
                        data: 'klienti', 
                        name: 'klientfilter',
                    },
                    {
                        data: 'niptiklientit', 
                        name: 'klientet.niptiklientit',
                    },
                    {
                        data: 'totalimetvsh', 
                        name: 'totalimetvsh'
                    },
                    {
                        data: 'totalitvsh', 
                        name: 'totalitvsh'
                    },
                    {
                        data: 'totalipatvsh',
                        name: 'totalipatvsh'
                    },
                    {
                        data: 'llojipageses',
                        name: 'llojipageses'
                    },
                    {
                        data: 'punonjes',
                        name: 'punonjesfilter'
                    },
                    {
                        data: 'iic',
                        name: 'faturat_dalese.iic'
                    },
                    {
                        data: 'fic',
                        name: 'faturat_dalese.fic'
                    },
                    {
                        data: 'eic',
                        name: 'faturat_dalese.eic',
                        className: "tabela-kolona-buttonat"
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
            $('#iddyqani').change(function (e) {
                tableFaturave.ajax.url("/klientet/merrfaturatfiskale/" + $('#iddyqani').val() + "/" + $('#startrange').val() + "/" + $('#endrange').val()).load();
            });

            // Kur klikojme butonin per te riderguar faturen per fiskalizim.
            $('#ridergofatureperfiskalizimform').submit(function (e) {
                $('#butonridergofaturefiskalizim').prop('disabled', true);
            })

        });

        // Kur vendosim mausin mbi statusin e fatures.
        function hapMesazhin(id) {
            $('#mesazhigabimitid'+ id).popover('show');
        }

        // Hapim modalin per te riderguar faturen per fiskalizim.
        function ridergoPerFiskalizim(id) {
            $('#idfatureele').val(id);
            $('#idridergofaturenfiskalizim').modal('show');
        }

        // Hapim modalin per te riderguar faturen per fiskalizim.
        function mbyllModal(id) {
            $('#idridergofaturenfiskalizim').modal('hide');
        }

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
            let GetLogoHtml = `<div style="align-items: left; display: flex; justify-content: start;">${logoImage.outerHTML}</div>`;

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
                    
                    // Generate new QR code
                    var qrcode = new QRCode("qrcode", {
                        text: data.fatura.link_qrcode_fiskal,
                        width: 128, // width of the QR code
                        height: 128, // height of the QR code
                        colorDark : "#000000", // Dark color
                        colorLight : "#ffffff", // Light color
                        correctLevel : QRCode.CorrectLevel.L // Error correction level
                    });
                    var canvas = document.getElementById('qrcode').querySelector('canvas');
                    var qrcodeImage = new Image();
                    qrcodeImage.src = canvas.toDataURL();

                    let GetQrcodeHtml = `<div style="align-items: left; display: flex; justify-content: start;">${qrcodeImage.outerHTML}</div>`;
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
                                ${GetLogoHtml}
                                <div style="text-align: center; display: flex; flex-direction: column; margin-top: -10px;">
                                    <h3 style="text-transform: uppercase;">{{ __('perkthime.titullifaturetatimore') }}</h3>
                                    <span style="margin-top: -10px;">${data.fatura.numer_fiskal}</span>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto auto; padding: 0px;">
                                    <div>
                                        <table style="width: 100%;">
                                            <tr><td>{{ __('perkthime.datalsh') }}</td><td>${moment(data.fatura.created_at).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.nrfatura') }}</td><td>${data.fatura.numer_fiskal}</td></tr>
                                            <tr><td>{{ __('perkthime.kodibiznesit') }}</td><td>${data.fatura.njesia_biznesit}</td></tr>
                                            <tr><td>{{ __('perkthime.kodioperatorit') }}</td><td>${data.fatura.kodi_operatorit}</td></tr>
                                            <tr><td>{{ __('perkthime.nslf') }}</td><td>${data.fatura.iic}</td></tr>
                                            <tr><td>{{ __('perkthime.nivf') }}</td><td>${data.fatura.fic}</td></tr>
                                            <tr><td>{{ __('perkthime.dyqani') }}</td><td>${data.fatura.dyqani}</td></tr>
                                            <tr><td>{{ __('perkthime.menyrapageses') }}</td><td>${data.fatura.pershkrimi_pageses}</td></tr>
                                        </table>
                                    </div>
                                    <div></div>
                                    <div>
                                        ${GetQrcodeHtml}
                                    </div>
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
                                        <div>{{ __('perkthime.totalipatvshtable') }}: ${formatPrice(data.fatura.nentotal_patvsh)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.totalitvshtable') }}: ${formatPrice(parseFloat(data.fatura.nentotal) - parseFloat(data.fatura.nentotal_patvsh))} ${data.fatura.kodi}</div>
                                        <div><b>{{ __('perkthime.totalitable') }}: ${formatPrice(data.fatura.nentotal)} ${data.fatura.kodi}</b></div>
                                    </div>
                                </div>
                                <div>${tabelaLlogariveBankare}</div>
                            </body>
                        </html>
                    `);

                    await new Promise(r => setTimeout(r, 100));
                    win.print();
                    win.close();
                    document.getElementById('qrcode').innerHTML = "";
                }
            });
        }

    </script>

@endsection