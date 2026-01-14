@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <form id="formaprivilegjiroli" method="POST" action="/parametra/perditesoprivilegjetrolit" autocomplete="off">
                        @csrf
                        <div class="card">
                            <div class="card-header titullilartpr">
                                <div class="row" style="width:100%;">
                                    <div class="col-md-12 kokatabele">
                                        <a href="{{ url()->previous() }}" class="btn btn-lg">
                                            <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                        </a>
                                        {{ __('perkthime.perditesoprivilegjetrolit') }}
                                        <u class="ml-1"> {{ $roli->desc }}</u>
                                        <div class="float-right">
                                            <label class="form-check-label" for="selektotegjithe">
                                                {{ __('perkthime.selektotegjithe') }}
                                            </label>
                                            <input class="form-check-input ml-2 mt-2" type="checkbox" id="selektotegjithe">
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <input type="hidden" value="{{ $roli->id }}" name="idRole">
                                    @php $indexKategori = 0; @endphp
                                    @foreach ($privilegjetKategori as $key => $kategoria)
                                        @php $indexKategori ++; @endphp
                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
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
                                                    @php $kaprivilegj = false; @endphp
                                                    @foreach ($privilegjetERolit  as $privilegjiRolit)
                                                        @if ($privilegji->id == $privilegjiRolit->permission_id)
                                                            @php $kaprivilegj = true; @endphp
                                                        @endif
                                                    @endforeach
                                                    @if ($kaprivilegj)
                                                        <div class="form-check ml-3">
                                                            <input class="form-check-input {{$key}}" onchange="checkPrivilegj('{{$key}}')" type="checkbox" value="{{$privilegji->id}}" name="merrprivilegjet[]" id="privilegji{{$privilegji->id}}" checked>
                                                            <label class="form-check-label" for="privilegji{{$privilegji->id}}">
                                                                {{$privilegji->desc}}
                                                            </label>
                                                        </div>
                                                    @else
                                                        <div class="form-check ml-3">
                                                            <input class="form-check-input {{$key}}" onchange="checkPrivilegj('{{$key}}')" type="checkbox" value="{{$privilegji->id}}" name="merrprivilegjet[]" id="privilegji{{$privilegji->id}}">
                                                            <label class="form-check-label" for="privilegji{{$privilegji->id}}">
                                                                {{$privilegji->desc}}
                                                            </label>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-warning float-right butonisubm">{{ __('perkthime.peditesoprirolit') }}</button>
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

let privilegjetKategori = [];
        let privilegjetERolit = @php echo $privilegjetERolit @endphp;

        // Marrim ne nje vektor javascript katetegorite dhe privilegjet.
        let objekt = {};
        let nrTotal = 0;
        let eKaKategorine;
        let kaPrivilegj;
        let kaPjeserisht;
        @foreach($privilegjetKategori as $key => $kategori)
            objekt = {
                kategoria: '@php echo $key @endphp',
                privilegjet: []
            }
            eKaKategorine = true;
            kaPjeserisht = false;
            @foreach($kategori as $privilegji)
                nrTotal ++;
                objekt.privilegjet.push({
                    id: @php echo $privilegji->id @endphp,
                    name: '@php echo $privilegji->name @endphp',
                    desc: '@php echo $privilegji->desc @endphp',
                    category: '@php echo $privilegji->category @endphp'
                });
                kaPrivilegj = privilegjetERolit.find(privilegjet => {return privilegjet.permission_id == @php echo $privilegji->id @endphp});
                if (!kaPrivilegj) {
                    eKaKategorine = false;
                } else {
                    kaPjeserisht = true;
                }
            @endforeach
            privilegjetKategori.push(objekt);
            if (eKaKategorine) {
                document.getElementById('kategoria' + '@php echo $key @endphp').indeterminate = false;
                document.getElementById('kategoria' + '@php echo $key @endphp').checked = true;
            } else if(!eKaKategorine && kaPjeserisht) {
                document.getElementById('kategoria' + '@php echo $key @endphp').indeterminate = true;
            }
        @endforeach

        if (privilegjetERolit.length == nrTotal) {
            document.getElementById('selektotegjithe').checked = true;
        }

        $(document).ready(function(){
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