<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>المستخدمين</title>

    <!-- Css -->
    <link rel="stylesheet" href="{{ url('../css/all.min.css') }}">
    <link rel="stylesheet" href="{{ url('../css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('../css/users.css') }}">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- tab image -->
    <link rel="icon" type="image/png" href="{{ url('../images/Asset 141.png') }}">

    <!-- googlefont-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body style="height: 100vh;">

    <div class="custom-container mt-4">
        <div class="d-flex align-items-center bg-white py-3 rounded-pill">
            <div class="search-bar d-flex align-items-center position-relative">
                <i class="bi bi-search search-icon px-3 position-absolute"></i> <input type="search" name="" id=""
                    class="form-control search-input rounded-pill" placeholder="البحث ..">
            </div>
            <div class="d-flex align-items-center gap-3 mx-4">
                <span>
                    <a href="{{ route('admin.settings') }}"> <img id="platformLogo" src="{{ url('../images/Asset 80.png') }}" alt="Logo"
                            class="img-fluid rounded-pill" style="width: 120px;object-fit: cover;">

                    </a>
                </span>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar d-lg-flex flex-column" id="sidebar">
        <div class="logo p-3">
            <img src="{{ url('../images/Asset 80.png') }}" alt="Logo" class="img-fluid">
        </div>
        <!-- Close Button -->
        <button id="close" class="btn btn-link sidebar-close">
            <i class="fas fa-times fa-lg"></i>
        </button>
        <ul class="nav flex-column px-3">
            <li class="nav-item d-flex align-items-center gap-2 mt-3 ">
                <img src="{{ url('../images/Dashboard.png') }}" alt="" class="icon">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">نظرة عامة</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2">
                <img src="{{ url('../images/stash_inbox (1).png') }}" alt="" class="icon">
                <a href="{{ route('admin.messages') }}" class="nav-link">الرسائل</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2">
                <img src="{{ url('../images/hugeicons_tree-06.png') }}" alt="" class="icon">
                <a href="{{ route('admin.content') }}" class="nav-link">إدارة الاشجار</a>
            </li>
            <li class="active nav-item d-flex align-items-center gap-2 ">
                <img src="{{ url('../images/Users Icon.png') }}" alt="" class="icon">
                <a href="{{ route('admin.users') }}" class="nav-link">المستخدمين</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2">
                <img src="{{ url('../images/tabler_link-plus.png') }}" alt="" class="icon">
                <a href="{{ route('admin.invitations') }}" class="nav-link">الدعوات</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2">
                <img src="{{ url('../images/Sales Icon.png') }}" alt="" class="icon">
                <a href="{{ route('admin.reports') }}" class="nav-link">التقارير</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2">
                <img src="{{ url('../images/eos-icons_subscriptions-created-outlined.png') }}" alt="" class="icon">
                <a href="{{ route('admin.subscriptions') }}" class="nav-link">الإشتراكات</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2">
                <img src="{{ url('../images/190 (1).png') }}" alt="" class="icon">
                <a href="{{ route('admin.payments') }}" class="nav-link">المدفوعات والعروض </a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2">
                <img src="{{ url('../images/icon-wrapper (1).png') }}" alt="" class="icon">
                <a href="{{ route('admin.settings') }}" class="nav-link">الإعدادات</a>
            </li>
        </ul>
        <ul class="nav flex-column px-3">
            <li class="nav-item d-flex align-items-center gap-2 my-3">
                <img src="{{ url('../images/Frame (3).png') }}" alt="" class="icon">
                <a href="#" class="nav-link text-danger" id="logout-link">تسجيل الخروج</a>
            </li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Navbar for mobile -->
        <nav class="navbar my-3 d-lg-none">
            <div class="container-fluid">
                <span class="navbar-brand fw-bold"> المستخدمين</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar"
                    aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fas fa-bars text-dark"></i>
                </button>
            </div>
        </nav>


        <div class="container-fluid">

            <div class="my-4">
                <h1 style="color: rgba(39, 58, 65, 1); font-size: 24px;">
                    المستخدمين
                </h1>
            </div>

            <!-- Table -->
            <div class="programmes-table table-responsive">
                <table class="table table-responsive table-borderless bg-white shadow-sm">
                    <thead class="text-center">
                        <tr>
                            <th>تاريخ الانضمام</th>
                            <th>اسم المستخدم</th>
                            <th>رقم الجوال</th>
                            <th>الوظيفة</th>
                            <th>اسم الشجرة</th>
                            <th>حالة المستخدم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body" class="fade-table">
                        <!-- الصفوف سيتم إضافتها ديناميكياً -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-controls d-flex justify-content-between align-items-center flex-wrap mt-3">
                <div class="d-flex align-items-center gap-2">
                    <span id="items-info">عرض 0-0 من 0 مستخدم</span>
                </div>
                <div class="d-flex justify-content-center align-items-center gap-2">
                    <button id="prev-page" class="btn btn-link p-0">
                        <i class="bi bi-chevron-right" style="color: gold;"></i>
                    </button>
                    <span class="fw-bold" id="current-page">1</span>
                    <span class="text-muted">من <span id="total-pages">1</span> صفحات</span>
                    <button id="next-page" class="btn btn-link p-0">
                        <i class="bi bi-chevron-left text-muted"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Js -->
        <script src="{{ url('../js/all.min.js') }}"></script>
        <script src="{{ url('../js/bootstrap.bundle.min.js') }}"></script>
        <script>
            // Laravel configuration
            window.Laravel = {
                csrfToken: '{{ csrf_token() }}',
                apiUrl: '{{ url("/api") }}',
                baseUrl: '{{ url("/") }}'
            };
        </script>
        <script src="{{ url('js/users.js') }}"></script>
</body>

</html>

