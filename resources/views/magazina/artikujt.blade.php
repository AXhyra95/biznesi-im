@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="row card-header">
                            <div class="col-md-12 kokatabele">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.listaartikujve') }}
                                @can('shtoartikull')
                                    <button onclick="shtoArtikullModal()" class="btn btn-primary buton-header-border float-right">{{ __('perkthime.shtoartikuj') }}</button>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    @can('shtoartikull')
                                        <button type="button" onclick="shtoArtikullMeExcelModal()" class="btn btn-outline-primary mt-1">{{ __('perkthime.shtonegrup') }}</button>
                                    @endcan
                                    @can('perditesoartikull')
                                        <button type="button" onclick="perditesoArtikujNeGrup()" class="btn btn-outline-primary mt-1">{{ __('perkthime.perditesonegrup') }}</button>
                                    @endcan
                                    @can('fshijartikujnegrup')
                                        <button type="button" id="butonfshijartikujnegrup" class="btn btn-outline-primary mt-1">{{ __('perkthime.fshijnegrup') }}</button>
                                    @endcan
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                    <div class="form-group">
                                        <label for="fitromedyqanid">{{ __('perkthime.fitromedyqan') }}</label>
                                        <select id="fitromedyqanid" class="form-control">                                              
                                            <option selected value="0">{{__('perkthime.tegjitha')}}</option>
                                            @foreach ($dyqanet  as $dyqani)
                                                <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelaartikujt" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th style="min-width: 150px;">{{ __('perkthime.aksione') }}</th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th>{{ __('perkthime.kodiartikullit') }}</th>
                                            <th style="min-width: 130px;">{{ __('perkthime.artikulli') }}</th>
                                            <th>{{ __('perkthime.dyqanettabele') }}</th>
                                            <th>{{ __('perkthime.kategoriaartikulltable') }}</th>
                                            <th>{{ __('perkthime.tipiartikullit') }}</th>
                                            <th>{{ __('perkthime.cmimirefdalje') }}</th>
                                            <th>{{ __('perkthime.cmimirefhyrje') }}</th>
                                            <th>{{ __('perkthime.monedhashpe') }}</th>
                                            <th>{{ __('perkthime.tvshja') }}</th>
                                            <th style="min-width: 90px;">{{ __('perkthime.njesiamateseshitje') }}</th>
                                            <th style="min-width: 90px;">{{ __('perkthime.njesiamatesefurnizim') }}</th>
                                            <th>{{ __('perkthime.marredhenjaartikull') }}</th>
                                            <th>{{ __('perkthime.barkodiart') }}</th>
                                            <th>{{ __('perkthime.pershkrimiart') }}</th>
                                            <th class="roundet-colona-fundit">{{ __('perkthime.datashtimit') }}</th>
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

    <!-- Modal per shtimin e nje artikulli ne sistem dhe te perditesimit -->
    <div class="modal fade" id="idshtoartikull" tabindex="-1" data-backdrop="static" role="dialog" aria-labelledby="titullimodalshtimartikulli" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="formaartikulli" method="POST" action="/magazina/artikujt" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtimartikulli" class="modal-title titullimodal">{{ __('perkthime.krijoartikull') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="artikulli">{{ __('perkthime.artikulli') }}</label>
                                    <input id="artikulli" type="text" value="{{ old('artikulli') }}" class="form-control @error('artikulli') is-invalid @enderror" placeholder="{{ __('perkthime.vendosartikullin') }}" name="artikulli" required>
                                    @error('artikulli')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="iddyqani">{{ __('perkthime.percaktodyqanin') }}</label>
                                    <select name="iddyqanet[]" id="iddyqanet" class="form-control @error('iddyqanet') is-invalid @enderror"  multiple="multiple" required>
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                    @error('iddyqanet')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="id_kategorie">{{ __('perkthime.kategoriaartikullit') }}</label>
                                    <select name="id_kategorie" id="id_kategorie" class="form-control" value="{{ old('id_kategorie') }}">                                              
                                       <option value=""> {{ __('perkthime.pakategori') }} </option>
                                        @foreach ($artikujt_kategori  as $artikulli_kategori)
                                            <option value="{{$artikulli_kategori->id}}">{{$artikulli_kategori->kategoria}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="id_njesi_matese_shitje">{{ __('perkthime.njesiamateseshitje') }}</label>
                                    <select name="id_njesi_matese_shitje" id="id_njesi_matese_shitje" class="form-control" value="{{ old('id_njesi_matese_shitje') }}">                                              
                                        @foreach ($njesite_matese  as $njesa_matese)
                                            <option value="{{$njesa_matese->id}}">{{$njesa_matese->njesia}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="id_njesi_matese_furnizim">{{ __('perkthime.njesiamatesefurnizim') }}</label>
                                    <select name="id_njesi_matese_furnizim" id="id_njesi_matese_furnizim" class="form-control" value="{{ old('id_njesi_matese_furnizim') }}">                                              
                                        @foreach ($njesite_matese  as $njesa_matese)
                                            <option value="{{$njesa_matese->id}}">{{$njesa_matese->njesia}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="maredhenja">{{ __('perkthime.marredhenjaartikull') }}</label>
                                    <input id="maredhenja" onClick="this.select();" type="text" value="1" class="form-control @error('maredhenja') is-invalid @enderror" placeholder="{{ __('perkthime.vendosmaredhenen') }}" name="maredhenja" required>
                                    @error('maredhenja')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="cmimi_ref_dalje">{{ __('perkthime.cmimirefdalje') }}</label>
                                    <input id="cmimi_ref_dalje" onClick="this.select();" type="text" value="0" class="form-control @error('cmimi_ref_dalje') is-invalid @enderror"placeholder="{{ __('perkthime.vendoscmimirefdalje') }}" name="cmimi_ref_dalje" required>
                                    @error('cmimi_ref_dalje')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="cmimi_ref_hyrje">{{ __('perkthime.cmimirefhyrje') }}</label>
                                    <input id="cmimi_ref_hyrje" onClick="this.select();" type="text" value="0" class="form-control @error('cmimi_ref_hyrje') is-invalid @enderror" placeholder="{{ __('perkthime.vendoscmimirefhyrje') }}" name="cmimi_ref_hyrje" required>
                                    @error('cmimi_ref_hyrje')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="monedhasle">{{ __('perkthime.monedhashpe') }}</label>
                                    <select name="id_monedha" id="monedhasle" class="form-control" value="{{ old('id_monedha') }}">                                              
                                        @foreach ($monedhat as $monedha)
                                            <option value="{{$monedha->id}}">{{$monedha->kodi}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="idtvsh">{{ __('perkthime.tvshja') }}</label>
                                    <select name="id_tvsh" id="idtvsh" class="form-control" value="{{ old('id_tvsh') }}">                                              
                                        @foreach ($tvshte  as $tvshja)
                                            <option value="{{$tvshja->id}}">{{$tvshja->vlera}}% - {{$tvshja->kodi}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="idtipi">{{ __('perkthime.tipiartikullit') }}</label>
                                    <select name="id_tipi" id="idtipi" class="form-control" value="{{ old('id_tipi') }}">                                              
                                        <option value="1" selected>{{ __('perkthime.tipiartikullitprodukt') }} </option>
                                        <option value="3">{{ __('perkthime.tipiartikullitsherbim') }} </option>
                                        <option value="4">{{ __('perkthime.tipiartikullitinvestim') }} </option>
                                        <option value="2">{{ __('perkthime.tipiartikullitrecete') }} </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                <div class="form-group">
                                    <label for="barkodiart">{{ __('perkthime.barkodiart') }}</label>
                                    <input id="barkodiart" class="form-control" value="{{ old('barkodi') }}" placeholder="{{ __('perkthime.vendosbarkodin') }}" name="barkodi">
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                <div class="form-group">
                                    <label for="pershkrimi">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimi" class="form-control" value="{{ old('pershkrimi') }}" placeholder="{{ __('perkthime.vendospershkrimin') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="anulloShtiminArtikullit()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button id="btnshtoartikull" type="submit" class="btn btn-primary float-right">{{ __('perkthime.shtobtnart') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per shtimin e sasise se nje artikulli ne magazine -->
    <div class="modal fade" id="idshtosasi" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtosasi" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/magazina/shtosasi" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtosasi" class="modal-title titullimodal">{{ __('perkthime.modaltitullshtosasi') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeshtosasine') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="selektodyqanin">{{ __('perkthime.percaktodyqanin') }}</label>
                                    <select id="dyqanshtosasigjendje" class="form-control" name="id_dyqani">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="sasia">{{ __('perkthime.sasiaart') }}</label>
                                    <input id="sasia" type="number" value="{{ old('sasia') }}" class="form-control @error('sasia') is-invalid @enderror" placeholder="{{ __('perkthime.sasiaart') }}" name="sasia" required>
                                    @error('sasia')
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
                                    <label for="pershkrimisasi">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimisasi" class="form-control" placeholder="{{ __('perkthime.pershkrimiart') }}" value="{{ old('pershkrimi') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                        <input id= "idartikull" type="hidden" name="id_artikull">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinShtim()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.butonmodalsasia') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per heqjen e sasise se nje artikulli ne magazine -->
    <div class="modal fade" id="idhiqsasi" tabindex="-1" role="dialog" aria-labelledby="titullimodalhiqsasi" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/magazina/hiqsasi" autocomplete="off">
                    @csrf 
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalhiqsasi" class="modal-title titullimodal">{{ __('perkthime.modaltitullhiqsasi') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjehiqsasine') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="selektodyqanin">{{ __('perkthime.percaktodyqanin') }}</label>
                                    <select id="dyqanhiqsasigjendje" class="form-control" name="id_dyqani">                                              
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="sasiah">{{ __('perkthime.sasiaart') }}</label>
                                    <input id="sasiah" type="number" value="{{ old('sasia') }}" onkeyup="merrSasine()" class="form-control @error('sasia') is-invalid @enderror" placeholder="{{ __('perkthime.sasiaart') }}" name="sasia" required>
                                    @error('sasia')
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
                                    <label for="pershkrimisasih">{{ __('perkthime.pershkrimiart') }}</label>
                                    <textarea id="pershkrimisasih" class="form-control" placeholder="{{ __('perkthime.pershkrimiart') }}" aria-label="With textarea" value="{{ old('pershkrimi') }}" name="pershkrimi"></textarea>
                                </div>
                            </div>
                        </div>
                        <input id="idartikullhs" type="hidden" name="id_artikull">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinHeqje()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.butonmodalhsasia') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per per te listuar historikun e hyrje daljeve te artikujve -->
    <div class="modal fade" id="idhistorikulevizjeve" tabindex="-1" role="dialog" aria-labelledby="titulmodaltrf" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title titullimodal" id="titulmodaltrf">{{ __('perkthime.listaelvz') }}</h5>
                </div>
                <div class="modal-body">
                   {{-- Listojme historikun hyrjeve te artikujve --}}
                    <div class="row">
                        <div class="col-md-12">                    
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-striped" id="tabelalevizjeve" style="width: 100%;">
                                                <thead>
                                                    <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                                    <th>{{ __('perkthime.dtlv') }}</th>
                                                    <th>{{ __('perkthime.artikulli') }}</th>
                                                    <th>{{ __('perkthime.sasiaart') }}</th>
                                                    <th>{{ __('perkthime.njesiamatese') }}</th>
                                                    <th >{{ __('perkthime.pershkrimiart') }}</th>
                                                    <th class="roundet-colona-fundit">{{ __('perkthime.gjendjahd') }}</th>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="mbyllModalHistorikLevizje()">{{ __('perkthime.mbyllmodalhyrjedalje') }}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal per shtimin e artikujve me excel. -->
    <div class="modal fade" id="idshtoartikujmeexcel" tabindex="-1" role="dialog" aria-labelledby="titullimodalshtoartikujmeexcel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="{{ route('shtoartikujmeexcel') }}" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalshtoartikujmeexcel" class="modal-title titullimodal">{{ __('perkthime.modaltitullshtoartikujmeexcel') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeshtoartikujmeexcel1') }}</p>
                        <a href="/magazina/shkarkoskedarinshembullshtimexcelartikull" class="btn btn-outline-secondary btn-sm">
                            <i class="fa fa-download mr-2" aria-hidden="true"></i>
                            {{ __('perkthime.shkarkoskedarinshembull') }}
                        </a>
                        <div class="alert alert-warning mt-2" role="alert">
                            <p><strong>{{ __('perkthime.vinire') }}</strong>{{ __('perkthime.modalpermbajtjeshtoartikujmeexcel2') }}
                                <br>
                                "
                                <u>{{ __('perkthime.artikulli') }}</u>,
                                <u>{{ __('perkthime.dyqanetngarkimartikuj') }}</u>,
                                <u>{{ __('perkthime.tvshja') }}</u>,
                                <u>{{ __('perkthime.njesiamatesefurnizim') }}</u>,
                                <u>{{ __('perkthime.njesiamateseshitje') }}</u>,
                                <u> {{ __('perkthime.marredhenjaartikull') }}</u>,
                                <u>{{ __('perkthime.cmimirefdalje') }}</u>,
                                <u>{{ __('perkthime.cmimirefhyrje') }}</u>,
                                <u>{{ __('perkthime.monedhashpe') }}</u>
                                ".
                            </p>
                        </div>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="selectofileexcel" name="skedari_excel" accept=".xlsx,.xls" required>
                            <label class="custom-file-label" for="selectofileexcel">{{ __('perkthime.selectofileexcel') }}</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinShtimArtikujMeExcel()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.butonmodalshtoartikujt') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal per te perditesuar ne grup artikjt -->
    <div class="modal fade" id="idperditesoartikujnegrup" tabindex="-1" role="dialog" aria-labelledby="titullimodalperditesoartikujnegrup" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" id="idperditesoartikujnegrupform" method="POST" action="/magazina/perditesoartikujnegrup" autocomplete="off">
                    @csrf
                    @method('patch')
                    <div class="modal-header bg-primary">
                        <h5 id="titullimodalperditesoartikujnegrup" class="modal-title titullimodal">{{ __('perkthime.titullimodalperditesoartikujnegrup') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeperditesoartikujtnegrup') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="iddyqani">{{ __('perkthime.percaktodyqanin') }}</label>
                                    <select name="iddyqanet[]" id="iddyqanetperditesonegrupartikuj" class="form-control @error('iddyqanet') is-invalid @enderror"  multiple="multiple" required>                                              
                                        @foreach ($dyqanet  as $dyqani)
                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                        @endforeach
                                    </select>
                                    @error('iddyqanet')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="mbyllModalinPerditesoArtikujNeGrup()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('perkthime.perditesobtn') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta fshire --}}
    <form id="formaperfshirje" method="POST" action="/magazina/artikujt">
        @csrf  
        @method('delete')
    </form>

    {{-- Forma per te fshire artikuj ne grup --}}
    <form id="fshijartikujnegrup" method="POST" action="/magazina/fshijartikujnegrup">
        @csrf
        @method('delete')
    </form>

    {{-- Forma per te fshire te gjithe artikujt. --}}
    <form id="fshijtegjitheartikujt" method="POST" action="/magazina/fshijtegjitheartikujt">
        @csrf
        @method('delete')
    </form>
    
@endsection

@section('scripts')
    
    <script>

        // Kur artikujt qe shtohen me excel nuk jane shtuar plotesisht, atehere hapim nje modal dhe shfaqim artikujt e pa shtuar.
        @if (Session::has('teShtuarPjeserisht'))
            let artikujtEPaShtuar = "@php echo Session::get('teShtuarPjeserisht'); @endphp";
            swal({
                title: "{{ __('perkthime.disaartikullishtuarexcel') }}",
                text: artikujtEPaShtuar,
                showCancelButton: false,
                icon: 'info',
                buttons: {
                    cancel: "{{ __('perkthime.mbyllmodalhyrjedalje') }}",
                },
                dangerMode: false
            })
        @endif

        let id_artikulli = 0;
        let tabletransactions;
        let tableArtikujve;
        let njesiamatese = @php echo $njesite_matese[0]->id; @endphp

        let monedhaEPare = @php echo $monedhat[0]->id; @endphp

        let merrTeGjitheDyqanet = @php echo $dyqanet; @endphp

        $(document).ready(function() {

            // Marrim emrin e skedarit excel qe ngarkohet dhe i vendosim emrin.
            $('#selectofileexcel').on('change',function(){
                //get the file name
                var fileName = $(this).val();
                //replace the "Choose a file" label
                $(this).next('.custom-file-label').html(fileName.split(""));
            });

            // Dyqanet kur shtohet nje artikull.
            $('#iddyqanet').select2({
                multiple: true,
                placeholder: "{{ __('perkthime.plceemridyqanit') }}",
                allowClear: true,
                width: 'resolve',
                tags: true
            });

            // Dyqanet kur artikujt perditesohen ne grup.
            $('#iddyqanetperditesonegrupartikuj').select2({
                multiple: true,
                placeholder: "{{ __('perkthime.plceemridyqanit') }}",
                allowClear: true,
                width: 'resolve',
                tags: true
            });

            // Inicializon tabelen e dyqaneve.
            tableArtikujve = $('#tabelaartikujt').DataTable({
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
                    select: {
                        rows: "%d {{ __('perkthime.rreshtateselektruar') }}"
                    }
                },
                processing: true,
                serverSide: true,
                scrollX: true,
                scrollCollapse: true,
                scrollY: '100vh',
                ajax: {
                    url: "/magazina/merrartikujt/" + $('#fitromedyqanid').val()
                },
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "{{ __('perkthime.tegjithe') }}"]
                ],
                order: [[ 13, "desc" ]],
                columnDefs: [
                    {
                        sortable: false, 
                        targets: [0, 1, 4] 
                    },
                    {
                        targets: 0,
                        checkboxes: {
                            selectRow: true
                        }
                    }
                ],
                select: {
                    style: 'multi'
                },
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17]
                        },
                        text:"{{ __('perkthime.shkarkomeexcel') }}",
                        filename: "{{ __('perkthime.artikujtexport') }}",
                        title: "{{ __('perkthime.listaartikujve') }}",
                    },
                ],
                columns: [
                    {
                        data: "id",
                        name: 'artikujt.id',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        className: "tabela-artikujve-butonat"
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'artikujt.id'
                    },
                    {
                        data: 'id',
                        name: 'artikujt.id'
                    },
                    {
                        data: 'artikulli',
                        name: 'artikujt.artikulli'
                    },
                    {
                        data: 'dyqanet',
                        name: 'dyqanet'
                    },
                    {
                        data: 'kategoria',
                        name: 'artikujt_kategori.kategoria'
                    },
                    {
                        data: 'tipiartikullit',
                        name: 'tipiartikullit'
                    },
                    {
                        data: 'cmimi_ref_dalje',
                        name: 'artikujt.cmimi_ref_dalje'
                    },
                    {
                        data: 'cmimi_ref_hyrje',
                        name: 'artikujt.cmimi_ref_hyrje'
                    },
                    {
                        data: 'kodi',
                        name: 'para_monedhat.kodi'
                    },
                    {
                        data: 'tvshja',
                        name: 'tvshja'
                    },
                    {
                        data: 'njesiamateseshitje',
                        name: 'artikuj_njesi_matese_shitje.njesia'
                    },
                    {
                        data: 'njesiamatesefurnizim',
                        name: 'artikuj_njesi_matese_furnizim.njesia'
                    },
                    {
                        data: 'maredhenja',
                        name: 'artikujt.maredhenja'
                    },
                    {
                        data: 'barkodi',
                        name: 'artikujt.barkodi'
                    },
                    {
                        data: 'pershkrimi', 
                        name: 'artikujt.pershkrimi'
                    },
                    {
                        data: 'created_at',
                        name: 'artikujt.created_at',
                        render: function (value) {
                            if (value === null) return "";
                            return moment(value).format('DD/MM/YYYY hh:mm');
                        }
                    }
                ]
            });

            // I vendosim emrin butonit qe shkarkon me excel artikujt.
            tableArtikujve.button( 0 ).text("{{ __('perkthime.shkarkomeexsel') }}");

            // Kur klikojme butonin per te fshire ne grup artikujt.
            $('#butonfshijartikujnegrup').on('click', function(e){

                var rows_selected = tableArtikujve.column(0).checkboxes.selected();
                if (rows_selected.length > 0) {
                    swal({
                        title: "{{ __('perkthime.fshijartnegrup') }}",
                        text: "{{ __('perkthime.fshijmsggjeteartnegrup') }}",
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((dotafshij) => {
                        if (dotafshij) {
                            $.each(rows_selected, function(index, rowId){
                                // Mbush formen me idte e artikujve.
                                $('#fshijartikujnegrup').append($('<input>').attr('type', 'hidden').attr('name', 'idArtikulli[]').val(rowId));
                            });
                            $('#fshijartikujnegrup').submit();
                        }
                    });
                    $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                    $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
                } else {

                    swal({
                        title: "{{ __('perkthime.fshijarttegjithe') }}",
                        text: "{{ __('perkthime.fshijmsggjetetegjitheartikujt') }}",
                        icon: 'warning',
                        buttons: true,
                        dangerMode: true,
                    }).then((dotafshij) => {
                        if (dotafshij) {
                            $('#fshijtegjitheartikujt').submit();
                        }
                    });
                    $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
                    $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");
                }
            });

            // I selekton rreshtat kur klikohen.
            $('#tabelaartikujt tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur filtrojme me dyqan.
            $('#fitromedyqanid').change(function (e) {
                localStorage.setItem("dyqanizgjedhur", $('#fitromedyqanid').val());
                tableArtikujve.ajax.url("/magazina/merrartikujt/" + $('#fitromedyqanid').val()).load();
            });

            // Kur confirmojme modalin per te perditesuar ne grup artikujt.
            $('#idperditesoartikujnegrupform').on('submit', function(e){
                var rows_selected = tableArtikujve.column(0).checkboxes.selected();
                if (rows_selected.length > 0) {
                    $.each(rows_selected, function(index, rowId){
                        // Mbush formen me idte e artikujve.
                        $('#idperditesoartikujnegrupform').append($('<input>').attr('type', 'hidden').attr('name', 'idArtikulli[]').val(rowId));
                    });
                }
            });

            // Tabela e levizjeve kur i hapim me modal.
            tabletransactions = $('#tabelalevizjeve').DataTable({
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
                    url: "/magazina/merrhistorikunehyrjevedaljevemeid/" + id_artikulli,
                },
                order: [[ 0, "desc" ]],
                columnDefs: [
                    { 
                        sortable: false,
                        targets: [6]
                    }
                ],        
                columns: [
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'artikuj_hyrje_dalje.id'
                    },
                    {
                        data: 'created_at', 
                        name: 'artikuj_hyrje_dalje.created_at'
                    },
                    {
                        data: 'artikulli', 
                        name: 'artikujt.artikulli'
                    },
                    {
                        data: 'sasia', 
                        name: 'artikuj_hyrje_dalje.sasia'
                    },
                    {
                        data: 'njesia', 
                        name: 'artikuj_njesi_matese.njesia'
                    },
                    {
                        data: 'pershkrimi', 
                        name: 'artikuj_hyrje_dalje.pershkrimi'
                    },
                    {
                        data: 'gjendja', 
                        name: 'tipi_hyrje_dalje.tipi'
                    },
                ],
            });	

            $('#tabelalevizjeve tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Kur zgjedhim njesine matese te furnizimit automatikisht ja vendosim edhe te shitjes.
            $('#id_njesi_matese_furnizim').change(function (e) {
                $('#id_njesi_matese_shitje').val($('#id_njesi_matese_furnizim').val());
            });

            // Kur zgjedhim cmimit e furnizimit automatikisht ja vendosim edhe te shitjes.
            $('#cmimi_ref_dalje').keyup(function (e) {
                $('#cmimi_ref_hyrje').val($('#cmimi_ref_dalje').val());
            });
        });

        // Hap modalin per te shtuar nje artikull.
        function shtoArtikullModal() {
            $('#titullimodalshtimartikulli').html("{{ __('perkthime.krijoartikull') }}");
            $('#artikulli').val('');
            $('#id_kategorie').val('');
            $('#id_njesi_matese_furnizim').val(njesiamatese);
            $('#id_njesi_matese_shitje').val(njesiamatese);
            $('#cmimi_ref_dalje').val(0);
            $('#cmimi_ref_hyrje').val(0);
            $('#maredhenja').val(1);
            $('#pershkrimi').html('');
            $('#monedhasle').val(monedhaEPare);
            $('#idtipi').val(1);
            $("#iddyqanet").val([localStorage.getItem("dyqanizgjedhur")]).trigger('change');
            $('#formaartikulli').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('POST'));
            $('#btnshtoartikull').html("{{ __('perkthime.shtobtnart') }}");
            $('#btnshtoartikull').attr('class', 'btn btn-primary float-right');
            $('#idshtoartikull').modal('show');
        }

        // Anullon shtimin  nje artikulli.
        function anulloShtiminArtikullit() {
            $('#idshtoartikull').modal('hide');
        }

        // Funksion per te edituar artikullin.
        function editoArtikullin(idartikull, artikulli, id_kategorie, id_monedha, idtipi, id_njesi_matese_furnizim, id_njesi_matese_shitje, cmimi_ref_dalje, cmimi_ref_hyrje, maredhenja, barkodi, pershkrimi, dyqanet) {

            $('#titullimodalshtimartikulli').html("{{ __('perkthime.perditesotltart') }}");
            $('#formaartikulli').append($('<input>').attr('type', 'hidden').attr('name', 'idartikull').val(idartikull));   
            $('#formaartikulli').append($('<input>').attr('type', 'hidden').attr('name', '_method').val('PATCH'));
            $('#artikulli').val(artikulli);
            $('#id_kategorie').val(id_kategorie);
            $('#id_njesi_matese_furnizim').val(id_njesi_matese_furnizim);
            $('#id_njesi_matese_shitje').val(id_njesi_matese_shitje);
            $('#cmimi_ref_dalje').val(cmimi_ref_dalje);
            $('#cmimi_ref_hyrje').val(cmimi_ref_hyrje);
            $('#maredhenja').val(maredhenja);
            $('#pershkrimi').html(pershkrimi);
            $('#monedhasle').val(id_monedha);
            $('#idtipi').val(idtipi);
            $('#barkodiart').val(barkodi);
            let merrdyqanet = [];
            for (let index = 0; index < dyqanet.length; index++) {
                merrdyqanet.push(dyqanet[index]);
            }
            $("#iddyqanet").val(merrdyqanet).trigger('change');
            $('#btnshtoartikull').html("{{ __('perkthime.peditesobtn') }}");
            $('#btnshtoartikull').attr('class', 'btn btn-warning float-right');
            $('#idshtoartikull').modal('show');
        }

        // Funksion per te fshire artikullin.
        function fshijArtikullin(idartikull) {

            swal({
                title: "{{ __('perkthime.fshijmsgart') }}",
                text: "{{ __('perkthime.fshijmsggjeteart') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij)
                {   
                    $('#formaperfshirje').append($('<input>').attr('type', 'hidden').attr('name', 'idartikullperfshirje').val(idartikull));   
                    $('#formaperfshirje').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

        // Hap modslin per te shtuar sasi tek nje rtikull.
        function shtoSasi(id, dyqanet) {
            
            let elementHtml = '';
            let dyqanetNeVektor = dyqanet.split(',');
            
            for (let index = 0; index < dyqanetNeVektor.length; index++) {
                let emriDyqanit = merrTeGjitheDyqanet.find(dyqani => { return dyqani.id == dyqanetNeVektor[index].match(/\d+/)[0] });
                if (emriDyqanit) {
                    elementHtml += '<option value="'+dyqanet[index]+'">'+emriDyqanit.dyqani+'</option>';
                }
            }
            $('#dyqanshtosasigjendje').html(elementHtml);
            $('#idshtosasi').modal('show');
            $('#idartikull').val(id);
        }

        // Anullon shtimin e sasise.
        function mbyllModalinShtim() {
            $('#sasia').val("");
            $('#pershkrimisasi').val("");
            $('#idshtosasi').modal('hide');
        }

        // Hap modalin per te hequr sasine.
        function hiqSasi(id, dyqanet) {
            let elementHtml = '';
            let dyqanetNeVektor = dyqanet.split(',');

            for (let index = 0; index < dyqanetNeVektor.length; index++) {
                let emriDyqanit = merrTeGjitheDyqanet.find(dyqani => { return dyqani.id == dyqanetNeVektor[index].match(/\d+/)[0] });
                if (emriDyqanit) {
                    elementHtml += '<option value="'+dyqanet[index]+'">'+emriDyqanit.dyqani+'</option>';
                }
            }
            $('#dyqanhiqsasigjendje').html(elementHtml);
            $('#idhiqsasi').modal('show');
            $('#idartikullhs').val(id);
        }

        // Anollin heqjen e sasise.
        function mbyllModalinHeqje() {
            $('#sasiah').val("");
            $('#pershkrimisasih').val("");
            $( ".strongamount" ).remove();
            $('#idhiqsasi').modal('hide');
        }

        // Confirmo sasine kur heqim.
        function merrSasine() {
            let sasia = $('#sasiah').val();
            if (sasia) {
                let idarikulli = $('#idartikullhs').val();
                $.ajax({
                    url: "/magazina/confirmosasine/" + sasia + "/" + idarikulli + "/" + $('#dyqanhiqsasigjendje').val(),
                    method: 'GET',
                    success: function(data) {
                        $( ".strongamount" ).remove();
                        if (data != 1) {
                            $('#sasiah').after('<strong class="strongamount">{{ __('perkthime.sasipamjaft') }}</strong>');
                            $('#sasiah').attr('class', 'form-control is-invalid');
                            $('#sasiah').val('');
                        }
                    }
                });
            } else {
                $( ".strongamount" ).remove();
            }

        }

        // Hap modalin per te pare historikun e levizjeve.
        function historikuLevizjeve(id) {
            tabletransactions.ajax.url( '/magazina/merrhistorikunehyrjevedaljevemeid/' + id ).load();
            $('#idhistorikulevizjeve').modal('show');
        }

        // Mbyll modalin per te pare historikun e levizjeve.
        function mbyllModalHistorikLevizje() {
            $('#idhistorikulevizjeve').modal('hide');
        }

        // Hap modslin per te shtuar artikuj me excel.
        function shtoArtikullMeExcelModal(id) {
            $('#idshtoartikujmeexcel').modal('show');
        }

        // Mbyll modslin per te shtuar artikuj me excel.
        function mbyllModalinShtimArtikujMeExcel(id) {
            $('#idshtoartikujmeexcel').modal('hide');
        }

        // Hap modalin per te perditesuar artikuj ne grup.
        function perditesoArtikujNeGrup() {
            $('#idperditesoartikujnegrup').modal('show');
        }

        // Mbyll modalin per te perditesuar artikuj ne grup.
        function mbyllModalinPerditesoArtikujNeGrup() {
            $('#idperditesoartikujnegrup').modal('hide');
        }

    </script> 
@endsection