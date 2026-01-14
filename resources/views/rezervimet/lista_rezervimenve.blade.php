@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="col-md-9 kokatabele">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.listaertezervimeve') }}
                            </div>
                            <div class="col-md-3">
                                @can('rezervodhomen')
                                    <button onclick="hapModalPerRezervim()" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtorezervimbrn') }}</button>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label>{{ __('perkthime.filtromedate') }}</label>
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
                                        <label for="idhoteli">{{ __('perkthime.zgjidhhotelin') }}</label>
                                        <select name="id_dyqani" id="idhoteli" class="form-control" required>
                                            @foreach ($hotelet as $hoteli)
                                                <option value="{{$hoteli->id}}">{{$hoteli->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="form-group">
                                        <label for="fitromestatusrezervimi">{{ __('perkthime.filtromestatusrezervimi') }}</label>
                                        <select id="fitromestatusrezervimi" class="form-control">
                                            <option value="0" selected>{{__('perkthime.tegjitha')}}</option>
                                            @foreach ($statusRezervimi as $key => $statusi)
                                                @if ($statusi->statusi == 'konfirmuar')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.konfirmuarstatusrezervim') }}</option>
                                                @endif
                                                @if ($statusi->statusi == 'nedhome')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.nedhomestatusrezervim') }}</option>
                                                @endif
                                                @if ($statusi->statusi == 'delngadhoma')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.delngadhomastatusrezervim') }}</option>
                                                @endif
                                                @if ($statusi->statusi == 'larguarpapaguar')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.larguarpapaguarstatusrezervim') }}</option>
                                                @endif
                                                @if ($statusi->statusi == 'nepritje')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.nepritjestatusrezervim') }}</option>
                                                @endif
                                                @if ($statusi->statusi == 'anulluar')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.anulluarstatusrezervim') }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-striped" id="tebelarezervimeve" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th style="min-width: 80px;">{{ __('perkthime.aksione') }} </th>
                                            <th>{{ __('perkthime.numrirezervimit') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.klientitabelelisterezervimesh') }}</th>
                                            <th style="min-width: 80px;">{{ __('perkthime.datahyrjesngadhoma') }}</th>
                                            <th style="min-width: 80px;">{{ __('perkthime.datadaljesngadhoma') }}</th>
                                            <th style="min-width: 140px;">{{ __('perkthime.dhomatmodalrezervim') }}</th>
                                            <th>{{ __('perkthime.oramberritjesnisjes') }}</th>
                                            <th>{{ __('perkthime.shumatotale') }}</th>
                                            <th>{{ __('perkthime.shumapaguar') }}</th>
                                            <th>{{ __('perkthime.emailprd') }}</th>
                                            <th>{{ __('perkthime.telefoniklientit') }}</th>
                                            <th>{{ __('perkthime.numripersonal') }}</th>
                                            <th>{{ __('perkthime.burimirez') }}</th>
                                            <th>{{ __('perkthime.datakrijimit') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.punonjesitransaksio') }}</th>
                                            <th style="min-width: 130px;" class="roundet-colona-fundit">{{ __('perkthime.shenimeftr') }}</th>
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

    <!-- Modal per shtimin e nje rezervimi -->
    <div class="modal fade" id="idshtorezervimmodal" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtimarezervimi" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="shtorezervimform" method="POST" action="/rezervimet/rezervimet" autocomplete="off">
                    @csrf
                    <div id="headermodalshtorezervim" class="modal-header bg-primary">
                        <h5 id="titullimodalshtimarezervimi" class="modal-title titullimodal">{{ __('perkthime.rezervimiri') }}</h5>
                        <button type="button" class="close"  onclick="anulloShtiminERezervimit()" aria-label="Close">
                            <span aria-hidden="true" class="text-white">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-8 col-xl-8">
                                <div class="card">
                                    <div class="card-header mt-n2 mb-n2">
                                        <h5 id="titullidetajeterezervimit" class="card-title">{{ __('perkthime.detajeterezervimit') }}</h5>
                                    </div>
                                    <div class="card-body" style="background-color: #f5f5f5">
                                        {{-- Dizenjimi i vijes per klientin. Dhe icona per te hapor modalin e filtrimit. --}}
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h5 class="decorated decorated-klient">
                                                    <i class="fa fa-users fa-lg" aria-hidden="true"></i>
                                                    <span style="color: #0f93a4;">{{ __('perkthime.klienti') }}</span>
                                                    <div class="float-right" data-toggle="tooltip" data-original-title="{{ __('perkthime.zgjidhnjeklient') }}">
                                                        <i class="fa fa-search mt-1" aria-hidden="true" data-toggle="modal" data-target="#zgjidhklientmmodal" style="cursor: pointer"></i>
                                                    </div>
                                                </h5>
                                            </div>
                                        </div>
                                        {{-- Inputet me te dhenat e klientit. --}}
                                        <div class="row mt-0">
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <input type="hidden" name="id_klienti" id="idklientifilter">
                                                    <label for="emriklientit">{{ __('perkthime.emriklientit') }}</label>
                                                    <input id="emriklientit" oninput="merrTeDhenatKlientit('emri')" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendosemriklientit') }}" name="emri" required>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="mbiemriklientit">{{ __('perkthime.mbiemriklientit') }}</label>
                                                    <input id="mbiemriklientit" oninput="merrTeDhenatKlientit('mbiemri')" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendosmbiemriklientit') }}" name="mbiemri" required>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="numripersonal">{{ __('perkthime.numripersonal') }}</label>
                                                    <input id="numripersonal" oninput="merrTeDhenatKlientit('numripersonal')" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendosnumripersonal') }}" name="nr_personal">
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="telefoniklientit">{{ __('perkthime.telefoniklientit') }}</label>
                                                    <input id="telefoniklientit" oninput="merrTeDhenatKlientit('telefoni')" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendostelefoniklientit') }}" name="telefon">
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="adresaelektronike">{{ __('perkthime.emailprd') }}</label>
                                                    <input id="adresaelektronike" oninput="merrTeDhenatKlientit('adresaelektronike')" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendosemailprd') }}" autocomplete="off" name="email">
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="gjuhaklientit">{{ __('perkthime.gjuhaklientit') }}</label>
                                                    <input id="gjuhaklientit" oninput="merrTeDhenatKlientit('gjuhaklientit')" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendosgjuheneklientit') }}" name="gjuha_klientit">
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="adresaklientit">{{ __('perkthime.adresaklientit') }}</label>
                                                    <input id="adresaklientit" oninput="merrTeDhenatKlientit('adresa')" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendosadresaklientit') }}" name="adresa">
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="qytetiklientit">{{ __('perkthime.qytetiklientit') }}</label>
                                                    <input id="qytetiklientit" type="text" class="form-control form-control-sm" placeholder="{{ __('perkthime.vendosqytetiklientit') }}" name="qyteti">
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                                <div class="form-group">
                                                    <label for="shtetiklientit">{{ __('perkthime.shtetiklientit') }}</label>
                                                    <select class="form-control" id="shtetiklientit" name="shteti" required>
                                                        @foreach ($shtetet as $shteti)
                                                            <option value="{{$shteti->text}}">{{$shteti->text}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Dizenjimi i vijes per detajet shtese. --}}
                                        <div class="row mt-2">
                                            <div class="col-md-12">
                                                <h5 class="decorated decorated-detaje-shtese">
                                                    <i class="fa fa-asterisk fa-lg" aria-hidden="true"></i>
                                                    <span style="color: #0f93a4;">{{ __('perkthime.detajeshteserezervimi') }}</span>
                                                </h5>
                                            </div>
                                        </div>
                                        {{-- Ora e arritjes, ora e nisjes dhe burimi. --}}
                                        <div class="row mt-0">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="mberritjarezervimit">{{ __('perkthime.mberritjarezervimit') }}</label>
                                                        <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text" id="oramberritjesdescribedby">
                                                                <i class="fas fa-plane-arrival"></i>
                                                            </div>
                                                        </div>
                                                        <input id="mberritjarezervimit" type="time" class="form-control" name="ora_mberritjes" value="14:00:00" aria-describedby="oramberritjesdescribedby">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="nisjarezervimit">{{ __('perkthime.nisjarezervimit') }}</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text" id="oramnisjasdescribedby">
                                                                <i class="fas fa-plane-departure"></i>
                                                            </div>
                                                        </div>
                                                        <input id="nisjarezervimit" type="time" class="form-control" name="ora_nisjes" value="10:00:00" aria-describedby="oramnisjasdescribedby">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="burimerezervimit">{{ __('perkthime.burimerezervimit') }}</label>
                                                    <select name="id_burimi" id="burimerezervimit" class="form-control" value="{{ old('id_burimi') }}">
                                                        <option value="">{{ __('perkthime.paburimrezervimi') }}</option>
                                                        @foreach ($burimet as $key => $burimi)
                                                            <option value="{{$burimi->id}}">{{ $burimi->burimi }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Dizenjimi i vijes per dhomat. --}}
                                        <div class="row mt-n2" id="vijaedhomes">
                                            <div class="col-md-12">
                                                <h5 class="decorated decorated-dhomat">
                                                    <i class="fa fa-bed fa-lg" aria-hidden="true"></i>
                                                    <span style="color: #0f93a4;">{{ __('perkthime.dhomatmodalrezervim') }}</span>
                                                    <input type="hidden" id="indeksidhomave" value="0">
                                                    <input type="hidden" id="indeksiperzgjedhjenedhomes">
                                                </h5>
                                            </div>
                                        </div>
                                        {{-- Butoni per shtimin e dhomave. --}}
                                        <div id="shtodhomebuton" class="row mt-n2 mb-n2">
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-info btn-sm btn-block" onclick="shtoDhomeRezervimit()">{{ __('perkthime.shtodhomebtn') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Permbledhja e rezervimit.  --}}
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4 col-xl-4">
                                <div class="card">
                                    <div class="card-header mt-n2 mb-n2">
                                        <h5 id="titullipermbledhjeerezervimit" class="card-title">{{ __('perkthime.permbledhjaerezervimit') }}</h5>
                                        <input type="hidden" name="id_hoteli" id="hoteliselektuar">
                                    </div>
                                    <div class="card-body" style="background-color: #f5f5f5">
                                        {{-- Emri dhe ceckin cackout --}}
                                        <div class="d-flex justify-content-between"><h6>{{ __('perkthime.klienti') }}</h6><h6 id="klientipermbledhje">--</h6></div>
                                        <div class="d-flex justify-content-between"><h6>{{ __('perkthime.checkinlabel') }}</h6><h6 id="checkinpermbledhje">--</h6></div>
                                        <div class="d-flex justify-content-between"><h6>{{ __('perkthime.checkoutlabel') }}</h6><h6 id="checkoutpermbledhje">--</h6></div>
                                        <div class="d-flex justify-content-between"><h6>{{ __('perkthime.nrditeve') }}</h6><h6 id="nrditevepermbledhje">--</h6></div>
                                        <hr>
                                        {{-- Vlerat extra --}}
                                        <div class="d-flex justify-content-between"><div class="permbledhje-extra">{{ __('perkthime.experterritur') }}</div><div class="permbledhje-extra" id="experterriturpermbledhje">0</div></div>
                                        <div class="d-flex justify-content-between"><div class="permbledhje-extra">{{ __('perkthime.ekstraperterinje') }}</div><div class="permbledhje-extra" id="ekstraperterinjepermbledhje">0</div></div>
                                        <div class="d-flex justify-content-between"><div class="permbledhje-extra">{{ __('perkthime.experfemije') }}</div><div class="permbledhje-extra" id="experfemijepermbledhje">0</div></div>
                                        <div class="d-flex justify-content-between"><div class="permbledhje-extra">{{ __('perkthime.experfoshnja') }}</div><div class="permbledhje-extra" id="experfoshnjapermbledhje">0</div></div>
                                        <hr>
                                        <h6>{{ __('perkthime.dhomatmodalrezervim') }}</h6>
                                        <hr id="hrpasdhomespermbledhje">
                                        {{-- Statusi rezervimit --}}
                                        <h6 id="statusirezervimitlabel">{{ __('perkthime.statusireservimit') }}</h6>
                                        <select name="id_statusi" id="statusirezervimit" class="form-control" value="{{ old('id_statusi') }}">
                                            @foreach ($statusRezervimi as $key => $statusi)
                                                @if ($statusi->statusi == 'konfirmuar')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.konfirmuarstatusrezervim') }}</option>
                                                @endif
                                                @if ($statusi->statusi == 'nedhome')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.nedhomestatusrezervim') }}</option>
                                                @endif
                                                @if ($statusi->statusi == 'nepritje')
                                                    <option value="{{$statusi->id}}">{{ __('perkthime.nepritjestatusrezervim') }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        {{-- Shenimet --}}
                                        <h6 class="mt-2">{{ __('perkthime.shenimeftr') }}</h6>
                                        <textarea id="shenimerezervimi" name="shenime" class="form-control" placeholder="{{ __('perkthime.lernjeshenim') }}" value="{{ old('shenime') }}"></textarea>
                                        <hr id="hrpasdhomespermbledhje">
                                        {{-- Detajet e pageses. --}}
                                        <h6>{{ __('perkthime.detajetepageses') }}</h6>
                                        {{-- Zgjedhim monedhen --}}
                                        <div class="form-group">
                                            <label for="idmonedharezervimit">{{ __('perkthime.zgjidhmonedhen') }}</label>
                                            <label class="float-right mr-2" for="kursi_kembimit_rezervimit">{{ __('perkthime.kursikembimit') }}</label>
                                            <div class="input-group">
                                                <select id="idmonedharezervimit" name="id_monedha" class="form-control" onchange="ndryshoMonedhenRezervimit()" value="{{ old('id_monedhe') }}">
                                                    @foreach ($monedhat as $key => $monedh)
                                                        <option value="{{$monedh->id}}">{{$monedh->kodi}} </option>
                                                    @endforeach
                                                </select>
                                                <div class="input-group-append">
                                                    <input class="input-group-text" step="0.00000001" onClick="this.select();" style="max-width: 100px;" type="number" oninput="merrKursinEKembimitRezervimit()" id="kursi_kembimit_rezervimit" name="kursi_kembimit_rezervimit" required>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Totalet. --}}
                                        <div class="d-flex justify-content-between"><div class="permbledhje-extra">{{ __('perkthime.vleratotaleezbritjes') }}</div><div class="permbledhje-extra"><span id="totalizbritjestext"></span> <span class="monedha-rezervimit"></span></div></div>
                                        <div class="d-flex justify-content-between"><div class="permbledhje-extra">{{ __('perkthime.vleratotalepatvsh') }}</div><div class="permbledhje-extra"><span id="totalipatvshtext"></span> <span class="monedha-rezervimit"></span></div></div>
                                        <div class="d-flex justify-content-between"><div class="permbledhje-extra">{{ __('perkthime.vleratotaletvsh') }}</div><div class="permbledhje-extra"><span id="totalitvshtext"></span> <span class="monedha-rezervimit"></span></div></div>
                                        <div class="d-flex justify-content-between"><h6>{{ __('perkthime.vleratotalemetvsh') }}</h6><h6><span id="totalimetvshtext"></span> <span class="monedha-rezervimit"></span></h6></div>
                                        <input id="idrezervimi" type="hidden" name="id_rezervimi" readonly>
                                        <input id="totalizbritjes" type="hidden" name="totali_zbritjes" readonly>
                                        <input id="totalipatvsh" type="hidden" name="totali_pa_tvsh" readonly>
                                        <input id="totalitvsh" type="hidden" name="totali_tvsh" readonly>
                                        <input id="totalimetvsh" type="hidden" name="totali_me_tvsh" readonly>
                                        <input id="uuidrezervimi" type="hidden" name="uuid" readonly>
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" id="shtorezerviminbuton" class="btn btn-primary float-right ml-2">{{ __('perkthime.shtorezerviminbtn') }}</button>
                                        <button type="button" class="btn btn-secondary float-right" onclick="anulloShtiminERezervimit()">{{ __('perkthime.mbyllmodal') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal i cili shfaq tabelen e klienteve per te filtruar nje klient -->
    <div class="modal fade" id="zgjidhklientmmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close mb-1" onclick="anulloFiltriminEKlientit()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="form-group mb-0 mt-n1">
                        <input type="text" id="kerkoperklient" placeholder="{{ __('perkthime.filtronjeklient') }}" class="form-control form-control-lg" style="border: 3px solid #0f93a4;" autofocus>
                    </div>
                    <table id="tabelaklientitperfilter" class="table cards table-hover" width="100%">
                        <thead>
                            <th>{{ __('perkthime.emriklientit') }}</th>
                            <th>{{ __('perkthime.mbiemriklientit') }}</th>
                            <th>{{ __('perkthime.numripersonal') }}</th>
                            <th>{{ __('perkthime.emailprd') }}</th>
                            <th>{{ __('perkthime.qytetiop') }}</th>
                        </thead>
                        <tbody style="cursor:pointer">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal per te zgjedur nje dhome tjeter. -->
    <div class="modal fade" id="zgjidhdhomenmmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close mb-1" onclick="anulloZgjedhjenEDhomes()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="form-group mb-0 mt-n1">
                        <input type="text" id="kerkoperdhome" placeholder="{{ __('perkthime.filtronjedhome') }}" class="form-control form-control-lg" style="border: 3px solid #0f93a4;" autofocus>
                    </div>
                    <table id="tabeladhomaveperfilter" class="table cards table-hover" width="100%">
                        <thead>
                            <th style="min-width: 80px;">{{ __('perkthime.kati') }}</th>
                            <th>{{ __('perkthime.kategoriaartikulltable') }}</th>
                            <th>{{ __('perkthime.emridhomes') }}</th>
                            <th>{{ __('perkthime.cmimireference') }}</th>
                            <th>{{ __('perkthime.monedhalgr') }}</th>
                            <th>{{ __('perkthime.pershkrimiart') }}</th>
                        </thead>
                        <tbody style="cursor:pointer">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- KUR HAPIM REZERVIMIN --}}
    {{-- Modal per te pare te gjitha informacionet e rezervimit bashke me dhomat, nese ka me shume se nje dhome --}}
    <div class="modal fade" id="shikorezerviminmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 id="titullimodalshikorezervimin" class="modal-title titullimodal">{{ __('perkthime.titullimodalshikorezervimin') }} (<span id="numrirezervimitshikomodal"></span>)</h5>
                    <button type="button" class="close"  onclick="mbyllShikiminERezervimitModal()" aria-label="Close">
                        <span aria-hidden="true" class="text-white">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-9 col-xl-9">
                            <div class="card" style="background-color: #f5f5f5">
                                <div class="nav">
                                    <button type="button" class="btn btn-outline-primary flex-sm-fill text-sm-center nav-link active" id="idrezervimieventtab" data-toggle="tab" href="#rezervimieventtab" role="tab" aria-controls="idrezervimieventtab" aria-selected="true">{{ __('perkthime.rezervimievent') }}</button>
                                    <button type="button" class="btn btn-outline-primary flex-sm-fill text-sm-center nav-link" id="iddhomateventtab" data-toggle="tab" href="#dhomateventtab" role="tab" aria-controls="iddhomateventtab" aria-selected="false">{{ __('perkthime.dhomatmodalrezervim') }}</button>
                                    <button type="button" class="btn btn-outline-primary flex-sm-fill text-sm-center nav-link" id="idshenimeteventtab" data-toggle="tab" href="#shenimeteventtab" role="tab" aria-controls="idshenimeteventtab" aria-selected="false">{{ __('perkthime.shenimeftr') }}</button>
                                    @can('shtoporosizervimit')
                                        <button type="button" class="btn btn-outline-primary flex-sm-fill text-sm-center nav-link" id="idporositeeventtab" data-toggle="tab" href="#porositeeventtab" role="tab" aria-controls="idporositeeventtab" aria-selected="false">{{ __('perkthime.porositeeventrezervimi') }}</button>
                                    @endcan
                                </div>
                                <div class="card-header mb-n2" style="justify-content: center">
                                    <h5 class="mb-n1 mt-1" id="emriklientitevent"></h5>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="rezervimieventtab" role="tabpanel" aria-labelledby="idrezervimieventtab">
                                            {{-- Te dhenat e klientit te rezervimit. --}}
                                            <div class="row ml-n3">
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <input type="hidden" id="uuidrezervimievent">
                                                        <label for="emailklientievent" class="label-klienti-event">{{ __('perkthime.emaili') }}</label>
                                                        <input id="emailklientievent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="numripersonalklientievent" class="label-klienti-event">{{ __('perkthime.numripersonal') }}</label>
                                                        <input id="numripersonalklientievent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="telefonklientievent" class="label-klienti-event">{{ __('perkthime.telefoniklientit') }}</label>
                                                        <input id="telefonklientievent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="gjuhaklientitevent" class="label-klienti-event">{{ __('perkthime.gjuhaklientit') }}</label>
                                                        <input id="gjuhaklientitevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="qytetiklietitevent" class="label-klienti-event">{{ __('perkthime.qytetiklientit') }}</label>
                                                        <input id="qytetiklietitevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="shtetiklientitevent" class="label-klienti-event">{{ __('perkthime.shtetiklientit') }}</label>
                                                        <input id="shtetiklientitevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-6 col-xl-6 mb-n3">
                                                    <div class="form-group">
                                                        <label for="adresaklientitevent" class="label-klienti-event">{{ __('perkthime.adresaklientit') }}</label>
                                                        <input id="adresaklientitevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-1 no-gutters">
                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-2 col-xl-2">
                                                    <h5>{{ __('perkthime.detajeteventi') }}</h5>
                                                </div>
                                                <div class="col-xs-6 col-sm-9 col-md-9 col-lg-10 col-xl-10">
                                                    <hr>
                                                </div>
                                            </div>
                                            {{-- Detajet e rezervimit. --}}
                                            <div class="row">
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-2 col-xl-2 mb-n3">
                                                    <div class="form-group">
                                                        <label for="oramberritjesevent" class="label-klienti-event">{{ __('perkthime.mberritjarezervimit') }}</label>
                                                        <input id="oramberritjesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-2 col-xl-2 mb-n3">
                                                    <div class="form-group">
                                                        <label for="oranisjesevent" class="label-klienti-event">{{ __('perkthime.nisjarezervimit') }}</label>
                                                        <input id="oranisjesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-2 col-xl-2 mb-n3">
                                                    <div class="form-group">
                                                        <label for="burimievent" class="label-klienti-event">{{ __('perkthime.burimirez') }}</label>
                                                        <input id="burimievent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="datakrijimitevent" class="label-klienti-event">{{ __('perkthime.datakrijimit') }}</label>
                                                        <input id="datakrijimitevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-4 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="numridhomaveevent" class="label-klienti-event">{{ __('perkthime.numridhomave') }}</label>
                                                        <input id="numridhomaveevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-1 no-gutters">
                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-2 col-xl-2">
                                                    <h5>{{ __('perkthime.totaleteventi') }}</h5>
                                                </div>
                                                <div class="col-xs-6 col-sm-9 col-md-9 col-lg-10 col-xl-10">
                                                    <hr>
                                                </div>
                                            </div>
                                            {{-- Totalet e rezervimit --}}
                                            <div class="row">
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="totalimetvshevent" class="label-klienti-event">{{ __('perkthime.totalitable') }}</label>
                                                        <input id="totalimetvshevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="totalipatvshevent" class="label-klienti-event">{{ __('perkthime.totalipatvshtable') }}</label>
                                                        <input id="totalipatvshevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="totalitvshevent" class="label-klienti-event">{{ __('perkthime.totalitvshevent') }}</label>
                                                        <input id="totalitvshevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="totalizbritjesevent" class="label-klienti-event">{{ __('perkthime.totalizbritjesevent') }}</label>
                                                        <input id="totalizbritjesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-1 no-gutters">
                                                <div class="col-xs-6 col-sm-3 col-md-3 col-lg-2 col-xl-2">
                                                    <h5>{{ __('perkthime.dhomaevent') }}</h5>
                                                </div>
                                                <div class="col-xs-6 col-sm-9 col-md-9 col-lg-10 col-xl-10">
                                                    <hr>
                                                </div>
                                            </div>
                                            {{-- Te dhenat e dhomes --}}
                                            <div class="row">
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="dhomaevent" class="label-klienti-event">{{ __('perkthime.numriidhomesevent') }}</label>
                                                        <input id="dhomaevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="kategosiaedhomesevent" class="label-klienti-event">{{ __('perkthime.kategosiaedhomesevent') }}</label>
                                                        <input id="kategosiaedhomesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="statusidhomesevent" class="label-klienti-event">{{ __('perkthime.statusidhomesevent') }}</label>
                                                        <input id="statusidhomesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="vaktetedhomesevent" class="label-klienti-event">{{ __('perkthime.vaktetedhomesevent') }}</label>
                                                        <input id="vaktetedhomesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="checkinevent" class="label-klienti-event">{{ __('perkthime.checkinlabel') }}</label>
                                                        <input id="checkinevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="checkoutevent" class="label-klienti-event">{{ __('perkthime.checkoutlabel') }}</label>
                                                        <input id="checkoutevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="netetevent" class="label-klienti-event">{{ __('perkthime.numrineteve') }}</label>
                                                        <input id="netetevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="cmimidhomesevent" class="label-klienti-event">{{ __('perkthime.cmimiidhomesmodal') }}</label>
                                                        <input id="cmimidhomesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="experterriturevent" class="label-klienti-event">{{ __('perkthime.experterritur') }}</label>
                                                        <input id="experterriturevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="ekstraperterinjeevent" class="label-klienti-event">{{ __('perkthime.ekstraperterinje') }}</label>
                                                        <input id="ekstraperterinjeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="experfemijeevent" class="label-klienti-event">{{ __('perkthime.experfemije') }}</label>
                                                        <input id="experfemijeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="experfoshnjaevent" class="label-klienti-event">{{ __('perkthime.experfoshnja') }}</label>
                                                        <input id="experfoshnjaevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="vlerametvshevent" class="label-klienti-event">{{ __('perkthime.vlerametvsh') }}</label>
                                                        <input id="vlerametvshevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="vlerapatvshevent" class="label-klienti-event">{{ __('perkthime.vlerapatvsh') }}</label>
                                                        <input id="vlerapatvshevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="vleraetvshevent" class="label-klienti-event">{{ __('perkthime.vleraetvsh') }}</label>
                                                        <input id="vleraetvshevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="vleraezbritjesevent" class="label-klienti-event">{{ __('perkthime.vleraezbritjes') }}</label>
                                                        <input id="vleraezbritjesevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- Te dhenat e klientit --}}
                                            <div class="row collapse" id="collapsetedhenateklientitevent">
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="emriklientitdhomeevent" class="label-klienti-event">{{ __('perkthime.emeriedit') }}</label>
                                                        <input id="emriklientitdhomeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="mbiemriklientitdhomeevent" class="label-klienti-event">{{ __('perkthime.mbiemeredit') }}</label>
                                                        <input id="mbiemriklientitdhomeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="numripersonalklientdhomeevent" class="label-klienti-event">{{ __('perkthime.numripersonal') }}</label>
                                                        <input id="numripersonalklientdhomeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="telefoniklientitdhomeevent" class="label-klienti-event">{{ __('perkthime.telefoniklientit') }}</label>
                                                        <input id="telefoniklientitdhomeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="adresaelektronikeklientdhomeevent" class="label-klienti-event">{{ __('perkthime.emailprd') }}</label>
                                                        <input id="adresaelektronikeklientdhomeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                                <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                                    <div class="form-group">
                                                        <label for="datalindjesklientdhomeevent" class="label-klienti-event">{{ __('perkthime.datalindjesklientdhome') }}</label>
                                                        <input id="datalindjesklientdhomeevent" type="text" class="form-control form-control-sm input-klienti" readonly="true">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-n3">
                                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 text-center">
                                                    <i id="iconahapmbyllevent" data-toggle="collapse" data-target="#collapsetedhenateklientitevent" aria-expanded="false" aria-controls="collapsetedhenateklientitevent" class="fa fa-chevron-down" aria-hidden="true"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="dhomateventtab" role="tabpanel" aria-labelledby="iddhomateventtab">
                                        </div>
                                        <div class="tab-pane fade" id="shenimeteventtab" role="tabpanel" aria-labelledby="idshenimeteventtab">
                                            <div class="bg-white p-3" id="shenimetevencontent">
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="porositeeventtab" role="tabpanel" aria-labelledby="idporositeeventtab">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="butonateeventit" class="col-xs-12 col-sm-12 col-md-12 col-lg-3 col-xl-3">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Hapim modalin per te perzgjedhur dhomen e cila do te percaktohet me ti bere ndryshime te metejshme. --}}
    <div class="modal fade" id="percaktodhomenrezervuarmodal" tabindex="-1" role="dialog" aria-hidden="true" aria-labelledby="titullimodalperzgjidhdhomen">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 id="titullimodalperzgjidhdhomen" class="modal-title titullimodal">{{ __('perkthime.titullimodalpercaktodhomenrezervuar') }}</h5>
                    <button type="button" class="close" onclick="mbyllPercaktiminDomesRezervuarModal()" aria-label="Close">
                        <span aria-hidden="true" class="text-white">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <p>{{ __('perkthime.pershkrimmodalpercaktodhomenrezervuar') }}</p>
                            <table id="tabelaperdhomaveterezervuara" class="table table-hover" width="100%">
                                <thead>
                                    <th>{{ __('perkthime.kategoriadhomes') }}</th>
                                    <th>{{ __('perkthime.emridhomes') }}</th>
                                    <th>{{ __('perkthime.statusidhomesevent') }}</th>
                                </thead>
                                <tbody id="tabelatrupiperdhomaveterezervuara">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modali per te shtuar porosi --}}
    <div class="modal fade" id="shtoporosirezervimitmodal" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtoporosirezervimit" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="shtoporosirezervimitform" method="POST" action="/faturarezervimi/shtoporosirezervimit" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtoporosirezervimit" class="modal-title titullimodal">{{ __('perkthime.titullimodalshtoporosirezervimit') }}</h5>
                        <button type="button" class="close" onclick="mbyllShtimitEPorosiSeRezervimitModal()" aria-label="Close">
                            <span aria-hidden="true" class="text-white">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12"> 
                                <table class="table table-md table-responsive">
                                    <thead>
                                        <tr>
                                            <th class="roundet-colona-pare" scope="col">{{ __('perkthime.artikulli') }}</th>
                                            <th style="min-width: 140px;" scope="col">{{ __('perkthime.sasiart') }}</th>
                                            <th style="min-width: 140px;" scope="col">{{ __('perkthime.cmimishitjeshp') }} <span class="kodimonedhesporosirezervimi"></span></th>
                                            <th style="min-width: 130px;" scope="col">{{ __('perkthime.zbritjaftr') }} <span class="kodimonedhesporosirezervimi"></span></th>
                                            <th style="min-width: 130px;" scope="col">{{ __('perkthime.totalipatvshtable') }} <span class="kodimonedhesporosirezervimi"></span></th>
                                            <th style="min-width: 130px;" scope="col">{{ __('perkthime.blctot') }} <span class="kodimonedhesporosirezervimi"></span></th>
                                            <th class="roundet-colona-fundit" scope="col">{{ __('perkthime.butonhiq') }}</th>
                                            <input type="hidden" id="monedhapershtimporosirezervimi" name="id_monedhe">
                                            <input type="hidden" id="idrezervimishtimporosirezervimi" name="id_rezervimi">
                                            <input type="hidden" id="idrezervimidhomeshtimporosirezervimi" name="id_rezervimi_dhome">
                                            <input type="hidden" name="id_hoteli" id="hoteliporosirezervimi">
                                        </tr>
                                    </thead>
                                    <tbody id="trupitabelesartikujid">
                                        <tr class="shtoartikuj" id="idshtoartikuj-0">
                                            <td>
                                                <div>
                                                    <input type="hidden" id="ruajindexartikullin">
                                                    <input id="idartikull-0" type="hidden" name="id_artikull[]"> 
                                                    <input type="hidden" id="tvshartikull-0">                                                           
                                                    <input class="form-control" type="text" id="zgjidhartikullin-0" onclick="merrArtikujt(0)" placeholder="{{ __('perkthime.zgjidhartikulli') }}" required>
                                                </div>
                                            </td>
                                            <input type="hidden" id="rregullator" value="0">
                                            <td>
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <input type="number"  onClick="this.select();" step="0.00000001" class="form-control" name="sasia[]" id="sasia-0" required onkeyup="merrSasineBaze(0)" value="0" required>
                                                        <div class="input-group-append">
                                                            <input class="input-group-text" style="max-width: 70px;" type="text" id="njesiamatese-0" readonly="true">
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <input type="hidden" name="cmimi_patvsh[]" id="cmimiartpatvsh-0">
                                                    <input type="number" class="form-control" onClick="this.select();" step="0.00000001" name="cmimi[]" value="0" id="cmimiart-0" required onkeyup="merrCmimin(0)" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <input type="number" onClick="this.select();" step="0.00000001" class="form-control zbritjaporosirezervimi" value="0" name="zbritje[]" id="zbritjaftr-0" onkeyup="merrZbritjen(0)" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <input type="number" class="form-control totalipatvshtable" onClick="this.select();" step="0.00000001" value="0" name="total_artikull_patvsh[]" id="totalvlerapatvsh-0" readonly="true" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-group">
                                                    <input type="number" onClick="this.select();" step="0.00000001" class="form-control totalitable" value="0" name="total_artikull[]" id="totalvlera-0" readonly required>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <button class="btn btn-danger" style="height: 40px;" disabled><i class="fas fa-minus-circle"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div style="margin-top: -20px; margin-left: -5px;" class="row">
                                    <div class="col-md-12">
                                        <button type="button" class="btn btn-success" onclick="shtoartikull()" style="height: 40px;"><i class="fas fa-plus"></i></button>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-8 col-md-9 col-lg-9 col-xl-9"></div>
                            <div class="col-xs-12 col-sm-4 col-md-3 col-lg-3 col-xl-3">
                                <div class="form-group mb-1">
                                    <label for="totalizbritjesporosirezervimi">{{ __('perkthime.totalizbritjesevent') }} <span class="kodimonedhesporosirezervimi"></span> </label>
                                    <input type="text" id="totalizbritjesporosirezervimi" class="form-control" value="0" readonly="true">
                                </div>
                                <div class="form-group mb-1">
                                    <label for="nentotaliporosirezervimi">{{ __('perkthime.nentotaliporosirezervim') }} <span class="kodimonedhesporosirezervimi"></span> </label>
                                    <input type="text" onClick="this.select();" step="0.00000001"  id="nentotaliporosirezervimi" class="form-control" value="0" readonly="true">
                                </div>
                                <div class="form-group mb-1">
                                    <label for="nentotalipatvshporosirezervimi">{{ __('perkthime.totalipatvshtable') }} <span class="kodimonedhesporosirezervimi"></span> </label>
                                    <input type="text" id="nentotalipatvshporosirezervimi" class="form-control" value="0" readonly="true">
                                </div>
                                <div class="form-group mb-1">
                                    <label for="shumatotaleporosirezervimi">{{ __('perkthime.shumatotale') }} <span class="kodimonedhesporosirezervimi"></span></label>
                                    <input type="text" onClick="this.select();" step="0.00000001"  id="shumatotaleporosirezervimi" class="form-control" value="0" readonly="true">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllShtimitEPorosiSeRezervimitModal()">{{ __('perkthime.anullokonfirmimin') }}</button>
                        <button type="submit" id="shtoporosirezervimibutonsubmit" class="btn btn-primary ml-2">{{ __('perkthime.perfundobtm') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal i cili shfaq tabelen e artikujve per te filtruar nje artikull -->
    <div class="modal fade" id="zgjidhartikullmmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="close mb-1" onclick="anulloFiltriminEArtikullit()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="form-group mb-0 mt-n1">
                        <input type="hidden" id="ruajindexartikullin">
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

    {{-- Modali per te shtuar fature rezervimit --}}
    <div class="modal fade" id="gjenerofaturerezervimitmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="gjenerofaturerezervimitform" method="POST" action="/faturarezervimi/gjenerofaturerezervimit" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtofaturerezervimit" class="modal-title titullimodal">{{ __('perkthime.titullimodalkrijofaturerezervimin') }}</h5>
                        <button type="button" class="close"  onclick="mbyllKrijiminEFaturesModal()" aria-label="Close">
                            <span aria-hidden="true" class="text-white">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-6 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <input type="hidden" name="id_monedhe_fature_rezervimi" id="idmonedhefaturerezervimi">
                                    <input type="hidden" name="id_hoteli" id="hotelifaturerezervimi">
                                    <input type="hidden" name="id_klienti_fature_rezervimi" id="idklientifaturerezervimi">
                                    <input type="hidden" name="id_rezervimi" id="idrezervimifature">
                                    <label for="emriklientitrezervimifature" class="label-klienti-event">{{ __('perkthime.emerklienti') }}</label>
                                    <input id="emriklientitrezervimifature" type="text" class="form-control" readonly="true">
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="telefonklientitrezervimfature" class="label-klienti-event">{{ __('perkthime.telefoniklientit') }}</label>
                                    <input id="telefonklientitrezervimfature" type="text" class="form-control" readonly="true">
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="numripersonalklientitrezervimfature" class="label-klienti-event">{{ __('perkthime.numripersonal') }}</label>
                                    <input id="numripersonalklientitrezervimfature" type="text" class="form-control" readonly="true">
                                </div>
                            </div>
                        </div>
                        <div class="card mt-n4 mb-n4">
                            <div class="card-body">
                                {{-- Tabela e dhomave. --}}
                                <h5 class="card-subtitle">{{ __('perkthime.dhomatmodalrezervim') }}</h5>
                                <table class="table table-striped table-responsive-md">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">{{ __('perkthime.dhomakategoriafature') }}</th>
                                        <th scope="col">{{ __('perkthime.klientinedhome') }}</th>
                                        <th scope="col">{{ __('perkthime.checkincheckout') }}</th>
                                        <th scope="col">{{ __('perkthime.cmimishitjeshp') }}</th>
                                        <th scope="col">{{ __('perkthime.zbritjaftr') }}</th>
                                        <th scope="col">{{ __('perkthime.totaliartkullrezervim') }}</th>
                                    </tr>
                                    <tbody id="tabelaedhomaveperfature"></tbody>
                                </table>
                                {{-- Tabela e porosive. --}}
                                @can('shtoporosizervimit')
                                    <h5 class="card-subtitle">{{ __('perkthime.porositeeventrezervimi') }}</h5>
                                    <table class="table table-striped table-responsive-md">
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">{{ __('perkthime.dhomaevent') }}</th>
                                            <th scope="col">{{ __('perkthime.artikulli') }}</th>
                                            <th scope="col">{{ __('perkthime.sasiart') }}</th>
                                            <th scope="col">{{ __('perkthime.cmimishitjeshp') }}</th>
                                            <th scope="col">{{ __('perkthime.zbritjaftr') }}</th>
                                            <th scope="col">{{ __('perkthime.totaliartkullrezervim') }}</th>
                                        </tr>
                                        <tbody id="tabelaeporosiveperfature">
                                        </tbody>
                                    </table>
                                    <hr class="mt-n3">
                                    <div class="mt-n3 p-2" id="asnjeporosifaturerezervim" style="background-color: #faf8f8; text-align: center; display: none;">{{ __('perkthime.asnjeporosifaturerezervim') }}</div>
                                @endcan
                                <hr>
                                <div class="row mt-2">
                                    <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                <div class="form-group">
                                                    <label for="gjendjafatures">{{ __('perkthime.gjendjafatures') }}</label>
                                                    <select id="gjendjafatures" name="id_gjendje" class="form-control" value="{{ old('id_gjendje') }}">
                                                        <option value="3">{{ __('perkthime.statusgjendjefaturepaguar') }} </option>
                                                        <option selected value="1">{{ __('perkthime.statusgjendjefaturepapaguar') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                <div class="form-group" id="containetmenyrepagese">
                                                    <label for="menyrapageses">{{ __('perkthime.menyrapageses') }}</label>
                                                    <select id="menyrapageses" name="id_tip_pagese" class="form-control" value="{{ old('id_tip_pagese') }}">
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
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                <div class="form-group">
                                                    <label for="shenimetfature">{{ __('perkthime.shenimeftr') }}</label>
                                                    <textarea id="shenimetfature" name="shenime" class="form-control" value="{{ old('shenime') }}"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                        <div class="form-group mb-1">
                                            <label for="totalizbritjesfaturerezervimi">{{ __('perkthime.totalizbritjesevent') }} <span class="kodimonedhesfaturerezervimi"></span> </label>
                                            <input type="hidden" name="totali_zbritjes_fature_rezervimi" id="totalizbritjesfaturerezervimisubmit">
                                            <input type="text" id="totalizbritjesfaturerezervimi" class="form-control" value="0" readonly="true">
                                        </div>
                                        <div class="form-group mb-1">
                                            <label for="shumatotalefaturerezervimi">{{ __('perkthime.shumatotale') }} <span class="kodimonedhesfaturerezervimi"></span></label>
                                            <input type="hidden" name="shuma_pa_tvsh_fature_rezervimi" id="shumapatvshfaturerezervimisubmit">
                                            <input type="hidden" name="shuma_totale_fature_rezervimi" id="shumatotalefaturerezervimisubmit">
                                            <input type="text" onClick="this.select();" step="0.00000001"  id="shumatotalefaturerezervimi" class="form-control" value="0" readonly="true">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="eshte_fiskale" id="eshtefiskaleid" value="false">
                        <button type="button" class="btn btn-secondary" onclick="mbyllKrijiminEFaturesModal()">{{ __('perkthime.anullokonfirmimin') }}</button>
                        @if (Auth::user()->fiskal_token)
                            <button id="printofaturerezervimibutonsubmit" type="button" onclick="printoFaturesModal()" class="btn float-right mr-2" style="background-color: #1c5376; color: #fff">
                                {{ __('perkthime.printofaturenrezervim') }}
                            </button>
                        @endif
                        <button type="submit" id="shtofaturerezervimibutonsubmit" class="btn btn-primary ml-2">{{ __('perkthime.perfundobtm') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modali per te pare faturat e rezervimit --}}
    <div class="modal fade" id="tabelafaturaveterezervimitmodal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshikofaturatrezervimit" class="modal-title titullimodal">{{ __('perkthime.titullimodaltabelafaturaveterezervimin') }}</h5>
                        <button type="button" class="close"  onclick="mbyllTabelenEFaturaveModal()" aria-label="Close">
                            <span aria-hidden="true" class="text-white">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="table-responsive" class="col-md-12">
                                <table class="table table-striped" id="tabelafaturaveterezervimit" style="width: 100%;">
                                    <thead>
                                        <th class="roundet-colona-pare"></th>
                                        <th >{{ __('perkthime.aksione') }} </th>
                                        <th >{{ __('perkthime.datakrijimit') }}</th>
                                        <th>{{ __('perkthime.nrifatures') }}</th>
                                        <th >{{ __('perkthime.gjendjafat') }}</th>
                                        <th>{{ __('perkthime.shumatotale') }}</th>
                                        <th>{{ __('perkthime.shumapaguar') }}</th>
                                        <th class="roundet-colona-fundit" >{{ __('perkthime.shenimeftr') }}</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllTabelenEFaturaveModal()">{{ __('perkthime.mbyllmodal') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te paguar faturen -->
    <div class="modal fade" id="idpaguajfaturen" tabindex="-1" role="dialog" aria-labelledby="titulmodalpaguajfaturen" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="pagualfaturenform" method="POST" action="/klientet/paguajfaturen" autocomplete="off">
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
                                    <input type="hidden" id="idfatureperpagese" name="id_fature">
                                    <input id="totalifatures" type="number" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-n2">
                            <div class="col-md-12">
                                <div class="form-group" id="containetmenyrepagese">
                                    <label for="idtipipageses">{{ __('perkthime.menyrapageses') }}</label>
                                    <div class="form-group">
                                        <select id="idtipipageses" name="id_tip_pagese" class="form-control" value="{{ old('id_tip_pagese') }}">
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
                        <div class="row mt-n2">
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
                        <div class="row mt-n2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="pertupaguar">{{ __('perkthime.pertupaguar') }} <span class="shumamonedhe"></span></label>
                                    <input id="pertupaguar" onClick="this.select();" step="0.00000001" type="number" value="{{ old('pertupaguar') }}" class="form-control" placeholder="{{ __('perkthime.pertupaguar') }}" name="pertupaguar" required>                                        
                                    <span id="spampershumepagese"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-n2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="shenimetransaksion">{{ __('perkthime.shenimetransa') }}</label>
                                    <textarea id="shenimetransaksion" name="shenime" class="form-control" value="{{ old('shenime') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer mt-n4">
                        <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModal()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button  type="submit" class="btn btn-primary" id="pagualfaturensubmit">{{ __('perkthime.paguajfaturen') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per te konfirmuar rezervimin. --}}
    <form id="konfirmosattusinerezervimitform" method="POST" action="/rezervimedhoma/konfirmostatusinrezervimit">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per checkin rezervimin. --}}
    <form id="checkinsattusinerezervimitform" method="POST" action="/rezervimedhoma/checkinstatusinrezervimit">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per te anulluar nje rezervimin. --}}
    <form id="anullorezervimitform" method="POST" action="/rezervimedhoma/anullostatusinrezervimit">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per ta kaluar ne statusin "ikur pa pagur" nje rezervimin. --}}
    <form id="ikurpapaguarrezervimitform" method="POST" action="/rezervimedhoma/ikurpapaguarstatusrezervim">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per ta kaluar ne statusin "ne pritje" nje rezervimin. --}}
    <form id="nepritjerezervimitform" method="POST" action="/rezervimedhoma/nepritjestatusrezervim">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per checkout rezervimin. --}}
    <form id="checkoutsattusinerezervimitform" method="POST" action="/rezervimedhoma/checkoutstatusinrezervimit">
        @csrf
        @method('patch')
    </form>

    {{-- FORMAT PER VEPRIMET ME FATURAT --}}
    {{-- Forma per ta anulluar --}}
    <form id="formaperanulliminefaturen" method="POST" action="/faturarezervimi/anullofaturen">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per te rikthyer faturen e anulluar--}}
    <form id="formaperterikthyefanulluar" method="POST" action="/faturarezervimi/rikthefatureneanuluar">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per te ndryshuar statusin e dhomes--}}
    <form id="ndryshogjendjenedhomesform" method="POST" action="/hoteli/ndryshogjendjenedhomes">
        @csrf
        @method('patch')
    </form>

    <div id="qrcode"></div>

@endsection

@section('scripts')

    <script>

        let vaktet = @php echo $vaktet; @endphp

        let monedhat = @php echo $monedhat; @endphp

        let konfigurimet = @php echo $konfigurimet; @endphp

        let llogaritebankare = @php echo $llogaritebankare; @endphp

        let hotelet = @php echo $hotelet; @endphp

        let tableRezervimeve;

        // Kthen nje alert kur fatura eshte pa te dhena.
        @if (Session::has('faturepatedhena'))
            let mesazhi = "@php echo Session::get('faturepatedhena'); @endphp";
            swal({
                title: "{{ __('perkthime.kujdesrezervim') }}",
                text: mesazhi,
                icon: 'info',
                buttons: {
                    cancel: "{{ __('perkthime.mbyllmodalhyrjedalje') }}",
                },
                dangerMode: false
            })
        @endif

        // Mesazhi suksesit te fatures kur eshte fiskale.
        @if (Session::has('mesazhfaturedalesefiskal'))
            let idFature = "@php echo Session::get('mesazhfaturedalesefiskal'); @endphp";
            swal({
                title: "{{ __('perkthime.suksestitulli') }}",
                text: "{{ __('perkthime.suksesmsfatura') }}",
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
                    printoFaturenFiskale(idFature);
                    break;
                }
            });
        @endif

        // Rikthehet mesazhi kur fatura nk fiskalizohet.
        @if (Session::has('faturanukufiskalizua'))
            let mesazhiTatimeve = "@php echo Session::get('faturanukufiskalizua'); @endphp";
            swal({
                title: "{{ __('perkthime.faturanukufiskalizua') }}",
                text: "{{ __('perkthime.mesazhifiskalizim') }}: " + mesazhiTatimeve,
                icon: 'info',
                dangerMode: false
            });
        @endif

        // Rikthehet mesazhi kur fatura dergohet te serverin fiskal por ka te dhena te gabuara.
        @if (Session::has('faturepatedhenamesazh'))
            let mesazhiserverFiskal = "@php echo Session::get('faturepatedhenamesazh'); @endphp";
            swal({
                title: "{{ __('perkthime.faturanukufiskalizua') }}",
                text: "{{ __('perkthime.mesazhifiskalizim') }}: " + mesazhiserverFiskal,
                icon: 'info',
                dangerMode: false
            });
        @endif

        // Seksioni i filtrit te datave.
        $(function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            function cb(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tableRezervimeve) {
                    tableRezervimeve.ajax.url("/rezervimet/merrrezervimet/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#idhoteli').val() + "/" + $('#fitromestatusrezervimi').val()).load();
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

            if (localStorage.getItem("dyqanizgjedhur")) {
                let merrDyqanin = hotelet.find(dyqani => {return dyqani.id == localStorage.getItem("dyqanizgjedhur")});
                if (merrDyqanin) {
                    $('#idhoteli').val(merrDyqanin.id);
                } else {
                    $('#idhoteli').val(hotelet[0].id);
                    localStorage.setItem("dyqanizgjedhur", hotelet[0].id);
                }
            } else {
                $('#idhoteli').val(hotelet[0].id);
                localStorage.setItem("dyqanizgjedhur", hotelet[0].id);
            }

            // Vendosim ne sistem monedhen qe eshte ruajtur ne locastorge.
            if(localStorage.getItem("monedhazgjedhur")) {
                $('#idmonedharezervimit').val(localStorage.getItem("monedhazgjedhur"));
            }
           
            let merrMonedhen = monedhat.find(monedha => { return monedha.id == $('#idmonedharezervimit').val()});
            if (merrMonedhen) {
                $('.monedha-rezervimit').html(merrMonedhen.kodi);
                if (merrMonedhen.kodi == 'ALL') {
                    $('#kursi_kembimit_rezervimit').prop('readonly', true);
                }
                $('#kursi_kembimit_rezervimit').val(merrMonedhen.kursi_kembimit);
            }

            // Inicializon tabelen e faturave.
            tableRezervimeve = $('#tebelarezervimeve').DataTable({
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
                    url: "/rezervimet/merrrezervimet/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#idhoteli').val() + "/" + $('#fitromestatusrezervimi').val()
                },
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "{{ __('perkthime.tegjithe') }}"]
                ],
                order: [[ 2, "desc" ]],
                columnDefs: [
                    {
                        sortable: false,
                        targets: [0, 1, 3, 4, 5, 6, 9, 10, 11, 12, 13, 14, 15, 16]
                    },
                    {
                        searchable: false,
                        targets:[0, 1]
                    }
                ],
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listaertezervimeve') }}',
                        title: '{{ __('perkthime.listaertezervimeve') }}'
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
                        data: 'numri_rezervimit',
                        name: 'rezervimet.numri_rezervimit'
                    },
                    {
                        data: 'klienti',
                        name: 'klientfilter'
                    },
                    {
                        data: 'checkin',
                        name: 'checkin'
                    },
                    {
                        data: 'checkout',
                        name: 'checkout'
                    },
                    {
                        data: 'dhomat',
                        name: 'dhomat'
                    },
                    {
                        data: 'oramberritjesnisjes',
                        name: 'oramberritjesnisjes'
                    },
                    {
                        data: 'shumatotale',
                        name: 'shumatotale'
                    },
                    {
                        data: 'shumapaguar',
                        name: 'shumapaguar'
                    },
                    {
                        data: 'email_klientit',
                        name: 'klientet.email'
                    },
                    {
                        data: 'telefon_klientit',
                        name: 'klientet.telefon'
                    },
                    {
                        data: 'nipti_klientit',
                        name: 'klientet.nipti'
                    },
                    {
                        data: 'burimi',
                        name: 'burime_rezervimi.burimi'
                    },
                    {
                        data: 'created_at',
                        name: 'rezervimet.created_at',
                        'render': function(data, type, full, meta){
                            return moment(data).format('YYYY/MM/DD - HH:mm');
                        }
                    },
                    {
                        data: 'punonjes',
                        name: 'punonjesfilter'
                    },
                    {
                        data: 'shenime',
                        name: 'rezervimet.shenime',
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });

            $('#tebelarezervimeve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Array to track the ids of the details displayed rows
            const detailRows = [];
            tableRezervimeve.on('click', 'tbody td.dt-control', function () {
                let tr = event.target.closest('tr');
                let row = tableRezervimeve.row(tr);
                let idx = detailRows.indexOf(tr.id);
                if (row.child.isShown()) {
                    tr.classList.remove('dt-hasChild');
                    row.child.hide();
                    // Remove from the 'open' array
                    detailRows.splice(idx, 1);
                } else {
                    tr.classList.add('dt-hasChild');
                    row.child(row.data().dhomaterezervimit).show();
                    // Add to the 'open' array
                    if (idx === -1) {
                        detailRows.push(tr.id);
                    }
                }
            });

            // Kur zgjedhim me hotel.
            $('#idhoteli').change(function (e) {
                tableRezervimeve.ajax.url("/rezervimet/merrrezervimet/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#idhoteli').val() + "/" + $('#fitromestatusrezervimi').val()).load();
            });

            // Kur zgjedhim me status rezervimi.
            $('#fitromestatusrezervimi').change(function (e) {
                tableRezervimeve.ajax.url("/rezervimet/merrrezervimet/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#idhoteli').val() + "/" + $('#fitromestatusrezervimi').val()).load();
            });
        });

        // Hapim modalin per te kryer rezervimin.
        async function hapModalPerRezervim() {

            let merrUuid = generateUUID();
            $('#uuidrezervimi').val(merrUuid); // vendosim uuid e rezervimit.

            await vendosTotaletPermbledhje();
            $('#hoteliselektuar').val(localStorage.getItem("dyqanizgjedhur"));
            $('#idshtorezervimmodal').modal('show');
        }

        // Kur klikojme per te pare nje rezervim.
        async function shikoRezervimin(id, id_dhome_rezervimi) {

            $('#percaktodhomenrezervuarmodal').modal('hide');
            document.getElementById("overlay").style.display = "block";

            await $.ajax({
                url: "/rezervimet/merrrezervimmeid/"+id,
                method: 'GET',
                success: async function({rezervimeDhoma, rezervimi, porositeRezervimeDhoma}) {

                    document.getElementById("overlay").style.display = "none";
                    // Te dhenat e klientit.
                    $('#adresaklientitevent').val(rezervimi.adresa ? rezervimi.adresa : "--");
                    $('#shtetiklientitevent').val(rezervimi.shteti ? rezervimi.shteti : "--");
                    $('#qytetiklietitevent').val(rezervimi.qyteti ? rezervimi.qyteti : "--");
                    $('#gjuhaklientitevent').val(rezervimi.gjuha_klientit ? rezervimi.gjuha_klientit : "--");
                    $('#telefonklientievent').val(rezervimi.telefon ? rezervimi.telefon : "--");
                    $('#numripersonalklientievent').val(rezervimi.nr_personal ? rezervimi.nr_personal : "--");
                    $('#emailklientievent').val(rezervimi.email ? rezervimi.email : "--");
                    $('#emriklientitevent').html(rezervimi.emri+ " "+rezervimi.mbiemri);
                    $('#numrirezervimitshikomodal').html(rezervimi.numri_rezervimit);
                    // Detajet e rezervimit.
                    $('#datakrijimitevent').val(rezervimi.created_at ? moment(rezervimi.created_at).format('YYYY-MM-DD hh:mm') : "--");
                    $('#burimievent').val(rezervimi.burimi ? rezervimi.burimi : "--");
                    $('#oranisjesevent').val(rezervimi.ora_nisjes ? rezervimi.ora_nisjes : "--");
                    $('#oramberritjesevent').val(rezervimi.ora_mberritjes ? rezervimi.ora_mberritjes : "--");
                    $('#numridhomaveevent').val(rezervimeDhoma.length);
                    // Totalet.
                    $('#totalizbritjesevent').val(formatPrice(rezervimi.totali_zbritjes)+" "+rezervimi.kodi);
                    $('#totalitvshevent').val(formatPrice(rezervimi.totali_tvsh)+" "+rezervimi.kodi);
                    $('#totalipatvshevent').val(formatPrice(rezervimi.totali_pa_tvsh)+" "+rezervimi.kodi);
                    $('#totalimetvshevent').val(formatPrice(rezervimi.totali_me_tvsh)+" "+rezervimi.kodi);
                    // Uuid.
                    $('#uuidrezervimievent').val(rezervimi.uuid);
                    // Dhoma e eventit.
                    let dhomaEEventit = rezervimeDhoma.find(dhomeRez => {return dhomeRez.id == id_dhome_rezervimi});
                    if (dhomaEEventit) {
                        $('#vaktetedhomesevent').val(dhomaEEventit.vakti);
                        $('#statusidhomesevent').val(await merrStatusinERezervimit(dhomaEEventit.statusi));
                        $('#kategosiaedhomesevent').val(dhomaEEventit.kategoria);
                        $('#dhomaevent').val(dhomaEEventit.dhoma);
                        $('#cmimidhomesevent').val(formatPrice(dhomaEEventit.cmimi_dhomes)+" "+dhomaEEventit.kodi);
                        $('#netetevent').val(dhomaEEventit.netet);
                        $('#checkoutevent').val(dhomaEEventit.checkout);
                        $('#checkinevent').val(dhomaEEventit.checkin);
                        $('#experfoshnjaevent').val(dhomaEEventit.ekstra_foshnja);
                        $('#experfemijeevent').val(dhomaEEventit.ekstra_femije);
                        $('#ekstraperterinjeevent').val(dhomaEEventit.ekstra_te_rinje);
                        $('#experterriturevent').val(dhomaEEventit.ekstra_te_rritur);
                        $('#vleraezbritjesevent').val(formatPrice(dhomaEEventit.vlera_zbritjes)+" "+dhomaEEventit.kodi);
                        $('#vleraetvshevent').val(formatPrice(parseFloat(dhomaEEventit.vlera_me_tvsh) - parseFloat(dhomaEEventit.vlera_pa_tvsh))+" "+dhomaEEventit.kodi);
                        $('#vlerapatvshevent').val(formatPrice(dhomaEEventit.vlera_pa_tvsh)+" "+dhomaEEventit.kodi);
                        $('#vlerametvshevent').val(formatPrice(dhomaEEventit.vlera_me_tvsh)+" "+dhomaEEventit.kodi);
                        // Te dhenat e klientit ne dhome.
                        $('#datalindjesklientdhomeevent').val(dhomaEEventit.data_lindjes_klient_dhome);
                        $('#adresaelektronikeklientdhomeevent').val(dhomaEEventit.email_klient_dhome);
                        $('#telefoniklientitdhomeevent').val(dhomaEEventit.telefon_klient_dhome);
                        $('#numripersonalklientdhomeevent').val(dhomaEEventit.nr_personal_klient_dhome);
                        $('#mbiemriklientitdhomeevent').val(dhomaEEventit.mbiemri_klientit_dhome);
                        $('#emriklientitdhomeevent').val(dhomaEEventit.emri_klientit_dhome);
                    }
                    let kaFatureDhomaRezervimi = false;
                    let skaFatureDhomaRezervim = false;
                    let dhomatHtml = '';
                    for (const rezervimiDhoma of rezervimeDhoma) {
                        if (rezervimiDhoma.id_rezervim_fature_dhome && rezervimiDhoma.id_gjendje_fature != 4) {
                            kaFatureDhomaRezervimi = true;
                        }
                        if (!rezervimiDhoma.id_rezervim_fature_dhome || rezervimiDhoma.id_gjendje_fature == 4) {
                            skaFatureDhomaRezervim = true;
                        }

                        dhomatHtml += `
                            <div class="bd-callout-info bg-white mt-0" id="egjithedhomahtmleventgrup-${rezervimiDhoma.id_dhoma}" style="border-left-color: ${rezervimiDhoma.ngjyra}">
                                <div class="row">
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="dhomaeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.numriidhomesevent') }}</label>
                                            <input id="dhomaeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.dhoma}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="kategosiaedhomeseventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.kategosiaedhomesevent') }}</label>
                                            <input id="kategosiaedhomeseventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.kategoria}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="statusidhomeseventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.statusidhomesevent') }}</label>
                                            <input id="statusidhomeseventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${await merrStatusinERezervimit(rezervimiDhoma.statusi)}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="vaktetedhomeseventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.vaktetedhomesevent') }}</label>
                                            <input id="vaktetedhomeseventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.vakti}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="checkineventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.checkinlabel') }}</label>
                                            <input id="checkineventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.checkin}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="checkouteventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.checkoutlabel') }}</label>
                                            <input id="checkouteventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.checkout}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="neteteventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.numrineteve') }}</label>
                                            <input id="neteteventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.netet}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="cmimidhomeseventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.cmimiidhomesmodal') }}</label>
                                            <input id="cmimidhomeseventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${formatPrice(rezervimiDhoma.cmimi_dhomes)+" "+rezervimiDhoma.kodi}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="experterritureventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.experterritur') }}</label>
                                            <input id="experterritureventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.ekstra_te_rritur}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="ekstraperterinjeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.ekstraperterinje') }}</label>
                                            <input id="ekstraperterinjeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.ekstra_te_rinje}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="experfemijeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.experfemije') }}</label>
                                            <input id="experfemijeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.ekstra_femije}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="experfoshnjaeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.experfoshnja') }}</label>
                                            <input id="experfoshnjaeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.ekstra_foshnja}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="vlerametvsheventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.vlerametvsh') }}</label>
                                            <input id="vlerametvsheventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${formatPrice(rezervimiDhoma.vlera_me_tvsh)+" "+rezervimiDhoma.kodi}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="vlerapatvsheventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.vlerapatvsh') }}</label>
                                            <input id="vlerapatvsheventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${formatPrice(rezervimiDhoma.vlera_pa_tvsh)+" "+rezervimiDhoma.kodi}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="vleraetvsheventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.vleraetvsh') }}</label>
                                            <input id="vleraetvsheventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${formatPrice(parseFloat(rezervimiDhoma.vlera_me_tvsh) - parseFloat(rezervimiDhoma.vlera_pa_tvsh))+" "+rezervimiDhoma.kodi}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="vleraezbritjeseventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.vleraezbritjes') }}</label>
                                            <input id="vleraezbritjeseventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${formatPrice(rezervimiDhoma.vlera_zbritjes)+" "+rezervimiDhoma.kodi}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                </div>
                                {{-- Te dhenat e klientit --}}
                                <div class="row collapse" id="collapsetedhenateklientiteventgrup-${rezervimiDhoma.id_dhoma}">
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="emriklientitdhomeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.emeriedit') }}</label>
                                            <input id="emriklientitdhomeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.emri_klientit_dhome}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="mbiemriklientitdhomeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.mbiemeredit') }}</label>
                                            <input id="mbiemriklientitdhomeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.mbiemri_klientit_dhome}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="numripersonalklientdhomeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.numripersonal') }}</label>
                                            <input id="numripersonalklientdhomeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.nr_personal_klient_dhome ? rezervimiDhoma.nr_personal_klient_dhome : '--'}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="telefoniklientitdhomeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.telefoniklientit') }}</label>
                                            <input id="telefoniklientitdhomeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.telefon_klient_dhome ? rezervimiDhoma.telefon_klient_dhome : '--'}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="adresaelektronikeklientdhomeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.emailprd') }}</label>
                                            <input id="adresaelektronikeklientdhomeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.email_klient_dhome ? rezervimiDhoma.email_klient_dhome : '--'}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-4 col-md-3 col-lg-3 col-xl-3 mb-n3">
                                        <div class="form-group">
                                            <label for="datalindjesklientdhomeeventgrup-${rezervimiDhoma.id_dhoma}" class="label-klienti-event">{{ __('perkthime.datalindjesklientdhome') }}</label>
                                            <input id="datalindjesklientdhomeeventgrup-${rezervimiDhoma.id_dhoma}" type="text" value="${rezervimiDhoma.data_lindjes_klient_dhome ? rezervimiDhoma.data_lindjes_klient_dhome : '--'}" class="form-control form-control-sm input-klienti" readonly="true">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-n3">
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 text-center">
                                        <i id="iconahapmbylleventgrup-${rezervimiDhoma.id_dhoma}" data-toggle="collapse" data-target="#collapsetedhenateklientiteventgrup-${rezervimiDhoma.id_dhoma}" aria-expanded="false" aria-controls="collapsetedhenateklientitevent" class="fa fa-chevron-down" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                    $('#dhomateventtab').html(dhomatHtml);
                    $('#shenimetevencontent').html(rezervimi.shenime ? rezervimi.shenime : "--");
                    // Vendosim porosite e rezervimit.
                    let porositeHtml = `<table class="table table-bordered table-responsive-md"><thead><tr><th scope="col">{{ __('perkthime.dhomaevent') }}</th><th scope="col">{{ __('perkthime.artikulli') }}</th><th scope="col">{{ __('perkthime.sasiart') }}</th><th scope="col">{{ __('perkthime.cmimishitjeshp') }}</th><th scope="col">{{ __('perkthime.zbritjaftr') }}</th><th scope="col">{{ __('perkthime.totaliartkullrezervim') }}</th></tr></thead><tbody>`;
                    let porosiPaFatureTeKesajDhome = true;
                    let skaFaturePorosiRezervimi = false;
                    for (const porosia of porositeRezervimeDhoma) {
                        if (porosia.id == id_dhome_rezervimi) {
                            if (!porosia.id_rezervim_fature_dhome || porosia.id_gjendje_fature == 4) {
                                porosiPaFatureTeKesajDhome = false;
                            }
                        }
                        if (!porosia.id_rezervim_fature_dhome || porosia.id_gjendje_fature == 4) {
                            skaFaturePorosiRezervimi = true;
                        }
                        porositeHtml += `<tr><td style="border-left: 5px solid ${porosia.ngjyra};">${porosia.dhoma}</td><td style="min-width: 100px;">${porosia.artikulli}</td><td>${porosia.sasia + ' ' + porosia.simboli}</td><td>${formatPrice(porosia.cmimi) + ' ' + porosia.kodi}</td><td>${formatPrice(porosia.zbritje) + ' ' + porosia.kodi}</td><td>${formatPrice(porosia.total_artikull) + ' ' + porosia.kodi}</td></tr>`;
                    }
                    porositeHtml += `</tbody></table>`;
                    $('#porositeeventtab').html(porositeHtml);

                    let porositeEDhomesSeRezervuar = porositeRezervimeDhoma.filter(porosia => {return porosia.id == rezervimeDhoma[0].id })
                    let butonatEEventitHtml = '';
                    // Printo rezervimin.
                    butonatEEventitHtml += `<button type="button" class="btn btn-block" id="printorezerviminbuton" onClick="printoRezervimin(${rezervimi.id})" style="background-color: #3abaf4; color: white;"><i class="fa fa-print"></i> {{ __('perkthime.printorezerviminbtn') }}</button>`;

                    // Butoni i perditesimit.
                    if((dhomaEEventit.statusi == 'nepritje' || dhomaEEventit.statusi == 'konfirmuar' || dhomaEEventit.statusi == 'nedhome') && !kaFatureDhomaRezervimi) {
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="perditesorezerviminbuton" onClick="perditesoRezervimin(${rezervimi.id})" style="background-color: #f8cd30; color: white;"><i class="far fa-edit"></i> {{ __('perkthime.perditesorezervimin') }}</button>`;
                    }
                    // Butoni i konfirmimit.
                    if((dhomaEEventit.statusi == 'nepritje' || dhomaEEventit.statusi == 'nedhome' || dhomaEEventit.statusi == 'anulluar') && porositeEDhomesSeRezervuar.length == 0 && (!dhomaEEventit.id_rezervim_fature_dhome || dhomaEEventit.id_gjendje_fature == 4) ) {
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="konfirmorezerviminbuton" onClick="konfirmoRezervimin(${dhomaEEventit.id}, ${rezervimeDhoma.length}, ${rezervimi.id})" style="background-color: #4ca64c; color: white;"><i class="fa fa-check"></i> {{ __('perkthime.konfirmorezervimin') }}</button>`;
                    }
                    if (dhomaEEventit.statusi == 'konfirmuar' || dhomaEEventit.statusi == 'larguarpapaguar' || dhomaEEventit.statusi == 'delngadhoma') {
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="checkinbuton" onClick="checkinRezervimin(${dhomaEEventit.id}, ${rezervimeDhoma.length}, ${rezervimi.id})" style="background-color: #fba69c; color: white;"><i class="fa fa-arrow-up"></i> {{ __('perkthime.checkinlabel') }}</button>`;
                    }
                    // Butoni per checkin dhe ne pritje.
                    if(dhomaEEventit.statusi == 'konfirmuar' || dhomaEEventit.statusi == 'anulluar') {
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="nepritjebuton" onClick="nePritjeRezervimin(${dhomaEEventit.id}, ${rezervimeDhoma.length}, ${rezervimi.id})" style="background-color: #f9e374; color: white;"><i class="fa fa-arrow-left"></i> {{ __('perkthime.nepritjelabel') }}</button>`;
                    }
                    // Butoni per checkout dhe larguar pa paguar.
                    if(dhomaEEventit.statusi == 'nedhome'){
                        if (dhomaEEventit.id_rezervim_fature_dhome && dhomaEEventit.id_gjendje_fature != 4 && porosiPaFatureTeKesajDhome) {
                            butonatEEventitHtml += `<button type="button" class="btn btn-block" id="checkoutbuton" onClick="checkOutRezervimin(${dhomaEEventit.id}, ${rezervimeDhoma.length}, ${rezervimi.id})" style="background-color: #79c8df; color: white;"><i class="fa fa-arrow-down"></i> {{ __('perkthime.checkoutlabel') }}</button>`;
                        }
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="larguarpapaguarbuton" onClick="larguarPaPaguarStatusRezervimi(${dhomaEEventit.id}, ${rezervimeDhoma.length}, ${rezervimi.id})" style="background-color: #df9a05; color: white;"><i class="fa fa-arrow-down"></i> {{ __('perkthime.larguarpapaguarstatusrezervim') }}</button>`;
                    }
                    // Butoni i anullimit.
                    if(dhomaEEventit.statusi == 'nepritje' || dhomaEEventit.statusi == 'konfirmuar') {
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="anullorezerviminbuton" onClick="anulloRezervimin(${dhomaEEventit.id}, ${rezervimeDhoma.length}, ${rezervimi.id})" style="background-color: #f4332c; color: white;"><i class="fa fa-minus-circle"></i> {{ __('perkthime.anullorezervimin') }}</button>`;
                    }
                    // Butoni per te shtuar porosi.
                     let canShtoPorosi = {{ auth()->user()->can('shtoporosizervimit') ? 'true' : 'false' }};
                    if (canShtoPorosi) {
                        if (dhomaEEventit.statusi == 'nedhome') {
                            butonatEEventitHtml += `<button type="button" class="btn btn-block" id="shtoporosirezervimibuton" onClick="shtoPorosiRezervimi(${rezervimi.id}, ${dhomaEEventit.id}, ${rezervimi.id_monedha})" style="background-color: #0f93a4; color: white;"><i class="fa fa-shopping-basket"></i> {{ __('perkthime.shtoporosirezervimi') }}</button>`;
                        }
                    }
                    // Butoni per te shtuar faturen.
                    if((skaFatureDhomaRezervim || skaFaturePorosiRezervimi)) {
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="gjenerofaturebuton" onClick="gjeneroFatureRezervimit(${rezervimi.id})" style="background-color: #68aef9; color: white;"><i class="fa fa-list-alt"></i> {{ __('perkthime.gjenerofaturerezervim') }}</button>`;
                    }
                    // Butoni per te pare faturat e ketij rezervimi.
                    if(dhomaEEventit.statusi != 'nepritje' && dhomaEEventit.statusi != 'konfirmuar') {
                        butonatEEventitHtml += `<button type="button" class="btn btn-block" id="shikofaturatbuton" onClick="shikoFaturatERezervimit(${rezervimi.id})" style="background-color: #54ca68; color: white;"><i class="fa fa-eye"></i> {{ __('perkthime.shikofaturatrezervim') }}</button>`;
                    }

                    $('#butonateeventit').html(butonatEEventitHtml);
                    $('#shikorezerviminmodal').modal('show');
                },
                error: function(data){
                    console.log('error');
                    document.getElementById("overlay").style.display = "none";
                }
            });

        }

        // Hapim modalin per te perditesuar nje rezervim.
        async function perditesoRezervimin(idrezervimi) {

            document.getElementById("overlay").style.display = "block";

            await $.ajax({
                url: "/rezervimet/merrrezervimmeid/"+idrezervimi,
                method: 'GET',
                success: async function({rezervimeDhoma, rezervimi}){
                    $('#titullimodalshtimarezervimi').html("{{ __('perkthime.perditesorezervimin') }} (" + rezervimi.numri_rezervimit + ")");
                    $('#headermodalshtorezervim').attr('class', 'modal-header bg-warning');
                    $('#shtorezerviminbuton').attr('class', 'btn btn-warning float-right ml-2').html("{{ __('perkthime.perditesorezervimin') }}");
                    $('#shtorezervimform').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));

                    $('#uuidrezervimi').val(rezervimi.uuid);
                    $('#idklientifilter').val(rezervimi.id_klienti);
                    $('#emriklientit').val(rezervimi.emri);
                    $('#mbiemriklientit').val(rezervimi.mbiemri);
                    $('#numripersonal').val(rezervimi.nr_personal);
                    $('#gjuhaklientit').val(rezervimi.gjuha_klientit);
                    $('#telefoniklientit').val(rezervimi.telefon);
                    $('#adresaelektronike').val(rezervimi.email);
                    $('#adresaklientit').val(rezervimi.adresa);
                    $('#qytetiklientit').val(rezervimi.qyteti);
                    $('#shtetiklientit').val(rezervimi.shteti);
                    $('#shtetiklientit').trigger('change');
                    $('#klientipermbledhje').html(rezervimi.emri + " " + rezervimi.mbiemri);
                    $('#nisjarezervimit').val(rezervimi.ora_nisjes);
                    $('#mberritjarezervimit').val(rezervimi.ora_mberritjes);
                    $('#burimerezervimit').val(rezervimi.id_burimi);

                    // Vendosen dhomat.
                    let merrDhomenHtml = '';
                    let vaktetOptions = "";
                    let dhomatHtmlPermbledhja = '';
                    let ekstraTeRriturNjesi = 0, ekstraTeRinjeNjesi = 0, ekstraFemijeNjesi = 0, ekstraFoshnjaNjesi = 0;
                    for (let index = 0; index < vaktet.length; index++) {
                        if (index != 0) {
                            vaktetOptions += `<option value="${vaktet[index].id}">${vaktet[index].vakti}</option>`;
                        } else {
                            vaktetOptions += `<option value="${vaktet[index].id}" selected>${vaktet[index].vakti}</option>`;
                        }
                    }
                    let indeksiIDhomave = 0;
                    for (const rezervimeDhome of rezervimeDhoma) {
                        let monedhaDhomesSeShtuar = monedhat.find(monedha => {return monedha.id == rezervimeDhome.id_monedha});

                        merrDhomenHtml +=`
                            <div class="bd-callout bg-white mt-0" id="egjithedhomahtml-${indeksiIDhomave}" style="border-left-color: ${rezervimeDhome.ngjyra}">
                                <div class="row">
                                    {{-- Emri i dhomes, kategoris, dhe butoni per nderrimin e saj --}}
                                    <div class="col-md-12">
                                        <input type="hidden" name="id_dhoma[]" id="dhoma-zgjedhur-${indeksiIDhomave}" value="${rezervimeDhome.id_dhoma}">
                                        <input type="hidden" name="id_rezervimi_dhome[]" id="idrezervimidhome-${indeksiIDhomave}" value="${rezervimeDhome.id}">
                                        <input type="hidden" id="vleratvsh-${indeksiIDhomave}" value="${rezervimeDhome.vlera_tvsh}">
                                        <h5 class="d-inline" id="emridhomestext-${indeksiIDhomave}">${rezervimeDhome.dhoma} - </h5><b class="kategoria-dhomes-text d-inline" id="emrikategoristext-${indeksiIDhomave}">${rezervimeDhome.kategoria}</b>
                                        <button type="button" class="btn btn-outline-warning btn-sm float-right" onclick="zgjithDhomenModal(${indeksiIDhomave})">{{ __('perkthime.ndryshodhomen')}}</button>
                                    </div>
                                </div>
                                <hr class="mt-n1">
                                {{-- Check in dhe check out. --}}
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-5 col-xl-5">
                                        <div class="form-group">
                                            <label for="checkin-${indeksiIDhomave}">{{ __('perkthime.checkinlabel') }}</label>
                                            <input id="checkin-${indeksiIDhomave}" type="date" value="${moment(rezervimeDhome.checkin).format('YYYY-MM-DD')}" max="${moment(rezervimeDhome.checkin).format('YYYY-MM-DD')}" name="checkin[]" onchange="checkInCheckOut(${indeksiIDhomave}, 'date')" class="form-control checkin-class" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-9 col-md-9 col-lg-5 col-xl-5">
                                        <div class="form-group">
                                            <label for="checkout-${indeksiIDhomave}">{{ __('perkthime.checkoutlabel') }}</label>
                                            <input id="checkout-${indeksiIDhomave}" type="date" value="${moment(rezervimeDhome.checkout).format('YYYY-MM-DD')}" min="${moment(rezervimeDhome.checkout).format('YYYY-MM-DD')}" name="checkout[]" onchange="checkInCheckOut(${indeksiIDhomave}, 'date')" class="form-control checkout-class" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-3 col-md-3 col-lg-2 col-xl-2">
                                        <div class="form-group">
                                            <label for="numriditeve-${indeksiIDhomave}">{{ __('perkthime.nrditeve') }}</label>
                                            <input id="numriditeve-${indeksiIDhomave}" type="number" value="${rezervimeDhome.netet}" onClick="this.select();" oninput="checkInCheckOut(${indeksiIDhomave}, 'dite')" class="form-control nr-diteve-class" name="netet[]" min="1" required>
                                        </div>
                                    </div>
                                </div>
                                {{-- Cmimi i dhomes dhe vaktet. --}}
                                <div class="row mt-n3">
                                    {{-- Cmimi --}}
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="cmimiidhomes-${indeksiIDhomave}">{{ __('perkthime.cmimiidhomesmodal') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text" id="mnedhaecmimittedhomes-${indeksiIDhomave}">
                                                        ${rezervimeDhome.kodi}
                                                    </div>
                                                </div>
                                                <input type="hidden" class="menedhaedhomes" id="monedhadhomes-${indeksiIDhomave}" value="${rezervimeDhome.id_monedha}">
                                                <input type="hidden"  id="kursikembimitdhome-${indeksiIDhomave}" name="kursi_kembimit_dhome[]" value="${monedhaDhomesSeShtuar ? monedhaDhomesSeShtuar.kursi_kembimit : 1}">
                                                <input id="cmimiidhomes-${indeksiIDhomave}" onClick="this.select();" oninput="merrCmimiEDhomes(${indeksiIDhomave})" value="${rezervimeDhome.cmimi_dhomes}" step="0.00000001" class="form-control" name="cmimi_dhomes[]" aria-describedby="mnedhaecmimittedhomes-${indeksiIDhomave}" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Vaktet. --}}
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="vakteterezervimit-${indeksiIDhomave}">{{ __('perkthime.vakteterezervimit') }}</label>
                                            <select name="id_vakti[]" id="vakteterezervimit-${indeksiIDhomave}" class="form-control" value="${rezervimeDhome.id_vakti}">                                              
                                                ${vaktetOptions}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                {{-- Vlerat extra. --}}
                                <div class="row">
                                    <input type="hidden" id="monedhakategoris-${indeksiIDhomave}" value="${rezervimeDhome.monedha_kategorise}">
                                    {{-- Extra per te rritur --}}
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                        <div class="form-group">
                                            <label for="idekstraperterritur-${indeksiIDhomave}">{{ __('perkthime.experterritur') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusterritur-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperterritur', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-minus fa-sm"></i>
                                                    </div>
                                                </div>
                                                <input type="hidden" id="vleraextraperterritur-${indeksiIDhomave}" value="${rezervimeDhome.vlera_ekstra_te_rritur}">
                                                <input id="idekstraperterritur-${indeksiIDhomave}" class="form-control form-control-sm extraperterritur" name="ekstra_te_rritur[]" value="${rezervimeDhome.ekstra_te_rritur}" style="text-align:center;" aria-describedby="butoniminusterritur-${indeksiIDhomave}" required readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusterritur-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperterritur', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-plus fa-sm"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Exstra per te rinje. --}}
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                        <div class="form-group">
                                            <label for="idekstraperterinje-${indeksiIDhomave}">{{ __('perkthime.ekstraperterinje') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusterinje-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperterinje', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-minus fa-sm"></i>
                                                    </div>
                                                </div>
                                                <input type="hidden" id="vleraextraperterinje-${indeksiIDhomave}" value="${rezervimeDhome.vlera_ekstra_te_rinje}">
                                                <input id="idekstraperterinje-${indeksiIDhomave}" class="form-control form-control-sm extraperterinje" name="ekstra_te_rinje[]" value="${rezervimeDhome.ekstra_te_rinje}" style="text-align:center;" aria-describedby="butoniminusterinje-${indeksiIDhomave}" required readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusterinje-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperterinje', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-plus fa-sm"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Extra per femije. --}}
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                        <div class="form-group">
                                            <label for="idekstraperfemije-${indeksiIDhomave}">{{ __('perkthime.experfemije') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusfemije-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperfemije', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-minus fa-sm"></i>
                                                    </div>
                                                </div>
                                                <input type="hidden" id="vleraextrapertefemije-${indeksiIDhomave}" value="${rezervimeDhome.vlera_ekstra_femije}">
                                                <input id="idekstraperfemije-${indeksiIDhomave}" class="form-control form-control-sm extraperfemije" name="ekstra_femije[]" value="${rezervimeDhome.ekstra_femije}" style="text-align:center;" aria-describedby="butoniminusfemije-${indeksiIDhomave}" required readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusfemije-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperfemije', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-plus fa-sm"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Extra per foshnja. --}}
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                                        <div class="form-group">
                                            <label for="idekstraperfoshnja-${indeksiIDhomave}">{{ __('perkthime.experfoshnja') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusfoshnja-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperfoshnja', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-minus fa-sm"></i>
                                                    </div>
                                                </div>
                                                <input type="hidden" id="vleraextrapertefoshnja-${indeksiIDhomave}" value="${rezervimeDhome.vlera_ekstra_foshnja}">
                                                <input id="idekstraperfoshnja-${indeksiIDhomave}" class="form-control form-control-sm extraperfoshnja" name="ekstra_foshnja[]" value="${rezervimeDhome.ekstra_foshnja}" style="text-align:center;" aria-describedby="butoniminusfoshnja-${indeksiIDhomave}" required readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusfoshnja-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperfoshnja', ${indeksiIDhomave})" style="cursor: pointer;">
                                                        <i class="fa fa-plus fa-sm"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- vlerat totale bashke me zbritjen. --}}
                                <div class="row mt-n3">
                                    {{--Zbritja --}}
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-4">
                                        <div class="form-group">
                                            <label for="zbritjadhomes-${indeksiIDhomave}">{{ __('perkthime.zbritjadhomes') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text" id="monedhazbritjadhomes-${indeksiIDhomave}">
                                                        ${rezervimeDhome.kodi}
                                                    </div>
                                                </div>
                                                <input id="zbritjadhomes-${indeksiIDhomave}" onClick="this.select();" oninput="merrZbritjenEDhomes(${indeksiIDhomave})" value="${rezervimeDhome.vlera_zbritjes}" step="0.00000001" class="form-control zbritjadhomes" name="vlera_zbritjes[]" aria-describedby="monedhazbritjadhomes-${indeksiIDhomave}" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- vlera pa tvsh --}}
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-4">
                                        <div class="form-group">
                                            <label for="vleradhomespatvsh-${indeksiIDhomave}">{{ __('perkthime.vlerapatvsh') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text" id="monedhavleressedhomespatvsh-${indeksiIDhomave}">
                                                        ${rezervimeDhome.kodi}
                                                    </div>
                                                </div>
                                                <input id="vleradhomespatvsh-${indeksiIDhomave}" onClick="this.select();" oninput="merrTotalinEDhomes(${indeksiIDhomave}, 'patvsh')" value="${rezervimeDhome.vlera_pa_tvsh}" step="0.00000001" class="form-control vlerapatvshedhomes" name="vlera_pa_tvsh[]" aria-describedby="monedhavleressedhomespatvsh-${indeksiIDhomave}" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Vlera me tvsh. --}}
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4">
                                        <div class="form-group">
                                            <label for="vleradhomesmetvsh-${indeksiIDhomave}">{{ __('perkthime.vlerametvsh') }}</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text" id="monedhavleressedhomesmetvsh-${indeksiIDhomave}">
                                                        ${rezervimeDhome.kodi}
                                                    </div>
                                                </div>
                                                <input id="vleradhomesmetvsh-${indeksiIDhomave}" onClick="this.select();" oninput="merrTotalinEDhomes(${indeksiIDhomave}, 'metvsh')" value="${rezervimeDhome.vlera_me_tvsh}" step="0.00000001" class="form-control vlerametvshedhomes" name="vlera_me_tvsh[]" aria-describedby="monedhavleressedhomesmetvsh-${indeksiIDhomave}" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr class="mt-n3">
                                {{-- Te dhenat e klientit --}}
                                <div class="row collapse" id="collapsetedhenateklientitnedhome-${indeksiIDhomave}">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                        <div class="form-group">
                                            <label for="emriklientitdhome-${indeksiIDhomave}">{{ __('perkthime.emeriedit') }}</label>
                                            <input id="emriklientitdhome-${indeksiIDhomave}" type="text" value="${rezervimeDhome.emri_klientit_dhome}" class="form-control form-control-sm klientdhomeemer" placeholder="{{ __('perkthime.emeropplc') }}" name="emri_klientit_dhome[]">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                        <div class="form-group">
                                            <label for="mbiemriklientitdhome-${indeksiIDhomave}">{{ __('perkthime.mbiemeredit') }}</label>
                                            <input id="mbiemriklientitdhome-${indeksiIDhomave}" type="text" value="${rezervimeDhome.mbiemri_klientit_dhome}" class="form-control form-control-sm klientdhomembiemer" placeholder="{{ __('perkthime.mbiemropplc') }}" name="mbiemri_klientit_dhome[]">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                        <div class="form-group">
                                            <label for="numripersonalklientdhome-${indeksiIDhomave}">{{ __('perkthime.numripersonal') }}</label>
                                            <input id="numripersonalklientdhome-${indeksiIDhomave}" type="text" value="${rezervimeDhome.nr_personal_klient_dhome}" class="form-control form-control-sm klientdhomenrpersonal" placeholder="{{ __('perkthime.vendosnumripersonal') }}" name="nr_personal_klient_dhome[]">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                        <div class="form-group">
                                            <label for="telefoniklientitdhome-${indeksiIDhomave}">{{ __('perkthime.telefoniklientit') }}</label>
                                            <input id="telefoniklientitdhome-${indeksiIDhomave}" type="text" value="${rezervimeDhome.telefon_klient_dhome}" class="form-control form-control-sm klientdhometelefoni" placeholder="{{ __('perkthime.vendostelefoniklientit') }}" name="telefon_klient_dhome[]">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                        <div class="form-group">
                                            <label for="adresaelektronikeklientdhome-${indeksiIDhomave}">{{ __('perkthime.emailprd') }}</label>
                                            <input id="adresaelektronikeklientdhome-${indeksiIDhomave}" type="text" value="${rezervimeDhome.email_klient_dhome}" class="form-control form-control-sm klientdhomeemail" placeholder="{{ __('perkthime.vendosemailprd') }}" name="email_klient_dhome[]">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                                        <div class="form-group">
                                            <label for="datalindjesklientdhome-${indeksiIDhomave}">{{ __('perkthime.datalindjesklientdhome') }}</label>
                                            <input id="datalindjesklientdhome-${indeksiIDhomave}" type="date" value="${rezervimeDhome.data_lindjes_klient_dhome}" class="form-control form-control-sm" pattern="\d{4}-\d{2}-\d{2}" placeholder="{{ __('perkthime.vendosdatenelindjes') }}" name="data_lindjes_klient_dhome[]">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-n3">
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 text-center">
                                        <i id="iconahapmbylldhoma-${indeksiIDhomave}" data-toggle="collapse" data-target="#collapsetedhenateklientitnedhome-${indeksiIDhomave}" aria-expanded="false" aria-controls="collapsetedhenateklientitnedhome-${indeksiIDhomave}" class="fa fa-chevron-down" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </div>
                        `;

                        // Shtojme dhomen tek seksioni i permbledhjes.
                        dhomatHtmlPermbledhja += 
                        `<div class="bd-callout mb-n2 bg-white" id="egjithedhomahtmlpermbledhje-${indeksiIDhomave}" style="border-left-color: ${rezervimeDhome.ngjyra}">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="d-inline" id="emridhomestextpermbledhje-${indeksiIDhomave}">${rezervimeDhome.dhoma} - </h5><b class="kategoria-dhomes-text d-inline" id="emrikategoristextpermbledhje-${indeksiIDhomave}">${rezervimeDhome.kategoria}</b>
                                    <h6 class="float-right mt-1" id="totalidhomespermbledhja-${indeksiIDhomave}">${formatPrice(rezervimeDhome.vlera_me_tvsh)} ${rezervimeDhome.kodi}</h6>
                                </div>
                            </div>
                        </div>`;

                        indeksiIDhomave ++;
                        ekstraTeRriturNjesi += parseInt(rezervimeDhome.ekstra_te_rritur);
                        ekstraTeRinjeNjesi += parseInt(rezervimeDhome.ekstra_te_rinje);
                        ekstraFemijeNjesi += parseInt(rezervimeDhome.ekstra_femije);
                        ekstraFoshnjaNjesi += parseInt(rezervimeDhome.ekstra_foshnja);
                    }

                    $('#experfoshnjapermbledhje').html(ekstraFoshnjaNjesi);
                    $('#experfemijepermbledhje').html(ekstraFemijeNjesi);
                    $('#ekstraperterinjepermbledhje').html(ekstraTeRinjeNjesi);
                    $('#experterriturpermbledhje').html(ekstraTeRriturNjesi);
                    $('#indeksidhomave').val(indeksiIDhomave);
                    $('#shtodhomebuton').before(merrDhomenHtml);
                    $('#hrpasdhomespermbledhje').before(dhomatHtmlPermbledhja);
                    $('#hoteliselektuar').val(localStorage.getItem("dyqanizgjedhur"));
                    $('#statusirezervimit').hide();
                    $('#statusirezervimitlabel').hide();
                    $('#shenimerezervimi').html(rezervimi.shenime);
                    $('#idrezervimi').val(rezervimi.id);

                    // Vendosim vlerat tek permbledhja.
                    let checkinelemet = document.getElementsByClassName('checkin-class');
                    let checkoutelemet = document.getElementsByClassName('checkout-class');
                    let ditetERezervimitelemet = document.getElementsByClassName('nr-diteve-class');

                    let checkinpermbledhje = "3000-01-01";
                    let checkoutpermbledhje = "1000-12-19";
                    let nrditevepermbledhje = 0;
                    for (let index = 0; index < checkinelemet.length; index++) {
                        if (checkinelemet[index].value < checkinpermbledhje) checkinpermbledhje = checkinelemet[index].value

                        if (checkoutelemet[index].value > checkoutpermbledhje) checkoutpermbledhje = checkoutelemet[index].value

                        if (ditetERezervimitelemet[index].value > nrditevepermbledhje) nrditevepermbledhje = ditetERezervimitelemet[index].value
                    }
                    
                    $('#checkinpermbledhje').html(checkinpermbledhje);
                    $('#checkoutpermbledhje').html(checkoutpermbledhje);
                    $('#nrditevepermbledhje').html(nrditevepermbledhje);
                    
                    await vendosTotaletPermbledhje();
                    document.getElementById("overlay").style.display = "none";
                },
                error: function(data){
                    console.log('error');
                    document.getElementById("overlay").style.display = "none";
                }
            });

            $('#idshtorezervimmodal').modal('show');
        }

        // Mban tabelen e klienteve te cilet shfaqen ne modalin per filtrimin e tyre.
        $(document).ready(function () {

            // Kur modali mbyllet duke klikuar ne fushe te hapur.
            $('#idshtorezervimmodal').on('hidden.bs.modal', async function () {
                await anulloShtiminERezervimit();
            })

            //Inicializon tabelen e klienteve per filter.
            let tabelaKlienteve = $('#tabelaklientitperfilter').DataTable({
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
                    url: "/klientet/filtroklientet/" + localStorage.getItem("dyqanizgjedhur")
                },
                columns: [
                    {
                        data: 'emer',
                        name: 'klientet.emer'
                    },
                    {
                        data: 'mbiemer',
                        name: 'klientet.mbiemer'
                    },
                    {
                        data: 'nipti',
                        name: 'klientet.nipti'
                    },
                    {
                        data: 'adresa',
                        name: 'klientet.adresa'
                    },
                    {
                        data: 'qyteti_text',
                        name: 'klientet.qyteti'
                    }
                ]
            });

            // Kur klikojme nje klinent.
            $('#tabelaklientitperfilter tbody').on( 'click', 'tr', function () {
                let client = tabelaKlienteve.row( this ).data();
                $('#idklientifilter').val(client.id);
                $('#emriklientit').val(client.emer);
                $('#mbiemriklientit').val(client.mbiemer);
                $('#numripersonal').val(client.nipti);
                $('#telefoniklientit').val(client.telefon);
                $('#adresaelektronike').val(client.email);
                $('#adresaklientit').val(client.adresa);
                $('#qytetiklientit').val(client.qyteti_text);
                $('#shtetiklientit').val(client.shteti_text);
                $('#shtetiklientit').trigger('change');
                $('#klientipermbledhje').html(client.emer + " " + client.mbiemer);
                vendosKlientinNeDhome(client);
                anulloFiltriminEKlientit();
            });

            // Ve ne pune inputin kur kerkojme me emer klienti.
            $('#kerkoperklient').keyup(function() {
                tabelaKlienteve.search($(this).val()).draw();
            });

            // Kur hapim modalin per filtrimin e klientit e vendosim fokusin tek inputi i filtrimit.
            $('#zgjidhklientmmodal').on('shown.bs.modal', function() {
                $('#kerkoperklient').trigger('focus');
            });

            // NE VAZHDIM ESHTE SEKSIONI I TABELES PER FILTRIN E DHOMAVE.
            //Inicializon tabelen e dhomave per filter.
            let tabelaDhomave = $('#tabeladhomaveperfilter').DataTable({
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
                    url: "/hoteli/merrdhomat/" + localStorage.getItem("dyqanizgjedhur")
                },
                columns: [
                    {
                        data: 'kati',
                        name: 'katet.kati'
                    },
                    {
                        data: 'kategoria',
                        name: 'kategori_dhomash.kategoria'
                    },
                    {
                        data: 'dhoma',
                        name: 'dhomat.dhoma'
                    },
                    {
                        data: 'cmimi',
                        name: 'dhomat.cmimi'
                    },
                    {
                        data: 'kodi',
                        name: 'para_monedhat.kodi'
                    },
                    {
                        data: 'pershkrimi',
                        name: 'dhomat.pershkrimi'
                    }
                ]
            });

            // Kur klikojme nje dhome.
            $('#tabeladhomaveperfilter tbody').on( 'click', 'tr', async function () {
                let dhoma = tabelaDhomave.row( this ).data();
                let index = $('#indeksiperzgjedhjenedhomes').val();
                await vendosDhomenEZgjedhur(index, dhoma);
            });

            // Ve ne pune inputin kur kerkojme me emer dhome.
            $('#kerkoperdhome').keyup(function() {
                tabelaDhomave.search($(this).val()).draw();
            });

            // Kur hapim modalin per filtrimin e dhomave e vendosim fokusin tek inputi i filtrimit.
            $('#zgjidhdhomenmmodal').on('shown.bs.modal', function() {
                $('#kerkoperdhome').trigger('focus');
            });

            // Kur klikojme butonin per te shtuar rezervimin.
            $('#shtorezervimform').submit(function (e) {
                $('#shtorezerviminbuton').prop('disabled', true);
                localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimi').val());
            });

        });

        // Mbyll modalin per te kryer rezervimin.
        async function anulloShtiminERezervimit() {
            $('.bd-callout').remove();
            $('#uuidrezervimi').val("");
            $('#titullimodalshtimarezervimi').html("{{ __('perkthime.rezervimiri') }}");
            $('#headermodalshtorezervim').attr('class', 'modal-header bg-primary');
            $('#shtorezerviminbuton').attr('class', 'btn btn-primary float-right ml-2').html("{{ __('perkthime.shtorezerviminbtn') }}");
            $('#shtorezervimform').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('POST'));
            $('#idklientifilter').val("");
            $('#emriklientit').val("");
            $('#mbiemriklientit').val("");
            $('#numripersonal').val("");
            $('#gjuhaklientit').val("");
            $('#telefoniklientit').val("");
            $('#adresaelektronike').val("");
            $('#adresaklientit').val("");
            $('#qytetiklientit').val("");
            $('#shtetiklientit').val("Albania");
            $('#shtetiklientit').trigger('change');
            $('#klientipermbledhje').html("");
            $('#nisjarezervimit').val('10:00:00');
            $('#mberritjarezervimit').val('14:00:00');
            $('#burimerezervimit').val("");
            $('#experfoshnjapermbledhje').html(0);
            $('#experfemijepermbledhje').html(0);
            $('#ekstraperterinjepermbledhje').html(0);
            $('#experterriturpermbledhje').html(0);
            $('#indeksidhomave').val(0);
            $('#shenimerezervimi').html("");
            $('#idrezervimi').val("");
            $('#idshtorezervimmodal').modal('hide');
        }

        // Kur mbusim te dhenat e klientit i vendosim edhe tek fushat e klientit neper dhoma.
        function merrTeDhenatKlientit(tipi) {

            switch (tipi) {
                case 'emri':
                    let merrEmratHtml = document.getElementsByClassName('klientdhomeemer');
                    if (merrEmratHtml.length > 0) {
                        for (const emriHtml of merrEmratHtml) {
                            $('#' + emriHtml.id).val($('#emriklientit').val())
                        }
                    }
                    $('#klientipermbledhje').html($('#emriklientit').val() + " " + $('#mbiemriklientit').val());
                    break;
                case 'mbiemri':
                    let merrMbiemratHtml = document.getElementsByClassName('klientdhomembiemer');
                    if (merrMbiemratHtml.length > 0) {
                        for (const mbiemriHtml of merrMbiemratHtml) {
                            $('#' + mbiemriHtml.id).val($('#mbiemriklientit').val())
                        }
                    }
                    $('#klientipermbledhje').html($('#emriklientit').val() + " " + $('#mbiemriklientit').val());
                    break;
                case 'numripersonal':
                    let merrNumratPersonalHtml = document.getElementsByClassName('klientdhomenrpersonal');
                    if (merrNumratPersonalHtml.length > 0) {
                        for (const nrpersonalHtml of merrNumratPersonalHtml) {
                            $('#' + nrpersonalHtml.id).val($('#numripersonal').val())
                        }
                    }
                    break;
                case 'telefoni':
                    let merrTelefonatlHtml = document.getElementsByClassName('klientdhometelefoni');
                    if (merrTelefonatlHtml.length > 0) {
                        for (const telefoniHtml of merrTelefonatlHtml) {
                            $('#' + telefoniHtml.id).val($('#telefoniklientit').val())
                        }
                    }
                    break;
                case 'adresaelektronike':
                    let merEmaletlHtml = document.getElementsByClassName('klientdhomeemail');
                    if (merEmaletlHtml.length > 0) {
                        for (const emailHtml of merEmaletlHtml) {
                            $('#' + emailHtml.id).val($('#adresaelektronike').val())
                        }
                    }
                    break;
            }

        }

        // Mbushim dhomat me te dhenat e klientit kur e zgjedhim klientin nga modali i filtrimit.
        function vendosKlientinNeDhome(klienti) {

            let merrEmratHtml = document.getElementsByClassName('klientdhomeemer');
            if (merrEmratHtml.length > 0) {
                for (const emriHtml of merrEmratHtml) {
                    $('#' + emriHtml.id).val(klienti.emer);
                }
            }

            let merrMbiemratHtml = document.getElementsByClassName('klientdhomembiemer');
            if (merrMbiemratHtml.length > 0) {
                for (const mbiemriHtml of merrMbiemratHtml) {
                    $('#' + mbiemriHtml.id).val(klienti.mbiemer);
                }
            }

            let merrNumratPersonalHtml = document.getElementsByClassName('klientdhomenrpersonal');
            if (merrNumratPersonalHtml.length > 0) {
                for (const nrpersonalHtml of merrNumratPersonalHtml) {
                    $('#' + nrpersonalHtml.id).val(klienti.nipti);
                }
            }

            let merrTelefonatlHtml = document.getElementsByClassName('klientdhometelefoni');
            if (merrTelefonatlHtml.length > 0) {
                for (const telefoniHtml of merrTelefonatlHtml) {
                    $('#' + telefoniHtml.id).val(klienti.telefon);
                }
            }

            let merEmaletlHtml = document.getElementsByClassName('klientdhomeemail');
            if (merEmaletlHtml.length > 0) {
                for (const emailHtml of merEmaletlHtml) {
                    $('#' + emailHtml.id).val(klienti.email)
                }
            }
        }

        // Kur ndryshohen datat e rezervimit dhe nr i diteve te rezervimit.
        async function checkInCheckOut(index, tipi) {

            if (tipi == 'date') { // Kur ndryshimi vjen nga dy inputet e datave me id "checkin dhe checkout".
                let checkinDate = new Date($('#checkin-'+index).val());
                let checkoutDate = new Date($('#checkout-'+index).val());

                const diffTime = Math.abs(checkoutDate - checkinDate);
                const ditetERezervimit = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
                if (ditetERezervimit > 0) {
                    let cmimiIDhomes = $('#cmimiidhomes-'+index).val();
                    let vleraDhomes = (parseInt(ditetERezervimit) * parseFloat(cmimiIDhomes));
                    $('#numriditeve-'+index).val(ditetERezervimit);
                    $('#checkin-'+index).prop('max', new Date(new Date($('#checkout-'+index).val()).setDate(new Date($('#checkout-'+index).val()).getDate() - 1)).toISOString().split('T')[0]);
                    $('#checkout-'+index).prop('min', new Date(new Date($('#checkin-'+index).val()).setDate(new Date($('#checkin-'+index).val()).getDate() + 1)).toISOString().split('T')[0]);
                    if ($('#dhoma-zgjedhur-'+index).val()) {
                        await shumaTotaleEDhomave(index, vleraDhomes);
                    }
                }

            } else if(tipi == 'dite') { // Kur ndryshimi vjen nga inputi i nr te diteve me id "numriditeve".
                let ditetERezervimit = $('#numriditeve-'+index).val();
                if (ditetERezervimit && ditetERezervimit > 0) {
                    $('#checkout-'+index).val(new Date(new Date($('#checkin-'+index).val()).setDate(new Date($('#checkin-'+index).val()).getDate() + parseInt(ditetERezervimit))).toISOString().split('T')[0])
                    let cmimiIDhomes = $('#cmimiidhomes-'+index).val();
                    let vleraDhomes = (parseInt(ditetERezervimit) * parseFloat(cmimiIDhomes));
                    $('#checkin-'+index).attr('max', new Date(new Date($('#checkout-'+index).val()).setDate(new Date($('#checkout-'+index).val()).getDate() - 1)).toISOString().split('T')[0]);
                    $('#checkout-'+index).attr('min', new Date(new Date($('#checkin-'+index).val()).setDate(new Date($('#checkin-'+index).val()).getDate() + 1)).toISOString().split('T')[0]);
                    if ($('#dhoma-zgjedhur-'+index).val()) {
                        await shumaTotaleEDhomave(index, vleraDhomes);
                    }
                }
            }

            let checkinelemet = document.getElementsByClassName('checkin-class');
            let checkoutelemet = document.getElementsByClassName('checkout-class');
            let ditetERezervimitelemet = document.getElementsByClassName('nr-diteve-class');

            let checkinpermbledhje = "3000-01-01";
            let checkoutpermbledhje = "1000-12-19";
            let nrditevepermbledhje = 0;
            for (let index = 0; index < checkinelemet.length; index++) {
                if (checkinelemet[index].value < checkinpermbledhje) checkinpermbledhje = checkinelemet[index].value
                
                if (checkoutelemet[index].value > checkoutpermbledhje) checkoutpermbledhje = checkoutelemet[index].value

                if (ditetERezervimitelemet[index].value > nrditevepermbledhje) nrditevepermbledhje = ditetERezervimitelemet[index].value
            }
            
            $('#checkinpermbledhje').html(checkinpermbledhje);
            $('#checkoutpermbledhje').html(checkoutpermbledhje);
            $('#nrditevepermbledhje').html(nrditevepermbledhje);
        }

        // Kur ndryshojme cmimin e dhomes.
        async function merrCmimiEDhomes(index) {
            let cmimiIDhomes = $('#cmimiidhomes-'+index).val();
            if (cmimiIDhomes) {
                if ($('#dhoma-zgjedhur-'+index).val()) {
                    let ditetERezervimit = $('#numriditeve-'+index).val();
                    let vleraDhomes = (parseInt(ditetERezervimit) * parseFloat(cmimiIDhomes));
                    await shumaTotaleEDhomave(index, vleraDhomes);
                }
            }
        }

        // Kur klikojme butonat plus dhe minus per vlerat ekstra.
        async function shtoVlereExtra(vlera, tipi, index) {

            if ($('#dhoma-zgjedhur-'+index).val()) {
                let cmimiIDhomes = $('#cmimiidhomes-'+index).val();
                let ditetERezervimit = $('#numriditeve-'+index).val();
                let vleraDhomes = (parseInt(ditetERezervimit) * parseFloat(cmimiIDhomes));
                if (tipi == 'ekstraperterritur') {
                    let teRritur = $('#idekstraperterritur-'+index).val();
                    if (parseInt(teRritur) + parseInt(vlera) >= 0) {
                        $('#idekstraperterritur-'+index).val(parseInt(teRritur) + parseInt(vlera));
                        let ekstraPerTeRriturElemet = document.getElementsByClassName('extraperterritur');
                        let nrperterritur = 0;
                        for (const extraElement of ekstraPerTeRriturElemet) {
                            nrperterritur += parseInt(extraElement.value);
                        }
                        $('#experterriturpermbledhje').html(nrperterritur);
                        await shumaTotaleEDhomave(index, vleraDhomes);
                    }
                } else if(tipi == 'ekstraperterinje') {
                    let teRinje = $('#idekstraperterinje-'+index).val();
                    if (parseInt(teRinje) + parseInt(vlera) >= 0) {
                        $('#idekstraperterinje-'+index).val(parseInt(teRinje) + parseInt(vlera));
                        let ekstraPerTeRinjeElemet = document.getElementsByClassName('extraperterinje');
                        let nrperterinje = 0;
                        for (const extraElement of ekstraPerTeRinjeElemet) {
                            nrperterinje += parseInt(extraElement.value);
                        }
                        $('#ekstraperterinjepermbledhje').html(nrperterinje);
                        await shumaTotaleEDhomave(index, vleraDhomes);
                    }
                } else if(tipi == 'ekstraperfemije') {
                    let femije = $('#idekstraperfemije-'+index).val();
                    if (parseInt(femije) + parseInt(vlera) >= 0) {
                        $('#idekstraperfemije-'+index).val(parseInt(femije) + parseInt(vlera));
                        let ekstraPerFemijeElemet = document.getElementsByClassName('extraperfemije');
                        let nrperfemije = 0;
                        for (const extraElement of ekstraPerFemijeElemet) {
                            nrperfemije += parseInt(extraElement.value);
                        }
                        $('#experfemijepermbledhje').html(nrperfemije);
                        await shumaTotaleEDhomave(index, vleraDhomes);
                    }
                } else if(tipi == 'ekstraperfoshnja') {
                    let foshnja = $('#idekstraperfoshnja-'+index).val();
                    if (parseInt(foshnja) + parseInt(vlera) >= 0) {
                        $('#idekstraperfoshnja-'+index).val(parseInt(foshnja) + parseInt(vlera));
                        let ekstraPerFoshnjaElemet = document.getElementsByClassName('extraperfoshnja');
                        let nrperfoshnja = 0;
                        for (const extraElement of ekstraPerFoshnjaElemet) {
                            nrperfoshnja += parseInt(extraElement.value);
                        }
                        $('#experfoshnjapermbledhje').html(nrperfoshnja);
                        await shumaTotaleEDhomave(index, vleraDhomes);
                    }
                }
            }
        }

        // Kur vendosim vleren totale me dhe pa tvsh te dhomes.
        async function merrTotalinEDhomes(index, tipi) {
            if ($('#dhoma-zgjedhur-'+index).val()) {
                $('#idekstraperterritur-'+index).val(0);
                $('#idekstraperterinje-'+index).val(0);
                $('#idekstraperfemije-'+index).val(0);
                $('#idekstraperfoshnja-'+index).val(0);
                $('#zbritjadhomes-'+index).val(0.00);
                let ditetERezervimit = $('#numriditeve-'+index).val();
                let vleraTvsh = $('#vleratvsh-'+index).val();
                if (tipi == 'metvsh') {
                    let vleraDhomesMeTvsh = $('#vleradhomesmetvsh-'+index).val();
                    if(!vleraDhomesMeTvsh) vleraDhomesMeTvsh = 0;
                    $('#cmimiidhomes-'+index).val((parseFloat(vleraDhomesMeTvsh) / parseInt(ditetERezervimit)).toFixed(2));
                    $('#vleradhomespatvsh-'+index).val((vleraDhomesMeTvsh / (1 + (vleraTvsh / 100))).toFixed(2));
                } else if(tipi == 'patvsh') {
                    let vleraDhomesPaTvsh = $('#vleradhomespatvsh-'+index).val();
                    if(!vleraDhomesPaTvsh) vleraDhomesPaTvsh = 0;
                    let vleraDhomesMeTvsh = (vleraDhomesPaTvsh * (1 + (vleraTvsh / 100)));
                    $('#vleradhomesmetvsh-'+index).val(vleraDhomesMeTvsh.toFixed(2));
                    $('#cmimiidhomes-'+index).val((parseFloat(vleraDhomesMeTvsh) / parseInt(ditetERezervimit)).toFixed(2));
                }
            }
            await vendosTotaletPermbledhje();
        }

        // Kur klikojme zbritjen e dhomes.
        async function merrZbritjenEDhomes(index) {
            if ($('#dhoma-zgjedhur-'+index).val()) {
                let cmimiIDhomes = $('#cmimiidhomes-'+index).val();
                let ditetERezervimit = $('#numriditeve-'+index).val();
                let vleraDhomes = (parseInt(ditetERezervimit) * parseFloat(cmimiIDhomes));
                await shumaTotaleEDhomave(index, vleraDhomes);
            }
        }

        // Vendos shumen totale te dhomes.
        async function shumaTotaleEDhomave(index, vleraDhomes) {
            let monedhaDhomesId = $('#monedhadhomes-'+index).val();
            let monedhaKategorisId = $('#monedhakategoris-'+index).val();
            let teRritur = $('#idekstraperterritur-'+index).val();
            let vleraPerTeRritur = $('#vleraextraperterritur-'+index).val();
            let teRinje = $('#idekstraperterinje-'+index).val();
            let vleraPerTeRinje = $('#vleraextraperterinje-'+index).val();
            let femije = $('#idekstraperfemije-'+index).val();
            let vleraPerFemije = $('#vleraextrapertefemije-'+index).val();
            let foshnja = $('#idekstraperfoshnja-'+index).val();
            let vleraPerFoshnja = $('#vleraextrapertefoshnja-'+index).val();
            let merrMonedhenEKategorise = monedhat.find(monedha => {return monedha.id == monedhaKategorisId});
            let merrMonedhenEDhomes = monedhat.find(monedha => {return monedha.id == monedhaDhomesId});
            let shumaPerTeRritur = (parseFloat(vleraPerTeRritur) * parseFloat(teRritur) * parseFloat(merrMonedhenEKategorise.kursi_kembimit)) / parseFloat(merrMonedhenEDhomes.kursi_kembimit);
            let shumaPerTeRinje = (parseFloat(vleraPerTeRinje) * parseFloat(teRinje) * parseFloat(merrMonedhenEKategorise.kursi_kembimit)) / parseFloat(merrMonedhenEDhomes.kursi_kembimit);
            let shumaPerFemije = (parseFloat(vleraPerFemije) * parseFloat(femije) * parseFloat(merrMonedhenEKategorise.kursi_kembimit)) / parseFloat(merrMonedhenEDhomes.kursi_kembimit);
            let shumaPerFoshnja = (parseFloat(vleraPerFoshnja) * parseFloat(foshnja) * parseFloat(merrMonedhenEKategorise.kursi_kembimit)) / parseFloat(merrMonedhenEDhomes.kursi_kembimit);
            let zbritjaDhomes = $('#zbritjadhomes-'+index).val();
            if (!zbritjaDhomes) zbritjaDhomes = 0;
            let shumaTotaleEDhomes = parseFloat(vleraDhomes) + parseFloat(shumaPerTeRritur) + parseFloat(shumaPerTeRinje) + parseFloat(shumaPerFemije) + parseFloat(shumaPerFoshnja) - parseFloat(zbritjaDhomes);
            let vleraTvsh = $('#vleratvsh-'+index).val();

            $('#vleradhomespatvsh-'+index).val((shumaTotaleEDhomes / (1 + (vleraTvsh / 100))).toFixed(2));
            $('#vleradhomesmetvsh-'+index).val(shumaTotaleEDhomes.toFixed(2));
            $('#totalidhomespermbledhja-'+index).html(formatPrice(shumaTotaleEDhomes) +" "+merrMonedhenEDhomes.kodi);

            await vendosTotaletPermbledhje();
        }

        // Hapim modalin per te zgjedhur nje dhome tjeter.
        function zgjithDhomenModal(index) {
            $('#indeksiperzgjedhjenedhomes').val(index);
            $('#zgjidhdhomenmmodal').modal('show');
        }

        // Anullon perzgjedhjen e dhomes.
        function anulloZgjedhjenEDhomes() {
            $('#zgjidhdhomenmmodal').modal('hide');
        }

        // Kur zgjedhim nje dhome nga modali i filtrimit te dhomave.
        async function vendosDhomenEZgjedhur(index, dhoma) {

            let monedhaDhomesSeShtuar = monedhat.find(monedha => {return monedha.id == dhoma.id_monedha});
            $('#egjithedhomahtml-'+index).css('border-left-color', dhoma.ngjyra);
            $('#dhoma-zgjedhur-'+index).val(dhoma.id);
            $('#vleratvsh-'+index).val(dhoma.tvsh);
            $('#emridhomestext-'+index).html(dhoma.dhoma + ' - ');
            $('#emrikategoristext-'+index).html(dhoma.kategoria);
            $('#cmimiidhomes-'+index).val(dhoma.cmimi);
            $('#monedhadhomes-'+index).val(dhoma.id_monedha);
            $('#kursikembimitdhome-'+index).val(monedhaDhomesSeShtuar ? monedhaDhomesSeShtuar.kursi_kembimit : 1);
            $('#mnedhaecmimittedhomes-'+index).html(dhoma.kodi);
            $('#monedhakategoris-'+index).val(dhoma.monedha_kategoris);
            $('#vleraextraperterritur-'+index).val(dhoma.ekstra_te_rritur);
            $('#vleraextraperterinje-'+index).val(dhoma.ekstra_te_rinje);
            $('#vleraextrapertefemije-'+index).val(dhoma.ekstra_femije);
            $('#vleraextrapertefoshnja-'+index).val(dhoma.ekstra_foshnja);
            $('#monedhazbritjadhomes-'+index).html(dhoma.kodi);
            $('#monedhavleressedhomespatvsh-'+index).html(dhoma.kodi);
            $('#monedhavleressedhomesmetvsh-'+index).html(dhoma.kodi);
            let ditetERezervimit = $('#numriditeve-'+index).val();
            let vleraDhomes = (parseInt(ditetERezervimit) * parseFloat(dhoma.cmimi));
            await shumaTotaleEDhomave(index, vleraDhomes);
            // Ndryshohen vlerat e dhomes tek permbledhja.
            $('#egjithedhomahtmlpermbledhje-'+index).css('border-left-color', dhoma.ngjyra);
            $('#emridhomestextpermbledhje-'+index).html(dhoma.dhoma + ' - ');
            $('#emrikategoristextpermbledhje-'+index).html(dhoma.kategoria);
            $('#zgjidhdhomenmmodal').modal('hide');
        }

        // Shtojme nje dhome te re ne rezervim.
        function shtoDhomeRezervimit() {
            let indeksiIDhomave = $('#indeksidhomave').val();

            // Marrim vaktet.
            let vaktetOptions = "";
            for (let index = 0; index < vaktet.length; index++) {
                if (index != 0) {
                    vaktetOptions += `<option value="${vaktet[index].id}">${vaktet[index].vakti}</option>`;
                } else {
                    vaktetOptions += `<option value="${vaktet[index].id}" selected>${vaktet[index].vakti}</option>`;
                }
            }

            let checkinelemet = document.getElementsByClassName('checkin-class');
            let checkoutelemet = document.getElementsByClassName('checkout-class');
            let ditetERezervimitelemet = document.getElementsByClassName('nr-diteve-class');

            let checkin = checkinelemet.length > 0 ? checkinelemet[checkinelemet.length - 1].value : moment().format('YYYY-MM-DD');
            let checkout = checkoutelemet.length > 0 ?  checkoutelemet[checkoutelemet.length - 1].value : moment(new Date().setDate(new Date().getDate() + 1)).format('YYYY-MM-DD');
            let ditetERezervimit = ditetERezervimitelemet.length > 0 ?   ditetERezervimitelemet[ditetERezervimitelemet.length - 1].value : 1;

            let merrDhomenHtml =
            `
                <div class="bd-callout bg-white mt-0" id="egjithedhomahtml-${indeksiIDhomave}" style="border-left-color: white">
                    <div class="row">
                        {{-- Emri i dhomes, kategoris, dhe butoni per nderrimin e saj --}}
                        <div class="col-md-12">
                            <input type="hidden" name="id_dhoma[]" id="dhoma-zgjedhur-${indeksiIDhomave}">
                            <input type="hidden" id="vleratvsh-${indeksiIDhomave}" value="">
                            <input type="hidden" name="id_rezervimi_dhome[]" id="idrezervimidhome-${indeksiIDhomave}" value="">
                            <h5 class="d-inline" id="emridhomestext-${indeksiIDhomave}"> </h5><b class="kategoria-dhomes-text d-inline" id="emrikategoristext-${indeksiIDhomave}"></b>
                            <button type="button" class="btn btn-outline-danger btn-sm float-right ml-1" onClick="hiqDhomenNgaRezervimi(${indeksiIDhomave})"><i class="fas fa-minus-circle"></i></button>
                            <button type="button" class="btn btn-outline-warning btn-sm float-right" onclick="zgjithDhomenModal(${indeksiIDhomave})">{{ __('perkthime.ndryshodhomen')}}</button>
                        </div>
                    </div>
                    <hr class="mt-n1">
                    {{-- Check in dhe check out. --}}
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-5 col-xl-5">
                            <div class="form-group">
                                <label for="checkin-${indeksiIDhomave}">{{ __('perkthime.checkinlabel') }}</label>
                                <input id="checkin-${indeksiIDhomave}" type="date" value="${new Date(checkin).toISOString().split('T')[0]}" max="${new Date(checkin).toISOString().split('T')[0]}" name="checkin[]" onchange="checkInCheckOut(${indeksiIDhomave}, 'date')" class="form-control checkin-class" required>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-9 col-md-9 col-lg-5 col-xl-5">
                            <div class="form-group">
                                <label for="checkout-${indeksiIDhomave}">{{ __('perkthime.checkoutlabel') }}</label>
                                <input id="checkout-${indeksiIDhomave}" type="date" value="${new Date(checkout).toISOString().split('T')[0]}" min="${new Date(checkout).toISOString().split('T')[0]}" name="checkout[]" onchange="checkInCheckOut(${indeksiIDhomave}, 'date')" class="form-control checkout-class" required>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-3 col-md-3 col-lg-2 col-xl-2">
                            <div class="form-group">
                                <label for="checkout-${indeksiIDhomave}">{{ __('perkthime.nrditeve') }}</label>
                                <input id="numriditeve-${indeksiIDhomave}" type="number" value="${ditetERezervimit}" onClick="this.select();" oninput="checkInCheckOut(${indeksiIDhomave}, 'dite')" class="form-control nr-diteve-class"  name="netet[]" min="1" required>
                            </div>
                        </div>
                    </div>
                    {{-- Cmimi i dhomes dhe vaktet. --}}
                    <div class="row mt-n3">
                        {{-- Cmimi --}}
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                            <div class="form-group">
                                <label for="cmimiidhomes-${indeksiIDhomave}">{{ __('perkthime.cmimiidhomesmodal') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" id="mnedhaecmimittedhomes-${indeksiIDhomave}">

                                        </div>
                                    </div>
                                    <input type="hidden" id="kursikembimitdhome-${indeksiIDhomave}" name="kursi_kembimit_dhome[]" value="">
                                    <input type="hidden" class="menedhaedhomes" id="monedhadhomes-${indeksiIDhomave}" value="">
                                    <input id="cmimiidhomes-${indeksiIDhomave}" onClick="this.select();" oninput="merrCmimiEDhomes(${indeksiIDhomave})" step="0.00000001" class="form-control" name="cmimi_dhomes[]" aria-describedby="mnedhaecmimittedhomes-${indeksiIDhomave}" required>
                                </div>
                            </div>
                        </div>
                        {{-- Vaktet. --}}
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-6">
                            <div class="form-group">
                                <label for="vakteterezervimit-${indeksiIDhomave}">{{ __('perkthime.vakteterezervimit') }}</label>
                                <select name="id_vakti[]" id="vakteterezervimit-${indeksiIDhomave}" class="form-control" value="{{ old('id_vakti') }}">                                              
                                    ${vaktetOptions}
                                </select>
                            </div>
                        </div>
                    </div>
                    {{-- Vlerat extra. --}}
                    <div class="row">
                        <input type="hidden" id="monedhakategoris-${indeksiIDhomave}" value="">
                        {{-- Extra per te rritur --}}
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                            <div class="form-group">
                                <label for="idekstraperterritur-${indeksiIDhomave}">{{ __('perkthime.experterritur') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusterritur-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperterritur', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-minus fa-sm"></i>
                                        </div>
                                    </div>
                                    <input type="hidden" id="vleraextraperterritur-${indeksiIDhomave}" value="">
                                    <input id="idekstraperterritur-${indeksiIDhomave}" class="form-control form-control-sm extraperterritur" name="ekstra_te_rritur[]" value="0" style="text-align:center;" aria-describedby="butoniminusterritur-${indeksiIDhomave}" required readonly>
                                    <div class="input-group-append">
                                        <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusterritur-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperterritur', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-plus fa-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Exstra per te rinje. --}}
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                            <div class="form-group">
                                <label for="idekstraperterinje-${indeksiIDhomave}">{{ __('perkthime.ekstraperterinje') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusterinje-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperterinje', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-minus fa-sm"></i>
                                        </div>
                                    </div>
                                    <input type="hidden" id="vleraextraperterinje-${indeksiIDhomave}" value="">
                                    <input id="idekstraperterinje-${indeksiIDhomave}" class="form-control form-control-sm extraperterinje" name="ekstra_te_rinje[]" value="0" style="text-align:center;" aria-describedby="butoniminusterinje-${indeksiIDhomave}" required readonly>
                                    <div class="input-group-append">
                                        <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusterinje-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperterinje', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-plus fa-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Extra per femije. --}}
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                            <div class="form-group">
                                <label for="idekstraperfemije-${indeksiIDhomave}">{{ __('perkthime.experfemije') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusfemije-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperfemije', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-minus fa-sm"></i>
                                        </div>
                                    </div>
                                    <input type="hidden" id="vleraextrapertefemije-${indeksiIDhomave}" value="">
                                    <input id="idekstraperfemije-${indeksiIDhomave}" class="form-control form-control-sm extraperfemije" name="ekstra_femije[]" value="0" style="text-align:center;" aria-describedby="butoniminusfemije-${indeksiIDhomave}" required readonly>
                                    <div class="input-group-append">
                                        <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusfemije-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperfemije', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-plus fa-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Extra per foshnja. --}}
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xl-3">
                            <div class="form-group">
                                <label for="idekstraperfoshnja-${indeksiIDhomave}">{{ __('perkthime.experfoshnja') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text input-group-text-sm ekstra-buton" id="butoniminusfoshnja-${indeksiIDhomave}" onclick="shtoVlereExtra(-1, 'ekstraperfoshnja', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-minus fa-sm"></i>
                                        </div>
                                    </div>
                                    <input type="hidden" id="vleraextrapertefoshnja-${indeksiIDhomave}" value="">
                                    <input id="idekstraperfoshnja-${indeksiIDhomave}" class="form-control form-control-sm extraperfoshnja" name="ekstra_foshnja[]" value="0" style="text-align:center;" aria-describedby="butoniminusfoshnja-${indeksiIDhomave}" required readonly>
                                    <div class="input-group-append">
                                        <span class="input-group-text input-group-text-sm ekstra-buton" id="butoniplusfoshnja-${indeksiIDhomave}" onclick="shtoVlereExtra(1, 'ekstraperfoshnja', ${indeksiIDhomave})" style="cursor: pointer;">
                                            <i class="fa fa-plus fa-sm"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- vlerat totale bashke me zbritjen. --}}
                    <div class="row mt-n3">
                        {{--Zbritja --}}
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-4">
                            <div class="form-group">
                                <label for="zbritjadhomes-${indeksiIDhomave}">{{ __('perkthime.zbritjadhomes') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" id="monedhazbritjadhomes-${indeksiIDhomave}">

                                        </div>
                                    </div>
                                    <input id="zbritjadhomes-${indeksiIDhomave}" onClick="this.select();" oninput="merrZbritjenEDhomes(${indeksiIDhomave})" value="0.00" step="0.00000001" class="form-control zbritjadhomes" name="vlera_zbritjes[]" aria-describedby="monedhazbritjadhomes-${indeksiIDhomave}" required>
                                </div>
                            </div>
                        </div>
                        {{-- vlera pa tvsh --}}
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-6 col-xl-4">
                            <div class="form-group">
                                <label for="vleradhomespatvsh-${indeksiIDhomave}">{{ __('perkthime.vlerapatvsh') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" id="monedhavleressedhomespatvsh-${indeksiIDhomave}">

                                        </div>
                                    </div>
                                    <input id="vleradhomespatvsh-${indeksiIDhomave}" onClick="this.select();" oninput="merrTotalinEDhomes(${indeksiIDhomave}, 'patvsh')" value="" step="0.00000001" class="form-control vlerapatvshedhomes" name="vlera_pa_tvsh[]" aria-describedby="monedhavleressedhomespatvsh-${indeksiIDhomave}" required>
                                </div>
                            </div>
                        </div>
                        {{-- Vlera me tvsh. --}}
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-4">
                            <div class="form-group">
                                <label for="vleradhomesmetvsh-${indeksiIDhomave}">{{ __('perkthime.vlerametvsh') }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" id="monedhavleressedhomesmetvsh-${indeksiIDhomave}">

                                        </div>
                                    </div>
                                    <input id="vleradhomesmetvsh-${indeksiIDhomave}" onClick="this.select();" oninput="merrTotalinEDhomes(${indeksiIDhomave}, 'metvsh')" value="" step="0.00000001" class="form-control vlerametvshedhomes" name="vlera_me_tvsh[]" aria-describedby="monedhavleressedhomesmetvsh-${indeksiIDhomave}" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="mt-n3">
                    {{-- Te dhenat e klientit --}}
                    <div class="row collapse" id="collapsetedhenateklientitnedhome-${indeksiIDhomave}">
                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                            <div class="form-group">
                                <label for="emriklientitdhome-${indeksiIDhomave}">{{ __('perkthime.emeriedit') }}</label>
                                <input id="emriklientitdhome-${indeksiIDhomave}" type="text" value="${$('#emriklientit').val()}" class="form-control form-control-sm klientdhomeemer" placeholder="{{ __('perkthime.emeropplc') }}" name="emri_klientit_dhome[]">
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                            <div class="form-group">
                                <label for="mbiemriklientitdhome-${indeksiIDhomave}">{{ __('perkthime.mbiemeredit') }}</label>
                                <input id="mbiemriklientitdhome-${indeksiIDhomave}" type="text" value="${$('#mbiemriklientit').val()}" class="form-control form-control-sm klientdhomembiemer" placeholder="{{ __('perkthime.mbiemropplc') }}" name="mbiemri_klientit_dhome[]">
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                            <div class="form-group">
                                <label for="numripersonalklientdhome-${indeksiIDhomave}">{{ __('perkthime.numripersonal') }}</label>
                                <input id="numripersonalklientdhome-${indeksiIDhomave}" type="text" value="${$('#numripersonal').val()}" class="form-control form-control-sm klientdhomenrpersonal" placeholder="{{ __('perkthime.vendosnumripersonal') }}" name="nr_personal_klient_dhome[]">
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                            <div class="form-group">
                                <label for="telefoniklientitdhome-${indeksiIDhomave}">{{ __('perkthime.telefoniklientit') }}</label>
                                <input id="telefoniklientitdhome-${indeksiIDhomave}" type="text" value="${$('#telefoniklientit').val()}" class="form-control form-control-sm klientdhometelefoni" placeholder="{{ __('perkthime.vendostelefoniklientit') }}" name="telefon_klient_dhome[]">
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                            <div class="form-group">
                                <label for="adresaelektronikeklientdhome-${indeksiIDhomave}">{{ __('perkthime.emailprd') }}</label>
                                <input id="adresaelektronikeklientdhome-${indeksiIDhomave}" type="text" value="${$('#adresaelektronike').val()}" class="form-control form-control-sm klientdhomeemail" placeholder="{{ __('perkthime.vendosemailprd') }}" name="email_klient_dhome[]">
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-n3">
                            <div class="form-group">
                                <label for="datalindjesklientdhome-${indeksiIDhomave}">{{ __('perkthime.datalindjesklientdhome') }}</label>
                                <input id="datalindjesklientdhome-${indeksiIDhomave}" type="date" class="form-control form-control-sm" pattern="\d{4}-\d{2}-\d{2}" placeholder="{{ __('perkthime.vendosdatenelindjes') }}" name="data_lindjes_klient_dhome[]">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-n3">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 text-center">
                            <i id="iconahapmbylldhoma-${indeksiIDhomave}" data-toggle="collapse" data-target="#collapsetedhenateklientitnedhome-${indeksiIDhomave}" aria-expanded="false" aria-controls="collapsetedhenateklientitnedhome-${indeksiIDhomave}" class="fa fa-chevron-down" aria-hidden="true"></i>
                        </div>
                    </div>
                </div>
            `;

            // Shtojme dhomen tek seksioni i permbledhjes.
            let dhomatHtmlPermbledhja = 
            `<div class="bd-callout bg-white" id="egjithedhomahtmlpermbledhje-${indeksiIDhomave}" style="border-left-color: white">
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="d-inline" id="emridhomestextpermbledhje-${indeksiIDhomave}"> - </h5><b class="kategoria-dhomes-text d-inline" id="emrikategoristextpermbledhje-${indeksiIDhomave}"></b>
                        <h6 class="float-right mt-1" id="totalidhomespermbledhja-${indeksiIDhomave}">0.00</h6>
                    </div>
                </div>
            </div>`;

            $('#shtodhomebuton').before(merrDhomenHtml);

            let checkinpermbledhje = "3000-01-01";
            let checkoutpermbledhje = "1000-12-19";
            let nrditevepermbledhje = 0;
            for (let index = 0; index < checkinelemet.length; index++) {
                if (checkinelemet[index].value < checkinpermbledhje) checkinpermbledhje = checkinelemet[index].value
                
                if (checkoutelemet[index].value > checkoutpermbledhje) checkoutpermbledhje = checkoutelemet[index].value

                if (ditetERezervimitelemet[index].value > nrditevepermbledhje) nrditevepermbledhje = ditetERezervimitelemet[index].value
            }
            
            $('#checkinpermbledhje').html(checkinpermbledhje);
            $('#checkoutpermbledhje').html(checkoutpermbledhje);
            $('#nrditevepermbledhje').html(nrditevepermbledhje);
            $('#hrpasdhomespermbledhje').before(dhomatHtmlPermbledhja);
            $('#indeksidhomave').val(++indeksiIDhomave);
        }

        // Heqim nje dhome nga rezervimi.
        async function hiqDhomenNgaRezervimi(index) {
            $('#egjithedhomahtml-'+index).remove();
            $('#egjithedhomahtmlpermbledhje-'+index).remove();
            await vendosTotaletPermbledhje();
        }

        // Kur ndryshojme monedhen e rezervimit.
        async function ndryshoMonedhenRezervimit() {
            localStorage.setItem("monedhazgjedhur", $('#idmonedharezervimit').val());
            let monedhaRezervimit = monedhat.find(monedha => {return monedha.id == $('#idmonedharezervimit').val()});
            if (monedhaRezervimit) {
                $('.monedha-rezervimit').html(monedhaRezervimit.kodi);
                if (monedhaRezervimit.kodi == 'ALL') {
                    $('#kursi_kembimit_rezervimit').prop('readonly', true);
                } else {
                    $('#kursi_kembimit_rezervimit').prop('readonly', false);
                }
                $('#kursi_kembimit_rezervimit').val(monedhaRezervimit.kursi_kembimit);
                await vendosTotaletPermbledhje();
            }
        }

        // Kur ndryshojme kursin e kembimit te rezervimit.
        async function merrKursinEKembimitRezervimit() {
            await vendosTotaletPermbledhje();
        }

        // Llogarisim dhe vendosim vlerat totale tek seksioni i permbledhjes.
        async function vendosTotaletPermbledhje() {
            let monedhatEDhomaveElement = document.getElementsByClassName('menedhaedhomes');
            let zbritjaEDhomaveElement = document.getElementsByClassName('zbritjadhomes');
            let vleraPaTvshEDhomaveElement = document.getElementsByClassName('vlerapatvshedhomes');
            let vleraMeTvshEDhomaveElement = document.getElementsByClassName('vlerametvshedhomes');
            let zbritjaEDhomave = 0;
            let vleraPaTvshEDhomave = 0;
            let vleraMeTvshEDhomave = 0;

            for (let index = 0; index < monedhatEDhomaveElement.length; index++) {
                let monedhaDhomes = monedhat.find(monedha => {return monedha.id == monedhatEDhomaveElement[index].value});
                if (monedhaDhomes) {
                    zbritjaEDhomave += parseFloat(zbritjaEDhomaveElement[index].value ? zbritjaEDhomaveElement[index].value : 0) * parseFloat(monedhaDhomes.kursi_kembimit) /  parseFloat($('#kursi_kembimit_rezervimit').val());
                    vleraPaTvshEDhomave += parseFloat(vleraPaTvshEDhomaveElement[index].value ? vleraPaTvshEDhomaveElement[index].value : 0) * parseFloat(monedhaDhomes.kursi_kembimit) /  parseFloat($('#kursi_kembimit_rezervimit').val());
                    vleraMeTvshEDhomave += parseFloat(vleraMeTvshEDhomaveElement[index].value ? vleraMeTvshEDhomaveElement[index].value : 0) * parseFloat(monedhaDhomes.kursi_kembimit) /  parseFloat($('#kursi_kembimit_rezervimit').val());
                }
            }

            $('#totalizbritjestext').html(formatPrice(zbritjaEDhomave));
            $('#totalitvshtext').html(formatPrice(vleraMeTvshEDhomave - vleraPaTvshEDhomave));
            $('#totalipatvshtext').html(formatPrice(vleraPaTvshEDhomave));
            $('#totalimetvshtext').html(formatPrice(vleraMeTvshEDhomave));
            $('#totalizbritjes').val(zbritjaEDhomave);
            $('#totalipatvsh').val(vleraPaTvshEDhomave);
            $('#totalitvsh').val(vleraMeTvshEDhomave - vleraPaTvshEDhomave);
            $('#totalimetvsh').val(vleraMeTvshEDhomave);
        }

        var lut = [];
        for (var i = 0; i < 256; i++) { 
            lut[i] = (i < 16 ? '0' : '') + (i).toString(16); 
        }
        function generateUUID() {
            var d0 = Math.random() * 0xffffffff | 0;
            var d1 = Math.random() * 0xffffffff | 0;
            var d2 = Math.random() * 0xffffffff | 0;
            var d3 = Math.random() * 0xffffffff | 0;
            return lut[d0 & 0xff] + lut[d0 >> 8 & 0xff] + lut[d0 >> 16 & 0xff] + lut[d0 >> 24 & 0xff] + '-' +
                lut[d1 & 0xff] + lut[d1 >> 8 & 0xff] + '-' + lut[d1 >> 16 & 0x0f | 0x40] + lut[d1 >> 24 & 0xff] + '-' +
                lut[d2 & 0x3f | 0x80] + lut[d2 >> 8 & 0xff] + '-' + lut[d2 >> 16 & 0xff] + lut[d2 >> 24 & 0xff] +
                lut[d3 & 0xff] + lut[d3 >> 8 & 0xff] + lut[d3 >> 16 & 0xff] + lut[d3 >> 24 & 0xff];
        }

        // Mbyll modalin per te listuar klientet dhe per te zgjedhur nje per rezervim..
        function anulloFiltriminEKlientit() {
            $('#zgjidhklientmmodal').modal('hide');
        }

        // Mbyll modalin qe hap rezervimin.
        function mbyllShikiminERezervimitModal() {
            $('#shikorezerviminmodal').modal('hide');
        }

        // Rikthen ngjyren e rezervimit.
        function merrNgjyerenERezervimit(statusi) {
            let ngjyraRezervimit = '';
            if (statusi == 'konfirmuar') ngjyraRezervimit = '#4ca64c';
            else if(statusi == 'nedhome') ngjyraRezervimit = '#fba69c';
            else if(statusi == 'delngadhoma')  ngjyraRezervimit = '#79c8df';
            else if(statusi == 'nepritje')  ngjyraRezervimit = '#f9e374';
            else if(statusi == 'listeezeze') ngjyraRezervimit = '#262623';
            else if(statusi == 'larguarpapaguar') ngjyraRezervimit = '#df9a05';
            else if(statusi == 'anulluar') ngjyraRezervimit = 'red';

            return ngjyraRezervimit;
        }

        // Rikthen statusin e rezervimit.
        function merrStatusinERezervimit(statusi) {
            let statusiRezervimit = '';
            if (statusi == 'konfirmuar') statusiRezervimit = "{{__('perkthime.konfirmuarstatusrezervim')}}";
            else if(statusi == 'nedhome') statusiRezervimit = "{{__('perkthime.nedhomestatusrezervim')}}";
            else if(statusi == 'delngadhoma') statusiRezervimit = "{{__('perkthime.delngadhomastatusrezervim')}}";
            else if(statusi == 'nepritje') statusiRezervimit = "{{__('perkthime.nepritjestatusrezervim')}}";
            else if(statusi == 'listeezeze') statusiRezervimit = "{{__('perkthime.listeezezestatusrezervim')}}";
            else if(statusi == 'larguarpapaguar') statusiRezervimit = "{{__('perkthime.larguarpapaguarstatusrezervim')}}";
            else if(statusi == 'anulluar') statusiRezervimit = "{{__('perkthime.anulluarstatusrezervim')}}";
            return statusiRezervimit;
        }

        // Konfirmon nje rezervim.
        function konfirmoRezervimin(idRezervimDhome, numriDhomave, idRezervimi) {

            if (numriDhomave == 1) {
                swal({
                    title: "{{ __('perkthime.konfirmorezervimin') }}",
                    text: "{{ __('perkthime.deshirontakonfikere') }}",
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((ndryshoje) => {
                    if (ndryshoje){
                        localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#konfirmosattusinerezervimitform').submit();
                    }
                });
                $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                $('.swal-button--confirm').html("{{ __('perkthime.pokonfirmojebtn') }}");
            } else {
                swal({
                    title: "{{ __('perkthime.konfirmorezervimin') }}",
                    text: "{{ __('perkthime.deshirontakonfikere') }}",
                    icon: 'warning',
                    buttons: {
                        confirm: {
                            text: "{{ __('perkthime.vetemdhomen') }}",
                            value: "vetemdhomen"
                        },
                        catch: {
                            text: "{{ __('perkthime.tegjithadhomat') }}",
                            value: "tegjithadhomat"
                        },
                        cancel: "{{ __('perkthime.anullokonfirmimin') }}"
                    },
                    dangerMode: false
                }).then((value) => {
                    localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                    if (value == 'vetemdhomen') {
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#konfirmosattusinerezervimitform').submit();
                    } else if (value == 'tegjithadhomat') {
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#konfirmosattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("tegjithadhomat"));   
                        $('#konfirmosattusinerezervimitform').submit();
                    }
                });
            }
        }

        // Checkin nje rezervim.
        function checkinRezervimin(idRezervimDhome, numriDhomave, idRezervimi) {

            if (numriDhomave == 1) {
                swal({
                    title: "{{ __('perkthime.futeninedhome') }}",
                    text: "{{ __('perkthime.deshirontavendnedhome') }}",
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((ndryshoje) => {
                    if (ndryshoje){
                        localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#checkinsattusinerezervimitform').submit();
                    }
                });
                $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                $('.swal-button--confirm').html("{{ __('perkthime.povendose') }}");
            } else {
                swal({
                    title: "{{ __('perkthime.futeninedhome') }}",
                    text: "{{ __('perkthime.deshirontavendnedhome') }}",
                    icon: 'warning',
                    buttons: {
                        confirm: {
                            text: "{{ __('perkthime.vetemdhomen') }}",
                            value: "vetemdhomen"
                        },
                        catch: {
                            text: "{{ __('perkthime.tegjithadhomat') }}",
                            value: "tegjithadhomat"
                        },
                        cancel: "{{ __('perkthime.anullokonfirmimin') }}"
                    },
                    dangerMode: false
                }).then((value) => {
                    localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                    if (value == 'vetemdhomen') {
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#checkinsattusinerezervimitform').submit();
                    } else if (value == 'tegjithadhomat') {
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#checkinsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("tegjithadhomat"));   
                        $('#checkinsattusinerezervimitform').submit();
                    }
                });
            }
        }

        // Anullo nje rezervim.
        function anulloRezervimin(idRezervimDhome, numriDhomave, idRezervimi) {

            if (numriDhomave == 1) {
                swal({
                    title: "{{ __('perkthime.anullorezervimin') }}",
                    text: "{{ __('perkthime.deshirontaanullokerezer') }}",
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((ndryshoje) => {
                    if (ndryshoje){
                        localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#anullorezervimitform').submit();
                    }
                });
                $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                $('.swal-button--confirm').html("{{ __('perkthime.poanulloje') }}");
            } else {
                swal({
                    title: "{{ __('perkthime.anullorezervimin') }}",
                    text: "{{ __('perkthime.deshirontaanullokerezer') }}",
                    icon: 'warning',
                    buttons: {
                        confirm: {
                            text: "{{ __('perkthime.vetemdhomen') }}",
                            value: "vetemdhomen"
                        },
                        catch: {
                            text: "{{ __('perkthime.tegjithadhomat') }}",
                            value: "tegjithadhomat"
                        },
                        cancel: "{{ __('perkthime.anullokonfirmimin') }}"
                    },
                    dangerMode: false
                }).then((value) => {
                    localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                    if (value == 'vetemdhomen') {
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#anullorezervimitform').submit();
                    } else if (value == 'tegjithadhomat') {
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#anullorezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("tegjithadhomat"));   
                        $('#anullorezervimitform').submit();
                    }
                });
            }
        }

        // Larguar pa paguar status rezervimi.
        function larguarPaPaguarStatusRezervimi(idRezervimDhome, numriDhomave, idRezervimi) {

            if (numriDhomave == 1) {
                swal({
                    title: "{{ __('perkthime.larguarpapaguarstatusrezervim') }}",
                    text: "{{ __('perkthime.deshirontatakalonestatuikurpapaguar') }}",
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((ndryshoje) => {
                    if (ndryshoje){
                        localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#ikurpapaguarrezervimitform').submit();
                    }
                });
                $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                $('.swal-button--confirm').html("{{ __('perkthime.pokaloje') }}");
            } else {
                swal({
                    title: "{{ __('perkthime.larguarpapaguarstatusrezervim') }}",
                    text: "{{ __('perkthime.deshirontatakalonestatuikurpapaguar') }}",
                    icon: 'warning',
                    buttons: {
                        confirm: {
                            text: "{{ __('perkthime.vetemdhomen') }}",
                            value: "vetemdhomen"
                        },
                        catch: {
                            text: "{{ __('perkthime.tegjithadhomat') }}",
                            value: "tegjithadhomat"
                        },
                        cancel: "{{ __('perkthime.anullokonfirmimin') }}"
                    },
                    dangerMode: false
                }).then((value) => {
                    localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                    if (value == 'vetemdhomen') {
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#ikurpapaguarrezervimitform').submit();
                    } else if (value == 'tegjithadhomat') {
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#ikurpapaguarrezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("tegjithadhomat"));   
                        $('#ikurpapaguarrezervimitform').submit();
                    }
                });
            }
        }

        // Kalon ne pritje statusin rezervimi.
        function nePritjeRezervimin(idRezervimDhome, numriDhomave, idRezervimi) {

            if (numriDhomave == 1) {
                swal({
                    title: "{{ __('perkthime.nepritjestatusrezervim') }}",
                    text: "{{ __('perkthime.deshirontatakalonestatunepritje') }}",
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((ndryshoje) => {
                    if (ndryshoje){
                        localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#nepritjerezervimitform').submit();
                    }
                });
                $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                $('.swal-button--confirm').html("{{ __('perkthime.pokaloje') }}");
            } else {
                swal({
                    title: "{{ __('perkthime.larguarpapaguarstatusrezervim') }}",
                    text: "{{ __('perkthime.deshirontatakalonestatuikurpapaguar') }}",
                    icon: 'warning',
                    buttons: {
                        confirm: {
                            text: "{{ __('perkthime.vetemdhomen') }}",
                            value: "vetemdhomen"
                        },
                        catch: {
                            text: "{{ __('perkthime.tegjithadhomat') }}",
                            value: "tegjithadhomat"
                        },
                        cancel: "{{ __('perkthime.anullokonfirmimin') }}"
                    },
                    dangerMode: false
                }).then((value) => {
                    localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                    if (value == 'vetemdhomen') {
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#nepritjerezervimitform').submit();
                    } else if (value == 'tegjithadhomat') {
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#nepritjerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("tegjithadhomat"));   
                        $('#nepritjerezervimitform').submit();
                    }
                });
            }
        }
        
        // Checkout nje rezervim.
        function checkOutRezervimin(idRezervimDhome, numriDhomave, idRezervimi) {

            if (numriDhomave == 1) {
                swal({
                    title: "{{ __('perkthime.delngadhoma') }}",
                    text: "{{ __('perkthime.deshirontahiqningadhoma') }}",
                    icon: 'warning',
                    buttons: true,
                    dangerMode: true,
                }).then((ndryshoje) => {
                    if (ndryshoje){
                        localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#checkoutsattusinerezervimitform').submit();
                    }
                });
                $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                $('.swal-button--confirm').html("{{ __('perkthime.pohiqe') }}");
            } else {
                swal({
                    title: "{{ __('perkthime.delngadhoma') }}",
                    text: "{{ __('perkthime.deshirontahiqningadhoma') }}",
                    icon: 'warning',
                    buttons: {
                        confirm: {
                            text: "{{ __('perkthime.vetemdhomen') }}",
                            value: "vetemdhomen"
                        },
                        catch: {
                            text: "{{ __('perkthime.tegjithadhomat') }}",
                            value: "tegjithadhomat"
                        },
                        cancel: "{{ __('perkthime.anullokonfirmimin') }}"
                    },
                    dangerMode: false
                }).then((value) => {
                    localStorage.setItem('HighlightReservationUuid', $('#uuidrezervimievent').val());
                    if (value == 'vetemdhomen') {
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi_dhome').val(idRezervimDhome));   
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("vetemdhome"));   
                        $('#checkoutsattusinerezervimitform').submit();
                    } else if (value == 'tegjithadhomat') {
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'id_rezervimi').val(idRezervimi));   
                        $('#checkoutsattusinerezervimitform').append($('<input>').attr('type', 'hidden').attr('name', 'tipi_perditesimit').val("tegjithadhomat"));   
                        $('#checkoutsattusinerezervimitform').submit();
                    }
                });
            }
        }

        // Kur rezervimi ka me shume se nje dhome dhe klikojme butonin per te pare rezervimin, atehere hapim nje modal nga ku mund te zgjedhim dhomen e cila do te jete primarja.
        async function zgjidhDhomenModal(id_rezervimi) {

            document.getElementById("overlay").style.display = "block";

            await $.ajax({
                url: "/rezervimedhoma/merrdhomaterezervimit/"+id_rezervimi,
                method: 'GET',
                success: async function(rezervimeDhoma) {
                    document.getElementById("overlay").style.display = "none";
                    let tabelaDhomaveHtml = ``;
                    for (const dhoma of rezervimeDhoma) {
                        tabelaDhomaveHtml += `
                            <tr style="cursor:pointer" onClick="shikoRezervimin(${id_rezervimi}, ${dhoma.id})">
                                <td>${dhoma.kategoria}</td>
                                <td>${dhoma.dhoma}</td>
                                <td><span style="border-radius: 3px; color: #fff; padding: 3px; background-color: ${merrNgjyerenERezervimit(dhoma.statusi)}">${merrStatusinERezervimit(dhoma.statusi)}</span></td>
                            </tr>
                        `;
                    }
                    $('#tabelatrupiperdhomaveterezervuara').html(tabelaDhomaveHtml);
                    $('#percaktodhomenrezervuarmodal').modal('show');
                    
                },
                error: function(data){
                    document.getElementById("overlay").style.display = "none";
                }
            })
        }

        // Mbyll modalin qe kryen percaktimin e dhomes se rezervuar kur duam te shohim rezervimin.
        function mbyllPercaktiminDomesRezervuarModal() {
            $('#percaktodhomenrezervuarmodal').modal('hide');
        }

        //--------------------------------------------------------//
        //                   Shto porosi rezervimit               //
        //--------------------------------------------------------//
        // Hap modalin per te shtuar artikuj ne nje dhome te rezervuar.
        function shtoPorosiRezervimi(idRezervimi, idRezervimDhome, monedha_rezervimit_id) {
            let merrMonedhen = monedhat.find(monedha => {return monedha.id == monedha_rezervimit_id});
            $('#shtoporosirezervimitmodal').modal('show');
            $('#hoteliporosirezervimi').val(localStorage.getItem("dyqanizgjedhur"))
            $('#idrezervimishtimporosirezervimi').val(idRezervimi);
            $('#monedhapershtimporosirezervimi').val(monedha_rezervimit_id);
            $('#idrezervimidhomeshtimporosirezervimi').val(idRezervimDhome);
            $('.kodimonedhesporosirezervimi').html(merrMonedhen.kodi);
        }

        // Mbyll modalin per shtimin e porosis se rezervimit.
        function mbyllShtimitEPorosiSeRezervimitModal() {
            $('#shtoporosirezervimitmodal').modal('hide');
        }

        // Tabeia.
        // Kur klikojme butonin per te shtuar nje rresht te ri per te marre nje artikull tjeter.
        function shtoartikull() {

            let rregullator = $('#rregullator').val();
            let y = parseInt(rregullator) + 1;
            let rreshtTr = document.getElementsByClassName("shtoartikuj");
            let merrIndeksinMeTeMadh = 0;
            for (let index = 0; index < rreshtTr.length; index++) {
                const indextr = rreshtTr[index].id.split('-');
                if (parseInt(indextr[1]) > merrIndeksinMeTeMadh) {
                    merrIndeksinMeTeMadh = indextr[1];
                }
            }

            $('#idshtoartikuj-'+merrIndeksinMeTeMadh+'').after('<tr class="shtoartikuj" id="idshtoartikuj-'+y+'"><td><div><input type="hidden" id="tvshartikull-'+y+'"><input id="idartikull-'+y+'" type="hidden" name="id_artikull[]"><input class="form-control" type="text" id="zgjidhartikullin-'+y+'" onclick="merrArtikujt('+y+')" placeholder="{{ __('perkthime.zgjidhartikulli') }}" required></div></td><td><div class="form-group"><div class="input-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia[]" id="sasia-'+y+'" required onkeyup="merrSasineBaze('+y+')" value="0"><div class="input-group-append"><input class="input-group-text" style="max-width: 70px;" type="text" id="njesiamatese-'+y+'" readonly="true"></div></div></div></td><td><div class="form-group"><input type="hidden" name="cmimi_patvsh[]" id="cmimiartpatvsh-'+y+'"><input type="number" class="form-control" onClick="this.select();" step="0.00000001" name="cmimi[]" value="0" id="cmimiart-'+y+'" required onkeyup="merrCmimin('+y+')"></div></td><td><div class="form-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control zbritjaporosirezervimi" value="0" name="zbritje[]" id="zbritjaftr-'+y+'" onkeyup="merrZbritjen('+y+')" required></div></td><td><div class="form-group"><input type="number" class="form-control totalipatvshtable" onClick="this.select();" step="0.00000001" value="0" name="total_artikull_patvsh[]" id="totalvlerapatvsh-'+y+'" readonly="true" required></div></td><td><div class="form-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control totalitable" value="0" name="total_artikull[]" id="totalvlera-'+y+'" readonly required></div></td><td><div><button type="button" class="btn btn-danger" style="height: 40px;" onclick="hiqartikull('+y+')"><i class="fas fa-minus-circle"></i></button></div></td></tr>');
            rregullator ++;
            $('#rregullator').val(rregullator);
        }

        // Kur klikojme butonin me simbolin 'minus' tek shtimi i porosive.
        function hiqartikull(x) {
            $('#idshtoartikuj-'+x+'').remove();
            llogaritShumenTotale();
        }

        // Kur klikojme imputin e artikullit, shfaqim pese artikujt e pare si parazgjedhje.
        function merrArtikujt(x) {
            $('#zgjidhartikullmmodal').modal('show');
            $('#ruajindexartikullin').val(x);
        }

        // Mbyll modalin per te listuar artikujt dhe per te zgjedhur nje per shitje.
        function anulloFiltriminEArtikullit() {
            $('#zgjidhartikullmmodal').modal('hide');
        }

        $(document).ready(function () {
            let canShtoPorosi = {{ auth()->user()->can('shtoporosizervimit') ? 'true' : 'false' }};
            if (canShtoPorosi) {
                // Inicializon tabelen e artikujve per filter.
                let tabelaArtikujve = $('#tabelaartikullitperfilter').DataTable({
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
                        url: "/faturarezervimi/merrartikujt/" + localStorage.getItem("dyqanizgjedhur") + '/0'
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

                // Kur klikojme nje artikull.
                $('#tabelaartikullitperfilter tbody').on( 'click', 'tr', function () {
                    let artikulli = tabelaArtikujve.row( this ).data();
                    let x = $('#ruajindexartikullin').val();

                    $('#zgjidhartikullin-'+x).val(artikulli.artikulli);
                    $('#idartikull-'+x).val(artikulli.id);
                    $('#njesiamatese-'+x+'').val(artikulli.simboli);
                    $('#tvshartikull-'+x).val(artikulli.vleratvsh);

                    $('#sasia-'+x).val(1);
                    let monedhaRezervimit = monedhat.find(monedha => {return monedha.id == $('#monedhapershtimporosirezervimi').val()});
                    let cmimiArtikullit = 0;
                    if (artikulli.id_monedha == monedhaRezervimit.id) {
                        cmimiArtikullit = artikulli.cmimi_ref_dalje;
                    } else {
                        let cmimiNeAll = parseFloat(artikulli.cmimi_ref_dalje) * parseFloat(artikulli.kursi_kembimit);
                        cmimiArtikullit = parseFloat(cmimiNeAll) / parseFloat(monedhaRezervimit.kursi_kembimit);
                    }

                    $('#cmimiartpatvsh-'+x).val((cmimiArtikullit / (1 + (artikulli.vleratvsh / 100))).toFixed(2));
                    $('#cmimiart-'+x).val(cmimiArtikullit.toFixed(2));
                    $('#totalvlerapatvsh-'+x+'').val((cmimiArtikullit / (1 + (artikulli.vleratvsh / 100))).toFixed(2));
                    $('#totalvlera-'+x).val((cmimiArtikullit).toFixed(2));

                    llogaritShumenTotale();
                    anulloFiltriminEArtikullit();
                });

                // Ve ne pune inputin kur kerkojme me emer artikulli.
                $('#kerkoperartikull').keyup(function() {
                    tabelaArtikujve.search($(this).val()).draw();
                });

                // Kur hapim modalin per filtrimin e artikullit e vendosim fokusin tek inputi i filtrimit.
                $('#zgjidhartikullmmodal').on('shown.bs.modal', function() {
                    $('#kerkoperartikull').trigger('focus');
                });

                // Kur klikojme butonin per te shtuar porosi.
                $('#shtoporosirezervimitform').submit(function (e) {
                    $('#shtoporosirezervimibutonsubmit').prop('disabled', true);
                });
            }

            // Kur klikojme butonin per te shtuar fature.
            $('#gjenerofaturerezervimitform').submit(function (e) {
                $('#shtofaturerezervimibutonsubmit').prop('disabled', true);
            });
        });

        // Fiskalizon faturen.
        function printoFaturesModal() {
            $('#eshtefiskaleid').val(true);
            $('#printofaturerezervimibutonsubmit').prop('disabled', true);
            $('#shtofaturerezervimibutonsubmit').prop('disabled', true);
            $('#gjenerofaturerezervimitform').submit();
        }

        // Kur vendosim sasine baze te artikullit.
        function merrSasineBaze(index) {

            let idArtikull = $('#idartikull-'+index+'').val();
            let sasia = $('#sasia-'+index+'').val();
            let vleratvsh = $('#tvshartikull-'+index+'').val();

            if (idArtikull != "") {
                if (sasia) {
                    let cmimi = $('#cmimiart-'+index).val();
                    let zbritje = $('#zbritjaftr-'+index).val();
                    $('#totalvlerapatvsh-'+index).val(((parseFloat(sasia) * parseFloat(cmimi) - parseFloat(zbritje)) / (1 + (parseFloat(vleratvsh) / 100))).toFixed(2));
                    $('#totalvlera-'+index).val((parseFloat(sasia) * parseFloat(cmimi) - parseFloat(zbritje)).toFixed(2));
                    llogaritShumenTotale();
                }
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#sasiaftrbaze-'+index+'').val(1);
            }
        }

        // Kur vendosim cmimin e artikullit.
        function merrCmimin(index) {

            let idArtikull = $('#idartikull-'+index).val();
            let cmimi = $('#cmimiart-'+index).val();
            let vleratvsh = $('#tvshartikull-'+index).val();

            if (idArtikull != "") {
                if (cmimi) {
                    let sasia = $('#sasia-'+index+'').val();
                    let zbritje = $('#zbritjaftr-'+index).val();

                    $('#cmimiartpatvsh-'+index).val((parseFloat(cmimi) / (1 + (parseFloat(vleratvsh) / 100))).toFixed(2));
                    $('#totalvlerapatvsh-'+index).val(((parseFloat(sasia) * parseFloat(cmimi) - parseFloat(zbritje)) / (1 + (parseFloat(vleratvsh) / 100))).toFixed(2));
                    $('#totalvlera-'+index).val((parseFloat(sasia) * parseFloat(cmimi) - parseFloat(zbritje)).toFixed(2));
                    llogaritShumenTotale();
                }
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#cmimiart-'+index+'').val(0);
            }
        }

        // Kur vendosim zbritjen e artikullit.
        function merrZbritjen(index) {

            let idArtikull = $('#idartikull-'+index+'').val();
            let zbritje = $('#zbritjaftr-'+index).val();

            if (idArtikull != "") {
                if (zbritje) {
                    let cmimi = $('#cmimiart-'+index).val();
                    let sasia = $('#sasia-'+index+'').val();
                    let vleratvsh = $('#tvshartikull-'+index+'').val();
                    $('#totalvlerapatvsh-'+index).val(((parseFloat(sasia) * parseFloat(cmimi) - parseFloat(zbritje)) / (1 + (parseFloat(vleratvsh) / 100))).toFixed(2));
                    $('#totalvlera-'+index).val((parseFloat(sasia) * parseFloat(cmimi) - parseFloat(zbritje)).toFixed(2));
                    llogaritShumenTotale();
                }
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#zbritjaftr-'+index+'').val(0);
            }
        }

        // Kryen llogaritjet per totalwt.
        function llogaritShumenTotale() {
            
            let totalfature = document.getElementsByClassName("totalitable");
            let totalpatvshfature = document.getElementsByClassName("totalipatvshtable");
            let zbritja = document.getElementsByClassName("zbritjaporosirezervimi");
            let shuma = 0, shumapatvsh = 0, vleraZbritjes = 0;
            for (let index = 0; index < totalfature.length; index++) {
                shuma += parseFloat(totalfature[index].value);
                shumapatvsh += parseFloat(totalpatvshfature[index].value);
                vleraZbritjes += parseFloat(zbritja[index].value);
            }
            $('#totalizbritjesporosirezervimi').val(formatPrice(vleraZbritjes));
            $('#nentotaliporosirezervimi').val(formatPrice(vleraZbritjes + shuma));
            $('#nentotalipatvshporosirezervimi').val(formatPrice(shumapatvsh));
            $('#shumatotaleporosirezervimi').val(formatPrice(shuma));
        }

        //--------------------------------------------------------//
        //                   Shto fature rezervimit               //
        //--------------------------------------------------------//

        // Hapim modalin per te gjeneruar faturen.
        async function gjeneroFatureRezervimit(idRezervimi) {
            document.getElementById("overlay").style.display = "block";
            await $.ajax({
                url: "/faturarezervimi/merrrezervimmeid/"+idRezervimi,
                method: 'GET',
                success: async function({rezervimeDhoma, rezervimi, porositeRezervimeDhoma}) {
                    $('#emriklientitrezervimifature').val(rezervimi.emri + " " + rezervimi.mbiemri);
                    $('#telefonklientitrezervimfature').val(rezervimi.telefon);
                    $('#numripersonalklientitrezervimfature').val(rezervimi.nr_personal);
                    $('#idmonedhefaturerezervimi').val(rezervimi.id_monedha);
                    $('#idklientifaturerezervimi').val(rezervimi.id_klienti);
                    $('#idrezervimifature').val(idRezervimi);
                    $('#hotelifaturerezervimi').val(localStorage.getItem("dyqanizgjedhur"));

                    let dhomatHtml = ``;
                    let monedhaRezervimit = monedhat.find(monedha => {return monedha.id == rezervimi.id_monedha});
                    for (const rezervimiDhome of rezervimeDhoma) {
                        if (!rezervimiDhome.id_rezervim_fature_dhome || rezervimiDhome.id_gjendje_fature == 4) {
                            let cmimiDhomes = (parseFloat(rezervimiDhome.cmimi_dhomes) * parseFloat(rezervimiDhome.kursi_kembimit)) / parseFloat(rezervimi.kursi_kembimit_rezervimit);
                            let zbritjaDhomes = (parseFloat(rezervimiDhome.vlera_zbritjes) * parseFloat(rezervimiDhome.kursi_kembimit)) / parseFloat(rezervimi.kursi_kembimit_rezervimit);
                            let vleraTotaleDhomes = (parseFloat(rezervimiDhome.vlera_me_tvsh) * parseFloat(rezervimiDhome.kursi_kembimit)) / parseFloat(rezervimi.kursi_kembimit_rezervimit);
                            let vleraPaTvshDhomes = (parseFloat(rezervimiDhome.vlera_pa_tvsh) * parseFloat(rezervimiDhome.kursi_kembimit)) / parseFloat(rezervimi.kursi_kembimit_rezervimit);
                            dhomatHtml += `
                                <tr style="border-left: 5px solid ${rezervimiDhome.ngjyra};">
                                    <td><input onchange="totaletFaturesRezervimit('dhome', ${rezervimiDhome.id})" class="rezervimedhomaid" type="checkbox" value="${rezervimiDhome.id}" name="rezervime_dhoma_id[]" id="rezervimedhomaid-${rezervimiDhome.id}" checked></td>
                                    <td>${rezervimiDhome.dhoma} - ${rezervimiDhome.kategoria}</td>
                                    <td>${rezervimiDhome.emri_klientit_dhome} ${rezervimiDhome.mbiemri_klientit_dhome}</td>
                                    <td>${rezervimiDhome.checkin}/ ${rezervimiDhome.checkout}</td>
                                    <td>${formatPrice(cmimiDhomes)} ${monedhaRezervimit.kodi}</td>
                                    <td>${formatPrice(zbritjaDhomes)} ${monedhaRezervimit.kodi}</td>
                                    <td>${formatPrice(vleraTotaleDhomes)} ${monedhaRezervimit.kodi}</td>
                                    <input type="hidden" name="vlera_me_tvsh_dhome_rezervim[]" class="vleramettvshdhomerezervim" value="${vleraTotaleDhomes}" id="vleramettvshdhomerezervim-${rezervimiDhome.id}">
                                    <input type="hidden" name="vlera_zbritjes_dhome_rezervim[]" class="vlerazbritjesdhomerezervim" value="${zbritjaDhomes}" id="vlerazbritjesdhomerezervim-${rezervimiDhome.id}">
                                    <input type="hidden" name="netet_dhome_rezervim[]" value="${rezervimiDhome.netet}" id="netetdhomerezervim-${rezervimiDhome.id}">
                                    <input type="hidden" name="emerdhome_dhome_rezervim[]" value="${rezervimiDhome.dhoma}" id="emerdhomedhomerezervim-${rezervimiDhome.id}">
                                    <input type="hidden" name="cmimi_dhome_rezervim[]" class="cmimidhomerezervim" value="${cmimiDhomes}" id="cmimidhomerezervim-${rezervimiDhome.id}">
                                    <input type="hidden" name="vlera_pa_tvsh_dhome_rezervim[]" class="vlerapattvshdhomerezervim" value="${vleraPaTvshDhomes}" id="vlerapattvshdhomerezervim-${rezervimiDhome.id}">
                                </tr>
                            `;
                        }
                    }
                    $('#tabelaedhomaveperfature').html(dhomatHtml);
                    // Vendosim porosite e rezervimit ne fature.
                    let porositeHtml = ``;
                    for (const porosia of porositeRezervimeDhoma) {
                        if (!porosia.id_rezervim_fature_dhome || porosia.id_gjendje_fature == 4) {
                            porositeHtml += `
                                <tr style="border-left: 5px solid ${porosia.ngjyra};">
                                    <td><input onchange="totaletFaturesRezervimit('porosi', ${porosia.id_fatura_dalese_artikuj})" class="porosirezervimid" type="checkbox" value="${porosia.id_fatura_dalese_artikuj}" name="porosi_rezervime_id[]" id="porosirezervimid-${porosia.id_fatura_dalese_artikuj}" checked></td>
                                    <td>${porosia.dhoma}</td>
                                    <td style="min-width: 100px;">${porosia.artikulli}</td>
                                    <td>${porosia.sasia + ' ' + porosia.simboli}</td>
                                    <td>${formatPrice(porosia.cmimi) + ' ' + porosia.kodi}</td>
                                    <td>${formatPrice(porosia.zbritje) + ' ' + porosia.kodi}</td>
                                    <td>${formatPrice(porosia.total_artikull) + ' ' + porosia.kodi}</td>
                                    <input type="hidden" name="vlera_me_tvsh_porosi_rezervim[]" class="vleramettvshporosirezervim" value="${porosia.total_artikull}" id="vleramettvshporosirezervim-${porosia.id_fatura_dalese_artikuj}">
                                    <input type="hidden" name="vlera_zbritjes_porosi_rezervim[]" class="vlerazbritjesporosirezervim" value="${porosia.zbritje}" id="vlerazbritjesporosirezervim-${porosia.id_fatura_dalese_artikuj}">
                                    <input type="hidden" name="sasia_porosi_rezervim[]" value="${porosia.sasia}" id="sasiaporosirezervim-${porosia.id_fatura_dalese_artikuj}">
                                    <input type="hidden" name="artikulli_porosi_rezervim[]" value="${porosia.artikulli}" id="artikulliporosirezervim-${porosia.id_fatura_dalese_artikuj}">
                                    <input type="hidden" name="cmimi_porosi_rezervim[]" class="cmimiporosirezervim" value="${porosia.cmimi}" id="cmimiporosirezervim-${porosia.id_fatura_dalese_artikuj}">
                                    <input type="hidden" name="vlera_pa_tvsh_porosi_rezervim[]" class="vlerapattvshporosirezervim" value="${porosia.total_artikull_patvsh}" id="vlerapattvshporosirezervim-${porosia.id_fatura_dalese_artikuj}">
                                </tr>
                            `;
                        }
                    }
                    $('#asnjeporosifaturerezervim').css({'display': 'none'});
                    if (porositeRezervimeDhoma.length == 0) $('#asnjeporosifaturerezervim').css({'display': 'block'});
                    $('#tabelaeporosiveperfature').html(porositeHtml);
                    await totaletFaturesRezervimit()
                    $('.kodimonedhesfaturerezervimi').html(monedhaRezervimit.kodi);
                    $('#gjenerofaturerezervimitmodal').modal('show');
                    document.getElementById("overlay").style.display = "none";
                },
                error: function(data){
                    console.log('error');
                    document.getElementById("overlay").style.display = "none";
                }
            });
        }

        // Anullon krijimin e fatures.
        function mbyllKrijiminEFaturesModal() {
            $('#gjenerofaturerezervimitmodal').modal('hide');
        }

        // Llogarrit totalet e fatures.
        async function totaletFaturesRezervimit(type, id) {

            if (type == 'dhome') {
                let rezervimeDhomaById = document.getElementById('rezervimedhomaid-'+id);
                if (!rezervimeDhomaById.checked) {
                    $('#vleramettvshdhomerezervim-'+id).removeAttr('name');
                    $('#vlerazbritjesdhomerezervim-'+id).removeAttr('name');
                    $('#cmimidhomerezervim-'+id).removeAttr('name');
                    $('#vlerapattvshdhomerezervim-'+id).removeAttr('name');
                } else {
                    $('#vleramettvshdhomerezervim-'+id).attr('name','vlera_me_tvsh_dhome_rezervim[]');
                    $('#vlerazbritjesdhomerezervim-'+id).attr('name','vlera_zbritjes_dhome_rezervim[]');
                    $('#cmimidhomerezervim-'+id).attr('name','cmimi_dhome_rezervim[]');
                    $('#vlerapattvshdhomerezervim-'+id).attr('name','vlera_pa_tvsh_dhome_rezervim[]');
                }
            } else if(type == 'porosi') {
                let rezervimePorosiById = document.getElementById('porosirezervimid-'+id);
                if (!rezervimePorosiById.checked) {
                    $('#vleramettvshporosirezervim-'+id).removeAttr('name');
                    $('#vlerazbritjesporosirezervim-'+id).removeAttr('name');
                    $('#cmimiporosirezervim-'+id).removeAttr('name');
                    $('#vlerapattvshporosirezervim-'+id).removeAttr('name');
                } else {
                    $('#vleramettvshporosirezervim-'+id).attr('name','vlera_me_tvsh_porosi_rezervim[]');
                    $('#vlerazbritjesporosirezervim-'+id).attr('name','vlera_zbritjes_porosi_rezervim[]');
                    $('#cmimiporosirezervim-'+id).attr('name','cmimi_porosi_rezervim[]');
                    $('#vlerapattvshporosirezervim-'+id).attr('name','vlera_pa_tvsh_porosi_rezervim[]');
                }
                
            }

            let vleraMetTvshDhomeRezervim = document.getElementsByClassName("vleramettvshdhomerezervim");
            let vleraPaTvshDhomeRezervim = document.getElementsByClassName("vlerapattvshdhomerezervim");
            let vleraZbritjesDhomeRezervim = document.getElementsByClassName("vlerazbritjesdhomerezervim");
            let rezervimeDhomaId = document.getElementsByClassName("rezervimedhomaid");

            let porosiRezervimId = document.getElementsByClassName("porosirezervimid");
            let vleraZbritjesPorosiRezervim = document.getElementsByClassName("vlerazbritjesporosirezervim");
            let vleraPaTvshPorosiRezervim = document.getElementsByClassName("vlerapattvshporosirezervim");
            let vleraMeTvshPorosiRezervim = document.getElementsByClassName("vleramettvshporosirezervim");

            let vleraTotalefaturerezervim = 0;
            let vleraZbritjesFatureRezervim = 0;
            let shumaPaTvshFatureRezervim = 0;

            for (let index = 0; index < rezervimeDhomaId.length; index++) {    
                if (rezervimeDhomaId[index].checked) {
                    vleraTotalefaturerezervim += parseFloat(vleraMetTvshDhomeRezervim[index].value);
                    vleraZbritjesFatureRezervim += parseFloat(vleraZbritjesDhomeRezervim[index].value);
                    shumaPaTvshFatureRezervim += parseFloat(vleraPaTvshDhomeRezervim[index].value);
                }            
            }

            for (let index = 0; index < porosiRezervimId.length; index++) {    
                if (porosiRezervimId[index].checked) {
                    vleraTotalefaturerezervim += parseFloat(vleraMeTvshPorosiRezervim[index].value);
                    vleraZbritjesFatureRezervim += parseFloat(vleraZbritjesPorosiRezervim[index].value);
                    shumaPaTvshFatureRezervim += parseFloat(vleraMeTvshPorosiRezervim[index].value);
                }            
            }
            $('#shumapatvshfaturerezervimisubmit').val(shumaPaTvshFatureRezervim);
            $('#shumatotalefaturerezervimisubmit').val(vleraTotalefaturerezervim);
            $('#shumatotalefaturerezervimi').val(formatPrice(vleraTotalefaturerezervim));
            $('#totalizbritjesfaturerezervimisubmit').val(vleraZbritjesFatureRezervim);
            $('#totalizbritjesfaturerezervimi').val(formatPrice(vleraZbritjesFatureRezervim));
        }

        // Printojme nje rezervim.
        async function printoRezervimin(idRezervimi) {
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

            document.getElementById("overlay").style.display = "block";
            const url = '';
            const win = await openWindow(url, name, specs);
            await $.ajax({
                url: "/rezervimet/merrrezervimmeidperprintim/"+idRezervimi,
                method: 'GET',
                success: async function({rezervimeDhoma, rezervimi}) {

                    let checkinpermbledhje = "3000-01-01";
                    let checkoutpermbledhje = "1000-12-19";
                    let nrditevepermbledhje = 0;
                    let extraTeRritur = 0, extraTeRinje = 0, extraFemije = 0, extraFoshnja = 0;
                    // Mbushim tabelen e dhomave.
                    let tabelaDhomave = `
                        <table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
                        <tr>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.dhomaevent") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.kategoriaartikulltable") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.statusireservimit") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.vaktirez") }}</th>
                        </tr>`;
                    for (let index = 0; index < rezervimeDhoma.length; index++) {
                        if (rezervimeDhoma[index].checkin < checkinpermbledhje) checkinpermbledhje = rezervimeDhoma[index].checkin;
                        if (rezervimeDhoma[index].checkout > checkoutpermbledhje) checkoutpermbledhje = rezervimeDhoma[index].checkout;
                        if (rezervimeDhoma[index].netet > nrditevepermbledhje) nrditevepermbledhje = rezervimeDhoma[index].netet;

                        extraTeRritur += parseFloat(rezervimeDhoma[index].ekstra_te_rritur);
                        extraTeRinje += parseFloat(rezervimeDhoma[index].ekstra_te_rinje);
                        extraFemije += parseFloat(rezervimeDhoma[index].ekstra_femije);
                        extraFoshnja += parseFloat(rezervimeDhoma[index].ekstra_foshnja);

                        tabelaDhomave += `
                            <tr>
                                <td style="border: 1px solid black; padding: 5px;">${rezervimeDhoma[index].dhoma}</td>
                                <td style="border: 1px solid black; padding: 5px;">${rezervimeDhoma[index].kategoria}</td>
                                <td style="border: 1px solid black; padding: 5px;">${merrStatusinERezervimit(rezervimeDhoma[index].statusi)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${rezervimeDhoma[index].vakti}</td>
                            </tr>
                        `;
                    }
                    tabelaDhomave += '</table>';

                    win.document.write(`
                        <html>
                            <head>
                                <title>{{ __('perkthime.printorezervimin') }}</title>
                            </head>
                            <body>
                                ${GetQrcodeHtml}
                                <div style="text-align: center; display: flex; flex-direction: column; margin-top: -10px;">
                                    <h3 style="text-transform: uppercase;">{{ __('perkthime.titullirezervimperprint') }} ${rezervimi.numri_rezervimit}</h3>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; margin-top: 20px;">
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.klienti') }}</b> ${rezervimi.emri} ${rezervimi.mbiemri} <br>
                                        <b>{{ __('perkthime.numripersonal') }}</b> ${rezervimi.nr_personal ? rezervimi.nr_personal : "--"} <br>
                                        <b>{{ __('perkthime.telefoniklientit') }}</b> ${rezervimi.telefon ? rezervimi.telefon : "--"} <br>
                                        <b>{{ __('perkthime.emailprd') }}</b> ${rezervimi.email ? rezervimi.email : "--"} <br>
                                        <b>{{ __('perkthime.adresaklientit') }}</b> ${rezervimi.adresa ? rezervimi.adresa : "--"} <br>
                                        <b>{{ __('perkthime.qytetiklientit') }}</b> ${rezervimi.qyteti ? rezervimi.qyteti : "--"} <br>
                                        <b>{{ __('perkthime.shtetiklientit') }}</b> ${rezervimi.shteti ? rezervimi.shteti : "--"} <br>
                                        <b>{{ __('perkthime.gjuhaklientit') }}</b> ${rezervimi.gjuha_klientit ? rezervimi.gjuha_klientit : "--"}
                                    </div>
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.datashtimit') }}</b> ${rezervimi.created_at ? moment(rezervimi.created_at).format('YYYY-MM-DD hh:mm:ss') : "--"} <br>
                                        <b>{{ __('perkthime.datamberritjes') }}</b> ${checkinpermbledhje} <br>
                                        <b>{{ __('perkthime.datanisjes') }}</b> ${checkoutpermbledhje} <br>
                                        <b>{{ __('perkthime.mberritjarezervimit') }}</b> ${rezervimi.ora_mberritjes ? rezervimi.ora_mberritjes : "--"} <br>
                                        <b>{{ __('perkthime.nisjarezervimit') }}</b> ${rezervimi.ora_nisjes ? rezervimi.ora_nisjes : "--"} <br>
                                        <b>{{ __('perkthime.numrineteve') }}</b> ${nrditevepermbledhje} <br>
                                        <b>{{ __('perkthime.burimirez') }}</b> ${rezervimi.burimi ? rezervimi.burimi : "--"} <br>
                                        <b>{{ __('perkthime.numridhomave') }}</b> ${rezervimeDhoma.length}
                                    </div>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto auto auto; margin-top: 20px;">
                                    <div><b>{{ __('perkthime.experterritur') }}</b> ${extraTeRritur}</div>
                                    <div><b>{{ __('perkthime.ekstraperterinje') }}</b> ${extraTeRinje}</div>
                                    <div><b>{{ __('perkthime.experfemije') }}</b> ${extraFemije}</div>
                                    <div><b>{{ __('perkthime.experfoshnja') }}</b> ${extraFoshnja}</div>
                                </div>
                                ${tabelaDhomave}
                                <div style="display: grid; grid-template-columns: auto auto auto; gap: 10px; margin-top: 20px;">
                                    <div style="grid-column-start: 1; grid-column-end: 3;">
                                        <b>{{ __('perkthime.shenimeftr') }}</b>: ${rezervimi.shenime ? rezervimi.shenime : ""}
                                    </div>
                                    <div style="text-align: right; padding: 10px;">
                                        <div>{{ __('perkthime.totalizbritjesevent') }}: ${formatPrice(rezervimi.totali_zbritjes)} ${rezervimi.kodi}</div>
                                        <div>{{ __('perkthime.totalitvshevent') }}: ${formatPrice(rezervimi.totali_tvsh)} ${rezervimi.kodi}</div>
                                        <div>{{ __('perkthime.totalipatvshtable') }}: ${formatPrice(rezervimi.totali_pa_tvsh)} ${rezervimi.kodi}</div>
                                        <div><b>{{ __('perkthime.totalitable') }}: ${formatPrice(rezervimi.totali_me_tvsh)} ${rezervimi.kodi}</b></div>
                                    </div>
                                </div>
                            </body>
                        </html>
                    `);

                    document.getElementById("overlay").style.display = "none";
                    await new Promise(r => setTimeout(r, 100));
                    win.print();
                    win.close();
                },
                error: function(data){
                    console.log('error');
                    document.getElementById("overlay").style.display = "none";
                }
            });
        }

        let tableFaturave;
        $(document).ready(function () {

            // Inicializon tabelen e faturave.
            tableFaturave = $('#tabelafaturaveterezervimit').DataTable({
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
                    url: "/faturarezervimi/merrfaturaterezervimit/"+ 0
                },
                order: [[ 2, "desc" ]],
                columnDefs: [
                    {
                        sortable: false
                    },
                    {
                        searchable: false,
                        targets:[0]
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
                        data: 'action', 
                        name: 'action'
                    },
                    {
                        data: 'datakrijimit', 
                        name: 'faturat_dalese.created_at'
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
                        data: 'shumatotale', 
                        name: 'faturat_dalese.total'
                    },
                    {
                        data: 'shumapaguar', 
                        name: 'shumapaguar'
                    },
                    {
                        data: 'shenime',
                        name: 'faturat_dalese.shenime',
                        className: "tabela-kolona-buttonat"
                    }
                ]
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

            $('#pertupaguar').keyup(function(event) {
  
                $.ajax({
                    url: "/faturarezervimi/kontrolloshumen",
                    method: 'GET',
                    data:{id: $('#idfatureperpagese').val(), pertupaguar: event.target.value},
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

            // Kur klikojme butonin per te paguar faturen.
            $('#pagualfaturenform').submit(function (e) {
                $('#pagualfaturensubmit').prop('disabled', true);
            });

        });

        // Hapim modalin per te listuar faturat e nje rezervimi.
        async function shikoFaturatERezervimit(idRezervimi) {
            $('#tabelafaturaveterezervimitmodal').modal('show');
            tableFaturave.ajax.url("/faturarezervimi/merrfaturaterezervimit/" + idRezervimi).load();
        }

        // Mbyll modalin e tabeles se faturave.
        function mbyllTabelenEFaturaveModal() {
            $('#tabelafaturaveterezervimitmodal').modal('hide');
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
                url: "/faturarezervimi/merrfaturenmeid/" + idFature,
                method: 'GET',
                success: async function(data) {
                    // Mbushim tabelen e artikujve.
                    let tabelaArtikujvePrint = `
                        <table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
                        <tr>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.artikullpershkrimirezervim") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.sasiart") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimiftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.zbritjaftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalipatvshtable") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalitable") }}</th>
                        </tr>
                    `;
                    for (let index = 0; index < data.artikujt.length; index++) {
                        let njesia = "{{__('perkthime.nete')}}";
                        if (data.artikujt[index].id_rezervimi_porosi) njesia = data.artikujt[index].simboli;
                        tabelaArtikujvePrint += `
                            <tr>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].pershkrimi}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].sasia} ${njesia}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].zbritja)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].totali)}</td>
                            </tr>
                        `;
                    }
                    tabelaArtikujvePrint += '</table>';
                    win.document.write(`
                        <html>
                            <head>
                                <title>{{ __('perkthime.printofaturen') }}</title>
                            </head>
                            <body>
                                ${GetQrcodeHtml}
                                <div style="text-align: center; display: flex; flex-direction: column; margin-top: -10px;">
                                    <h3 style="text-transform: uppercase;">{{ __('perkthime.titullifaturerezervimi') }}</h3>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; padding: 0px;">
                                    <div>
                                        <table style="width: 100%;">
                                            <tr><td>{{ __('perkthime.nrfatura') }}</td><td>${data.fatura.numer_fature}</td></tr>
                                            <tr><td>{{ __('perkthime.datalsh') }}</td><td>${moment(data.fatura.created_at).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.hotelikatit') }}</td><td>${data.fatura.dyqani}</td></tr>
                                            <tr><td>{{ __('perkthime.rezervimievent') }}</td><td>${data.fatura.numri_rezervimit}</td></tr>
                                        </table>
                                    </div>
                                    <div style="text-align: right;">{{ __('perkthime.operatorifatures') }}: ${data.fatura.emripunonjesit} ${data.fatura.mbiemripunonjesit}</div>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; margin-top: 20px; border: 1px solid black">
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.infklientit') }}</b>
                                        <div>{{ __('perkthime.emerklienti') }}: ${data.fatura.emerklienti ? data.fatura.emerklienti : ""} ${data.fatura.mbiemerklienti ? data.fatura.mbiemerklienti : ""}</div>
                                        <div>{{ __('perkthime.numripersonal') }}: ${data.fatura.niptklienti ? data.fatura.niptklienti : ""}</div>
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
                                ${tabelaArtikujvePrint}
                                <div style="display: grid; grid-template-columns: auto auto auto; gap: 10px; margin-top: 20px;">
                                    <div style="grid-column-start: 1; grid-column-end: 3;">
                                        <p>{{ __('perkthime.shenimeftr') }}: ${data.fatura.shenime ? data.fatura.shenime : ""}
                                    </div>
                                    <div style="text-align: right; padding: 10px;">
                                        <div>{{ __('perkthime.totalipatvshtable') }}: ${formatPrice(data.fatura.nentotal_patvsh)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.totalitvshtable') }}: ${formatPrice(parseFloat(data.fatura.total) - parseFloat(data.fatura.nentotal_patvsh))} ${data.fatura.kodi}</div>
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

        // Hap modalin per te paguar faturen.
        function paguajFaturen(id) {

            $('#idfatureperpagese').val(id);
            let today = new Date().toISOString().split('T')[0];
            $('#data_pageses').val(today);

            $.ajax({
                url: "/faturarezervimi/shumaperpagese/" + id,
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

        // Mbyll modalin qe paguan faturen.
        function mbyllModal() {
            $('#idpaguajfaturen').modal('hide');
        }

        // Funksion per te anulluar faturen.
        function anulloFaturen(id) {

            swal({
                title: "{{ __('perkthime.anullomsgft') }}",
                text: "{{ __('perkthime.anullomsggjeteft') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((anulloje) => {
                if (anulloje)
                {   
                    $('#formaperanulliminefaturen').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperanulliminefaturen').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poanullojebtn') }}");

        }

        // Rikthe faturen e anulluar.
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

        // Hap preview per te printuar faturen.
        async function printoFaturenFiskale(idFature) {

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
                url: "/faturarezervimi/merrfaturenmeid/" + idFature,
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
                    let tabelaArtikujvePrint = `
                        <table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
                        <tr>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.artikullpershkrimirezervim") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.sasiart") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimiftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.zbritjaftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalipatvshtable") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalitable") }}</th>
                        </tr>
                    `;
                    for (let index = 0; index < data.artikujt.length; index++) {
                        let njesia = "{{__('perkthime.nete')}}";
                        if (data.artikujt[index].id_rezervimi_porosi) njesia = data.artikujt[index].simboli;
                        tabelaArtikujvePrint += `
                            <tr>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].pershkrimi}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].sasia} ${njesia}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].zbritja)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].totali)}</td>
                            </tr>
                        `;
                    }
                    tabelaArtikujvePrint += '</table>';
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
                                            <tr><td>{{ __('perkthime.numrirezervimit') }}</td><td>${data.fatura.numri_rezervimit}</td></tr>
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
                                ${tabelaArtikujvePrint}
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

    <style>

        /* Aty ku ka placeholder. */
        ::-webkit-input-placeholder {font-weight: 100;}
        ::-moz-placeholder {font-weight: 100;}
        :-ms-input-placeholder {font-weight: 100;}
        :-o-input-placeholder {font-weight: 100;}

        /* Perdoren per stilizimin e vijes ne krye te rezervimit tek te dhenat e klientit */
        .decorated > span {
            position: relative;
            display: inline-block;
        }
        .decorated > span:after {
            left: 100%;
            content: '';
            position: absolute;
            top: 50%;
            border-bottom: 2px solid;
            margin: 0 20px;
        }

        /* MODALI I REZERVIMIT */
        /* Kur madhesia e vijes duhet per klientin */
        @media screen and (min-width: 1200px) {
            .decorated-klient > span:after {
                width: 520px;
            }
            .decorated-detaje-shtese > span:after {
                width: 495px;
            }
            .decorated-dhomat > span:after {
                width: 540px;
            }
        }
        @media screen and (max-width: 1200px) {
            .decorated-klient > span:after {
                width: 290px;
            }
            .decorated-detaje-shtese > span:after {
                width: 265px;
            }
            .decorated-dhomat > span:after {
                width: 310px;
            }
        }
        @media screen and (max-width: 992px) {
            .decorated-klient > span:after {
                width: 250px;
            }
            .decorated-detaje-shtese > span:after {
                width: 225px;
            }
            .decorated-dhomat > span:after {
                width: 270px;
            }
        }
        @media screen and (max-width: 540px) {
            .decorated-klient > span:after {
                width: 100px;
            }
            .decorated-detaje-shtese > span:after {
                width: 75px;
            }
            .decorated-dhomat > span:after {
                width: 120px;
            }
        }

        /* Per filtrin e datatable. */
        #tabelaklientitperfilter_filter {
            display: none;
        }
        #tabeladhomaveperfilter_filter {
            display: none;
        }
        #tabelaartikullitperfilter_filter {
            display: none;
        }

        /* Zgjidh problemet me scrollet kur kemi te hapur dy modale dhe mbyllim njerin. */
        .modal {
            overflow: auto !important;
        }

        /* Stilizon tekstin e kategoris se dhomes */
        .kategoria-dhomes-text {
            color: #a3a3a3 !important;
            font-size: 14px;
            overflow-x: hidden;
            text-overflow: ellipsis;
        }

        /* Zvogelon lartesine e inputit kur eshte me input-group-text */
        .input-group-text-sm {
            height: 31px;
        }

        /* Ndryshon ngjyren e butonave kur klikohen per vlerat extra. */
        .ekstra-buton:active {
            background-color: rgb(169, 169, 169);
        }

        /* Stilizojme ikonen per hapjen dhe mbylljen e informacionit per klientin ne dhome. */
        .fa-chevron-down {
            cursor: pointer;
        }
        .fa-chevron-down:hover {
            color: rgb(78, 137, 239);
        }

        /* Per vlerat extra ne permbledhje */
        .permbledhje-extra {
            font-weight: 500;
        }

        #idshtorezervimmodal {
            z-index: 1042;
        }

        /* KUR HAPIM REZERVIMIN */
        /* inputi kur shikojme eventin */
        .input-klienti {
            border: none !important;
            background-color: #fff !important;
        }
        /* Labeli inputit kur shikojme eventin */
        .label-klienti-event {
            margin-bottom: 0px;
            margin-left: 7px;
        }
        /* Vendosim indekse per modalet e rezervimit, te shikimit dhe te perditesimit te rezervimit */
        #shikorezerviminmodal {
            z-index: 1041;
        }
    </style>
@endsection