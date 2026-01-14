@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form id="konfigurimet" method="POST" action="/parametra/konfigurimet" autocomplete="off">
                        @csrf 
                        @method('patch')
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3 col-xl-3">
                                <div class="card">
                                    <div class="card-header titullilart">
                                        {{__('perkthime.perditesokonfigurimetlogo')}}
                                    </div>
                                    <div class="card-body">                                       
                                        <input type="hidden" name="fotografia" id="fotografia">
                                        <div class="avatar-upload">
                                            <div class="avatar-edit">                                    
                                                <input type='file' id="imageUpload" name="fotoperngarkim" accept=".png, .jpg, .jpeg" />
                                                <label for="imageUpload"><i class="fas fa-edit" style="width: 34px; height: 17px; margin-top: 7px;"></i></label>
                                            </div>
                                            <div class="avatar-preview">
                                                <div id="imagePreview" style="background-image: url('{{ asset('/public/img/konfigurime/'.$konfigurimet[0]->vlera) }}');">
                                                    
                                                </div>
                                            </div>
                                        </div>                                                   
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-9 col-lg-9 col-xl-9">
                                <div class="card">
                                    <div class="card-header titullilart">
                                        {{ __('perkthime.perditesokonfigurimet') }}
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="subjektitregtar">{{__('perkthime.perditesokonfigurimetsubjekttreg')}}</label>
                                                    <input id="subjektitregtar" type="text" class="form-control" placeholder="" name= "{{$konfigurimet[1]->tipi}}"  value="{{$konfigurimet[1]->vlera}}" required>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="nuis">{{__('perkthime.perditesokonfigurimetnuis')}}</label>
                                                    <input id="nuis" type="text" class="form-control" placeholder="" name= "{{$konfigurimet[2]->tipi}}" value="{{$konfigurimet[2]->vlera}}" required>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="telefon">{{__('perkthime.perditesokonfigurimettelefon')}}</label>
                                                    <input id="telefon" type="text" class="form-control" placeholder="" name= "{{$konfigurimet[3]->tipi}}"  value="{{$konfigurimet[3]->vlera}}" required>
                                                </div>
                                            </div>                                       
                                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="email">{{__('perkthime.perditesokonfigurimetemail')}}</label>
                                                    <input id="email" type="text" class="form-control" name= "{{$konfigurimet[4]->tipi}}"  value="{{$konfigurimet[4]->vlera}}" required>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="adresa">{{__('perkthime.perditesokonfigurimetadresa')}}</label>
                                                    <input id="adresa" type="text" class="form-control" name="{{$konfigurimet[5]->tipi}}"  value="{{$konfigurimet[5]->vlera}}" required>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                                <div class="custom-control custom-switch mt-4">
                                                    <input type="checkbox" class="custom-control-input" id="shfaqsasinekonvertuese" data-toggle="switch" name="{{$konfigurimet[6]->tipi}}">
                                                    <label class="custom-control-label" for="shfaqsasinekonvertuese">{{__('perkthime.shfaqsasinekonvertuese')}}</label>
                                                </div>
                                            </div>
                                            {{-- <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4 col-xl-4">
                                                <div class="form-group">
                                                    <label for="printeriselect">{{ __('perkthime.printerat') }}</label>
                                                    <select name="emri_printerit" id="printeriselect" class="form-control">
                                                        <option id="idzgjidhprinterin">{{ __('perkthime.zgjidhprinetrin') }}</option>
                                                        @foreach ($printerat  as $printeri)
                                                            @php
                                                                $merrPrinterin = isset($konfigurimet[7]->vlera) ? $konfigurimet[7]->vlera : "";
                                                            @endphp
                                                            @if ($printeri == $merrPrinterin)
                                                                <option selected value="{{$printeri}}">{{$printeri}} </option>
                                                            @else
                                                                <option value="{{$printeri}}">{{$printeri}} </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <button id="butonisubm" type="submit" class="btn btn-primary float-right butonisubm">{{ __('perkthime.perditesokonfigurimetbuton') }}</button>
                                    </div>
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

        let sasiaKonvertuese = @php echo $konfigurimet[6]->vlera; @endphp

        if (sasiaKonvertuese) {
            $('#shfaqsasinekonvertuese').prop('checked', true);
            $("#shfaqsasinekonvertuese").val(true);
        } else {
            $('#shfaqsasinekonvertuese').prop('checked', false);
            $("#shfaqsasinekonvertuese").val(false);
        }

        $(document).ready(function(){

            // Ndryshon foton e profilit.
            $("#shfaqsasinekonvertuese").change(function() {
                let eshteECekuar = $("#shfaqsasinekonvertuese").is(':checked');
                if (eshteECekuar) {
                    $("#shfaqsasinekonvertuese").val(true);
                } else {
                    $("#shfaqsasinekonvertuese").val(false);
                }
            });

            // Ndryshon foton e profilit.
            $("#imageUpload").change(function() {
                readURL(this);
            });

        });

        // Zevendeson foton e profilit.
        window.readURL = function (input) {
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