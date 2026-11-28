@extends('layouts.app')

@section('title', 'Brightwillow Kids Dental')
@section('meta_description', 'Gentle pediatric dentistry for Triangle families — first visits, sealants, and growth-tracked hygiene with ERP-backed scheduling from chairside to checkout.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brightwillow<br>Kids Dental</h1>
        <p>Gentle pediatric dentistry for Triangle families — first visits, sealants, and growth-tracked hygiene with ERP-backed scheduling from chairside to checkout.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a kids visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore pediatric services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightwillow offers first-visit exams, pediatric hygiene, sealants, fluoride varnish, interceptive guidance, and emergency triage for kids across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['first-visit-exam','First Visit Exam','Calm first visits with growth baselines.','https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80'],
                ['pediatric-hygiene','Pediatric Hygiene','Eruption-aware cleanings and coaching.','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80'],
                ['sealant-visit','Sealant Visit','Molar protection with tooth-level logs.','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Triangle parents choose Brightwillow</h2>
        <p class="lede">A pediatric team that treats behavior coaching, growth notes, and recall timing as one system — not a rushed adult clinic scaled down.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Anxiety-aware chairs</h3>
                <p>Tell-show-do scripts and quiet starts for first-timers and sensory-sensitive kids.</p>
            </div>
            <div class="panel">
                <h3>Growth-tracked recalls</h3>
                <p>Hygiene and sealant windows follow eruption charts, not generic six-month blasts.</p>
            </div>
            <div class="panel">
                <h3>ERP-run family plans</h3>
                <p>Siblings, guardians, and insurance notes stay on one patient record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brightwillow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>186</strong> Active patients</div>
                    <div class="metric"><strong>$92k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Recalls due</div>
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
