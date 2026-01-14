@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form class="needs-validation" method="POST" action="/adminet/adminet" autocomplete="off">
                        @csrf
                        <div class="card">
                            {{-- Titulli per te dhenat e aksesit. --}}
                            <div class="card-header titullilartpr">
                                <a href="{{ url()->previous() }}" class="btn btn-lg ml02">
                                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                </a>
                                {{ __('perkthime.tedhenateaksesit') }}
                            </div>
                            {{-- Inputet per te dhenat e aksesit. --}}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="username">{{ __('perkthime.emerprd') }}</label>
                                            <input id="username" type="text" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" name="username" placeholder="{{ __('perkthime.emerprdplc') }}" autocomplete="off" spellcheck="false" required>
                                            @error('username')
                                                <span id="username-error" class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror                                                
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emailtxb">{{ __('perkthime.emailprd') }}</label>
                                            <input id="emailtxb" type="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="{{ __('perkthime.emailprdplc') }}" required>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="passwordtxb">{{ __('perkthime.fjalekalimiprd') }}</label>
                                            <input id="passwordtxb" type="password" value="{{ old('password') }}" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="{{ __('perkthime.fjalekalimiprdplc') }}" required>
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="flefshmeriatxb">{{ __('perkthime.flefshmeriatxb') }}</label>
                                            <input id="flefshmeriatxb" type="date" value="{{ old('vlefshmeria') }}" class="form-control @error('vlefshmeria') is-invalid @enderror" name="vlefshmeria" placeholder="{{ __('perkthime.vendosvlefshmerine') }}" required>
                                            @error('vlefshmeria')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <div class="form-group">
                                            <label for="viskalurl">{{ __('perkthime.urlperfiskalizim') }}</label>
                                            <input id="viskalurl" type="text" value="{{ old('fiskal_url') }}" class="form-control" name="fiskal_url" placeholder="{{ __('perkthime.plcurlperfiskalizim') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Titulli per te dhenat gjeneraliste. --}}
                            <div class="card-header mt-n3 titullilartpr">
                                {{ __('perkthime.tedhenatgjeneraliste') }}
                            </div>
                            {{-- Inputi per te dhenat gjeneraliste. --}}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emertxb">{{ __('perkthime.emerop') }}</label>
                                            <input id="emertxb" type="text" class="form-control" value="{{ old('emer') }}" placeholder="{{ __('perkthime.emeropplc') }}" name= "emer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
                                            <input id="mbiemertxb" type="text" class="form-control" value="{{ old('mbiemer') }}" placeholder="{{ __('perkthime.mbiemropplc') }}" name= "mbiemer" required>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="kompaniaxb">{{ __('perkthime.kompaniafnt') }}</label>
                                            <input id="kompaniaxb" type="text" class="form-control" value="{{ old('kompania') }}" placeholder="{{ __('perkthime.kompaniafntplc') }}" name= "kompania">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="niptitxb">{{ __('perkthime.nipti') }}</label>
                                            <input id="niptitxb" type="text" class="form-control" value="{{ old('nipti') }}" placeholder="{{ __('perkthime.niptiplc') }}" name= "nipti">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
                                            <input id="numer_telefonitxb" type="number" class="form-control" value="{{ old('telefon') }}" placeholder="{{ __('perkthime.nrtelopplc') }}" name= "telefon">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
                                            <select name="id_qyteti" id="qytetiselect" class="form-control" value="{{ old('id_qyteti') }}">
                                                @foreach ($qytetet  as $qyteti)
                                                    <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
                                                @endforeach
                                            </select>
                                            @error('id_qyteti')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
                                            <input id="adresatxb" type="text" class="form-control" value="{{ old('adresa') }}" placeholder="{{ __('perkthime.adresaopplc') }}" name= "adresa">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="lagjatxb">{{ __('perkthime.lagjaprf') }}</label>
                                            <input id="lagjatxb" type="text" class="form-control" value="{{ old('lagja') }}" placeholder="{{ __('perkthime.lagjaprfplc') }}" name= "lagja">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Titulli per te shtimin e dyqanit. --}}
                            <div class="card-header mt-n3 titullilartpr">
                                {{ __('perkthime.tedhenatedyqanit') }}
                            </div>
                            {{-- Te dhenat per shtimin e dyqanit --}}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="emridyqanit">{{ __('perkthime.emridyqanit') }}</label>
                                            <input id="emridyqanit" type="text" value="{{ old('dyqani') }}" class="form-control @error('dyqani') is-invalid @enderror" placeholder="{{ __('perkthime.vendosemrindyqanit') }}" name="dyqani" required>
                                            @error('dyqani')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="njesiabiznesit">{{ __('perkthime.njesiabiznesit') }}</label>
                                            <input id="njesiabiznesit" value="{{ old('njesia_biznesit') }}" type="text" class="form-control" placeholder="{{ __('perkthime.vendosnjesineebiznesit') }}" name="njesia_biznesit">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="qytetiselectdyqani">{{ __('perkthime.qytetiop') }}</label>
                                            <select name="id_qytetit_dyqani" id="qytetiselectdyqani" class="form-control" value="{{ old('id_qytetit_dyqani') }}">
                                                @foreach ($qytetet  as $qyteti)
                                                    <option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="adresadyqanit">{{ __('perkthime.adresadyqanit') }}</label>
                                            <input id="adresadyqanit" type="text" value="{{ old('adresadyqanit') }}" class="form-control @error('adresadyqanit') is-invalid @enderror" placeholder="{{ __('perkthime.vendosadresendyqanit') }}" name="adresadyqanit" required>
                                            @error('adresadyqanit')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="numer_telefonitdyqanit">{{ __('perkthime.nrtelop') }}</label>
                                            <input id="numer_telefonitdyqanit" type="number" class="form-control" value="{{ old('telefondyqani') }}" placeholder="{{ __('perkthime.vendosnrtelefoni') }}" name= "telefondyqani">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                        <div class="form-group">
                                            <label for="pershkrimi">{{ __('perkthime.pershkrimiart') }}</label>
                                            <textarea id="pershkrimi" class="form-control" value="{{ old('pershkrimi') }}" placeholder="{{ __('perkthime.vendospershkrimin') }}" name="pershkrimi"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Titulli per privilegjet. --}}
                            <div class="card-header mt-n3 titullilartpr">
                                {{ __('perkthime.privilegjetadmin') }}
                            </div>
                            {{-- Trupi per privilegjet --}}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 align-center m-b--15">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selektotegjithe">
                                            <label class="form-check-label bold-text" for="selektotegjithe">
                                                {{ __('perkthime.selektotegjithe') }}
                                            </label>
                                        </div>
                                        <hr>
                                    </div>
                                    @php $indexKategori = 0; @endphp
                                    @foreach ($privilegjetKategori as $key => $kategoria)
                                        @php $indexKategori ++; @endphp
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                                            <div class="row mt-2">
                                                <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9 col-xl-9">
                                                    <div class="form-check">
                                                        <input class="form-check-input" onchange="checkKategori('{{$key}}')" type="checkbox" value="{{$key}}" id="kategoria{{$key}}">
                                                        <label data-target="#kategoria{{$indexKategori}}" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="kategoria{{$indexKategori}}" class="form-check-label bold-text class-pointer">
                                                            {{$key}}
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3 col-xl-3 class-pointer">
                                                    <i class="fa fa-chevron-down" aria-hidden="true" data-target="#kategoria{{$indexKategori}}" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="kategoria{{$indexKategori}}"></i>
                                                </div>
                                            </div>
                                            <div class="collapse" id="kategoria{{$indexKategori}}">
                                                @foreach($kategoria as $privilegji)
                                                    <div class="form-check ml-3">
                                                        <input class="form-check-input {{$key}}" onchange="checkPrivilegj('{{$key}}')" type="checkbox" value="{{$privilegji->id}}" name="merrprivilegjet[]" id="privilegji{{$privilegji->id}}">
                                                        <label class="form-check-label" for="privilegji{{$privilegji->id}}">
                                                            {{$privilegji->desc}}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            {{-- Butoni submit per shtimin e administratorit --}}
                            <div class="card-footer">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary float-right">{{ __('perkthime.shtobtnadmin') }}</button>        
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

            var newdate = new Date();
            newdate.setYear(newdate.getFullYear() + 1);
            let dataRe = new Date(newdate).toISOString().split('T')[0];
            $('#flefshmeriatxb').val(dataRe);

            // Kur cekojme butonin "selektoji te gjitha".
            $("#selektotegjithe").click(function() {
                let checkboxs = $("input:checkbox");
                if($(this).is(":checked")){
                    for (let index = 0; index < checkboxs.length; index++) {
                        checkboxs[index].indeterminate = false;
                        checkboxs[index].checked = true;
                    }
                } else {
                    for (let index = 0; index < checkboxs.length; index++) {
                        checkboxs[index].indeterminate = false;
                        checkboxs[index].checked = false;
                    }
                }
            });
        });

        // Kur cekojme nje kategori.
        function checkKategori(kategori) {
            let merrElementetEKategoris = document.getElementsByClassName(kategori);
            let eshteECekuar = document.getElementById('kategoria' + kategori).checked;
            if (eshteECekuar) {
                for (let index = 0; index < merrElementetEKategoris.length; index++) {
                    merrElementetEKategoris[index].checked = true;
                }
            } else {
                for (let index = 0; index < merrElementetEKategoris.length; index++) {
                    merrElementetEKategoris[index].checked = false;
                }
            }
        }

        // Kur cekojme nje privilegj.
        function checkPrivilegj(kategoria) {
            let merrElementetEKategoris = document.getElementsByClassName(kategoria);
            let iKaPrivilegjet = true;
            let iKaPjeserisht = false;
            for (let index = 0; index < merrElementetEKategoris.length; index++) {
                if (!merrElementetEKategoris[index].checked) {
                    iKaPrivilegjet = false;
                } else {
                    iKaPjeserisht = true;
                }
            }

            if (iKaPrivilegjet) {
                document.getElementById('kategoria' + kategoria).indeterminate = false;
                document.getElementById('kategoria' + kategoria).checked = true;
            } else if(!iKaPrivilegjet && iKaPjeserisht) {
                document.getElementById('kategoria' + kategoria).indeterminate = true;
            } else if(!iKaPrivilegjet && !iKaPjeserisht) {
                document.getElementById('kategoria' + kategoria).indeterminate = false;
                document.getElementById('kategoria' + kategoria).checked = false;
            }
        }

    </script>
 
@endsection