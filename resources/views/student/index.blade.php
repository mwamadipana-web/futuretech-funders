<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Discover talented students at FutureTech Funders. Connect with innovative young minds working on cutting-edge projects and ideas.">
    <meta name="keywords" content="students, innovation, projects, young entrepreneurs, tech students, FutureTech Funders">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FutureTech Funders | Our Students</title>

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

        .student-card {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
            height: 100%;
            position: relative;
        }
        /* Unified card design */
        .u-card{background:#0f0f0f;border:1px solid #222;border-radius:24px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.25)}
        .u-card-top{background:#fff;padding:20px 20px 14px;text-align:center}
        .u-avatar{width:72px;height:72px;border-radius:50%;object-fit:cover;border:4px solid #eee;box-shadow:0 3px 8px rgba(0,0,0,.12)}
        .u-avatar-ph{width:72px;height:72px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#f2f2f2;color:#555;font-weight:800;border:4px solid #eee;box-shadow:0 3px 8px rgba(0,0,0,.12)}
        .u-name{margin:10px 0 2px;color:#111;font-weight:800}
        .u-sub{margin:0;color:#666;font-size:13px}
        .u-socials{display:flex;gap:10px;justify-content:center;margin-top:10px}
        .u-socials i{background:#fff;border:1px solid #eee;width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;color:#555}
        .u-card-bottom{background:#1b1b1b;padding:16px;color:#e5e7eb}
        .u-section-title{color:#9ca3af;font-size:12px;margin:0 0 8px}
        .u-pills{display:flex;gap:10px;flex-wrap:wrap}
        .u-pill{background:#2a2a2a;color:#fff;border:1px solid #333;border-radius:12px;padding:6px 10px;font-size:12px}
        
        .col-lg-6 {
            margin-bottom: 30px;
        }
        
        .row {
            margin-left: -15px;
            margin-right: -15px;
        }
        
        .col-lg-6 {
            padding-left: 15px;
            padding-right: 15px;
        }
        
        .student-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 0, 0, 0.1), rgba(0, 0, 0, 0.3));
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }
        
        .student-card:hover::before {
            opacity: 1;
        }
        
        .student-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255, 0, 0, 0.2);
        }
        
        .student-image {
            position: relative;
            height: 200px;
            overflow: hidden;
            z-index: 2;
        }
        
        .student-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to bottom, transparent, rgba(26, 26, 26, 0.3), rgba(26, 26, 26, 0.7), rgba(45, 45, 45, 0.95));
            z-index: 2;
        }
        
        .student-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .student-card:hover .student-image img {
            transform: scale(1.05);
        }
        
        .student-rating {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #ff0000, #cc0000);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
            z-index: 3;
        }
        
        .student-rating i {
            color: #ffd700;
        }
        
        .student-details {
            padding: 20px;
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            color: white;
            position: relative;
            z-index: 2;
        }
        
        .student-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .student-header h5 {
            color: white;
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }
        
        .student-level {
            background: linear-gradient(135deg, #ff0000, #cc0000);
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .student-university {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            color: #cccccc;
            font-size: 14px;
        }
        
        .student-university i {
            color: #ff0000;
        }
        
        .student-features {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        
        .feature {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: #cccccc;
        }
        
        .feature i {
            color: #ff0000;
            font-size: 14px;
        }
        
        .feature:not(:last-child)::after {
            content: '|';
            color: #444;
            margin-left: 10px;
        }
        
        @media (max-width: 768px) {
            .student-features {
                flex-direction: column;
                gap: 5px;
            }
            
            .feature:not(:last-child)::after {
                display: none;
            }
        }
        /* Welcome-like UI additions */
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
        .students-hero {
            padding: 48px 16px;
            background: radial-gradient(1200px 400px at 50% -80px, rgba(125,73,248,0.2), transparent 60%), #0f0f0f;
            border-bottom: 1px solid #1f1f1f;
            text-align: center;
        }
        .students-hero h3 { color: #e5e7eb; font-size: 32px; margin: 0 0 10px; }
        .students-hero p { color: #9ca3af; margin: 0 0 14px; }

        @keyframes bg-btn {
          0%{background-position:10% 0%}
          50%{background-position:91% 100%}
          100%{background-position:10% 0%}
        }

        @media screen and (min-width: 640px) {
          .students-hero h3 { font-size: 34px; }
          .btn-primary { margin-top: 16px; }
        }

        @media screen and (min-width: 1024px) {
          .students-hero h3 { font-size: 42px; }
          .students-hero p { font-size: 18px; }
        }

        /* Welcome hero styles */
        .hero { padding: 0 16px; min-height: 70vh; display: flex; flex-direction: column; justify-content: center; position: relative; gap: 24px; }
        #engine-bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; }
        .wrap-images, .wrap-content { position: relative; z-index: 1; }
        .wrap-images { overflow: hidden; display: none; align-items: center; position: relative; }
        .wrap-images::before, .wrap-images::after { content: ""; position: absolute; z-index: 20; width: 60%; height: 100%; }
        .wrap-images::before { background: linear-gradient(-90deg, rgba(19,19,32,0.00) 6.38%, #131320 100%); }
        .wrap-images::after { right: 0; background: linear-gradient(90deg, rgba(19,19,32,0.00) 6.38%, #131320 100%); }
        .row-images { flex-shrink: 0; display: flex; gap: 16px; animation: h-scroll 10s linear infinite; }
        .row-images img:first-child { margin-left: 16px; }
        .row-images img { height: 150px; border-radius: 8px; opacity: 0.8; }
        .wrap-content { display: flex; flex-direction: column; align-items: center; gap: 24px; }
        .main-title { margin: 0; font-size: 24px; font-weight: 400; text-align: center; line-height: 130%; color: var(--surface-100); }
        .main-title strong { color: var(--primary-100); }
        .description-hero { margin: 0; font-size: 18px; line-height: 130%; text-align: center; color: var(--surface-300); }
        @keyframes h-scroll { from { transform: translateX(0) } to { transform: translateX(-100%) } }
        @media screen and (min-height: 540px) { .wrap-images { display: flex; } }
        @media screen and (min-width: 640px) { .hero { gap: 32px; } .main-title { font-size: 34px; } .description-hero { font-size: 20px; } .btn-primary { margin-top: 16px; } }
        @media screen and (min-width: 1024px) { .row-images img { height: 200px; } .main-title { font-size: 42px; } .description-hero { font-size: 24px; } }
    </style>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Removed navbar/header for students page -->

    <!-- Hero Section (identical structure to welcome) -->
    <section class="hero">
      <div id="engine-bg"></div>
      <div class="wrap-images">
        <div class="row-images">
          <img src="{{ asset('prototype (1).jpg') }}" alt="">
          <img src="{{ asset('prototype (2).jpg') }}" alt="">
          <img src="{{ asset('prototype (3).jpg') }}" alt="">
          <img src="{{ asset('prototype (4).jpg') }}" alt="">
        </div>
        <div class="row-images">
          <img src="{{ asset('prototype (1).jpg') }}" alt="">
          <img src="{{ asset('prototype (2).jpg') }}" alt="">
          <img src="{{ asset('prototype (3).jpg') }}" alt="">
          <img src="{{ asset('prototype (4).jpg') }}" alt="">
        </div>
    </div>
      <div class="wrap-content">
        <h1 class="main-title">Browse brilliant students. <strong>Match, mentor, invest.</strong></h1>
        <p class="description-hero">Discover talent across universities and connect with future founders.</p>
        <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
                <a class="btn-primary" href="{{ route('students.index') }}">All Students</a>
                <a class="btn-primary" href="{{ route('student-projects.index') }}">Explore Projects</a>
            </div>
        </div>
    </section>

    <!-- Students Grid Section Begin (Welcome-like) -->
    <section class="categories-grid-section spad">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 students-grid">
                        @forelse($students as $student)
                            <div class="col">
                                <a href="{{ route('students.show', $student) }}" style="text-decoration: none; color: inherit; display:block; height:100%;">
                                    <div class="u-card h-100">
                                        <div class="u-card-top">
                                            @if($student->profile_picture)
                                                <img class="u-avatar" src="{{ asset('storage/' . $student->profile_picture) }}" alt="{{ $student->first_name }} {{ $student->last_name }}">
                                            @else
                                                <div class="u-avatar-ph">{{ strtoupper(mb_substr($student->first_name,0,1)) }}{{ strtoupper(mb_substr($student->last_name,0,1)) }}</div>
                                            @endif
                                            <h6 class="u-name">{{ $student->first_name }} {{ $student->last_name }}</h6>
                                            <p class="u-sub">{{ $student->education_level ?: 'Student' }}</p>
                                            <div class="u-socials">
                                                <i class="fa fa-graduation-cap"></i>
                                                <i class="fa fa-university"></i>
                                            </div>
                                        </div>
                                        <div class="u-card-bottom">
                                            <p class="u-section-title">Skills</p>
                                            <div class="u-pills">
                                                @php
                                                    $skills = is_array($student->skills) ? $student->skills : (is_string($student->skills) && strlen($student->skills) ? array_filter(array_map('trim', explode(',', $student->skills))) : []);
                                                @endphp
                                                @foreach(array_slice($skills,0,4) as $skill)
                                                    <span class="u-pill">{{ $skill }}</span>
                                                @endforeach
                                            </div>
                                            <div class="u-section-title" style="margin-top:10px;">Study</div>
                                            <div class="u-pills">
                                                <span class="u-pill">{{ \Illuminate\Support\Str::limit($student->field_of_study, 22) }}</span>
                                                <span class="u-pill">{{ $student->university }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center">
                                    <h4 style="color:#e5e7eb">No students found</h4>
                                    <p style="color:#9ca3af">Check back later for available students.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    @if($students->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $students->onEachSide(1)->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- Students Grid Section End -->

    

    <!-- Sign Up Section Begin -->
    <div class="signup-section">
        <div class="signup-close"><i class="fa fa-close"></i></div>
        <div class="signup-text">
            <div class="container">
                <div class="signup-title">
                    <h2>Sign up</h2>
                    <p>Fill out the form below to recieve a free and confidential</p>
                </div>
                <form action="#" class="signup-form">
                    <div class="sf-input-list">
                        <input type="text" class="input-value" placeholder="User Name*">
                        <input type="text" class="input-value" placeholder="Password">
                        <input type="text" class="input-value" placeholder="Confirm Password">
                        <input type="text" class="input-value" placeholder="Email Address">
                        <input type="text" class="input-value" placeholder="Full Name">
                    </div>
                    <div class="radio-check">
                        <label for="rc-agree">I agree with the term & conditions
                            <input type="checkbox" id="rc-agree">
                            <span class="checkbox"></span>
                        </label>
                    </div>
                    <button type="submit"><span>REGISTER NOW</span></button>
                </form>
            </div>
        </div>
    </div>
    <!-- Sign Up Section End -->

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
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/circle-progress.min.js') }}"></script>
    <script src="{{ asset('js/jquery.barfiller.js') }}"></script>
    <script src="{{ asset('js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <!-- Three.js background for hero -->
    <script type="module">
        import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.158.0/build/three.module.js';
        import { GLTFLoader } from 'https://cdn.jsdelivr.net/npm/three@0.158.0/examples/jsm/loaders/GLTFLoader.js';
        const container = document.getElementById('engine-bg');
        if (container) {
            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 100);
            camera.position.set(0, 1.2, 3.2);
            const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            renderer.setSize(container.clientWidth, container.clientHeight);
            renderer.outputColorSpace = THREE.SRGBColorSpace;
            container.appendChild(renderer.domElement);
            scene.add(new THREE.HemisphereLight(0xffffff, 0x222233, 0.7));
            const key = new THREE.DirectionalLight(0xffeeee, 1.0); key.position.set(2,3,2); scene.add(key);
            const rim = new THREE.PointLight(0x7D49F8, 0.8, 10); rim.position.set(-2,1,-2); scene.add(rim);
            let model = new THREE.Mesh(
              new THREE.TorusKnotGeometry(0.8, 0.25, 200, 32),
              new THREE.MeshStandardMaterial({ color: 0x8e5cfb, metalness: 0.7, roughness: 0.25, emissive: 0x120a2a, emissiveIntensity: 0.5 })
            );
            scene.add(model);
            let mixer; let replaced = false;
            const loader = new GLTFLoader();
            const MODEL_URL = 'https://raw.githubusercontent.com/KhronosGroup/glTF-Sample-Models/master/2.0/GearboxAssy/glTF/GearboxAssy.gltf';
            loader.load(MODEL_URL, (gltf) => {
                scene.remove(model); model = gltf.scene; model.scale.set(0.007, 0.007, 0.007); model.rotation.set(0, Math.PI * 0.2, 0); scene.add(model); replaced = true;
                if (gltf.animations?.length) { mixer = new THREE.AnimationMixer(model); gltf.animations.forEach(clip => mixer.clipAction(clip).play()); }
            }, undefined, () => {/* keep fallback */});
            const target = new THREE.Vector2();
            window.addEventListener('mousemove', (e) => { target.set((e.clientX / window.innerWidth) * 2 - 1, (e.clientY / window.innerHeight) * 2 - 1); });
            function onResize(){ const w = container.clientWidth, h = container.clientHeight; camera.aspect = w / h; camera.updateProjectionMatrix(); renderer.setSize(w, h); }
            window.addEventListener('resize', onResize); onResize();
            const clock = new THREE.Clock();
            (function tick(){ const dt = clock.getDelta(); const t = clock.getElapsedTime(); if (mixer) mixer.update(dt); if (model) { model.rotation.y += (replaced ? 0.12 : 0.18) * dt; model.position.y = Math.sin(t * 0.8) * 0.05; } camera.position.x += (target.x * 0.3 - camera.position.x) * 0.05; camera.position.y += (-target.y * 0.1 + 1.2 - camera.position.y) * 0.05; camera.lookAt(0,0,0); renderer.render(scene, camera); requestAnimationFrame(tick); })();
        }
    </script>
</body>

</html>