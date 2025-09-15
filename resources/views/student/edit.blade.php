<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - {{ $student->first_name }} {{ $student->last_name }}</title>
    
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

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #e0e0e0;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            border-radius: 10px;
            color: #ffffff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #dc2626;
            background: #2f2f2f;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .form-control::placeholder {
            color: #666;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .profile-picture-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-picture {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #dc2626;
            margin-bottom: 25px;
        }

        .profile-picture-placeholder {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: #2a2a2a;
            border: 4px solid #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.2rem;
            color: #dc2626;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
        }

        .file-input {
            display: none;
        }

        .file-input-label {
            display: inline-block;
            padding: 12px 24px;
            background: #dc2626;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            font-weight: 500;
        }

        .file-input-label:hover {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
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
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .tag:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .tag-remove {
            cursor: pointer;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .tag-remove:hover {
            opacity: 1;
        }

        .add-tag-input {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .add-tag-input input {
            flex: 1;
            padding: 10px 14px;
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
            color: #ffffff;
            font-size: 0.95rem;
        }

        .add-tag-btn {
            padding: 10px 18px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .add-tag-btn:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .textarea {
            min-height: 100px;
            resize: vertical;
        }

        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 60px;
        }

        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: #dc2626;
            color: white;
        }

        .btn-primary:hover {
            background: #b91c1c;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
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

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #dc2626, transparent);
            margin: 40px 0;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .profile-picture-section .card {
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        .interests-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .interest-card {
            background: #2a2a2a;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .interest-card:hover {
            border-color: #dc2626;
            transform: translateY(-2px);
        }

        .interest-card.selected {
            border-color: #dc2626;
            background: rgba(220, 38, 38, 0.1);
        }

        .interest-card i {
            font-size: 1.5rem;
            color: #dc2626;
            margin-bottom: 8px;
        }

        .interest-card span {
            font-size: 0.9rem;
            color: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Profile</h1>
            <p>Update your information and showcase your skills</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Profile Picture Section -->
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
                    
                    <div class="file-input-wrapper">
                        <input type="file" id="profile_picture" name="profile_picture" 
                               class="file-input" accept="image/*">
                        <label for="profile_picture" class="file-input-label">
                            <i class="fas fa-camera"></i> Change Photo
                        </label>
                    </div>
                </div>
            </div>

            <div class="profile-grid">
                <!-- Basic Information -->
                <div class="card">
                    <h3 class="card-title">
                        <i class="fas fa-user"></i>
                        Basic Information
                    </h3>
                    
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" 
                               class="form-control" value="{{ old('first_name', $student->first_name) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" 
                               class="form-control" value="{{ old('last_name', $student->last_name) }}" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="date_of_birth">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" 
                                   class="form-control" value="{{ old('date_of_birth', $student->date_of_birth) }}">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" class="form-control">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $student->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Education Information -->
                <div class="card">
                    <h3 class="card-title">
                        <i class="fas fa-graduation-cap"></i>
                        Education
                    </h3>
                    
                    <div class="form-group">
                        <label for="education_level">Education Level</label>
                        <select id="education_level" name="education_level" class="form-control" required>
                            <option value="">Select Education Level</option>
                            <option value="High School" {{ old('education_level', $student->education_level) == 'High School' ? 'selected' : '' }}>High School</option>
                            <option value="Bachelor's Degree" {{ old('education_level', $student->education_level) == 'Bachelor\'s Degree' ? 'selected' : '' }}>Bachelor's Degree</option>
                            <option value="Master's Degree" {{ old('education_level', $student->education_level) == 'Master\'s Degree' ? 'selected' : '' }}>Master's Degree</option>
                            <option value="PhD" {{ old('education_level', $student->education_level) == 'PhD' ? 'selected' : '' }}>PhD</option>
                            <option value="Other" {{ old('education_level', $student->education_level) == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="field_of_study">Field of Study</label>
                        <input type="text" id="field_of_study" name="field_of_study" 
                               class="form-control" value="{{ old('field_of_study', $student->field_of_study) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="university">University</label>
                        <input type="text" id="university" name="university" 
                               class="form-control" value="{{ old('university', $student->university) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="graduation_year">Graduation Year</label>
                        <input type="number" id="graduation_year" name="graduation_year" 
                               class="form-control" value="{{ old('graduation_year', $student->graduation_year) }}" 
                               min="1900" max="2100" required>
                    </div>
                </div>
            </div>

            <!-- Bio Section -->
            <div class="card full-width">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    About Me
                </h3>
                
                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" class="form-control textarea" 
                              placeholder="Tell us about yourself, your interests, and goals...">{{ old('bio', $student->bio) }}</textarea>
                </div>
            </div>

            <div class="profile-grid">
                <!-- Skills Section -->
                <div class="card">
                    <h3 class="card-title">
                        <i class="fas fa-code"></i>
                        Skills
                    </h3>
                    
                    <div class="add-tag-input">
                        <input type="text" id="skill_input" placeholder="Add a skill">
                        <button type="button" class="add-tag-btn" onclick="addSkill()">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </div>
                    
                    <div class="tags-container" id="skills_container">
                        @if($student->skills)
                            @foreach($student->skills as $skill)
                                <div class="tag">
                                    <span>{{ $skill }}</span>
                                    <i class="fas fa-times tag-remove" onclick="removeSkill(this)"></i>
                                    <input type="hidden" name="skills[]" value="{{ $skill }}">
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Interests Section -->
                <div class="card">
                    <h3 class="card-title">
                        <i class="fas fa-heart"></i>
                        Interests
                    </h3>
                    
                    <div class="add-tag-input">
                        <input type="text" id="interest_input" placeholder="Add an interest">
                        <button type="button" class="add-tag-btn" onclick="addInterest()">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </div>
                    
                    <div class="tags-container" id="interests_container">
                        @if($student->interests)
                            @foreach($student->interests as $interest)
                                <div class="tag">
                                    <span>{{ $interest }}</span>
                                    <i class="fas fa-times tag-remove" onclick="removeInterest(this)"></i>
                                    <input type="hidden" name="interests[]" value="{{ $interest }}">
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- Social Links Section -->
            <div class="card full-width">
                <h3 class="card-title">
                    <i class="fas fa-link"></i>
                    Social Links
                </h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="linkedin_profile">LinkedIn Profile</label>
                        <input type="url" id="linkedin_profile" name="linkedin_profile" 
                               class="form-control" value="{{ old('linkedin_profile', $student->linkedin_profile) }}" 
                               placeholder="https://linkedin.com/in/yourprofile">
                    </div>
                    <div class="form-group">
                        <label for="github_profile">GitHub Profile</label>
                        <input type="url" id="github_profile" name="github_profile" 
                               class="form-control" value="{{ old('github_profile', $student->github_profile) }}" 
                               placeholder="https://github.com/yourusername">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="website">Personal Website</label>
                    <input type="url" id="website" name="website" 
                           class="form-control" value="{{ old('website', $student->website) }}" 
                           placeholder="https://yourwebsite.com">
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    <script>
        // Skills functionality
        function addSkill() {
            const input = document.getElementById('skill_input');
            const skill = input.value.trim();
            
            if (skill) {
                const container = document.getElementById('skills_container');
                const skillTag = document.createElement('div');
                skillTag.className = 'tag';
                skillTag.innerHTML = `
                    <span>${skill}</span>
                    <i class="fas fa-times tag-remove" onclick="removeSkill(this)"></i>
                    <input type="hidden" name="skills[]" value="${skill}">
                `;
                container.appendChild(skillTag);
                input.value = '';
            }
        }
        
        function removeSkill(element) {
            element.parentElement.remove();
        }
        
        // Interests functionality
        function addInterest() {
            const input = document.getElementById('interest_input');
            const interest = input.value.trim();
            
            if (interest) {
                const container = document.getElementById('interests_container');
                const interestTag = document.createElement('div');
                interestTag.className = 'tag';
                interestTag.innerHTML = `
                    <span>${interest}</span>
                    <i class="fas fa-times tag-remove" onclick="removeInterest(this)"></i>
                    <input type="hidden" name="interests[]" value="${interest}">
                `;
                container.appendChild(interestTag);
                input.value = '';
            }
        }
        
        function removeInterest(element) {
            element.parentElement.remove();
        }
        
        // Enter key functionality
        document.getElementById('skill_input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addSkill();
            }
        });
        
        document.getElementById('interest_input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addInterest();
            }
        });

        // Profile picture preview
        document.getElementById('profile_picture').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const existingImg = document.querySelector('.profile-picture');
                    const existingPlaceholder = document.querySelector('.profile-picture-placeholder');
                    
                    if (existingImg) {
                        existingImg.src = e.target.result;
                    } else if (existingPlaceholder) {
                        existingPlaceholder.innerHTML = `<img src="${e.target.result}" alt="Profile Picture" class="profile-picture" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>