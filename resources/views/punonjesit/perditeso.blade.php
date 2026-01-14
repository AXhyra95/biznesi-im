@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <form class="needs-validation" id="perditesopunonjesform" method="POST" action="/punonjesit/punonjesit" autocomplete="off">
                @csrf 
                @method('patch')
                <input type="hidden" name="id" value="{{$punonjesi->id}}">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header titullilartpr">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                {{ __('perkthime.tedhenateaksesit') }}
                            </div>
                            <div class="card-body">
                                <label>{{ __('perkthime.fushatqenukperditesohen') }}</label>
                            </div>
                            <div class="card-header titullilartpr">
                                {{ __('perkthime.tedhenatgjeneraliste') }}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emertxb">{{ __('perkthime.emerop') }}</label>                                                    
                                            <input id="emertxb" type="text" class="form-control" value="{{ $punonjesi->emer}}" placeholder="{{ __('perkthime.vendosemrin') }}" name= "emer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
                                            <input id="mbiemertxb" type="text" class="form-control" value="{{$punonjesi->mbiemer}}" placeholder="{{ __('perkthime.vendosmbiemrin') }}" name= "mbiemer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="roliselect">{{ __('perkthime.roliop') }}</label>
                                            <select name="id_role" id="roliselect" class="form-control" value="{{ old('id_role') }}">
                                                @foreach ($rolet  as $roli)
                                                    @if ($punonjesi->role_id == $roli->id)
                                                        <option value="{{$punonjesi->role_id}}" selected>{{$roli->desc}}</option>
                                                    @else
                                                        <option value="{{$roli->id}}">{{$roli->desc}} </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="iddyqanet">{{ __('perkthime.percaktodyqanin') }}</label>
                                            <select name="iddyqanet[]" id="iddyqanet" class="form-control @error('iddyqanet') is-invalid @enderror"  multiple="multiple" required>
                                                @foreach ($dyqanet as $dyqani)
                                                    @forelse ($punonjesi->dyqanePunonjes  as $dyqaniPunonjes)
                                                        @if ($dyqaniPunonjes->id_dyqani == $dyqani->id)
                                                            <option value="{{$dyqani->id}}" selected>{{$dyqani->dyqani}} </option>
                                                        @else
                                                            <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                        @endif
                                                    @empty
                                                        <option value="{{$dyqani->id}}">{{$dyqani->dyqani}} </option>
                                                    @endforelse
                                                @endforeach
                                            </select>
                                            @error('iddyqanet')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
                                            <select name="id_qyteti" id="qytetiselect" class="form-control" required>                                                        
                                                @foreach ($qytetet as $qyteti)
                                                    @if ($punonjesi->id_qyteti == $qyteti->id)
                                                        <option value="{{$punonjesi->id_qyteti}}" selected>{{$qyteti->qyteti}}</option>
                                                    @else
                                                        <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
                                            <input id="adresatxb" type="text" class="form-control" value="{{$punonjesi->adresa}}" placeholder="{{ __('perkthime.vendosadresen') }}" name= "adresa">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="lagjatxb">{{ __('perkthime.lagjaop') }}</label>
                                            <input id="lagjatxb" type="text" class="form-control" value="{{$punonjesi->lagja}}" placeholder="{{ __('perkthime.vendoslagjen') }}" name= "lagja">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="rruga">{{ __('perkthime.rruga') }}</label>
                                            <input id="rruga" type="text" class="form-control" value="{{$punonjesi->rruga}}" placeholder="{{ __('perkthime.vendosrrugen') }}" name= "rruga">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                            <input id="numer_telefonitxb" type="number" class="form-control" value="{{$punonjesi->telefon}}" placeholder="{{ __('perkthime.vendosnrtelefoni') }}" name= "telefon">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group">
                                    <button type="submit" id="perditesopunonjesbuton" class="btn btn-warning float-right">{{ __('perkthime.perditesobtnopr') }}</button>        
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

@endsection

@section('scripts')

    <script>

        $(document).ready(function () {

            // Dyqanet kur shtohet nje klient.
            $('#iddyqanet').select2({
                multiple: true,
                placeholder: "{{ __('perkthime.plceemridyqanit') }}"
            });

            // Kur klikojme butonin per te perditesuar punonjesin.
            $('#perditesopunonjesform').submit(function (e) {
                $('#perditesopunonjesbuton').prop('disabled', true);
            });
        })

    </script>
@endsection
