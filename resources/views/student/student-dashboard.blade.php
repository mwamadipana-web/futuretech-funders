@php
    use Illuminate\Support\Str;
    
    // Helper function to generate SVG placeholder
    function generateAvatar($name, $size = 40) {
        $initial = strtoupper(substr($name, 0, 1));
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 ' . $size . ' ' . $size . '" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="' . ($size/2) . '" cy="' . ($size/2) . '" r="' . ($size/2) . '" fill="#10b981"/>
            <text x="50%" y="50%" font-family="Arial, sans-serif" font-size="' . ($size/2.5) . '" fill="#ffffff" text-anchor="middle" dy=".3em">' . $initial . '</text>
        </svg>';
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Student Dashboard - FutureTech Funders</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link href="{{ asset('favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-bg: #000000;
            --secondary-bg: #1a1a1a;
            --card-bg: #2a2a2a;
            --accent-blue: #dc2626;
            --accent-cyan: #dc2626;
            --accent-green: #dc2626;
            --accent-red: #dc2626;
            --accent-red-light: #ef4444;
            --accent-red-dark: #b91c1c;
            --text-primary: #ffffff;
            --text-secondary: #e0e0e0;
            --text-muted: #a0a0a0;
            --border-color: #404040;
            --hover-bg: #404040;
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


        /* Main Layout */
        .main-layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(64, 64, 64, 0.3);
            padding: 0;
            position: fixed;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s ease;
            top: 0;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(64, 64, 64, 0.3);
            margin-bottom: 1rem;
        }

        .sidebar.collapsed .sidebar-header {
            padding: 2rem 1rem;
            text-align: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1rem;
        }

        .sidebar.collapsed .logo-section {
            justify-content: center;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: #dc2626;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .logo-text {
            font-size: 1.1rem;
            font-weight: 700;
            color: white;
        }

        .sidebar.collapsed .logo-text {
            display: none;
        }

        .team-plan {
            font-size: 0.8rem;
            color: #a0a0a0;
            margin-top: 4px;
        }

        .sidebar.collapsed .team-plan {
            display: none;
        }

        .sidebar-nav {
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #e0e0e0;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link:hover {
            background: rgba(220, 38, 38, 0.1);
            color: white;
        }

        .nav-link.active {
            background: #dc2626;
            color: white;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .nav-text {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .sidebar.collapsed .nav-text {
            display: none;
        }

        .nav-badge {
            background: #22c55e;
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: auto;
        }

        .sidebar.collapsed .nav-badge {
            display: none;
        }


        .user-profile {
            margin: 1rem;
            padding: 1rem;
            background: rgba(64, 64, 64, 0.3);
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar.collapsed .user-profile {
            justify-content: center;
            padding: 0.5rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-avatar-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dc2626;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .user-info {
            flex: 1;
        }

        .sidebar.collapsed .user-info {
            display: none;
        }

        .user-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: white;
            margin-bottom: 2px;
        }

        .user-plan {
            font-size: 0.8rem;
            color: #a0a0a0;
        }

        .user-menu {
            color: #a0a0a0;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .sidebar.collapsed .user-menu {
            display: none;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid rgba(64, 64, 64, 0.3);
        }

        .last-deployed {
            font-size: 0.8rem;
            color: #a0a0a0;
        }

        .last-deployed-label {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .last-deployed-value {
            color: #e0e0e0;
            font-weight: 500;
        }

        .sidebar.collapsed .last-deployed {
            text-align: center;
        }

        .sidebar.collapsed .last-deployed-label {
            display: none;
        }

        .sidebar-toggle {
            position: fixed;
            top: 20px;
            left: 280px;
            width: 24px;
            height: 24px;
            background: #dc2626;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            z-index: 1001;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar.collapsed + .sidebar-toggle {
            left: 80px;
        }

        .sidebar-toggle:hover {
            background: #b91c1c;
        }

        .last-deployed {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .last-deployed-label {
            display: block;
            margin-bottom: 0.25rem;
        }

        .last-deployed-value {
            color: var(--text-primary);
            font-weight: 500;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 2rem;
            background-color: var(--primary-bg);
            margin-left: 280px;
            transition: margin-left 0.3s ease;
        }

        .main-content.collapsed {
            margin-left: 80px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .sort-dropdown {
            padding: 0.5rem 1rem;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-primary);
            font-size: 0.875rem;
        }

        .btn-primary {
            background-color: var(--accent-blue);
            color: white;
            border: 1px solid var(--accent-blue);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        /* Environment Cards */
        .environment-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .environment-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .environment-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-dot.green {
            background-color: var(--accent-green);
        }

        .status-dot.red {
            background-color: var(--accent-red);
        }

        .environment-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-right: 0.5rem;
        }

        .default-tag {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--accent-blue);
            padding: 0.125rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .environment-details {
            display: flex;
            gap: 2rem;
            margin-left: 2rem;
        }

        .detail-item {
            font-size: 0.875rem;
        }

        .detail-label {
            color: var(--text-muted);
            margin-right: 0.5rem;
        }

        .detail-value {
            color: var(--text-primary);
            font-weight: 500;
        }

        .environment-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background-color: var(--hover-bg);
            color: var(--text-primary);
        }

        .btn-icon {
            background-color: transparent;
            border: none;
            color: var(--text-secondary);
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-icon:hover {
            background-color: var(--hover-bg);
            color: var(--text-primary);
        }

        .last-deployed-info {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-left: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-nav {
                display: none;
            }

            .main-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                position: fixed;
                top: 80px;
                left: -100%;
                transition: left 0.3s ease;
                z-index: 1001;
            }

            .sidebar.open {
                left: 0;
            }

            .main-content {
                padding: 1rem;
                margin-left: 0;
            }

            .environment-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .environment-actions {
                width: 100%;
                justify-content: space-between;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--secondary-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
        }

        /* DataTables Masternode-Style Theme */
        .dataTables_wrapper {
            color: var(--text-primary);
            background: transparent;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-bg) 100%);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: var(--accent-red);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1), 0 4px 12px rgba(0, 0, 0, 0.15);
            background: linear-gradient(135deg, var(--secondary-bg) 0%, var(--card-bg) 100%);
        }

        .dataTables_wrapper .dataTables_length select:hover,
        .dataTables_wrapper .dataTables_filter input:hover {
            border-color: var(--accent-red);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Professional Pagination Styling */
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 2rem;
            text-align: center;
            padding: 0.75rem 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            background: #1a1a1a;
            border: 1px solid #404040;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        /* Force black pagination buttons - override DataTables defaults */
        .dataTables_wrapper .dataTables_paginate a,
        .dataTables_wrapper .dataTables_paginate span {
            background: #000000 !important;
            background-color: #000000 !important;
            color: #ffffff !important;
            border: 1px solid #404040 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button:active,
        .dataTables_wrapper .dataTables_paginate .paginate_button:focus {
            background: #000000 !important;
            background-color: #000000 !important;
            border: 1px solid #404040 !important;
            border-color: #404040 !important;
            color: #ffffff !important;
            border-radius: 20px !important;
            padding: 0.5rem 1rem !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-weight: 600 !important;
            font-size: 0.875rem !important;
            transition: all 0.3s ease !important;
            position: relative !important;
            text-decoration: none !important;
            min-width: 40px !important;
            height: 36px !important;
            box-shadow: none !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #1a1a1a !important;
            background-color: #1a1a1a !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #000000 !important;
            background-color: #000000 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            background: #333333 !important;
            background-color: #333333 !important;
            border-color: #555555 !important;
            color: #888888 !important;
            cursor: not-allowed !important;
            opacity: 1 !important;
        }

        /* Table Container with Card Style */
        .table-container {
            background-color: var(--secondary-bg);
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            padding: 0.5rem;
        }

        .table {
            background-color: transparent;
            border: none;
            margin: 0;
            width: 100% !important;
            table-layout: fixed;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--secondary-bg) 0%, rgba(71, 85, 105, 0.2) 100%);
            border-bottom: 2px solid var(--accent-green);
            color: var(--text-primary);
            font-weight: 700;
            padding: 0.875rem 1rem;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.8px;
            position: relative;
            text-align: left;
        }

        .table thead th:first-child {
            border-top-left-radius: 12px;
        }

        .table thead th:last-child {
            border-top-right-radius: 12px;
        }

        .table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-green), var(--accent-cyan));
        }

        .table tbody td {
            border-bottom: 1px solid rgba(71, 85, 105, 0.2);
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            vertical-align: middle;
            transition: all 0.3s ease;
            background-color: var(--secondary-bg);
            line-height: 1.4;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            position: relative;
            background-color: var(--secondary-bg);
        }

        .table tbody tr:nth-child(even) {
            background-color: rgba(71, 85, 105, 0.1);
        }

        .table tbody tr:nth-child(even) td {
            background-color: rgba(71, 85, 105, 0.1);
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(6, 182, 212, 0.1) 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .table tbody tr:hover td {
            color: var(--text-primary);
            background: transparent;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Action Buttons */
        .btn-table-action {
            background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-bg) 100%);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            padding: 0.5rem 0.875rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            margin: 0.25rem 0.5rem 0.25rem 0;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 100px;
            justify-content: center;
        }

        .btn-table-action:hover {
            background: linear-gradient(135deg, var(--accent-green) 0%, var(--accent-cyan) 100%);
            color: white;
            border-color: var(--accent-green);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-table-action.btn-primary {
            background: linear-gradient(135deg, var(--accent-green) 0%, var(--accent-cyan) 100%);
            border-color: var(--accent-green);
            color: white;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
        }

        .btn-table-action.btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        /* Status Indicators */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-radius: 25px;
            font-size: 0.875rem;
            font-weight: 600;
            min-width: 100px;
            justify-content: center;
        }

        .status-indicator.active {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: var(--accent-green);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .status-indicator.inactive {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: var(--accent-red);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--accent-green);
            animation: pulse 2s infinite;
        }

        .status-dot.inactive {
            background-color: var(--accent-red);
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        /* Compatibility Badges */
        .compatibility-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            border-radius: 25px;
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 80px;
            justify-content: center;
        }

        .compatibility-badge.high {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
            color: var(--accent-green);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .compatibility-badge.medium {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(245, 158, 11, 0.05) 100%);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .compatibility-badge.low {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: var(--accent-red);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Profile Images */
        .profile-image {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 3px solid var(--accent-green);
            object-fit: cover;
            margin-right: 1rem;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
        }

        /* Badge Styles */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 16px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0.125rem 0.25rem 0.125rem 0;
            display: inline-block;
        }

        .badge.bg-secondary {
            background: linear-gradient(135deg, var(--secondary-bg) 0%, var(--card-bg) 100%) !important;
            color: var(--text-primary) !important;
            border: 1px solid var(--border-color);
        }

        .badge.bg-info {
            background: linear-gradient(135deg, var(--accent-cyan) 0%, var(--accent-blue) 100%) !important;
            color: white !important;
        }

        /* Table Responsive */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        /* Column Width Distribution */
        .table th:nth-child(1),
        .table td:nth-child(1) {
            width: 25%; /* Name column */
        }

        .table th:nth-child(2),
        .table td:nth-child(2) {
            width: 15%; /* Company column */
        }

        .table th:nth-child(3),
        .table td:nth-child(3) {
            width: 20%; /* Expertise/Focus Areas column */
        }

        .table th:nth-child(4),
        .table td:nth-child(4) {
            width: 15%; /* Experience/Investment Stage column */
        }

        .table th:nth-child(5),
        .table td:nth-child(5) {
            width: 10%; /* Status/Investment Range column */
        }

        .table th:nth-child(6),
        .table td:nth-child(6) {
            width: 10%; /* Compatibility column */
        }

        .table th:nth-child(7),
        .table td:nth-child(7) {
            width: 5%; /* Actions column for mentors */
        }

        .table th:nth-child(8),
        .table td:nth-child(8) {
            width: 5%; /* Actions column for investors */
        }

        /* DataTables Info */
        .dataTables_info {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
            margin-top: 1.5rem;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-bg) 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .dataTables_info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-red) 0%, var(--accent-red-light) 100%);
        }

        /* Loading State */
        .dataTables_processing {
            background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-bg) 100%);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
        }

        /* Dashboard Charts and Cards */
        .dashboard-card {
            background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-bg) 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .dashboard-card h3 {
            color: var(--text-primary);
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dashboard-card h3 i {
            color: var(--accent-red);
        }

        /* Chatbot styles */
        .chatbot-hero {
            background: radial-gradient( circle at 20% 20%, rgba(220,38,38,0.15), transparent 60% ),
                        linear-gradient(135deg, rgba(0,0,0,0.6), rgba(0,0,0,0.3));
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
        }
        .chat-input-bar {
            background:#000; border:1px solid #333; border-radius:14px; padding:8px 12px; display:flex; align-items:center; gap:8px;
        }
        .chat-input-bar input { flex:1; background:transparent; border:none; color:#fff; outline:none; padding:10px; }
        .quick-chip { background:#111; border:1px solid #333; color:#ddd; padding:10px 14px; border-radius:12px; display:inline-flex; align-items:center; gap:8px; }

        .stat-card {
            background: linear-gradient(135deg, var(--card-bg) 0%, var(--secondary-bg) 100%);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-red), var(--accent-red-light));
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-label {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card .stat-change {
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            display: inline-block;
        }

        .stat-change.positive {
            background: rgba(220, 38, 38, 0.1);
            color: var(--accent-red);
        }

        .stat-change.negative {
            background: rgba(239, 68, 68, 0.1);
            color: var(--accent-red);
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 1rem;
        }

        .chart-container canvas {
            max-height: 300px;
        }

        .gauge-container {
            position: relative;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gauge-value {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .gauge-score {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .gauge-label {
            color: var(--text-muted);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .gauge-badge {
            background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-light) 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 0.5rem;
        }

        .mini-chart {
            width: 60px;
            height: 60px;
            margin: 0 auto;
        }

        .list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .list-item:hover {
            background: rgba(220, 38, 38, 0.05);
        }

        .list-item:last-child {
            border-bottom: none;
        }

        .list-item-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .list-item-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-red) 0%, var(--accent-red-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.875rem;
        }

        .list-item-details h4 {
            color: var(--text-primary);
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .list-item-details p {
            color: var(--text-muted);
            font-size: 0.75rem;
            margin: 0;
        }

        .list-item-value {
            text-align: right;
        }

        .list-item-value .value {
            color: var(--text-primary);
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .list-item-value .label {
            color: var(--text-muted);
            font-size: 0.75rem;
        }
    </style>
</head>

<body>
    <div class="app-container">

        <!-- Main Layout -->
        <div class="main-layout">
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="logo-section">
                        <div class="logo-icon">F</div>
                        <div>
                            <div class="logo-text">FutureTech Funders</div>
                            <div class="team-plan">Student Plan</div>
                        </div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <div class="nav-item">
                        <a href="#" class="nav-link active" data-section="dashboard">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="#" class="nav-link" data-section="mentors">
                            <i class="fas fa-user-tie"></i>
                            <span class="nav-text">Mentors</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="#" class="nav-link" data-section="investors">
                            <i class="fas fa-hand-holding-usd"></i>
                            <span class="nav-text">Investors</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="#" class="nav-link" data-section="projects">
                            <i class="fas fa-code"></i>
                            <span class="nav-text">My Projects</span>
                        </a>
                    </div>

                    <div class="nav-item">
                        <a href="#" class="nav-link" data-section="chatbot">
                            <i class="fas fa-robot"></i>
                            <span class="nav-text">Chatbot</span>
                        </a>
                    </div>
                </nav>


                <!-- User Profile -->
                <div class="user-profile">
                    @if(Auth::user()->student && Auth::user()->student->profile_picture)
                        <img class="user-avatar" src="{{ asset('storage/' . Auth::user()->student->profile_picture) }}" alt="{{ Auth::user()->name }}">
                    @else
                        <div class="user-avatar-placeholder">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-plan">Student Plan</div>
                    </div>
                    <i class="fas fa-ellipsis-v user-menu"></i>
                </div>

                <!-- Sidebar Footer -->
                <div class="sidebar-footer">
                    <div class="last-deployed">
                        <span class="last-deployed-label">LAST ACTIVITY</span>
                        <span class="last-deployed-value">{{ now()->format('D, M jS, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Sidebar Toggle Button -->
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-chevron-left"></i>
            </button>

                    <!-- Main Content -->
            <div class="main-content">
                <!-- Content Header -->
                <div class="content-header">
                    <h1 class="page-title" id="page-title">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </h1>
                    <div class="header-actions" id="header-actions">
                        <select class="sort-dropdown">
                            <option>Sort by Most Recent</option>
                            <option>Sort by Compatibility</option>
                            <option>Sort by Name</option>
                        </select>
                        <a href="{{ route('matchmaking.index') }}" class="btn-primary">Find Matches</a>
                        <a href="{{ route('profile.edit') }}" class="btn-secondary">Manage Profile</a>
                    </div>
                </div>

                <!-- Dynamic Content Container -->
                <div id="dynamic-content">
                    <!-- Dashboard Stats with Charts -->
                    <div class="environment-list" id="dashboard-content">
                        <!-- Statistics Cards Row -->
                        <div class="row mb-4">
                            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #dc2626, #b91c1c);">
                                        <i class="fas fa-users text-white"></i>
                                </div>
                                    <div class="stat-value">{{ $statistics['total_matches'] ?? 0 }}</div>
                                    <div class="stat-label">Total Matches</div>
                                    
                                </div>
                                </div>
                            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                                        <i class="fas fa-handshake text-white"></i>
                            </div>
                                    <div class="stat-value">{{ $statistics['active_connections'] ?? 0 }}</div>
                                    <div class="stat-label">Active Connections</div>
                                    
                        </div>
                        </div>
                            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #dc2626, #b91c1c);">
                                        <i class="fas fa-lightbulb text-white"></i>
                        </div>
                                    <div class="stat-value">{{ $userProjects ?? 0 }}</div>
                                    <div class="stat-label">Projects Created</div>
                                    
                    </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3 mb-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                                        <i class="fas fa-file-alt text-white"></i>
                        </div>
                                    <div class="stat-value">{{ $statistics['average_score'] ?? 0 }}%</div>
                                    <div class="stat-label">Success Rate</div>
                                    
                    </div>
                            </div>
                            <div class="col mb-3">
                                <div class="stat-card">
                                    <div class="stat-icon" style="background: linear-gradient(135deg, #dc2626, #b91c1c);">
                                        <i class="fas fa-folder text-white"></i>
                        </div>
                                    <div class="stat-value">{{ $investors->count() + $mentors->count() }}</div>
                                    <div class="stat-label">Total Network</div>
                                    <div class="stat-change positive">+15%</div>
                        </div>
                        </div>
                    </div>

                        <!-- Charts Row -->
                        <div class="row mb-4 d-flex align-items-stretch">
                            <!-- Match Score Gauge -->
                            <div class="col-md-4 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-chart-pie"></i> Match Score</h3>
                                    <div class="gauge-container flex-grow-1 d-flex align-items-center justify-content-center">
                                        <canvas id="matchScoreGauge"></canvas>
                                        <div class="gauge-value">
                                            <div class="gauge-score">{{ $statistics['average_score'] ?? 0 }}</div>
                                            <div class="gauge-label">Score</div>
                                            <div class="gauge-badge">High</div>
                                </div>
                </div>
            </div>
                            </div>

                            <!-- Monthly Activity Chart -->
                            <div class="col-md-8 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-chart-line"></i> Monthly Activity</h3>
                                    <div class="chart-container flex-grow-1">
                                        <canvas id="monthlyActivityChart"></canvas>
                        </div>
                    </div>
                        </div>
                    </div>

                        <!-- Investor Preferences Radar Chart Row -->
                        <div class="row mb-4 d-flex align-items-stretch">
                            <!-- Investor Preferences Radar Chart -->
                            <div class="col-md-6 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-chart-area"></i> Investor Preferences</h3>
                                    <div class="chart-container flex-grow-1">
                                        <canvas id="investorPreferencesChart"></canvas>
                                </div>
                                </div>
                                </div>

                            <!-- Investment Stage Distribution -->
                            <div class="col-md-6 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-chart-bar"></i> Investment Stages</h3>
                                    <div class="chart-container flex-grow-1">
                                        <canvas id="investmentStagesChart"></canvas>
                            </div>
                        </div>
                        </div>
                    </div>

                        <!-- Investment Focus and Range Charts Row -->
                        <div class="row mb-4 d-flex align-items-stretch">
                            <!-- Investment Focus Chart -->
                            <div class="col-md-6 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-chart-pie"></i> Investment Focus Areas</h3>
                                    <div class="chart-container flex-grow-1">
                                        <canvas id="investmentFocusChart"></canvas>
                                </div>
                                </div>
                                </div>

                            <!-- Investment Range Chart -->
                            <div class="col-md-6 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-chart-bar"></i> Investment Ranges</h3>
                                    <div class="chart-container flex-grow-1">
                                        <canvas id="investmentRangeChart"></canvas>
                            </div>
                        </div>
                        </div>
                        </div>

                        <!-- Network Distribution and Top Connections -->
                        <div class="row mb-4 d-flex align-items-stretch">
                            <!-- Network Distribution -->
                            <div class="col-md-4 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-chart-doughnut"></i> Network Distribution</h3>
                                    <div class="chart-container flex-grow-1">
                                        <canvas id="networkDistributionChart"></canvas>
                                    </div>
                            </div>
                        </div>

                            <!-- Top Connections -->
                            <div class="col-md-8 mb-4 d-flex">
                                <div class="dashboard-card d-flex flex-column w-100">
                                    <h3><i class="fas fa-users"></i> Top Connections</h3>
                                    <div class="list-container flex-grow-1">
                                        @if($recentMatches && is_array($recentMatches) && count($recentMatches) > 0)
                                            @foreach(array_slice($recentMatches, 0, 5) as $match)
                                            <div class="list-item">
                                                <div class="list-item-info">
                                                    <div class="list-item-avatar">
                                                        {{ substr($match['name'], 0, 1) }}
                                    </div>
                                                    <div class="list-item-details">
                                                        <h4>{{ $match['name'] }}</h4>
                                                        <p>{{ ucfirst($match['user_type']) }}</p>
                                    </div>
                                    </div>
                                                <div class="list-item-value">
                                                    <div class="value">{{ $match['compatibility_score'] }}%</div>
                                                    <div class="label">Match Score</div>
                                </div>
                            </div>
                                            @endforeach
                                        @else
                                            <div class="list-item">
                                                <div class="list-item-info">
                                                    <div class="list-item-avatar">N</div>
                                                    <div class="list-item-details">
                                                        <h4>No matches yet</h4>
                                                        <p>Start connecting with mentors and investors</p>
                            </div>
                            </div>
                                                <div class="list-item-value">
                                                    <div class="value">0%</div>
                                                    <div class="label">Match Score</div>
                        </div>
                                    </div>
                                        @endif
                                    </div>
                                    </div>
                                </div>
                            </div>

                        <!-- Recent Activity Table -->
                        <div class="row">
                            <div class="col-12">
                                <div class="dashboard-card">
                                    <h3><i class="fas fa-table"></i> Recent Activity</h3>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Type</th>
                                                    <th>Description</th>
                                                    <th>Status</th>
                                                    <th>Score</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($recentMatches && is_array($recentMatches) && count($recentMatches) > 0)
                                                    @foreach(array_slice($recentMatches, 0, 10) as $match)
                                                    <tr>
                                                        <td>{{ \Carbon\Carbon::parse($match['created_at'])->format('M d, Y') }}</td>
                                                        <td>
                                                            <span class="badge bg-info">{{ ucfirst($match['user_type']) }}</span>
                                                        </td>
                                                        <td>New match with {{ $match['name'] }}</td>
                                                        <td>
                                                            <span class="badge bg-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <span class="compatibility-badge {{ $match['compatibility_score'] >= 85 ? 'high' : ($match['compatibility_score'] >= 75 ? 'medium' : 'low') }}">
                                                                {{ $match['compatibility_score'] }}%
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted">No recent activity</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                    <!-- End Dashboard Content -->

                    <!-- Projects Content (Hidden by default) -->
                    <div class="environment-list" id="projects-content" style="display: none;">
                        <div class="table-container">
                            <!-- Export buttons for projects table -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-project-diagram"></i> My Projects</h5>
                                <div class="btn-group">
                                    <a href="{{ route('student.export.excel') }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </a>
                                    <a href="{{ route('student.export.csv') }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-file-csv"></i> Export CSV
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover" id="projectsTable">
                                    <thead>
                                        <tr>
                                            <th>Project</th>
                                            <th>Status</th>
                                            <th>Progress</th>
                                            <th>Category</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($projects as $project)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="profile-image me-3">
                                                        <i class="fas fa-code"></i>
                                    </div>
                                                    <div>
                                                        <div class="fw-bold mb-1">{{ $project->title ?? 'Untitled Project' }}</div>
                                                        <div class="text-muted small">{{ Str::limit($project->description ?? 'No description', 50) }}</div>
                                    </div>
                                    </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statusClass = match($project->status) {
                                                        'active' => 'success',
                                                        'draft' => 'warning',
                                                        'completed' => 'info',
                                                        'paused' => 'secondary',
                                                        default => 'secondary'
                                                    };
                                                @endphp
                                                <span class="badge bg-{{ $statusClass }}">{{ ucfirst($project->status ?? 'Draft') }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $progress = $project->progress ?? 0;
                                                    $progressClass = $progress >= 80 ? 'success' : ($progress >= 50 ? 'warning' : 'danger');
                                                @endphp
                                                <div class="progress" style="width: 80px; height: 8px;">
                                                    <div class="progress-bar bg-{{ $progressClass }}" role="progressbar" style="width: {{ $progress }}%"></div>
                                </div>
                                                <small class="text-muted">{{ $progress }}%</small>
                                            </td>
                                            <td>
                                                @if($project->category)
                                                    @php
                                                        $categories = is_array($project->category) ? $project->category : [$project->category];
                                                    @endphp
                                                    @foreach($categories as $category)
                                                        <span class="badge bg-info me-1">{{ $category }}</span>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">Not specified</span>
                                                @endif
                                            </td>
                                            <td>{{ $project->created_at ? $project->created_at->format('M d, Y') : 'N/A' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('projects.show', $project->id) }}" class="btn-table-action btn-primary" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('projects.edit', $project->id) }}" class="btn-table-action btn-secondary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn-table-action btn-danger" onclick="deleteProject({{ $project->id }})" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                </button>
                            </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-folder-open fa-3x mb-3"></i>
                                                    <h5>No projects found</h5>
                                                    <p>You haven't created any projects yet.</p>
                                                    <a href="/student-projects/create" class="btn btn-primary">
                                                        <i class="fas fa-plus"></i> Create Your First Project
                                                    </a>
                            </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                                    </div>
                    <!-- End Projects Content -->
                    <!-- Mentors Content (Hidden by default) -->
                    <div class="environment-list" id="mentors-content" style="display: none;">
                        <div class="table-container">
                            <!-- Export buttons for mentors table -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-users"></i> Available Mentors</h5>
                                <div class="btn-group">
                                    <a href="{{ route('student.export.excel') }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </a>
                                    <a href="{{ route('student.export.csv') }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-file-csv"></i> Export CSV
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="mentorsTable" class="table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Company</th>
                                            <th>Expertise</th>
                                            <th>Experience</th>
                                            <th>Status</th>
                                            <th>Compatibility</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($mentors as $mentor)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $mentor->profile_picture ?? generateAvatar($mentor->first_name . ' ' . $mentor->last_name, 48) }}" 
                                                         alt="{{ $mentor->first_name }} {{ $mentor->last_name }}" 
                                                         class="profile-image">
                                                    <div>
                                                        <div class="fw-bold text-white mb-1">{{ $mentor->first_name }} {{ $mentor->last_name }}</div>
                                                        <small class="text-muted">{{ $mentor->job_title }}</small>
                                    </div>
                                    </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $mentor->company_name ?? 'N/A' }}</div>
                                            </td>
                                            <td>
                                                @if($mentor->areas_of_expertise)
                                                    @php
                                                        $expertises = is_array($mentor->areas_of_expertise) 
                                                            ? $mentor->areas_of_expertise 
                                                            : json_decode($mentor->areas_of_expertise, true);
                                                    @endphp
                                                    @if(is_array($expertises) && count($expertises) > 0)
                                                        @foreach(array_slice($expertises, 0, 2) as $expertise)
                                                            <span class="badge bg-secondary">{{ $expertise }}</span>
                                                        @endforeach
                                                        @if(count($expertises) > 2)
                                                            <span class="text-muted">+{{ count($expertises) - 2 }} more</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">Not specified</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-semibold mb-1">{{ $mentor->years_of_experience ?? 'N/A' }} years</div>
                                                <small class="text-muted">{{ $mentor->availability ?? 'Flexible' }}</small>
                                            </td>
                                            <td>
                                                <div class="status-indicator active">
                                                    <div class="status-dot"></div>
                                                    <span>Active</span>
                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $compatibility = rand(70, 95); // Mock compatibility score
                                                @endphp
                                                <span class="compatibility-badge {{ $compatibility >= 85 ? 'high' : ($compatibility >= 75 ? 'medium' : 'low') }}">
                                                    {{ $compatibility }}%
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn-table-action btn-primary" onclick="sendMessage({{ $mentor->user_id }})">
                                                    <i class="fas fa-envelope"></i> Message
                                </button>
                                                <button class="btn-table-action" onclick="viewProfile({{ $mentor->id }}, 'mentor')">
                                                    <i class="fas fa-user"></i> Profile
                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- End Mentors Content -->

                    <!-- Investors Content (Hidden by default) -->
                    <div class="environment-list" id="investors-content" style="display: none;">
                        <div class="table-container">
                            <!-- Export buttons for investors table -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0"><i class="fas fa-briefcase"></i> Available Investors</h5>
                                <div class="btn-group">
                                    <a href="{{ route('student.export.excel') }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </a>
                                    <a href="{{ route('student.export.csv') }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-file-csv"></i> Export CSV
                                    </a>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="investorsTable" class="table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Company</th>
                                            <th>Focus Areas</th>
                                            <th>Investment Stage</th>
                                            <th>Investment Range</th>
                                            <th>Status</th>
                                            <th>Compatibility</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($investors as $investor)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $investor->profile_picture ?? generateAvatar($investor->first_name . ' ' . $investor->last_name, 48) }}" 
                                                         alt="{{ $investor->first_name }} {{ $investor->last_name }}" 
                                                         class="profile-image">
                                                    <div>
                                                        <div class="fw-bold text-white mb-1">{{ $investor->first_name }} {{ $investor->last_name }}</div>
                                                        <small class="text-muted">{{ $investor->job_title }}</small>
                                    </div>
                                    </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $investor->company_name ?? 'N/A' }}</div>
                                            </td>
                                            <td>
                                                @if($investor->investment_focus)
                                                    @php
                                                        $focuses = is_array($investor->investment_focus) 
                                                            ? $investor->investment_focus 
                                                            : json_decode($investor->investment_focus, true);
                                                    @endphp
                                                    @if(is_array($focuses) && count($focuses) > 0)
                                                        @foreach(array_slice($focuses, 0, 2) as $focus)
                                                            <span class="badge bg-secondary">{{ $focus }}</span>
                                                        @endforeach
                                                        @if(count($focuses) > 2)
                                                            <span class="text-muted">+{{ count($focuses) - 2 }} more</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">Not specified</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($investor->investment_stage)
                                                    @php
                                                        $stages = is_array($investor->investment_stage) 
                                                            ? $investor->investment_stage 
                                                            : json_decode($investor->investment_stage, true);
                                                    @endphp
                                                    @if(is_array($stages) && count($stages) > 0)
                                                        @foreach($stages as $stage)
                                                            <span class="badge bg-info">{{ $stage }}</span>
                                                        @endforeach
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">Not specified</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-semibold mb-1">{{ $investor->investment_range ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $investor->total_investments ?? 0 }} investments</small>
                                            </td>
                                            <td>
                                                <div class="status-indicator {{ $investor->is_active ? 'active' : 'inactive' }}">
                                                    <div class="status-dot {{ $investor->is_active ? '' : 'inactive' }}"></div>
                                                    <span>{{ $investor->is_active ? 'Active' : 'Inactive' }}</span>
                                    </div>
                                            </td>
                                            <td>
                                                @php
                                                    $compatibility = rand(70, 95); // Mock compatibility score
                                                @endphp
                                                <span class="compatibility-badge {{ $compatibility >= 85 ? 'high' : ($compatibility >= 75 ? 'medium' : 'low') }}">
                                                    {{ $compatibility }}%
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn-table-action btn-primary" onclick="sendMessage({{ $investor->user_id }})">
                                                    <i class="fas fa-envelope"></i> Message
                                </button>
                                                <button class="btn-table-action" onclick="sendPitch({{ $investor->user_id }})">
                                                    <i class="fas fa-paper-plane"></i> Send Pitch
                                </button>
                                                <button class="btn-table-action" onclick="viewProfile({{ $investor->id }}, 'investor')">
                                                    <i class="fas fa-user"></i> Profile
                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>
                    <!-- End Investors Content -->

                    <!-- Chatbot Content (Hidden by default) -->
                    <div class="environment-list" id="chatbot-content" style="display: none;">
                        <div class="dashboard-card" style="background: #0e0e0e; border:1px solid #333;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3 class="m-0"><i class="fas fa-robot"></i> Chatbot</h3>
                                <button id="chatbot-clear" class="btn-primary">New conversation</button>
                            </div>
                            <div class="chatbot-hero mb-3">
                                <h2 style="font-weight:800; margin-bottom:8px;">Welcome back {{ auth()->user()->name ?? 'there' }}!</h2>
                                <p style="color:#a0a0a0; margin-bottom:16px;">What do you want to explore today?</p>
                                <div class="chat-input-bar">
                                    <i class="fas fa-pen-nib" style="color:#dc2626"></i>
                                    <input id="chatbot-input" type="text" placeholder="Tell us about your goals...">
                                    <button id="chatbot-send" class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4 mb-2"><div class="quick-chip"><i class="fas fa-search"></i> Search mentors</div></div>
                                <div class="col-md-4 mb-2"><div class="quick-chip"><i class="fas fa-layer-group"></i> Select investors</div></div>
                                <div class="col-md-4 mb-2"><div class="quick-chip"><i class="fas fa-calculator"></i> Funding estimate</div></div>
                            </div>
                            <div id="chatbot-window" style="height: 420px; overflow-y: auto; background:#0b0b0b; border:1px solid #333; border-radius:12px; padding:12px;"></div>
                        </div>
                    </div>
                </div>
                <!-- End Dynamic Content Container -->
            </div>
        </div>
        <!-- Main Layout End -->
    </div>
    <!-- App Container End -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JavaScript -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <!-- Dynamic Content Script -->
    <script>
        let mentorsTable, investorsTable;

        $(document).ready(function() {
            // Initialize DataTables
            initializeDataTables();
            
            // Sidebar toggle functionality
            $('#sidebarToggle').on('click', function() {
                const sidebar = $('#sidebar');
                const mainContent = $('.main-content');
                const toggleIcon = $(this).find('i');
                
                sidebar.toggleClass('collapsed');
                mainContent.toggleClass('collapsed');
                
                // Update toggle icon
                if (sidebar.hasClass('collapsed')) {
                    toggleIcon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                } else {
                    toggleIcon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                }
            });
            
            
            // Handle sidebar navigation clicks
            $('.nav-link[data-section]').on('click', function(e) {
                e.preventDefault();
                
                const section = $(this).data('section');
                
                // Remove active class from all nav links
                $('.nav-link').removeClass('active');
                
                // Add active class to clicked link
                $(this).addClass('active');
                
                // Hide all content sections
                $('#dynamic-content .environment-list').hide();
                
                // Show the selected content section
                $('#' + section + '-content').show();
                
                // Update page title and header actions based on section
                updatePageHeader(section);
                
                // Redraw DataTables when switching to their sections
                if (section === 'mentors' && mentorsTable) {
                    mentorsTable.columns.adjust().responsive.recalc();
                } else if (section === 'investors' && investorsTable) {
                    investorsTable.columns.adjust().responsive.recalc();
                }
            });
        });

        function initializeDataTables() {
            // Initialize Mentors DataTable
            mentorsTable = $('#mentorsTable').DataTable({
                responsive: true,
                pageLength: 5,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                order: [[5, 'desc']], // Sort by compatibility score (now column 5)
                columnDefs: [
                    { orderable: false, targets: [6] }, // Actions column
                    { className: "text-center", targets: [4, 5, 6] } // Center status, compatibility and actions
                ],
                language: {
                    search: "Search mentors:",
                    lengthMenu: "Show _MENU_ mentors per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ mentors",
                    infoEmpty: "No mentors available",
                    infoFiltered: "(filtered from _MAX_ total mentors)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                initComplete: function() {
                    // Add custom styling after initialization
                    $('.dataTables_filter input').attr('placeholder', 'Search mentors...');
                }
            });

            // Initialize Investors DataTable
            investorsTable = $('#investorsTable').DataTable({
                responsive: true,
                pageLength: 5,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                order: [[6, 'desc']], // Sort by compatibility score (now column 6)
                columnDefs: [
                    { orderable: false, targets: [7] }, // Actions column
                    { className: "text-center", targets: [5, 6, 7] } // Center status, compatibility and actions
                ],
                language: {
                    search: "Search investors:",
                    lengthMenu: "Show _MENU_ investors per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ investors",
                    infoEmpty: "No investors available",
                    infoFiltered: "(filtered from _MAX_ total investors)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                initComplete: function() {
                    // Add custom styling after initialization
                    $('.dataTables_filter input').attr('placeholder', 'Search investors...');
                }
            });
        }

        // Action functions
        function sendMessage(userId) {
            // Simple approach: redirect to chat with user parameter
            // The chat controller should handle starting/finding the conversation
            window.location.href = `{{ route('chat.index') }}?user=${userId}`;
        }

        function sendPitch(userId) {
            // Redirect to chat with the specific user for pitch
            window.location.href = `{{ route('chat.index') }}?user=${userId}&type=pitch`;
        }

        function viewProfile(id, type) {
            // Redirect to profile view
            if (type === 'mentor') {
                window.location.href = `/mentors/${id}`;
            } else if (type === 'investor') {
                window.location.href = `/investors/${id}`;
            }
        }

        function updatePageHeader(section) {
            const pageTitle = $('#page-title');
            const headerActions = $('#header-actions');
            
            switch(section) {
                case 'dashboard':
                    pageTitle.html('<i class="fas fa-tachometer-alt"></i> Dashboard');
                    headerActions.html(`
                        <select class="sort-dropdown">
                            <option>Sort by Most Recent</option>
                            <option>Sort by Compatibility</option>
                            <option>Sort by Name</option>
                        </select>
                        <a href="{{ route('matchmaking.index') }}" class="btn-primary">Find Matches</a>
                    `);
                    break;
                    
                case 'projects':
                    pageTitle.html('<i class="fas fa-code"></i> My Projects');
                    headerActions.html(`
                        <select class="sort-dropdown">
                            <option>Sort by Most Recent</option>
                            <option>Sort by Status</option>
                            <option>Sort by Progress</option>
                        </select>
                        <a href="{{ route('projects.create') }}" class="btn-primary">Create Project</a>
                    `);
                    // Initialize projects DataTable
                    setTimeout(function() {
                        initializeProjectsDataTable();
                    }, 100);
                    break;
                    
                case 'matches':
                    pageTitle.html('<i class="fas fa-users"></i> Find Matches');
                    headerActions.html(`
                        <select class="sort-dropdown">
                            <option>Sort by Compatibility</option>
                            <option>Sort by Most Recent</option>
                            <option>Sort by Name</option>
                        </select>
                        <a href="{{ route('matchmaking.index') }}" class="btn-primary">View All Matches</a>
                    `);
                    break;
                    
                case 'profile':
                    pageTitle.html('<i class="fas fa-user"></i> Profile Details');
                    headerActions.html(`
                        <a href="{{ route('student.profile') }}" class="btn-primary">Edit Profile</a>
                    `);
                    break;
                    
                case 'messages':
                    pageTitle.html('<i class="fas fa-comments"></i> Messages');
                    headerActions.html(`
                        <select class="sort-dropdown">
                            <option>Sort by Most Recent</option>
                            <option>Sort by Unread</option>
                            <option>Sort by Name</option>
                        </select>
                        <a href="{{ route('conversations.index') }}" class="btn-primary">New Message</a>
                    `);
                    break;
                    
                case 'mentors':
                    pageTitle.html('<i class="fas fa-user-tie"></i> Mentors');
                    headerActions.html(`
                        <select class="sort-dropdown">
                            <option>Sort by Compatibility</option>
                            <option>Sort by Experience</option>
                            <option>Sort by Expertise</option>
                        </select>
                        <a href="#" class="btn-primary">Find More Mentors</a>
                    `);
                    break;
                    
                case 'investors':
                    pageTitle.html('<i class="fas fa-hand-holding-usd"></i> Investors');
                    headerActions.html(`
                        <select class="sort-dropdown">
                            <option>Sort by Compatibility</option>
                            <option>Sort by Investment Stage</option>
                            <option>Sort by Focus Area</option>
                        </select>
                        <a href="#" class="btn-primary">Find More Investors</a>
                    `);
                    break;
                    
                case 'chatbot':
                    pageTitle.html('<i class="fas fa-robot"></i> Chatbot');
                    headerActions.html(`
                        <button id="chatbot-clear" class="btn-primary">New conversation</button>
                    `);
                    break;
            }
        }

        // Initialize Projects DataTable
        function initializeProjectsDataTable() {
            if ($.fn.DataTable && $('#projectsTable').length) {
                projectsTable = $('#projectsTable').DataTable({
                    responsive: true,
                    pageLength: 5,
                    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                    order: [[4, 'desc']], // Sort by created date
                    columnDefs: [
                        { orderable: false, targets: [5] }, // Actions column
                        { className: "text-center", targets: [1, 2, 5] } // Center status, progress and actions
                    ],
                    language: {
                        search: "Search projects:",
                        lengthMenu: "Show _MENU_ projects per page",
                        info: "Showing _START_ to _END_ of _TOTAL_ projects",
                        infoEmpty: "No projects available",
                        infoFiltered: "(filtered from _MAX_ total projects)",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Previous"
                        }
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                         '<"row"<"col-sm-12"tr>>' +
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    initComplete: function() {
                        // Add custom styling after initialization
                        $('.dataTables_filter input').attr('placeholder', 'Search projects...');
                    }
                });
            }
        }

        // Initialize Dashboard Charts
        function initializeDashboardCharts() {
            // Match Score Gauge
            const gaugeCtx = document.getElementById('matchScoreGauge');
            if (gaugeCtx) {
                new Chart(gaugeCtx, {
                    type: 'doughnut',
                    data: {
                        datasets: [{
                            data: [{{ $statistics['average_score'] ?? 0 }}, {{ 100 - ($statistics['average_score'] ?? 0) }}],
                            backgroundColor: [
                                'rgba(220, 38, 38, 0.8)',
                                'rgba(64, 64, 64, 0.2)'
                            ],
                            borderWidth: 0,
                            cutout: '75%'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Monthly Activity Chart
            const activityCtx = document.getElementById('monthlyActivityChart');
            if (activityCtx) {
                @php
                    $monthlyData = [];
                    $monthlyLabels = [];
                    
                    // Get data for the last 12 months
                    for ($i = 11; $i >= 0; $i--) {
                        $date = \Carbon\Carbon::now()->subMonths($i);
                        $monthlyLabels[] = $date->format('M');
                        
                        // Count total activity for the month (users + projects + matches)
                        $userCount = \App\Models\User::whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->count();
                            
                        $projectCount = \App\Models\Project::whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->count();
                            
                        // Get match count from matches table directly
                        $matchCount = \DB::table('matches')
                            ->whereYear('created_at', $date->year)
                            ->whereMonth('created_at', $date->month)
                            ->count();
                            
                        // Total activity (weighted: users=1, projects=2, matches=3)
                        $totalActivity = $userCount + ($projectCount * 2) + ($matchCount * 3);
                        $monthlyData[] = $totalActivity;
                    }
                @endphp
                
                new Chart(activityCtx, {
                    type: 'line',
                    data: {
                        labels: [
                            @foreach($monthlyLabels as $label)
                                '{{ $label }}',
                            @endforeach
                        ],
                        datasets: [{
                            label: 'Platform Activity',
                            data: [
                                @foreach($monthlyData as $data)
                                    {{ $data }},
                                @endforeach
                            ],
                            borderColor: 'rgba(220, 38, 38, 1)',
                            backgroundColor: 'rgba(220, 38, 38, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: 'rgba(220, 38, 38, 1)',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(64, 64, 64, 0.2)'
                                },
                                ticks: {
                                    color: 'rgba(160, 160, 160, 1)'
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(64, 64, 64, 0.2)'
                                },
                                ticks: {
                                    color: 'rgba(160, 160, 160, 1)'
                                }
                            }
                        }
                    }
                });
            }

            // Network Distribution Chart
            const networkCtx = document.getElementById('networkDistributionChart');
            if (networkCtx) {
                new Chart(networkCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Investors', 'Mentors', 'Students'],
                        datasets: [{
                            data: [{{ $investors->count() }}, {{ $mentors->count() }}, {{ $statistics['total_matches'] ?? 0 }}],
                            backgroundColor: [
                                'rgba(220, 38, 38, 0.8)',
                                'rgba(239, 68, 68, 0.8)',
                                'rgba(185, 28, 28, 0.8)'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: 'rgba(160, 160, 160, 1)',
                                    padding: 20,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            }

            // Investor Preferences Radar Chart
            const investorPrefsCtx = document.getElementById('investorPreferencesChart');
            if (investorPrefsCtx) {
                new Chart(investorPrefsCtx, {
                    type: 'radar',
                    data: {
                        labels: [
                            'Technology',
                            'Healthcare',
                            'Finance',
                            'Education',
                            'E-commerce',
                            'AI/ML',
                            'Sustainability',
                            'Fintech'
                        ],
                        datasets: [{
                            label: 'Investment Interest',
                            data: [85, 72, 68, 90, 75, 88, 65, 82],
                            backgroundColor: 'rgba(220, 38, 38, 0.2)',
                            borderColor: 'rgba(220, 38, 38, 1)',
                            borderWidth: 2,
                            pointBackgroundColor: 'rgba(220, 38, 38, 1)',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            r: {
                                beginAtZero: true,
                                max: 100,
                                min: 0,
                                ticks: {
                                    stepSize: 20,
                                    color: '#9ca3af',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(156, 163, 175, 0.3)'
                                },
                                angleLines: {
                                    color: 'rgba(156, 163, 175, 0.3)'
                                },
                                pointLabels: {
                                    color: '#e5e7eb',
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Investment Stages Chart
            const investmentStagesCtx = document.getElementById('investmentStagesChart');
            if (investmentStagesCtx) {
                new Chart(investmentStagesCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Seed', 'Series A', 'Series B', 'Series C', 'Growth', 'Late Stage'],
                        datasets: [{
                            label: 'Number of Investors',
                            data: [
                                @php
                                    $seedCount = 0;
                                    $seriesACount = 0;
                                    $seriesBCount = 0;
                                    $seriesCCount = 0;
                                    $growthCount = 0;
                                    $lateStageCount = 0;
                                    
                                    foreach($investors as $investor) {
                                        if($investor->investment_stage) {
                                            $stages = is_array($investor->investment_stage) ? $investor->investment_stage : json_decode($investor->investment_stage, true);
                                            if(is_array($stages)) {
                                                foreach($stages as $stage) {
                                                    $stage = strtolower(trim($stage));
                                                    if(strpos($stage, 'seed') !== false) $seedCount++;
                                                    elseif(strpos($stage, 'series a') !== false) $seriesACount++;
                                                    elseif(strpos($stage, 'series b') !== false) $seriesBCount++;
                                                    elseif(strpos($stage, 'series c') !== false) $seriesCCount++;
                                                    elseif(strpos($stage, 'growth') !== false) $growthCount++;
                                                    elseif(strpos($stage, 'late') !== false) $lateStageCount++;
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                {{ $seedCount }}, {{ $seriesACount }}, {{ $seriesBCount }}, {{ $seriesCCount }}, {{ $growthCount }}, {{ $lateStageCount }}
                            ],
                            backgroundColor: [
                                'rgba(220, 38, 38, 0.8)',
                                'rgba(239, 68, 68, 0.8)',
                                'rgba(185, 28, 28, 0.8)',
                                'rgba(153, 27, 27, 0.8)',
                                'rgba(127, 29, 29, 0.8)',
                                'rgba(99, 102, 241, 0.8)'
                            ],
                            borderColor: [
                                'rgba(220, 38, 38, 1)',
                                'rgba(239, 68, 68, 1)',
                                'rgba(185, 28, 28, 1)',
                                'rgba(153, 27, 27, 1)',
                                'rgba(127, 29, 29, 1)',
                                'rgba(99, 102, 241, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#9ca3af',
                                    font: {
                                        size: 11
                                    }
                                },
                                grid: {
                                    color: 'rgba(156, 163, 175, 0.2)'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#e5e7eb',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Investment Focus Chart
            const investmentFocusCtx = document.getElementById('investmentFocusChart');
            if (investmentFocusCtx) {
                @php
                    $focusCounts = [];
                    foreach($investors as $investor) {
                        if($investor->investment_focus) {
                            $focuses = is_array($investor->investment_focus) ? $investor->investment_focus : json_decode($investor->investment_focus, true);
                            if(is_array($focuses)) {
                                foreach($focuses as $focus) {
                                    $focus = trim($focus);
                                    if(!empty($focus)) {
                                        $focusCounts[$focus] = ($focusCounts[$focus] ?? 0) + 1;
                                    }
                                }
                            }
                        }
                    }
                    arsort($focusCounts);
                    $topFocuses = array_slice($focusCounts, 0, 8, true);
                @endphp
                
                new Chart(investmentFocusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: [
                            @foreach($topFocuses as $focus => $count)
                                '{{ $focus }}',
                            @endforeach
                        ],
                        datasets: [{
                            data: [
                                @foreach($topFocuses as $focus => $count)
                                    {{ $count }},
                                @endforeach
                            ],
                            backgroundColor: [
                                'rgba(220, 38, 38, 0.8)',
                                'rgba(239, 68, 68, 0.8)',
                                'rgba(185, 28, 28, 0.8)',
                                'rgba(153, 27, 27, 0.8)',
                                'rgba(127, 29, 29, 0.8)',
                                'rgba(99, 102, 241, 0.8)',
                                'rgba(79, 70, 229, 0.8)',
                                'rgba(59, 130, 246, 0.8)'
                            ],
                            borderColor: [
                                'rgba(220, 38, 38, 1)',
                                'rgba(239, 68, 68, 1)',
                                'rgba(185, 28, 28, 1)',
                                'rgba(153, 27, 27, 1)',
                                'rgba(127, 29, 29, 1)',
                                'rgba(99, 102, 241, 1)',
                                'rgba(79, 70, 229, 1)',
                                'rgba(59, 130, 246, 1)'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#e5e7eb',
                                    font: {
                                        size: 11
                                    },
                                    padding: 15,
                                    usePointStyle: true
                                }
                            }
                        }
                    }
                });
            }

            // Investment Range Chart
            const investmentRangeCtx = document.getElementById('investmentRangeChart');
            if (investmentRangeCtx) {
                @php
                    $rangeCounts = [];
                    foreach($investors as $investor) {
                        if($investor->investment_range) {
                            $range = trim($investor->investment_range);
                            if(!empty($range)) {
                                $rangeCounts[$range] = ($rangeCounts[$range] ?? 0) + 1;
                            }
                        }
                    }
                    arsort($rangeCounts);
                @endphp
                
                new Chart(investmentRangeCtx, {
                    type: 'bar',
                    data: {
                        labels: [
                            @foreach($rangeCounts as $range => $count)
                                '{{ $range }}',
                            @endforeach
                        ],
                        datasets: [{
                            label: 'Number of Investors',
                            data: [
                                @foreach($rangeCounts as $range => $count)
                                    {{ $count }},
                                @endforeach
                            ],
                            backgroundColor: [
                                'rgba(220, 38, 38, 0.8)',
                                'rgba(239, 68, 68, 0.8)',
                                'rgba(185, 28, 28, 0.8)',
                                'rgba(153, 27, 27, 0.8)',
                                'rgba(127, 29, 29, 0.8)',
                                'rgba(99, 102, 241, 0.8)'
                            ],
                            borderColor: [
                                'rgba(220, 38, 38, 1)',
                                'rgba(239, 68, 68, 1)',
                                'rgba(185, 28, 28, 1)',
                                'rgba(153, 27, 27, 1)',
                                'rgba(127, 29, 29, 1)',
                                'rgba(99, 102, 241, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#9ca3af',
                                    font: {
                                        size: 11
                                    }
                                },
                                grid: {
                                    color: 'rgba(156, 163, 175, 0.2)'
                                }
                            },
                            x: {
                                ticks: {
                                    color: '#e5e7eb',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        }

        // Initialize charts when dashboard is shown
        $(document).ready(function() {
            initializeDataTables();
            
            // Initialize charts when dashboard content is visible
            if ($('#dashboard-content').is(':visible')) {
                setTimeout(initializeDashboardCharts, 100);
            }
            
            // Re-initialize charts when switching to dashboard
            $('.sidebar-item').on('click', function() {
                const section = $(this).data('section');
                if (section === 'dashboard') {
                    setTimeout(initializeDashboardCharts, 100);
                }
            });
        });

        // Simple chatbot UI handlers
        $(document).on('click', '#chatbot-send', function() {
            const input = $('#chatbot-input');
            const text = (input.val() || '').trim();
            if (!text) return;
            appendChatMessage('You', text);
            input.val('');
            // Try backend first; fallback to local FAQ
            $.ajax({
                url: '{{ route('chatbot.respond') }}',
                method: 'POST',
                data: { message: text, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(res){
                    appendChatMessage('Assistant', res.answer || '');
                },
                error: function(){
                    const answer = getFaqAnswer(text);
                    appendChatMessage('Assistant', answer);
                }
            });
        });

        $(document).on('keypress', '#chatbot-input', function(e){
            if (e.which === 13) {
                $('#chatbot-send').click();
            }
        });

        function appendChatMessage(sender, message) {
            const win = $('#chatbot-window');
            const row = $('<div/>').css({marginBottom: '8px'});
            const name = $('<div/>').css({fontWeight:'600', color:'#fff'}).text(sender);
            const bubble = $('<div/>').css({background:'#1e1e1e', border:'1px solid #333', borderRadius:'6px', padding:'8px', color:'#ddd'}).text(message);
            row.append(name).append(bubble);
            win.append(row);
            win.scrollTop(win.prop('scrollHeight'));
        }

        // Clear conversation
        $(document).on('click', '#chatbot-clear', function(){
            $('#chatbot-window').empty();
            appendChatMessage('Assistant', 'New conversation started. How can I help?');
        });

        // Simple knowledge base for site usage FAQs
        function getFaqAnswer(raw) {
            const q = raw.toLowerCase();

            const kb = [
                {
                    keys: ['create project','new project','start project','add project'],
                    answer: 'To create a project: go to My Projects → Create Project, complete the form (title, short description, category, stage), then Save. You can attach images/docs from the project page afterwards.'
                },
                {
                    keys: ['find mentors','mentor','mentors'],
                    answer: 'Find mentors via the Mentors tab. Use the filters (expertise, experience) and click Message to start a conversation or Profile to view details.'
                },
                {
                    keys: ['find investors','investor','investors','funding'],
                    answer: 'Open the Investors tab. Filter by focus areas and stage. When ready, click Message to pitch or view their profile for more info.'
                },
                {
                    keys: ['matches','matchmaking','compatibility'],
                    answer: 'Use Find Matches from the header. The platform scores compatibility using your profile and project data; higher scores indicate better fit.'
                },
                {
                    keys: ['update profile','edit profile','profile'],
                    answer: 'Go to Profile Details from the header, then Edit Profile. Keep your skills, focus areas, and links up to date for better matching.'
                },
                {
                    keys: ['comments','like','share','engagement'],
                    answer: 'On a project page you can like and comment. Views, likes, comments and shares contribute to the engagement stats shown at the top.'
                },
                {
                    keys: ['funding progress','how funding works','funded'],
                    answer: 'Projects can set Funding Amount Needed. Funding progress is calculated as amount_raised ÷ amount_needed. You can update raised amounts from the project edit form.'
                },
                {
                    keys: ['support','help','contact'],
                    answer: 'Need help? Use the Messages tab to reach admins, or email support from the footer. I can also guide you—ask me how to do anything on this site.'
                },
            ];

            for (const item of kb) {
                if (item.keys.some(k => q.includes(k))) return item.answer;
            }

            return 'I can help you use the site. Try: "Create project", "Find mentors", "Find investors", "Edit profile", or "How does matching work?"';
        }

        // Quick chip actions
        $(document).on('click', '.quick-chip', function(){
            const text = $(this).text().trim();
            $('#chatbot-input').val(text);
            $('#chatbot-send').click();
        });
    </script>
</body>
</html>
