<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin CRM') - MJ Construction</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #F06529;
            --primary-hover: #D44A13;
            --dark-bg: #0C2B5C;
            --dark-card: #13386E;
            --dark-accent: #061B3B;
            --light-bg: #F4F6F9;
            --white: #FFFFFF;
            --text-main: #1F2937;
            --text-muted: #6B7280;
            --border-color: #E5E7EB;
            --font-heading: 'Outfit', sans-serif;
            --font-body: 'Inter', sans-serif;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            --radius: 8px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background-color: var(--light-bg);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            font-weight: 700;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background-color: var(--dark-bg);
            color: var(--white);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .brand-logo-badge {
            width: 40px; height: 40px;
            background-color: var(--primary);
            color: var(--dark-bg);
            border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 1.2rem;
            font-family: var(--font-heading);
        }

        .brand-text h2 {
            font-size: 1.1rem;
            color: var(--white);
            letter-spacing: 0.5px;
        }

        .brand-text span {
            color: var(--primary);
        }

        .sidebar-nav {
            padding: 16px 0;
            flex: 1;
            overflow-y: auto;
        }

        .nav-category {
            padding: 12px 24px 6px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.4);
            font-weight: 600;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            background-color: var(--dark-card);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .nav-item i {
            width: 20px; text-align: center; font-size: 1.1rem;
        }

        /* Main Content Wrapper */
        .main-wrapper {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Top Header */
        .top-header {
            height: 70px;
            background-color: var(--white);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky; top: 0; z-index: 90;
        }

        .header-title h2 {
            font-size: 1.3rem;
            color: var(--dark-bg);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-info {
            text-align: right;
        }

        .user-info .name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--dark-bg);
        }

        .user-info .role {
            font-size: 0.8rem;
            color: var(--primary);
            font-weight: 500;
        }

        .btn-logout {
            background-color: rgba(240, 101, 41, 0.1);
            color: var(--primary);
            border: 1px solid var(--primary);
            padding: 8px 16px;
            border-radius: var(--radius);
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background-color: var(--primary);
            color: var(--white);
        }

        /* Page Body */
        .content-body {
            padding: 30px;
            flex: 1;
        }

        /* Alert Banners */
        .alert {
            padding: 14px 20px;
            border-radius: var(--radius);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.95rem;
        }
        .alert-success { background-color: #DEF7EC; color: #03543F; border: 1px solid #BCF0DA; }
        .alert-danger { background-color: #FDE8E8; color: #9B1C1C; border: 1px solid #FBD5D5; }

        /* General UI Utilities */
        .card {
            background-color: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 1.1rem;
            color: var(--dark-bg);
        }

        .card-body {
            padding: 24px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius);
            font-family: var(--font-heading);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-danger {
            background-color: #E02424;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-edit {
            background-color: var(--dark-bg);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.85rem;
        }

        /* Table Styling */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .data-table th, .data-table td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background-color: #F8FAFC;
            color: var(--dark-bg);
            font-weight: 600;
        }

        /* Modal Overlay */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(12, 43, 92, 0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active { display: flex; }

        .modal-content {
            background: var(--white);
            border-radius: var(--radius);
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 { color: var(--dark-bg); }

        .close-btn {
            background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.85rem;
            color: var(--dark-bg);
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            font-family: var(--font-body);
            font-size: 0.9rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(240, 101, 41, 0.15);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo-badge">MJ</div>
            <div class="brand-text">
                <h2>MJ <span>CONSTRUCTION</span></h2>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-category">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>

            <div class="nav-category">Content Modules</div>
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i> Company Settings
            </a>
            <a href="{{ route('admin.hero_sliders.index') }}" class="nav-item {{ request()->routeIs('admin.hero_sliders.*') ? 'active' : '' }}">
                <i class="fa-solid fa-images"></i> Hero Sliders
            </a>
            <a href="{{ route('admin.about.index') }}" class="nav-item {{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                <i class="fa-solid fa-address-card"></i> About Us Content
            </a>
            <a href="{{ route('admin.services.index') }}" class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="fa-solid fa-helmet-safety"></i> Services Module
            </a>
            <a href="{{ route('admin.packages.index') }}" class="nav-item {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i> Pricing Packages
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="nav-item {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                <i class="fa-solid fa-camera"></i> Gallery / Projects
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="nav-item {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <i class="fa-solid fa-quote-left"></i> Testimonials
            </a>
            <a href="{{ route('admin.brands.index') }}" class="nav-item {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                <i class="fa-solid fa-handshake"></i> Brands & Partners
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="nav-item {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-question"></i> FAQs
            </a>
            <a href="{{ route('admin.process.index') }}" class="nav-item {{ request()->routeIs('admin.process.*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i> Work Process
            </a>
            <a href="{{ route('admin.social.index') }}" class="nav-item {{ request()->routeIs('admin.social.*') ? 'active' : '' }}">
                <i class="fa-solid fa-share-nodes"></i> Social Media Links
            </a>

            <div class="nav-category">CRM & Account</div>
            <a href="{{ route('admin.enquiries.index') }}" class="nav-item {{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope"></i> Contact Enquiries
            </a>
            <a href="{{ route('admin.roles.index') }}" class="nav-item {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-shield"></i> Roles & Permissions
            </a>
            <a href="{{ route('admin.profile.index') }}" class="nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i> My Profile
            </a>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <header class="top-header">
            <div class="header-title">
                <h2>@yield('page_title', 'Dashboard Overview')</h2>
            </div>
            <div class="user-profile">
                <a href="{{ route('admin.profile.index') }}" class="user-info" style="text-decoration: none; color: inherit;">
                    <div class="name">{{ auth()->user()->name ?? 'Admin User' }}</div>
                    <div class="role">Administrator</div>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                </form>
            </div>
        </header>

        <main class="content-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- CKEditor 5 for WYSIWYG Rich Text Editing -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('textarea.rich-editor').forEach(el => {
                ClassicEditor.create(el).catch(err => console.error(err));
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
