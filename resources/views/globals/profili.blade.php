@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>{{ $perdoruesi->emer }} {{ $perdoruesi->mbiemer }}</h4>
                        </div>
                        <div class="card-body">
                            <form action="/profili/ndryshofoto" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="fotografia" id="fotografia" >
                                <div class="avatar-upload">
                                    <div class="avatar-edit">                                    
                                        <input type='file' id="imageUpload" name="fotoperngarkim" accept=".png, .jpg, .jpeg" />
                                        <label for="imageUpload"><i class="fas fa-edit" style="width: 34px; height: 17px; margin-top: 7px;"></i></label>
                                    </div>
                                    <div class="avatar-preview">
                                        <div id="imagePreview" style="background-image: url('{{ asset('public/img/fotoprofili/'.$perdoruesi->foto) }}');">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success btn-sm float-right" id="butoniperndryshim" style="display: none;">{{ __('perkthime.ndryshobtn') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    {{-- Te dhenat e profilit --}}
                    <div class="card">
                        <div class="card-header">
                            <h4>{{ __('perkthime.tedhetatpergjithshme') }}</h4>
                        </div>
                        <div class="card-body">
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.emerprf') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->emer }} 
                                </span>
                            </p>
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.mbiemerprf') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->mbiemer }}
                                </span>
                            </p>
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.username') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->username }}
                                </span>
                            </p>
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.emailiprofil') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->email }}
                                </span>
                            </p>
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.telefoniprofil') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->telefon }}
                                </span>
                            </p> 
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.shtetiprofil') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->shteti }}
                                </span>
                            </p>                            
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.qyttiprofil') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->qyteti }}
                                </span>
                            </p>
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.adresaprf') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->adresa }}
                                </span>
                            </p>  
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.lagjaprf') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->lagja }}
                                </span>
                            </p> 
                            <p class="clearfix">
                                <span class="float-left">
                                    {{ __('perkthime.rruga') }}
                                </span>
                                <span class="float-right text-muted">
                                    {{ $perdoruesi->rruga }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    {{-- Perditesimi i te dhenave --}}
                    <div class="row">
                        <div class="col-md-12">
                            <form action="/profili/perditesoprofil" method="POST" autocomplete="off">
                                @csrf @method('patch')
                                <div class="card">
                                    <div class="card-header">
                                        <h4>{{ __('perkthime.editoprofilin') }}</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="emri">{{ __('perkthime.emeriedit') }}</label>
                                                    <input type="text" name="emer" id="emri" value="{{ $perdoruesi->emer }}" class="form-control" required>                                                    
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="mbiemri">{{ __('perkthime.mbiemeredit') }}</label>
                                                    <input type="text" name="mbiemer" id="mbiemri" value="{{ $perdoruesi->mbiemer }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="username">{{ __('perkthime.username') }}</label>
                                                    <input type="text" name="username" id="username" value="{{ $perdoruesi->username }}" class="form-control" required>                                                    
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email">{{ __('perkthime.emailiprofil') }}</label>
                                                    <input type="text" name="email" id="email" value="{{ $perdoruesi->email }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="telefon">{{ __('perkthime.telefonedit') }}</label>
                                                    <input type="text" name="telefon" id="telefon" value="{{ $perdoruesi->telefon }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="adresa">{{ __('perkthime.adresaprf') }}</label>
                                                    <input type="text" name="adresa" id="adresa" value="{{ $perdoruesi->adresa }}" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="lagja">{{ __('perkthime.lagjaprf') }}</label>
                                                    <input type="text" name="lagja" id="lagja" value="{{ $perdoruesi->lagja }}" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="rruga">{{ __('perkthime.rruga') }}</label>
                                                    <input type="text" name="rruga" id="rruga" value="{{ $perdoruesi->rruga }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer mt-n4">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-warning float-right">{{ __('perkthime.perditesobtn') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    {{-- @role('admin') --}}
                        <div class="row">
                            <div class="col-md-12">
                                <form action="/profili/ndryshofjalekalim" method="post" autocomplete="off">   
                                    @csrf  @method('patch')
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>{{ __('perkthime.ndryshofjalekalimin') }}</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="fjalekalimivjeter">{{ __('perkthime.fjalekalimivjeter') }}</label>
                                                        <input type="password" name="fjalekalimivjeter" id="fjalekalimivjeter" class="form-control @error('fjalekalimivjeter') is-invalid @enderror">                                                        
                                                        @error('fjalekalimivjeter')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="fjalekalimiri">{{ __('perkthime.fjalekalimiri') }}</label>
                                                        <input type="password" name="fjalekalimiri" id="fjalekalimiri" class="form-control @error('fjalekalimiri') is-invalid @enderror">
                                                        @error('fjalekalimiri')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="konfirmofjalekalim">{{ __('perkthime.konfirmofjalekalim') }}</label>
                                                        <input type="password" name="konfirmofjalekalim" id="konfirmofjalekalim" class="form-control @error('konfirmofjalekalim') is-invalid @enderror">
                                                        @error('konfirmofjalekalim')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <button type="submit" class="btn btn-warning float-right">{{ __('perkthime.ndryshobtn') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    {{-- @endrole --}}
                </div>
            </div> 
        </div>
    </section>
    
@endsection

@section('scripts')

    <script>

        $(document).ready(function(){

            //Ndryshon foton e profilit
            $("#imageUpload").change(function() {
                readURL(this);
                $('#butoniperndryshim').show();
            });

        });

        //Zevendeson foton e profilit
        window.readURL = function (input) 
        {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').css('background-image', 'url('+e.target.result +')');
                    $('#imagePreview').hide();
                    $('#imagePreview').fadeIn(650);
                    $('#fotografia').val(e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

    </script>
 
@endsection