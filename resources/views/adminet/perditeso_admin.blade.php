@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form class="needs-validation" method="POST" action="/adminet/adminet" autocomplete="off">
                        @csrf
                        @method('patch')
                        <input type="hidden" name="id" value="{{$admin->id}}">
                        <div class="card">
                            <div class="card-header titullilartpr">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.perditesoadminin') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emertxb">{{ __('perkthime.emerop') }}</label>
                                            <input id="emertxb" type="text" class="form-control" value="{{$admin->emer}}" placeholder="{{ __('perkthime.emeropplc') }}" name= "emer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
                                            <input id="mbiemertxb" type="text" class="form-control" value="{{$admin->mbiemer}}" placeholder="{{ __('perkthime.mbiemropplc') }}" name= "mbiemer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emerprd">{{ __('perkthime.emerprd') }}</label>
                                            <input id="emerprd" type="text" class="form-control" value="{{$admin->username}}" placeholder="{{ __('perkthime.emerprdplc') }}" name= "username" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emailprd">{{ __('perkthime.emailprd') }}</label>
                                            <input id="emailprd" type="text" class="form-control" value="{{$admin->email}}" placeholder="{{ __('perkthime.emailprdplc') }}" name= "email" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="kompaniaxb">{{ __('perkthime.kompaniafnt') }}</label>
                                            <input id="kompaniaxb" type="text" class="form-control" value="{{$admin->kompania}}" placeholder="{{ __('perkthime.kompaniafntplc') }}" name= "kompania" >
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="niptitxb">{{ __('perkthime.nipti') }}</label>
                                            <input id="niptitxb" type="text" class="form-control" value="{{$admin->nipti}}" placeholder="{{ __('perkthime.niptiplc') }}" name="nipti">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                            <input id="numer_telefonitxb" type="number" class="form-control" value="{{$admin->telefon}}" placeholder="{{ __('perkthime.nrtelopplc') }}" name= "telefon" >
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
                                            <select name="id_qyteti" id="qytetiselect" class="form-control" >
                                                @foreach ($qytetet as $qyteti)
                                                    @if ($admin->id_qyteti == $qyteti->id)
                                                        <option value="{{$admin->id_qyteti}}" selected>{{$qyteti->qyteti}}</option>
                                                    @else
                                                        <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
                                                    @endif                                                            
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
                                            <input id="adresatxb" type="text" class="form-control" value="{{$admin->adresa}}" placeholder="{{ __('perkthime.adresaop') }}" name= "adresaopplc" >
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="lagjatxb">{{ __('perkthime.lagjaprf') }}</label>
                                            <input id="lagjatxb" type="text" class="form-control" value="{{$admin->lagja}}" placeholder="{{ __('perkthime.lagjaprf') }}" name= "lagjaprfplc">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="viskalurl">{{ __('perkthime.urlperfiskalizim') }}</label>
                                            <input id="viskalurl" type="text" value="{{$admin->fiskal_url}}" class="form-control" name="fiskal_url" placeholder="{{ __('perkthime.plcurlperfiskalizim') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning float-right">{{ __('perkthime.perditesobtnadmin') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <form class="needs-validation" method="POST" action="/adminet/perditesofjalekalimadminet" autocomplete="off">
                        @csrf
                        @method('patch')
                        <input type="hidden" name="id" value="{{$admin->id}}">
                        <div class="card">
                            <div class="card-header titullilartpr">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.perditesoadmininfjal') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="fjalekalimiri">{{ __('perkthime.fjalekalimiri') }}</label>
                                            <input id="fjalekalimiri" type="password" class="form-control @error('fjalekalimiiri') is-invalid @enderror" placeholder="{{ __('perkthime.fjalekalimiriplc') }}" name= "fjalekalimiiri" required>
                                            @error('fjalekalimiiri')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="konfirmfjalekalim">{{ __('perkthime.konfirmofjalekalim') }}</label>
                                            <input id="konfirmfjalekalim" type="password" class="form-control @error('konfirmfjalekalim') is-invalid @enderror" placeholder="{{ __('perkthime.konfirmofjalekalimplc') }}" name= "konfirmfjalekalim" required>
                                            @error('konfirmfjalekalim')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning float-right">{{ __('perkthime.perditesoadmininfjal') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
