<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="FutureTech Funders - All Student Projects">
    <meta name="keywords" content="FutureTech, Funders, Student Projects, Innovation, Browse">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FutureTech Funders | All Projects</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,800,900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Cinzel:400,700,900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/barfiller.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Custom White Link Styling -->
    <style>
        a {
            color: #ffffff !important;
            transition: color 0.3s ease;
        }
        
        a:hover {
            color: #f0f0f0 !important;
            text-decoration: none;
        }
        
        a:focus {
            color: #e0e0e0 !important;
        }
        
        /* Navigation links keep their original styling */
        .nav-menu a,
        .hw-menu a,
        .breadcrumb-text a {
            color: inherit !important;
        }
        
        /* Social media icons keep their original styling */
        .ht-social a,
        .fa-social a {
            color: inherit !important;
        }
        
        /* Logo links keep their original styling */
        .logo a,
        .hw-logo a,
        .footer-about a {
            color: inherit !important;
        }
        
        /* Button styling - ensure white text */
        .btn {
            color: #ffffff !important;
        }
        
        .btn-danger {
            color: #ffffff !important;
        }
        
        .btn-secondary {
            color: #ffffff !important;
        }
        
        .btn-success {
            color: #ffffff !important;
        }
        
        .btn-sm {
            color: #ffffff !important;
        }
        
        .btn-block {
            color: #ffffff !important;
        }
        
        /* Category tags special styling */
        .category-tag {
            color: #ffffff !important;
            text-decoration: none;
            padding: 5px 10px;
            border: 1px solid #ffffff;
            border-radius: 20px;
            margin: 2px;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .category-tag:hover {
            background-color: #ffffff;
            color: #333 !important;
            text-decoration: none;
        }
        
        /* Project title links */
        .cg-text h5 a {
            color: #ffffff !important;
            text-decoration: none;
        }
        
        .cg-text h5 a:hover {
            color: #f0f0f0 !important;
            text-decoration: underline;
        }
        
        /* Featured project links */
        .ti-text h6 a {
            color: #ffffff !important;
            text-decoration: none;
        }
        
        .ti-text h6 a:hover {
            color: #f0f0f0 !important;
            text-decoration: underline;
        }
        
        /* Footer quick links */
        .ec-text h6 a {
            color: #ffffff !important;
            text-decoration: none;
        }
        
        .ec-text h6 a:hover {
            color: #f0f0f0 !important;
            text-decoration: underline;
        }
        
        /* Quick links in sidebar */
        .link-list a {
            color: #ffffff !important;
            text-decoration: none;
        }
        
        .link-list a:hover {
            color: #f0f0f0 !important;
            text-decoration: underline;
        }
        
        /* Featured Projects Enhanced Styles */
        .featured-project-item {
            background: #2a2a2a;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            border: 1px solid #444;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .featured-project-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.5);
            border-color: #c20000;
        }
        
        .project-image-container {
            position: relative;
            height: 120px;
            overflow: hidden;
        }
        
        .featured-project-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .featured-project-item:hover .featured-project-image {
            transform: scale(1.05);
        }
        
        .project-category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(194, 0, 0, 0.9);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .project-info {
            padding: 15px;
            background: #2a2a2a;
        }
        
        .project-title {
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .project-title a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .project-title a:hover {
            color: #c20000;
        }
        
        .project-description {
            color: #cccccc;
            font-size: 12px;
            line-height: 1.4;
            margin-bottom: 12px;
        }
        
        .project-meta {
            margin-bottom: 12px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
            font-size: 11px;
            color: #aaaaaa;
        }
        
        .meta-item i {
            color: #c20000;
            width: 12px;
        }
        
        .funding-info {
            background: #333333;
            padding: 8px 12px;
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 12px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #444;
        }
        
        .funding-info i {
            color: #28a745;
        }
        
        .project-actions {
            text-align: center;
        }
        
        .project-actions .btn {
            font-size: 11px;
            padding: 6px 12px;
            background: #c20000;
            border: 1px solid #c20000;
            color: #ffffff;
        }
        
        .project-actions .btn:hover {
            background: #a00000;
            border-color: #a00000;
            color: #ffffff;
        }
        
        /* Platform Stats Section - White Text */
        .project-stats-sidebar {
            background: #2a2a2a;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #c20000;
        }
        
        .project-stats-sidebar .section-title h5 {
            color: #ffffff !important;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }
        
        .stat-box {
            background: #333333;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #444;
            transition: all 0.3s ease;
        }
        
        .stat-box:hover {
            border-color: #c20000;
            transform: translateY(-2px);
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #ffffff !important;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 12px;
            color: #cccccc !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Project Cards - White Text for Better Visibility */
        .project-card {
            background: #2a2a2a;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            border: 1px solid #444;
            transition: all 0.3s ease;
        }
        
        .project-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.5);
            border-color: #c20000;
        }
        
        .cg-text {
            padding: 20px;
            background: #2a2a2a;
        }
        
        .cg-text h5 a {
            color: #ffffff !important;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .cg-text h5 a:hover {
            color: #c20000 !important;
        }
        
        .project-meta {
            list-style: none;
            padding: 0;
            margin: 10px 0;
        }
        
        .project-meta li {
            color: #ffffff !important;
            font-size: 13px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .project-meta li span {
            color: #c20000 !important;
            font-weight: 600;
        }
        
        .project-meta li i {
            color: #c20000;
            width: 14px;
        }
        
        .project-description {
            color: #ffffff !important;
            font-size: 14px;
            line-height: 1.5;
            margin: 15px 0;
        }
        
        .project-stats {
            margin: 15px 0;
        }
        
        .stat-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: #ffffff !important;
            font-size: 13px;
        }
        
        .stat-item i {
            color: #c20000;
            width: 14px;
        }
        
        .stat-item span {
            color: #ffffff !important;
        }
        
        .project-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .project-actions .btn {
            font-size: 12px;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .project-actions .btn-danger {
            background: #c20000;
            border: 1px solid #c20000;
            color: #ffffff !important;
        }
        
        .project-actions .btn-danger:hover {
            background: #a00000;
            border-color: #a00000;
            color: #ffffff !important;
        }
        
        .project-actions .btn-secondary {
            background: #666666;
            border: 1px solid #666666;
            color: #ffffff !important;
        }
        
        .project-actions .btn-secondary:hover {
            background: #555555;
            border-color: #555555;
            color: #ffffff !important;
        }
        
        .project-actions .btn-success {
            background: #28a745;
            border: 1px solid #28a745;
            color: #ffffff !important;
        }
        
        .project-actions .btn-success:hover {
            background: #218838;
            border-color: #218838;
            color: #ffffff !important;
        }
        
        /* Status Badge Styling */
        .status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        
        .status-badge .badge {
            font-size: 10px;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #28a745 !important;
            color: #ffffff !important;
        }
        
        .badge-primary {
            background: #007bff !important;
            color: #ffffff !important;
        }
        
        .badge-secondary {
            background: #6c757d !important;
            color: #ffffff !important;
        }
    </style>
</head>

<body>
    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg spad" data-setbg="{{ asset('cover.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb-text">
                        <h3>All Student Projects</h3>
                        <div class="bt-option">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <span>Browse Projects</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Projects Section Begin -->
    <section class="categories-grid-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <!-- Search and Filter Section -->
                    <div class="search-filter-section mb-4">
                    <div class="row">
                            <div class="col-md-6">
                                <div class="search-box">
                                    <input type="text" id="search-projects" placeholder="Search projects..." class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select id="category-filter" class="form-control">
                                    <option value="">All Categories</option>
                                    <option value="AI/ML">AI/ML</option>
                                    <option value="Blockchain">Blockchain</option>
                                    <option value="FinTech">FinTech</option>
                                    <option value="EdTech">EdTech</option>
                                    <option value="HealthTech">HealthTech</option>
                                    <option value="GreenTech">GreenTech</option>
                                    <option value="Web3">Web3</option>
                                    <option value="IoT">IoT</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select id="stage-filter" class="form-control">
                                    <option value="">All Stages</option>
                                    <option value="idea">Idea</option>
                                    <option value="prototype">Prototype</option>
                                    <option value="mvp">MVP</option>
                                    <option value="beta">Beta</option>
                                    <option value="production">Production</option>
                                </select>
                            </div>
                        </div>
                                </div>

                    <!-- Projects Grid -->
                    <div class="row" id="projects-grid">
                        @forelse($projects as $project)
                        <div class="col-lg-6 project-item" 
                             data-category="{{ $project->category }}" 
                             data-stage="{{ is_array($project->development_stage) ? implode(', ', $project->development_stage) : $project->development_stage }}"
                             data-title="{{ strtolower($project->title) }}"
                             data-description="{{ strtolower($project->description) }}">
                            <div class="cg-item project-card">
                                <div class="cg-pic set-bg" data-setbg="{{ $project->cover_photo ? asset('storage/' . $project->cover_photo) : ($project->project_images ? asset('storage/' . $project->project_images) : asset('img/default-project.jpg')) }}">
                                    <div class="label">
                                        <span>{{ $project->category ?: 'Tech' }}</span>
                                </div>
                                    @if($project->status)
                                    <div class="status-badge">
                                        <span class="badge badge-{{ $project->status === 'active' ? 'success' : ($project->status === 'funded' ? 'primary' : 'secondary') }}">
                                            {{ ucfirst($project->status) }}
                                        </span>
                            </div>
                                    @endif
                                </div>
                                <div class="cg-text">
                                    <h5><a href="{{ route('student-projects.show', $project->id) }}">{{ $project->title }}</a></h5>
                                    <ul class="project-meta">
                                        <li>by <span>{{ $project->student->user->name ?? 'Student' }}</span></li>
                                        <li><i class="fa fa-clock-o"></i> {{ $project->created_at->diffForHumans() }}</li>
                                        <li><i class="fa fa-tag"></i> {{ is_array($project->development_stage) ? implode(', ', $project->development_stage) : ($project->development_stage ?: 'In Development') }}</li>
                                    </ul>
                                    <p class="project-description">
                                        {{ Str::limit($project->short_description ?: $project->description, 120) }}
                                    </p>
                                    
                                    <!-- Project Stats -->
                                    <div class="project-stats">
                                        @if($project->funding_amount_needed)
                                        <div class="stat-item">
                                            <i class="fa fa-dollar"></i>
                                            <span>Need: ${{ number_format($project->funding_amount_needed) }}</span>
                                </div>
                                        @endif
                                        @if($project->team_size)
                                        <div class="stat-item">
                                            <i class="fa fa-users"></i>
                                            <span>Team: {{ $project->team_size }}</span>
                            </div>
                                        @endif
                                        @if($project->timeline)
                                        <div class="stat-item">
                                            <i class="fa fa-calendar"></i>
                                            <span>{{ $project->timeline }}</span>
                        </div>
                                        @endif
                                </div>
                                    
                                    <!-- Project Actions -->
                                    <div class="project-actions mt-3">
                                        <a href="{{ route('student-projects.show', $project->id) }}" class="btn btn-danger btn-sm">
                                            <i class="fa fa-eye"></i> View Details
                                        </a>
                                        @if(Auth::check() && Auth::user()->id === ($project->student->user_id ?? null))
                                        <a href="{{ route('student-projects.edit', $project->id) }}" class="btn btn-secondary btn-sm">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        @endif
                                        @if(Auth::check() && Auth::user()->role === 'investor')
                                        <a href="{{ route('chat.index') }}?project={{ $project->id }}" class="btn btn-success btn-sm">
                                            <i class="fa fa-comments"></i> Contact
                                        </a>
                                        @endif
                                </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="no-projects text-center py-5">
                                <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>
                                <h4>No Projects Found</h4>
                                <p class="text-muted">There are currently no projects available. Be the first to create one!</p>
                                <a href="{{ route('student-projects.create') }}" class="btn btn-danger">
                                    <i class="fa fa-plus"></i> Create First Project
                                </a>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($projects->hasPages())
                    <div class="pagination-item">
                        {{ $projects->links() }}
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 col-md-7 p-0">
                    <div class="sidebar-option">
                        <!-- Create Project CTA -->
                        <div class="create-project-cta mb-4">
                            <div class="section-title">
                                <h5>Have an Idea?</h5>
                            </div>
                            <p>Showcase your innovative project to investors and mentors in the FutureTech Funders community.</p>
                            <a href="{{ route('student-projects.create') }}" class="btn btn-danger btn-block">
                                <i class="fa fa-plus"></i> Create New Project
                            </a>
                        </div>

                        <!-- Project Categories -->
                        <div class="project-categories mb-4">
                            <div class="section-title">
                                <h5>Project Categories</h5>
                            </div>
                            <div class="category-list">
                                @php
                                    $categories = $projects->pluck('category')->filter()->unique()->values();
                                @endphp
                                @foreach($categories as $category)
                                <a href="#" class="category-tag" data-category="{{ $category }}">
                                    <span>{{ $category }}</span>
                                    <small>({{ $projects->where('category', $category)->count() }})</small>
                                </a>
                                @endforeach
                            </div>
                                </div>

                        <!-- Featured Projects -->
                        <div class="featured-projects mb-4">
                            <div class="section-title">
                                <h5>Featured Projects</h5>
                            </div>
                            @foreach($projects->take(3) as $featuredProject)
                            <div class="featured-project-item mb-3">
                                <div class="project-image-container">
                                    <img src="{{ $featuredProject->cover_photo ? asset('storage/' . $featuredProject->cover_photo) : ($featuredProject->project_images ? asset('storage/' . $featuredProject->project_images) : asset('img/default-project.jpg')) }}" alt="{{ $featuredProject->title }}" class="featured-project-image">
                                    @if($featuredProject->category)
                                    <div class="project-category-badge">
                                        <span>{{ $featuredProject->category }}</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="project-info">
                                    <h6 class="project-title">
                                        <a href="{{ route('student-projects.show', $featuredProject->id) }}">{{ Str::limit($featuredProject->title, 40) }}</a>
                                    </h6>
                                    @if($featuredProject->short_description)
                                    <p class="project-description">{{ Str::limit($featuredProject->short_description, 80) }}</p>
                                    @endif
                                    <div class="project-meta">
                                        <div class="meta-item">
                                            <i class="fa fa-user"></i>
                                            <span>{{ $featuredProject->student->user->name ?? 'Student' }}</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fa fa-clock-o"></i>
                                            <span>{{ $featuredProject->created_at->diffForHumans() }}</span>
                                        </div>
                                        @if($featuredProject->development_stage)
                                        <div class="meta-item">
                                            <i class="fa fa-tag"></i>
                                            <span>{{ is_array($featuredProject->development_stage) ? implode(', ', $featuredProject->development_stage) : $featuredProject->development_stage }}</span>
                                        </div>
                                        @endif
                                    </div>
                                    @if($featuredProject->funding_amount_needed)
                                    <div class="funding-info">
                                        <i class="fa fa-dollar"></i>
                                        <span>Need: ${{ number_format($featuredProject->funding_amount_needed) }}</span>
                                    </div>
                                    @endif
                                    <div class="project-actions">
                                        <a href="{{ route('student-projects.show', $featuredProject->id) }}" class="btn btn-sm btn-danger">View Details</a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Project Statistics -->
                        <div class="project-stats-sidebar mb-4">
                            <div class="section-title">
                                <h5>Platform Stats</h5>
                            </div>
                            <div class="stats-grid">
                                <div class="stat-box">
                                    <div class="stat-number">{{ $projects->count() }}</div>
                                    <div class="stat-label">Total Projects</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-number">{{ $projects->where('status', 'active')->count() }}</div>
                                    <div class="stat-label">Active</div>
                                </div>
                                <div class="stat-box">
                                    <div class="stat-number">{{ $projects->where('status', 'funded')->count() }}</div>
                                    <div class="stat-label">Funded</div>
                                </div>
                            </div>
                                        </div>

                        <!-- Quick Links -->
                        <div class="quick-links mb-4">
                            <div class="section-title">
                                <h5>Quick Links</h5>
                            </div>
                            <ul class="link-list">
                                <li><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                                <li><a href="{{ route('chat.index') }}"><i class="fa fa-comments"></i> Messages</a></li>
                                <li><a href="{{ route('profile.show') }}"><i class="fa fa-user"></i> Profile</a></li>
                                <li><a href="#"><i class="fa fa-question-circle"></i> Help & Support</a></li>
                                    </ul>
                        </div>

                        <!-- Newsletter Signup -->
                        <div class="newsletter-signup">
                            <div class="section-title">
                                <h5>Stay Updated</h5>
                            </div>
                            <p>Get notified about new projects and funding opportunities.</p>
                            <form action="#" class="newsletter-form">
                                <input type="email" placeholder="Enter your email" class="form-control mb-2">
                                <button type="submit" class="btn btn-danger btn-block">
                                    <i class="fa fa-envelope"></i> Subscribe
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Projects Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="footer-about">
                        <p>FutureTech Funders connects innovative student entrepreneurs with mentors and investors to bring groundbreaking ideas to life.</p>
                        <div class="fa-social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-youtube-play"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="editor-choice">
                        <div class="section-title">
                            <h5>Quick Links</h5>
                        </div>
                        <div class="ec-item">
                            <div class="ec-text">
                                <h6><a href="{{ route('dashboard') }}">Dashboard</a></h6>
                            </div>
                        </div>
                        <div class="ec-item">
                            <div class="ec-text">
                                <h6><a href="{{ route('student-projects.index') }}">All Projects</a></h6>
                            </div>
                        </div>
                        <div class="ec-item">
                            <div class="ec-text">
                                <h6><a href="{{ route('chat.index') }}">Messages</a></h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="tags-cloud">
                        <div class="section-title">
                            <h5>Popular Categories</h5>
                        </div>
                        <div class="tag-list">
                            <a href="#"><span>AI/ML</span></a>
                            <a href="#"><span>Blockchain</span></a>
                            <a href="#"><span>FinTech</span></a>
                            <a href="#"><span>EdTech</span></a>
                            <a href="#"><span>HealthTech</span></a>
                            <a href="#"><span>GreenTech</span></a>
                            <a href="#"><span>Web3</span></a>
                            <a href="#"><span>IoT</span></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="copyright-area">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="ca-text">
                            <p>Copyright &copy; {{ date('Y') }} FutureTech Funders. All rights reserved.</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ca-links">
                            <a href="#">About</a>
                            <a href="#">Contact</a>
                            <a href="#">Support</a>
                            <a href="#">Privacy Policy</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/circle-progress.min.js') }}"></script>
    <script src="{{ asset('js/jquery.barfiller.js') }}"></script>
    <script src="{{ asset('js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    
    <!-- Projects Filtering Script -->
    <script>
        $(document).ready(function() {
            // Search functionality
            $('#search-projects').on('input', function() {
                filterProjects();
            });

            // Category filter
            $('#category-filter').on('change', function() {
                filterProjects();
            });

            // Stage filter
            $('#stage-filter').on('change', function() {
                filterProjects();
            });

            // Category tag clicks
            $('.category-tag').on('click', function(e) {
                e.preventDefault();
                const category = $(this).data('category');
                $('#category-filter').val(category);
                filterProjects();
            });

            function filterProjects() {
                const searchTerm = $('#search-projects').val().toLowerCase();
                const selectedCategory = $('#category-filter').val();
                const selectedStage = $('#stage-filter').val();

                $('.project-item').each(function() {
                    const $item = $(this);
                    const title = $item.data('title');
                    const description = $item.data('description');
                    const category = $item.data('category');
                    const stage = $item.data('stage');

                    let show = true;

                    // Search filter
                    if (searchTerm && !title.includes(searchTerm) && !description.includes(searchTerm)) {
                        show = false;
                    }

                    // Category filter
                    if (selectedCategory && category !== selectedCategory) {
                        show = false;
                    }

                    // Stage filter
                    if (selectedStage && stage !== selectedStage) {
                        show = false;
                    }

                    $item.toggle(show);
                });

                // Show/hide no results message
                const visibleProjects = $('.project-item:visible').length;
                if (visibleProjects === 0) {
                    if ($('.no-results').length === 0) {
                        $('#projects-grid').append(`
                            <div class="col-12 no-results text-center py-5">
                                <i class="fa fa-search fa-3x text-muted mb-3"></i>
                                <h4>No Projects Found</h4>
                                <p class="text-muted">Try adjusting your search criteria or filters.</p>
                            </div>
                        `);
                    }
                } else {
                    $('.no-results').remove();
                }
            }

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
</body>

</html>