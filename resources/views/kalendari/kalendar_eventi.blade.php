@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <div class="col-md-6 kokatabele">
                        <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                        {{ __('perkthime.kalendariieventeve') }}
                    </div>
                    <div class="col-md-6">
                        <select id="iddyqani" class="form-control">                                              
                            @foreach ($dyqanet  as $dyqani)
                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mt-n3" id='calendar'></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal per shtimin e nje eventi ne sistem -->
    <div class="modal fade" id="idshtoeventmodal" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtoevent" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formaeventit" method="POST" action="/kalendari/eventet" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtoevent" class="modal-title titullimodal">{{ __('perkthime.krijoeventkalendartitullmodal') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="datafillimit">{{ __('perkthime.datafillimit') }}</label>
                                    <input id="datafillimit" class="form-control" name="data_fillimit" readonly required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="datambarimit">{{ __('perkthime.datambarimit') }}</label>
                                    <input id="datambarimit" class="form-control" name="data_mbarimit" readonly required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <input type="hidden" id="iddyqanievent" name="id_dyqani">
                                    <label for="titullieventit">{{ __('perkthime.titullieventit') }}</label>
                                    <input id="titullieventit" type="text" class="form-control" placeholder="{{ __('perkthime.vendostitullieventit') }}" name= "titulli" required>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="percaktongjyren">{{ __('perkthime.percaktongjyren') }}</label>
                                    <input id="percaktongjyren" type="color" class="form-control @error('ngjyra') is-invalid @enderror" value="#3788d8" name="ngjyra" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="filtroklientin">{{ __('perkthime.filtroperklient') }}</label>
                                    <select id="filtroklientin" name="id_klienti" class="form-control"></select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="filtrofurnitorin">{{ __('perkthime.filtroperfurnitor') }}</label>
                                    <select id="filtrofurnitorin" name="id_furnitor" class="form-control"></select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pershkrimieventit">{{ __('perkthime.pershkrimish') }}</label>
                                    <textarea name="pershkrimi" id="pershkrimieventit" cols="30" rows="10" class="form-control" placeholder="{{ __('perkthime.vendospershkrimin') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminEventit()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button id="btnshtoevent" type="submit" class="btn btn-primary float-right">{{ __('perkthime.shtobtneventin') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te pare eventin -->
    <div class="modal fade" id="idshikoeventmodal" tabindex="-1" role="dialog" aria-labelledby="titullimodalshikoevent" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 id="titullimodalshikoevent" class="modal-title titullimodal">{{ __('perkthime.shikoeventkalendartitullmodal') }}</h5>
                </div>
                <div class="modal-body">
                    {{-- Seksioni per te pare modalin. --}}
                    <div class="card text-center" id="cardshikoevent">
                        <div class="card-body">
                            <h5 class="card-title" id="cardtitleevent"></h5>
                            <hr>
                            <h6 class="card-subtitle mb-2" id="cardsubtitleevent"></h6>
                            <hr>
                            <p class="card-text" id="cardtestevent"></p>
                        </div>
                    </div>
                    {{-- Seksioni per te perditesuar modalin. --}}
                    <form id="formaeventitedit" method="POST" action="/kalendari/eventet" autocomplete="off">
                        @csrf @method('patch')
                        <div class="card" id="cardperditesoevent" style="display: none;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <input type="hidden" id="eshteaktiveventi">
                                            <input type="hidden" id="rregullatoriperedit">
                                            <input type="hidden" id="ideventienditedit" name="id_eventi">
                                            <input type="hidden" id="iddyqanieventedit" name="id_dyqani">
                                            <label for="titullieventitedit">{{ __('perkthime.titullieventit') }}</label>
                                            <input id="titullieventitedit" type="text" class="form-control" placeholder="{{ __('perkthime.vendostitullieventit') }}" name= "titulli" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="percaktongjyrenedit">{{ __('perkthime.percaktongjyren') }}</label>
                                            <input id="percaktongjyrenedit" type="color" class="form-control @error('ngjyra') is-invalid @enderror" value="#3788d8" name="ngjyra" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="filtroklientinedit">{{ __('perkthime.filtroperklient') }}</label>
                                            <select id="filtroklientinedit" class="form-control"></select>
                                            <input type="hidden" id="filtroklientineditsubmit" name="id_klienti">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="filtrofurnitorinedit">{{ __('perkthime.filtroperfurnitor') }}</label>
                                            <select id="filtrofurnitorinedit" class="form-control"></select>
                                            <input type="hidden" id="filtrofurnitorineditsubmit" name="id_furnitor">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="pershkrimieventitedit">{{ __('perkthime.pershkrimish') }}</label>
                                            <textarea name="pershkrimi" id="pershkrimieventitedit" cols="30" rows="10" class="form-control" placeholder="{{ __('perkthime.vendospershkrimin') }}"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button id="btnperditesoeventinsubmit" type="submit" class="btn btn-warning float-right">{{ __('perkthime.perfundosubmiteventinbtn') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer mt-n3">
                    <button type="button" class="btn btn-sm btn-secondary" onclick="mbyllEventit()">{{ __('perkthime.mbyllmodal') }}</button>
                    <button type="button" class="btn btn-sm btn-warning" id="perditesoEventinId" onclick="perditesoEventinModal()">{{ __('perkthime.perditesoeventin') }}</button>
                    <button type="button" class="btn btn-sm btn-info" id="caktivizoEventinId" onclick="caktivizoEventinModal()">{{ __('perkthime.caktivizoventinbtn') }}</button>
                    <button type="button" class="btn btn-sm btn-danger" id="fshijEventinId" onclick="fshijEventinModal()">{{ __('perkthime.fshijeventinbtn') }}</button>
                    <button type="button" class="btn btn-sm btn-primary" id="shikoEventinId" onclick="shikoEventinModal()" style="display: none;">{{ __('perkthime.shikoeventinbtn') }}</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/kalendari/eventet">
        @csrf  
        @method('delete')
    </form>

    {{-- Forma per ta caktivizuar eventin --}}
    <form id="formapercaktivizimeventi" method="POST" action="/kalendari/caktivizoeventin">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per ndryshimin e eventit me drag and drop. --}}
    <form id="perditesoeventmedraganddrop" method="POST" action="/kalendari/perditesoeventmedraganddrop">
        @csrf
        @method('patch')
    </form>

@endsection

@section('scripts')

    <script src="{{ asset('bundles/fullcalendar-scheduler/main.min.js') }}" defer=""></script>

    <script>

        var calendar;
        var calendarEl = undefined;
        let dyqanet = @php echo $dyqanet; @endphp

        // Renderizohet kalendari eventeve.
        document.addEventListener('DOMContentLoaded', function() {
            calendarEl = document.getElementById('calendar');

            calendar = new FullCalendar.Calendar(calendarEl, {
                timeZone: 'UTC',
                initialView: 'dayGridMonth',
                editable: true,
                selectable: true,
                locale: 'sq',
                // dateClick: hapModalPerEvent,
                select: hapModalPerEvent,
                events: merrEventetSipasDatave,
                loading: function(isLoading){
                    if (isLoading) {
                        document.getElementById("overlay").style.display = "block";
                    } else {
                        document.getElementById("overlay").style.display = "none";
                    }
                },
                eventClassNames: function(){
                    return ['fc-resized-row']
                },
                eventClick: shikoEventin,
                eventDrop: levizEventinMeDragAndDrop,
                eventResize: levizEventinMeDragAndDrop
            });

            calendar.render();
        });

        $(document).ready(function(){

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

            // Ben te mundur shkrimin ne input kur hapet modali.
            $('#idshtoeventmodal').on('shown.bs.modal', function() {
                $(document).off('focusin.modal');
            });

            // Aktivizojme select 2 per filtrimin e klienteve.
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

            // Aktivizojme select 2 per filtrimin e klienteve edit.
            $('#filtroklientinedit').select2({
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

            // Aktivizojme select 2 per filtrimin e furnitoreve.
            $('#filtrofurnitorin').select2({
                theme: "bootstrap4",
                placeholder: "{{ __('perkthime.plcefiltrfunitor') }}",
                ajax: {
                    url: '/furnitoret/filtrofurnitoretselect2',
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

            // Aktivizojme select 2 per filtrimin e furnitoreve edit.
            $('#filtrofurnitorinedit').select2({
                theme: "bootstrap4",
                placeholder: "{{ __('perkthime.plcefiltrfunitor') }}",
                ajax: {
                    url: '/furnitoret/filtrofurnitoretselect2',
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

            // Kur zgjedhim klientin heqim furnitorin.
            $('#filtroklientin').change(function (e) {
                if ($('#filtroklientin').val()) {
                    if ($('#filtrofurnitorin').val()) {
                        $('#filtrofurnitorin').val('').trigger('change');
                    }
                }
            });

            // Kur zgjedhim klientin heqim furnitorin per edit.
            $('#filtroklientinedit').change(function (e) {
                if ($('#rregullatoriperedit').val() == 'furnitor') {
                    $('#rregullatoriperedit').val('');
                } else {
                    $('#filtroklientineditsubmit').val($('#filtroklientinedit').val());
                    $('#filtrofurnitorineditsubmit').val('');
                    $('#rregullatoriperedit').val('klient');
                    $('#filtrofurnitorinedit').val('').trigger('change');
                }
            });

            // Kur zgjedhim furnitorin heqim klientin.
            $('#filtrofurnitorin').change(function (e) {
                if ($('#filtrofurnitorin').val()) {
                    if ($('#filtroklientin').val()) {
                        $('#filtroklientin').val('').trigger('change');
                    }
                }
            });

            // Kur zgjedhim furnitorin heqim klientin edit.
            $('#filtrofurnitorinedit').change(function (e) {
                if ($('#rregullatoriperedit').val() == 'klient') {
                    $('#rregullatoriperedit').val('');
                } else {
                    $('#rregullatoriperedit').val('furnitor');
                    $('#filtrofurnitorineditsubmit').val($('#filtrofurnitorinedit').val());
                    $('#filtroklientineditsubmit').val('');
                    $('#filtroklientinedit').val('').trigger('change');
                }
            });

            // Kur klikojme butonin per te shtuar eventin.
            $('#formaeventit').submit(function (e) {
                $('#btnshtoevent').prop('disabled', true);
            });

            // Kur nderrojme dyqanin.
            $('#iddyqani').change(function (e) {
                localStorage.setItem("dyqanizgjedhur", $('#iddyqani').val());
                calendar.refetchEvents();
            });
        });

        // Hap modalin per te shtuar nje event.
        function hapModalPerEvent(data) {
            $("#datafillimit").val(data.startStr);
            $("#datambarimit").val(data.endStr);
            $('#iddyqanievent').val($('#iddyqani').val());
            $('#idshtoeventmodal').modal('show');
        }

        // Anullon shtimin e nje eventi.
        function anulloShtiminEventit() {
            $('#idshtoeventmodal').modal('hide');
        }

        // Marrim eventet sipas datave nga serveri.
        async function merrEventetSipasDatave(info, successCallback, failureCallback) {

            const datat = {
                dataFillimit: moment(info.start).subtract(1, "days").format('YYYY-MM-DD'), //This is in order to solve issue that is not retrieving previous day reservations
                dataMbarimit: moment(info.end).format('YYYY-MM-DD')
            };

            await $.ajax({
                url: "/kalendari/merreventetsipasdatave/" + localStorage.getItem("dyqanizgjedhur") +"/"+datat.dataFillimit +"/"+datat.dataMbarimit,
                method: 'GET',
                success: async function(eventetNgaServeri) {
                   
                    var events = [];
                    eventetNgaServeri.forEach(eventet => {
                        events.push({
                            id: eventet.id,
                            color: eventet.delete ? "#c4c7ca" : eventet.ngjyra,
                            title: eventet.titulli,
                            emriKlientit: eventet.emriklientit,
                            mbiemriKlientit: eventet.mbiemriklientit,
                            emriFurnitorit: eventet.emrifurnitorit,
                            mbiemriFurnitorit: eventet.mbiemrifurnitorit,
                            idFlienti: eventet.id_klienti,
                            idFurnitor: eventet.id_furnitor,
                            start: moment(eventet.data_fillimit, 'YYYYMMDD').add(9, 'hours').toDate(), // Adding hours in order to displace the event (GUI Workaround)
                            end: moment(eventet.data_mbarimit, 'YYYYMMDD').add(8, 'hours').toDate(), // Adding hours in order to displace the event (GUI Workaround)
                            createdAt: moment(eventet.created_at, 'YYYYMMDD').toDate(),
                            allDay: true,
                            description: eventet.pershkrimi,
                            delete: eventet.delete
                        });

                    });

                    successCallback(events);
                }
            });
        }

        // Hapim modalin per te pare eventin.
        async function shikoEventin({event}) {

            let emriUser = "";
            if (event.extendedProps.idFlienti) emriUser = event.extendedProps.emriKlientit + " " + event.extendedProps.mbiemriKlientit;
            if (event.extendedProps.idFurnitor) emriUser = event.extendedProps.emriFurnitorit + " " + event.extendedProps.mbiemriFurnitorit;

            $('#cardtitleevent').html(event.title);
            $('#cardsubtitleevent').html(emriUser ? emriUser : " ----- ");
            $('#cardtestevent').html(event.extendedProps.description ? event.extendedProps.description : " ----- ");

            let cardshikoevent = document.getElementById('cardshikoevent');
            cardshikoevent.style = `border: 2px ${event.backgroundColor} solid;`;

            $('#titullieventitedit').val(event.title);
            $('#percaktongjyrenedit').val(event.backgroundColor);
            $('#pershkrimieventitedit').val(event.extendedProps.description);
            let filtroklientinedit = document.getElementById('filtroklientinedit');
            $('#filtroklientineditsubmit').val(event.extendedProps.idFlienti ? event.extendedProps.idFlienti : '');
            $('#filtrofurnitorineditsubmit').val(event.extendedProps.idFurnitor ? event.extendedProps.idFurnitor : '');
            $('#iddyqanieventedit').val($('#iddyqani').val());
            $('#ideventienditedit').val(event.id);
            $('#eshteaktiveventi').val(event.extendedProps.delete);

            document.getElementById("cardperditesoevent").style.display = "none";
            document.getElementById("cardshikoevent").style.display = "block";
            document.getElementById("perditesoEventinId").style.display = "block";
            document.getElementById("shikoEventinId").style.display = "none";
            event.extendedProps.delete ? document.getElementById("caktivizoEventinId").style.display = "none" : document.getElementById("caktivizoEventinId").style.display = "block";
            document.getElementById("fshijEventinId").style.display = "block";

            $('#idshikoeventmodal').modal('show');
        }

        // Hapim modalin per te mbyllur eventin.
        async function mbyllEventit() {
            $('#idshikoeventmodal').modal('hide');
        }

        // Modifikojme modalin per te perditesuar eventin.
        async function perditesoEventinModal() {
            document.getElementById("shikoEventinId").style.display = "block";
            document.getElementById("perditesoEventinId").style.display = "none";
            document.getElementById("cardperditesoevent").style.display = "block";
            document.getElementById("cardshikoevent").style.display = "none";
            document.getElementById("caktivizoEventinId").style.display = "none";
            document.getElementById("fshijEventinId").style.display = "none";

        }

        // Modifikojme modalin per te shikouar eventin.
        async function shikoEventinModal() {
            document.getElementById("perditesoEventinId").style.display = "block";
            document.getElementById("shikoEventinId").style.display = "none";
            document.getElementById("cardperditesoevent").style.display = "none";
            document.getElementById("cardshikoevent").style.display = "block";
            $('#eshteaktiveventi').val() == 1 ? document.getElementById("caktivizoEventinId").style.display = "none" : document.getElementById("caktivizoEventinId").style.display = "block";
            document.getElementById("fshijEventinId").style.display = "block";
        }

        // Hapim dialogun pyetes per te fshire eventin.
        async function fshijEventinModal() {
            swal({
                title: "{{ __('perkthime.fshijmsgevent') }}",
                text: "{{ __('perkthime.fshijmsggjeteevent') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'id_eventi').val($('#ideventienditedit').val()));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}");
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
        }

        // Kur perditesojme nje event me drag and drop.
        function levizEventinMeDragAndDrop(e) {

            const dataReArritjes = moment(e.event.start).format('YYYY-MM-DD');
            const dataReNisjes = moment(e.event.end).format('YYYY-MM-DD');

            swal({
                title: "{{ __('perkthime.perditesodateneeventit') }}",
                text: "{{ __('perkthime.perditesodateneeventitmsggjate') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((ndryshoje) => {
                if (ndryshoje){
                    $('#perditesoeventmedraganddrop').append($('<input>').attr('type', 'hidden').attr('name', 'id_eventi').val(e.event.id));   
                    $('#perditesoeventmedraganddrop').append($('<input>').attr('type', 'hidden').attr('name', 'data_fillimit').val(dataReArritjes));   
                    $('#perditesoeventmedraganddrop').append($('<input>').attr('type', 'hidden').attr('name', 'data_mbarimit').val(dataReNisjes));   
                    $('#perditesoeventmedraganddrop').submit();
                } else {
                    e.revert();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pondryshojebtn') }}");
        }

        // Hapim dialogun pyetes per te caktivizuar eventin.
        async function caktivizoEventinModal () {
            swal({
                title: "{{ __('perkthime.caktivizomsgevent') }}",
                text: "{{ __('perkthime.caktivizomsgeventmsggjate') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((caktivizoje) => {
                if (caktivizoje) 
                {   
                    $('#formapercaktivizimeventi').append($('<input>').attr('type', 'hidden').attr('name', 'id_eventi').val($('#ideventienditedit').val()));   
                    $('#formapercaktivizimeventi').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}");
            $('.swal-button--confirm').html("{{ __('perkthime.pocaktivizoje') }}");
        }

    </script>

    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica Neue, Helvetica, sans-serif;
            font-size: 14px;
        }

        #calendar {
            max-width: 1100px;
            margin: 40px auto;
        }

        /* Stilizon shiritet e eventit */
        .fc-resized-row {
            height: 30px !important;
            padding-top: 0;
            padding-bottom: 0;
            border-top-width: 0 !important;
            border-bottom-width: 1px !important;
        }
        .fc-event {
            margin-left: 2px;
            margin-right: 2px;
        }
        .fc-event.fc-event-start.fc-event-end {
            padding-left: 10px;
            /* padding-top: 4px; */
        }
        .fc-event.fc-event-start:not(.fc-event-end) {
            padding-left: 10px;
            /* padding-top: 4px; */
        }
       
        .fc-event.fc-event-end:not(.fc-event-start):after {
            content:'';
            position: absolute;
            width: 25%;
            top:0;
            bottom:0;
            left: 0;
            background: inherit;
            transform-origin: bottom right;
            z-index: -1;
        }
        .fc-event.fc-event-start:not(.fc-event-end):before {
            content: '';
            position: absolute;
            height: calc(100% + 1px);
            width: 75% !important;
            top: 0;
            bottom: 0;
            right: -21px;
            background: inherit;
            transform-origin: bottom left;
            z-index: -1;
        }
        .fc-event-title {
            font-size: 13px;
            font-weight: 600;
        }
    </style>
@endsection