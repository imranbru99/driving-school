@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lanehaven offers Learner Intake Admissions, License Track Programs, Behind-the-Wheel Labs, DMV Road Test Desk, Classroom & Registrar, and Continuing Driver Education pathways across Phoenix, Scottsdale, Tempe, Mesa, Glendale & Valley Metro.</p>
        <div class="grid-3">
            @foreach([
                ['learner-intake-admissions','Learner Intake Admissions','https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1600&q=80'],
                ['license-track-programs','License Track Programs','https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1600&q=80'],
                ['behind-the-wheel-labs','Behind-the-Wheel Labs','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
                ['dmv-road-test-desk','DMV Road Test Desk','https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1600&q=80'],
                ['classroom-registrar','Classroom & Registrar','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-driver-education','Continuing Driver Education','https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1600&q=80'],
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
