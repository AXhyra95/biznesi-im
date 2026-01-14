@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="profile-header">
                        <div class="profile-header-cover">
                            <img src="{{ asset('public/img/FurnitorCover.png') }}">
                        </div>
                        <div class="profile-header-content">
                            <div class="profile-header-img">
                                <img src="{{ asset('public/img/fotoprofili/'.$furnitori->foto) }}">
                            </div>
                            <div class="profile-header-info">
                                <h4 class="titujtprf">{{$furnitori->emer}} {{$furnitori->mbiemer}}</h4>
                                <p class="titujtprf">
                                    @if ($furnitori->statusi)
                                        <span class="statusfature2 ml-3">{{__('perkthime.statusadminaktin')}}</span>
                                    @else
                                        <span class="statusfature1 ml-3">{{__('perkthime.statusadminjoaktin')}}</span>
                                    @endif
                                </p>
                                @can('perditesofurnitor')
                                    <button type="button" id="btneditprf" class="btn btn-sm btn-warning mb-1">{{ __('perkthime.editotedhenat') }}</button>                                            
                                @endcan
                                @can('shtofaturehyrese')
                                    <a href="/furnitoret/krijofature/{{$furnitori->id}}" class="btn btn-sm btn-primary mb-1">{{ __('perkthime.shtofat') }}</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                    <nav>
                        <div class="nav" role="tablist">
                            <a class="nav-link nav-item nav-itemprf active" id="profilifurnitor" data-toggle="tab" href="#profiltab" role="tab" aria-controls="profilifurnitor" aria-selected="false">{{ __('perkthime.profiliop') }}</a>
                            <a class="nav-item nav-link nav-itemprf" id="idfaturatprofili" data-toggle="tab" href="#furnitorfatura" role="tab" aria-controls="idfaturatprofili" aria-selected="false">{{ __('perkthime.faturatkl') }}</a>
                            <a class="nav-item nav-link nav-itemprf" id="idFaturat" data-toggle="tab" href="#taturattab" role="tab" aria-controls="idFaturat" aria-selected="false">{{ __('perkthime.pagesatkl') }}</a>
                        </div>
                    </nav>
                    <div class="tab-content">
                        {{-- Te dhenat --}}
                        <div class="tab-pane fade show active" id="profiltab" role="tabpanel" aria-labelledby="profilifurnitor">
                            <div class="row">
                                <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                    <div class="card">
                                        <div class="card-header kokatabele">
                                            {{ __('perkthime.balancatitullfurn') }}
                                        </div>
                                        <div class="card-body">
                                            <div class="card">
                                                <div class="card-body kardsraporte">
                                                    <div class="row">
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                            {{ __('perkthime.blctot') }} : 
                                                        </div>
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">                                                
                                                            @foreach ($shumatotale as $shumatotal)
                                                                <div class="row">
                                                                    <div class="col-md-12 vleraraportit">
                                                                        @if ($shumatotal->shumatotale != '')
                                                                            @formatoNumrin($shumatotal->shumatotale) {{$shumatotal->kodi}}
                                                                        @else
                                                                            @formatoNumrin(0)
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                            @if ($shumatotale->count() == 0)
                                                                <div class="row">
                                                                    <div class="vleraraportit" class="col-md-12">
                                                                        @formatoNumrin(0)
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card">
                                                <div class="card-body kardsraporte">
                                                    <div class="row">
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                            {{ __('perkthime.blcpg') }} : 
                                                        </div>
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                            @foreach ($shumapaguar as $shumapagua)
                                                                <div class="row">
                                                                    <div class="col-md-12 vleraraportitpg">
                                                                        @if ($shumapagua->shumapaguar != '')
                                                                            @formatoNumrin($shumapagua->shumapaguar) {{$shumapagua->kodi}}
                                                                        @else
                                                                            @formatoNumrin(0)
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                            @if ($shumapaguar->count() == 0)
                                                                <div class="row">
                                                                    <div class="vleraraportit" class="col-md-12">
                                                                        @formatoNumrin(0)
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card">
                                                <div class="card-body kardsraporte">
                                                    <div class="row">
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                            {{ __('perkthime.blcbxh') }} : 
                                                        </div>
                                                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                                            @foreach ($shumatotale as $shumatotal)
                                                                @foreach ($shumapaguar as $shumapagua)
                                                                    @if ($shumatotal->kodi == $shumapagua->kodi)
                                                                        <div class="row">
                                                                            <div class="col-md-12 vleraraportitppg">
                                                                                @formatoNumrin($shumatotal->shumatotale - $shumapagua->shumapaguar) {{$shumatotal->kodi}}
                                                                            </div>
                                                                        </div> 
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                            @if ($shumatotale->count() == 0)
                                                                <div class="row">
                                                                    <div class="vleraraportit" class="col-md-12">
                                                                        @formatoNumrin(0)
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 col-xl-8">
                                    {{-- Te dhenat --}}
                                    <div class="card" id="idtedhenatgjeneraliste" >
                                        <div class="card-header kokatabele">
                                            {{ __('perkthime.titulltedhenatgjnrlkl') }}
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="emertxb">{{ __('perkthime.emerop') }}</label>
                                                        <input id="emertxb" type="text" class="form-control" value="{{ $furnitori->emer}}" placeholder="{{ __('perkthime.emerop') }}" name= "emer" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
                                                        <input id="mbiemertxb" type="text" class="form-control" value="{{$furnitori->mbiemer}}" placeholder="{{ __('perkthime.mbiemrop') }}" name= "mbiemer" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="kompaniaxb">{{ __('perkthime.kompaniafnt') }}</label>
                                                        <input id="kompaniaxb" type="text" class="form-control" value="{{$furnitori->kompania}}" placeholder="{{ __('perkthime.kompaniafnt') }}" name= "kompania" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="niptitxb">{{ __('perkthime.niptiklj') }}</label>
                                                        <input id="niptitxb" type="text" class="form-control" value="{{$furnitori->nipti}}" placeholder="{{ __('perkthime.niptiklj') }}" name= "nipti" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                                        <input id="numer_telefonitxb" type="number" class="form-control" value="{{$furnitori->telefon}}" placeholder="{{ __('perkthime.nrtelop') }}" name= "numer_telefoni" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="qytetiprofiliklient">{{ __('perkthime.qytetiop') }}</label>
                                                        <input id="qytetiprofiliklient" type="text" class="form-control" value="{{$furnitori->qyteti}}" placeholder="{{ __('perkthime.qytetiop') }}" name= "qyteti" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
                                                        <input id="adresatxb" type="text" class="form-control" value="{{$furnitori->adresa}}" placeholder="{{ __('perkthime.adresaop') }}" name= "adresa" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                    <div class="form-group">
                                                        <label for="emailtxb">{{ __('perkthime.emailiprofil') }}</label>
                                                        <input id="emailtxb" type="text" class="form-control" value="{{$furnitori->email}}" placeholder="{{ __('perkthime.emailiprofil') }}" name= "email" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Edito te dhenat --}}
                                    <div class="card" id="editoprofilin" style="display: none;">
                                        <div class="card-header titullilartprup">
                                            {{ __('perkthime.tedhenatgjeneralistefurnitor') }}
                                        </div>
                                        <div class="card-body">
                                            <form class="needs-validation" method="POST" action="/furnitoret/perditesoprofil" autocomplete="off"> 
                                                @csrf 
                                                @method('patch')
                                                <div class="row">
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="emertxb">{{ __('perkthime.emerop') }}</label>
                                                            <input type="hidden" id="idefurnitorit" value="{{ $furnitori->id}}" name= "id">
                                                            <input id="emertxb" type="text" class="form-control" value="{{ $furnitori->emer}}" placeholder="{{ __('perkthime.emerop') }}" name= "emer">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
                                                            <input id="mbiemertxb" type="text" class="form-control" value="{{$furnitori->mbiemer}}" placeholder="{{ __('perkthime.mbiemrop') }}" name= "mbiemer">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="kompaniaxb">{{ __('perkthime.kompaniafnt') }}</label>
                                                            <input id="kompaniaxb" type="text" class="form-control" value="{{$furnitori->kompania}}" placeholder="{{ __('perkthime.kompaniafnt') }}" name= "kompania">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="niptitxb">{{ __('perkthime.niptiklj') }}</label>
                                                            <input id="niptitxb" type="text" class="form-control" value="{{$furnitori->nipti}}" placeholder="{{ __('perkthime.niptiklj') }}" name= "nipti">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                                            <input id="numer_telefonitxb" type="number" class="form-control" value="{{$furnitori->telefon}}" placeholder="{{ __('perkthime.nrtelop') }}" name= "telefon">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
                                                            <select name="id_qyteti" id="qytetiselect" class="form-control" value="{{ old('id_qyteti') }}">
                                                                @foreach ($qytetet as $qyteti)
                                                                    @if ($furnitori->id_qyteti == $qyteti->id)
                                                                        <option value="{{$qyteti->id}}" selected>{{$qyteti->qyteti}} </option>
                                                                    @else
                                                                        <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option> 
                                                                    @endif                                                                                            
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
                                                            <input id="adresatxb" type="text" class="form-control" value="{{$furnitori->adresa}}" placeholder="{{ __('perkthime.adresaop') }}" name= "adresa">
                                                        </div>
                                                    </div>
                                                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="emailtxb">{{ __('perkthime.emailiprofil') }}</label>
                                                            <input id="emailtxb" type="text" class="form-control" value="{{$furnitori->email}}" placeholder="{{ __('perkthime.emailiprofil') }}" name= "email">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <button id="butonisubm" type="submit" class="btn btn-warning float-right">{{ __('perkthime.perditesobtnopr') }}</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>  
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Faturat --}}
                        <div class="tab-pane fade" id="furnitorfatura" role="tabpanel" aria-labelledby="idfaturatprofili">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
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
                                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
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
                                    <table class="table table-striped" id="tabelafaturave" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th style="min-width: 120px;">{{ __('perkthime.aksione') }} </th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datakrijimit') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datapagimit') }}</th>
                                            <th>{{ __('perkthime.nrifatures') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.gjendjafat') }}</th>
                                            <th>{{ __('perkthime.shumatotale') }}</th>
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
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- transaksionet --}}
                        <div class="tab-pane fade" id="taturattab" role="tabpanel" aria-labelledby="idFaturat">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                            <div class="form-group">
                                                <label for="reportrange">{{ __('perkthime.filtromedate') }}</label>
                                                <div class="form-control" id="reportrangetransaksione" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                                    <i class="fa fa-calendar"></i>&nbsp;
                                                    <span></span> <i class="fa fa-caret-down"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <table class="table table-striped" id="tabelatrans" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.punonjesitransaksio') }}</th>
                                            <th>{{ __('perkthime.datapageses') }}</th>
                                            <th>{{ __('perkthime.nrfat') }}</th>
                                            <th >{{ __('perkthime.vleratrs') }}</th>
                                            <th>{{ __('perkthime.tipipagese') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.shenimetransa') }}</th>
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

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/furnitoret/fshijfature">        
        @csrf
        @method('delete')
    </form>

    <!-- Modal per te paguar faturen -->
    <div class="modal fade" id="idpaguajfaturen" tabindex="-1" role="dialog" aria-labelledby="titulmodalpaguajfaturen" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/furnitoret/paguajfaturen" autocomplete="off">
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
                                    <input id="pertupaguar" type="number" onClick="this.select();" step="0.00000001" value="{{ old('pertupaguar') }}" class="form-control" placeholder="{{ __('perkthime.pertupaguar') }}" name="pertupaguar" required>                                        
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
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModal()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary" >{{ __('perkthime.paguajfaturen') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    {{-- Forma per ta anulluar --}}
    <form id="formaperanullimin" method="POST" action="/furnitoret/anullofaturen">
        @csrf  
        @method('patch')
    </form>

    {{-- Forma per ta paguar --}}
    <form id="formapertepaguar" method="POST" action="/financa/paguajfaturen">        
        @csrf  
        @method('patch')
    </form>

    {{-- Forma per te rikthyer faturen e anulluar--}}
    <form id="formaperterikthyefanulluar" method="POST" action="/furnitoret/rikthefatureneanuluar">        
        @csrf  
        @method('patch')
    </form>

    {{-- Forma per te rikthyer faturen e paguar--}}
    <form id="formaperterikthyefpaguar" method="POST" action="/financa/rikthefaturenepaguar">        
        @csrf  
        @method('patch')
    </form>
    
@endsection

@section('scripts')

    <script>

        
        let tableFaturave;
        let tablePagesave;
        let idfurnitori = $("#idefurnitorit").val();
        $(function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            function faturat(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrange span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tableFaturave) {
                    tableFaturave.ajax.url("/furnitoret/listofaturatfurnitorit/" + idfurnitori+ "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val()).load();
                }
            }

            // Filtri per faturat.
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
            }, faturat);

            faturat(start, end);

            function pagesat(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrangetransaksione span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tablePagesave) {
                    tablePagesave.ajax.url("/furnitoret/listotransakfurnitor/" + idfurnitori + "/" + $('#startrange').val() + "/" + $('#endrange').val()).load();
                }
            }

            // Filtri per pagesat.
            $('#reportrangetransaksione').daterangepicker({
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
            }, pagesat);
            pagesat(start, end);
        });

		$(document).ready(function () {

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
                    url: "/furnitoret/listofaturatfurnitorit/" + idfurnitori+ "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val()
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
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listafaturavehyrese') }}',
                        title: '{{ __('perkthime.listafaturavehyrese') }}'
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
                        name: 'faturat_hyrese.id'
                    },
                    {
                        data: 'datakrijimit',
                        name: 'faturat_hyrese.created_at'
                    },
                    {
                        data: 'data_fatures',
                        name: 'faturat_hyrese.data_fatures'
                    },
                    {
                        data: 'numer_fature',
                        name: 'faturat_hyrese.numer_fature'
                    },
                    {
                        data: 'gjendja', 
                        name: 'gjendja'
                    },
                    {
                        data: 'shumatotale',
                        name: 'faturat_hyrese.total'
                    },
                    {
                        data: 'shumapaguar',
                        name: 'shumapaguar'
                    },
                    {
                        data: 'nentotalipatvsh',
                        name: 'faturat_hyrese.nentotal_patvsh'
                    },
                    {
                        data: 'nentotalimetvsh',
                        name: 'faturat_hyrese.nentotal'
                    },
                    {
                        data: 'kostotransporti',
                        name: 'faturat_hyrese.transporti'
                    },
                    {
                        data: 'zbritjeextra',
                        name: 'faturat_hyrese.zbritja_ekstra'
                    },
                    {
                        data: 'punonjes',
                        name: 'punonjesfilter'
                    },
                    {
                        data: 'shenime',
                        name: 'faturat_hyrese.shenime',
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

            // Kur zgjedhim me gjendje fature.
            $('#fitromegjendjefature').change(function (e) {
                tableFaturave.ajax.url("/furnitoret/listofaturatfurnitorit/" + idfurnitori + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefature').val()).load();
            });

            //Inicializon tabelen e transaksioneve
            tablePagesave = $('#tabelatrans').DataTable({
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
                ajax: { 
                    url: "/furnitoret/listotransakfurnitor/" + idfurnitori + "/" + $('#startrange').val() + "/" + $('#endrange').val()
                },
                order: [[ 2, "desc" ]],
                columnDefs: [
                    {
                        sortable: false, 
                        targets: [1, 6]
                    }
                ],        
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'faturat_hyrse_transaksione.id'
                    },
                    {
                        data: 'punonjes',
                        name: 'punonjesfilter'
                    },
                    { 
                        data: 'data_pageses', 
                        name: 'faturat_hyrse_transaksione.data_pageses'
                    },
                    {
                        data: 'numer_fature',
                        name: 'faturat_hyrese.numer_fature'
                    },
                    { 
                        data: 'shumapaguar', 
                        name: 'faturat_hyrse_transaksione.vlera'
                    },
                    {
                        data: 'pershkrimi_pageses',
                        name: 'para_tip_pagese.pershkrimi_pageses'
                    },
                    {
                        data: 'shenime',
                        name: 'faturat_hyrse_transaksione.shenime'
                    }
                ]
            });	

            $('#tabelatrans tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });
        
            // Shfaq fushen per te edituar profilin e furnitorit
			$('#btneditprf').click(function () {
				$('#idtedhenatgjeneraliste').hide();
				$('#editoprofilin').show();
			});

            // Shaq profilin e furnitorit
			$('#profilifurnitor').click(function () {
				$('#idtedhenatgjeneraliste').show();
				$('#editoprofilin').hide();
			});
		})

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
                url: "/furnitoret/shumaperpagese/" + id,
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

        // Kontrollon vleren e vendosur per to paguar.
        $('#pertupaguar').keyup(function(event) {
            $.ajax({
                url: "/furnitoret/kontrolloshumen",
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
        
    </script>
 
@endsection