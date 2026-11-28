@extends('layouts.app')

@section('title', 'Lumenpath Learning Studio')
@section('meta_description', 'One-to-one and small-group tutoring for learners with IEPs and 504s — goals mapped to classroom work, session notes parents can share, and progress tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenpath<br>Learning Studio</h1>
        <p>One-to-one and small-group tutoring for learners with IEPs and 504s — goals mapped to classroom work, session notes parents can share, and progress tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a learning consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View tutoring programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenpath offers IEP-aligned tutoring, reading intervention bridges, math confidence blocks, executive support during homework, parent coaching, and school collaboration notes across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['iep-aligned-tutoring','IEP-Aligned Tutoring','Goals that match accommodations.','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['reading-intervention-bridge','Reading Intervention Bridge','Structured literacy without shame.','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['math-confidence-block','Math Confidence Block','Rebuilds with visual scaffolds.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families choose Lumenpath</h2>
        <p class="lede">Tutoring that respects accommodations and real school demands — clear goals, calm pacing, and notes teachers can use.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>IEP-aware goals</h3>
                <p>We translate accommodations into session targets so homework and classroom work pull in the same direction.</p>
            </div>
            <div class="panel">
                <h3>Calm pacing</h3>
                <p>Sessions respect sensory needs and attention windows — intensity without overwhelm.</p>
            </div>
            <div class="panel">
                <h3>ERP-run caseloads</h3>
                <p>Sessions, materials, invoices, and follow-ups stay on one learner record for families and staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Active learners</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> IEP reviews</div>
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
