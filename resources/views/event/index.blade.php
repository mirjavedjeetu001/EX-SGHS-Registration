@extends('Home.app')
@section('title')
    EX-SGHS Events
@endsection
@section('content')
    <!--== Event Page Content Start ==-->
    <div class="card my-3">
        <div class="card-header">
            <h4>Events List</h4>
        </div>
        <div class="card-body pt-0">
            <div class="event-page-content-wrap">
                <div class="all-event-list">
                    @forelse ($events as $event)
                        <!-- Single Event Start -->
                        <div class="single-upcoming-event">
                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="up-event-thumb">
                                        @if ($event->image)
                                            <img class="img-fluid" src="{{ asset('/storage/event/' . $event->image) }}" alt="{{ $event->title }}" title="{{ $event->title }}" />
                                        @else
                                            <img class="img-fluid" src="{{ asset('event/events.jpg') }}" alt="{{ $event->title }}" title="{{ $event->title }}" />
                                        @endif
                                        <h4 class="up-event-date">It's {{ $event->to_date->format('d F, Y') }}</h4>
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <div class="display-table">
                                        <div class="display-table-cell">
                                            <div class="up-event-text">
                                                <div class="event-countdown">
                                                    <div class="event-countdown-counter" data-date="{{ $event->to_date->format('Y/m/d') }}"></div>
                                                    <p>Remaining</p>
                                                </div>
                                                <h3>
                                                    <a href="{{ route('event', [$event->id]) }}">{{ $event->title }}</a>
                                                </h3>
                                                <p>
                                                    {!! Str::words($event->description, 30, '...') !!}
                                                </p>
                                                @if ($event->is_active && $event->to_date->format('Y-m-d') !== now()->format('Y-m-d'))
                                                    <a href="{{ route('event.register', [$event->id]) }}" class="btn btn-danger">Join</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Single Event End -->
                    @empty
                        <p class="text-center pt-4">No Event Found!</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-center">
            {{ $events->links() }}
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
