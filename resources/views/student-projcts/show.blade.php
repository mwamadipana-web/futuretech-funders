<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="FutureTech Funders - {{ $project->title }}">
    <meta name="keywords" content="FutureTech, Funders, Student Projects, {{ $project->category }}, Innovation">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="{{ url('/') }}/">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FutureTech Funders | {{ $project->title }}</title>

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
    
    @php
        use Illuminate\Support\Facades\Storage;
    @endphp
    
    <style>
        /* Custom styles for project details */
        .details-hero-section {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        .project-info {
            background: rgba(0,0,0,0.7);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .project-stats {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
        }
        
        .stat-item {
            text-align: center;
            color: white;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #c20000;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.8;
        }
        
        /* Media Management Styles */
        .dt-media-management {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #c20000;
        }
        
        .media-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        
        .media-section h5 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .current-cover {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
        }
        
        .no-cover-photo {
            color: #6c757d;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #333;
        }
        
        .form-control-file {
            border: 2px dashed #dee2e6;
            padding: 15px;
            border-radius: 8px;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        
        .form-control-file:hover {
            border-color: #c20000;
            background: #fff;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-text {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #1e7e34;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .media-files-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .media-file-item {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .media-file-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .media-file-preview {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .media-file-info {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 10px;
        }
        
        .media-file-actions {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        
        /* Comment System Styles */
        .comment-actions {
            margin-top: 10px;
        }
        
        .reply-btn, .delete-btn {
            margin-right: 15px;
            font-size: 12px;
            color: #c20000;
            text-decoration: none;
        }
        
        .delete-btn {
            color: #dc3545;
        }
        
        .reply-form {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 3px solid #c20000;
        }
        
        .reply-form textarea {
            width: 100%;
            min-height: 80px;
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            resize: vertical;
        }
        
        .reply-form input[type="text"] {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .replies-container {
            margin-left: 30px;
            margin-top: 15px;
            border-left: 2px solid #e9ecef;
            padding-left: 20px;
        }
        
        .reply-item {
            margin-top: 15px;
        }
        
        .no-comments {
            text-align: center;
            padding: 30px;
            color: #6c757d;
            font-style: italic;
        }
        
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        
        /* Rating Form Styles */
        .dt-user-rating {
            margin: 30px 0;
            padding: 25px;
            background: #2a2a2a;
            border-radius: 8px;
            border: 1px solid #444;
        }
        
        .dt-user-rating h4 {
            margin-bottom: 20px;
            color: #ffffff;
        }
        
        .rating-criteria {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .criteria-item {
            display: flex;
            flex-direction: column;
        }
        
        .criteria-item label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffffff;
        }
        
        .rating-input {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .rating-input input[type="range"] {
            flex: 1;
            height: 6px;
            border-radius: 3px;
            background: #555;
            outline: none;
            -webkit-appearance: none;
        }
        
        .rating-input input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #c20000;
            cursor: pointer;
        }
        
        .rating-input input[type="range"]::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #c20000;
            cursor: pointer;
            border: none;
        }
        
        .rating-value {
            min-width: 30px;
            text-align: center;
            font-weight: bold;
            color: #c20000;
            font-size: 16px;
        }
        
        .rating-comment {
            margin-bottom: 20px;
        }
        
        .rating-comment label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffffff;
        }
        
        .rating-comment textarea {
            width: 100%;
            min-height: 100px;
            padding: 12px;
            border: 1px solid #555;
            border-radius: 4px;
            resize: vertical;
            background: #333;
            color: #ffffff;
        }
        
        .rating-actions {
            display: flex;
            gap: 15px;
        }
        
        .login-prompt {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }
        
        .login-prompt a {
            color: #c20000;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-prompt a:hover {
            text-decoration: underline;
        }
        
        /* Project Owner Section Styles */
        .dt-author {
            background: #2a2a2a;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
            border: 1px solid #444;
        }
        
        .da-pic img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #c20000;
        }
        
        .da-text h5 {
            color: #ffffff;
            margin-bottom: 15px;
            font-size: 20px;
            font-weight: 600;
        }
        
        .owner-role {
            color: #cccccc;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .owner-role strong {
            color: #ffffff;
            font-weight: 600;
        }
        
        .owner-role em {
            color: #aaaaaa;
            font-style: italic;
        }
        
        .da-links {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .da-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #c20000;
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .da-links a:hover {
            background: #a00000;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(194, 0, 0, 0.3);
        }
        
        .da-links a i {
            font-size: 16px;
        }
        
        /* Combined Project Owner & Related Projects Section */
        .project-owner-section {
            margin: 40px 0;
        }
        
        .owner-projects {
            background: #2a2a2a;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #444;
        }
        
        .owner-projects h5 {
            color: #ffffff;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            border-bottom: 2px solid #c20000;
            padding-bottom: 10px;
        }
        
        .owner-project-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #333;
            border-radius: 6px;
            border-left: 3px solid #c20000;
            transition: all 0.3s ease;
        }
        
        .owner-project-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            background: #3a3a3a;
        }
        
        .owner-project-item:last-child {
            margin-bottom: 0;
        }
        
        .opi-pic {
            flex-shrink: 0;
        }
        
        .opi-pic img {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            object-fit: cover;
        }
        
        .opi-text {
            flex: 1;
        }
        
        .opi-text h6 {
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
        }
        
        .opi-text h6 a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .opi-text h6 a:hover {
            color: #c20000;
        }
        
        .opi-text p {
            color: #cccccc;
            font-size: 12px;
            line-height: 1.4;
            margin-bottom: 8px;
        }
        
        .opi-text ul {
            display: flex;
            gap: 15px;
            font-size: 11px;
            color: #aaaaaa;
        }
        
        .opi-text ul li {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .no-owner-projects {
            text-align: center;
            padding: 30px 20px;
            color: #aaaaaa;
            font-style: italic;
        }
        
        /* Related Posts Navigation */
        .dt-related-post {
            margin: 30px 0;
        }
        
        .rp-prev, .rp-next {
            display: block;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }
        
        .rp-prev:hover, .rp-next:hover {
            transform: translateY(-2px);
        }
        
        .rp-prev.disabled, .rp-next.disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .rp-prev.disabled:hover, .rp-next.disabled:hover {
            transform: none;
        }
        
        .rp-pic img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 6px;
        }
        
        .rp-text h6 {
            color: #333;
            margin: 10px 0;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.3;
        }
        
        .rp-text ul {
            display: flex;
            gap: 15px;
            font-size: 12px;
            color: #666;
        }
        
        .rp-text ul li {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Project Gallery Styles */
        .gallery-image {
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 6px;
        }
        
        .gallery-image:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        .gallery-info {
            margin-top: 15px;
            text-align: center;
        }
        
        .gallery-count {
            color: #ffffff;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .gallery-more {
            color: #c20000;
            font-size: 12px;
            font-style: italic;
        }
        
        /* Project Media Files Grid Styling */
        .project-media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .media-file-card {
            background: #333333;
            border: 1px solid #444;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .media-file-card:hover {
            border-color: #c20000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        .media-thumbnail {
            width: 100%;
            height: 120px;
            object-fit: cover;
            display: block;
        }
        
        .media-placeholder {
            width: 100%;
            height: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #444444;
            color: #cccccc;
        }
        
        .media-placeholder i {
            font-size: 32px;
            margin-bottom: 8px;
            color: #c20000;
        }
        
        .media-placeholder span {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .document-placeholder {
            background: #2c3e50;
        }
        
        .video-placeholder {
            background: #34495e;
        }
        
        .media-file-info {
            padding: 10px;
            background: #2a2a2a;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
        }
        
        .media-file-info i {
            color: #c20000;
            width: 14px;
        }
        
        .media-type {
            color: #ffffff;
            font-weight: 500;
            text-transform: uppercase;
        }
        
        .no-media-placeholder {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px 20px;
            background: #333333;
            border: 2px dashed #555;
            border-radius: 8px;
            color: #cccccc;
        }
        
        .no-media-placeholder i {
            font-size: 48px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .no-media-placeholder p {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #ffffff;
        }
        
        .no-media-placeholder small {
            font-size: 12px;
            color: #aaaaaa;
        }
        
        .media-count {
            color: #ffffff;
            font-weight: 600;
            text-align: center;
            margin: 15px 0 5px 0;
        }
        
        .media-more {
            color: #cccccc;
            text-align: center;
            font-style: italic;
            font-size: 12px;
            margin: 0;
        }
        
        /* Lightbox Styles */
        .lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            backdrop-filter: blur(5px);
        }
        
        .lightbox-content {
            position: relative;
            margin: auto;
            padding: 20px;
            width: 90%;
            max-width: 800px;
            height: 90%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .lightbox-image {
            max-width: 100%;
            max-height: 80%;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        }
        
        .lightbox-caption {
            color: #ffffff;
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
            max-width: 600px;
        }
        
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: #ffffff;
            font-size: 35px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .lightbox-close:hover {
            color: #c20000;
        }
        
        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: #ffffff;
            font-size: 30px;
            cursor: pointer;
            padding: 10px;
            transition: all 0.3s ease;
            background: rgba(0,0,0,0.5);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .lightbox-nav:hover {
            background: rgba(194,0,0,0.8);
            color: #ffffff;
        }
        
        .lightbox-prev {
            left: 20px;
        }
        
        .lightbox-next {
            right: 20px;
        }
        
        /* Potential Investors Section Styles */
        .potential-investors {
            margin-bottom: 30px;
        }
        
        .investor-item {
            border-left: 3px solid #c20000;
            transition: all 0.3s ease;
        }
        
        .investor-item:hover {
            transform: translateX(5px);
            background: rgba(194, 0, 0, 0.05);
        }
        
        .investor-preferences {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #444;
        }
        
        .investor-preferences small {
            color: #aaaaaa;
            font-size: 11px;
            line-height: 1.3;
        }
        
        .ti-text h6 a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .ti-text h6 a:hover {
            color: #c20000;
        }
        
        /* Smooth scrolling for anchor links */
        html {
            scroll-behavior: smooth;
        }
        
        /* Hero section specific styles */
        .hero-section {
            position: relative;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
            overflow: hidden;
        }
        
        .hero-section .container {
            position: relative;
            z-index: 10;
            padding-top: 120px;
        }
        
        .hero-section .row {
            min-height: 70vh;
            align-items: center;
        }
        
        .hero-section .frosted-glass {
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 60px 40px;
            border: 1px solid rgba(255,255,255,0.1);
            position: relative;
            overflow: hidden;
        }
    </style>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    
    <!-- Project Hero Section Begin -->
    <section class="hero-section" style="position: relative; height: 100vh; background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%); overflow: hidden;">
        <!-- Background Image with Blur Effect -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('{{ $project->cover_photo ? asset('storage/' . $project->cover_photo) : ($project->project_images ? asset('storage/' . $project->project_images) : asset('img/hero/hero.jpg')) }}') center center; background-size: cover; filter: blur(8px); opacity: 0.3; z-index: 1;"></div>
        
        <!-- Main Content Container -->
        <div class="container" style="position: relative; z-index: 10; height: 100%; display: flex; align-items: center;">
            <div class="row" style="width: 100%; align-items: center;">
                <!-- Left Panel - Frosted Glass Effect -->
                <div class="col-lg-6 col-md-6">
                    <div style="background: transparent; padding: 60px 40px; position: relative;">
                        <!-- Project Category Badge -->
                        @if($project->category)
                        <div style="text-align: center; margin-bottom: 30px;">
                            <span style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: white; padding: 8px 20px; border-radius: 25px; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
                                {{ $project->category }}
                            </span>
                        </div>
                        @endif
                        
                        <!-- Project Title -->
                        <div style="text-align: center; margin-bottom: 30px;">
                            <h1 style="font-size: 48px; font-weight: 900; color: white; margin: 0; line-height: 1.2; font-family: 'Cinzel', serif; text-shadow: 0 0 30px rgba(220, 38, 38, 0.5);">
                                {{ $project->title }}
                            </h1>
                        </div>
                        
                        <!-- Project Description -->
                        @if($project->short_description)
                        <div style="text-align: center; margin-bottom: 30px;">
                            <p style="color: #cccccc; font-size: 16px; line-height: 1.6; margin: 0; max-width: 400px; margin-left: auto; margin-right: auto;">
                                {{ $project->short_description }}
                            </p>
                        </div>
                        @endif
                        
                        <!-- Project Stats -->
                        <div style="display: flex; justify-content: center; gap: 20px; margin-bottom: 30px;">
                            <div style="text-align: center;">
                                <div style="font-size: 24px; font-weight: 700; color: #dc2626;">{{ $project->created_at->format('M') }}</div>
                                <div style="font-size: 12px; color: #cccccc; text-transform: uppercase;">{{ $project->created_at->format('Y') }}</div>
                            </div>
                            <div style="width: 1px; background: rgba(255,255,255,0.2);"></div>
                            <div style="text-align: center;">
                                <div style="font-size: 24px; font-weight: 700; color: #dc2626;">{{ $project->student->user->name ?? 'Student' }}</div>
                                <div style="font-size: 12px; color: #cccccc; text-transform: uppercase;">Creator</div>
                            </div>
                            @if($project->development_stage)
                            <div style="width: 1px; background: rgba(255,255,255,0.2);"></div>
                            <div style="text-align: center;">
                                <div style="font-size: 24px; font-weight: 700; color: #dc2626;">{{ is_array($project->development_stage) ? implode(', ', $project->development_stage) : $project->development_stage }}</div>
                                <div style="font-size: 12px; color: #cccccc; text-transform: uppercase;">Stage</div>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Compact Stats Section - Horizontal Layout -->
                        @php
                            // Get engagement data strictly from database fields/relations
                            $views = (int) ($project->views ?? 0);
                            $likes = (int) $project->likes()->count();
                            $comments = (int) $project->comments()->count();
                            $shares = (int) ($project->shares ?? 0);

                            // Debug likes data (kept for troubleshooting)
                            $debugLikes = $project->likes ?? null;
                            $debugLikesCount = method_exists($project, 'likes') ? $project->likes()->count() : '0';

                            // Ensure values are non-negative
                            $likes = max(0, $likes);
                            $comments = max(0, $comments);
                            $shares = max(0, $shares);

                            // Calculate engagement rate
                            $engagementRate = $views > 0 ? round((($likes + $comments + $shares) / $views) * 100, 1) : 0;

                            // Get funding data from DB
                            $currentFunding = (float) ($project->funding_amount_raised ?? 0);
                            $neededFunding = (float) ($project->funding_amount_needed ?? 0);
                            $fundingPercentage = $neededFunding > 0 ? min(100, round(($currentFunding / $neededFunding) * 100, 1)) : 0;

                            // Days left derived from timeline (days) when present; otherwise 0
                            $timelineDays = (int) ($project->timeline ?? 0);
                            $elapsedDays = $project->created_at ? $project->created_at->diffInDays(now()) : 0;
                            $daysLeft = $timelineDays > 0 ? max(0, $timelineDays - $elapsedDays) : 0;
                        @endphp
                        
                        <div style="background: transparent; padding: 20px; margin-bottom: 30px;">
                            <!-- Header Row -->
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                <h5 style="color: white; font-size: 16px; font-weight: 600; margin: 0; text-transform: uppercase; letter-spacing: 1px;">Project Stats</h5>
                                @if($project->funding_amount_needed && $project->funding_amount_needed > 0)
                                <div style="text-align: right;">
                                    <div style="color: #dc2626; font-size: 14px; font-weight: 700;">{{ $fundingPercentage }}% Funded</div>
                                    <div style="color: #cccccc; font-size: 10px; text-transform: uppercase;">Funding Progress</div>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Main Stats Row - More Horizontal Layout -->
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 15px;">
                                <!-- Views -->
                                <div class="engagement-stat" style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.1)'" onmouseout="this.style.background='transparent'">
                                    <div style="width: 24px; height: 24px; background: rgba(220, 38, 38, 0.2); border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa fa-eye" style="color: #dc2626; font-size: 12px;"></i>
                                    </div>
                                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                                        <div style="color: #cccccc; font-size: 10px; font-weight: 500; text-transform: uppercase;">Views</div>
                                        <div style="color: white; font-size: 14px; font-weight: 700;">{{ number_format($views) }}</div>
                                    </div>
                                </div>
                                
                                <!-- Likes -->
                                <div id="likes-card" class="engagement-stat" style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleLike()" onmouseover="this.style.background='rgba(220, 38, 38, 0.1)'" onmouseout="this.style.background='transparent'">
                                    <div id="like-icon" style="width: 24px; height: 24px; background: {{ auth()->check() && $project->userLike() ? 'rgba(220, 38, 38, 0.4)' : 'rgba(220, 38, 38, 0.2)' }}; border-radius: 4px; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
                                        <i class="fa fa-heart" style="color: {{ auth()->check() && $project->userLike() ? '#ffffff' : '#dc2626' }}; font-size: 12px; transition: all 0.3s ease;"></i>
                                    </div>
                                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                                        <div style="color: #cccccc; font-size: 10px; font-weight: 500; text-transform: uppercase;">Likes</div>
                                        <div id="likes-count" style="color: white; font-size: 14px; font-weight: 700;">{{ number_format(max(0, $likes)) }}</div>
                                        
                                        <!-- Debug info (hidden) -->
                                        <div style="display: none; font-size: 10px; color: #666;">
                                            Debug: Likes relationship: {{ get_class($debugLikes) }}, Count: {{ $debugLikesCount }}, Final: {{ $likes }}
                                        </div>
                                    </div>
                                    
                                    <!-- Like Status Indicator -->
                                    @if(auth()->check())
                                        @php
                                            $userLike = $project->userLike();
                                        @endphp
                                        @if($userLike)
                                            <div id="like-status" style="position: absolute; top: 3px; right: 3px; width: 6px; height: 6px; background: #dc2626; border-radius: 50%; opacity: 1; transition: opacity 0.3s ease;"></div>
                                        @else
                                            <div id="like-status" style="position: absolute; top: 3px; right: 3px; width: 6px; height: 6px; background: #dc2626; border-radius: 50%; opacity: 0; transition: opacity 0.3s ease;"></div>
                                        @endif
                                    @else
                                        <div id="like-status" style="position: absolute; top: 3px; right: 3px; width: 6px; height: 6px; background: #dc2626; border-radius: 50%; opacity: 0; transition: opacity 0.3s ease;"></div>
                                    @endif
                                </div>
                                
                                <!-- Comments -->
                                <div class="engagement-stat" style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.1)'" onmouseout="this.style.background='transparent'">
                                    <div style="width: 24px; height: 24px; background: rgba(220, 38, 38, 0.2); border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa fa-comment" style="color: #dc2626; font-size: 12px;"></i>
                                    </div>
                                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                                        <div style="color: #cccccc; font-size: 10px; font-weight: 500; text-transform: uppercase;">Comments</div>
                                        <div style="color: white; font-size: 14px; font-weight: 700;">{{ number_format($comments) }}</div>
                                    </div>
                                </div>
                                
                                <!-- Shares -->
                                <div class="engagement-stat" style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='rgba(220, 38, 38, 0.1)'" onmouseout="this.style.background='transparent'">
                                    <div style="width: 24px; height: 24px; background: rgba(220, 38, 38, 0.2); border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa fa-share" style="color: #dc2626; font-size: 12px;"></i>
                                    </div>
                                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                                        <div style="color: #cccccc; font-size: 10px; font-weight: 500; text-transform: uppercase;">Shares</div>
                                        <div style="color: white; font-size: 14px; font-weight: 700;">{{ number_format($shares) }}</div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Bottom Row - Compact Info -->
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 20px; padding-top: 15px;">
                                <!-- Engagement Rate -->
                                <div style="text-align: center;">
                                    <div style="color: #cccccc; font-size: 10px; text-transform: uppercase; margin-bottom: 3px;">Engagement Rate</div>
                                    <div style="color: #dc2626; font-size: 18px; font-weight: 700;">{{ $engagementRate }}%</div>
                                </div>
                                
                                <!-- Funding Summary (if applicable) -->
                                @if($project->funding_amount_needed && $project->funding_amount_needed > 0)
                                <div style="text-align: center;">
                                    <div style="color: #cccccc; font-size: 10px; text-transform: uppercase; margin-bottom: 3px;">Funding Status</div>
                                    <div style="color: #dc2626; font-size: 18px; font-weight: 700;">${{ number_format($currentFunding, 2) }} / ${{ number_format($project->funding_amount_needed, 2) }}</div>
                                    <div style="color: #cccccc; font-size: 9px; margin-top: 2px;">{{ $daysLeft }} days left</div>
                                </div>
                                @else
                                <div style="text-align: center;">
                                    <div style="color: #cccccc; font-size: 10px; text-transform: uppercase; margin-bottom: 3px;">Project Status</div>
                                    <div style="color: #dc2626; font-size: 18px; font-weight: 700;">Active</div>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                    </div>
                </div>
                
                <!-- Right Panel - Project Image -->
                <div class="col-lg-6 col-md-6">
                    <div style="position: relative; height: 500px; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                        <!-- Project Image -->
                        @if($project->cover_photo)
                            <img src="{{ asset('storage/' . $project->cover_photo) }}" alt="{{ $project->title }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 20px;">
                        @elseif($project->project_images)
                            <img src="{{ asset('storage/' . $project->project_images) }}" alt="{{ $project->title }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 20px;">
                        @else
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: white; font-size: 18px; text-align: center; border-radius: 20px;">
                                <div>
                                    <i class="fa fa-image" style="font-size: 48px; margin-bottom: 15px; opacity: 0.7;"></i><br>
                                    <strong>Project Image</strong><br>
                                    <small style="opacity: 0.8;">No image available</small>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Rating Badge -->
                        @php
                            $avgRatings = $project->averageRatings();
                            $overallScore = $avgRatings ? round($avgRatings->avg_overall_rating, 1) : 8.5;
                        @endphp
                        <div style="position: absolute; top: 20px; right: 20px; background: rgba(0,0,0,0.8); color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px; backdrop-filter: blur(10px); border: 2px solid #dc2626;">
                            {{ $overallScore }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Project Hero Section End -->

    <!-- Details Post Section Begin -->
    <section id="project-details" class="details-post-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 p-0">
                    <div class="details-text">
                        <div class="dt-desc">
                            <h4>Project Overview</h4>
                            <p>{{ $project->description }}</p>
                            
                            @if($project->short_description)
                            <p><strong>Short Description:</strong> {{ $project->short_description }}</p>
                            @endif
                            
                            @if($project->problem_statement)
                            <h5>Problem Statement</h5>
                            <p>{{ $project->problem_statement }}</p>
                            @endif
                            
                            @if($project->solution_overview)
                            <h5>Solution Overview</h5>
                            <p>{{ $project->solution_overview }}</p>
                            @endif
                        </div>
                        <div class="dt-overall-rating">
                            <div class="or-heading">
                                <div class="or-item">
                                    <div class="or-loader">
                                        <div class="loader-circle-wrap">
                                            <div class="loader-circle">
                                                @php
                                                    $avgRatings = $project->averageRatings();
                                                    $overallScore = $avgRatings ? round($avgRatings->avg_overall_rating, 1) : 8.5;
                                                    $totalRatings = $avgRatings ? $avgRatings->total_ratings : 0;
                                                @endphp
                                                <span class="circle-progress-2" data-cpid="id-5" data-cpvalue="{{ $overallScore * 10 }}"
                                                    data-cpcolor="#c20000"></span>
                                                <div class="review-point">
                                                    <div>{{ $overallScore }}</div>
                                                    <span>AVERAGE SCORE</span>
                                                    <small>{{ $totalRatings }} ratings</small>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="or-text">
                                        <h5>Project Rating</h5>
                                        <p>This project has been evaluated based on innovation, technical feasibility, market potential, and overall impact. The rating reflects the quality and potential of this student project in the FutureTech Funders ecosystem.</p>
                                    </div>
                                </div>
                                <div class="or-skill">
                                    <div class="skill-item">
                                        <p>Innovation</p>
                                        <div id="bar-1" class="barfiller">
                                            @php
                                                $innovationScore = $avgRatings ? round($avgRatings->avg_innovation, 1) : 8.5;
                                            @endphp
                                            <span class="fill" data-percentage="{{ $innovationScore * 10 }}"></span>
                                            <div class="tipWrap" style="display: inline;">
                                                <span class="tip"></span>
                                                <span class="bar-point">{{ $innovationScore }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="skill-item">
                                        <p>Technical Feasibility</p>
                                        <div id="bar-2" class="barfiller">
                                            @php
                                                $techScore = $avgRatings ? round($avgRatings->avg_technical_feasibility, 1) : 8.0;
                                            @endphp
                                            <span class="fill" data-percentage="{{ $techScore * 10 }}"></span>
                                            <div class="tipWrap" style="display: inline;">
                                                <span class="tip"></span>
                                                <span class="bar-point">{{ $techScore }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="skill-item">
                                        <p>Market Potential</p>
                                        <div id="bar-3" class="barfiller">
                                            @php
                                                $marketScore = $avgRatings ? round($avgRatings->avg_market_potential, 1) : 7.8;
                                            @endphp
                                            <span class="fill" data-percentage="{{ $marketScore * 10 }}"></span>
                                            <div class="tipWrap" style="display: inline;">
                                                <span class="tip"></span>
                                                <span class="bar-point">{{ $marketScore }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="skill-item">
                                        <p>Team Capability</p>
                                        <div id="bar-4" class="barfiller">
                                            @php
                                                $teamScore = $avgRatings ? round($avgRatings->avg_team_capability, 1) : 8.5;
                                            @endphp
                                            <span class="fill" data-percentage="{{ $teamScore * 10 }}"></span>
                                            <div class="tipWrap" style="display: inline;">
                                                <span class="tip"></span>
                                                <span class="bar-point">{{ $teamScore }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="skill-item">
                                        <p>Funding Readiness</p>
                                        <div id="bar-5" class="barfiller">
                                            @php
                                                $fundingScore = $avgRatings ? round($avgRatings->avg_funding_readiness, 1) : 9.0;
                                            @endphp
                                            <span class="fill" data-percentage="{{ $fundingScore * 10 }}"></span>
                                            <div class="tipWrap" style="display: inline;">
                                                <span class="tip"></span>
                                                <span class="bar-point">{{ $fundingScore }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="skill-item">
                                        <p>Overall Impact</p>
                                        <div id="bar-6" class="barfiller">
                                            @php
                                                $impactScore = $avgRatings ? round($avgRatings->avg_overall_impact, 1) : 8.2;
                                            @endphp
                                            <span class="fill" data-percentage="{{ $impactScore * 10 }}"></span>
                                            <div class="tipWrap" style="display: inline;">
                                                <span class="tip"></span>
                                                <span class="bar-point">{{ $impactScore }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="or-qualities">
                                <div class="qualities-item">
                                    <p>Project Strengths</p>
                                    <ul>
                                        @if($project->problem_statement)
                                            <li><i class="fa fa-check"></i> Clear problem identification and solution approach</li>
                                        @endif
                                        @if($project->technical_details)
                                            <li><i class="fa fa-check"></i> Strong technical foundation and implementation plan</li>
                                        @endif
                                        @if($project->target_market)
                                            <li><i class="fa fa-check"></i> Market validation and target audience defined</li>
                                        @endif
                                        @if($project->budget)
                                            <li><i class="fa fa-check"></i> Comprehensive business model and funding strategy</li>
                                        @endif
                                        @if($project->team_members)
                                            <li><i class="fa fa-check"></i> Dedicated team with defined roles and responsibilities</li>
                                        @endif
                                        @if($project->timeline)
                                            <li><i class="fa fa-check"></i> Well-structured project timeline and milestones</li>
                                        @endif
                                        @if(!$project->problem_statement && !$project->technical_details && !$project->target_market && !$project->budget && !$project->team_members && !$project->timeline)
                                            <li><i class="fa fa-check"></i> Clear project vision and objectives</li>
                                            <li><i class="fa fa-check"></i> Innovative approach to problem-solving</li>
                                            <li><i class="fa fa-check"></i> Strong potential for market impact</li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="qualities-item bad-item">
                                    <p>Areas for Improvement</p>
                                    <ul>
                                        @if(!$project->problem_statement)
                                            <li><i class="fa fa-close"></i> Could benefit from more detailed problem statement</li>
                                        @endif
                                        @if(!$project->technical_details)
                                            <li><i class="fa fa-close"></i> Technical implementation details could be enhanced</li>
                                        @endif
                                        @if(!$project->target_market)
                                            <li><i class="fa fa-close"></i> Market research and target audience analysis needed</li>
                                        @endif
                                        @if(!$project->budget)
                                            <li><i class="fa fa-close"></i> Budget planning and funding strategy could be detailed</li>
                                        @endif
                                        @if(!$project->team_members)
                                            <li><i class="fa fa-close"></i> Team structure and roles could be better defined</li>
                                        @endif
                                        @if(!$project->timeline)
                                            <li><i class="fa fa-close"></i> Project timeline and milestones could be refined</li>
                                        @endif
                                        @if($project->problem_statement && $project->technical_details && $project->target_market && $project->budget && $project->team_members && $project->timeline)
                                            <li><i class="fa fa-close"></i> Consider adding more detailed risk assessment</li>
                                            <li><i class="fa fa-close"></i> Could benefit from additional market validation</li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <div class="or-rating">
                                @php
                                    $userRatingCount = $project->ratings->count();
                                    $avgUserRating = $userRatingCount > 0 ? round($project->ratings->avg('overall_rating'), 1) : 0;
                                    $starRating = $avgUserRating > 0 ? min(5, max(0, $avgUserRating / 2)) : 0;
                                @endphp
                                <p><span>User Rating:</span> {{ $avgUserRating }}/10 ({{ $userRatingCount }} {{ Str::plural('rating', $userRatingCount) }})</p>
                                <div class="rating-star">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $starRating)
                                            <i class="fa fa-star"></i>
                                        @elseif($i - 0.5 <= $starRating)
                                            <i class="fa fa-star-half-o"></i>
                                        @else
                                            <i class="fa fa-star-o"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                        @if($project->technical_details)
                        <div class="dt-desc-more">
                            <h5>Technical Details</h5>
                            <p>{{ $project->technical_details }}</p>
                        </div>
                        @endif
                        
                        @if($project->implementation_plan)
                        <div class="dt-item">
                            <h5>Implementation Plan</h5>
                            <p>{{ $project->implementation_plan }}</p>
                        </div>
                        @endif
                        
                        @if($project->timeline)
                        <div class="dt-item">
                            <h5>Project Timeline</h5>
                            <p>{{ $project->timeline }}</p>
                        </div>
                        @endif
                        
                        @if($project->budget)
                        <div class="dt-item">
                            <h5>Budget & Funding Requirements</h5>
                            <p>{{ $project->budget }}</p>
                        </div>
                        @endif
                        
                        @if($project->team_members)
                        <div class="dt-item">
                            <h5>Team Members</h5>
                            <p>{{ $project->team_members }}</p>
                        </div>
                        @endif
                        
                        @if($project->expected_outcomes)
                        <div class="dt-item">
                            <h5>Expected Outcomes & Impact</h5>
                            <p>{{ $project->expected_outcomes }}</p>
                        </div>
                        @endif
                        
                        @if($project->challenges)
                        <div class="dt-item">
                            <h5>Challenges & Risk Mitigation</h5>
                            <p>{{ $project->challenges }}</p>
                        </div>
                        @endif
                        
                        @if($project->future_plans)
                        <div class="dt-item">
                            <h5>Future Plans & Scalability</h5>
                            <p>{{ $project->future_plans }}</p>
                        </div>
                        @endif
                        
                        <div class="dt-tags">
                            @if($project->category)
                                <a href="{{ route('student-projects.index', ['category' => $project->category]) }}">
                                    <span>{{ ucfirst($project->category) }}</span>
                                </a>
                            @endif
                            @if($project->stage)
                                <a href="{{ route('student-projects.index', ['stage' => $project->stage]) }}">
                                    <span>{{ ucfirst($project->stage) }}</span>
                                </a>
                            @endif
                            @if($project->technology_stack)
                                <a href="#"><span>{{ is_array($project->technology_stack) ? implode(', ', $project->technology_stack) : $project->technology_stack }}</span></a>
                            @endif
                            @if($project->target_market)
                                <a href="#"><span>{{ $project->target_market }}</span></a>
                            @endif
                        </div>
                        
                        <div class="dt-related-post">
                            <div class="row">
                                <div class="col-lg-6">
                                    @php
                                        $prevProject = \App\Models\Project::where('id', '<', $project->id)
                                            ->where('approved', true)
                                            ->where('status', 'active')
                                            ->orderBy('id', 'desc')
                                            ->first();
                                    @endphp
                                    @if($prevProject)
                                    <a href="{{ route('student-projects.show', $prevProject->id) }}" class="rp-prev">
                                        <span>Previous Project</span>
                                        <div class="rp-pic">
                                                                            @if($prevProject->cover_photo)
                                    <img src="{{ asset('storage/' . $prevProject->cover_photo) }}" alt="{{ $prevProject->title }}">
                                @elseif($prevProject->project_images)
                                    <img src="{{ asset('storage/' . $prevProject->project_images) }}" alt="{{ $prevProject->title }}">
                                            @else
                                                <img src="{{ asset('img/details/prev.jpg') }}" alt="{{ $prevProject->title }}">
                                            @endif
                                        </div>
                                        <div class="rp-text">
                                            <h6>{{ Str::limit($prevProject->title, 50) }}</h6>
                                            <ul>
                                                <li><i class="fa fa-clock-o"></i> {{ $prevProject->created_at->format('M d, Y') }}</li>
                                                <li><i class="fa fa-comment-o"></i> {{ $prevProject->comments->count() }}</li>
                                            </ul>
                                        </div>
                                    </a>
                                    @else
                                    <div class="rp-prev disabled">
                                        <span>Previous Project</span>
                                        <div class="rp-pic">
                                            <img src="{{ asset('img/details/prev.jpg') }}" alt="No previous project">
                                        </div>
                                        <div class="rp-text">
                                            <h6>No Previous Project</h6>
                                            <p>This is the first project</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-lg-6">
                                    @php
                                        $nextProject = \App\Models\Project::where('id', '>', $project->id)
                                            ->where('approved', true)
                                            ->where('status', 'active')
                                            ->orderBy('id', 'asc')
                                            ->first();
                                    @endphp
                                    @if($nextProject)
                                    <a href="{{ route('student-projects.show', $nextProject->id) }}" class="rp-next">
                                        <span>Next Project</span>
                                        <div class="rp-pic">
                                                                            @if($nextProject->cover_photo)
                                    <img src="{{ asset('storage/' . $nextProject->cover_photo) }}" alt="{{ $nextProject->title }}">
                                @elseif($nextProject->project_images)
                                    <img src="{{ asset('storage/' . $nextProject->project_images) }}" alt="{{ $nextProject->title }}">
                                            @else
                                                <img src="{{ asset('img/details/next.jpg') }}" alt="{{ $nextProject->title }}">
                                            @endif
                                        </div>
                                        <div class="rp-text">
                                            <h6>{{ Str::limit($nextProject->title, 50) }}</h6>
                                            <ul>
                                                <li><i class="fa fa-clock-o"></i> {{ $nextProject->created_at->format('M d, Y') }}</li>
                                                <li><i class="fa fa-comment-o"></i> {{ $nextProject->comments->count() }}</li>
                                            </ul>
                                        </div>
                                    </a>
                                    @else
                                    <div class="rp-next disabled">
                                        <span>Next Project</span>
                                        <div class="rp-pic">
                                            <img src="{{ asset('img/details/next.jpg') }}" alt="No next project">
                                </div>
                                        <div class="rp-text">
                                            <h6>No Next Project</h6>
                                            <p>This is the latest project</p>
                            </div>
                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Project Owner & Related Projects Section -->
                        <div class="project-owner-section">
                            <div class="row">
                                <div class="col-lg-8">
                                    <!-- Project Owner Details -->
                        <div class="dt-author">
                            <div class="da-pic">
                                            @if($project->student && $project->student->profile_picture)
                                                <img src="{{ asset('storage/' . $project->student->profile_picture) }}" alt="{{ $project->student->user->name ?? 'Project Owner' }}">
                                            @else
                                                <img src="{{ asset('img/details/author-pic.jpg') }}" alt="{{ $project->student->user->name ?? 'Project Owner' }}">
                                            @endif
                            </div>
                            <div class="da-text">
                                            <h5>{{ $project->student->user->name ?? 'Project Owner' }}</h5>
                                            <p class="owner-role">
                                                @if($project->student->field_of_study)
                                                    <strong>Field of Study:</strong> {{ $project->student->field_of_study }}<br>
                                                @endif
                                                @if($project->student->university)
                                                    <strong>University:</strong> {{ $project->student->university }}<br>
                                                @endif
                                                @if($project->student->graduation_year)
                                                    <strong>Graduation Year:</strong> {{ $project->student->graduation_year }}<br>
                                                @endif
                                                @if($project->student->bio)
                                                    <strong>About:</strong> {{ $project->student->bio }}
                                                @else
                                                    <em>Passionate student innovator working on cutting-edge technology projects.</em>
                                                @endif
                                            </p>
                                            
                                            @if($project->student->linkedin_url || $project->student->github_url || $project->student->portfolio_url)
                                <div class="da-links">
                                                @if($project->student->linkedin_url)
                                                    <a href="{{ $project->student->linkedin_url }}" target="_blank" title="LinkedIn Profile">
                                                        <i class="fa fa-linkedin"></i>
                                                    </a>
                                                @endif
                                                @if($project->student->github_url)
                                                    <a href="{{ $project->student->github_url }}" target="_blank" title="GitHub Profile">
                                                        <i class="fa fa-github"></i>
                                                    </a>
                                                @endif
                                                @if($project->student->portfolio_url)
                                                    <a href="{{ $project->student->portfolio_url }}" target="_blank" title="Portfolio">
                                                        <i class="fa fa-globe"></i>
                                                    </a>
                                                @endif
                                                @if($project->student->email)
                                                    <a href="mailto:{{ $project->student->email }}" title="Contact Email">
                                                        <i class="fa fa-envelope"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('profile.show') }}" title="View Full Profile">
                                                    <i class="fa fa-user"></i>
                                                </a>
                                </div>
                                            @endif
                            </div>
                        </div>
                                </div>
                                <div class="col-lg-4">
                                    <!-- Related Projects from Same Owner -->
                                    <div class="owner-projects">
                                        <h5>Other Projects by {{ $project->student->user->name ?? 'This Owner' }}</h5>
                                        @php
                                            $ownerProjects = \App\Models\Project::where('student_id', $project->student_id)
                                                ->where('id', '!=', $project->id)
                                                ->where('approved', true)
                                                ->where('status', 'active')
                                                ->latest()
                                                ->take(3)
                                                ->get();
                                        @endphp
                                        
                                        @forelse($ownerProjects as $ownerProject)
                                        <div class="owner-project-item">
                                            <div class="opi-pic">
                                                                                @if($ownerProject->cover_photo)
                                    <img src="{{ asset('storage/' . $ownerProject->cover_photo) }}" alt="{{ $ownerProject->title }}">
                                @elseif($ownerProject->project_images)
                                    <img src="{{ asset('storage/' . $ownerProject->project_images) }}" alt="{{ $ownerProject->title }}">
                                                @else
                                                    <img src="{{ asset('img/details/prev.jpg') }}" alt="{{ $ownerProject->title }}">
                                                @endif
                                            </div>
                                            <div class="opi-text">
                                                <h6><a href="{{ route('student-projects.show', $ownerProject->id) }}">{{ Str::limit($ownerProject->title, 40) }}</a></h6>
                                                <p>{{ Str::limit($ownerProject->short_description ?: $ownerProject->description, 80) }}</p>
                                                <ul>
                                                    <li><i class="fa fa-clock-o"></i> {{ $ownerProject->created_at->format('M d, Y') }}</li>
                                                    <li><i class="fa fa-comment-o"></i> {{ $ownerProject->comments->count() }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                        @empty
                                        <div class="no-owner-projects">
                                            <p>No other projects from this owner yet.</p>
                                        </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- User Rating Form -->
                        <div class="dt-user-rating">
                            <h4>Rate This Project</h4>
                            @if(Auth::check() && Auth::user()->user_type !== 'student')
                                @php
                                    $userRating = $project->userRating();
                                @endphp
                                <form id="rating-form" action="{{ route('ratings.store', $project) }}" method="POST" onsubmit="submitRating(event)">
                                    @csrf
                                    <div class="rating-criteria">
                                        <div class="criteria-item">
                                            <label>Innovation</label>
                                            <div class="rating-input">
                                                <input type="range" name="innovation" min="0" max="10" step="0.5" 
                                                       value="{{ $userRating ? $userRating->innovation : 8.5 }}" 
                                                       oninput="updateRatingDisplay(this, 'innovation-display')">
                                                <span class="rating-value" id="innovation-display">{{ $userRating ? $userRating->innovation : 8.5 }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="criteria-item">
                                            <label>Technical Feasibility</label>
                                            <div class="rating-input">
                                                <input type="range" name="technical_feasibility" min="0" max="10" step="0.5" 
                                                       value="{{ $userRating ? $userRating->technical_feasibility : 8.0 }}" 
                                                       oninput="updateRatingDisplay(this, 'tech-display')">
                                                <span class="rating-value" id="tech-display">{{ $userRating ? $userRating->technical_feasibility : 8.0 }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="criteria-item">
                                            <label>Market Potential</label>
                                            <div class="rating-input">
                                                <input type="range" name="market_potential" min="0" max="10" step="0.5" 
                                                       value="{{ $userRating ? $userRating->market_potential : 7.8 }}" 
                                                       oninput="updateRatingDisplay(this, 'market-display')">
                                                <span class="rating-value" id="market-display">{{ $userRating ? $userRating->market_potential : 7.8 }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="criteria-item">
                                            <label>Team Capability</label>
                                            <div class="rating-input">
                                                <input type="range" name="team_capability" min="0" max="10" step="0.5" 
                                                       value="{{ $userRating ? $userRating->team_capability : 8.5 }}" 
                                                       oninput="updateRatingDisplay(this, 'team-display')">
                                                <span class="rating-value" id="team-display">{{ $userRating ? $userRating->team_capability : 8.5 }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="criteria-item">
                                            <label>Funding Readiness</label>
                                            <div class="rating-input">
                                                <input type="range" name="funding_readiness" min="0" max="10" step="0.5" 
                                                       value="{{ $userRating ? $userRating->funding_readiness : 9.0 }}" 
                                                       oninput="updateRatingDisplay(this, 'funding-display')">
                                                <span class="rating-value" id="funding-display">{{ $userRating ? $userRating->funding_readiness : 9.0 }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="criteria-item">
                                            <label>Overall Impact</label>
                                            <div class="rating-input">
                                                <input type="range" name="overall_impact" min="0" max="10" step="0.5" 
                                                       value="{{ $userRating ? $userRating->overall_impact : 8.2 }}" 
                                                       oninput="updateRatingDisplay(this, 'impact-display')">
                                                <span class="rating-value" id="impact-display">{{ $userRating ? $userRating->overall_impact : 8.2 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="rating-comment">
                                        <label>Review Comment (Optional)</label>
                                        <textarea name="review_comment" placeholder="Share your thoughts on this project...">{{ $userRating ? $userRating->review_comment : '' }}</textarea>
                                    </div>
                                    
                                    <div class="rating-actions">
                                        <button type="submit" class="btn btn-danger">
                                            {{ $userRating ? 'Update Rating' : 'Submit Rating' }}
                                        </button>
                                        @if($userRating)
                                        <button type="button" class="btn btn-secondary" onclick="deleteRating()">Delete Rating</button>
                                        @endif
                                    </div>
                                </form>
                            @else
                                <div class="login-prompt">
                                    @if(Auth::check())
                                        <p>Ratings are limited to mentors and investors.</p>
                                    @else
                                        <p>Please <a href="{{ route('login') }}">login</a> to rate this project.</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                        
                        <!-- Project Media Management Section -->
                        @if(Auth::check() && Auth::user()->student && Auth::user()->student->id === $project->student_id)
                        <div class="dt-media-management">
                            <h4>📁 Project Media Management</h4>
                            <p class="text-muted mb-4">Manage your project's cover photo and media files</p>
                            
                            <!-- Cover Photo Management -->
                            <div class="media-section mb-4">
                                <h5>🖼️ Cover Photo</h5>
                                <div class="current-cover mb-3">
                                    @if($project->cover_photo)
                                        <img src="{{ asset('storage/' . $project->cover_photo) }}" alt="Current Cover Photo" class="img-thumbnail" style="max-width: 200px;">
                                    @else
                                        <div class="no-cover-photo">
                                            <i class="fa fa-image fa-3x text-muted"></i>
                                            <p class="text-muted">No cover photo set</p>
                                        </div>
                                    @endif
                                </div>
                                
                                <form id="cover-photo-form" action="{{ route('projects.media.cover-photo', $project) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <label for="cover_photo">Update Cover Photo:</label>
                                        <input type="file" id="cover_photo" name="cover_photo" accept="image/*" class="form-control-file" required>
                                        <small class="form-text text-muted">Recommended size: 1200x600px, Max: 10MB</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Update Cover Photo</button>
                                </form>
                            </div>
                            
                            <!-- Media Files Management -->
                            <div class="media-section mb-4">
                                <h5>📎 Project Media Files</h5>
                                
                                <!-- Add New Media -->
                                <div class="add-media-form mb-4">
                                    <form id="add-media-form" action="{{ route('projects.media.add', $project) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="media_type">Media Type:</label>
                                            <select id="media_type" name="media_type" class="form-control" required>
                                                <option value="images">Images</option>
                                                <option value="documents">Documents</option>
                                                <option value="videos">Videos</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="media_files">Select Files:</label>
                                            <input type="file" id="media_files" name="media_files[]" multiple class="form-control-file" required>
                                            <small class="form-text text-muted">
                                                Images: JPG, PNG, GIF (Max: 2MB each)<br>
                                                Documents: PDF, DOC, DOCX, PPT, PPTX (Max: 10MB each)<br>
                                                Videos: MP4, MOV, AVI (Max: 10MB each)
                                            </small>
                                        </div>
                                        <button type="submit" class="btn btn-success btn-sm">Add Media Files</button>
                                    </form>
                                </div>
                                
                                <!-- Current Media Files -->
                                <div class="current-media">
                                    <h6>Current Media Files:</h6>
                                    <div id="media-files-container">
                                        <!-- Media files will be loaded here via AJAX -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        
                        <div class="dt-comment">
                            <h4>Project Feedback & Comments (<span id="comment-count">{{ $project->comments->count() }}</span>)</h4>
                            
                            <!-- Comments Container -->
                            <div id="comments-container">
                                @forelse($project->comments as $comment)
                                <div class="dc-item" data-comment-id="{{ $comment->id }}">
                                <div class="dc-pic">
                                        @if($comment->user->student && $comment->user->student->profile_picture)
                                            <img src="{{ asset('storage/' . $comment->user->student->profile_picture) }}" alt="{{ $comment->user->name }}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                        @else
                                            <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px;">
                                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                </div>
                                <div class="dc-text">
                                        <h5>
                                            {{ $comment->user->name }}
                                            @if($comment->role)
                                                - {{ $comment->role }}
                                            @endif
                                            @if($comment->company)
                                                ({{ $comment->company }})
                                            @endif
                                        </h5>
                                        <span class="c-date">{{ $comment->created_at->format('d M Y') }}</span>
                                        <p>{{ $comment->content }}</p>
                                        <div class="comment-actions">
                                            <a href="#" class="reply-btn" onclick="showReplyForm({{ $comment->id }})"><span>Reply</span></a>
                                            @if(Auth::id() === $comment->user_id || Auth::id() === ($project->student->user_id ?? null))
                                            <a href="#" class="delete-btn" onclick="deleteComment({{ $comment->id }})"><span>Delete</span></a>
                                            @endif
                                </div>
                                        
                                        <!-- Reply Form (Hidden by default) -->
                                        <div class="reply-form" id="reply-form-{{ $comment->id }}" style="display: none;">
                                            <form action="{{ route('comments.reply', $comment) }}" method="POST" onsubmit="submitReply(event, {{ $comment->id }})">
                                                @csrf
                                                <textarea name="content" placeholder="Write your reply..." required></textarea>
                                                <input type="text" name="role" placeholder="Your Role (Optional)">
                                                <input type="text" name="company" placeholder="Company (Optional)">
                                                <button type="submit" class="btn btn-danger btn-sm">Post Reply</button>
                                                <button type="button" class="btn btn-secondary btn-sm" onclick="hideReplyForm({{ $comment->id }})">Cancel</button>
                                            </form>
                            </div>
                                        
                                        <!-- Replies -->
                                        @if($comment->replies->count() > 0)
                                        <div class="replies-container">
                                            @foreach($comment->replies as $reply)
                                            <div class="dc-item reply-item" data-comment-id="{{ $reply->id }}">
                                <div class="dc-pic">
                                                    @if($reply->user->student && $reply->user->student->profile_picture)
                                                        <img src="{{ asset('storage/' . $reply->user->student->profile_picture) }}" alt="{{ $reply->user->name }}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                                    @else
                                                        <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px;">
                                                            {{ strtoupper(substr($reply->user->name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                </div>
                                <div class="dc-text">
                                                    <h5>
                                                        {{ $reply->user->name }}
                                                        @if($reply->role)
                                                            - {{ $reply->role }}
                                                        @endif
                                                        @if($reply->company)
                                                            ({{ $reply->company }})
                                                        @endif
                                                    </h5>
                                                    <span class="c-date">{{ $reply->created_at->format('d M Y') }}</span>
                                                    <p>{{ $reply->content }}</p>
                                                    @if(Auth::id() === $reply->user_id || Auth::id() === ($project->student->user_id ?? null))
                                                    <a href="#" class="delete-btn" onclick="deleteComment({{ $reply->id }})"><span>Delete</span></a>
                                                    @endif
                                </div>
                            </div>
                                            @endforeach
                                </div>
                                        @endif
                                </div>
                                </div>
                                @empty
                                <div class="no-comments">
                                    <p>No comments yet. Be the first to share your thoughts on this project!</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                        <div class="dt-leave-comment">
                            <h4>Leave Project Feedback</h4>
                            <form id="comment-form" action="{{ route('comments.store', $project) }}" method="POST" onsubmit="submitComment(event)">
                                @csrf
                                <div class="input-list">
                                    <input type="text" placeholder="Your Name" value="{{ Auth::user()->name ?? '' }}" readonly>
                                    <input type="text" name="role" placeholder="Your Role (Investor/Mentor/Expert)" required>
                                    <input type="text" name="company" placeholder="Company/Organization (Optional)">
                                </div>
                                <textarea name="content" placeholder="Share your thoughts on this project..." required></textarea>
                                <button type="submit">Submit Feedback</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-7">
                    <div class="sidebar-option">
                        <div class="social-media">
                            <div class="section-title">
                                <h5>Project Statistics</h5>
                            </div>
                            <ul>
                                <li>
                                    <div class="sm-icon"><i class="fa fa-eye"></i></div>
                                    <span>Views</span>
                                    <div class="follow">{{ number_format($views ?? 0) }}</div>
                                </li>
                                <li>
                                    <div class="sm-icon"><i class="fa fa-heart"></i></div>
                                    <span>Likes</span>
                                    <div class="follow">{{ number_format($likes ?? 0) }}</div>
                                </li>
                                <li>
                                    <div class="sm-icon"><i class="fa fa-comment"></i></div>
                                    <span>Comments</span>
                                    <div class="follow">{{ number_format($comments ?? 0) }}</div>
                                </li>
                                <li>
                                    <div class="sm-icon"><i class="fa fa-share"></i></div>
                                    <span>Shares</span>
                                    <div class="follow">{{ number_format($shares ?? 0) }}</div>
                                </li>
                            </ul>
                        </div>
                        <div class="potential-investors">
                            <div class="section-title">
                                <h5>Potential Investors</h5>
                            </div>
                            @php
                                // Get top 5 investors based on investment history, rating, or other criteria
                                $topInvestors = \App\Models\Investor::with(['user', 'investments'])
                                    ->where('is_verified', true)
                                    ->where('is_active', true)
                                    ->orderBy('total_investments', 'desc')
                                    ->orderBy('average_rating', 'desc')
                                    ->take(5)
                                    ->get();
                            @endphp
                            
                            @forelse($topInvestors as $investor)
                            <div class="trending-item investor-item">
                                <div class="ti-pic">
                                    @if($investor->profile_picture)
                                        <img src="{{ asset('storage/' . $investor->profile_picture) }}" alt="{{ $investor->user->name ?? 'Investor' }}">
                                    @else
                                        <img src="{{ asset('img/trending/investor-default.jpg') }}" alt="{{ $investor->user->name ?? 'Investor' }}">
                                    @endif
                                </div>
                                <div class="ti-text">
                                    <h6><a href="#">{{ strtoupper($investor->user->name ?? 'Investor') }}</a></h6>
                                    <ul>
                                        <li><i class="fa fa-briefcase"></i> {{ $investor->company_name ?: 'Independent Investor' }}</li>
                                        <li><i class="fa fa-dollar"></i> {{ $investor->investment_range ?: 'Investment Range' }}</li>
                                    </ul>
                                    @if($investor->investment_preferences)
                                        @php
                                            $preferences = $investor->investment_preferences;
                                            // Ensure it's an array and not a JSON string
                                            if (is_string($preferences)) {
                                                $preferences = json_decode($preferences, true);
                                            }
                                            // Filter out null/empty values and ensure it's an array
                                            if (is_array($preferences)) {
                                                $preferences = array_filter($preferences, function($value) {
                                                    return !empty($value) && is_string($value);
                                                });
                                            } else {
                                                $preferences = [];
                                            }
                                        @endphp
                                        @if(count($preferences) > 0)
                                        <div class="investor-preferences">
                                            <small>Interests: {{ Str::limit(implode(', ', $preferences), 40) }}</small>
                                        </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            @empty
                            <!-- Fallback investor suggestions when no real investors exist -->
                            <div class="trending-item investor-item">
                                <div class="ti-pic">
                                    <img src="{{ asset('img/trending/investor-1.jpg') }}" alt="Tech Venture Capital">
                                </div>
                                <div class="ti-text">
                                    <h6><a href="#">TECH VENTURE CAPITAL</a></h6>
                                    <ul>
                                        <li><i class="fa fa-briefcase"></i> Venture Capital Firm</li>
                                        <li><i class="fa fa-dollar"></i> $100K - $2M</li>
                                    </ul>
                                    <div class="investor-preferences">
                                        <small>Interests: AI, Blockchain, Fintech</small>
                                    </div>
                                </div>
                            </div>
                            <div class="trending-item investor-item">
                                <div class="ti-pic">
                                    <img src="{{ asset('img/trending/investor-2.jpg') }}" alt="Innovation Fund">
                                </div>
                                <div class="ti-text">
                                    <h6><a href="#">INNOVATION FUND</a></h6>
                                    <ul>
                                        <li><i class="fa fa-briefcase"></i> Investment Fund</li>
                                        <li><i class="fa fa-dollar"></i> $50K - $1M</li>
                                    </ul>
                                    <div class="investor-preferences">
                                        <small>Interests: IoT, Healthcare, Education</small>
                                    </div>
                                </div>
                            </div>
                            <div class="trending-item investor-item">
                                <div class="ti-pic">
                                    <img src="{{ asset('img/trending/investor-3.jpg') }}" alt="Startup Angels">
                                </div>
                                <div class="ti-text">
                                    <h6><a href="#">STARTUP ANGELS</a></h6>
                                    <ul>
                                        <li><i class="fa fa-briefcase"></i> Angel Network</li>
                                        <li><i class="fa fa-dollar"></i> $25K - $500K</li>
                                    </ul>
                                    <div class="investor-preferences">
                                        <small>Interests: SaaS, Mobile Apps, E-commerce</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="trending-item investor-item">
                            <div class="ti-pic">
                                <img src="{{ asset('img/trending/investor-4.jpg') }}" alt="Green Tech Ventures">
                            </div>
                            <div class="ti-text">
                                <h6><a href="#">GREEN TECH VENTURES</a></h6>
                                <ul>
                                    <li><i class="fa fa-briefcase"></i> Impact Investment</li>
                                    <li><i class="fa fa-dollar"></i> $75K - $1.5M</li>
                                </ul>
                                <div class="investor-preferences">
                                    <small>Interests: Clean Energy, Sustainability</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="trending-item investor-item">
                            <div class="ti-pic">
                                <img src="{{ asset('img/trending/investor-5.jpg') }}" alt="University Fund">
                            </div>
                            <div class="ti-text">
                                <h6><a href="#">UNIVERSITY FUND</a></h6>
                                <ul>
                                    <li><i class="fa fa-briefcase"></i> Academic Investment</li>
                                    <li><i class="fa fa-dollar"></i> $10K - $250K</li>
                                </ul>
                                <div class="investor-preferences">
                                    <small>Interests: Research, Innovation, Students</small>
                                </div>
                            </div>
                        </div>
                        @endforelse
                        
                        <div class="insta-media">
                            <div class="section-title">
                                <h5>Project Media Files</h5>
                            </div>
                            <div class="project-media-grid">
                                @php
                                    $allMediaFiles = [];
                                    $totalMediaCount = 0;
                                    
                                    // Add cover photo if exists
                                    if ($project->cover_photo) {
                                        $allMediaFiles[] = [
                                            'type' => 'image',
                                            'path' => $project->cover_photo,
                                            'name' => 'Cover Photo',
                                            'icon' => 'fa-image'
                                        ];
                                        $totalMediaCount++;
                                    }
                                    
                                    // Add project images if exists
                                    if ($project->images && is_array($project->images)) {
                                        foreach ($project->images as $image) {
                                            if (!empty($image) && is_array($image) && isset($image['path'])) {
                                                $allMediaFiles[] = [
                                                    'type' => 'image',
                                                    'path' => $image['path'],
                                                    'name' => 'Project Image',
                                                    'icon' => 'fa-image'
                                                ];
                                                $totalMediaCount++;
                                            } elseif (!empty($image) && is_string($image)) {
                                                // Handle legacy string format
                                                $allMediaFiles[] = [
                                                    'type' => 'image',
                                                    'path' => $image,
                                                    'name' => 'Project Image',
                                                    'icon' => 'fa-image'
                                                ];
                                                $totalMediaCount++;
                                            }
                                        }
                                    }
                                    
                                    // Add project documents if exists
                                    if ($project->documents && is_array($project->documents)) {
                                        foreach ($project->documents as $document) {
                                            if (!empty($document) && is_array($document) && isset($document['path'])) {
                                                $allMediaFiles[] = [
                                                    'type' => 'document',
                                                    'path' => $document['path'],
                                                    'name' => 'Project Document',
                                                    'icon' => 'fa-file-text'
                                                ];
                                                $totalMediaCount++;
                                            } elseif (!empty($document) && is_string($document)) {
                                                // Handle legacy string format
                                                $allMediaFiles[] = [
                                                    'type' => 'document',
                                                    'path' => $document,
                                                    'name' => 'Project Document',
                                                    'icon' => 'fa-file-text'
                                                ];
                                                $totalMediaCount++;
                                            }
                                        }
                                    }
                                    
                                    // Add project videos if exists
                                    if ($project->videos && is_array($project->videos)) {
                                        foreach ($project->videos as $video) {
                                            if (!empty($video) && is_array($video) && isset($video['path'])) {
                                                $allMediaFiles[] = [
                                                    'type' => 'video',
                                                    'path' => $video['path'],
                                                    'name' => 'Project Video',
                                                    'icon' => 'fa-video-camera'
                                                ];
                                                $totalMediaCount++;
                                            } elseif (!empty($video) && is_string($video)) {
                                                // Handle legacy string format
                                                $allMediaFiles[] = [
                                                    'type' => 'video',
                                                    'path' => $video,
                                                    'name' => 'Project Video',
                                                    'icon' => 'fa-video-camera'
                                                ];
                                                $totalMediaCount++;
                                            }
                                        }
                                    }
                                    
                                    // Add legacy project_images if exists
                                    if ($project->project_images && !$project->cover_photo) {
                                        $allMediaFiles[] = [
                                            'type' => 'image',
                                            'path' => $project->project_images,
                                            'name' => 'Project Image',
                                            'icon' => 'fa-image'
                                        ];
                                        $totalMediaCount++;
                                    }
                                    
                                    // Limit to 8 media files for the gallery display
                                    $displayMediaFiles = array_slice($allMediaFiles, 0, 8);
                                @endphp
                                
                                @forelse($displayMediaFiles as $index => $mediaFile)
                                    <div class="media-file-card" onclick="openMediaFile('{{ asset('storage/' . $mediaFile['path']) }}', '{{ $mediaFile['name'] }} {{ $index + 1 }}', '{{ $mediaFile['type'] }}')">
                                        @if($mediaFile['type'] === 'image')
                                            <img src="{{ asset('storage/' . $mediaFile['path']) }}" 
                                                 alt="{{ $mediaFile['name'] }} {{ $index + 1 }}"
                                                 class="media-thumbnail">
                                        @else
                                            <div class="media-placeholder {{ $mediaFile['type'] }}-placeholder">
                                                <i class="fa {{ $mediaFile['icon'] }}"></i>
                                                <span>{{ pathinfo($mediaFile['path'], PATHINFO_EXTENSION) }}</span>
                                            </div>
                                        @endif
                                        <div class="media-file-info">
                                            <i class="fa {{ $mediaFile['icon'] }}"></i>
                                            <span class="media-type">{{ ucfirst($mediaFile['type']) }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <!-- Show placeholder when no media files are available -->
                                    <div class="no-media-placeholder">
                                        <i class="fa fa-folder-open"></i>
                                        <p>No media files uploaded yet</p>
                                        <small>Upload images, documents, or videos to showcase your project</small>
                                    </div>
                                @endforelse
                            </div>
                            
                            @if($totalMediaCount > 0)
                            <div class="gallery-info">
                                <p class="media-count">{{ $totalMediaCount }} {{ Str::plural('file', $totalMediaCount) }} available</p>
                                @if($totalMediaCount > 8)
                                    <p class="media-more">+{{ $totalMediaCount - 8 }} more files available</p>
                                @endif
                            </div>
                            @endif
                        </div>
                        <div class="best-of-post">
                            <div class="section-title">
                                <h5>Top Rated Projects</h5>
                            </div>
                            <div class="bp-item">
                                <div class="bp-loader">
                                    <div class="loader-circle-wrap">
                                        <div class="loader-circle">
                                            <span class="circle-progress-1" data-cpid="id-1" data-cpvalue="95"
                                                data-cpcolor="#c20000"></span>
                                            <div class="review-point">9.5</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bp-text">
                                    <h6><a href="#">AI-Powered Healthcare Platform</a></h6>
                                    <ul>
                                        <li><i class="fa fa-clock-o"></i> {{ date('M d, Y', strtotime('-1 week')) }}</li>
                                        <li><i class="fa fa-comment-o"></i> 25</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="bp-item">
                                <div class="bp-loader">
                                    <div class="loader-circle-wrap">
                                        <div class="loader-circle">
                                            <span class="circle-progress-1" data-cpid="id-2" data-cpvalue="85"
                                                data-cpcolor="#c20000"></span>
                                            <div class="review-point">8.5</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bp-text">
                                    <h6><a href="#">Sustainable Energy Management System</a></h6>
                                    <ul>
                                        <li><i class="fa fa-clock-o"></i> {{ date('M d, Y', strtotime('-2 weeks')) }}</li>
                                        <li><i class="fa fa-comment-o"></i> 18</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="bp-item">
                                <div class="bp-loader">
                                    <div class="loader-circle-wrap">
                                        <div class="loader-circle">
                                            <span class="circle-progress-1" data-cpid="id-3" data-cpvalue="80"
                                                data-cpcolor="#c20000"></span>
                                            <div class="review-point">8.0</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bp-text">
                                    <h6><a href="#">Blockchain Supply Chain Solution</a></h6>
                                    <ul>
                                        <li><i class="fa fa-clock-o"></i> {{ date('M d, Y', strtotime('-3 weeks')) }}</li>
                                        <li><i class="fa fa-comment-o"></i> 22</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="bp-item">
                                <div class="bp-loader">
                                    <div class="loader-circle-wrap">
                                        <div class="loader-circle">
                                            <span class="circle-progress-1" data-cpid="id-4" data-cpvalue="75"
                                                data-cpcolor="#c20000"></span>
                                            <div class="review-point">7.5</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bp-text">
                                    <h6><a href="#">Smart City IoT Platform</a></h6>
                                    <ul>
                                        <li><i class="fa fa-clock-o"></i> {{ date('M d, Y', strtotime('-4 weeks')) }}</li>
                                        <li><i class="fa fa-comment-o"></i> 16</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="subscribe-option">
                            <div class="section-title">
                                <h5>Get Project Updates</h5>
                            </div>
                            <p>Stay informed about this project's progress, funding milestones, and development updates.</p>
                            <div class="subscription-info">
                                <div class="info-item">
                                    <i class="fa fa-bell" style="color: #dc2626; margin-right: 10px;"></i>
                                    <span>You'll receive notifications for:</span>
                                </div>
                                <ul style="margin: 15px 0; padding-left: 20px; color: #666;">
                                    <li>Funding milestones and progress</li>
                                    <li>Project development updates</li>
                                    <li>Investor interest and engagement</li>
                                    <li>Important announcements</li>
                                </ul>
                                <div class="subscription-status" style="background: rgba(220, 38, 38, 0.1); border: 1px solid rgba(220, 38, 38, 0.3); border-radius: 8px; padding: 15px; text-align: center;">
                                    <i class="fa fa-check-circle" style="color: #dc2626; font-size: 18px; margin-right: 8px;"></i>
                                    <span style="color: #dc2626; font-weight: 600;">Notifications Enabled</span>
                                    <p style="margin: 8px 0 0 0; font-size: 14px; color: #666;">You'll receive updates via email and platform notifications</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Details Post Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer-section">
        <div class="container">
            <div class="copyright-area">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="ca-text"><p>Copyright &copy; {{ date('Y') }} FutureTech Funders. All rights reserved.</p></div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ca-links">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                            <a href="{{ route('student-projects.index') }}">Projects</a>
                            <a href="{{ route('chat.index') }}">Messages</a>
                            <a href="{{ route('profile.show') }}">Profile</a>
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
            <form class="search-model-form" action="#" method="GET">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search model end -->

    <!-- Project Gallery Lightbox -->
    <div id="projectLightbox" class="lightbox">
        <div class="lightbox-content">
            <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
            <img id="lightboxImage" class="lightbox-image" src="" alt="">
            <div id="lightboxCaption" class="lightbox-caption"></div>
            <div class="lightbox-nav lightbox-prev" onclick="previousImage()">
                <i class="fa fa-chevron-left"></i>
            </div>
            <div class="lightbox-nav lightbox-next" onclick="nextImage()">
                <i class="fa fa-chevron-right"></i>
            </div>
        </div>
    </div>

    <!-- Js Plugins -->
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/circle-progress.min.js') }}"></script>
    <script src="{{ asset('js/jquery.barfiller.js') }}"></script>
    <script src="{{ asset('js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    
            <!-- Comment System JavaScript -->
        <script>
        
        // Global form safety - prevent forms from submitting to wrong URLs
        $(document).ready(function() {
            // Log all forms on the page for debugging
            console.log('Forms found on page:', $('form').length);
            $('form').each(function(index) {
                const form = $(this);
                const formId = form.attr('id') || `form-${index}`;
                const action = form.attr('action') || 'no-action';
                const method = form.attr('method') || 'GET';
                console.log(`Form ${index + 1}: ID="${formId}", Action="${action}", Method="${method}"`);
                
                // Log form details for debugging
                console.log(`Form ${formId}: Action="${action}", Method="${method}"`);
            });
            
            // Prevent any form from submitting to the current page URL (except forms with onsubmit handlers)
            $('form').on('submit', function(e) {
                // Skip forms that have onsubmit attributes (they handle their own submission)
                if ($(this).attr('onsubmit')) {
                    return;
                }
                
                const action = $(this).attr('action');
                const formId = $(this).attr('id') || 'unnamed-form';
                const method = $(this).attr('method') || 'GET';
                console.log(`Form submission attempt: ${formId}, Action: ${action}, Method: ${method}, Current URL: ${window.location.pathname}`);
                
                if (!action || action === '#' || action === window.location.pathname) {
                    e.preventDefault();
                    console.warn('Form submission prevented - missing or invalid action URL');
                    return false;
                }
            });
            
            // Load media files on page load
            loadProjectMedia();
            
            // Cover photo form submission
            $('#cover-photo-form').on('submit', function(e) {
                e.preventDefault();
                updateCoverPhoto();
            });
            
            // Add media form submission
            $('#add-media-form').on('submit', function(e) {
                e.preventDefault();
                addProjectMedia();
            });
            
            // Rating form submission
            $('#rating-form').on('submit', function(e) {
                e.preventDefault();
                submitRating(e);
            });
            
            // Comment form submission is handled by onsubmit attribute in the form
            
            // Reply forms submission is handled by onsubmit attribute in the forms
            
            // Global error handler for form submissions
            $(document).on('submit', 'form', function(e) {
                const form = $(this);
                const action = form.attr('action');
                const method = form.attr('method') || 'GET';
                const formId = form.attr('id') || 'unknown';
                
                console.log('Form submission attempt detected:', {
                    formId: formId,
                    action: action,
                    method: method,
                    currentUrl: window.location.pathname,
                    formHTML: form.prop('outerHTML').substring(0, 200) + '...'
                });
                
                // If form has no action or action is invalid, prevent submission
                if (!action || action === '#' || action === window.location.pathname) {
                    e.preventDefault();
                    console.error('Form submission blocked:', {
                        formId: formId,
                        action: action,
                        method: method,
                        currentUrl: window.location.pathname
                    });
                    
                    // Log the form issue for debugging
                    console.log('Form submission blocked - no valid action found');
                    
                    return false;
                }
            });
            
            // Monitor for dynamically added forms and ensure they have proper actions
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'childList') {
                        mutation.addedNodes.forEach(function(node) {
                            if (node.nodeType === 1 && node.tagName === 'FORM') {
                                const form = $(node);
                                const action = form.attr('action');
                                const formId = form.attr('id') || 'unknown';
                                
                                console.log('New form detected:', {
                                    formId: formId,
                                    action: action,
                                    method: form.attr('method') || 'GET',
                                    formHTML: form.prop('outerHTML').substring(0, 200) + '...'
                                });
                                
                                if (!action || action === '#' || action === window.location.pathname) {
                                    console.log('Dynamically added form needs proper action:', formId);
                                }
                                
                                // Also add a submit handler to this new form
                                form.on('submit', function(e) {
                                    const submitAction = $(this).attr('action');
                                    const submitMethod = $(this).attr('method') || 'GET';
                                    
                                    if (!submitAction || submitAction === '#' || submitAction === window.location.pathname) {
                                        e.preventDefault();
                                        console.error('Dynamic form submission blocked:', {
                                            formId: formId,
                                            action: submitAction,
                                            method: submitMethod,
                                            currentUrl: window.location.pathname
                                        });
                                        return false;
                                    }
                                });
                            }
                        });
                    }
                });
            });
            
            observer.observe(document.body, { childList: true, subtree: true });
            
            // Also check for any existing forms that might have been missed
            setTimeout(function() {
                console.log('Checking for any missed forms...');
                $('form').each(function() {
                    const form = $(this);
                    const action = form.attr('action');
                    const formId = form.attr('id') || 'unknown';
                    
                    if (!action || action === '#' || action === window.location.pathname) {
                        console.log('Missed form needs proper action:', formId);
                    }
                });
            }, 1000);
        });
        
        // Update project cover photo
        function updateCoverPhoto() {
            const formData = new FormData();
            const fileInput = document.getElementById('cover_photo');
            
            if (!fileInput.files[0]) {
                showMessage('Please select a file', 'error');
                return;
            }
            
            const file = fileInput.files[0];
            const tenMB = 10 * 1024 * 1024;
            if (file.size > tenMB) {
                showMessage('Cover photo must be 10MB or less.', 'error');
                return;
            }
            formData.append('cover_photo', file);
            formData.append('_token', '{{ csrf_token() }}');
            
            $.ajax({
                url: '{{ route("projects.media.cover-photo", $project->id) }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        showMessage('Cover photo updated successfully!', 'success');
                        // Update the current cover photo display
                        $('.current-cover').html(`
                            <img src="${response.cover_photo_url}" alt="Current Cover Photo" class="img-thumbnail" style="max-width: 200px;">
                        `);
                        // Clear the form
                        $('#cover-photo-form')[0].reset();
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        showMessage(errors.join(', '), 'error');
                    } else {
                        showMessage('Failed to update cover photo', 'error');
                    }
                }
            });
        }
        
        // Add project media files
        function addProjectMedia() {
            const formData = new FormData();
            const fileInput = document.getElementById('media_files');
            const mediaType = document.getElementById('media_type').value;
            
            if (!fileInput.files.length) {
                showMessage('Please select files', 'error');
                return;
            }
            
            // Add all selected files
            for (let i = 0; i < fileInput.files.length; i++) {
                formData.append('media_files[]', fileInput.files[i]);
            }
            
            formData.append('media_type', mediaType);
            formData.append('_token', '{{ csrf_token() }}');
            
            $.ajax({
                url: '{{ route("projects.media.add", $project->id) }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        showMessage('Media files uploaded successfully!', 'success');
                        // Reload media files
                        loadProjectMedia();
                        // Clear the form
                        $('#add-media-form')[0].reset();
                    }
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        showMessage(errors.join(', '), 'error');
                    } else {
                        showMessage('Failed to upload media files', 'error');
                    }
                }
            });
        }
        
        // Load project media files
        function loadProjectMedia() {
            $.ajax({
                url: '{{ route("projects.media.get", $project->id) }}',
                type: 'GET',
                success: function(response) {
                    displayMediaFiles(response);
                },
                error: function(xhr) {
                    console.error('Failed to load media files');
                }
            });
        }
        
        // Display media files in the container
        function displayMediaFiles(media) {
            const container = $('#media-files-container');
            let html = '';
            
            // Display images
            if (media.images && media.images.length > 0) {
                html += '<div class="media-category mb-3"><h6>🖼️ Images</h6><div class="media-files-grid">';
                media.images.forEach(file => {
                    html += createMediaFileItem(file, 'images');
                });
                html += '</div></div>';
            }
            
            // Display documents
            if (media.documents && media.documents.length > 0) {
                html += '<div class="media-category mb-3"><h6>📄 Documents</h6><div class="media-files-grid">';
                media.documents.forEach(file => {
                    html += createMediaFileItem(file, 'documents');
                });
                html += '</div></div>';
            }
            
            // Display videos
            if (media.videos && media.videos.length > 0) {
                html += '<div class="media-category mb-3"><h6>🎥 Videos</h6><div class="media-files-grid">';
                media.videos.forEach(file => {
                    html += createMediaFileItem(file, 'videos');
                });
                html += '</div></div>';
            }
            
            if (html === '') {
                html = '<p class="text-muted">No media files uploaded yet.</p>';
            }
            
            container.html(html);
        }
        
        // Create media file item HTML
        function createMediaFileItem(file, mediaType) {
            let preview = '';
            
            if (mediaType === 'images') {
                preview = `<img src="${file.url}" alt="Image" class="media-file-preview">`;
            } else if (mediaType === 'videos') {
                preview = `<video src="${file.url}" class="media-file-preview" controls></video>`;
            } else {
                preview = `<div class="media-file-preview" style="background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                    <i class="fa fa-file-o fa-3x text-muted"></i>
                </div>`;
            }
            
            return `
                <div class="media-file-item">
                    ${preview}
                    <div class="media-file-info">
                        <strong>${file.filename}</strong><br>
                        <small>${formatFileSize(file.size)}</small>
                    </div>
                    <div class="media-file-actions">
                        <a href="${file.url}" target="_blank" class="btn btn-primary btn-sm">View</a>
                        <button onclick="removeMediaFile('${file.path}', '${mediaType}')" class="btn btn-danger btn-sm">Delete</button>
                    </div>
                </div>
            `;
        }
        
        // Remove media file
        function removeMediaFile(filePath, mediaType) {
            if (!confirm('Are you sure you want to delete this file?')) {
                return;
            }
            
            $.ajax({
                url: '{{ route("projects.media.remove", $project->id) }}',
                type: 'DELETE',
                data: {
                    file_path: filePath,
                    media_type: mediaType,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        showMessage('File removed successfully!', 'success');
                        loadProjectMedia(); // Reload media files
                    }
                },
                error: function(xhr) {
                    showMessage('Failed to remove file', 'error');
                }
            });
        }
        
        // Format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Show message function (reuse existing one)
        function showMessage(message, type) {
            // You can implement a toast notification system here
            alert(message);
        }
        
        </script>
        
        <script>
        // CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Submit a new comment
        function submitComment(event) {
            event.preventDefault();
            
            const form = event.target;
            const formData = new FormData(form);
            
            $.ajax({
                url: '{{ route("comments.store", $project->id) }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Add the new comment to the page
                        addCommentToPage(response.comment);
                        
                        // Reset the form
                        form.reset();
                        
                        // Update comment count
                        updateCommentCount();
                        
                        // Show success message
                        showMessage('Comment posted successfully!', 'success');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let errorMessage = 'Please fix the following errors:\n';
                        for (let field in errors) {
                            errorMessage += errors[field][0] + '\n';
                        }
                        showMessage(errorMessage, 'error');
                    } else {
                        showMessage('An error occurred while posting your comment.', 'error');
                    }
                }
            });
        }

        // Submit a reply to a comment
        function submitReply(event, commentId) {
            event.preventDefault();
            
            const form = event.target;
            const formData = new FormData(form);
            
            $.ajax({
                url: '{{ route("comments.reply", ":commentId") }}'.replace(':commentId', commentId),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Add the reply to the page
                        addReplyToPage(commentId, response.reply);
                        
                        // Reset the form and hide it
                        form.reset();
                        hideReplyForm(commentId);
                        
                        // Update comment count
                        updateCommentCount();
                        
                        // Show success message
                        showMessage('Reply posted successfully!', 'success');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let errorMessage = 'Please fix the following errors:\n';
                        for (let field in errors) {
                            errorMessage += errors[field][0] + '\n';
                        }
                        showMessage(errorMessage, 'error');
                    } else {
                        showMessage('An error occurred while posting your reply.', 'error');
                    }
                }
            });
        }

        // Delete a comment
        function deleteComment(commentId) {
            if (!confirm('Are you sure you want to delete this comment?')) {
                return;
            }
            
            $.ajax({
                url: '{{ route("comments.destroy", ":commentId") }}'.replace(':commentId', commentId),
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        // Remove the comment from the page
                        $(`[data-comment-id="${commentId}"]`).fadeOut(300, function() {
                            $(this).remove();
                            updateCommentCount();
                        });
                        
                        showMessage('Comment deleted successfully!', 'success');
                    }
                },
                error: function(xhr) {
                    showMessage('An error occurred while deleting the comment.', 'error');
                }
            });
        }

        // Show reply form
        function showReplyForm(commentId) {
            $(`#reply-form-${commentId}`).slideDown(300);
        }

        // Hide reply form
        function hideReplyForm(commentId) {
            $(`#reply-form-${commentId}`).slideUp(300);
        }

        // Add new comment to the page
        function addCommentToPage(comment) {
            const profileImage = comment.user.student && comment.user.student.profile_picture 
                ? `{{ asset('storage/') }}/${comment.user.student.profile_picture}`
                : null;
            const userInitial = comment.user.name ? comment.user.name.charAt(0).toUpperCase() : 'U';
            
            const commentHtml = `
                <div class="dc-item" data-comment-id="${comment.id}">
                    <div class="dc-pic">
                        ${profileImage 
                            ? `<img src="${profileImage}" alt="${comment.user.name}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">`
                            : `<div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px;">${userInitial}</div>`
                        }
                    </div>
                    <div class="dc-text">
                        <h5>
                            ${comment.user.name}
                            ${comment.role ? ` - ${comment.role}` : ''}
                            ${comment.company ? ` (${comment.company})` : ''}
                        </h5>
                        <span class="c-date">${new Date(comment.created_at).toLocaleDateString('en-GB', {day: '2-digit', month: 'short', year: 'numeric'})}</span>
                        <p>${comment.content}</p>
                        <div class="comment-actions">
                            <a href="#" class="reply-btn" onclick="showReplyForm(${comment.id})"><span>Reply</span></a>
                            <a href="#" class="delete-btn" onclick="deleteComment(${comment.id})"><span>Delete</span></a>
                        </div>
                        
                        <!-- Reply Form -->
                        <div class="reply-form" id="reply-form-${comment.id}" style="display: none;">
                            <form action="javascript:void(0)" method="POST" onsubmit="submitReply(event, ${comment.id})">
                                @csrf
                                <textarea name="content" placeholder="Write your reply..." required></textarea>
                                <input type="text" name="role" placeholder="Your Role (Optional)">
                                <input type="text" name="company" placeholder="Company (Optional)">
                                <button type="submit" class="btn btn-danger btn-sm">Post Reply</button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="hideReplyForm(${comment.id})">Cancel</button>
                            </form>
                        </div>
                        
                        <!-- Replies Container -->
                        <div class="replies-container"></div>
                    </div>
                </div>
            `;
            
            // Remove "no comments" message if it exists
            $('.no-comments').remove();
            
            // Add the new comment at the top
            $('#comments-container').prepend(commentHtml);
        }

        // Add reply to the page
        function addReplyToPage(commentId, reply) {
            const profileImage = reply.user.student && reply.user.student.profile_picture 
                ? `{{ asset('storage/') }}/${reply.user.student.profile_picture}`
                : null;
            const userInitial = reply.user.name ? reply.user.name.charAt(0).toUpperCase() : 'U';
            
            const replyHtml = `
                <div class="dc-item reply-item" data-comment-id="${reply.id}">
                    <div class="dc-pic">
                        ${profileImage 
                            ? `<img src="${profileImage}" alt="${reply.user.name}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">`
                            : `<div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px;">${userInitial}</div>`
                        }
                    </div>
                    <div class="dc-text">
                        <h5>
                            ${reply.user.name}
                            ${reply.role ? ` - ${reply.role}` : ''}
                            ${reply.company ? ` (${reply.company})` : ''}
                        </h5>
                        <span class="c-date">${new Date(reply.created_at).toLocaleDateString('en-GB', {day: '2-digit', month: 'short', year: 'numeric'})}</span>
                        <p>${reply.content}</p>
                        <a href="#" class="delete-btn" onclick="deleteComment(${reply.id})"><span>Delete</span></a>
                    </div>
                </div>
            `;
            
            // Add the reply to the replies container
            $(`[data-comment-id="${commentId}"] .replies-container`).append(replyHtml);
        }

        // Update comment count
        function updateCommentCount() {
            const count = $('.dc-item').not('.reply-item').length;
            $('#comment-count').text(count);
        }

        // Show message to user
        function showMessage(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
            
            // Insert alert at the top of the page
            $('body').prepend(alertHtml);
            
            // Auto-remove after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut(300, function() {
                    $(this).remove();
                });
            }, 5000);
        }

        // Rating System Functions
        function updateRatingDisplay(input, displayId) {
            document.getElementById(displayId).textContent = input.value;
        }

        function submitRating(event) {
            event.preventDefault();
            
            const form = event.target;
            const formData = new FormData(form);
            
            $.ajax({
                url: '{{ route("ratings.store", $project->id) }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        showMessage(response.message, 'success');
                        
                        // Update the rating display on the page
                        updateRatingDisplayOnPage();
                        
                        // Update form button text
                        const submitBtn = form.querySelector('button[type="submit"]');
                        submitBtn.textContent = 'Update Rating';
                        
                        // Show delete button if it doesn't exist
                        if (!form.querySelector('.btn-secondary')) {
                            const deleteBtn = document.createElement('button');
                            deleteBtn.type = 'button';
                            deleteBtn.className = 'btn btn-secondary';
                            deleteBtn.onclick = deleteRating;
                            deleteBtn.textContent = 'Delete Rating';
                            form.querySelector('.rating-actions').appendChild(deleteBtn);
                        }
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let errorMessage = 'Please fix the following errors:\n';
                        for (let field in errors) {
                            errorMessage += errors[field][0] + '\n';
                        }
                        showMessage(errorMessage, 'error');
                    } else {
                        showMessage('An error occurred while submitting your rating.', 'error');
                    }
                }
            });
        }

        function deleteRating() {
            if (!confirm('Are you sure you want to delete your rating?')) {
                return;
            }
            
            // Get the user's rating ID (you might need to store this in a data attribute)
            const ratingId = '{{ $project->userRating() ? $project->userRating()->id : "" }}';
            
            if (!ratingId) {
                showMessage('No rating found to delete.', 'error');
                return;
            }
            
            $.ajax({
                url: '{{ route("ratings.destroy", ":ratingId") }}'.replace(':ratingId', ratingId),
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        showMessage('Rating deleted successfully!', 'success');
                        
                        // Reset form to default values
                        resetRatingForm();
                        
                        // Update the rating display on the page
                        updateRatingDisplayOnPage();
                        
                        // Update form button text
                        const submitBtn = document.querySelector('#rating-form button[type="submit"]');
                        submitBtn.textContent = 'Submit Rating';
                        
                        // Remove delete button
                        const deleteBtn = document.querySelector('#rating-form .btn-secondary');
                        if (deleteBtn) {
                            deleteBtn.remove();
                        }
                    }
                },
                error: function(xhr) {
                    showMessage('An error occurred while deleting the rating.', 'error');
                }
            });
        }

        function resetRatingForm() {
            const form = document.getElementById('rating-form');
            const defaultValues = {
                'innovation': 8.5,
                'technical_feasibility': 8.0,
                'market_potential': 7.8,
                'team_capability': 8.5,
                'funding_readiness': 9.0,
                'overall_impact': 8.2,
                'review_comment': ''
            };
            
            for (let field in defaultValues) {
                const input = form.querySelector(`[name="${field}"]`);
                if (input) {
                    input.value = defaultValues[field];
                    updateRatingDisplay(input, `${field.replace('_', '-')}-display`);
                }
            }
        }

        function updateRatingDisplayOnPage() {
            // Refresh the page to show updated ratings
            // Alternatively, you could make an AJAX call to get updated averages
            location.reload();
        }

        // Project Gallery Lightbox Functions
        let currentImageIndex = 0;
        let galleryImages = [];

        function openLightbox(imageSrc, caption) {
            const lightbox = document.getElementById('projectLightbox');
            const lightboxImage = document.getElementById('lightboxImage');
            const lightboxCaption = document.getElementById('lightboxCaption');
            
            // Set the image and caption
            lightboxImage.src = imageSrc;
            lightboxCaption.textContent = caption;
            
            // Show the lightbox
            lightbox.style.display = 'block';
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
            
            // Find the current image index
            const allImages = document.querySelectorAll('.gallery-image');
            galleryImages = Array.from(allImages).map(img => ({
                src: img.src,
                alt: img.alt
            }));
            
            currentImageIndex = galleryImages.findIndex(img => img.src === imageSrc);
        }

        function closeLightbox() {
            const lightbox = document.getElementById('projectLightbox');
            lightbox.style.display = 'none';
            
            // Restore body scroll
            document.body.style.overflow = 'auto';
        }

        function previousImage() {
            if (galleryImages.length > 0) {
                currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
                const lightboxImage = document.getElementById('lightboxImage');
                const lightboxCaption = document.getElementById('lightboxCaption');
                
                lightboxImage.src = galleryImages[currentImageIndex].src;
                lightboxCaption.textContent = galleryImages[currentImageIndex].alt;
            }
        }

        function nextImage() {
            if (galleryImages.length > 0) {
                currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
                const lightboxImage = document.getElementById('lightboxImage');
                const lightboxCaption = document.getElementById('lightboxCaption');
                
                lightboxImage.src = galleryImages[currentImageIndex].src;
                lightboxCaption.textContent = galleryImages[currentImageIndex].alt;
            }
        }

        // Close lightbox when clicking outside the image
        document.addEventListener('DOMContentLoaded', function() {
            const lightbox = document.getElementById('projectLightbox');
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) {
                    closeLightbox();
                }
            });

            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (lightbox.style.display === 'block') {
                    switch(e.key) {
                        case 'Escape':
                            closeLightbox();
                            break;
                        case 'ArrowLeft':
                            previousImage();
                            break;
                        case 'ArrowRight':
                            nextImage();
                            break;
                    }
                }
            });
        });
        
        // Media File Handler Functions
        function openMediaFile(filePath, fileName, fileType) {
            if (fileType === 'image') {
                // For images, use the existing lightbox
                openLightbox(filePath, fileName);
            } else if (fileType === 'document') {
                // For documents, open in new tab or download
                window.open(filePath, '_blank');
            } else if (fileType === 'video') {
                // For videos, open in new tab or show video player
                window.open(filePath, '_blank');
            }
        }
        
        // Dynamic Engagement Statistics
        document.addEventListener('DOMContentLoaded', function() {
            // Animate engagement stats on page load
            animateEngagementStats();
            
            // Add click interactions to engagement stats
            addEngagementInteractions();
            
            // Simulate real-time updates
            startRealTimeUpdates();
        });
        
        function animateEngagementStats() {
            const stats = document.querySelectorAll('.engagement-stat');
            stats.forEach((stat, index) => {
                setTimeout(() => {
                    stat.style.opacity = '0';
                    stat.style.transform = 'translateY(20px)';
                    stat.style.transition = 'all 0.6s ease';
                    
                    setTimeout(() => {
                        stat.style.opacity = '1';
                        stat.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 200);
            });
        }
        
        function addEngagementInteractions() {
            const stats = document.querySelectorAll('.engagement-stat');
            stats.forEach(stat => {
                stat.addEventListener('click', function() {
                    // Add pulse effect on click
                    this.style.transform = 'scale(1.05)';
                    this.style.boxShadow = '0 8px 25px rgba(220, 38, 38, 0.4)';
                    
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                        this.style.boxShadow = 'none';
                    }, 200);
                    
                    // Show tooltip or additional info
                    showEngagementTooltip(this);
                });
            });
        }
        
        function showEngagementTooltip(statElement) {
            // Create tooltip
            const tooltip = document.createElement('div');
            tooltip.style.cssText = `
                position: absolute;
                background: rgba(0,0,0,0.9);
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 12px;
                z-index: 1000;
                pointer-events: none;
                opacity: 0;
                transition: opacity 0.3s ease;
                white-space: nowrap;
            `;
            
            // Get stat type and value
            const label = statElement.querySelector('div[style*="text-transform: uppercase"]').textContent;
            const value = statElement.querySelector('div[style*="font-weight: 700"]').textContent;
            
            tooltip.textContent = `${label}: ${value}`;
            document.body.appendChild(tooltip);
            
            // Position tooltip
            const rect = statElement.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            
            // Show tooltip
            setTimeout(() => tooltip.style.opacity = '1', 10);
            
            // Hide tooltip after 2 seconds
            setTimeout(() => {
                tooltip.style.opacity = '0';
                setTimeout(() => document.body.removeChild(tooltip), 300);
            }, 2000);
        }
        
        function startRealTimeUpdates() {
            // Simulate real-time engagement updates every 30 seconds
            setInterval(() => {
                updateRandomStat();
            }, 30000);
        }
        
        function updateRandomStat() {
            const stats = document.querySelectorAll('.engagement-stat');
            // Skip the likes stat since it's now real data
            const nonLikesStats = Array.from(stats).filter(stat => !stat.id.includes('likes'));
            
            if (nonLikesStats.length === 0) return;
            
            const randomStat = nonLikesStats[Math.floor(Math.random() * nonLikesStats.length)];
            const valueElement = randomStat.querySelector('div[style*="font-weight: 700"]');
            
            if (valueElement) {
                const currentValue = parseInt(valueElement.textContent.replace(/,/g, ''));
                const newValue = currentValue + Math.floor(Math.random() * 3) + 1;
                
                // Animate the update
                valueElement.style.color = '#dc2626';
                valueElement.style.transform = 'scale(1.1)';
                valueElement.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    valueElement.textContent = newValue.toLocaleString();
                    valueElement.style.color = 'white';
                    valueElement.style.transform = 'scale(1)';
                }, 300);
            }
        }
        
        // Funding progress animation
        function animateFundingProgress() {
            const progressBar = document.querySelector('[style*="background: linear-gradient(90deg, #dc2626 0%, #991b1b 100%)"]');
            if (progressBar) {
                progressBar.style.width = '0%';
                setTimeout(() => {
                    progressBar.style.width = progressBar.getAttribute('data-width') || '0%';
                }, 500);
            }
        }
        
        // Initialize funding progress animation when page loads
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(animateFundingProgress, 1000);
        });
        
        // Like functionality
        let isLiked = {{ auth()->check() && $project->userLike() ? 'true' : 'false' }};
        
        // Debug initial state
        console.log('Initial like state:', isLiked);
        console.log('User authenticated:', {{ auth()->check() ? 'true' : 'false' }});
        console.log('Project userLike result:', {{ $project->userLike() ? 'true' : 'false' }});
        
        // Ensure initial state is correct
        if (typeof isLiked !== 'boolean') {
            isLiked = false;
            console.log('Fixed initial state to:', isLiked);
        }
        
        function toggleLike() {
            if (!{{ auth()->check() ? 'true' : 'false' }}) {
                // Show login prompt
                alert('Please log in to like projects');
                return;
            }
            
            const likeIcon = document.getElementById('like-icon');
            const likesCount = document.getElementById('likes-count');
            const likeStatus = document.getElementById('like-status');
            
            // Get current likes count, ensuring it's never negative
            let currentLikes = parseInt(likesCount.textContent.replace(/,/g, '')) || 0;
            currentLikes = Math.max(0, currentLikes);
            
            // Debug logging
            console.log('Current likes:', currentLikes, 'Is liked:', isLiked);
            
            // Optimistic UI update
            if (isLiked) {
                // Unlike - user is currently liking, so we're removing a like
                console.log('Removing like, current count:', currentLikes);
                likeIcon.style.transform = 'scale(0.8)';
                likeIcon.style.background = 'rgba(220, 38, 38, 0.2)';
                likeIcon.querySelector('i').style.color = '#dc2626';
                likeStatus.style.opacity = '0';
                const newCount = Math.max(0, currentLikes - 1);
                likesCount.textContent = newCount.toLocaleString();
                console.log('New count after unlike:', newCount);
            } else {
                // Like - user is not currently liking, so we're adding a like
                console.log('Adding like, current count:', currentLikes);
                likeIcon.style.transform = 'scale(1.2)';
                likeIcon.style.background = 'rgba(220, 38, 38, 0.4)';
                likeIcon.querySelector('i').style.color = '#ffffff';
                likeStatus.style.opacity = '1';
                const newCount = currentLikes + 1;
                likesCount.textContent = newCount.toLocaleString();
                console.log('New count after like:', newCount);
            }
            
            // Reset icon animation
            setTimeout(() => {
                likeIcon.style.transform = 'scale(1)';
                likeIcon.style.background = isLiked ? 'rgba(220, 38, 38, 0.2)' : 'rgba(220, 38, 38, 0.4)';
                likeIcon.querySelector('i').style.color = isLiked ? '#dc2626' : '#ffffff';
            }, 200);
            
            // Make API call
            fetch('{{ route("projects.like", $project) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    isLiked = !isLiked;
                    
                    // Success animation
                    if (isLiked) {
                        // Like success - add sparkle effect
                        likeIcon.style.boxShadow = '0 0 20px rgba(220, 38, 38, 0.8)';
                        setTimeout(() => {
                            likeIcon.style.boxShadow = 'none';
                        }, 1000);
                    }
                    
                    // Update engagement rate
                    updateEngagementRate();
                } else {
                    // Revert optimistic update on error
                    if (isLiked) {
                        likeStatus.style.opacity = '1';
                        likesCount.textContent = (parseInt(likesCount.textContent.replace(/,/g, '')) + 1).toLocaleString();
                        likeIcon.style.background = 'rgba(220, 38, 38, 0.4)';
                        likeIcon.querySelector('i').style.color = '#ffffff';
                    } else {
                        likeStatus.style.opacity = '0';
                        likesCount.textContent = (parseInt(likesCount.textContent.replace(/,/g, '')) - 1).toLocaleString();
                        likeIcon.style.background = 'rgba(220, 38, 38, 0.2)';
                        likeIcon.querySelector('i').style.color = '#dc2626';
                    }
                    isLiked = !isLiked;
                    alert(data.message || 'Error updating like');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Revert optimistic update on error
                if (isLiked) {
                    likeStatus.style.opacity = '1';
                    likesCount.textContent = (parseInt(likesCount.textContent.replace(/,/g, '')) + 1).toLocaleString();
                    likeIcon.style.background = 'rgba(220, 38, 38, 0.4)';
                    likeIcon.querySelector('i').style.color = '#ffffff';
                } else {
                    likeStatus.style.opacity = '0';
                    likesCount.textContent = (parseInt(likesCount.textContent.replace(/,/g, '')) - 1).toLocaleString();
                    likeIcon.style.background = 'rgba(220, 38, 38, 0.2)';
                    likeIcon.querySelector('i').style.color = '#dc2626';
                }
                isLiked = !isLiked;
                alert('Error updating like. Please try again.');
            });
        }
        
        function updateEngagementRate() {
            const views = {{ $views }};
            const likes = parseInt(document.getElementById('likes-count').textContent.replace(/,/g, ''));
            const comments = {{ $comments }};
            const shares = {{ $shares }};
            
            if (views > 0) {
                const engagementRate = ((likes + comments + shares) / views * 100).toFixed(1);
                // Update engagement rate display if it exists
                const engagementRateElement = document.querySelector('[style*="Engagement Rate"]');
                if (engagementRateElement) {
                    engagementRateElement.textContent = engagementRate + '%';
                }
            }
        }
    </script>
</body>

</html>
</html>