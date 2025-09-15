<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $investor->first_name }} {{ $investor->last_name }} | Investor Profile | FutureTech Funders</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#000;color:#fff;line-height:1.6;min-height:100vh}
        .container{max-width:1200px;margin:0 auto;padding:60px 20px}
        .header{text-align:center;margin-bottom:60px}
        .header h1{font-size:2.5rem;font-weight:700;margin-bottom:15px;background:linear-gradient(135deg,#dc2626 0%,#991b1b 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .header p{color:#a0a0a0;font-size:1.1rem}
        .card{background:#1a1a1a;border-radius:16px;padding:40px;border:1px solid #2a2a2a;transition:.3s;margin-bottom:30px}
        .card:hover{transform:translateY(-2px);border-color:#dc2626;box-shadow:0 8px 25px rgba(220,38,38,.1)}
        .card-title{font-size:1.3rem;font-weight:600;margin-bottom:25px;color:#fff;display:flex;align-items:center;gap:12px}
        .card-title i{color:#dc2626;font-size:1.2rem}
        .profile-picture-section{text-align:center;margin-bottom:40px}
        .profile-picture{width:160px;height:160px;border-radius:50%;object-fit:cover;border:4px solid #dc2626;margin-bottom:25px;box-shadow:0 8px 25px rgba(220,38,38,.3)}
        .profile-picture-placeholder{width:160px;height:160px;border-radius:50%;background:#2a2a2a;border:4px solid #dc2626;display:flex;align-items:center;justify-content:center;margin:0 auto 25px;font-size:3rem;color:#dc2626}
        .name{font-size:2rem;font-weight:700;margin-bottom:10px}
        .title{font-size:1.1rem;color:#dc2626;font-weight:600;margin-bottom:15px}
        .company{font-size:1rem;color:#a0a0a0;margin-bottom:20px;display:flex;align-items:center;justify-content:center;gap:8px}
        .badges{display:flex;gap:15px;justify-content:center;flex-wrap:wrap;margin-bottom:30px}
        .badge{background:#dc2626;color:#fff;padding:8px 16px;border-radius:20px;font-size:.9rem;font-weight:600;display:flex;align-items:center;gap:6px}
        .profile-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-bottom:60px}
        .info-item{display:flex;align-items:center;gap:15px;padding:15px 0;border-bottom:1px solid #2a2a2a}
        .info-item:last-child{border-bottom:none}
        .info-icon{width:40px;height:40px;background:#dc2626;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff}
        .info-content h4{font-size:1rem;font-weight:600;color:#fff;margin-bottom:4px}
        .info-content p{font-size:.9rem;color:#a0a0a0;margin:0}
        .tags{display:flex;flex-wrap:wrap;gap:10px;margin-top:15px}
        .tag{background:#dc2626;color:#fff;padding:8px 14px;border-radius:20px;font-size:.85rem;font-weight:500;transition:.3s}
        .tag:hover{background:#b91c1c;transform:translateY(-1px)}
        .full-width{grid-column:1 / -1}
        @media (max-width:768px){.profile-grid{grid-template-columns:1fr}}
    </style>
    </head>
<body>
    <div class="container">
        <div class="header">
            <h1>Investor Profile</h1>
            <p>Learn more about {{ $investor->first_name }}'s focus, stage and track record</p>
        </div>

        <div class="card full-width">
            <div class="profile-picture-section">
                @if($investor->profile_picture)
                    <img src="{{ asset('storage/' . $investor->profile_picture) }}" alt="Profile Picture" class="profile-picture">
                @else
                    <div class="profile-picture-placeholder"><i class="fas fa-user-tie"></i></div>
                @endif
                <h2 class="name">{{ $investor->first_name }} {{ $investor->last_name }}</h2>
                <p class="title">{{ $investor->job_title }}</p>
                <p class="company"><i class="fa fa-building"></i> {{ $investor->company_name }}</p>
                <div class="badges">
                    <div class="badge"><i class="fa fa-check-circle"></i>{{ $investor->is_verified ? 'Verified' : 'Unverified' }}</div>
                    @if(!is_null($investor->average_rating))
                    <div class="badge"><i class="fa fa-star"></i>{{ number_format($investor->average_rating,1) }} Rating</div>
                    @endif
                    <div class="badge"><i class="fa fa-briefcase"></i>{{ $investor->total_investments ?? 0 }} Investments</div>
                </div>
            </div>
        </div>

        @if($investor->bio)
        <div class="card full-width">
            <h3 class="card-title"><i class="fa fa-edit"></i> About</h3>
            <div style="color:#e0e0e0;line-height:1.7;">{{ $investor->bio }}</div>
        </div>
        @endif

        <div class="profile-grid">
            <div class="card">
                <h3 class="card-title"><i class="fa fa-bullseye"></i> Investment Focus</h3>
                @if(is_array($investor->investment_focus) && count($investor->investment_focus))
                    <div class="tags">
                        @foreach($investor->investment_focus as $tag)
                            <div class="tag">{{ $tag }}</div>
                        @endforeach
                    </div>
                @else
                    <div style="color:#666;font-style:italic;">No focus areas provided</div>
                @endif
            </div>
            <div class="card">
                <h3 class="card-title"><i class="fa fa-signal"></i> Investment Stage & Range</h3>
                <div class="tags">
                    @if(is_array($investor->investment_stage))
                        @foreach($investor->investment_stage as $stage)
                            <div class="tag">{{ $stage }}</div>
                        @endforeach
                    @endif
                    @if($investor->investment_range)
                        <div class="tag">Range: {{ $investor->investment_range }}</div>
                    @endif
                </div>
            </div>
        </div>

        @if(is_array($investor->previously_invested_in) && count($investor->previously_invested_in))
        <div class="card full-width">
            <h3 class="card-title"><i class="fa fa-rocket"></i> Previous Investments</h3>
            <div class="tags">
                @foreach($investor->previously_invested_in as $prev)
                    <div class="tag">{{ $prev }}</div>
                @endforeach
            </div>
        </div>
        @endif

        @if($investor->linkedin_profile || $investor->website)
        <div class="card full-width">
            <h3 class="card-title"><i class="fa fa-link"></i> Links</h3>
            <div class="tags">
                @if($investor->linkedin_profile)
                    <a class="tag" href="{{ $investor->linkedin_profile }}" target="_blank" style="text-decoration:none;">LinkedIn</a>
                @endif
                @if($investor->website)
                    <a class="tag" href="{{ $investor->website }}" target="_blank" style="text-decoration:none;">Website</a>
                @endif
            </div>
        </div>
        @endif
    </div>
</body>
</html>


