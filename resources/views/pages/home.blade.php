@extends('layouts.app')

@section('title', 'Glucentra Diabetes Specialty Center')
@section('meta_description', 'Cleveland CGM boards, pump windows, and education slots — so every diabetes file has an honest next therapy step.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Glucentra<br>Diabetes Specialty</h1>
        <p>Cleveland CGM boards, pump windows, and education slots — so every diabetes file has an honest next therapy step.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a diabetes consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse specialty services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glucentra runs diabetes consults, CGM onboarding, insulin pump programs, Type 1/Type 2 pathways, diabetes self-management education, and continuous glucose review clinics across Northeast Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['diabetes-consult','Diabetes Consult','A1C boards and therapy goals.','https://images.unsplash.com/photo-1488459716781-31f655e75f91?auto=format&fit=crop&w=1600&q=80'],
                ['cgm-onboarding','CGM Onboarding','Sensor starts on the device job.','https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1600&q=80'],
                ['insulin-pump-program','Pump Program','Basal profiles patients can follow.','https://images.unsplash.com/photo-1489710437720-ebb67ec84dd2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Northeast Ohio refers to Glucentra</h2>
        <p class="lede">A diabetes center that treats CGM, pumps, and education as one board — not three portals that never sync.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>CGM boards that stick</h3>
                <p>Sensor starts and alert notes live on the device job.</p>
            </div>
            <div class="panel">
                <h3>Pump clinics tracked</h3>
                <p>Infusion sets share one file with basal profiles.</p>
            </div>
            <div class="panel">
                <h3>ERP-run diabetes ops</h3>
                <p>Referrals, inventory, invoices, and education slots stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Glucentra ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> CGM starts</div>
                    <div class="metric"><strong>$276k</strong> Pipeline</div>
                    <div class="metric"><strong>28</strong> Pump visits</div>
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
