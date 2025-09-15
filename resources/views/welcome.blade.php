<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="FutureTech Funders - Platform for Student Projects, Investments, and Mentorship">
    <meta name="keywords" content="student projects, startup funding, tech investment, mentorship, innovation platform">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FutureTech Funders | Student Innovation Platform</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,800,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Cinzel:400,700,900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/barfiller.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    <!-- Page Preloder -->
   

    

    <header class="header">
    <img src="Logo.png" alt="logo del sitio web">
    <p>Futuretech Funders</p>
  </header>
  <section class="hero">
    <div id="engine-bg"></div>
    <div class="wrap-images">
      <div class="row-images">
        <img src="prototype (1).jpg" alt="">
        <img src="prototype (2).jpg" alt="">
        <img src="prototype (3).jpg" alt="">
        <img src="prototype (4).jpg" alt="">
      </div>
      <div class="row-images">
        <img src="prototype (1).jpg" alt="">
        <img src="prototype (2).jpg" alt="">
        <img src="prototype (3).jpg" alt="">
        <img src="prototype (4).jpg" alt="">
      </div>
    </div>
    <div class="wrap-content">
      <h1 class="main-title">Empowering student innovation. <strong>Showcase, connect, fund.</strong></h1>
      <p class="description-hero">Launch your project, get mentorship, and raise funding on FutureTech Funders.</p>
      <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
        <a class="btn-primary" href="{{ route('student-projects.index') }}">Explore Projects</a>
        <a class="btn-primary" href="{{ route('students.index') }}">Browse Students</a>
        <a class="btn-primary" href="{{ route('student-projects.create') }}" style="background: linear-gradient(90deg, #dc2626 2.09%, #991b1b 100.18%);">Create Project</a>
      </div>
      <div style="display:flex; gap:28px; margin-top:14px; color: var(--surface-300); font-weight:600; font-size:14px;">
        <div><i class="fa fa-lightbulb-o" style="color:#7D49F8; margin-right:8px;"></i>{{ $allProjects->count() ?? 0 }}+ Projects</div>
        <div><i class="fa fa-user-o" style="color:#7D49F8; margin-right:8px;"></i>Mentors & Investors</div>
        <div><i class="fa fa-star-o" style="color:#7D49F8; margin-right:8px;"></i>Top-rated student ideas</div>
      </div>
    </div>
  </section>
  <footer class="footer">
    <img src="logo.png" alt="">
    
  </footer>

  <style>
    :root {
  --surface-50: #FFFFFF;
  --surface-100: #F7F9FD;
  --surface-200: #ECEDEE;
  --surface-300: #CBCFD2;
  --surface-400: #A7AEB4;
  --surface-500: #8E979F;
  --surface-600: #6B767F;
  --surface-700: #4F575E;
  --surface-800: #33383D;
  --surface-900: #131320;
  --primary-50: #F8F5FF;
  --primary-100: #B89CFC;
  --primary-200: #7D49F8;
  --primary-300: #6528F7;
  --primary-400: #501BCE;
}

body {
  background-color: var(--surface-900);
  font-family: "IBM Plex Sans", sans-serif;
}

.header img {
  height: 24px;
}

.header p {
  margin: 0;
  font-size: 14px;
  color: var(--surface-600);
}

.header {
  padding: 24px 24px;
  position: fixed;
  z-index: 10;
  top: 0;
  left: 0;
  right: 0;
  display: none;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.hero {
  padding: 0 16px;
  height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
  gap: 24px;
}

/* Three.js background container */
#engine-bg {
  position: absolute;
  inset: 0;
  z-index: 0;
  pointer-events: none;
}

/* Ensure hero content sits above WebGL */
.wrap-images, .wrap-content { position: relative; z-index: 1; }

.wrap-images {
  overflow: hidden;
  display: none;
  align-items: center;
  position: relative;
}
.wrap-images::before,
.wrap-images::after {
  content: "";
  position: absolute;
  z-index: 20;
  width: 60%;
  height: 100%;
}

.wrap-images::before {
  background: linear-gradient(-90deg, rgba(19, 19, 32, 0.00) 6.38%, #131320 100%);
}

.wrap-images::after {
  right: 0;
  background: linear-gradient(90deg, rgba(19, 19, 32, 0.00) 6.38%, #131320 100%);
}

.row-images {
  flex-shrink: 0;
  display: flex;
  gap: 16px;
  animation: h-scroll 10s linear infinite;
}
.row-images img:first-child {
  margin-left: 16px;
}

.wrap-images:hover {
  .row-images {
    animation-play-state: paused;
    transition: .5s ease-in-out;
  }
}

.row-images img {
  height: 150px;
  border-radius: 8px;
  opacity: 0.8;
}

.wrap-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 24px;
}

.main-title {
  margin: 0;
  font-size: 24px;
  font-weight: 400;
  text-align: center;
  line-height: 130%;
  color: var(--surface-100);
}

.main-title strong {
  color: var(--primary-100);
}

.description-hero {
  margin: 0;
  font-size: 18px;
  line-height: 130%;
  text-align: center;
  color: var(--surface-300);
}

.btn-primary {
  display: flex;
  padding: 16px 24px;
  justify-content: center;
  color: var(--surface-50);
  border-radius: 32px;
  font-size: 18px;
  line-height: 130%;
  font-weight: 700;
  background: linear-gradient(90deg, #7D49F8 2.09%, #492B92 100.18%);
  background-size: 200% 200%;
  animation: bg-btn 3s linear alternate infinite;
  text-decoration: none;
}

.btn-primary:hover {
  transform: scale(0.98);
  box-shadow: 1px 1px var(--primary-100) inset,
              -1px -1px var(--primary-100) inset;
  transition: 0.5s ease-in-out;
}

.footer {
  position: fixed;
  left: 0;
  bottom: 0;
  right: 0;
  padding: 24px;
  display: none;
  justify-content: center;
  gap: 24px;
}
.footer img {
  height: 24px;
  opacity: 0.8;
}

@keyframes h-scroll {
  from {
    transform: translateX(0)
  }
  to {
    transform: translateX(-100%);
  }
}
@keyframes increase-size {
  from {
    transform: scale(1);
  }
  to {
    transform: scale(2);
  }
}
@keyframes bg-btn {
  0%{background-position:10% 0%}
  50%{background-position:91% 100%}
  100%{background-position:10% 0%}
}

@media screen and (min-height: 540px) {
  .wrap-images {
    display: flex;
  }
}

@media screen and (min-height: 640px) {
  .header {
    display: flex;
  }
}

@media screen and (min-height: 750px) {
  .footer {
    display: flex;
  }
}

@media screen and (min-width: 640px) {
  .hero {
    gap: 32px;
  }
  .main-title {
    font-size: 34px;
  }
  .description-hero {
    font-size: 20px;
  }
  .btn-primary {
    margin-top: 16px;
  }
}

@media screen and (min-width: 768px) {
  .btn-primary {
    align-self: center;
    padding-left: 64px;
    padding-right: 64px;
  }
  .main-title {
    max-width: 640px;
  }
}

@media screen and (min-width: 1024px) {
  .wrap-images {
    max-width: 768px;
    align-self: center;
  }
  .row-images img {
    height: 200px;
  }
  .main-title {
    font-size: 42px;
  }
  .description-hero {
    font-size: 24px;
  }
}

@media screen and (min-width: 1280px) {
  .wrap-images {
    max-width: 1024px;
  }
}

@media screen and (min-width: 1536px) {
  .main-title {
    max-width: 1024px;
    font-size: 60px;
  }
}
  </style>
    <!-- Latest Preview Section Begin -->
    <section class="latest-preview-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h5>Latest Student Projects</h5>
                        
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="lp-slider owl-carousel" style="display: flex; flex-wrap: wrap; gap: 20px; align-items: stretch;">
                    @forelse($latestProjects as $project)
                        <div class="col-lg-3">
                            <div class="p-card" style="margin-bottom:20px; border-radius:18px; overflow:hidden; background:#0b0b0b; border:1px solid #1e1e1e; box-shadow: 0 30px 60px rgba(0,0,0,.35), 0 8px 20px rgba(0,0,0,.25);">
                                <div class="p-image" style="position:relative; aspect-ratio:4/3; background:#000;">
                                    @if($project['image_url'])
                                        <img src="{{ $project['image_url'] }}" alt="{{ $project['title'] }}" style="width:100%; height:100%; object-fit:cover; display:block;">
                                    @else
                                        <img src="{{ asset('img/categories-grid/cg-1.jpg') }}" alt="Project cover" style="width:100%; height:100%; object-fit:cover; display:block;">
                                    @endif
                                    <div style="content:''; position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0) 60%, rgba(0,0,0,.5) 100%)"></div>
                                </div>
                                <div class="p-body" style="background:#0b0b0b; padding:22px 22px 24px;">
                                    <div style="color:#cbd5e1; letter-spacing:.04em; font-size:12px; margin-bottom:8px; opacity:.8">Work fast. Live slow.</div>
                                    <h3 style="margin:0 0 8px; color:#f1f5f9; font-size:20px; font-weight:700; line-height:1.3">
                                        @if($project['title'] && strlen($project['title']) > 3)
                                            {{ $project['title'] }}
                                        @else
                                            Project #{{ $project['id'] }}
                                        @endif
                                    </h3>
                                    <p style="margin:0 0 16px; color:#9aa3ad; font-size:13px; line-height:1.5">From nothing to everything, let’s bring your vision to life.</p>
                                    <a href="{{ $project['url'] }}" style="display:inline-flex; align-items:center; gap:8px; padding:8px 14px; border-radius:999px; border:1px solid #2b2b2b; background:linear-gradient(180deg,#212121,#131313); color:#e5e7eb; font-weight:600; font-size:12px; text-decoration:none; box-shadow: inset 0 1px rgba(255,255,255,.05)">View project</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- Fallback content when no projects are available -->
                        <div class="col-lg-3">
                            <div class="p-card" style="margin-bottom:20px; border-radius:18px; overflow:hidden; background:#0b0b0b; border:1px solid #1e1e1e; box-shadow: 0 30px 60px rgba(0,0,0,.35), 0 8px 20px rgba(0,0,0,.25);">
                                <div class="p-image" style="position:relative; aspect-ratio:4/3; background:#000;">
                                    <img src="{{ asset('img/categories-grid/cg-1.jpg') }}" alt="Project cover" style="width:100%; height:100%; object-fit:cover; display:block;">
                                    <div style="content:''; position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0) 60%, rgba(0,0,0,.5) 100%)"></div>
                                </div>
                                <div class="p-body" style="background:#0b0b0b; padding:22px 22px 24px;">
                                    <div style="color:#cbd5e1; letter-spacing:.04em; font-size:12px; margin-bottom:8px; opacity:.8">Work fast. Live slow.</div>
                                    <h3 style="margin:0 0 8px; color:#f1f5f9; font-size:20px; font-weight:700; line-height:1.3">Sample Project</h3>
                                    <p style="margin:0 0 16px; color:#9aa3ad; font-size:13px; line-height:1.5">From nothing to everything, let’s bring your vision to life.</p>
                                    <a href="#" style="display:inline-flex; align-items:center; gap:8px; padding:8px 14px; border-radius:999px; border:1px solid #2b2b2b; background:linear-gradient(180deg,#212121,#131313); color:#e5e7eb; font-weight:600; font-size:12px; text-decoration:none; box-shadow: inset 0 1px rgba(255,255,255,.05)">View project</a>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    <!-- Latest Preview Section End -->
    
    <!-- Instagram Post Section Begin -->
    <section class="instagram-post-section spad">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h5>Students Projects</h5>
                    </div>
                    <div class="row" style="row-gap: 18px; column-gap: 0;">
                    @forelse($allProjectsWithMedia->take(8) as $project)
                        <div class="col-12 col-sm-6 col-lg-3" style="display:flex; align-items:stretch;">
                            <div class="project-card" style="background-color: #fff; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); overflow: hidden; display: flex; flex-direction: column; width: 100%;">
                                
                                <!-- Top content part -->
                                <div class="content-part" style="padding: 20px; position: relative; background: #ffffff; border-bottom: 1px solid #f3f4f6;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                        <div>
                                            <h3 style="margin: 0; font-size: 20px; font-weight: 600; color: #1f2937; font-family: 'Montserrat', sans-serif;">
                                                @if($project['title'] && strlen($project['title']) > 3)
                                                    {{ Illuminate\Support\Str::limit($project['title'], 25) }}
                                                @else
                                                    Project #{{ $project['id'] }}
                                                @endif
                                            </h3>
                                            <p style="margin: 4px 0 0; color: #6b7280; font-size: 13px;">
                                                {{ $project['student_name'] ?? 'By a Student' }}
                                            </p>
                                        </div>
                                        <span style="background-color: #fff; border: 1px solid #e5e7eb; color: #4b5563; font-size: 12px; font-weight: 500; padding: 4px 10px; border-radius: 20px; white-space: nowrap;">Top rated</span>
                                    </div>

                                    <p style="margin: 12px 0 0; color: #4b5563; font-size: 14px; line-height: 1.5; height: 42px; overflow: hidden;">
                                        {{ Illuminate\Support\Str::limit($project['description'] ?? 'This is a brief description of the project, its objectives, and the technology stack being used.', 80) }}
                                    </p>

                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px;">
                                        <p style="margin: 0; font-size: 18px; font-weight: 600; color: #1f2937;">
                                            ${{ number_format($project['funding_goal'] ?? 5000) }}
                                        </p>
                                        <a href="{{ $project['url'] }}" style="background-color: #111827; color: #fff; padding: 10px 16px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; transition: background-color 0.2s ease;">
                                            View
                                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.66602 11.3333L11.3327 4.66663M11.3327 4.66663H6.66602M11.3327 4.66663V9.33329" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </a>
                                    </div>
                                </div>

                                <!-- Bottom image part -->
                                <div class="image-part" style="position: relative; padding-top: 66.66%; /* 3:2 aspect ratio */ background-color: #e5e7eb; flex-grow: 1;">
                                    @if($project['image_url'])
                                        <img src="{{ $project['image_url'] }}" alt="{{ $project['title'] }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="position: absolute; top:0; left:0; width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#888; background:linear-gradient(135deg,#e5e7eb,#f9fafb);">
                                            <i class="fa fa-image" style="font-size:40px; opacity:.6;"></i>
                                        </div>
                                    @endif
                                    
                                    <div style="position: absolute; bottom: 12px; left: 12px; right: 12px; display: flex; justify-content: space-between; align-items: flex-end;">
                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                            @if(isset($project['category']) && $project['category'])
                                            <span style="background-color: rgba(255,255,255,0.85); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.2); color: #374151; font-size: 12px; font-weight: 500; padding: 4px 10px; border-radius: 20px;">{{ $project['category'] }}</span>
                                            @endif
                                        </div>
                                        <span style="background-color: rgba(255,255,255,0.85); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.2); color: #374151; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; display:flex; align-items:center; gap: 4px; flex-shrink: 0;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="#fbbf24" xmlns="http://www.w3.org/2000/svg"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                            5.0
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:12px; padding:24px; color:#6b7280;">
                                No projects available yet.
                            </div>
                        </div>
                    @endforelse
                    </div>
                    
                    @if($allProjectsWithMedia->hasPages())
                        <div class="pagination-item">
                            @if($allProjectsWithMedia->onFirstPage())
                                <span class="disabled" style="color: #999; padding: 8px 12px; margin: 0 2px; border: 1px solid #ddd; border-radius: 4px; background-color: #f8f9fa;"><span>Previous</span></span>
                            @else
                                <a href="{{ $allProjectsWithMedia->previousPageUrl() }}" style="color: #dc3545; padding: 8px 12px; margin: 0 2px; border: 1px solid #dc3545; border-radius: 4px; text-decoration: none; background-color: white; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white'" onmouseout="this.style.backgroundColor='white'; this.style.color='#dc3545'"><span>Previous</span></a>
                            @endif

                            @foreach($allProjectsWithMedia->getUrlRange(1, $allProjectsWithMedia->lastPage()) as $page => $url)
                                @if($page == $allProjectsWithMedia->currentPage())
                                    <span class="current" style="background-color: #dc3545; color: white; padding: 8px 12px; margin: 0 2px; border: 1px solid #dc3545; border-radius: 4px;"><span>{{ $page }}</span></span>
                                @else
                                    <a href="{{ $url }}" style="color: #dc3545; padding: 8px 12px; margin: 0 2px; border: 1px solid #dc3545; border-radius: 4px; text-decoration: none; background-color: white; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white'" onmouseout="this.style.backgroundColor='white'; this.style.color='#dc3545'"><span>{{ $page }}</span></a>
                                @endif
                            @endforeach

                            @if($allProjectsWithMedia->hasMorePages())
                                <a href="{{ $allProjectsWithMedia->nextPageUrl() }}" style="color: #dc3545; padding: 8px 12px; margin: 0 2px; border: 1px solid #dc3545; border-radius: 4px; text-decoration: none; background-color: white; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white'" onmouseout="this.style.backgroundColor='white'; this.style.color='#dc3545'"><span>Next</span></a>
                            @else
                                <span class="disabled" style="color: #999; padding: 8px 12px; margin: 0 2px; border: 1px solid #ddd; border-radius: 4px; background-color: #f8f9fa;"><span>Next</span></span>
                            @endif
                        </div>
                    @endif
                    
                    <div class="text-center mb-4">
                        <a href="{{ route('student-projects.index') }}" class="btn btn-primary" style="background-color: #dc3545; border-color: #dc3545; padding: 12px 30px; font-weight: 600; text-decoration: none; display: inline-block; margin: 20px 0; color: white; border-radius: 6px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);" onmouseover="this.style.backgroundColor='#c82333'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(220, 53, 69, 0.4)'" onmouseout="this.style.backgroundColor='#dc3545'; this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(220, 53, 69, 0.3)'">
                            <i class="fa fa-eye"></i> View All Projects
                        </a>
                    </div>
                    
                    
                </div>
                
            </div>
        </div>
    </section>
    <!-- Instagram Post Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer-section" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%); padding: 60px 0 30px; border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="footer-about">
                        <div class="fa-logo" style="margin-bottom: 20px;">
                            <a href="#" style="text-decoration: none;">
                                <h2 style="color: #dc2626; font-weight: 900; margin: 0; font-family: 'Cinzel', serif; letter-spacing: 2px;">
                                    <span style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">FUTURE</span> FUNDERS
                                </h2>
                            </a>
                        </div>
                        <p style="color: #cccccc; font-size: 16px; line-height: 1.6; margin-bottom: 25px;">
                            Connecting student innovators with investors and mentors. Discover groundbreaking projects, 
                            invest in the future, and be part of the next generation of technological advancement.
                        </p>
                        <div class="fa-social" style="display: flex; gap: 15px;">
                            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.3); border-radius: 8px; color: #dc2626; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.2)'; this.style.borderColor='rgba(220, 38, 38, 0.5)'" onmouseout="this.style.background='rgba(220, 38, 38, 0.1)'; this.style.borderColor='rgba(220, 38, 38, 0.3)'">
                                <i class="fa fa-linkedin" style="font-size: 18px;"></i>
                            </a>
                            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.3); border-radius: 8px; color: #dc2626; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.2)'; this.style.borderColor='rgba(220, 38, 38, 0.5)'" onmouseout="this.style.background='rgba(220, 38, 38, 0.1)'; this.style.borderColor='rgba(220, 38, 38, 0.3)'">
                                <i class="fa fa-twitter" style="font-size: 18px;"></i>
                            </a>
                            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.3); border-radius: 8px; color: #dc2626; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.2)'; this.style.borderColor='rgba(220, 38, 38, 0.5)'" onmouseout="this.style.background='rgba(220, 38, 38, 0.1)'; this.style.borderColor='rgba(220, 38, 38, 0.3)'">
                                <i class="fa fa-github" style="font-size: 18px;"></i>
                            </a>
                            <a href="#" style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.3); border-radius: 8px; color: #dc2626; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.2)'; this.style.borderColor='rgba(220, 38, 38, 0.5)'" onmouseout="this.style.background='rgba(220, 38, 38, 0.1)'; this.style.borderColor='rgba(220, 38, 38, 0.3)'">
                                <i class="fa fa-envelope-o" style="font-size: 18px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="tags-cloud">
                        <div class="section-title" style="margin-bottom: 25px;">
                            <h5 style="color: white; font-size: 20px; font-weight: 600; margin: 0; display: flex; align-items: center; gap: 12px;">
                                <div style="width: 3px; height: 20px; background: #dc2626; border-radius: 2px;"></div>
                                    Project Categories & Tags
                            </h5>
                        </div>
                        <div class="tag-list" style="display: flex; flex-wrap: wrap; gap: 10px;">
                            @php
                                // Get unique categories from projects
                                $categories = $allProjects->pluck('category')->filter()->unique()->take(8);
                                // Get unique tags from projects (flatten and filter)
                                $tags = $allProjects->pluck('tags')->filter()->flatten()->unique()->take(12);
                                // Combine categories and tags, remove duplicates
                                $allTags = $categories->merge($tags)->unique()->take(15);
                            @endphp
                            
                            @forelse($allTags as $tag)
                                <a href="{{ route('student-projects.index') }}?category={{ urlencode($tag) }}" style="display: inline-block; padding: 8px 16px; background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.3); border-radius: 20px; color: #dc2626; text-decoration: none; font-size: 13px; font-weight: 500; transition: all 0.3s ease; text-transform: capitalize;" onmouseover="this.style.background='rgba(220, 38, 38, 0.2)'; this.style.borderColor='rgba(220, 38, 38, 0.5)'" onmouseout="this.style.background='rgba(220, 38, 38, 0.1)'; this.style.borderColor='rgba(220, 38, 38, 0.3)'">
                                    {{ $tag }}
                                </a>
                            @empty
                                <span style="color: #cccccc; font-style: italic;">No categories or tags available yet</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright-area" style="margin-top: 40px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.1);">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="ca-text">
                            <p style="color: #cccccc; margin: 0; font-size: 14px;">
                                Copyright &copy;<script>document.write(new Date().getFullYear());</script> FutureTech Funders. All rights reserved.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ca-links" style="display: flex; justify-content: flex-end; gap: 20px;">
                            <a href="#" style="color: #cccccc; text-decoration: none; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#cccccc'">About</a>
                            <a href="#" style="color: #cccccc; text-decoration: none; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#cccccc'">Contact</a>
                            <a href="#" style="color: #cccccc; text-decoration: none; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#cccccc'">Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Search model Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search model end -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/circle-progress.min.js"></script>
    <script src="js/jquery.barfiller.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <!-- Three.js (ES modules) -->
    <script type="module">
        import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.158.0/build/three.module.js';
        import { GLTFLoader } from 'https://cdn.jsdelivr.net/npm/three@0.158.0/examples/jsm/loaders/GLTFLoader.js';

        const container = document.getElementById('engine-bg');
        if (!container) return;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 100);
        camera.position.set(0, 1.2, 3.2);

        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.outputColorSpace = THREE.SRGBColorSpace;
        container.appendChild(renderer.domElement);

        // Lights
        scene.add(new THREE.HemisphereLight(0xffffff, 0x222233, 0.7));
        const key = new THREE.DirectionalLight(0xffeeee, 1.0); key.position.set(2,3,2); scene.add(key);
        const rim = new THREE.PointLight(0x7D49F8, 0.8, 10); rim.position.set(-2,1,-2); scene.add(rim);

        // Fallback geometry (always visible)
        let model = new THREE.Mesh(
            new THREE.TorusKnotGeometry(0.8, 0.25, 200, 32),
            new THREE.MeshStandardMaterial({ color: 0x8e5cfb, metalness: 0.7, roughness: 0.25, emissive: 0x120a2a, emissiveIntensity: 0.5 })
        );
        scene.add(model);

        // Try loading gearbox model
        let mixer; let replaced = false;
        const loader = new GLTFLoader();
        const MODEL_URL = 'https://raw.githubusercontent.com/KhronosGroup/glTF-Sample-Models/master/2.0/GearboxAssy/glTF/GearboxAssy.gltf';
        loader.load(MODEL_URL, (gltf) => {
            scene.remove(model);
            model = gltf.scene;
            model.scale.set(0.007, 0.007, 0.007);
            model.rotation.set(0, Math.PI * 0.2, 0);
            scene.add(model);
            replaced = true;
            if (gltf.animations?.length) {
                mixer = new THREE.AnimationMixer(model);
                gltf.animations.forEach(clip => mixer.clipAction(clip).play());
            }
        }, undefined, () => {/* keep fallback */});

        const target = new THREE.Vector2();
        window.addEventListener('mousemove', (e) => {
            target.set((e.clientX / window.innerWidth) * 2 - 1, (e.clientY / window.innerHeight) * 2 - 1);
        });

        function onResize(){
            const w = container.clientWidth, h = container.clientHeight;
            camera.aspect = w / h; camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        }
        window.addEventListener('resize', onResize); onResize();

        const clock = new THREE.Clock();
        (function tick(){
            const dt = clock.getDelta(); const t = clock.getElapsedTime();
            if (mixer) mixer.update(dt);
            if (model) { model.rotation.y += (replaced ? 0.12 : 0.18) * dt; model.position.y = Math.sin(t * 0.8) * 0.05; }
            camera.position.x += (target.x * 0.3 - camera.position.x) * 0.05;
            camera.position.y += (-target.y * 0.1 + 1.2 - camera.position.y) * 0.05;
            camera.lookAt(0,0,0);
            renderer.render(scene, camera);
            requestAnimationFrame(tick);
        })();
    </script>
</body>

</html>
</html>