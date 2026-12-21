@extends('layouts.admin')
@section('page-title')
{{__('Petty Cash Float')}}
@endsection
@section('content')
<section class="section">
    {{-- <div class="section-header">
            <h1>{{__('Petty Cash Float')}}</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item active"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></div>
        <div class="breadcrumb-item">{{__('Petty Cash Float')}}</div>
    </div>
    </div> --}}
    <div class="section-body">
        <div class="row justify-content-center">

            <div class="col-12">
                <div class="bg-white cus_show p-2 br-4 mb-2">
                    <div class="d-flex justify-content-between align-content-center align-items-center px-3">
                        <h4 class="mt-2 ">{{ __('Petty Cash Float') }}</h3>
                            <div class="section-header-breadcrumb d-flex ">
                                <div class="breadcrumb-item active"><a
                                        href="{{route('dashboard')}}">{{__('Dashboard')}}</a></div>
                                <div class="breadcrumb-item">{{__('Petty Cash Float')}}</div>
                            </div>
                    </div>
                </div>
            </div>

            <div class="col-12 ">
                <div class="card br-4 cus_show">
                    <div class="card-header">
                        <div class="d-flex justify-content-between w-100">
                            <h4>{{__('Manage Petty Cash Float')}}</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-body p-0">
                            @php
                                $currentFloat = (float) ($pettyCashFund->fund_amount ?? 0);
                                $currentBalance = (float) ($pettyCashFund->balance_amount ?? 0);
                            @endphp
                            {{ Form::open(array('url' => 'petty_cash_fund/edit', 'method'=>'POST')) }}
                            <div class="row">
                                <div class="form-group col-md-4">
                                    {{ Form::label('current_float', __('Current Petty Cash Float')) }}
                                    <input type="text" id="current_float_display" class="form-control" value="{{ number_format($currentFloat, 2, '.', '') }}" readonly>
                                </div>
                                <div class="form-group col-md-4">
                                    {{ Form::label('current_balance', __('Current Balance Amount')) }}
                                    <input type="text" id="current_balance_display" class="form-control" value="{{ number_format($currentBalance, 2, '.', '') }}" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    {{ Form::label('petty_cash_fund', __('Add Fund Amount')) }} <span class="text-danger">*</span>
                                    {{ Form::number('petty_cash_fund', null, array('class' => 'form-control', 'id' => 'petty_cash_fund_input', 'required' => 'required', 'step' => '0.01', 'min' => '0.01', 'placeholder' => '0.00')) }}
                                </div>
                                <div class="form-group col-md-4">
                                    {{ Form::label('new_total_float', __('New Total Float')) }}
                                    <input type="text" id="new_total_float" class="form-control font-weight-bold text-primary" value="{{ number_format($currentFloat, 2, '.', '') }}" readonly>
                                </div>
                                <div class="form-group col-md-4">
                                    {{ Form::label('new_total_balance', __('New Balance Amount')) }}
                                    <input type="text" id="new_total_balance" class="form-control font-weight-bold text-success" value="{{ number_format($currentBalance, 2, '.', '') }}" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    {{Form::submit(__('Add Fund'),array('class'=>'btn btn-primary'))}}
                                </div>
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var currentFloat = {{ $currentFloat }};
        var currentBalance = {{ $currentBalance }};
        var addInput = document.getElementById('petty_cash_fund_input');
        var newFloatEl = document.getElementById('new_total_float');
        var newBalanceEl = document.getElementById('new_total_balance');

        function updateTotals() {
            var addVal = parseFloat(addInput.value);
            if (isNaN(addVal) || addVal < 0) {
                addVal = 0;
            }
            newFloatEl.value = (currentFloat + addVal).toFixed(2);
            newBalanceEl.value = (currentBalance + addVal).toFixed(2);
        }

        if (addInput) {
            addInput.addEventListener('input', updateTotals);
        }
    });
</script>
@endsection
