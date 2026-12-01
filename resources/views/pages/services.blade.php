@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Researchvale offers Research Admissions, Graduate Research Tracks, Lab Skills Sessions, Grant Review Desk, College Registrar, and Continuing Research Education pathways across Durham, Chapel Hill, Raleigh, Cary & Research Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['research-admissions','Research Admissions','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-research-tracks','Graduate Research Tracks','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['lab-skills-sessions','Lab Skills Sessions','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['grant-review-desk','Grant Review Desk','https://images.unsplash.com/photo-1579684385127-15ef0fd1977a?auto=format&fit=crop&w=1600&q=80'],
                ['college-registrar','College Registrar','https://images.unsplash.com/photo-1516543808431-19046a0695d6?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-research-education','Continuing Research Education','https://images.unsplash.com/photo-1582750433364-75dc0f053c33?auto=format&fit=crop&w=1600&q=80'],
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
