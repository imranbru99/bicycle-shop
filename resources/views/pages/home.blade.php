@extends('layouts.app')

@section('title', 'Spokehaven Cycles')
@section('meta_description', 'Portland bikes with fit notes, repair tickets you can follow, and builds that match rain-commute reality — not showroom-only geometry.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Spokehaven<br>Cycles</h1>
        <p>Portland bikes with fit notes, repair tickets you can follow, and builds that match rain-commute reality — not showroom-only geometry.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a bike fit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See shop services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Spokehaven handles new bike sales, bike fittings, tune-ups, flat and drivetrain repairs, e-bike service, and custom builds for Portland riders who want clear tickets and lasting setups.</p>
        <div class="grid-3">
            @foreach([
                ['bike-sale-build','Bike Sale / Build','Street-ready setups from the stand.','https://images.unsplash.com/photo-1485965120184-e220f721d03e?auto=format&fit=crop&w=1600&q=80'],
                ['bike-fit','Bike Fit','Position notes saved for later service.','https://images.unsplash.com/photo-1511994298241-608e28f14f3d?auto=format&fit=crop&w=1600&q=80'],
                ['tune-up','Tune-Up','Clear wear lists before parts approval.','https://images.unsplash.com/photo-1571068316344-75bc76f77890?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Portland rides Spokehaven</h2>
        <p class="lede">Mechanics who treat fit, wear, and parts inventory as craft — tracked from intake to invoice.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Fit memory</h3>
                <p>Saddle height and reach notes stay on the rider record.</p>
            </div>
            <div class="panel">
                <h3>Transparent tickets</h3>
                <p>Repair statuses update so you know when the stand is done.</p>
            </div>
            <div class="panel">
                <h3>Shop ERP</h3>
                <p>Parts, builds, and appointments live in Filament for the front desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Spokehaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>37</strong> Open tickets</div>
                    <div class="metric"><strong>$76k</strong> Month book</div>
                    <div class="metric"><strong>420</strong> Parts SKUs</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
