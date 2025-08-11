@extends('layouts.app')

@section('title', 'Plugin home')

@section('content')
    <!-- Modale Bootstrap 5 -->
    <div class="modal fade" id="rewardModal" tabindex="-1" aria-labelledby="rewardModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-header">
                    <h5 class="modal-title" id="rewardModalLabel">{{ trans('case-opener::messages.new-obj') }} !</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body" id="modal-body-content">
                    <!-- Contenu JS ici -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success"
                        data-bs-dismiss="modal">{{ trans('case-opener::messages.get-obj') }}</button>
                </div>
            </div>
        </div>
    </div>


    <div id="unbox-area">
        <h2>{{ trans('case-opener::messages.welcome') }} <strong>Case Opener</strong></h2>
        <h4> {{ Auth::user()->name }}, {{ trans('case-opener::messages.have') }} : {{ format_money(Auth::user()->money) }}
        </h4>
        <p>{{ trans('case-opener::messages.click') }} <strong>"{{ trans('case-opener::messages.tick') }}"</strong>
            {{ trans('case-opener::messages.tick-msg') }}
            <strong>{{ $price_spin }} {{ money_name() }}</strong>, {{ trans('case-opener::messages.arr') }}
        <ul class="d-flex gap-2 items-center list-unstyled bg-primary p-2 rounded text-dark">
            <li>{{ trans('case-opener::messages.rarety-blue') }} > </li>
            <li>{{ trans('case-opener::messages.rarety-purple') }} > </li>
            <li>{{ trans('case-opener::messages.rarety-pink') }} > </li>
            <li>{{ trans('case-opener::messages.rarety-red') }} > </li>
            <li>{{ trans('case-opener::messages.rarety-yellow') }} > </li>
        </ul>
        </p>
        <div class="arrow-down"></div>
        <div id="cardList">
        </div>

        <button class="btn btn-primary pr-6 text-bg-dark"
            onclick="openCase();">{{ trans('case-opener::messages.tick') }}</button>

        <div id="dialog" style="display:none;">
            <div id="dialog-msg"></div>
        </div>

        <hr>
        <h5>{{ trans('case-opener::messages.items-avaibles') }}</h5>
        <div class="listWin d-flex flex-wrap gap-2 mt-3"></div>


        <div class="bg-dark p-0 m-0 w-50 overflow-y-auto d-flex justify-content-center mt-4" style="max-height: 400px">
            <table class="table w-75">
                <thead>
                    <tr>
                        <th scope="col">{{ trans('case-opener::messages.open-date') }}</th>
                        <th scope="col">{{ trans('case-opener::messages.win') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($logs->isEmpty())
                        <tr class="text-center">
                            <td colspan="2">{{ trans('case-opener::messages.not') }}</td>
                        </tr>
                    @else
                        @foreach ($logs as $log)
                            @if (!$log->item)
                                @continue
                            @endif

                            <tr>
                                <td>
                                    {{ trans('case-opener::messages.the') }}
                                    <strong>{{ $log->created_at->format('d/m/Y à H:i') }}</strong>
                                </td>
                                <td>
                                    @if ($log->item->is_item == 1)
                                        {{ $log->item->name }}
                                    @else
                                        {{ $log->item->price }} {{ money_name() }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

@include('case-opener::elements.scripts')


@push('styles')
    <link rel="stylesheet" href="{{ plugin_asset('case-opener', 'css/style.css') }}">
@endpush
