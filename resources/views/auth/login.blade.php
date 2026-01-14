@extends('layouts.auth')

@section('content')
    <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center" style="background: url('{{ asset('public/img/backgroundForLogin.webp') }}');">
        <form method="POST" action="{{ route('login') }}" class="needs-validation" autocomplete="off">
            @csrf
            <div class="card" style="width: 20rem;">
                <div class="card-header justify-content-center" style="background-color: #0f93a4;">
                    <h4 class="text-white">{{ __('perkthime.kycunesisteim') }}</h4>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="email">{{ __('perkthime.emaili') }}</label>
                        <input id="email" type="text" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror"
                            name="email" tabindex="1" required autofocus autocomplete="email">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div class="d-block">
                            <label for="password" class="control-label">{{ __('perkthime.fjalekalimi') }}</label>
                        </div>
                        <input id="password" type="password" class="form-control  @error('password') is-invalid @enderror" name="password" tabindex="2" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="remember" class="custom-control-input" tabindex="3" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="remember">{{ __('perkthime.membajmend') }}</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <button style="background-color: #0f93a4;" type="submit" class="btn btn-lg text-white btn-block" tabindex="4">
                            {{ __('perkthime.loginbtn') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <footer class="main-footer" style="background-color: #0f93a4; position:absolute; bottom:0; width:100%;">
            <div class="footer-left" style="color: #fff;">
                2021- Menaxhim biznesi
            </div>
        </footer>
    </section>
@endsection
