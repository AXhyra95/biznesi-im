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
                                {{ __('perkthime.shikofaturendalese') }}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="perprint">
                            <div class="row costum-row">
                                <div class="col-md-12">
                                    {{-- Logoja e fatures. --}}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p style="text-align: center;">
                                                @foreach ($konfigurimet  as $knfigurimi)
                                                    @if ($knfigurimi->tipi == 'logo_fature')
                                                        <img src="{{asset('public/img/konfigurime/'.$knfigurimi->vlera)}}" alt="" style="width: 200px;">
                                                    @endif
                                                @endforeach
                                            </p>    
                                        </div>
                                    </div>
                                    {{-- Informacionet e pergjithshme te fatures --}}
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="nrFatures">{{ __('perkthime.nrfatura') }}</label>
                                                <input type="number" value="{{$fatura->numer_fature}}" class="form-control" readonly="true">
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="dyqani">{{ __('perkthime.dyqani') }}</label>
                                                <input type="text" value="{{$fatura->dyqani}}" class="form-control" readonly="true">
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="datasot">{{ __('perkthime.datalsh') }}</label>
                                                <input id="datasot" type="text" value="{{date('d/m/Y', strtotime($fatura->created_at))}}"  class="form-control" readonly="true">
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="dataleshimit">{{ __('perkthime.datapag') }}</label>
                                                <input id="dataleshimit" type="date" name="data_leshimit" class="form-control" value="{{ $fatura->data_fatures }}" readonly="true">
                                            </div>                
                                        </div>
                                        {{-- Monedha --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="monedhafoatures">{{ __('perkthime.monedhalgr') }}</label>
                                                <label class="float-right mr-2" for="kursi_kembimit">{{ __('perkthime.kursikembimit') }}</label>
                                                <div class="input-group mb-2">
                                                    <input id="monedhafoatures" type="text" class="form-control" value="{{ $fatura->kodi }}" readonly="true">
                                                    <div class="input-group-append">
                                                        <input class="input-group-text" style="max-width: 100px;" type="number" id="kursi_kembimit" value="{{ $fatura->kursi_kembimit }}" readonly="true">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Gjendja e fatures --}}
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                            <div class="form-group">
                                                <label for="gjendjafatures">{{ __('perkthime.gjendjafatures') }}</label>
                                                <div class="form-group">
                                                    <input id="gjendjafatures" type="text" class="form-control" value="{{ $fatura->gjendje }}" readonly="true">
                                                </div>
                                            </div>                
                                        </div>
                                    </div>
                                </div>                   
                            </div>
                            <br>
                            <div class="row">
                                {{-- Informacionet e klientit --}}
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <p class="font-weight-bold mb-1">{{ __('perkthime.infklientit') }}</p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.emrikompanis') }}: </span>{{$klienti ? $klienti->emer : ""}} {{$klienti ? $klienti->mbiemer : ""}}</p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.niptiklj') }}: </span> {{$klienti ? $klienti->nipti : ""}}</p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.tlffurni') }}: </span> {{$klienti ? $klienti->telefon : ""}}</p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.emailfurn') }}: </span> {{$klienti ? $klienti->email : ""}}</p>
                                    <p class="mb-1"><span class="text-muted">{{ __('perkthime.adresafurn') }}: </span> {{$klienti ? $klienti->adresa : ""}}</p>
                                </div>
                                {{-- informacionet e biznesit. --}}
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 text-left">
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
                            {{-- tabela fatures--}}
                            <div class="row">            
                                <div class="col-md-12">            
                                    <div class="row">            
                                        <div class="col-md-12">
                                            <div id="preventiv-row">            
                                                <table class="table table-md table-responsive">
                                                    <thead>
                                                        <tr>
                                                            <th class="roundet-colona-pare" scope="col">{{ __('perkthime.artikulli') }}</th>
                                                            <th scope="col" style="min-width: 120px;">{{ __('perkthime.sasiamuajvbaze') }}</th>
                                                            <th class="sasiakonvertuese" scope="col">{{ __('perkthime.sasiamuajvkonvertuese') }}</th>
                                                            <th scope="col">{{ __('perkthime.cmimipatvshftr') }} {{ $fatura->kodi }}</th>
                                                            <th scope="col">{{ __('perkthime.cmimiftr') }} {{ $fatura->kodi }}</th>
                                                            <th scope="col">{{ __('perkthime.zbritjaftr') }} {{ $fatura->kodi }}</th>
                                                            <th scope="col">{{ __('perkthime.totalipatvshtable') }} {{ $fatura->kodi }}</th>
                                                            <th class="roundet-colona-fundit" scope="col">{{ __('perkthime.totalitable') }} {{ $fatura->kodi }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($artikujt as $artikulli)
                                                            <tr class="shtoartikuj">
                                                                <td>
                                                                    <div>
                                                                        <input class="form-control " type="text" value="{{$artikulli->artikulli}}" readonly="true">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <input type="text" step="0.00000001" class="form-control" value="{{$artikulli->sasia}}" readonly="true">
                                                                            <div class="input-group-append">
                                                                                <input class="input-group-text" style="max-width: 60px;" type="text" value="{{$artikulli->njesibaze}}" readonly="true">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="sasiakonvertuese">
                                                                    <div class="form-group">
                                                                        <div class="input-group">
                                                                            <input type="text" step="0.00000001" class="form-control" value="{{$artikulli->sasia_konvertuese}}" readonly="true">
                                                                            <div class="input-group-append">
                                                                                <input type="text" class="input-group-text" style="max-width: 60px;" value="{{$artikulli->njesikonvertim}}" readonly="true">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" step="0.00000001" value="{{$artikulli->cmimi_patvsh}}" readonly="true">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="number" class="form-control" step="0.00000001" value="{{$artikulli->cmimi}}" readonly="true">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="number" class="form-control" value="{{$artikulli->zbritje}}" readonly="true">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group">
                                                                        <input type="number" class="form-control" step="0.00000001" value="{{$artikulli->total_artikull_patvsh}}" readonly="true">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="number" class="form-control" step="0.00000001" value="{{$artikulli->total_artikull}}" readonly="true">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table> 
                                            </div>
                                        </div>            
                                    </div>
                                    <br>
                                    {{-- Pas tabeles --}}
                                    <div class="row">
                                        {{-- Llogarite bankare dhe shenimet --}}
                                        <div class="col-xs-12 col-sm-8 col-md-9 col-lg-9 col-xl-9">
                                            {{-- Tabela e llogarive bankare --}}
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
                                                                <th class="roundet-colona-fundit" scope="col"><b>{{ __('perkthime.monedhall') }}</b></th>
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
                                                <label for="shenimetfature" class="emrat-fusha">{{ __('perkthime.shenimeftr') }}</label>
                                                <textarea id="shenimetfature" name="shenime" class="form-control col-md-4" readonly="true">{{$fatura->shenime}}</textarea>
                                            </div>
                                        </div>
                                        {{-- Totalet --}}
                                        <div class="col-xs-12 col-sm-4 col-md-3 col-lg-3 col-xl-3">
                                            <div class="form-group mb-1">
                                                <label for="nentotali">{{ __('perkthime.nentotapatvshlift') }} {{ $fatura->kodi }} </label>
                                                <input type="number" class="form-control" value="{{$fatura->nentotal_patvsh}}" readonly="true">
                                            </div>
                                            <div class="form-group">
                                                <label for="nentotali" class="emrat-fusha">{{ __('perkthime.nentotalift') }} {{ $fatura->kodi }} </label>
                                                <input type="number" id="nentotali" name="nentotal" class="form-control" value="{{$fatura->nentotal}}" readonly="true">
                                            </div>
                                            <div class="form-group">
                                                <label for="idzbritjeextra" class="emrat-fusha">{{ __('perkthime.zbritjaextra') }} {{ $fatura->kodi }}</label>
                                                <input type="number" class="form-control" value="{{$fatura->zbritja_ekstra}}" name="zbritja_ekstra" id="idzbritjeextra" readonly="true">
                                            </div>
                                            <div class="form-group">
                                                <label for="transporti" class="emrat-fusha">{{ __('perkthime.transporti') }} {{ $fatura->kodi }}</label>
                                                <input type="number" class="form-control" name="transporti" value="{{$fatura->transporti}}" id="transporti" readonly="true">
                                            </div>
                                            <div class="form-group">
                                                <label for="shumatotale" class="emrat-fusha">{{ __('perkthime.shumatotale') }} {{ $fatura->kodi }}</label>
                                                <input type="number" id="shumatotale" class="form-control" name="total" value="{{$fatura->total}}" readonly="true">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Emri i klientit, punonjesit, dhe biznesit --}}
                            <div class="row marresdhenes">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="marresifat" class="emrat-fusha1">{{ __('perkthime.marresifat') }}</label>
                                        <input id="marresifat" type="text" class="form-control1" value="{{$klienti ? $klienti->emer : ""}} {{$klienti ? $klienti->mbiemer : ""}}" readonly="true">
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
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="kompaniaft" class="emrat-fusha1">{{ __('perkthime.kompania') }}</label>
                                                @foreach ($konfigurimet  as $knfigurimi)
                                                    @if ($knfigurimi->tipi == 'subjekti_tregtar')
                                                        <input id="kompaniaft" type="text" class="form-control1" value="{{$knfigurimi->vlera}}" readonly="true">
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="col-md-6">

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Butoni i printimit --}}
                        <div class="row">
                            <div class="col-md-12">
                                <button onclick="printoje('perprint')" type="button" class="btn btn-success float-right butoniprint">{{ __('perkthime.printofat') }}</button>
                            </div>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </section>
@endsection

@section('scripts')

    <script>

        // Marrim nga konfigurimet nese eshte lejuar te shfaqet sasia konvertuese apo jo.
        let sasiaKonvertuese = @php echo $konfigurimet[6]->vlera; @endphp

        if (sasiaKonvertuese ) {
            $('.sasiakonvertuese').show();
        } else {
            $('.sasiakonvertuese').hide();
        }

        // Kur prontojme faturen
        function printoje(el) {
            // var restorepage = document.body.innerHTML;
            var printcontent = document.getElementById(el).innerHTML;
            document.body.innerHTML = printcontent;
            window.print();
            // document.body.innerHTML = restorepage;
        }
        
    </script>
 
@endsection