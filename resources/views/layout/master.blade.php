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
  <title>@yield('title') | Aftab Traders Decorations Made in China Lights</title>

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
      height: 100%;
      overflow: hidden;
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
  <style>
    @media screen {
      /* Global UI typography update (excludes print layouts & report sheets) */
      body {
        font-size: 18px;
        font-weight: 700;
      }

      .aftab-fixed-header .aftab-title-text,
      .aftab-fixed-header .aftab-tab-btn,
      .aftab-fixed-header .ribbon-tab-btn,
      .aftab-fixed-header .ribbon-action-btn,
      .aftab-fixed-header .ribbon-action-btn span,
      .aftab-fixed-header .ribbon-btn-label,
      .aftab-fixed-header .ribbon-group-title,
      .aftab-fixed-header .aftab-ribbon-bar .absolute a,
      .aftab-fixed-header .aftab-ribbon-bar .absolute a span,
      .aftab-fixed-header .aftab-ribbon-bar .absolute button,
      .aftab-fixed-header .aftab-ribbon-bar .absolute button span,
      .aftab-fixed-header .header-profile-name,
      .aftab-fixed-header .header-profile-menu button,
      .aftab-fixed-header .header-profile-menu a,
      .app-workspace-canvas label,
      .app-workspace-canvas input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
      .app-workspace-canvas select,
      .app-workspace-canvas textarea,
      .app-workspace-canvas button,
      .app-workspace-canvas a.prd-bevel-btn,
      .app-workspace-canvas a.csi-win-btn,
      .app-workspace-canvas a.db-win-btn,
      .app-workspace-canvas a.dr-win-btn,
      .app-workspace-canvas a.lr-win-btn,
      .app-workspace-canvas a.ipf-win-btn,
      .app-workspace-canvas a.rv-btn,
      .app-workspace-canvas a.pv-win-btn,
      .app-workspace-canvas a.phi-btn,
      .app-workspace-canvas .prd-tab,
      .app-workspace-canvas .prd-stock-tab,
      .app-workspace-canvas .prd-status-text,
      .app-workspace-canvas .prd-title-text,
      .app-workspace-canvas .prd-legend,
      .app-workspace-canvas .prd-table th,
      .app-workspace-canvas .prd-table td,
      .app-workspace-canvas .prd-stock-history-table th,
      .app-workspace-canvas .prd-stock-history-table td,
      .app-workspace-canvas .csi-table th,
      .app-workspace-canvas .csi-table td,
      .app-workspace-canvas .rv-table th,
      .app-workspace-canvas .rv-table td,
      .app-workspace-canvas .csi-dropdown-list div,
      .app-workspace-canvas .rv-dropdown-list div,
      .app-workspace-canvas .lr-dropdown-list div,
      .app-workspace-canvas .sih-dropdown-list div,
      .app-workspace-canvas .prd-history-suggestion,
      .app-workspace-canvas .pp-detail-label,
      .app-workspace-canvas .pp-detail-value,
      .app-workspace-canvas .rv-balance,
      .app-workspace-canvas .csi-summary-input,
      .app-workspace-canvas .csi-customer-select {
        font-size: 18px !important;
        font-weight: 700 !important;
      }

      /* Keep header dropdown menus wide enough for 18px bold options */
      .aftab-fixed-header .aftab-ribbon-bar .absolute {
        min-width: max-content;
      }

      .aftab-fixed-header .aftab-ribbon-bar .absolute a,
      .aftab-fixed-header .aftab-ribbon-bar .absolute button {
        white-space: nowrap;
      }

      /* Ensure inputs/selects have enough height for 18px bold text without clipping */
      .app-workspace-canvas input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="date"]),
      .app-workspace-canvas select {
        min-height: 34px;
        line-height: 1.3;
      }

      .app-workspace-canvas button,
      .app-workspace-canvas a.prd-bevel-btn,
      .app-workspace-canvas a.csi-win-btn,
      .app-workspace-canvas a.db-win-btn,
      .app-workspace-canvas a.dr-win-btn,
      .app-workspace-canvas a.lr-win-btn,
      .app-workspace-canvas a.ipf-win-btn,
      .app-workspace-canvas a.rv-btn,
      .app-workspace-canvas a.pv-win-btn,
      .app-workspace-canvas a.phi-btn {
        min-height: 34px;
        height: auto;
        line-height: 1.3;
      }

      /* Exclude print preview sheets and report tables from global size overrides */
      .app-workspace-canvas .db-sheet,
      .app-workspace-canvas .dr-sheet,
      .app-workspace-canvas .lr-sheet,
      .app-workspace-canvas .phi-sheet,
      .app-workspace-canvas .cbm-sheet,
      .app-workspace-canvas .rs-sheet {
        font-size: 12px;
        font-weight: 500;
      }
    }

    @media print {
      .aftab-fixed-header {
        display: none !important;
      }
    }
  </style>
</head>


<body data-base-url="{{url('/')}}" id="body">

  <script src="{{ asset('assets/js/spinner.js') }}"></script>

  <div class="main-wrapper standalone-layout" id="app">
    <div class="page-wrapper !ml-0 !w-full flex flex-col h-screen overflow-hidden">
      @include('layout.header')
      <div class="page-content !mt-0 app-page-content flex-1 overflow-y-auto" style="padding-top: 128px;">
        <div class="app-workspace-canvas">
          @yield('content')
        </div>
      </div>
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

  @include('includes.definition-form-state')
  @include('includes.main-menu-form-state')

</body>

</html>