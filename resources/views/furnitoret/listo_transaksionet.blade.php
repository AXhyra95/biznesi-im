@extends('layouts.app')

@section('content')

    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">

                    <div class="card">
                        <div class="card-header kokatabele">
                            <div style="width:100%;" class="row">
                                <div class="col-md-12">
                                    <a href="{{ url()->previous() }}" class="btn btn-lg ml02"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
                                    {{ __('perkthime.listatransaksioneve') }}
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped" id="tabelatrans" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="roundet-colona-pare">{{ __('perkthime.tabelanumer') }}</th>
                                                <th>{{ __('perkthime.datapageses') }}</th>
                                                <th>{{ __('perkthime.nrfat') }}</th>
                                                <th >{{ __('perkthime.vleratrs') }}</th>
                                                <th>{{ __('perkthime.tipipagese') }}</th>
                                                <th class="roundet-colona-fundit">{{ __('perkthime.shenimetransa') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($transaksionet as $key => $transaksioni)
                                                <tr>
                                                    <th>{{ $key }}</th>
                                                    <th>{{ $transaksioni->data_pageses}}</th>
                                                    <th>{{ $transaksioni->numer_fature }}</th>
                                                    <th>@formatoNumrin($transaksioni->vlera) {{ $transaksioni->kodi }}</th>
                                                    <th>{{ $transaksioni->pershkrimi_pageses }}</th>
                                                    <th>{{ $transaksioni->shenime }}</th>
                                                </tr>
                                            @endforeach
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
@endsection