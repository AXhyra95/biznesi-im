@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form class="needs-validation" id="shtopunonjesform" method="POST" action="/punonjesit/punonjesit" autocomplete="off">
                        @csrf
                        <div class="card">
                            <div class="card-header titullilartpr">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.tedhenateaksesit') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="username">{{ __('perkthime.emerprd') }}</label>
                                            <input id="username" type="text" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" name="username" placeholder="{{ __('perkthime.vendosemrinperdorue') }}" required>
                                            @error('username')
                                                <span id="username-error" class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror                                                
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emailtxb">{{ __('perkthime.emailprd') }}</label>
                                            <input id="emailtxb" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="{{ __('perkthime.vendosemail') }}" required>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="passwordtxb">{{ __('perkthime.fjalekalimiprd') }}</label>
                                            <input id="passwordtxb" type="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="{{ __('perkthime.vendosfjalekalimin') }}" required>
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="iddyqanet">{{ __('perkthime.percaktodyqanin') }}</label>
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
                                </div>
                            </div>
                            <div class="card-header titullilartpr">
                                {{ __('perkthime.tedhenatgjeneraliste') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emertxb">{{ __('perkthime.emerop') }}</label>
                                            <input id="emertxb" type="text" class="form-control" value="{{ old('emer') }}" placeholder="{{ __('perkthime.vendosemrin') }}" name= "emer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
                                            <input id="mbiemertxb" type="text" class="form-control" value="{{ old('mbiemer') }}" placeholder="{{ __('perkthime.vendosmbiemrin') }}" name= "mbiemer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="roliselect">{{ __('perkthime.roliop') }}</label>
                                            <select name="id_role" id="roliselect" class="form-control" value="{{ old('id_role') }}">
                                                @foreach ($rolet  as $roli)
                                                    <option value="{{$roli->id}}">{{$roli->desc}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
                                            <select name="id_qyteti" id="qytetiselect" class="form-control" value="{{ old('id_qyteti') }}">
                                                @foreach ($qytetet  as $qyteti)
                                                    <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
                                            <input id="adresatxb" type="text" class="form-control" value="{{ old('adresa') }}" placeholder="{{ __('perkthime.vendosadresen') }}" name= "adresa">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="lagjatxb">{{ __('perkthime.lagjaop') }}</label>
                                            <input id="lagjatxb" type="text" class="form-control" value="{{ old('lagja') }}" placeholder="{{ __('perkthime.vendoslagjen') }}" name= "lagja">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="rruga">{{ __('perkthime.rruga') }}</label>
                                            <input id="rruga" type="text" class="form-control" value="{{ old('rruga') }}" placeholder="{{ __('perkthime.vendosrrugen') }}" name= "rruga">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                            <input id="numer_telefonitxb" type="number" class="form-control" value="{{ old('telefon') }}" placeholder="{{ __('perkthime.vendosnrtelefoni') }}" name= "telefon">
                                        </div>
                                    </div>
                                </div>        
                            </div>
                            <div class="card-footer">
                                <div class="form-group">
                                    <button type="submit" id="shtopunonjesbuton" class="btn btn-primary float-right">{{ __('perkthime.shtobtnopr') }}</button>        
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
@endsection

@section('scripts')

    <script>
        $(document).ready(function () {
            $('#username').keypress(function () {
                $('#username-error').hide();
            });

            // Dyqanet kur shtohet nje klient.
            $('#iddyqanet').select2({
                multiple: true,
                placeholder: "{{ __('perkthime.plceemridyqanit') }}"
            });

            $("#iddyqanet").val([localStorage.getItem("dyqanizgjedhur")]).trigger('change');

            // Kur klikojme butonin per te shtuar rezervimin.
            $('#shtopunonjesform').submit(function (e) {
                $('#shtopunonjesbuton').prop('disabled', true);
            });
        })

    </script>
 
@endsection