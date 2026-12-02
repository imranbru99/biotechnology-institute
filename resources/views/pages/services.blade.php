@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Biotechwell offers Biotech Readiness Diagnostic, Lab Math Coaching, Protocol Literacy Block, Torrey Pines Biotech Lab, Biotech Learner Cohort, and PI Progress Review across San Diego, La Jolla, Del Mar, Encinitas & Coastal San Diego.</p>
        <div class="grid-3">
            @foreach([
                ['biotech-readiness-diagnostic','Biotech Readiness Diagnostic','https://images.unsplash.com/photo-1582719478250-c89cae1dc37b?auto=format&fit=crop&w=1600&q=80'],
                ['lab-math-coaching','Lab Math Coaching','https://images.unsplash.com/photo-1532187860-7ed290026ec6?auto=format&fit=crop&w=1600&q=80'],
                ['protocol-literacy-block','Protocol Literacy Block','https://images.unsplash.com/photo-1576086218329-6ab87259f2b5?auto=format&fit=crop&w=1600&q=80'],
                ['torrey-pines-biotech-lab','Torrey Pines Biotech Lab','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['biotech-learner-cohort','Biotech Learner Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['pi-progress-review','PI Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
