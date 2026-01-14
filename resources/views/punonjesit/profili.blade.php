@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
					<div class="profile-header">
						<div class="profile-header-cover">
							<img src="{{ asset('public/img/PunonjesCover.png') }}">
						</div>
						<div class="profile-header-content">
							<div class="profile-header-img">
								<img src="{{ asset('public/img/fotoprofili/'.$punonjes->foto) }}">
							</div>
							<div class="profile-header-info">
								<h4 class="titujtprf">{{$punonjes->emer}} {{$punonjes->mbiemer}}</h4>
								<p class="titujtprf">{{$punonjes->desc}}
                                    @if ($punonjes->statusi)
                                        <span class="statusfature2 ml-3">{{__('perkthime.statusadminaktin')}}</span>
                                    @else
                                        <span class="statusfature1 ml-3">{{__('perkthime.statusadminjoaktin')}}</span>
                                    @endif
                                </p>
								<button type="button" id="btneditprf" class="btn btn-sm btn-primary mb-2">{{ __('perkthime.editotedhenat') }}</button>
								<button type="button" id="btneditoakses" class="btn btn-sm btn-warning mb-2">{{ __('perkthime.nryshoaksesin') }}</button>
							</div>
						</div>
					</div>
					<nav>
						<div class="nav" role="tablist">
							<a class="nav-link nav-item nav-itemprf active" id="profilioperator" data-toggle="tab" href="#profiltab" role="tab" aria-controls="profilioperator" aria-selected="false">{{ __('perkthime.profiliop') }}</a>
							<a class="nav-item nav-link nav-itemprf" id="idfaturathyrese" data-toggle="tab" href="#faturathyresetab" role="tab" aria-controls="idfaturathyrese" aria-selected="false">{{ __('perkthime.faturathyreseop') }}</a>
							<a class="nav-item nav-link nav-itemprf" id="idfaturatdalese" data-toggle="tab" href="#faturatdalesetab" role="tab" aria-controls="idfaturatdalese" aria-selected="false">{{ __('perkthime.faturatdaleseop') }}</a>
						</div>
					</nav>
					<div class="tab-content">
						{{-- Te dhenat --}}
						<div class="tab-pane fade show active" id="profiltab" role="tabpanel" aria-labelledby="profilioperator">
							<div class="row">											
								<div class="col-md-12">
									{{-- Te dhenat --}}
									<div class="card" id="profilipaedit">
										<div class="card-body">
											<div class="row">
												<div class="col-md-12">
													<div class="row">
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="emertxb">{{ __('perkthime.emerop') }}</label>
																<input id="emertxb" type="text" class="form-control" value="{{ $punonjes->emer}}" placeholder="{{ __('perkthime.emerop') }}" name= "emer" disabled>
															</div>
														</div>
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="mbiemertxb">{{ __('perkthime.mbiemrop') }}</label>
																<input id="mbiemertxb" type="text" class="form-control" value="{{$punonjes->mbiemer}}" placeholder="{{ __('perkthime.mbiemrop') }}" name= "mbiemer" disabled>
															</div>
														</div>
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="emailprd1">{{ __('perkthime.emailprd') }}</label>
																<input id="emailprd1" type="text" class="form-control" value="{{ $punonjes->email}}" placeholder="{{ __('perkthime.emailprd') }}" name= "email" disabled>
															</div>
														</div>
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="emerprd1">{{ __('perkthime.emerprd') }}</label>
																<input id="emerprd1" type="text" class="form-control" value="{{ $punonjes->username}}" placeholder="{{ __('perkthime.emerprd') }}" name= "username" disabled>
															</div>
														</div>
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="qytetiselect">{{ __('perkthime.qytetiop') }}</label>
																<input id="qytetiselect" type="text" class="form-control" value="{{$punonjes->qyteti}}" placeholder="{{ __('perkthime.qytetiop') }}" name= "qyteti" disabled>
															</div>
														</div>
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="adresatxb">{{ __('perkthime.adresaop') }}</label>
																<input id="adresatxb" type="text" class="form-control" value="{{$punonjes->adresa}}" placeholder="{{ __('perkthime.adresaop') }}" name= "adresa" disabled>
															</div>
														</div>
                                                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                                            <div class="form-group">
                                                                <label for="rrugayxb">{{ __('perkthime.rruga') }}</label>
                                                                <input id="rrugayxb" type="text" class="form-control" value="{{$punonjes->rruga}}" placeholder="{{ __('perkthime.vendosrrugen') }}" name= "rruga" disabled>
                                                            </div>
                                                        </div>
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="lagjatxb">{{ __('perkthime.lagjaop') }}</label>
																<input id="lagjatxb" type="text" class="form-control" value="{{$punonjes->lagja}}" placeholder="{{ __('perkthime.lagjaop') }}" name= "lagja" disabled>
															</div>
														</div>
														<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
															<div class="form-group">
																<label for="numer_telefonitxb">{{ __('perkthime.nrtelop') }}</label>
																<input id="numer_telefonitxb" type="number" class="form-control" value="{{$punonjes->telefon}}" placeholder="{{ __('perkthime.nrtelop') }}" name= "numer_telefoni" disabled>
															</div>
														</div>																		
													</div>
												</div>
											</div>															
										</div>
									</div>

									{{-- Edit te dhenat --}}
									<div class="card" id="profilimeedit" style="display: none;">
										<div class="card-header titullilartprup">
											{{ __('perkthime.tedhenatgjeneralisteprd') }}
										</div>
										<div class="card-body">
											<form class="needs-validation" method="POST" action="/punonjesit/perditesoprofilin" autocomplete="off">
												@csrf 
												@method('patch')
												<input type="hidden" name="id" id="idepunonjesit" value="{{$punonjes->id}}">
												<div class="row">
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="emertperditedo">{{ __('perkthime.emerop') }}</label>																			
															<input id="emertperditedo" type="text" class="form-control" value="{{ $punonjes->emer}}" placeholder="{{ __('perkthime.emerop') }}" name= "emer" required>
														</div>
													</div>
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="mbiemerperditeso">{{ __('perkthime.mbiemrop') }}</label>
															<input id="mbiemerperditeso" type="text" class="form-control" value="{{$punonjes->mbiemer}}" placeholder="{{ __('perkthime.mbiemrop') }}" name= "mbiemer" required>
														</div>
													</div>
                                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="roliselect">{{ __('perkthime.roliop') }}</label>
                                                            <select name="id_role" id="roliselect" class="form-control" value="{{ old('id_role') }}">
                                                                @foreach ($rolet  as $roli)
                                                                    @if ($punonjes->role_id == $roli->id)
                                                                        <option value="{{$punonjes->role_id}}" selected>{{$roli->desc}}</option>
                                                                    @else
                                                                        <option value="{{$roli->id}}">{{$roli->desc}} </option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="qytetiselectperditeso">{{ __('perkthime.qytetiop') }}</label>
															<select name="id_qyteti" id="qytetiselectperditeso" class="form-control" value="{{ old('id_qyteti') }}" required>
																@foreach ($qytetet  as $qyteti)
																	@if ($punonjes->id_qyteti == $qyteti->id)
																		<option value="{{$qyteti->id}}" selected>{{$qyteti->qyteti}} </option>
																	@else
																		<option value="{{$qyteti->id}}">{{$qyteti->qyteti}} </option>
																	@endif																					
																@endforeach
															</select>
														</div>
													</div>
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="adresaperditeso">{{ __('perkthime.adresaop') }}</label>
															<input id="adresaperditeso" type="text" class="form-control" value="{{$punonjes->adresa}}" placeholder="{{ __('perkthime.adresaop') }}" name= "adresa">
														</div>
													</div>
                                                    <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
                                                        <div class="form-group">
                                                            <label for="rruga">{{ __('perkthime.rruga') }}</label>
                                                            <input id="rruga" type="text" class="form-control" value="{{$punonjes->rruga}}" placeholder="{{ __('perkthime.vendosrrugen') }}" name= "rruga">
                                                        </div>
                                                    </div>
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="lagjaperditeso">{{ __('perkthime.lagjaop') }}</label>
															<input id="lagjaperditeso" type="text" class="form-control" value="{{$punonjes->lagja}}" placeholder="{{ __('perkthime.lagjaop') }}" name= "lagja">
														</div>
													</div>
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="numer_telefoniperdieso">{{ __('perkthime.nrtelop') }}</label>
															<input id="numer_telefoniperdieso" type="number" class="form-control" value="{{$punonjes->telefon}}" placeholder="{{ __('perkthime.nrtelop') }}" name= "telefon">
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-12">
														<div class="form-group">
															<button id="butonisubm" type="submit" class="btn btn-warning float-right">
																{{ __('perkthime.perditesobtnopr') }}
															</button>
														</div>
													</div>
												</div> 															
											</form>
										</div>
									</div>

									{{-- Edit akses --}}
									<div class="card" id="editaksesitab" style="display: none;">
										<div class="card-header titullilartprup">
											{{ __('perkthime.tedhenataksesitprd') }}
										</div>
										<div class="card-body">
											<form class="needs-validation" method="POST" action="/punonjesit/perditesotedhenataksesitpop" autocomplete="off">
												@csrf 
												@method('patch')
												<input type="hidden" name="id" value="{{$punonjes->id}}">
												<div class="row">
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="username">{{ __('perkthime.emerprd') }}</label>																			
															<input id="username" type="text" value="{{$punonjes->username}}" class="form-control @error('username') is-invalid @enderror"name="username" required>
															@error('username')
																<span class="invalid-feedback" role="alert">
																	<strong>{{ $message }}</strong>
																</span>
															@enderror
														</div>
													</div>
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<div class="form-group">
															<label for="emailperditesoss">{{ __('perkthime.emailprd') }}</label>
															<input id="emailperditesoss" type="email" value="{{$punonjes->email}}" class="form-control @error('email') is-invalid @enderror"name="email" placeholder="{{ __('perkthime.emailprd') }}" required>
															@error('email')
																<span class="invalid-feedback" role="alert">
																	<strong>{{ $message }}</strong>
																</span>
															@enderror
														</div>
													</div>
													<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4">
														<label for="passwordperditeso" id="labelfjak">{{ __('perkthime.fjalekalimiprd') }}</label>
														<div class="input-group">
															<div class="input-group-text">
																<input id="idcheckboxPassword" type="checkbox" name="lejopasword" onclick="ndyshoPasswordin()">
															</div>
															<input id="passwordperditeso" type="password" value="" class="form-control @error('password') is-invalid @enderror"name="password" placeholder="{{ __('perkthime.fjalekalimiprd') }}" disabled required>
															@error('password')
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
															<button id="butonisubmpasw" type="submit" class="btn btn-warning float-right">{{ __('perkthime.perditesobtnopr') }}</button>
														</div>
													</div>
												</div>
											</form>          
										</div>
									</div>
								</div>
							</div>
						</div>

						{{-- Faturat hyrese --}}
						<div class="tab-pane fade" id="faturathyresetab" role="tabpanel" aria-labelledby="idfaturathyrese">
							<div class="card">
								<div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="reportrangefaturahyrese">{{ __('perkthime.filtromedate') }}</label>
                                                <div class="form-control" id="reportrangefaturahyrese" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                                    <i class="fa fa-calendar"></i>&nbsp;
                                                    <span></span> <i class="fa fa-caret-down"></i>
                                                    <input type="hidden" id="startrange">
                                                    <input type="hidden" id="endrange">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="fitromegjendjefaturehyrese">{{ __('perkthime.filtromegjendjefature') }}</label>
                                                <select id="fitromegjendjefaturehyrese" class="form-control">
                                                    <option value="0" selected>{{__('perkthime.tegjitha')}}</option>
                                                    <option value="3">{{__('perkthime.statusgjendjefaturepaguar')}}</option>
                                                    <option value="2">{{__('perkthime.statusgjendjefaturepjeserisht')}}</option>
                                                    <option value="1">{{__('perkthime.statusgjendjefaturepapaguar')}}</option>
                                                    <option value="4">{{__('perkthime.statusgjendjefatureanulluar')}}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
									<table class="table table-striped" id="tabelafaturavehyrese" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th style="min-width: 86px;">{{ __('perkthime.aksione') }} </th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datakrijimit') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datapagimit') }}</th>
                                            <th>{{ __('perkthime.nrifatures') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.gjendjafat') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.furnitori') }}</th>
                                            <th>{{ __('perkthime.shumatotale') }}</th>
                                            <th>{{ __('perkthime.shumapaguar') }}</th>
                                            <th>{{ __('perkthime.nentotapatvshlift') }}</th>
                                            <th style="min-width: 60px;">{{ __('perkthime.nentotalift') }}</th>
                                            <th>{{ __('perkthime.zbritjaextra') }}</th>
                                            <th>{{ __('perkthime.transporti') }}</th>
                                            <th style="min-width: 130px;" class="roundet-colona-fundit">{{ __('perkthime.shenimeftr') }}</th>
                                        </thead>
                                        <tbody>                                            
                                        </tbody>
                                    </table>
								</div>
							</div>
						</div>

						{{-- Faturat dalese --}}
						<div class="tab-pane fade" id="faturatdalesetab" role="tabpanel" aria-labelledby="idfaturatdalese">
							<div class="card">
								<div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="reportrangefaturadalese">{{ __('perkthime.filtromedate') }}</label>
                                                <div class="form-control" id="reportrangefaturadalese" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc;">
                                                    <i class="fa fa-calendar"></i>&nbsp;
                                                    <span></span> <i class="fa fa-caret-down"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="fitromegjendjefaturedalese">{{ __('perkthime.filtromegjendjefature') }}</label>
                                                <select id="fitromegjendjefaturedalese" class="form-control">
                                                    <option value="0" selected>{{__('perkthime.tegjitha')}}</option>
                                                    <option value="3">{{__('perkthime.statusgjendjefaturepaguar')}}</option>
                                                    <option value="2">{{__('perkthime.statusgjendjefaturepjeserisht')}}</option>
                                                    <option value="1">{{__('perkthime.statusgjendjefaturepapaguar')}}</option>
                                                    <option value="4">{{__('perkthime.statusgjendjefatureanulluar')}}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
									<table class="table table-striped" id="tabelafaturavedalese" style="width: 100%;">
                                        <thead>
                                            <th class="roundet-colona-pare"></th>
                                            <th style="min-width: 86px;">{{ __('perkthime.aksione') }} </th>
                                            <th>{{ __('perkthime.tabelanumer') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datakrijimit') }}</th>
                                            <th style="min-width: 50px;">{{ __('perkthime.datapagimit') }}</th>
                                            <th>{{ __('perkthime.nrifatures') }}</th>
                                            <th style="min-width: 70px;">{{ __('perkthime.gjendjafat') }}</th>
                                            <th style="min-width: 100px;">{{ __('perkthime.furnitori') }}</th>
                                            <th>{{ __('perkthime.shumatotale') }}</th>
                                            <th>{{ __('perkthime.shumapaguar') }}</th>
                                            <th>{{ __('perkthime.nentotapatvshlift') }}</th>
                                            <th style="min-width: 60px;">{{ __('perkthime.nentotalift') }}</th>
                                            <th>{{ __('perkthime.zbritjaextra') }}</th>
                                            <th>{{ __('perkthime.transporti') }}</th>
                                            <th style="min-width: 130px;" class="roundet-colona-fundit">{{ __('perkthime.shenimeftr') }}</th>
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

	{{-- SEKSIONI PER FATURAT HYRESE --}}
	{{-- Forma per ta fshire faturen hyrese. --}}
    <form id="formaperfshirjefaturehyrese" method="POST" action="/furnitoret/fshijfature">
        @csrf
        @method('delete')
    </form>

    <!-- Modal per te paguar faturen hyrese. -->
    <div class="modal fade" id="idpaguajfaturenhyrese" tabindex="-1" role="dialog" aria-labelledby="titulmodalpaguajfaturenhyrese" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/furnitoret/paguajfaturen" autocomplete="off">
                    @csrf @method('patch')
                    <div class="modal-header bg-primary">
                        <h5 id="titulmodalpaguajfaturenhyrese" class="modal-title titullimodal">{{ __('perkthime.paguajfaturen') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeaplzb') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="totalifatureshyrese">{{ __('perkthime.shumatotale') }} <span class="shumamonedhehyrese"></span></label>
                                    <input type="hidden" id="idfaturehyrese" name="id_fature">
                                    <input id="totalifatureshyrese" type="number" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" id="containetmenyrepagesehyrese">
                                    <label for="gjendjafatureshyrese">{{ __('perkthime.menyrapageses') }}</label>
                                    <div class="form-group">
                                        <select id="gjendjafatureshyrese" name="id_tip_pagese" class="form-control" value="{{ old('id_tip_pagese') }}">
                                            @foreach ($menyra_pageses as $key => $menyre_pagese)
                                                @if ($key == 0)
                                                    <option selected value="{{$menyre_pagese->id}}">{{$menyre_pagese->pershkrimi_pageses}} </option>
                                                @else 
                                                    <option value="{{$menyre_pagese->id}}">{{$menyre_pagese->pershkrimi_pageses}} </option>
                                                @endif                                                                                
                                            @endforeach
                                        </select>
                                    </div>
                                </div>                
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="datapagesesfaturehyrese">{{ __('perkthime.datapageses') }}</label>
                                    <input id="datapagesesfaturehyrese" type="date" class="form-control @error('data_pageses') is-invalid @enderror" placeholder="{{ __('perkthime.datapageses') }}" name="data_pageses" required>                                         
                                    @error('data_pageses')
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
                                    <label for="pertupaguarhyrese">{{ __('perkthime.pertupaguar') }} <span class="shumamonedhehyrese"></span></label>
                                    <input id="pertupaguarhyrese" onClick="this.select();" type="number" value="{{ old('pertupaguar') }}" class="form-control" placeholder="{{ __('perkthime.pertupaguar') }}" name="pertupaguar" required>                                        
                                    <span id="spampershumepagesehyrese"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="shenimetransaksionhyrese">{{ __('perkthime.shenimetransa') }}</label>
                                    <textarea id="shenimetransaksionhyrese" name="shenime" class="form-control" value="{{ old('shenime') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModalFatureHyrese()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button  type="submit" class="btn btn-primary" >{{ __('perkthime.paguajfaturen') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    {{-- Forma per ta anulluar faturen hyrese. --}}
    <form id="formaperanulliminhyrese" method="POST" action="/furnitoret/anullofaturen">
        @csrf  
        @method('patch')
    </form>

    {{-- Forma per te rikthyer faturen e anulluar hyrese. --}}
    <form id="formaperterikthyefanulluarhyrese" method="POST" action="/furnitoret/rikthefatureneanuluar">
        @csrf
        @method('patch')
    </form>

	{{-- SEKSIONI PER FATURAT DALESE. --}}
	{{-- Forma per ta fshire faturen dalese. --}}
    <form id="formaperfshirjefaturedalese" method="POST" action="/klientet/fshijfature">        
        @csrf
        @method('delete')
    </form>

    <!-- Modal per te paguar faturen dalese. -->
    <div class="modal fade" id="idpaguajfaturendalese" tabindex="-1" role="dialog" aria-labelledby="titulmodalpaguajfaturendalese" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form class="needs-validation" method="POST" action="/klientet/paguajfaturen" autocomplete="off">
                    @csrf @method('patch')
                    <div class="modal-header bg-primary">
                        <h5 id="titulmodalpaguajfaturendalese" class="modal-title titullimodal">{{ __('perkthime.paguajfaturen') }}</h5>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('perkthime.modalpermbajtjeaplzb') }}</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="totalifaturesdalese">{{ __('perkthime.shumatotale') }} <span class="shumamonedhedalese"></span></label>
                                    <input type="hidden" id="idfaturedalese" name="id_fature">
                                    <input id="totalifaturesdalese" type="number" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" id="containetmenyrepagesedalese">
                                    <label for="gjendjafaturesdalese">{{ __('perkthime.menyrapageses') }}</label>
                                    <div class="form-group">
                                        <select id="gjendjafaturesdalese" name="id_tip_pagese" class="form-control" value="{{ old('id_tip_pagese') }}">
                                            @foreach ($menyra_pageses as $key => $menyre_pagese)
                                                @if ($key == 0)
                                                    <option selected value="{{$menyre_pagese->id}}">{{$menyre_pagese->tipi_pageses}} </option>
                                                @else 
                                                    <option value="{{$menyre_pagese->id}}">{{$menyre_pagese->tipi_pageses}} </option>
                                                @endif                                                                                
                                            @endforeach
                                        </select>
                                    </div>
                                </div>                
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="datapagesesfaturedalese">{{ __('perkthime.datapageses') }}</label>
                                    <input id="datapagesesfaturedalese" type="date" class="form-control @error('data_pageses') is-invalid @enderror" placeholder="{{ __('perkthime.datapageses') }}" name="data_pageses" required>                                         
                                    @error('data_pageses')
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
                                    <label for="pertupaguardalese">{{ __('perkthime.pertupaguar') }} <span class="shumamonedhedalese"></span></label>
                                    <input id="pertupaguardalese" onClick="this.select();"  type="number" value="{{ old('pertupaguar') }}" class="form-control" placeholder="{{ __('perkthime.pertupaguar') }}" name="pertupaguar" required>                                        
                                    <span id="spampershumepagesedalese"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="shenimetransaksiondalese">{{ __('perkthime.shenimetransa') }}</label>
                                    <textarea id="shenimetransaksiondalese" name="shenime" class="form-control" value="{{ old('shenime') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button  type="button" class="btn btn-secondary" data-dismiss="modal" onclick="mbyllModalFatureDalese()">{{ __('perkthime.mbyllmodal') }}</button>
                        <button  type="submit" class="btn btn-primary" >{{ __('perkthime.paguajfaturen') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Forma per ta anulluar faturen dalese. --}}
    <form id="formaperanulliminfaturedalese" method="POST" action="/klientet/anullofaturen">
        @csrf
        @method('patch')
    </form>

    {{-- Forma per te rikthyer faturen e anulluar dalese. --}}
    <form id="formaperterikthyefanulluardalese" method="POST" action="/klientet/rikthefatureneanuluar">
        @csrf
        @method('patch')
    </form>

@endsection

@section('scripts')

    <script>

        let konfigurimet = @php echo $konfigurimet; @endphp

        let llogaritebankare = @php echo $llogaritebankare; @endphp

        let idPunonjes = $("#idepunonjesit").val();
        let tableFaturaveHyrese;
        let tableFaturaveDalese;
        $(function() {

            var start = localStorage.getItem("startdate") ? moment(localStorage.getItem("startdate")) : moment();
            var end = localStorage.getItem("enddate") ? moment(localStorage.getItem("enddate")) : moment();

            function faturatHyrese(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrangefaturahyrese span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tableFaturaveHyrese) {
                    tableFaturaveHyrese.ajax.url("/punonjesit/merrfaturathyrese/" + idPunonjes + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefaturehyrese').val()).load();
                }
            }
            // Filtri per faturat hyrese.
            $('#reportrangefaturahyrese').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    '{{ __('perkthime.sotdatepicker') }}': [moment(), moment()],
                    '{{ __('perkthime.djedatepicker') }}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '{{ __('perkthime.ditetefundit7datepicker') }}': [moment().subtract(6, 'days'), moment()],
                    '{{ __('perkthime.ditetefundit30datepicker') }}': [moment().subtract(29, 'days'), moment()],
                    '{{ __('perkthime.kymuajdatepicker') }}': [moment().startOf('month'), moment().endOf('month')],
                    // '{{ __('perkthime.muajifunditdatepicker') }}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    '{{ __('perkthime.muajtefundit6datepicker') }}': [moment().subtract(6, 'month'), moment()],
                    '{{ __('perkthime.vitifunditdatepicker') }}': [moment().subtract(1, 'years'), moment()]
                },
                locale: {
                    "format": "YYYY-MM-DD",
                    "separator": " - ",
                    "applyLabel": "{{ __('perkthime.aplikodatepicker') }}",
                    "cancelLabel": "{{ __('perkthime.anullodatepicker') }}",
                    "fromLabel": "{{ __('perkthime.ngadatepicker') }}",
                    "toLabel": "{{ __('perkthime.tekdatepicker') }}",
                    "customRangeLabel": "{{ __('perkthime.mediapazonedatepicker') }}",
                    "daysOfWeek": [
                        "{{ __('perkthime.henedatepicker') }}",
                        "{{ __('perkthime.martedatepicker') }}",
                        "{{ __('perkthime.merkuredatepicker') }}",
                        "{{ __('perkthime.ejtedatepicker') }}",
                        "{{ __('perkthime.premtedatepicker') }}",
                        "{{ __('perkthime.shtunedatepicker') }}",
                        "{{ __('perkthime.djeledatepicker') }}"
                    ],
                    "monthNames": [
                        "{{ __('perkthime.janaredatepicker') }}",
                        "{{ __('perkthime.shkurtdatepicker') }}",
                        "{{ __('perkthime.marsdatepicker') }}",
                        "{{ __('perkthime.prilldatepicker') }}",
                        "{{ __('perkthime.majdatepicker') }}",
                        "{{ __('perkthime.qershordatepicker') }}",
                        "{{ __('perkthime.korrikdatepicker') }}",
                        "{{ __('perkthime.gushtdatepicker') }}",
                        "{{ __('perkthime.shtatordatepicker') }}",
                        "{{ __('perkthime.tetordatepicker') }}",
                        "{{ __('perkthime.nentordatepicker') }}",
                        "{{ __('perkthime.dhjetordatepicker') }}"
                    ],
                    "firstDay": 1
                }
            }, faturatHyrese);
            faturatHyrese(start, end);

            function faturatDalese(start, end) {
                localStorage.setItem("startdate", start.format('YYYY-MM-DD'));
                localStorage.setItem("enddate", end.format('YYYY-MM-DD'));
                $('#startrange').val(start.format('YYYY-MM-DD'));
                $('#endrange').val(end.format('YYYY-MM-DD'));
                $('#reportrangefaturadalese span').html(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));
                if (tableFaturaveDalese) {
                    tableFaturaveDalese.ajax.url("/punonjesit/merrfaturatdalese/" + idPunonjes + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefaturedalese').val()).load();
                }
            }
            // Filtri per faturat dalese.
            $('#reportrangefaturadalese').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    '{{ __('perkthime.sotdatepicker') }}': [moment(), moment()],
                    '{{ __('perkthime.djedatepicker') }}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    '{{ __('perkthime.ditetefundit7datepicker') }}': [moment().subtract(6, 'days'), moment()],
                    '{{ __('perkthime.ditetefundit30datepicker') }}': [moment().subtract(29, 'days'), moment()],
                    '{{ __('perkthime.kymuajdatepicker') }}': [moment().startOf('month'), moment().endOf('month')],
                    // '{{ __('perkthime.muajifunditdatepicker') }}': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                    '{{ __('perkthime.muajtefundit6datepicker') }}': [moment().subtract(6, 'month'), moment()],
                    '{{ __('perkthime.vitifunditdatepicker') }}': [moment().subtract(1, 'years'), moment()]
                },
                locale: {
                    "format": "YYYY-MM-DD",
                    "separator": " - ",
                    "applyLabel": "{{ __('perkthime.aplikodatepicker') }}",
                    "cancelLabel": "{{ __('perkthime.anullodatepicker') }}",
                    "fromLabel": "{{ __('perkthime.ngadatepicker') }}",
                    "toLabel": "{{ __('perkthime.tekdatepicker') }}",
                    "customRangeLabel": "{{ __('perkthime.mediapazonedatepicker') }}",
                    "daysOfWeek": [
                        "{{ __('perkthime.henedatepicker') }}",
                        "{{ __('perkthime.martedatepicker') }}",
                        "{{ __('perkthime.merkuredatepicker') }}",
                        "{{ __('perkthime.ejtedatepicker') }}",
                        "{{ __('perkthime.premtedatepicker') }}",
                        "{{ __('perkthime.shtunedatepicker') }}",
                        "{{ __('perkthime.djeledatepicker') }}"
                    ],
                    "monthNames": [
                        "{{ __('perkthime.janaredatepicker') }}",
                        "{{ __('perkthime.shkurtdatepicker') }}",
                        "{{ __('perkthime.marsdatepicker') }}",
                        "{{ __('perkthime.prilldatepicker') }}",
                        "{{ __('perkthime.majdatepicker') }}",
                        "{{ __('perkthime.qershordatepicker') }}",
                        "{{ __('perkthime.korrikdatepicker') }}",
                        "{{ __('perkthime.gushtdatepicker') }}",
                        "{{ __('perkthime.shtatordatepicker') }}",
                        "{{ __('perkthime.tetordatepicker') }}",
                        "{{ __('perkthime.nentordatepicker') }}",
                        "{{ __('perkthime.dhjetordatepicker') }}"
                    ],
                    "firstDay": 1
                }
            }, faturatDalese);
            faturatDalese(start, end);
        });

		$(document).ready(function () {

			// Inicializon tabelen e faturave hyrese.
			tableFaturaveHyrese = $('#tabelafaturavehyrese').DataTable({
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
                scrollX: true,
                scrollCollapse: true,
                scrollY: '100vh',
                ajax: {
                    url: "/punonjesit/merrfaturathyrese/" + idPunonjes + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefaturehyrese').val()
                },
                order: [[ 2, "desc" ]],
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "{{ __('perkthime.tegjithe') }}"]
                ],
                order: [[ 2, "desc" ]],
                columnDefs: [
                    {
                        sortable: false,
                        targets: [0, 1, 6, 7, 9]
                    },
                    {
                        searchable: false,
                        targets:[0]
                    }
                ],
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listafaturavehyrese') }}',
                        title: '{{ __('perkthime.listafaturavehyrese') }}'
                    }
                ],
                columns: [
                    {
                        className: 'dt-control',
                        orderable: false,
                        data: null,
                        defaultContent: ''
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'faturat_hyrese.id'
                    },
                    {
                        data: 'datakrijimit',
                        name: 'faturat_hyrese.created_at'
                    },
                    {
                        data: 'data_fatures',
                        name: 'faturat_hyrese.data_fatures'
                    },
                    {
                        data: 'numer_fature',
                        name: 'faturat_hyrese.numer_fature'
                    },
                    {
                        data: 'gjendja', 
                        name: 'gjendja'
                    },
                    { 
                        data: 'furnitori',
                        name: 'furnitorfilter'
                    },
                    {
                        data: 'shumatotale',
                        name: 'faturat_hyrese.total'
                    },
                    {
                        data: 'shumapaguar',
                        name: 'shumapaguar'
                    },
                    {
                        data: 'nentotalipatvsh',
                        name: 'faturat_hyrese.nentotal_patvsh'
                    },
                    {
                        data: 'nentotalimetvsh',
                        name: 'faturat_hyrese.nentotal'
                    },
                    {
                        data: 'kostotransporti',
                        name: 'faturat_hyrese.transporti'
                    },
                    {
                        data: 'zbritjeextra',
                        name: 'faturat_hyrese.zbritja_ekstra'
                    },
                    {
                        data: 'shenime',
                        name: 'faturat_hyrese.shenime',
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });	
			// Selekton rreshtat e faturen hyrese.
            $('#tabelafaturavehyrese tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Array to track the ids of the details displayed rows
            const detailRowsFHyrese = [];
            tableFaturaveHyrese.on('click', 'tbody td.dt-control', function () {
                let tr = event.target.closest('tr');
                let row = tableFaturaveHyrese.row(tr);
                let idx = detailRowsFHyrese.indexOf(tr.id);

                if (row.child.isShown()) {
                    tr.classList.remove('dt-hasChild');
                    row.child.hide();

                    // Remove from the 'open' array
                    detailRowsFHyrese.splice(idx, 1);
                } else {

                    tr.classList.add('dt-hasChild');
                    row.child(row.data().tabeleArtikujt).show();

                    // Add to the 'open' array
                    if (idx === -1) {
                        detailRowsFHyrese.push(tr.id);
                    }
                }
            });

            // Kur zgjedhim me gjendje fature hyrese.
            $('#fitromegjendjefaturehyrese').change(function (e) {
                tableFaturaveHyrese.ajax.url("/punonjesit/merrfaturathyrese/" + idPunonjes + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefaturehyrese').val()).load();
            });

			//Inicializon tabelen e faturave dalese.
            tableFaturaveDalese = $('#tabelafaturavedalese').DataTable({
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
                serverSide: true,
                processing: true,
                scrollX: true,
                scrollCollapse: true,
                scrollY: '100vh',
                ajax: { 
                    url: "/punonjesit/merrfaturatdalese/" + idPunonjes + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefaturedalese').val()
                },
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "{{ __('perkthime.tegjithe') }}"]
                ],
                order: [[ 2, "desc" ]],
                columnDefs: [
                    {
                        sortable: false,
                        targets: [0, 1, 6, 7, 9]
                    },
                    {
                        searchable: false,
                        targets:[0]
                    }
                ],
                dom: '<"row"<"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"B><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"l><"col-xs-12 col-sm-6 col-md-4 col-lg-4 col-xl-4"f>>trip',
                buttons: [
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14]
                        },
                        text:'{{ __('perkthime.shkarkomeexcel') }}',
                        filename: '{{ __('perkthime.listafaturavedalese') }}',
                        title: 'Lista faturave'
                    },
                ],
                columns: [
                    {
                        className: 'dt-control',
                        orderable: false,
                        data: null,
                        defaultContent: ''
                    },
                    {
                        data: 'action', 
                        name: 'action'
                    },
                    {
                        data: "id",
                        render: function (data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        name: 'faturat_dalese.id'
                    },
                    {
                        data: 'datakrijimit', 
                        name: 'faturat_dalese.created_at'
                    },
                    {
                        data: 'data_fatures', 
                        name: 'faturat_dalese.data_fatures'
                    },
                    {
                        data: 'numer_fature', 
                        name: 'faturat_dalese.numer_fature'
                    },
                    {
                        data: 'gjendja', 
                        name: 'gjendja'
                    },
                    {
                        data: 'klienti', 
                        name: 'klientfilter',
                    },
                    {
                        data: 'shumatotale', 
                        name: 'faturat_dalese.total'
                    },
                    {
                        data: 'shumapaguar', 
                        name: 'shumapaguar'
                    },
                    {
                        data: 'nentotalipatvsh',
                        name: 'faturat_dalese.nentotal_patvsh'
                    },
                    {
                        data: 'nentotalimetvsh',
                        name: 'faturat_dalese.nentotal'
                    },
                    {
                        data: 'kostotransporti',
                        name: 'faturat_dalese.transporti'
                    },
                    {
                        data: 'zbritjeextra',
                        name: 'faturat_dalese.zbritja_ekstra'
                    },
                    {
                        data: 'shenime',
                        name: 'faturat_dalese.shenime',
                        className: "tabela-kolona-buttonat"
                    }
                ]
            });	
			// Selekton rreshtat e fatures dalese.
            $('#tabelafaturavedalese tbody').on( 'click', 'tr', function () {
                $(this).toggleClass('selected');
            });

            // Array to track the ids of the details displayed rows
            const detailRowsFDalese = [];
            tableFaturaveDalese.on('click', 'tbody td.dt-control', function () {
                let tr = event.target.closest('tr');
                let row = tableFaturaveDalese.row(tr);
                let idx = detailRowsFDalese.indexOf(tr.id);

                if (row.child.isShown()) {
                    tr.classList.remove('dt-hasChild');
                    row.child.hide();

                    // Remove from the 'open' array
                    detailRowsFDalese.splice(idx, 1);
                } else {

                    tr.classList.add('dt-hasChild');
                    row.child(row.data().tabeleArtikujt).show();

                    // Add to the 'open' array
                    if (idx === -1) {
                        detailRowsFDalese.push(tr.id);
                    }
                }
            });

            // Kur zgjedhim me gjendje fature dalese.
            $('#fitromegjendjefaturedalese').change(function (e) {
                tableFaturaveDalese.ajax.url("/punonjesit/merrfaturatdalese/" + idPunonjes + "/" + $('#startrange').val() + "/" + $('#endrange').val() + "/" + $('#fitromegjendjefaturedalese').val()).load();
            });

            // Hapim formen e perditesimit.
			$('#btneditprf').click(function () {
				$('#profilipaedit').hide();
				$('#profilimeedit').show();
				$('#editaksesitab').hide();
			});

            // Hap te dhenat e profilit.
			$('#profilioperator').click(function () {
				$('#profilipaedit').show();
				$('#profilimeedit').hide();
				$('#editaksesitab').hide();
			});

            // Hap perditesimin e te dhenave te aksesit.
			$('#btneditoakses').click(function () {
				$('#profilipaedit').hide();
				$('#profilimeedit').hide();
				$('#editaksesitab').show();
			});
			
		})

        // Lejo ose mos lejo ndryshimin e paswordit.
        let vlera = false;
        function ndyshoPasswordin() {
            if (vlera == false) {
                vlera = true;
                $('#passwordperditeso').prop("disabled", false);
            } else {
                vlera = false;
                $('#passwordperditeso').prop("disabled", true);
            }
        }

		// FILLOJNE FUNKSIONET PER VEPRIMET ME FATURAT HYRESE.
		// Funksion per te anulluar faturen hyrese.
        function anulloFaturenHyrese(id) {

            swal({
                title: "{{ __('perkthime.anullomsgft') }}",
                text: "{{ __('perkthime.anullomsggjeteft') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperanulliminhyrese').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperanulliminhyrese').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poanullojebtn') }}");

        }

        // Paguaj faturen hyrese.
        function paguajFaturenHyrese(id) {

            $('#idfaturehyrese').val(id);
            let today = new Date().toISOString().split('T')[0];
            $('#datapagesesfaturehyrese').val(today)

            $.ajax({

                url: "/furnitoret/shumaperpagese/" + id,
                method: 'GET',
                success: function(data) {
                    $('.shumamonedhehyrese').html(data[0].kodi);
                    $('#totalifatureshyrese').val(data[0].total);
                    if (data[0].vleraperpagese != null) {
                        $('#pertupaguarhyrese').val(data[0].vleraperpagese);
                    } else {
                        $('#pertupaguarhyrese').val(data[0].total);
                    }
                }
            });
            $('#idpaguajfaturenhyrese').modal('show');

        }

        // Rikthe faturen e anulluar hyrese.
        function riktheFaturenEAnuluarHyrese(id) {

            swal({
                title: "{{ __('perkthime.riktheanulluarmsgft') }}",
                text: "{{ __('perkthime.riktheanulluarmsggjeteft') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {
                    $('#formaperterikthyefanulluarhyrese').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperterikthyefanulluarhyrese').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.porikthejebtn') }}");

        }
        
        // Mbyll modalin per pagesen e fatures hyrese.
        function mbyllModalFatureHyrese() {
            $('#idpaguajfaturenhyrese').modal('hide');
        }

        // Funksion per te fshire faturen hyrese.
        function fshijFaturenHyrese(id) {

            swal({
                title: "{{ __('perkthime.fshijmsgfat') }}",
                text: "{{ __('perkthime.fshijmsggjetefat') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirjefaturehyrese').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperfshirjefaturehyrese').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

		// Merr vleren qe eshte per tu paguar tek faturat hyrese.
        $('#pertupaguarhyrese').keyup(function(event) {
  
            $.ajax({
                url: "/furnitoret/kontrolloshumen",
                method: 'GET',
                data:{id: $('#idfaturehyrese').val(), pertupaguar: event.target.value},
                success: function(data) {
                    if (data == 1) {
                        $('#spampershumepagesehyrese').html('');
                    } else {
                        $('#spampershumepagesehyrese').html(' <strong class="switalert">{{ __('perkthime.spamvlerameemadhe') }}</strong>');
                        $('#pertupaguarhyrese').val(0);
                    }
                }
            });
        });

		// 	FILLOJME SEKSIONIN PER VEPRIMET ME FATURAT DALESE.
		// Funksion per te anulluar faturen dalse.
        function anulloFaturenDalese(id) {

            swal({
                title: "{{ __('perkthime.anullomsgft') }}",
                text: "{{ __('perkthime.anullomsggjeteft') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperanulliminfaturedalese').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperanulliminfaturedalese').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.poanullojebtn') }}");

        }
        
        // Paguaj faturen dalese.
        function paguajFaturenDalese(id) {

            $('#idfaturedalese').val(id);
            let today = new Date().toISOString().split('T')[0];
            $('#datapagesesfaturedalese').val(today);

            $.ajax({
                url: "/klientet/shumaperpagese/" + id,
                method: 'GET',
                success: function(data) {
                    $('.shumamonedhedalese').html(data[0].kodi);
                    $('#totalifaturesdalese').val(data[0].total);
                    if (data[0].vleraperpagese != null) {
                        $('#pertupaguardalese').val(data[0].vleraperpagese);
                    } else {
                        $('#pertupaguardalese').val(data[0].total);
                    }
                }
            });
            $('#idpaguajfaturendalese').modal('show');
        }

        // Rikthe faturen e anulluar dalese.
        function riktheFaturenEAnuluarDalese(id) {

            swal({
                title: "{{ __('perkthime.riktheanulluarmsgft') }}",
                text: "{{ __('perkthime.riktheanulluarmsggjeteft') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperterikthyefanulluardalese').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperterikthyefanulluardalese').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.porikthejebtn') }}");

        }

        // Mbyll modalin e fatures dalese.
        function mbyllModalFatureDalese() {
            $('#idpaguajfaturendalese').modal('hide');
        }

        // Funksion per te fshire faturen dalese.
        function fshijFaturenDalese(id) {

            swal({
                title: "{{ __('perkthime.fshijmsgfat') }}",
                text: "{{ __('perkthime.fshijmsggjetefat') }}",
                icon: 'warning',
                buttons: true,
                dangerMode: true,
            }).then((dotafshij) => {
                if (dotafshij) 
                {   
                    $('#formaperfshirjefaturedalese').append($('<input>').attr('type', 'hidden').attr('name', 'id').val(id));   
                    $('#formaperfshirjefaturedalese').submit();
                }
            });
            $('.swal-button--cancel').html("{{ __('perkthime.johiqebtn') }}"); 
            $('.swal-button--confirm').html("{{ __('perkthime.pofshijebtn') }}");

        }

		// Vendos shumen qe este per tu paguar tek fatura dalese.
        $('#pertupaguardalese').keyup(function(event) {
  
            $.ajax({
                url: "/klientet/kontrolloshumen",
                method: 'GET',
                data:{id: $('#idfaturedalese').val(), pertupaguar: event.target.value},
                success: function(data) {
                    if (data == 1) {
                        $('#spampershumepagesedalese').html('');
                    } else {
                        $('#spampershumepagesedalese').html(' <strong class="switalert">{{ __('perkthime.spamvlerameemadhe') }}</strong>');
                        $('#pertupaguardalese').val(0);
                    }
                }
            });
        });

        // Hap preview per te printuar faturen hyrese.
        async function printoFaturenHyrese(idFature) {

            let defaultName = '_blank',
            defaultSpecs = [],
            defaultReplace = true,
            defaultStyles = [];
            let name = defaultName, specs = defaultSpecs, replace = defaultReplace, styles = defaultStyles;

            // Html per logon e fatures.
            var logoImage = new Image();
            let emriLogos = konfigurimet.find(konfigurimi => {return konfigurimi.tipi == 'logo_fature'}).vlera;
            let merrUrlELogos = "{{asset('public/img/konfigurime/')}}";
            merrUrlELogos += "/" + emriLogos;
            logoImage.src = merrUrlELogos;
            logoImage.style = "width: 130px; height: 50px;";
            let GetQrcodeHtml = `<div style="align-items: left; display: flex; justify-content: start;">${logoImage.outerHTML}</div>`;

            // Marrim te dhenat e konfigurimeve.
            let emrikompanis = "", niptikompanis = "", tlfkompanis = "", emailkompanis = "", adresakompanis = "";
            for (let index = 0; index < konfigurimet.length; index++) {
                if (konfigurimet[index].tipi == 'subjekti_tregtar') emrikompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'nuis') niptikompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'telefon') tlfkompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'email') emailkompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'adresa') adresakompanis = konfigurimet[index].vlera;
            }

            // Mbushim tabelen e llogarive bankare.
            let tabelaLlogariveBankare = `<table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
            <tr>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.emribankes") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.emrillog") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.iban") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.nrlloga") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.monedhall") }}</th>
            </tr>`;
            for (let index = 0; index < llogaritebankare.length; index++) {
                tabelaLlogariveBankare += `
                <tr>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].emri_bankes}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].emri_llogaris}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].iban}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].nr_llogaris}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].kodi}</td>
                </tr>`;
            }
            tabelaLlogariveBankare += '</table>';

            const url = '';

            $.ajax({
                url: "/furnitoret/merrfaturenmeid/" + idFature,
                method: 'GET',
                success: async function(data) {
                    const win = await openWindow(url, name, specs);
                    // Marrim gjendjen e faturen.
                    let gjendja = "";
                    if (data.fatura.id_gjendje == 1) gjendja = "{{ __('perkthime.statusgjendjefaturepapaguar') }}";
                    else if(data.fatura.id_gjendje == 2) gjendja = "{{ __('perkthime.statusgjendjefaturepjeserisht') }}";
                    else if(data.fatura.id_gjendje == 3) gjendja = "{{ __('perkthime.statusgjendjefaturepaguar') }}";
                    else if(data.fatura.id_gjendje == 4) gjendja = "{{ __('perkthime.statusgjendjefatureanulluar') }}";

                    // Mbushim tabelen e artikujve.
                    let tabelaArtikujve = `
                    <table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
                    <tr>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.nrfaturenpdf") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.artikulli") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.sasiamuajvbaze") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.njesiamatesepdf") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimipatvshftr") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimiftr") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.zbritjaftr") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalipatvshtable") }}</th>
                        <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalitable") }}</th>
                    </tr>`;
                    for (let index = 0; index < data.artikujt.length; index++) {
                        tabelaArtikujve += `
                            <tr>
                                <td style="border: 1px solid black; padding: 5px;">${index + 1}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].artikulli}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].sasia}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].njesibaze}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].zbritje)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_artikull_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_artikull)}</td>
                            </tr>
                        `;
                    }
                    tabelaArtikujve += '</table>';
                    win.document.write(`
                        <html>
                            <head>
                                <title>{{ __('perkthime.printofaturen') }}</title>
                            </head>
                            <body>
                                ${GetQrcodeHtml}
                                <div style="text-align: center; display: flex; flex-direction: column; margin-top: -10px;">
                                    <h3 style="text-transform: uppercase;">{{ __('perkthime.titullifaturenblerje') }}</h3>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; padding: 0px;">
                                    <div>
                                        <table style="width: 100%;">
                                            <tr><td>{{ __('perkthime.nrfatura') }}</td><td>${data.fatura.numer_fature}</td></tr>
                                            <tr><td>{{ __('perkthime.dyqani') }}</td><td>${data.fatura.dyqani}</td></tr>
                                            <tr><td>{{ __('perkthime.datalsh') }}</td><td>${moment(data.fatura.created_at).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.datapag') }}</td><td>${moment(data.fatura.data_fatures).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.monedhalgr') }}</td><td>${data.fatura.kodi}</td></tr>
                                            <tr><td>{{ __('perkthime.gjendjafatures') }}</td><td>${gjendja}</td></tr>
                                        </table>
                                    </div>
                                    <div></div>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; margin-top: 20px; border: 1px solid black">
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.inffurnitor') }}</b>
                                        <div>{{ __('perkthime.emrikompanis') }}: ${data.fatura.emerfurnitori ? data.fatura.emerfurnitori : ""} ${data.fatura.mbiemerfurnitori ? data.fatura.mbiemerfurnitori : ""}</div>
                                        <div>{{ __('perkthime.niptiklj') }}: ${data.fatura.niptfurnitori ? data.fatura.niptfurnitori : ""}</div>
                                        <div>{{ __('perkthime.tlffurni') }}: ${data.fatura.telefonfurnitori ? data.fatura.telefonfurnitori : ""}</div>
                                        <div>{{ __('perkthime.emailfurn') }}: ${data.fatura.emailfurnitori ? data.fatura.emailfurnitori : ""}</div>
                                        <div>{{ __('perkthime.adresafurn') }}: ${data.fatura.adresafurnitori ? data.fatura.adresafurnitori : ""}</div>
                                    </div>
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.infkompanis') }}</b>
                                        <div>{{ __('perkthime.emrikompanis') }}: ${emrikompanis ? emrikompanis : ""}</div>
                                        <div>{{ __('perkthime.niptikompanis') }}: ${niptikompanis ? niptikompanis : ""}</div>
                                        <div>{{ __('perkthime.tlfkompanis') }}: ${tlfkompanis ? tlfkompanis : ""}</div>
                                        <div>{{ __('perkthime.emailkompanis') }}: ${emailkompanis ? emailkompanis : ""}</div>
                                        <div>{{ __('perkthime.adresakompanis') }}: ${adresakompanis ? adresakompanis : ""}</div>
                                    </div>
                                </div>
                                ${tabelaArtikujve}
                                <div style="display: grid; grid-template-columns: auto auto auto; gap: 10px; margin-top: 20px;">
                                    <div style="grid-column-start: 1; grid-column-end: 3;">
                                        <p>{{ __('perkthime.shenimeftr') }}: ${data.fatura.shenime ? data.fatura.shenime : ""}
                                    </div>
                                    <div style="text-align: right; padding: 10px;">
                                        <div>{{ __('perkthime.nentotapatvshlift') }}: ${formatPrice(data.fatura.nentotal_patvsh)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.nentotalift') }}: ${formatPrice(data.fatura.nentotal)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.zbritjaextra') }}: ${formatPrice(data.fatura.zbritja_ekstra)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.transporti') }}: ${formatPrice(data.fatura.transporti)} ${data.fatura.kodi}</div>
                                        <div><b>{{ __('perkthime.shumatotale') }}: ${formatPrice(data.fatura.total)} ${data.fatura.kodi}</b></div>
                                    </div>
                                </div>
                                <div>${tabelaLlogariveBankare}</div>
                            </body>
                        </html>
                    `);

                    await new Promise(r => setTimeout(r, 100));
                    win.print();
                    win.close();
                }
            });
        }

        // Hap preview per te printuar faturen dalese.
        async function printoFaturenDalese(idFature) {

            let defaultName = '_blank',
            defaultSpecs = [],
            defaultReplace = true,
            defaultStyles = [];
            let name = defaultName, specs = defaultSpecs, replace = defaultReplace, styles = defaultStyles;

            // Html per logon e fatures.
            var logoImage = new Image();
            let emriLogos = konfigurimet.find(konfigurimi => {return konfigurimi.tipi == 'logo_fature'}).vlera;
            let merrUrlELogos = "{{asset('public/img/konfigurime/')}}";
            merrUrlELogos += "/" + emriLogos;
            logoImage.src = merrUrlELogos;
            logoImage.style = "width: 130px; height: 50px;";
            let GetQrcodeHtml = `<div style="align-items: left; display: flex; justify-content: start;">${logoImage.outerHTML}</div>`;

            // Marrim te dhenat e konfigurimeve.
            let emrikompanis = "", niptikompanis = "", tlfkompanis = "", emailkompanis = "", adresakompanis = "";
            for (let index = 0; index < konfigurimet.length; index++) {
                if (konfigurimet[index].tipi == 'subjekti_tregtar') emrikompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'nuis') niptikompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'telefon') tlfkompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'email') emailkompanis = konfigurimet[index].vlera;
                else if (konfigurimet[index].tipi == 'adresa') adresakompanis = konfigurimet[index].vlera;
            }

            // Mbushim tabelen e llogarive bankare.
            let tabelaLlogariveBankare = `<table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
            <tr>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.emribankes") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.emrillog") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.iban") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.nrlloga") }}</th>
                <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.monedhall") }}</th>
            </tr>`;
            for (let index = 0; index < llogaritebankare.length; index++) {
                tabelaLlogariveBankare += `
                <tr>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].emri_bankes}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].emri_llogaris}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].iban}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].nr_llogaris}</td>
                    <td style="border: 1px solid black; padding: 5px;">${llogaritebankare[index].kodi}</td>
                </tr>`;
            }
            tabelaLlogariveBankare += '</table>';

            const url = '';
            const win = await openWindow(url, name, specs);
            $.ajax({
                url: "/klientet/merrfaturenmeid/" + idFature,
                method: 'GET',
                success: async function(data) {
                    // Marrim gjendjen e faturen.
                    let gjendja = "";
                    if (data.fatura.id_gjendje == 1) gjendja = "{{ __('perkthime.statusgjendjefaturepapaguar') }}";
                    else if(data.fatura.id_gjendje == 2) gjendja = "{{ __('perkthime.statusgjendjefaturepjeserisht') }}";
                    else if(data.fatura.id_gjendje == 3) gjendja = "{{ __('perkthime.statusgjendjefaturepaguar') }}";
                    else if(data.fatura.id_gjendje == 4) gjendja = "{{ __('perkthime.statusgjendjefatureanulluar') }}";

                    // Mbushim tabelen e artikujve.
                    let tabelaArtikujve = `
                        <table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-top: 20px;">
                        <tr>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.nrfaturenpdf") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.artikulli") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.sasiamuajvbaze") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.njesiamatesepdf") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimipatvshftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.cmimiftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.zbritjaftr") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalipatvshtable") }}</th>
                            <th style="border: 1px solid black; padding: 5px;">{{ __("perkthime.totalitable") }}</th>
                        </tr>`;
                    for (let index = 0; index < data.artikujt.length; index++) {
                        tabelaArtikujve += `
                            <tr>
                                <td style="border: 1px solid black; padding: 5px;">${index + 1}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].artikulli}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].sasia}</td>
                                <td style="border: 1px solid black; padding: 5px;">${data.artikujt[index].njesibaze}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].cmimi)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].zbritje)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_artikull_patvsh)}</td>
                                <td style="border: 1px solid black; padding: 5px;">${formatPrice(data.artikujt[index].total_artikull)}</td>
                            </tr>
                        `;
                    }
                    tabelaArtikujve += '</table>';
                    win.document.write(`
                        <html>
                            <head>
                                <title>{{ __('perkthime.printofaturen') }}</title>
                            </head>
                            <body>
                                ${GetQrcodeHtml}
                                <div style="text-align: center; display: flex; flex-direction: column; margin-top: -10px;">
                                    <h3 style="text-transform: uppercase;">{{ __('perkthime.titullifaturenshitje') }}</h3>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; padding: 0px;">
                                    <div>
                                        <table style="width: 100%;">
                                            <tr><td>{{ __('perkthime.nrfatura') }}</td><td>${data.fatura.numer_fature}</td></tr>
                                            <tr><td>{{ __('perkthime.dyqani') }}</td><td>${data.fatura.dyqani}</td></tr>
                                            <tr><td>{{ __('perkthime.datalsh') }}</td><td>${moment(data.fatura.created_at).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.datapag') }}</td><td>${moment(data.fatura.data_fatures).format('YYYY/MM/DD hh:mm:ss')}</td></tr>
                                            <tr><td>{{ __('perkthime.monedhalgr') }}</td><td>${data.fatura.kodi}</td></tr>
                                            <tr><td>{{ __('perkthime.gjendjafatures') }}</td><td>${gjendja}</td></tr>
                                        </table>
                                    </div>
                                    <div></div>
                                </div>
                                <div style="display: grid; grid-template-columns: auto auto; margin-top: 20px; border: 1px solid black">
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.infklientit') }}</b>
                                        <div>{{ __('perkthime.emrikompanis') }}: ${data.fatura.emerklienti ? data.fatura.emerklienti : ""} ${data.fatura.mbiemerklienti ? data.fatura.mbiemerklienti : ""}</div>
                                        <div>{{ __('perkthime.niptiklj') }}: ${data.fatura.niptklienti ? data.fatura.niptklienti : ""}</div>
                                        <div>{{ __('perkthime.tlffurni') }}: ${data.fatura.telefonklienti ? data.fatura.telefonklienti : ""}</div>
                                        <div>{{ __('perkthime.emailfurn') }}: ${data.fatura.emailklienti ? data.fatura.emailklienti : ""}</div>
                                        <div>{{ __('perkthime.adresafurn') }}: ${data.fatura.adresaklienti ? data.fatura.adresaklienti : ""}</div>
                                    </div>
                                    <div style="padding: 10px;">
                                        <b>{{ __('perkthime.infkompanis') }}</b>
                                        <div>{{ __('perkthime.emrikompanis') }}: ${emrikompanis ? emrikompanis : ""}</div>
                                        <div>{{ __('perkthime.niptikompanis') }}: ${niptikompanis ? niptikompanis : ""}</div>
                                        <div>{{ __('perkthime.tlfkompanis') }}: ${tlfkompanis ? tlfkompanis : ""}</div>
                                        <div>{{ __('perkthime.emailkompanis') }}: ${emailkompanis ? emailkompanis : ""}</div>
                                        <div>{{ __('perkthime.adresakompanis') }}: ${adresakompanis ? adresakompanis : ""}</div>
                                    </div>
                                </div>
                                ${tabelaArtikujve}
                                <div style="display: grid; grid-template-columns: auto auto auto; gap: 10px; margin-top: 20px;">
                                    <div style="grid-column-start: 1; grid-column-end: 3;">
                                        <p>{{ __('perkthime.shenimeftr') }}: ${data.fatura.shenime ? data.fatura.shenime : ""}
                                    </div>
                                    <div style="text-align: right; padding: 10px;">
                                        <div>{{ __('perkthime.nentotapatvshlift') }}: ${formatPrice(data.fatura.nentotal_patvsh)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.nentotalift') }}: ${formatPrice(data.fatura.nentotal)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.zbritjaextra') }}: ${formatPrice(data.fatura.zbritja_ekstra)} ${data.fatura.kodi}</div>
                                        <div>{{ __('perkthime.transporti') }}: ${formatPrice(data.fatura.transporti)} ${data.fatura.kodi}</div>
                                        <div><b>{{ __('perkthime.shumatotale') }}: ${formatPrice(data.fatura.total)} ${data.fatura.kodi}</b></div>
                                    </div>
                                </div>
                                <div>${tabelaLlogariveBankare}</div>
                            </body>
                        </html>
                    `);

                    await new Promise(r => setTimeout(r, 100));
                    win.print();
                    win.close();
                }
            });
        }

        // Hap new window per te gjeneruar faturen ne pdf.
        async function openWindow (url, name, props) {
            let windowRef = null;
            windowRef = window.open(url, name, props);
            if (!windowRef.opener) {
                windowRef.opener = self;
            }
            windowRef.focus();
            return windowRef;
        }

        // Formaton shumat.
        function formatPrice(x) {
            return parseFloat(x).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
        
    </script>
 
@endsection