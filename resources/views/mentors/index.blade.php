<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutureTech Funders | Mentors</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}" type="text/css">
    <style>
        :root{--surface-900:#131320}
        body{background:var(--surface-900);font-family:"IBM Plex Sans",sans-serif}
        .hero{padding:0 16px;min-height:40vh;display:flex;flex-direction:column;justify-content:center;gap:16px;text-align:center}
        .main-title{margin:0;color:#e5e7eb;font-weight:600}
        .description{color:#9ca3af}
        .card{background:#0f0f0f;border:1px solid #222;border-radius:24px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.25)}
        .card-top{background:#fff;padding:20px 20px 14px;text-align:center}
        .avatar{width:72px;height:72px;border-radius:50%;object-fit:cover;border:4px solid #eee;box-shadow:0 3px 8px rgba(0,0,0,.12)}
        .avatar-ph{width:72px;height:72px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#f2f2f2;color:#555;font-weight:800;border:4px solid #eee;box-shadow:0 3px 8px rgba(0,0,0,.12)}
        .name{margin:10px 0 2px;color:#111;font-weight:800}
        .subtitle{margin:0;color:#666;font-size:13px}
        .socials{display:flex;gap:10px;justify-content:center;margin-top:10px}
        .socials i{background:#fff;border:1px solid #eee;width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;color:#555}
        .card-bottom{background:#1b1b1b;padding:16px;color:#e5e7eb}
        .section-title{color:#9ca3af;font-size:12px;margin:0 0 8px}
        .pills{display:flex;gap:10px;flex-wrap:wrap}
        .pill{background:#2a2a2a;color:#fff;border:1px solid #333;border-radius:12px;padding:6px 10px;font-size:12px}
        .muted{color:#9ca3af;font-size:13px;margin-top:10px;border-top:1px solid #222;padding-top:10px}
    </style>
</head>
<body>
    <section class="hero">
        <h2 class="main-title">Connect with experienced mentors</h2>
        <p class="description">Find guidance across domains and accelerate your journey.</p>
    </section>

    <section class="spad">
        <div class="container px-3 px-md-4">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @forelse($mentors as $mentor)
                <div class="col">
                    <a href="{{ route('mentors.show', $mentor) }}" style="display:block; text-decoration:none; color:inherit; height:100%;">
                    <div class="card h-100">
                        <div class="card-top">
                            @if($mentor->profile_picture)
                                <img class="avatar" src="{{ asset('storage/' . $mentor->profile_picture) }}" alt="{{ $mentor->first_name }} {{ $mentor->last_name }}">
                            @else
                                <div class="avatar-ph">{{ strtoupper(mb_substr($mentor->first_name,0,1)) }}{{ strtoupper(mb_substr($mentor->last_name,0,1)) }}</div>
                            @endif
                            <h6 class="name">{{ $mentor->first_name }} {{ $mentor->last_name }}</h6>
                            <p class="subtitle">{{ $mentor->job_title ?? 'Mentor' }}</p>
                            <div class="socials">
                                @if($mentor->linkedin_profile)<i class="fa fa-linkedin"></i>@endif
                                @if($mentor->website)<i class="fa fa-globe"></i>@endif
                            </div>
                        </div>
                        <div class="card-bottom">
                            <p class="section-title">Skill</p>
                            <div class="pills">
                                @if(is_array($mentor->areas_of_expertise))
                                    @foreach(array_slice($mentor->areas_of_expertise,0,4) as $skill)
                                        <span class="pill">{{ $skill }}</span>
                                    @endforeach
                                @endif
                            </div>
                            <div class="muted">Profession<br>{{ $mentor->company_name ?? 'Independent' }}</div>
                        </div>
                    </div>
                    </a>
                </div>
                @empty
                <div class="col-12">
                    <div style="background:#0f0f0f;border:1px solid #222;border-radius:12px;padding:24px;color:#9ca3af;">
                        No mentors found.
                    </div>
                </div>
                @endforelse
            </div>

            @if($mentors->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $mentors->onEachSide(1)->links() }}
            </div>
            @endif
        </div>
    </section>

    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>


