@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgeline runs trauma activations, emergency laparotomy pathways, orthopedic trauma fixation, neurotrauma observation, ICU step-down boards, and rehab handoff clinics across Greater Houston.</p>
        <div class="grid-3">
            @foreach([
                ['trauma-activation','Trauma Activation','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['emergency-laparotomy-pathway','Emergency Laparotomy Pathway','https://images.unsplash.com/photo-1580281657527-47f249e8f5eb?auto=format&fit=crop&w=1600&q=80'],
                ['orthopedic-trauma-fixation','Orthopedic Trauma Fixation','https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1600&q=80'],
                ['neurotrauma-observation','Neurotrauma Observation','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['icu-step-down-board','ICU Step-Down Board','https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80'],
                ['rehab-handoff-clinic','Rehab Handoff Clinic','https://images.unsplash.com/photo-1558611848-73f85dddef32?auto=format&fit=crop&w=1600&q=80'],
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
