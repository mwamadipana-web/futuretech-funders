<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="FutureTech Funders - Edit Student Project">
    <meta name="keywords" content="FutureTech, Funders, Student Projects, Innovation, Edit">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FutureTech Funders | Edit Project</title>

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
        
        /* Footer quick links */
        .ec-text h6 a {
            color: #ffffff !important;
            text-decoration: none;
        }
        
        .ec-text h6 a:hover {
            color: #f0f0f0 !important;
            text-decoration: underline;
        }
        
        /* Enhanced File Upload Styling */
        .file-upload-section {
            margin-bottom: 30px;
        }
        
        .file-upload-item {
            background: #2a2a2a;
            border: 2px dashed #444;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .file-upload-item:hover {
            border-color: #c20000;
            background: #333;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(194, 0, 0, 0.15);
        }
        
        .file-upload-item label {
            display: flex;
            align-items: center;
            gap: 20px;
            cursor: pointer;
            margin: 0;
        }
        
        .upload-icon {
            background: linear-gradient(135deg, #c20000, #a00000);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .upload-icon i {
            font-size: 24px;
            color: white;
        }
        
        .upload-text {
            flex: 1;
        }
        
        .upload-text h6 {
            color: #ffffff;
            margin-bottom: 8px;
            font-size: 18px;
            font-weight: 600;
        }
        
        .upload-text p {
            color: #cccccc;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .file-info {
            color: #888;
            font-size: 12px;
            font-style: italic;
        }
        
        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        /* Enhanced Tags Input Styling */
        .tags-input-container {
            margin-bottom: 30px;
        }
        
        .tags-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #444;
            border-radius: 10px;
            background: #2a2a2a;
            color: #ffffff;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .tags-input:focus {
            outline: none;
            border-color: #c20000;
            background: #333;
            box-shadow: 0 0 0 3px rgba(194, 0, 0, 0.1);
        }
        
        .tags-input::placeholder {
            color: #888;
        }
        
        .tags-suggestions {
            margin-top: 10px;
            padding: 10px 15px;
            background: #333;
            border-radius: 8px;
            border-left: 3px solid #c20000;
        }
        
        .tags-suggestions small {
            color: #aaaaaa;
            font-size: 13px;
        }
        
        /* File Upload Animation */
        .file-upload-item.dragover {
            border-color: #c20000;
            background: #333;
            transform: scale(1.02);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .file-upload-item label {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .upload-icon {
                width: 50px;
                height: 50px;
            }
            
            .upload-icon i {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    
    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg spad" data-setbg="{{ asset('cover.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb-text">
                        <h3>Edit Project</h3>
                        <div class="bt-option">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <a href="{{ route('projects.index') }}">My Projects</a>
                            <span>Edit Project</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Project Edit Section Begin -->
    <section class="contact-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-text">
                        <div class="contact-title">
                            <h3>Edit Your Project</h3>
                            <p>Update your project details to keep them current and attractive to investors and mentors in the FutureTech Funders community.</p>
                        </div>
                        
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        <div class="contact-form">
                            <div class="dt-leave-comment">
                                <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Basic Information -->
                                    <div class="section-title mb-4">
                                        <h4>Basic Information</h4>
                                    </div>
                                    
                                    <div class="input-list">
                                        <input type="text" name="title" placeholder="Project Title *" value="{{ old('title', $project->title) }}" required>
                                        <input type="text" name="short_description" placeholder="Short Description (Max 200 characters)" value="{{ old('short_description', $project->short_description) }}" maxlength="200">
                                        <input type="text" name="category" placeholder="Category (e.g., AI, Web3, FinTech)" value="{{ old('category', $project->category) }}">
                                    </div>
                                    
                                    <textarea name="description" placeholder="Detailed Project Description *" required>{{ old('description', $project->description) }}</textarea>
                                    
                                    <!-- Problem & Solution -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>Problem & Solution</h4>
                                    </div>
                                    
                                    <textarea name="problem_statement" placeholder="What problem does your project solve? *" required>{{ old('problem_statement', $project->problem_statement) }}</textarea>
                                    <textarea name="solution_overview" placeholder="How does your project solve this problem? *" required>{{ old('solution_overview', $project->solution_overview) }}</textarea>
                                    
                                    <!-- Technical Details -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>Technical Details</h4>
                                    </div>
                                    
                                    <div class="input-list">
                                        <input type="text" name="technology_stack" placeholder="Technology Stack (e.g., React, Laravel, Python)" value="{{ old('technology_stack', is_array($project->technology_stack) ? implode(', ', $project->technology_stack) : $project->technology_stack) }}">
                                        <input type="text" name="development_stage" placeholder="Development Stage (e.g., Prototype, MVP, Beta)" value="{{ old('development_stage', is_array($project->development_stage) ? implode(', ', $project->development_stage) : $project->development_stage) }}">
                                        <input type="text" name="team_size" placeholder="Team Size" value="{{ old('team_size', $project->team_size) }}">
                                    </div>
                                    
                                    <!-- Business & Market -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>Business & Market</h4>
                                    </div>
                                    
                                    <div class="input-list">
                                        <input type="text" name="target_market" placeholder="Target Market" value="{{ old('target_market', $project->target_market) }}">
                                        <input type="text" name="business_model" placeholder="Business Model" value="{{ old('business_model', $project->business_model) }}">
                                        <input type="text" name="competitive_advantage" placeholder="Competitive Advantage" value="{{ old('competitive_advantage', $project->competitive_advantage) }}">
                                    </div>
                                    
                                    <!-- Funding Information -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>Funding Information</h4>
                                    </div>
                                    
                                    <div class="input-list">
                                        <input type="number" name="funding_amount_needed" placeholder="Funding Amount Needed ($)" value="{{ old('funding_amount_needed', $project->funding_amount_needed) }}" step="0.01" min="0">
                                        <input type="text" name="funding_stage" placeholder="Funding Stage (e.g., Seed, Series A)" value="{{ old('funding_stage', is_array($project->funding_stage) ? implode(', ', $project->funding_stage) : $project->funding_stage) }}">
                                        <input type="text" name="equity_offered" placeholder="Equity Offered (%)" value="{{ old('equity_offered', $project->equity_offered) }}">
                                    </div>
                                    
                                    <!-- Timeline & Milestones -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>Timeline & Milestones</h4>
                                    </div>
                                    
                                    <div class="input-list">
                                        <input type="text" name="timeline" placeholder="Project Timeline (e.g., 6 months)" value="{{ old('timeline', $project->timeline) }}">
                                        <input type="text" name="milestones" placeholder="Key Milestones (comma separated)" value="{{ old('milestones', is_array($project->milestones) ? implode(', ', $project->milestones) : $project->milestones) }}">
                                    </div>
                                    
                                    <!-- Links & Media -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>Links & Media</h4>
                                    </div>
                                    
                                    <div class="input-list">
                                        <input type="url" name="live_url" placeholder="Live Demo URL" value="{{ old('live_url', $project->live_url) }}">
                                        <input type="url" name="source_code_url" placeholder="Source Code URL (GitHub, etc.)" value="{{ old('source_code_url', $project->source_code_url) }}">
                                        <input type="url" name="demo_video_url" placeholder="Demo Video URL (YouTube, etc.)" value="{{ old('demo_video_url', $project->demo_video_url) }}">
                                    </div>
                                    
                                    <!-- File Uploads -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>📁 Project Files</h4>
                                        <p class="text-muted mb-3">Update project materials (leave empty to keep existing files)</p>
                                    </div>
                                    
                                    <div class="file-upload-section">
                                        <div class="file-upload-item">
                                            <label for="project-images">
                                                <div class="upload-icon">
                                                    <i class="fa fa-images"></i>
                                                </div>
                                                <div class="upload-text">
                                                    <h6>Project Images</h6>
                                                    <p>Upload multiple images (JPG, PNG, GIF)</p>
                                                    <span class="file-info">Drag & drop or click to browse</span>
                                                </div>
                                            </label>
                                            <input type="file" id="project-images" name="project_images[]" accept="image/*" multiple class="file-input">
                                        </div>
                                        
                                        <div class="file-upload-item">
                                            <label for="presentation-file">
                                                <div class="upload-icon">
                                                    <i class="fa fa-file-powerpoint-o"></i>
                                                </div>
                                                <div class="upload-text">
                                                    <h6>Presentation</h6>
                                                    <p>Upload presentation (PDF, PPT, PPTX)</p>
                                                    <span class="file-info">Max 10MB</span>
                                                </div>
                                            </label>
                                            <input type="file" id="presentation-file" name="presentation_file" accept=".pdf,.ppt,.pptx" class="file-input">
                                        </div>
                                        
                                        <div class="file-upload-item">
                                            <label for="business-plan">
                                                <div class="upload-icon">
                                                    <i class="fa fa-file-text-o"></i>
                                                </div>
                                                <div class="upload-text">
                                                    <h6>Business Plan</h6>
                                                    <p>Upload business plan (PDF, DOC, DOCX)</p>
                                                    <span class="file-info">Max 10MB</span>
                                                </div>
                                            </label>
                                            <input type="file" id="business-plan" name="business_plan" accept=".pdf,.doc,.docx" class="file-input">
                                        </div>
                                    </div>
                                    
                                    <!-- Tags -->
                                    <div class="section-title mb-4 mt-5">
                                        <h4>🏷️ Tags & Categories</h4>
                                        <p class="text-muted mb-3">Help others discover your project with relevant tags</p>
                                    </div>
                                    
                                    <div class="tags-input-container">
                                        <input type="text" name="tags" id="tags-input" placeholder="Enter tags separated by commas (e.g., AI, Blockchain, Education, Innovation)" value="{{ old('tags', is_array($project->tags) ? implode(', ', $project->tags) : $project->tags) }}" class="tags-input">
                                        <div class="tags-suggestions">
                                            <small class="text-muted">Popular tags: AI, Blockchain, IoT, Healthcare, Education, Fintech, Sustainability</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-danger mr-3">Update Project</button>
                                        <a href="{{ route('projects.show', $project->id) }}" class="btn btn-secondary">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Tips Section -->
                        <div class="mt-5">
                            <div class="section-title">
                                <h4>💡 Project Update Tips</h4>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Keep It Current</h6>
                                    <ul class="text-muted">
                                        <li>• Update progress regularly</li>
                                        <li>• Add new achievements</li>
                                        <li>• Include latest developments</li>
                                        <li>• Refresh media content</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Engage Investors</h6>
                                    <ul class="text-muted">
                                        <li>• Highlight recent milestones</li>
                                        <li>• Update funding needs</li>
                                        <li>• Show market traction</li>
                                        <li>• Demonstrate growth</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Project Edit Section End -->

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
                                <h6><a href="{{ route('projects.index') }}">My Projects</a></h6>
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
    
    <!-- Form Validation Script -->
    <script>
        $(document).ready(function() {
            // Form validation
            $('form').on('submit', function(e) {
                let isValid = true;
                
                // Check required fields
                $('input[required], textarea[required]').each(function() {
                    if (!$(this).val().trim()) {
                        $(this).addClass('is-invalid');
                        isValid = false;
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                }
            });
            
            // Remove validation styling on input
            $('input, textarea').on('input', function() {
                $(this).removeClass('is-invalid');
            });
            
            // Add custom red styling for form elements
            $('input, textarea').on('focus', function() {
                $(this).css('border-color', '#c20000');
            }).on('blur', function() {
                $(this).css('border-color', '#ddd');
            });
        });
    </script>
</body>

</html>