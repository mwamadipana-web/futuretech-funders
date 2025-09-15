<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $student->first_name }} {{ $student->last_name }} | Student Profile | FutureTech Funders</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #000000;
            color: #ffffff;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 60px;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: #a0a0a0;
            font-size: 1.1rem;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 60px;
        }

        .card {
            background: #1a1a1a;
            border-radius: 16px;
            padding: 40px;
            border: 1px solid #2a2a2a;
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }

        .card:hover {
            transform: translateY(-2px);
            border-color: #dc2626;
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.1);
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-title i {
            color: #dc2626;
            font-size: 1.2rem;
        }

        .profile-picture-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-picture {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #dc2626;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.3);
        }

        .profile-picture-placeholder {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: #2a2a2a;
            border: 4px solid #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 3rem;
            color: #dc2626;
        }

        .student-name {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #ffffff;
        }

        .student-title {
            font-size: 1.1rem;
            color: #dc2626;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .student-university {
            font-size: 1rem;
            color: #a0a0a0;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .student-university i {
            color: #dc2626;
        }

        .student-stats {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .stat-badge {
            background: #dc2626;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .stat-badge i {
            font-size: 1rem;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #dc2626;
            color: white;
        }

        .btn-primary:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-secondary {
            background: #2a2a2a;
            color: #e0e0e0;
            border: 1px solid #3a3a3a;
        }

        .btn-secondary:hover {
            background: #3a3a3a;
            color: white;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #2a2a2a;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            background: #dc2626;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: white;
        }

        .info-content h4 {
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .info-content p {
            font-size: 0.9rem;
            color: #a0a0a0;
            margin: 0;
        }

        .info-content a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 500;
        }

        .info-content a:hover {
            text-decoration: underline;
        }

        .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .tag {
            background: #dc2626;
            color: white;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .tag:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .bio-content {
            color: #e0e0e0;
            line-height: 1.7;
            font-size: 1rem;
        }

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #dc2626, transparent);
            margin: 40px 0;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .education-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .education-item {
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .education-item:hover {
            border-color: #dc2626;
            transform: translateY(-2px);
        }

        .education-label {
            font-size: 0.8rem;
            color: #a0a0a0;
            text-transform: uppercase;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .education-value {
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
        }

        .social-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .social-link {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #dc2626;
            color: white;
            padding: 10px 16px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .social-link:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .social-link i {
            font-size: 1rem;
        }

        .empty-state {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }

        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
            
            .student-stats {
                justify-content: center;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .education-grid {
                grid-template-columns: 1fr;
            }
            
            .social-links {
                justify-content: center;
            }
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border-color: #22c55e;
            color: #22c55e;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: #ef4444;
            color: #ef4444;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Student Profile</h1>
            <p>Discover {{ $student->first_name }}'s skills, education, and interests</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Profile Picture and Basic Info -->
        <div class="card full-width">
            <div class="profile-picture-section">
                @if($student->profile_picture)
                    <img src="{{ asset('storage/' . $student->profile_picture) }}" 
                         alt="Profile Picture" class="profile-picture">
                @else
                    <div class="profile-picture-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                @endif
                
                <h2 class="student-name">{{ $student->first_name }} {{ $student->last_name }}</h2>
                <p class="student-title">{{ $student->education_level }} • {{ $student->field_of_study }}</p>
                <p class="student-university">
                    <i class="fas fa-graduation-cap"></i>
                    {{ $student->university }}
                </p>
                
                <div class="student-stats">
                    <div class="stat-badge">
                        <i class="fas fa-code"></i>
                        {{ $student->skills ? count($student->skills) : 0 }} Skills
                    </div>
                    <div class="stat-badge">
                        <i class="fas fa-heart"></i>
                        {{ $student->interests ? count($student->interests) : 0 }} Interests
                    </div>
                    <div class="stat-badge">
                        <i class="fas fa-calendar"></i>
                        Graduation {{ $student->graduation_year }}
                    </div>
                </div>

                @auth
                    @if(auth()->user()->id === $student->user_id)
                        <div class="action-buttons">
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Edit Profile
                            </a>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>

        <div class="profile-grid">
            <!-- Education Information -->
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-graduation-cap"></i>
                    Education
                </h3>
                
                <div class="education-grid">
                    <div class="education-item">
                        <div class="education-label">Education Level</div>
                        <div class="education-value">{{ $student->education_level }}</div>
                    </div>
                    <div class="education-item">
                        <div class="education-label">Field of Study</div>
                        <div class="education-value">{{ $student->field_of_study }}</div>
                    </div>
                    <div class="education-item">
                        <div class="education-label">University</div>
                        <div class="education-value">{{ $student->university }}</div>
                    </div>
                    <div class="education-item">
                        <div class="education-label">Graduation Year</div>
                        <div class="education-value">{{ $student->graduation_year }}</div>
                    </div>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-user"></i>
                    Personal Info
                </h3>
                
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>{{ $student->user->email }}</p>
                    </div>
                </div>
                
                @if($student->date_of_birth)
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-birthday-cake"></i>
                    </div>
                    <div class="info-content">
                        <h4>Date of Birth</h4>
                        <p>{{ \Carbon\Carbon::parse($student->date_of_birth)->format('F j, Y') }}</p>
                    </div>
                </div>
                @endif
                
                @if($student->gender)
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <div class="info-content">
                        <h4>Gender</h4>
                        <p>{{ $student->gender }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Bio Section -->
        @if($student->bio)
        <div class="card full-width">
            <h3 class="card-title">
                <i class="fas fa-edit"></i>
                About Me
            </h3>
            
            <div class="bio-content">
                {{ $student->bio }}
            </div>
        </div>
        @endif

        <div class="profile-grid">
            <!-- Skills Section -->
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-code"></i>
                    Skills
                </h3>
                
                @if($student->skills && count($student->skills) > 0)
                    <div class="tags-container">
                        @foreach($student->skills as $skill)
                            <div class="tag">{{ $skill }}</div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">No skills added yet</div>
                @endif
            </div>

            <!-- Interests Section -->
            <div class="card">
                <h3 class="card-title">
                    <i class="fas fa-heart"></i>
                    Interests
                </h3>
                
                @if($student->interests && count($student->interests) > 0)
                    <div class="tags-container">
                        @foreach($student->interests as $interest)
                            <div class="tag">{{ $interest }}</div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">No interests added yet</div>
                @endif
            </div>
        </div>

        <!-- Social Links Section -->
        @if($student->linkedin_profile || $student->github_profile || $student->website)
        <div class="card full-width">
            <h3 class="card-title">
                <i class="fas fa-link"></i>
                Social Links
            </h3>
            
            <div class="social-links">
                @if($student->linkedin_profile)
                    <a href="{{ $student->linkedin_profile }}" target="_blank" class="social-link">
                        <i class="fab fa-linkedin"></i>
                        <span>LinkedIn</span>
                    </a>
                @endif
                @if($student->github_profile)
                    <a href="{{ $student->github_profile }}" target="_blank" class="social-link">
                        <i class="fab fa-github"></i>
                        <span>GitHub</span>
                    </a>
                @endif
                @if($student->website)
                    <a href="{{ $student->website }}" target="_blank" class="social-link">
                        <i class="fas fa-globe"></i>
                        <span>Website</span>
                    </a>
                @endif
            </div>
        </div>
        @endif
    </div>
</body>
</html>