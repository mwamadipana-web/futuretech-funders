<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Investor Profile - FutureTech Funders</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-bg: #000000;
            --secondary-bg: #1a1a1a;
            --card-bg: #2a2a2a;
            --accent-red: #dc2626;
            --accent-red-light: #ef4444;
            --accent-red-dark: #b91c1c;
            --text-primary: #ffffff;
            --text-secondary: #e0e0e0;
            --text-muted: #a0a0a0;
            --border-color: #404040;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-primary);
            line-height: 1.6;
        }

        .app-container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Header */
        .top-header {
            background: linear-gradient(90deg, var(--accent-red), var(--accent-red-light));
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .back-link {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }

        .back-link:hover {
            opacity: 0.8;
            color: white;
        }

        .header-title {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-top: 80px;
            padding: 2rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .profile-container {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid var(--border-color);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: var(--accent-red);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: 700;
            color: white;
        }

        .profile-info h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .profile-info .subtitle {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .profile-stats {
            display: flex;
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-red);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .profile-sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .section-card {
            background: var(--secondary-bg);
            border-radius: 8px;
            padding: 1.5rem;
            border: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .info-value {
            color: var(--text-primary);
            font-weight: 600;
        }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        .badge-info {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
        }

        .btn-edit {
            background: var(--accent-red);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            background: var(--accent-red-dark);
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-sections {
                grid-template-columns: 1fr;
            }
            
            .profile-stats {
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="app-container">
        <!-- Top Header -->
        <div class="top-header">
            <div class="header-left">
                <a href="{{ route('investor.dashboard') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
                <h1 class="header-title">Investor Profile</h1>
            </div>
            <div class="header-actions">
                <a href="#" class="btn-primary" onclick="editProfile()">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="profile-container">
                <!-- Profile Header -->
                <div class="profile-header">
                    <div class="profile-avatar">
                        {{ strtoupper(substr($user->name ?? 'I', 0, 1)) }}
                    </div>
                    <div class="profile-info">
                        <h1>{{ $user->name ?? 'Investor Name' }}</h1>
                        <div class="subtitle">{{ $user->email ?? 'investor@example.com' }}</div>
                        <div class="profile-stats">
                            <div class="stat-item">
                                <div class="stat-value">{{ $investor->investment_stage ?? 'N/A' }}</div>
                                <div class="stat-label">Investment Stage</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $investor->investment_range ?? 'N/A' }}</div>
                                <div class="stat-label">Investment Range</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-value">{{ $investor->years_experience ?? '0' }}</div>
                                <div class="stat-label">Years Experience</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Sections -->
                <div class="profile-sections">
                    <!-- Personal Information -->
                    <div class="section-card">
                        <h3 class="section-title">
                            <i class="fas fa-user"></i> Personal Information
                        </h3>
                        <div class="info-item">
                            <span class="info-label">Full Name</span>
                            <span class="info-value">{{ $user->name ?? 'Not provided' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $user->email ?? 'Not provided' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Phone</span>
                            <span class="info-value">{{ $investor->phone ?? 'Not provided' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Location</span>
                            <span class="info-value">{{ $investor->location ?? 'Not provided' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="badge badge-success">Active</span>
                        </div>
                    </div>

                    <!-- Investment Information -->
                    <div class="section-card">
                        <h3 class="section-title">
                            <i class="fas fa-briefcase"></i> Investment Information
                        </h3>
                        <div class="info-item">
                            <span class="info-label">Investment Stage</span>
                            <span class="info-value">{{ $investor->investment_stage ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Investment Range</span>
                            <span class="info-value">{{ $investor->investment_range ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Focus Areas</span>
                            <span class="info-value">
                                @if($investor && $investor->investment_focus)
                                    @php
                                        $focusAreas = is_array($investor->investment_focus) ? $investor->investment_focus : json_decode($investor->investment_focus, true);
                                    @endphp
                                    @if(is_array($focusAreas))
                                        {{ implode(', ', $focusAreas) }}
                                    @else
                                        {{ $focusAreas }}
                                    @endif
                                @else
                                    Not specified
                                @endif
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Years Experience</span>
                            <span class="info-value">{{ $investor->years_experience ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Company</span>
                            <span class="info-value">{{ $investor->company ?? 'Not specified' }}</span>
                        </div>
                    </div>

                    <!-- Professional Details -->
                    <div class="section-card">
                        <h3 class="section-title">
                            <i class="fas fa-building"></i> Professional Details
                        </h3>
                        <div class="info-item">
                            <span class="info-label">Company</span>
                            <span class="info-value">{{ $investor->company ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Position</span>
                            <span class="info-value">{{ $investor->position ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Industry</span>
                            <span class="info-value">{{ $investor->industry ?? 'Not specified' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">LinkedIn</span>
                            <span class="info-value">
                                @if($investor && $investor->linkedin)
                                    <a href="{{ $investor->linkedin }}" target="_blank" style="color: var(--accent-red);">View Profile</a>
                                @else
                                    Not provided
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="section-card">
                        <h3 class="section-title">
                            <i class="fas fa-cog"></i> Account Information
                        </h3>
                        <div class="info-item">
                            <span class="info-label">Member Since</span>
                            <span class="info-value">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'Unknown' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Last Updated</span>
                            <span class="info-value">{{ $user->updated_at ? $user->updated_at->format('M d, Y') : 'Unknown' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email Verified</span>
                            <span class="badge {{ $user->email_verified_at ? 'badge-success' : 'badge-warning' }}">
                                {{ $user->email_verified_at ? 'Verified' : 'Pending' }}
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Profile Complete</span>
                            <span class="badge badge-info">85%</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="margin-top: 2rem; text-align: center;">
                    <button class="btn-edit" onclick="editProfile()">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function editProfile() {
            alert('Profile editing feature coming soon!');
        }
    </script>
</body>

</html>


