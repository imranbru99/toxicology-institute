@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Toxspan offers Toxicology Skills Diagnostic, Exposure Modeling Coaching, Risk Assessment Block, Burnet Ave Study Lab, Toxicology Research Cohort, and Lab Director Progress Review across Cincinnati, Hyde Park, Oakley, Over-the-Rhine & Hamilton County.</p>
        <div class="grid-3">
            @foreach([
                ['toxicology-skills-diagnostic','Toxicology Skills Diagnostic','https://images.unsplash.com/photo-1576092760806-b548094aafd5?auto=format&fit=crop&w=1600&q=80'],
                ['exposure-modeling-coaching','Exposure Modeling Coaching','https://images.unsplash.com/photo-1584308666132-43c5d9c8c6a1?auto=format&fit=crop&w=1600&q=80'],
                ['risk-assessment-block','Risk Assessment Block','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1600&q=80'],
                ['burnet-ave-study-lab','Burnet Ave Study Lab','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['toxicology-research-cohort','Toxicology Research Cohort','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
                ['lab-director-progress-review','Lab Director Progress Review','https://images.unsplash.com/photo-1534438327276-14e5300c1a88?auto=format&fit=crop&w=1600&q=80'],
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
