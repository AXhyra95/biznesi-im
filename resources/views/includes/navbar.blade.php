<nav class="navbar navbar-expand-lg main-navbar sticky">
    <div class="form-inline mr-auto">
        <a href="/">
            @foreach ($konfigurimet  as $knfigurimi)
                @if ($knfigurimi->tipi == 'logo_fature' && $knfigurimi->vlera)
                    <img src="{{asset('img/konfigurime/'.$knfigurimi->vlera)}}" alt="" style="width: 100px; height: 60px; border-radius: 20px;  border: none;">
                @endif
            @endforeach
        </a>
        <ul class="navbar-nav mr-3">
            <li>
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn"> 
                    <i data-feather="align-justify"></i>
                </a>
            </li>
            <li>
                <a href="#" id="fullscreenbtnid" class="nav-link nav-link-lg fullscreen-btn">
                    <i data-feather="maximize"></i>
                </a>
            </li>
            <li>
                <style>
                    @-webkit-keyframes ticker {
                        0% {
                            -webkit-transform: translate3d(0, 0, 0);
                            transform: translate3d(0, 0, 0);
                            visibility: visible;
                        }
                        100% {
                            -webkit-transform: translate3d(-100%, 0, 0);
                            transform: translate3d(-100%, 0, 0);
                        }
                    }
                    @keyframes ticker {
                        0% {
                            -webkit-transform: translate3d(0, 0, 0);
                            transform: translate3d(0, 0, 0);
                            visibility: visible;
                        }
                        100% {
                            -webkit-transform: translate3d(-100%, 0, 0);
                            transform: translate3d(-100%, 0, 0);
                        }
                    }
                    .ticker-wrap {
                        position: fixed;
                        top: 4px;
                        width: 63%;
                        overflow: hidden;
                        height: 69px;
                        padding-left: 55%;
                        box-sizing: content-box;
                    }
                    .ticker-wrap .ticker {
                        display: inline-block;
                        height: 69px;
                        line-height: 4rem;
                        white-space: nowrap;
                        padding-right: 100%;
                        box-sizing: content-box;
                        -webkit-animation-iteration-count: infinite;
                        animation-iteration-count: infinite;
                        -webkit-animation-timing-function: linear;
                        animation-timing-function: linear;
                        -webkit-animation-name: ticker;
                        animation-name: ticker;
                        -webkit-animation-duration: 30s;
                        animation-duration: 30s;
                    }
                    .ticker-wrap .ticker__item {
                        display: inline-block;
                        padding: 0 2rem;
                        font-size: 22px;
                        color: #2e77bd;
                        font-weight: 600;
                    }
                </style>
              
                <div class="ticker-wrap">
                    <div class="ticker">
                        @foreach ($eventet as $eventi)
                            <div class="badge" onclick="shikoEventinNavBar({{$eventi->id}}, '{{$eventi->titulli}}', '{{$eventi->pershkrimi}}', '{{$eventi->ngjyra}}', '{{$eventi->emriklientit}}', '{{$eventi->mbiemriklientit}}', '{{$eventi->emrifurnitorit}}', '{{$eventi->mbiemrifurnitorit}}', '{{$eventi->id_klienti}}', '{{$eventi->id_furnitor}}')" style="background-color: {{$eventi->ngjyra}}; color: #fff; cursor: pointer;">{{$eventi->titulli}}</div>
                        @endforeach
                    </div>
                </div>
            </li>
        </ul>
    </div>
    <ul class="navbar-nav navbar-right">
        <li class="dropdown dropdown-list-toggle">
            
        </li>
        <li class="dropdown dropdown-list-toggle">
            
        </li>
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user"> 
                <img alt="image" src="{{ asset('img/fotoprofili/'.Auth::user()->foto) }}" class="user-img-radious-style">
                <span class="d-sm-none d-lg-inline-block"></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
                <a href="/profili/shikoprofilin" class="dropdown-item has-icon"> 
                    <i class="far fa-user"></i> 
                    {{ __('perkthime.profili') }}                
                </a>
                <div class="dropdown-divider"></div>                
                <a href="{{ route('logout') }}" class="dropdown-item has-icon text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> 
                    <i class="fas fa-sign-out-alt"></i>
                    {{ __('perkthime.largohunavbar') }}   
                </a> 
                <form id="logout-form" action="{{ route('logout') }}" 
                    method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </li>
    </ul>
</nav>

<!-- Modal per te pare eventin -->
<div class="modal fade" id="idshikoeventmodalnavbar" tabindex="-1" role="dialog" aria-labelledby="titullimodalshikoeventnavbar" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 id="titullimodalshikoeventnavbar" class="modal-title titullimodal">{{ __('perkthime.shikoeventkalendartitullmodal') }}</h5>
            </div>
            <div class="modal-body">
                {{-- Seksioni per te pare modalin. --}}
                <div class="card text-center" id="cardshikoeventnavbar">
                    <div class="card-body">
                        <input type="hidden" id="ideventienditeditnavbar" name="id_eventi">
                        <h5 class="card-title" id="cardtitleeventnavbar"></h5>
                        <hr>
                        <h6 class="card-subtitle mb-2" id="cardsubtitleeventnavbar"></h6>
                        <hr>
                        <p class="card-text" id="cardtesteventnavbar"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer mt-n3">
                <button type="button" class="btn btn-sm btn-secondary" onclick="mbyllEventitNavBar()">{{ __('perkthime.mbyllmodal') }}</button>
                <button type="button" class="btn btn-sm btn-info" id="caktivizoEventinIdnavbar" onclick="caktivizoEventinModalNavBar()">{{ __('perkthime.caktivizoventinbtn') }}</button>
                <button type="button" class="btn btn-sm btn-danger" id="fshijEventinIdnavbar" onclick="fshijEventinModalNavbar()">{{ __('perkthime.fshijeventinbtn') }}</button>
            </div>
        </div>
    </div>
</div>

{{-- Forma per ta caktivizuar eventin --}}
<form id="formapercaktivizimeventinavbar" method="POST" action="/kalendari/caktivizoeventin">
    @csrf
    @method('patch')
</form>

{{-- Forma per ta fshire --}}
<form id="formaperfshirjeeventnavbar" method="POST" action="/kalendari/eventet">
    @csrf  
    @method('delete')
</form>

<script>

    // Hapim modalin per te pare enentin.
    function shikoEventinNavBar(idEventi, titulli, pershkrimi, ngjyra, emriklientit, mbiemriklientit, emrifurnitorit, mbiemrifurnitorit, idFlienti, idFurnitor) {
        let emriUser = "";
        if (idFlienti) emriUser = emriklientit + " " + mbiemriklientit;
        if (idFurnitor) emriUser = emrifurnitorit + " " + mbiemrifurnitorit;

        $('#ideventienditeditnavbar').val(idEventi);
        $('#cardtitleeventnavbar').html(titulli);
        $('#cardsubtitleeventnavbar').html(emriUser ? emriUser : " ----- ");
        $('#cardtesteventnavbar').html(pershkrimi ? pershkrimi : " ----- ");

        let cardshikoevent = document.getElementById('cardshikoeventnavbar');
        cardshikoevent.style = `border: 2px ${ngjyra} solid;`;
        $('#idshikoeventmodalnavbar').modal('show');
    }

    // Hapim modalin per te mbyllur eventin.
    async function mbyllEventitNavBar() {
        $('#idshikoeventmodalnavbar').modal('hide');
    }

    // Hapim dialogun pyetes per te caktivizuar eventin.
    async function caktivizoEventinModalNavBar () {
        swal({
            title: "{{ __('perkthime.caktivizomsgevent') }}",
            text: "{{ __('perkthime.caktivizomsgeventmsggjate') }}",
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then((caktivizoje) => {
            if (caktivizoje) 
            {   
                $('#formapercaktivizimeventinavbar').append($('<input>').attr('type', 'hidden').attr('name', 'id_eventi').val($('#ideventienditeditnavbar').val()));   
                $('#formapercaktivizimeventinavbar').submit();
            }
        });
        $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}");
        $('.swal-button--confirm').html("{{ __('perkthime.pocaktivizoje') }}");
    }

     // Hapim dialogun pyetes per te fshire eventin.
     async function fshijEventinModalNavbar() {
        swal({
            title: "{{ __('perkthime.fshijmsgevent') }}",
            text: "{{ __('perkthime.fshijmsggjeteevent') }}",
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        }).then((dotafshij) => {
            if (dotafshij) 
            {   
                $('#formaperfshirjeeventnavbar').append($('<input>').attr('type', 'hidden').attr('name', 'id_eventi').val($('#ideventienditeditnavbar').val()));   
                $('#formaperfshirjeeventnavbar').submit();
            }
        });
        $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}");
        $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
    }

</script>
