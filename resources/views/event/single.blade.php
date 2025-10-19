@extends('Home.app')
@section('title')
    EX-SGHS {{ $event->title }}
@endsection
@section('content')
    <!--== Event Page Content Start ==-->
    <div class="card my-3">
        <div class="card-header">
            <h4>{{ $event->title }}</h4>
        </div>
        <div class="card-body">
            <div class="single-event-page-content">
                <div class="single-event-details">
                    <div class="event-thumbnails">
                        <div class="event-thumbnail-carousel owl-carousel">
                            @if ($event->image)
                                <div class="event-thumb-item" style="background-image: url('{{ asset('/storage/event/' . $event->image) }}');">
                                    <div class="event-meta">
                                        <h3>{{ $event->title }}</h3>
                                        <a class="event-address" href="#">
                                            <i class="fa fa-map-marker"></i>
                                            {{ $event->place }}
                                        </a>
                                        @if ($event->is_active && $event->to_date->format('Y-m-d') !== now()->format('Y-m-d'))
                                            <a href="{{ route('event.register', [$event->id]) }}" class="btn btn-brand btn-join">Join</a>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="event-thumb-item" style="background-image: url('{{ asset('event/events.jpg') }}');">
                                    <div class="event-meta">
                                        <h3>{{ $event->title }}</h3>
                                        <a class="event-address" href="#">
                                            <i class="fa fa-map-marker"></i>
                                            {{ $event->place }}
                                        </a>
                                        @if ($event->is_active && $event->to_date->format('Y-m-d') !== now()->format('Y-m-d'))
                                            <a href="{{ route('event.register', [$event->id]) }}" class="btn btn-brand btn-join">Join</a>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="event-countdown">
                            <div class="event-countdown-counter" data-date="{{ $event->to_date->format('Y/m/d') }}"></div>
                            <p>Remaining</p>
                        </div>
                    </div>
                    <div class="my-2">
                        <p>
                            {!! $event->description !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--== Event Page Content End ==-->
@endsection

@push('header')
    <link rel="stylesheet" href="{{ asset('event/css/style.css') }}">
@endpush

@push('footer')
    <script src="{{ asset('event/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('event/js/custom.js') }}"></script>
@endpush
