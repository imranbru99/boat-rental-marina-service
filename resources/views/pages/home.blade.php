@extends('layouts.app')

@section('title', 'Keelhaven Marina')
@section('meta_description', 'Annapolis slips, day-boat rentals, and yard services — dock assignments, fuel tickets, and haul-outs tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Keelhaven<br>Marina</h1>
        <p>Annapolis slips, day-boat rentals, and yard services — dock assignments, fuel tickets, and haul-outs tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a slip or boat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View marina services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Keelhaven offers seasonal slips, transient dockage, day-boat rentals, fuel dock service, haul-out yard work, and winter storage across central Chesapeake.</p>
        <div class="grid-3">
            @foreach([
                ['seasonal-slip','Seasonal Slip','Assigned docks with utility notes.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['day-boat-rental','Day Boat Rental','Checkout briefings before cast-off.','https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?auto=format&fit=crop&w=1600&q=80'],
                ['haul-out-yard','Haul-Out Yard','Lift days with parts on the WO.','https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chesapeake boaters choose Keelhaven</h2>
        <p class="lede">A marina that puts slip numbers, launch windows, and yard work on one board — not clipboard chaos at the fuel dock.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Slips with clear assignments</h3>
                <p>Lease notes and dock maps stay on the customer file.</p>
            </div>
            <div class="panel">
                <h3>Rentals with checkout briefings</h3>
                <p>Safety kits and return times documented before cast-off.</p>
            </div>
            <div class="panel">
                <h3>ERP-run yard</h3>
                <p>Haul-outs, parts, and invoices share one work order.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Keelhaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Slips leased</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Boats out</div>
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
