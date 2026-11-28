@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Spokehaven handles new bike sales, bike fittings, tune-ups, flat and drivetrain repairs, e-bike service, and custom builds for Portland riders who want clear tickets and lasting setups.</p>
        <div class="grid-3">
            @foreach([
                ['bike-sale-build','Bike Sale / Build','https://images.unsplash.com/photo-1485965120184-e220f721d03e?auto=format&fit=crop&w=1600&q=80'],
                ['bike-fit','Bike Fit','https://images.unsplash.com/photo-1511994298241-608e28f14f3d?auto=format&fit=crop&w=1600&q=80'],
                ['tune-up','Tune-Up','https://images.unsplash.com/photo-1571068316344-75bc76f77890?auto=format&fit=crop&w=1600&q=80'],
                ['repair-ticket','Repair Ticket','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['e-bike-service','E-Bike Service','https://images.unsplash.com/photo-1532298229145-1ecae65ee2d7?auto=format&fit=crop&w=1600&q=80'],
                ['custom-build','Custom Build','https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
