@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenpath offers IEP-aligned tutoring, reading intervention bridges, math confidence blocks, executive support during homework, parent coaching, and school collaboration notes across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['iep-aligned-tutoring','IEP-Aligned Tutoring','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['reading-intervention-bridge','Reading Intervention Bridge','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['math-confidence-block','Math Confidence Block','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['homework-executive-support','Homework Executive Support','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['parent-coaching','Parent Coaching','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['school-collaboration','School Collaboration Notes','https://images.unsplash.com/photo-1456513087100-4dae35bfdb9d?auto=format&fit=crop&w=1600&q=80'],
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
