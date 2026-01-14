@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">                
            <div class="page-content">
                <div class="card">
                    <div class="card-header">
                        <div class="row" style="width:100%;">
                            <div class="col-md-12 kokatabele">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.shtofaturendalese') }}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        @foreach ($errors->all() as $error)
                                            <div>{{$error}}</div>
                                        @endforeach
                                    </div>                                       
                                </div>
                            </div>
                        @endif
                        <form method="post" id="gjenerofaturenform" action="/klientet/prefaturen" autocomplete="off">
                            @csrf
                            <div class="row costum-row">
                                <div class="col-md-12">
                                    {{-- Logola fatures --}}
                                    {{-- <div class="row">
                                        <div class="col-md-12"> 
                                            <p style="text-align: center;">
                                                @foreach ($konfigurimet  as $knfigurimi)    
                                                    @if ($knfigurimi->tipi == 'logo_fature') 
                                                        <img src="{{asset('public/img/konfigurime/'.$knfigurimi->vlera)}}"  style="width: 200px;">                                           
                                                    @endif
                                                @endforeach
                                            </p>    
                                        </div>
                                    </div> --}}
                                    {{-- Infoemacionet e pergjithshme --}}
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="nrFatures">{{ __('perkthime.nrfatura') }}</label>
                                                <input type="number" name="nr_fatures" id="nrFatures" value="{{$nr_fature + 1}}" class="form-control" readonly="true">
                                            </div>
                                        </div>
                                        {{-- Dyqanet --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="iddyqani">{{ __('perkthime.plceemridyqanit') }}</label>
                                                <select id="iddyqani" name="id_dyqani" class="form-control">                                              
                                                    @foreach ($dyqanet  as $dyqani)
                                                        <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        {{-- Data e sotme --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="datasot">{{ __('perkthime.datalsh') }}</label>
                                                <input id="datasot" type="text" value="{{ date('d/m/Y') }}"  class="form-control" readonly="true">
                                            </div>
                                        </div>
                                        {{-- Data e leshimit --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="dataleshimit">{{ __('perkthime.datapag') }}</label>
                                                <input id="dataleshimit" type="date" name="data_leshimit" class="form-control" value="{{ old('data_leshimit') }}">
                                            </div>                
                                        </div>
                                        {{-- Monedha --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="idmonedha">{{ __('perkthime.monedhalgr') }}</label>
                                                <label class="float-right mr-2" for="kursi_kembimit">{{ __('perkthime.kursikembimit') }}</label>
                                                <div class="input-group mb-2">
                                                    <select id="idmonedha" name="id_monedhe" class="form-control" value="{{ old('id_monedhe') }}">
                                                        @foreach ($monedha as $key => $monedh)
                                                            <option value="{{$monedh->id}}">{{$monedh->kodi}} </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="input-group-append">
                                                        <input class="input-group-text" onClick="this.select();" style="max-width: 100px;" type="number" id="kursi_kembimit" name="kursi_kembimit">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Gjendja e fatures --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="gjendjafatures">{{ __('perkthime.gjendjafatures') }}</label>
                                                <select id="gjendjafatures" name="id_gjendje" class="form-control" value="{{ old('id_gjendje') }}">
                                                    @foreach ($gjendja as $key => $gjendje)
                                                        @if ($gjendje->id == 1)
                                                            <option selected value="{{$gjendje->id}}">{{$gjendje->gjendje}} </option>
                                                        @elseif ($gjendje->id == 3)
                                                            <option value="{{$gjendje->id}}">{{$gjendje->gjendje}} </option>
                                                        @endif                                                                                
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        {{-- Kur zgjedhim klientin --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group position-relative">
                                                <label for="klientifilter">{{ __('perkthime.klientifilter') }}</label>
                                                <input class="form-control" type="text" id="zgjithklientin" placeholder="{{ __('perkthime.zgjithklientin') }}" data-toggle="modal" data-target="#zgjidhklientmmodal" style="cursor: pointer" readonly>
                                                <input  type="hidden" id="id_klienti" name="id_klienti" value="">
                                                <span class="form-clear d-none"><i class="fa fa-times"></i></span>
                                            </div>
                                        </div>
                                        {{-- Menyra e pageses --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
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
                                </div>                   
                            </div>
                            <div class="row">
                                {{-- Informacionet e klientit --}}
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="font-weight-bold mb-1">{{ __('perkthime.infklientit') }}</p>                                    
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.emrikompanis') }}: </span><span id="idkompaniaf"></span></p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.niptiklj') }}: </span><span id="idniptif"></span></p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.tlffurni') }}: </span><span id="idnrtlff"></span></p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.emailfurn') }}: </span><span id="idemailf"></span></p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.adresafurn') }}: </span><span id="idadresf"></span></p>
                                </div>
                                {{-- Informacionet e biznesit --}}
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="font-weight-bold mb-1">{{ __('perkthime.infkompanis') }}</p>
                                    @foreach ($konfigurimet  as $knfigurimi)
                                        @if ($knfigurimi->tipi == 'subjekti_tregtar')    
                                            <p class="mb-1"><span class="text-muted">{{ __('perkthime.emrikompanis') }}: </span> {{$knfigurimi->vlera}}</p>                                       
                                        @endif
                                    @endforeach
                                    @foreach ($konfigurimet  as $knfigurimi)
                                        @if ($knfigurimi->tipi == 'nuis')    
                                            <p class="mb-1"><span class="text-muted">{{ __('perkthime.niptikompanis') }}: </span> {{$knfigurimi->vlera}}</p>                                        
                                        @endif
                                    @endforeach
                                    @foreach ($konfigurimet  as $knfigurimi)
                                        @if ($knfigurimi->tipi == 'telefon')    
                                            <p class="mb-1"><span class="text-muted">{{ __('perkthime.tlfkompanis') }}: </span>{{$knfigurimi->vlera}}</p>                                        
                                        @endif
                                    @endforeach
                                    @foreach ($konfigurimet  as $knfigurimi)
                                        @if ($knfigurimi->tipi == 'email')    
                                            <p class="mb-1"><span class="text-muted">{{ __('perkthime.emailkompanis') }}: </span> {{$knfigurimi->vlera}}</p>                                        
                                        @endif
                                    @endforeach
                                    @foreach ($konfigurimet  as $knfigurimi)
                                        @if ($knfigurimi->tipi == 'adresa')    
                                            <p class="mb-1"><span class="text-muted">{{ __('perkthime.adresakompanis') }}: </span>{{$knfigurimi->vlera}}</p>                                        
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            <br>
                            {{-- tabela fatures--}}
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="preventiv-row">
                                        <table class="table table-md table-responsive">
                                            <thead>
                                                <tr>
                                                    <th class="roundet-colona-pare" scope="col">{{ __('perkthime.artikulli') }}</th>
                                                    <th scope="col" style="min-width: 120px;">{{ __('perkthime.sasiamuajvbaze') }}</th>
                                                    <th class="sasiakonvertuese" scope="col">{{ __('perkthime.sasiamuajvkonvertuese') }}</th>
                                                    <th scope="col">{{ __('perkthime.cmimipatvshftr') }} <span id="cmimipatvshmonfat"></span></th>
                                                    <th scope="col">{{ __('perkthime.cmimiftr') }} <span id="cmimimonfat"></span></th>
                                                    <th scope="col">{{ __('perkthime.zbritjaftr') }} <span id="zbritjamonfat"> </span></th>
                                                    <th scope="col">{{ __('perkthime.totalipatvshtable') }} <span id="totalpatvshmonfat"></span></th>
                                                    <th scope="col">{{ __('perkthime.totalitable') }} <span id="totalmonfat"></span></th>
                                                    <th class="roundet-colona-fundit" scope="col">{{ __('perkthime.butonhiq') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody id="trupitabelesartikujid">
                                                <tr class="shtoartikuj" id="idshtoartikuj-0">
                                                    <td>
                                                        <div>
                                                            <input id="idartikull-0" type="hidden" name="id_artikulli[]">                                                            
                                                            <input class="form-control zgjidhartikullin" type="text" onclick="merrArtikujt(0)" id="zgjidhartikullin-0" placeholder="{{ __('perkthime.zgjidhartikulli') }}" required readonly>
                                                        </div>
                                                    </td>
                                                    <input type="hidden" id="rregullator" value="0">
                                                    <td>
                                                        <div class="form-group">
                                                            <div class="input-group">
                                                                <input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia[]" id="sasiaftrbaze-0" required onkeyup="merrSasineBaze(0)" value="0" >
                                                                <input id="idmaredhenja-0" type="hidden">
                                                                <div class="input-group-append">
                                                                    <input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesebaze-0" readonly="true">
                                                                </div>
                                                            </div>
                                                            <span class="spampersasine-0"></span>
                                                        </div>
                                                    </td>
                                                    <td class="sasiakonvertuese">
                                                        <div class="form-group">
                                                            <div class="input-group">
                                                                <input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia_konvertuese[]" id="sasiaftrkonveruese-0" required onkeyup="merrSasineKonvertuese(0)" value="0" >
                                                                <div class="input-group-append">
                                                                    <input type="text" class="input-group-text" style="max-width: 60px;" id="njesiamatesekonveruese-0" readonly="true">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" onClick="this.select();" name="cmimi_patvsh[]" value="0" step="0.00000001" id="cmimiartpatvsh-0" onkeyup="merrCmiminPatvsh(0)" required>
                                                            <input type="hidden" id="cmimiartall-0">
                                                            <input type="hidden" id="tvshartikull-0">
                                                            <input type="hidden" id="monedhaartikullit-0">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="number" class="form-control" onClick="this.select();" step="0.00000001" name="cmimi[]" value="0" id="cmimiart-0" required onkeyup="merrCmimin(0)">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="number" onClick="this.select();" step="0.00000001" class="form-control" value="0" name="zbritje[]" id="zbritjaftr-0" onkeyup="merrZbritjen(0)" required>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="number" class="form-control totalipatvshtable" onClick="this.select();" step="0.00000001" value="0" name="total_artikull_patvsh[]" id="totalvlerapatvsh-0" readonly="true" required>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="number" onClick="this.select();" step="0.00000001" class="form-control totalitable" value="0" name="total_artikull[]" id="totalvlera-0" readonly="true" required>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <button class="btn btn-danger" disabled><i class="fas fa-minus-circle"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div style="margin-top: -20px; margin-left: -5px;" class="row">
                                            <div class="col-md-12">
                                                <button type="button"  class="btn btn-success" onclick="shtoartikull()"><i class="fas fa-plus"></i></button>                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            {{-- Pas tabeles --}}
                            <div class="row">
                                <div class="col-xs-12 col-sm-8 col-md-9 col-lg-9 col-xl-9">
                                    <div class="card mt-4">
                                        <div class="card-header">
                                            <p class="font-weight-bold mb-0">{{ __('perkthime.lgrbankare') }}</p>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-sm table-responsive">
                                                <tbody>
                                                    <tr>
                                                        <th class="roundet-colona-pare" scope="col"><b>{{ __('perkthime.emribankes') }}</b></th>
                                                        <th scope="col"> <b>{{ __('perkthime.emrillog') }}</b></th>
                                                        <th scope="col"><b>{{ __('perkthime.iban') }}</b></th>
                                                        <th scope="col"><b>{{ __('perkthime.nrlloga') }}</b></th>
                                                        <th  class="roundet-colona-fundit" scope="col"><b>{{ __('perkthime.monedhall') }}</b></th>
                                                    </tr>
                                                    @foreach ($llogaritebankare as $llogariabankare)
                                                        <tr>
                                                            <td>{{ $llogariabankare->emri_bankes }}</td>
                                                            <td>{{ $llogariabankare->emri_llogaris }}</td>
                                                            <td>{{ $llogariabankare->iban }}</td>
                                                            <td>{{ $llogariabankare->nr_llogaris }}</td>
                                                            <td>{{ $llogariabankare->kodi }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="shenimetfature">{{ __('perkthime.shenimeftr') }}</label>
                                        <textarea id="shenimetfature" name="shenime" class="form-control col-md-4" value="{{ old('shenime') }}"></textarea>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-4 col-md-3 col-lg-3 col-xl-3">
                                    <div class="form-group mb-1">
                                        <label for="nentotali">{{ __('perkthime.nentotapatvshlift') }} <span id="nentotalpatvshmonedhe"></span> </label>
                                        <input type="number" id="nentotalipatvsh" name="nentotal_patvsh" class="form-control" value="0" readonly="true">
                                    </div>
                                    <div class="form-group mb-1">
                                        <label for="nentotali">{{ __('perkthime.nentotalift') }} <span id="nentotalmonedhe"></span> </label>
                                        <input type="number" onClick="this.select();" step="0.00000001"  id="nentotali" name="nentotal" class="form-control" value="0" readonly="true">
                                    </div>
                                    <div class="form-group mb-1">
                                        <label for="idzbritjeextra">{{ __('perkthime.zbritjaextra') }} <span id="zbritjaextramon"></span></label>
                                        <input type="number" onClick="this.select();" step="0.00000001"  class="form-control" value="0" name="zbritja_ekstra" id="idzbritjeextra" onkeyup="merrZbritjenEkstra()">
                                    </div>
                                    <div class="form-group mb-1">
                                        <label for="transporti">{{ __('perkthime.transporti') }} <span id="transportimon"></label>
                                        <input type="number" onClick="this.select();" step="0.00000001"  class="form-control" name="transporti" value="0" id="transporti" onkeyup="merrKostonTransportit()">
                                    </div>
                                    <div class="form-group mb-1">
                                        <label for="shumatotale">{{ __('perkthime.shumatotale') }} <span id="shumatotmon"></label>
                                        <input type="number" onClick="this.select();" step="0.00000001"  id="shumatotale" class="form-control" name="total" value="0" readonly="true">
                                    </div>
                                </div>
                            </div>
                            {{-- Marresi, punonjesi dhe biznesi --}}
                            <div class="row marresdhenes">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="marresifat" class="emrat-fusha1">{{ __('perkthime.marresifat') }}</label>
                                        <input id="marresifat" type="text" class="form-control1" value="" readonly="true">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    @if(!auth()->user()->hasRole('admin')) 
                                        <div class="form-group">
                                            <label for="operatorifat" class="emrat-fusha1">{{ __('perkthime.opertorift') }}</label>
                                            <input id="operatorifat" type="text" class="form-control1" value="{{Auth::user()->emer}} {{Auth::user()->mbiemer}}" readonly="true">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="kompaniaft" class="emrat-fusha1">{{ __('perkthime.kompania') }}</label>
                                        @foreach ($konfigurimet  as $knfigurimi)
                                            @if ($knfigurimi->tipi == 'subjekti_tregtar')
                                                <input id="kompaniaft" type="text" class="form-control1" value="{{$knfigurimi->vlera}}" readonly="true">
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            {{-- Butoni i shtimit --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="hidden" name="eshte_fiskale" id="eshtefiskaleid">
                                        <button id="gjenerofaturenbuton" type="button" onclick="gjeneroFaturen()" class="btn btn-primary float-right">
                                            {{ __('perkthime.shtofat') }}
                                        </button>
                                        @if (Auth::user()->fiskal_token)
                                            <button id="printofaturenbuton" type="button" onclick="fiskalizoFaturen()" class="btn float-right mr-2" style="background-color: #1c5376; color: #fff">
                                                {{ __('perkthime.printofaturenbtnfiskal') }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                    <table id="tabelaklientitperfilter" class="table table-hover" width="100%">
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

    <div id="qrcode"></div>

@endsection

@section('scripts')

    <script>

        // Mesazhi suksesit te fatures.
        @if (Session::has('mesazhfaturedalese'))
            let idFature = "@php echo Session::get('mesazhfaturedalese'); @endphp";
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
                    printoFaturen(idFature);
                    break;
                }
            });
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

        // Marrim konfigurimet.
        let konfigurimet = @php echo $konfigurimet; @endphp

        // Marrim llogarite bankare.
        let llogaritebankare = @php echo $llogaritebankare; @endphp

        // Marrim nga konfigurimet nese eshte lejuar te shfaqet sasia konvertuese apo jo.
        let sasiaKonvertuese = @php echo $konfigurimet[6]->vlera; @endphp

        let dyqanet = @php echo $dyqanet; @endphp

        if (sasiaKonvertuese ) {
            $('.sasiakonvertuese').show();
        } else {
            $('.sasiakonvertuese').hide();
        }

        // Variabel global per te kapur furnitorin
        let monedhat = [];

        let today = new Date().toISOString().split('T')[0];
        $('#dataleshimit').val(today)
        
        // Marrim ne nje vektor javascript monedhat.
        @foreach($monedha as $monedh) 
            monedhat.push({
                id: @php echo $monedh->id @endphp,
                kursi_kembimit: @php echo $monedh->kursi_kembimit @endphp,
                kodi: '@php echo $monedh->kodi @endphp'
            })
        @endforeach

        $(document).ready(function () {

            let tabelaKlienteve;
            let tabelaArtikujve;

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

            // Vendosim ne sistem monedhen qe eshte ruajtur ne locastorge.
            if (localStorage.getItem("monedhazgjedhur")) { 
                let merrMonedhen = monedhat.find(monedha => {return monedha.id == localStorage.getItem("monedhazgjedhur")});
                $('.monedha-zgjedhur').html(merrMonedhen ? merrMonedhen.kodi : monedhat[0].kodi);
                $('#idmonedha').val(merrMonedhen ? merrMonedhen.id : monedhat[0].id);
            } else {
                $('#idmonedha').val(monedhat[0].id);
                $('.monedha-zgjedhur').html(monedhat[0].kodi);
                localStorage.setItem("monedhazgjedhur", monedhat[0].id);
            }

            monedhat.forEach(mon => {
                if($('#idmonedha').val() == mon.id) {
                    $('#nentotalmonedhe').html(mon.kodi);
                    $('#nentotalpatvshmonedhe').html(mon.kodi);
                    $('#cmimimonfat').html(mon.kodi);
                    $('#cmimipatvshmonfat').html(mon.kodi);
                    $('#zbritjamonfat').html(mon.kodi);
                    $('#totalpatvshmonfat').html(mon.kodi);
                    $('#totalmonfat').html(mon.kodi);
                    $('#zbritjaextramon').html(mon.kodi);
                    $('#transportimon').html(mon.kodi);
                    $('#shumatotmon').html(mon.kodi);
                    $('#kursi_kembimit').val(mon.kursi_kembimit);
                    if (mon.kodi == 'ALL') {
                        $('#kursi_kembimit').prop('readonly', true);                        
                    }
                }
            });

            // Kur ndryshjme monedhen.
            $('#idmonedha').change(function (e) {
                localStorage.setItem("monedhazgjedhur", $('#idmonedha').val());
                // Marrim monedhen.
                let merrMonedhen = monedhat.find(monedha => {return monedha.id == $('#idmonedha').val()});
                $('#nentotalmonedhe').html(merrMonedhen.kodi);
                $('#nentotalpatvshmonedhe').html(merrMonedhen.kodi);
                $('#cmimipatvshmonfat').html(merrMonedhen.kodi);
                $('#cmimimonfat').html(merrMonedhen.kodi);
                $('#zbritjamonfat').html(merrMonedhen.kodi);
                $('#totalpatvshmonfat').html(merrMonedhen.kodi);
                $('#totalmonfat').html(merrMonedhen.kodi);
                $('#zbritjaextramon').html(merrMonedhen.kodi);
                $('#transportimon').html(merrMonedhen.kodi);
                $('#shumatotmon').html(merrMonedhen.kodi);
                $('#kursi_kembimit').val(merrMonedhen.kursi_kembimit);

                if (merrMonedhen.kodi == 'ALL') {
                    $('#kursi_kembimit').prop('readonly', true);                        
                } else {
                    $('#kursi_kembimit').prop('readonly', false);
                }
                // Marrim artikujt.
                let artikujt = document.getElementsByClassName('shtoartikuj');
                for (const artikulli of artikujt) {
                    let x = artikulli.id.split('-')[1];
                    let vleratvsh = $('#tvshartikull-'+x+'').val();
                    let cmimi = ($('#cmimiartall-'+x+'').val() / merrMonedhen.kursi_kembimit);
                    let sasia = $('#sasiaftrbaze-'+x+'').val();
                    let zbritje = $('#zbritjaftr-'+x+'').val();
                    $('#cmimiartpatvsh-'+x).val((cmimi / (1 + (vleratvsh / 100))).toFixed(2));
                    $('#cmimiart-'+x+'').val(cmimi.toFixed(2));
                    $('#totalvlerapatvsh-'+x+'').val(((sasia * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                    $('#totalvlera-'+x+'').val((sasia * cmimi - zbritje).toFixed(2));
                }
                llogaritja();
            });

            // Kur ndryshojme kursin e kembimit.
            $('#kursi_kembimit').keyup(function(event) {
                // Marrim artikujt.
                let artikujt = document.getElementsByClassName('shtoartikuj');
                for (const artikulli of artikujt) {
                    let x = artikulli.id.split('-')[1];
                    let merrMonedhenNeShitje = monedhat.find(monedha => {return monedha.id == $('#idmonedha').val()});

                    if (merrMonedhenNeShitje.kodi != $('#monedhaartikullit-'+x+'').val()) {
                        let vleratvsh = $('#tvshartikull-'+x+'').val();
                        let cmimi = ($('#cmimiartall-'+x+'').val() / $('#kursi_kembimit').val());
                        let sasia = $('#sasiaftrbaze-'+x+'').val();
                        let zbritje = $('#zbritjaftr-'+x+'').val();
                        $('#cmimiart-'+x+'').val(cmimi.toFixed(2));
                        $('#cmimiartpatvsh-'+x).val((cmimi / (1 + (vleratvsh / 100))).toFixed(2));
                        $('#totalvlerapatvsh-'+x+'').val(((sasia * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                        $('#totalvlera-'+x+'').val((sasia * cmimi - zbritje).toFixed(2));
                    }
                }
                llogaritja();
            });

            // Kur ndryshojme gjendjen e fatures.
            $('#gjendjafatures').change(function (e) {
                if ($('#gjendjafatures').val() == 3) {
                    $('#containetmenyrepagese').show();
                }

                if ($('#gjendjafatures').val() == 1) {
                    $('#containetmenyrepagese').hide();
                }
            });

            // Kur zgjedhim dyqanin ose e nderrojme formatojme formen e shitjes.
            $('#iddyqani').change(async function (e) {
                document.getElementById("overlay").style.display = "block";
                $('.shtoartikuj').remove();
                $('#myUL').html('');
                document.getElementById("trupitabelesartikujid").innerHTML = '<tr class="shtoartikuj" id="idshtoartikuj-0"><td><div class="form-group"><input id="idartikull-0" type="hidden" name="id_artikulli[]"><input class="form-control zgjidhartikullin" type="text" id="zgjidhartikullin-0" onclick="merrArtikujt(0)" placeholder="{{ __('perkthime.zgjidhartikulli') }}" required readonly></div></td><input type="hidden" id="rregullator" value="0"><td><div class="form-group"><div class="input-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control" id="sasiaftrbaze-0" name="sasia[]" required onkeyup="merrSasineBaze(0)" value="0" ><input id="idmaredhenja-0" type="hidden"><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesebaze-0" readonly="true"></div></div><span class="spampersasine-0"></span></div></td><td class="sasiakonvertuese"><div class="form-group"><div class="input-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia_konvertuese[]" id="sasiaftrkonveruese-0" onkeyup="merrSasineKonvertuese(0)" value="0" ><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesekonveruese-0" readonly="true"></div></div></div></td><td><div><input type="text" class="form-control" onClick="this.select();" name="cmimi_patvsh[]" step="0.00000001" value="0" id="cmimiartpatvsh-0" onkeyup="merrCmiminPatvsh(0)" required></div></td><td><div><input type="number" class="form-control" onClick="this.select();" step="0.00000001" name="cmimi[]" value="0" id="cmimiart-0" required onkeyup="merrCmimin(0)" ><input type="hidden" id="cmimiartall-0"><input type="hidden" id="tvshartikull-0"><input type="hidden" id="monedhaartikullit-0"></div></td><td><div><input type="number" class="form-control" onClick="this.select();" step="0.00000001" value="0" name="zbritje[]" id="zbritjaftr-0" onkeyup="merrZbritjen(0)" required></div></td><td><div><input type="number" class="form-control totalipatvshtable" onClick="this.select();" step="0.00000001" value="0" name="total_artikull_patvsh[]" id="totalvlerapatvsh-0" readonly="true" required></div></td><td><div><input type="number" class="form-control totalitable" onClick="this.select();" step="0.00000001" value="0" name="total_artikull[]" id="totalvlera-0" readonly="true" required></div></td><td><div><button class="btn btn-danger" onclick="shtoartikull()" disabled><i class="fas fa-minus-circle"></i></button></div></td></tr>';
                localStorage.setItem("dyqanizgjedhur", $('#iddyqani').val());
                await tabelaKlienteve.ajax.url("/klientet/filtroklientet/" + localStorage.getItem("dyqanizgjedhur")).load();
                await tabelaArtikujve.ajax.url("/klientet/merrartikujt/" + localStorage.getItem("dyqanizgjedhur") + '/0').load();
                if (sasiaKonvertuese) {
                    $('.sasiakonvertuese').show();
                } else {
                    $('.sasiakonvertuese').hide();
                }
                document.getElementById("overlay").style.display = "none";
            });

            // Inicializon tabelen e klienteve per filter.
            tabelaKlienteve = $('#tabelaklientitperfilter').DataTable({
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
                        data: 'qyteti',
                        name: 'klientet.qyteti'
                    }
                ]
            });

            // Kur klikojme nje klinent
            $('#tabelaklientitperfilter tbody').on( 'click', 'tr', function () {
                let klienti = tabelaKlienteve.row( this ).data();
                $('#zgjithklientin').val(klienti.emer+ ' '+klienti.mbiemer );
                $('#id_klienti').val(klienti.id);
                $('#idkompaniaf').html(klienti.kompania);
                $('#idniptif').html(klienti.nipti);
                $('#idnrtlff').html(klienti.telefon);
                $('#idemailf').html(klienti.email);
                $('#idadresf').html(klienti.adresa);
                $('#marresifat').val(klienti.emer+ ' '+klienti.mbiemer );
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

            // Inicializon tabelen e artikujve per filter.
            tabelaArtikujve = $('#tabelaartikullitperfilter').DataTable({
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
                    url: "/klientet/merrartikujt/" + localStorage.getItem("dyqanizgjedhur") + '/0'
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
                $('#tvshartikull-'+x).val(artikulli.vleratvsh);

                $('#monedhaartikullit-'+x).val(artikulli.kodi);
                let merrMonedhenNeShitje = monedhat.find(monedha => {return monedha.id == $('#idmonedha').val()});

                let llogaritCmiminNeAll = 0;
                let llogaritjaCmimit = 0;
                if (artikulli.kodi != merrMonedhenNeShitje.kodi) {
                    llogaritCmiminNeAll = artikulli.cmimi_ref_dalje * artikulli.kursi_kembimit;
                    llogaritjaCmimit = llogaritCmiminNeAll / $('#kursi_kembimit').val();
                } else {
                    llogaritCmiminNeAll = artikulli.cmimi_ref_dalje * $('#kursi_kembimit').val();
                    llogaritjaCmimit = artikulli.cmimi_ref_dalje;
                }
                $('#cmimiartall-'+x+'').val(llogaritCmiminNeAll);
                $('#cmimiart-'+x+'').val(llogaritjaCmimit.toFixed(2));
                $('#cmimiartpatvsh-'+x+'').val((llogaritjaCmimit / (1 + (artikulli.vleratvsh / 100))).toFixed(2));
                $('#sasiaftrkonveruese-'+x+'').val(1 / artikulli.maredhenja);
                $('#sasiaftrbaze-' + x).val(1);
                $('#idmaredhenja-'+x+'').val(artikulli.maredhenja);
                $('#njesiamatesebaze-'+x+'').val(artikulli.simboli);
                $('#njesiamatesekonveruese-'+x+'').val(artikulli.simboli_furnizim);
                $('#totalvlerapatvsh-'+x+'').val((llogaritjaCmimit / (1 + (artikulli.vleratvsh / 100))).toFixed(2));
                $('#totalvlera-'+x+'').val((llogaritjaCmimit).toFixed(2));
                llogaritja();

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

            // Vendos ose heq mundesin per te hequr klientin nga inputi.
            $('.position-relative :input').on('keydown focus', function() {
                if ($(this).val().length > 0) {
                    $(this).nextAll('.form-clear').removeClass('d-none');
                }
            }).on('keydown keyup blur', function() {
                if ($(this).val().length === 0) {
                    $(this).nextAll('.form-clear').addClass('d-none');
                }
            });
            $('.form-clear').on('click', function() {
                $(this).addClass('d-none').prevAll(':input').val('');
                $('#id_klienti').val("");
                $('#idkompaniaf').html("");
                $('#idniptif').html("");
                $('#idnrtlff').html("");
                $('#idemailf').html("");
                $('#idadresf').html("");
                $('#marresifat').val("");
            });

        });

        // Mbyll modalin per te listuar artikujt dhe per te zgjedhur nje per shitje.
        function anulloFiltriminEArtikullit() {
            $('#zgjidhartikullmmodal').modal('hide');
        }

        // Mbyll modalin per te listuar klientet dhe per te zgjedhur nje per shitje.
        function anulloFiltriminEKlientit() {
            $('#zgjidhklientmmodal').modal('hide');
        }

        // Tabela.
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
            $('#idshtoartikuj-'+merrIndeksinMeTeMadh+'').after('<tr class="shtoartikuj" id="idshtoartikuj-'+y+'"><td><div  id="tabelartikuj"><input id="idartikull-'+y+'" type="hidden" name="id_artikulli[]"><input class="form-control zgjidhartikullin" type="text" id="zgjidhartikullin-'+y+'" onclick="merrArtikujt('+y+')" placeholder="{{ __('perkthime.zgjidhartikulli') }}" class="form-control" readonly required></div></td><td><div class="form-group"><div class="input-group"><input id="idmaredhenja-'+y+'" type="hidden"><input type="number" class="form-control" onClick="this.select();" step="0.00000001" id="sasiaftrbaze-'+y+'" name="sasia[]" required onkeyup="merrSasineBaze('+y+')" value="0"><div class="input-group-append"><input class="input-group-text" style="max-width: 60px;" type="text" id="njesiamatesebaze-'+y+'" readonly="true"></div></div><span class="spampersasine-'+y+'"></span></div></td><td class="sasiakonvertuese"><div class="form-group"><div class="input-group"><input type="number" onClick="this.select();" step="0.00000001" class="form-control" name="sasia_konvertuese[]" id="sasiaftrkonveruese-'+y+'" required onkeyup="merrSasineKonvertuese('+y+')" value="0" ><div class="input-group-append"><input type="text" class="input-group-text" style="max-width: 60px;" id="njesiamatesekonveruese-'+y+'" readonly="true"></div></div></div></td><td><div><input type="text" class="form-control" onClick="this.select();" name="cmimi_patvsh[]" step="0.00000001" value="0" id="cmimiartpatvsh-'+y+'" onkeyup="merrCmiminPatvsh('+y+')" required></div></td><td><div><input type="number" onClick="this.select();" step="0.00000001" class="form-control" value="0" id="cmimiart-'+y+'" required name="cmimi[]" onkeyup="merrCmimin('+y+')" ><input type="hidden" id="cmimiartall-'+y+'"><input type="hidden" id="tvshartikull-'+y+'"><input type="hidden" id="monedhaartikullit-'+y+'"></div></td><td><div><input type="number" onClick="this.select();" step="0.00000001" class="form-control" value="0" name="zbritje[]" id="zbritjaftr-'+y+'" onkeyup="merrZbritjen('+y+')" required></div></td><td><div><input type="number" class="form-control totalipatvshtable" onClick="this.select();" step="0.00000001" value="0" name="total_artikull_patvsh[]" id="totalvlerapatvsh-'+y+'" readonly="true" required></div></td><td><div><input type="number" onClick="this.select();" step="0.00000001" class="form-control totalitable" value="0" name="total_artikull[]" id="totalvlera-'+y+'" readonly="true" required></div></td><td><div><button type="button" class="btn btn-danger float-right" onclick="hiqartikull('+y+')"><i class="fas fa-minus-circle"></i></button></div></td></tr>');
            if (sasiaKonvertuese ) {
                $('.sasiakonvertuese').show();
            } else {
                $('.sasiakonvertuese').hide();
            }
            rregullator ++;
            $('#rregullator').val(rregullator);
        }

        // Tabela.
        // Kur klikojme imputin e artikullit, shfaqim pese artikujt e pare si parazgjedhje.
        function merrArtikujt(x) {
            $('#zgjidhartikullmmodal').modal('show');
            $('#ruajindexartikullin').val(x);
        }

        // Tabela.
        // Kur vendosim sasine baze te artikullit.
        function merrSasineBaze(index) {

            let idArtikull = $('#idartikull-'+index+'').val();
            let sasia = $('#sasiaftrbaze-'+index+'').val();
            let maredhenja = $('#idmaredhenja-'+index+'').val();
            $('#sasiaftrkonveruese-'+index+'').val(sasia / maredhenja);
            let vleratvsh = $('#tvshartikull-'+index+'').val();

            if (idArtikull != "") {

                $.ajax({
                    url: "/klientet/kontrollosasine",
                    method: 'GET',
                    data:{id: idArtikull, sasia: sasia, idDyqani: $('#iddyqani').val()},
                    success: function(data) {
                        if (data == 1) {
                            $('.spampersasine-'+index+'').html('');
                            let cmimi = $('#cmimiart-'+index+'').val();
                            let zbritje = $('#zbritjaftr-'+index+'').val();
                            $('#totalvlerapatvsh-'+index+'').val(((sasia * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                            $('#totalvlera-'+index+'').val((sasia * cmimi - zbritje).toFixed(2));
                            llogaritja();
                        } else {
                            let cmimi = $('#cmimiart-'+index+'').val();
                            let zbritje = $('#zbritjaftr-'+index+'').val()
                            $('#totalvlerapatvsh-'+index+'').val(((sasia * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                            $('#totalvlera-'+index+'').val((sasia * cmimi - zbritje).toFixed(2));
                            $('.spampersasine-'+index+'').html(' <strong class="switalert">{{ __('perkthime.spamsasipamjaftueshme') }}</strong>');
                            llogaritja();
                        }
                    }
                });
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#sasiaftrbaze-'+index+'').val(1);
            }
        }

        // Tabeia.
        // Kur vendosim sasine konvertuese te artikullit.
        function merrSasineKonvertuese(index) {

            let idArtikull = $('#idartikull-'+index+'').val();
            let sasiakonvertuese = $('#sasiaftrkonveruese-'+index+'').val();
            let maredhenja = $('#idmaredhenja-'+index+'').val();
            let vleratvsh = $('#tvshartikull-'+index+'').val();
            $('#sasiaftrbaze-'+index+'').val(sasiakonvertuese * maredhenja);
            let sasiabaze = $('#sasiaftrbaze-'+index+'').val();

            if (!idArtikull == "") {

                $.ajax({
                    url: "/klientet/kontrollosasine",
                    method: 'GET',
                    data:{id: idArtikull, sasia: sasiabaze, idDyqani: $('#iddyqani').val()},
                    success: function(data) {
                        if (data == 1) {
                            $('.spampersasine-'+index+'').html('');
                            let cmimi = $('#cmimiart-'+index+'').val();
                            let zbritje = $('#zbritjaftr-'+index+'').val();
                            $('#totalvlerapatvsh-'+index+'').val(((sasiabaze * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                            $('#totalvlera-'+index+'').val((sasiabaze * cmimi - zbritje).toFixed(2));
                            llogaritja();
                        } else {
                            let cmimi = $('#cmimiart-'+index+'').val();
                            let zbritje = $('#zbritjaftr-'+index+'').val();
                            $('#totalvlerapatvsh-'+index+'').val(((sasiabaze * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                            $('#totalvlera-'+index+'').val((sasiabaze * cmimi - zbritje).toFixed(2));
                            $('.spampersasine-'+index+'').html(' <strong class="switalert">{{ __('perkthime.spamsasipamjaftueshme') }}</strong>');
                            llogaritja();
                        }
                    }
                });

            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#sasiaftrbaze-'+index+'').val(1);
                llogaritja();
            }            
        }

        // Tabela.
        // Kur vendosim cmimin e artikullit.
        function merrCmimin(index) {

            let idArtikull = $('#idartikull-'+index+'').val();
            let vleratvsh = $('#tvshartikull-'+index+'').val();
            if (!idArtikull == "") {
                let sasia = $('#sasiaftrbaze-'+index+'').val();
                let cmimi = $('#cmimiart-'+index+'').val();
                let zbritje = $('#zbritjaftr-'+index+'').val();
                $('#cmimiartall-'+index+'').val(cmimi * $('#kursi_kembimit').val());
                $('#cmimiartpatvsh-'+index).val((cmimi / (1 + (vleratvsh / 100))).toFixed(2));
                $('#totalvlerapatvsh-'+index+'').val(((sasia * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                $('#totalvlera-'+index+'').val((sasia * cmimi - zbritje).toFixed(2));
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#cmimiart-'+index+'').val(0);
            }
            llogaritja();
        }

        // Tabela.
        // Kur vendosim cmimin e artikullit pa tvsh.
        function merrCmiminPatvsh(index) {

            let idArtikull = $('#idartikull-'+index+'').val();
            let vleratvsh = $('#tvshartikull-'+index+'').val();
            if (!idArtikull == "") {
                let sasia = $('#sasiaftrbaze-'+index+'').val();
                let cmimiartpatvsh = $('#cmimiartpatvsh-'+index+'').val();
                let zbritje = $('#zbritjaftr-'+index+'').val();
                let cmimi = cmimiartpatvsh * (1 + (vleratvsh / 100))
                $('#cmimiart-'+index).val(cmimi.toFixed(2));
                $('#cmimiartall-'+index+'').val(cmimi * $('#kursi_kembimit').val());
                $('#totalvlerapatvsh-'+index+'').val(((sasia * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                $('#totalvlera-'+index+'').val((sasia * cmimi - zbritje).toFixed(2));
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#cmimiart-'+index+'').val(0);
            }
            llogaritja();
        }

        // Tabela.
        // Kur vendosim zbritjen e artikullit.
        function merrZbritjen(index) {

            let idArtikull = $('#idartikull-'+index+'').val();
            let vleratvsh = $('#tvshartikull-'+index+'').val();
            if (!idArtikull == "") {
                let sasia = $('#sasiaftrbaze-'+index+'').val();
                let cmimi = $('#cmimiart-'+index+'').val()
                let zbritje = $('#zbritjaftr-'+index+'').val();
                $('#totalvlerapatvsh-'+index+'').val(((sasia * cmimi - zbritje) / (1 + (vleratvsh / 100))).toFixed(2));
                $('#totalvlera-'+index+'').val((sasia * cmimi - zbritje).toFixed(2));
            } else {
                alert('Ju lutem zgjidhni me pare artikullin!');
                $('#zbritjaftr-'+index+'').val(0);
            }
            llogaritja();
        }

        // Tabela.
        // Kur klikojme butonin me simbolin 'minus'.
        function hiqartikull(x) {
            $('#idshtoartikuj-'+x+'').remove();
            llogaritja();
        }

        // Input bazik i fatures
        // Kur vendosim zbritjen ekstra
        function merrZbritjenEkstra() {
            llogaritja();
        }

        // Input bazik i fatures
        // Kur vendosim koston e transportit
        function merrKostonTransportit() {
            llogaritja();
        }

        // Kryen llogaritjet.
        function llogaritja() {
            
            let totalfature = document.getElementsByClassName("totalitable");
            let totalpatvshfature = document.getElementsByClassName("totalipatvshtable");
            let shuma = 0;
            let shumapatvsh = 0;
            for (let index = 0; index < totalfature.length; index++) {
                shuma += parseFloat(totalfature[index].value);
                shumapatvsh += parseFloat(totalpatvshfature[index].value);
            }
            let zbritjeextra = $('#idzbritjeextra').val();
            let transporti = $('#transporti').val();

            if (zbritjeextra == "") {
                zbritjeextra = 0
            }

            if (transporti == "") {
                transporti = 0
            }
            let totalshuma = parseFloat(shuma) - parseFloat(zbritjeextra) + parseFloat(transporti);
            $('#nentotalipatvsh').val(shumapatvsh.toFixed(2));
            $('#nentotali').val(shuma.toFixed(2));
            $('#shumatotale').val(totalshuma.toFixed(2));
        }

        // Gjeneron faturen.
        function gjeneroFaturen() {
            $('#eshtefiskaleid').val(false);
            $('#gjenerofaturenbuton').prop('disabled', true);
            $('#printofaturenbuton').prop('disabled', true);
            $('#gjenerofaturenform').submit();
        }

        // Fiskalizon faturen.
        function fiskalizoFaturen() {
            $('#eshtefiskaleid').val(true);
            $('#gjenerofaturenbuton').prop('disabled', true);
            $('#printofaturenbuton').prop('disabled', true);
            $('#gjenerofaturenform').submit();
        }

        // PER PRINTIMIN E FATURES.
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
                url: "/klientet/merrfaturenmeid/" + idFature,
                method: 'GET',
                success: async function(data) {
                    // Marrim gjendjen e faturen.
                    let gjendja = "";
                    if (data.fatura.id_gjendje == 1) gjendja = "{{ __('perkthime.statusgjendjefaturepapaguar') }}";
                    else if(data.fatura.id_gjendje == 2) gjendja = "{{ __('perkthime.statusgjendjefaturepjeserisht') }}";
                    else if(data.fatura.id_gjendje == 3) gjendja = "{{ __('perkthime.statusgjendjefaturepaguar') }}";
                    else if(data.fatura.id_gjendje == 4) gjendja = "{{ __('perkthime.statusgjendjefatureanulluar') }}";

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
                                ${GetQrcodeHtml}
                                <div style="text-align: center; display: flex; flex-direction: column; margin-top: -10px;">
                                    <h3 style="text-transform: uppercase;">{{ __('perkthime.titullifaturenshitje') }}</h3>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; padding: 0px;">
                                    <div>
                                        <table style="width: 100%;">
                                            <tr><td>{{ __('perkthime.nrfatura') }}</td><td>${data.fatura.numer_fature}</td></tr>
                                            <tr><td>{{ __('perkthime.dyqani') }}</td><td>${data.fatura.dyqani}</td></tr>
                                            <tr><td>{{ __('perkthime.datalsh') }}</td><td>${moment(data.fatura.created_at).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.datapag') }}</td><td>${moment(data.fatura.data_fatures).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.monedhalgr') }}</td><td>${data.fatura.kodi}</td></tr>
                                            <tr><td>{{ __('perkthime.gjendjafatures') }}</td><td>${gjendja}</td></tr>
                                        </table>
                                    </div>
                                    <div></div>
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
                                        <div>{{ __('perkthime.nentotapatvshlift') }}: ${formatPrice(data.fatura.nentotal_patvsh)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.nentotalift') }}: ${formatPrice(data.fatura.nentotal)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.zbritjaextra') }}: ${formatPrice(data.fatura.zbritja_ekstra)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.transporti') }}: ${formatPrice(data.fatura.transporti)} ${data.fatura.kodi}</div>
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

    <style>
        /* Per filtrin e datatable. */
        .dataTables_filter {
            display: none;
        }

        .zgjidhartikullin {
            cursor: pointer;
        }
    </style>
 
@endsection