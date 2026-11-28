@extends('layouts.app')

@section('title', 'Northbeam Contractors')
@section('meta_description', 'Ground-up homes, additions, and renovation GC work across Austin — permits, trades, and change orders tracked in one ERP so schedules stay honest.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northbeam<br>Contractors</h1>
        <p>Ground-up homes, additions, and renovation GC work across Austin — permits, trades, and change orders tracked in one ERP so schedules stay honest.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a build consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View contractor services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northbeam handles ground-up builds, home additions, renovation general contracting, pre-construction, permit coordination, and punch-list closeout across greater Austin.</p>
        <div class="grid-3">
            @foreach([
                ['ground-up-build','Ground-Up Build','Full builds with published trade sequencing.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['home-addition','Home Addition','Structural additions for occupied homes.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
                ['renovation-gc','Renovation GC','Whole-home GC with allowance tracking.','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin owners hire Northbeam</h2>
        <p class="lede">A general contractor who treats permits, trade sequencing, and budget visibility as one system — not a binder of unmarked texts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Schedule-first GC</h3>
                <p>Critical path and trade windows are published before concrete trucks roll.</p>
            </div>
            <div class="panel">
                <h3>Change-order clarity</h3>
                <p>Scope deltas get priced and approved before crews swing hammers.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Draws, materials, and appointments live next to the job record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northbeam ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Active builds</div>
                    <div class="metric"><strong>$2.1M</strong> Pipeline</div>
                    <div class="metric"><strong>47</strong> Trade POs</div>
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
