@extends('layouts.app')

@section('title', 'Tidebasin Aquaculture')
@section('meta_description', 'RAS trout and tilapia for coastal Maine kitchens — dissolved oxygen, feed schedules, and harvest lots tracked from tank to delivery ice.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tidebasin<br>Aquaculture</h1>
        <p>RAS trout and tilapia for coastal Maine kitchens — dissolved oxygen, feed schedules, and harvest lots tracked from tank to delivery ice.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a seafood quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View aqua programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tidebasin runs trout RAS cycles, tilapia grow-outs, restaurant harvests, market lots, water-quality service, and system tours across coastal Maine.</p>
        <div class="grid-3">
            @foreach([
                ['trout-ras','Trout RAS Cycle','Recirculating trout with scheduled harvest windows.','https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80'],
                ['tilapia-growout','Tilapia Grow-Out','Restaurant and market tilapia lots with grade notes.','https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80'],
                ['restaurant-harvest','Restaurant Harvest','Iced kitchen deliveries reserved in ERP.','https://images.unsplash.com/photo-1498654200943-1088dd4438ae?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Maine kitchens choose Tidebasin</h2>
        <p class="lede">Predictable harvest windows, water-quality logs, and iced deliveries that match dinner prep — not last-minute shortages after a system scare.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>RAS-first discipline</h3>
                <p>We treat dissolved oxygen and solids as menu-critical, not afterthoughts.</p>
            </div>
            <div class="panel">
                <h3>Lot-tracked harvests</h3>
                <p>Tank IDs, feed days, and grades travel with the invoice.</p>
            </div>
            <div class="panel">
                <h3>Restaurant + market sync</h3>
                <p>Standing kitchen orders and market pounds share one honest inventory.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tidebasin ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Active tanks</div>
                    <div class="metric"><strong>$156k</strong> Pipeline</div>
                    <div class="metric"><strong>19</strong> Buyer accounts</div>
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
