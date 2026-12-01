@extends('layouts.app')

@section('title', 'Researchvale Research College')
@section('meta_description', 'Researchvale connects research admissions, graduate research tracks, lab skills sessions, grant review desk, college registrar, and continuing research education on one ERP — so progress notes, placements, and adviser updates stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Researchvale<br>Research College</h1>
        <p>Researchvale connects research admissions, graduate research tracks, lab skills sessions, grant review desk, college registrar, and continuing research education on one ERP — so progress notes, placements, and adviser updates stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a research college admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore research college programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Researchvale offers Research Admissions, Graduate Research Tracks, Lab Skills Sessions, Grant Review Desk, College Registrar, and Continuing Research Education pathways across Durham, Chapel Hill, Raleigh, Cary & Research Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['research-admissions','Research Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-research-tracks','Graduate Research Tracks','Degree maps advisers share.','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['lab-skills-sessions','Lab Skills Sessions','Lab Skills Sessions linked to one timeline.','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Durham learners choose Researchvale</h2>
        <p class="lede">A research college that treats admissions, career tracks, specialty labs, learner services, and lifelong learning as one learner record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the learner portal before orientation.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to skills audits</h3>
                <p>Instructors and advisers share the same skills map registrars use for completion.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready learner services</h3>
                <p>Career, wellness, and specialty desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Researchvale ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1,240</strong> Active learners</div>
                    <div class="metric"><strong>$2.4M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>86</strong> Admissions in review</div>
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
