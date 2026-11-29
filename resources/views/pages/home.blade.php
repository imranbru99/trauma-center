@extends('layouts.app')

@section('title', 'Ridgeline Trauma Center')
@section('meta_description', 'Houston trauma activations, emergency OR holds, and rehab handoffs with clear bay boards — so every transfer has an honest next ward step.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgeline<br>Trauma Center</h1>
        <p>Houston trauma activations, emergency OR holds, and rehab handoffs with clear bay boards — so every transfer has an honest next ward step.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Refer a trauma case</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse trauma services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgeline runs trauma activations, emergency laparotomy pathways, orthopedic trauma fixation, neurotrauma observation, ICU step-down boards, and rehab handoff clinics across Greater Houston.</p>
        <div class="grid-3">
            @foreach([
                ['trauma-activation','Trauma Activation','Bay boards with ETA clocks.','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['emergency-laparotomy-pathway','Emergency Laparotomy','OR hold windows.','https://images.unsplash.com/photo-1580281657527-47f249e8f5eb?auto=format&fit=crop&w=1600&q=80'],
                ['rehab-handoff-clinic','Rehab Handoff','Structured post-acute transfers.','https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Gulf Coast teams transfer to Ridgeline</h2>
        <p class="lede">A trauma center that treats activations, blood kits, and rehab handoffs as one board — not a radio channel that goes quiet after midnight.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Activation boards that stick</h3>
                <p>ETA and bay assignments live on the case.</p>
            </div>
            <div class="panel">
                <h3>Blood kits tracked</h3>
                <p>Massive-transfusion packs share one file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run trauma ops</h3>
                <p>Transfers, inventory, invoices, and rehab slots stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgeline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Activations this week</div>
                    <div class="metric"><strong>$412k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Rehab handoffs</div>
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
