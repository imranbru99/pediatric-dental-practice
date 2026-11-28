@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brightwillow offers first-visit exams, pediatric hygiene, sealants, fluoride varnish, interceptive guidance, and emergency triage for kids across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['first-visit-exam','First Visit Exam','https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80'],
                ['pediatric-hygiene','Pediatric Hygiene','https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1600&q=80'],
                ['sealant-visit','Sealant Visit','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['fluoride-varnish','Fluoride Varnish','https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80'],
                ['interceptive-guidance','Interceptive Guidance','https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80'],
                ['kids-emergency','Kids Emergency Triage','https://images.unsplash.com/photo-1609137144813-7d9921338f24?auto=format&fit=crop&w=1600&q=80'],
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
