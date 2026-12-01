@extends('layouts.app')

@section('title', 'Lifespan Learning Center')
@section('meta_description', 'Lifespan connects lifelong learning intake, community course tracks, seniors workshop labs, learning path desk, classroom & registrar, and intergenerational programs on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lifespan<br>Lifelong Learning Center</h1>
        <p>Lifespan connects lifelong learning intake, community course tracks, seniors workshop labs, learning path desk, classroom & registrar, and intergenerational programs on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a lifelong learning center admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore lifelong learning center programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lifespan offers Lifelong Learning Intake, Community Course Tracks, Seniors Workshop Labs, Learning Path Desk, Classroom & Registrar, and Intergenerational Programs pathways across Tucson, Oro Valley, Marana, Sahuarita & Southern Arizona.</p>
        <div class="grid-3">
            @foreach([
                ['lifelong-learning-intake','Lifelong Learning Intake','Checklists committees can audit.','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['community-course-tracks','Community Course Tracks','Degree maps advisers share.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['seniors-workshop-labs','Seniors Workshop Labs','Seniors Workshop Labs linked to one timeline.','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Sahuarita learners choose Lifespan</h2>
        <p class="lede">A lifelong learning center that treats admissions, certificate programs, specialty services, registrar, and lifelong learning as one learner record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the learner portal before committee review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to competency audits</h3>
                <p>Advisers share the same program map registrars use for clearance.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready learner services</h3>
                <p>Career, registrar, and specialty desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lifespan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>3,420</strong> Enrolled learners</div>
                    <div class="metric"><strong>$8.6M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>186</strong> Admissions in review</div>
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
