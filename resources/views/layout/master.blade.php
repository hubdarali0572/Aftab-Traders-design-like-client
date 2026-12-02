<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Responsive Laravel Admin Dashboard Template based on Tailwind CSS">
  <meta name="author" content="NobleUI">
  <meta name="keywords"
    content="nobleui, tailwind, admin, dashboard, template, responsive, css, html, laravel, theme, front-end, ui kit, web">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/images/others/logo.png') }}">

  <!-- Page Title -->
  <title>@yield('title') | Aftab Traders</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Alpine.js -->
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <!-- Apply saved theme early to avoid flash -->
  <script>
    (function () {
      if (localStorage.getItem('admin-theme') === 'dark') {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>

  <!-- CSRF Token -->
  <meta name="_token" content="{{ csrf_token() }}">

  <!-- Plugin CSS -->
  <link href="{{ asset('assets/fonts/feather-font/css/iconfont.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.css') }}" rel="stylesheet" />

  @stack('plugin-styles')

  <!-- Common CSS -->
  <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
  <link href="{{ asset('css/admin-theme.css') }}?v={{ filemtime(public_path('css/admin-theme.css')) }}" rel="stylesheet" />
  <style>
    html,
    body {
      overflow: auto;
      -ms-overflow-style: none;
      scrollbar-width: none;
      scroll-behavior: smooth;
    }

    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
      display: none;
    }

    .hide-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    .hide-scrollbar::-webkit-scrollbar {
      display: none;
    }
  </style>

  @stack('style')
</head>


<body data-base-url="{{url('/')}}" id="body">

  <script src="{{ asset('assets/js/spinner.js') }}"></script>

  <div class="main-wrapper standalone-layout" id="app">
    <div class="page-wrapper !ml-0 !w-full">
      @include('layout.header')
      <div class="page-content !mt-0 app-page-content">
        <div class="app-workspace-canvas">
          @yield('content')
        </div>
      </div>
      @if(auth()->check())
        <div class="no-print" style="background-color:#1e3a5f;color:#e2e8f0;font-size:11px;padding:3px 12px;display:flex;align-items:center;gap:24px;border-top:1px solid #0f172a;">
          <span><strong>Date: </strong>{{ now()->format('l, F d, Y') }}</span>
        </div>
      @endif
    </div>
  </div>

  <!-- base js -->
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('assets/plugins/feather-icons/feather.min.js') }}"></script>
  <script src="{{ asset('assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
  <!-- end base js -->

  <!-- plugin js -->
  @stack('plugin-scripts')
  <!-- end plugin js -->

  <!-- theme toggle -->
  <script>
    function toggleTheme() {
      const isDark = document.documentElement.classList.toggle('dark');
      localStorage.setItem('admin-theme', isDark ? 'dark' : 'light');
    }
  </script>

  <!-- common js -->
  <script src="{{ asset('assets/js/template.js') }}"></script>
  <!-- end common js -->

  @stack('custom-scripts')

</body>

</html>