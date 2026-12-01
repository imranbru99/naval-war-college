@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Navalwarspan offers Naval Strategy Skills Diagnostic, Maritime Operations Math Coaching, Naval Doctrine Literacy Block, Cushing Road Study Lab, Senior Naval Officer Cohort, and Commandant Progress Review across Newport, Middletown, Portsmouth, Jamestown & Aquidneck Island.</p>
        <div class="grid-3">
            @foreach([
                ['naval-strategy-skills-diagnostic','Naval Strategy Skills Diagnostic','https://images.unsplash.com/photo-1476517599775-271e17815857?auto=format&fit=crop&w=1600&q=80'],
                ['maritime-operations-math-coaching','Maritime Operations Math Coaching','https://images.unsplash.com/photo-1540959738933-0fde25a2a08e?auto=format&fit=crop&w=1600&q=80'],
                ['naval-doctrine-literacy-block','Naval Doctrine Literacy Block','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['cushing-road-study-lab','Cushing Road Study Lab','https://images.unsplash.com/photo-1469474965928-56649f5e85f3?auto=format&fit=crop&w=1600&q=80'],
                ['senior-naval-officer-cohort','Senior Naval Officer Cohort','https://images.unsplash.com/photo-1489719242417-6ae3d2291ae8?auto=format&fit=crop&w=1600&q=80'],
                ['commandant-progress-review','Commandant Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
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
