<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'รายวิชา GIS')</title>
    <!-- เรียกใช้ Tailwind CSS เพื่อจัดหน้าเว็บให้สวยงาม -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Prompt', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- แถบเมนูนำทาง (Navbar) -->
    <nav class="bg-emerald-700 text-white shadow-md">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('gis') }}" class="text-xl font-semibold tracking-wide">
                🌍 GIS Course Portal
            </a>
            <div class="space-x-6">
                <a href="{{ route('gis') }}" class="hover:text-emerald-200 transition {{ request()->routeIs('gis*') ? 'underline font-semibold' : '' }}">
                    หน้าแนะนำ (GIS)
                </a>
                <a href="{{ route('bio') }}" class="hover:text-emerald-200 transition {{ request()->routeIs('bio') ? 'underline font-semibold' : '' }}">
                    ประวัติผู้จัดทำ (Bio)
                </a>
                <a href="{{ route('assignment') }}" class="hover:text-emerald-200 transition {{ request()->routeIs('assignment') ? 'underline font-semibold' : '' }}">
                    รายการงาน (Assignment)
                </a>
            </div>
        </div>
    </nav>

    <!-- ส่วนแสดงเนื้อหาหลักของแต่ละหน้า -->
    <main class="flex-grow max-w-5xl w-full mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- ส่วนท้ายเว็บ (Footer) -->
    <footer class="bg-gray-800 text-gray-300 text-center py-4 text-sm">
        <p>&copy; {{ date('Y') }} รายวิชาระบบสารสนเทศภูมิศาสตร์ (Geographic Information System) | พัฒนาด้วย Laravel Blade</p>
    </footer>

</body>
</html>