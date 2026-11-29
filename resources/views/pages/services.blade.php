@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glucentra runs diabetes consults, CGM onboarding, insulin pump programs, Type 1/Type 2 pathways, diabetes self-management education, and continuous glucose review clinics across Northeast Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['diabetes-consult','Diabetes Consult','https://images.unsplash.com/photo-1488459716781-31f655e75f91?auto=format&fit=crop&w=1600&q=80'],
                ['cgm-onboarding','CGM Onboarding','https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1600&q=80'],
                ['insulin-pump-program','Insulin Pump Program','https://images.unsplash.com/photo-1489710437720-ebb67ec84dd2?auto=format&fit=crop&w=1600&q=80'],
                ['type1-type2-pathway','Type 1 / Type 2 Pathway','https://images.unsplash.com/photo-1491013516836-7db643ee125a?auto=format&fit=crop&w=1600&q=80'],
                ['diabetes-education-dsme','Diabetes Education (DSME)','https://images.unsplash.com/photo-1492725764893-90b379c2b6e0?auto=format&fit=crop&w=1600&q=80'],
                ['cgm-review-clinic','CGM Review Clinic','https://images.unsplash.com/photo-1498654077810-1f9cf1c4a7d7?auto=format&fit=crop&w=1600&q=80'],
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
