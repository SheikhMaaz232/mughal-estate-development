<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ur' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--
        Available classes for <html> element:

        'dark'                  Enable dark mode - Default dark mode preference can be set in app.js file (always saved and retrieved in localStorage afterwards):
                                window.One = new App({ darkMode: "system" }); // "on" or "off" or "system"
        'dark-custom-defined'   Dark mode is always set based on the preference in app.js file (no localStorage is used)
    -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

    <title>@lang('messages.me_developers')</title>

    <meta name="description" content="Mughal Estate Developers">
    <meta name="author" content="pixelcave">
    <meta name="robots" content="index, follow">

    <!-- Icons -->
    <link rel="shortcut icon" href="{{ asset('media/favicons/favicon.png') }}">
    <link rel="icon" sizes="192x192" type="image/png" href="{{ asset('media/favicons/favicon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('media/favicons/apple-touch-icon-180x180.png') }}">

    <!-- Modules -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-keyboard@latest/build/css/index.css" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet">

    <style>
        #keyboard {
            display: none;
            z-index: 1000;
            background: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .simple-keyboard .hg-button.hg-red {
            background: rgba(255, 0, 0, 0.1);
            color: #d14545;
        }

        .simple-keyboard .hg-button.hg-highlight {
            background: #ff9800;
            color: white;
        }

        .input-urdu {
            font-family: 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', serif;
            font-size: 16px;
            direction: rtl;
            text-align: right;
        }

        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table th {
            font-weight: 500;
            color: #6c757d;
        }

        .text-muted {
            color: #6c757d !important;
        }

        /* RTL Layout Fixes */
        [dir="rtl"] {
            direction: rtl;
            text-align: right;
        }

        [dir="rtl"] body {
            font-family: 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', sans-serif;
        }

        /* Fix for sidebar positioning */
        [dir="rtl"] #sidebar {
            right: 0;
            left: auto;
            transform: translateX(100%);
        }

        [dir="rtl"] #sidebar.sidebar-o {
            transform: translateX(0);
        }

        /* Main content adjustments */
        {{--  [dir="rtl"] #main-container {
        margin-right: 250px;
        margin-left: 0;
    }  --}}

        /* Form elements RTL support */
        [dir="rtl"] .form-control,
        [dir="rtl"] .form-select,
        [dir="rtl"] .input-group-text {
            text-align: right;
            direction: rtl;
        }

        /* Dropdown menu alignment */
        [dir="rtl"] .dropdown-menu {
            text-align: right;
            right: 0;
            left: auto;
        }

        /* Navbar items alignment */
        [dir="rtl"] .nav-main-link {
            padding-right: 1rem;
            padding-left: 0.5rem;
        }

        /* Table cell alignment */
        {{--  [dir="rtl"] table td,
    [dir="rtl"] table th {
        text-align: right;
    }  --}}

        /* Fix for language switcher spacing */
        .language-switcher {
            margin-left: 15px;
            margin-right: 15px;
            padding: 0 10px;
        }

        /* Profile dropdown spacing */
        #page-header-user-dropdown {
            margin-left: 10px;
        }

        /* Keyboard UI improvements */
        .simple-keyboard.urdu-layout {
            font-family: 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', sans-serif;
            direction: rtl;
        }

        .simple-keyboard.urdu-layout .hg-button {
            font-size: 16px;
            {{--  padding: 10px 5px;  --}}
        }

        [dir="rtl"] ul,
        [dir="rtl"] ol {
            padding-right: 1.5rem;
            padding-left: 0;
            width: 100%;
        }

        [dir="rtl"] li {
            text-align: right;
            margin-right: 0;
            margin-left: 1rem;
            width: 100%;
            padding: 0.25rem 0;
        }

        /* Fix for nested lists */
        [dir="rtl"] ul ul,
        [dir="rtl"] ol ol {
            padding-right: 1rem;
            margin-right: 1rem;
        }

        /* Specific fix for the list in your image */
        [dir="rtl"] .list-group {
            direction: rtl;
            text-align: right;
        }

        [dir="rtl"] .list-group-item {
            padding: 0.75rem 1.25rem 0.75rem 0.75rem;
            border-right: 1px solid rgba(0, 0, 0, 0.125);
            border-left: none;
        }

        /* Button fixes for RTL */
        [dir="rtl"] .btn {
            /* Size control */
            {{--  min-width: 80px; /* Set minimum width that fits both languages */  --}} padding: 8px 16px;
            /* Consistent padding */
            height: 38px;
            /* Fixed height matching English buttons */

            /* Text alignment */
            display: inline-flex;
            align-items: center;
            justify-content: center;

            /* Font control */
            font-size: 14px;
            /* Match English font size */
            line-height: 1.42857;
            /* Standard line height */
            letter-spacing: normal;

            /* Urdu-specific adjustments */
            font-family: 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', sans-serif;
            white-space: nowrap;
            /* Prevent text wrapping */
        }

        /* Specific button types */
        [dir="rtl"] .btn-sm {
            padding: 5px 10px;
            height: 32px;
            font-size: 12px;
        }

        [dir="rtl"] .btn i {
            margin-right: 0;
            margin-left: 0.25rem;
        }

        [dir="rtl"] .btn-group>.btn:not(:first-child),
        [dir="rtl"] .btn-group>.btn-group:not(:first-child)>.btn {
            border-top-right-radius: 0.25rem;
            border-bottom-right-radius: 0.25rem;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        [dir="rtl"] .btn-group>.btn:not(:last-child):not(.dropdown-toggle),
        [dir="rtl"] .btn-group>.btn-group:not(:last-child)>.btn {
            border-top-left-radius: 0.25rem;
            border-bottom-left-radius: 0.25rem;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        /* Specific fix for dropdown buttons */
        [dir="rtl"] .dropdown-toggle::after {
            margin-right: 0.255em;
            margin-left: 0;
        }

        /* Fix for button groups */
        [dir="rtl"] .btn-group {
            direction: rtl;
        }

        [dir="rtl"] .btn-group>.btn+.btn,
        [dir="rtl"] .btn-group>.btn+.btn-group,
        [dir="rtl"] .btn-group>.btn-group+.btn,
        [dir="rtl"] .btn-group>.btn-group+.btn-group {
            margin-right: -1px;
            margin-left: 0;
        }

        /* Container fixes */
        [dir="rtl"] .container,
        [dir="rtl"] .container-fluid {
            padding-right: 15px;
            padding-left: 15px;
        }

        /* Card fixes */
        [dir="rtl"] .card {
            text-align: right;
            direction: rtl;
        }

        [dir="rtl"] .card-header {
            padding: 0.75rem 1.25rem 0.75rem 0.75rem;
        }

        /* Form control fixes */
        [dir="rtl"] .form-control {
            padding: 0.375rem 0.75rem 0.375rem 1.75rem;
        }

        [dir="rtl"] .input-group>.form-control,
        [dir="rtl"] .input-group>.form-select {
            border-radius: 0 0.25rem 0.25rem 0;
        }

        [dir="rtl"] .input-group-text {
            border-radius: 0.25rem 0 0 0.25rem;
        }

        /* Label spacing fixes */
        [dir="rtl"] label {
            display: block;
            margin-bottom: 10px;
            /* Space below label */
            margin-top: 10px;
            /* Space above label */
            width: 100%;
            text-align: right;
            font-weight: 500;
        }

        /* Specific fix for Urdu name label */
        #name_ur_label {
            margin-right: 10px;
            /* Extra right margin for Urdu labels */
        }

        /* Form group spacing */
        [dir="rtl"] .form-group {
            margin-bottom: 20px;
            /* Increased space between form elements */
        }

        /* Input field spacing */
        [dir="rtl"] .form-control {
            margin-top: 5px;
            /* Space between label and input */
            margin-bottom: 15px;
            /* Space after input */
            padding: 10px 15px;
            /* Better padding inside inputs */
        }

        /* Button text balancing */
        [dir="rtl"] .btn {
            padding: 10px 20px;
            /* More balanced padding */
            {{--  min-width: 100px;   /* Minimum width for buttons */  --}} text-align: center;
            letter-spacing: normal;
            /* Fix for Urdu text spacing */
        }

        /* Specific fix for Cancel/Save buttons */
        [dir="rtl"] .btn-secondary,
        [dir="rtl"] .btn-primary {
            margin-left: 10px;
            /* Space between buttons */
            margin-right: 10px;
            padding: 10px 25px;
            /* More balanced padding */
        }

        /* Button container fix */
        [dir="rtl"] .button-group {
            display: flex;
            justify-content: flex-end;
            /* Align buttons to right */
            gap: 15px;
            /* Space between buttons */
            margin-top: 20px;
            /* Space above button group */
        }

        /* Urdu font optimization */
        [dir="rtl"] .btn,
        [dir="rtl"] label {
            font-family: 'Noto Nastaliq Urdu', 'Jameel Noori Nastaleeq', sans-serif;
            font-size: 16px;
            line-height: 1.5;
            /* Better line spacing */
        }

        [dir="rtl"] .btn-sm {
            padding: 5px 10px;
            height: 32px;
            font-size: 12px;
        }

        [dir="rtl"] .btn-lg {
            padding: 10px 20px;
            height: 46px;
            font-size: 16px;
        }

        /* Button group consistency */
        [dir="rtl"] .btn-group .btn {
            margin-right: -1px;
            /* Fix button group borders */
        }

        /* Ensure equal width for common action buttons */
        [dir="rtl"] .btn-cancel,
        [dir="rtl"] .btn-save {
            width: 90px;
            /* Fixed width for common actions */
        }

        /* For form submit/cancel button pairs */
        [dir="rtl"] .form-actions .btn {
            min-width: 90px;
            width: auto;
        }

        .img-thumbnail {
            object-fit: cover;
            /* Ensures the image fills the container */
            width: 200px;
            height: 200px;
            border-radius: 4px;
            background-color: #f8f9fa;
            /* Light gray if image fails */
        }

        .active-page-search-match {
            background-color: #ffe066;
            color: #212529;
            padding: 0 0.05em;
        }

        .active-page-search-match.is-current {
            outline: 2px solid #e0a800;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/keyboard.css') }}">

    <link rel="stylesheet" href="{{ asset('js/plugins/dropzone/min/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/select2/css/select2.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    @yield('css')
    {{--  <link rel="stylesheet" id="css-main" href="{{ asset('css/oneui.min.css') }}">  --}}
    @vite(['resources/sass/main.scss', 'resources/js/oneui/app.js'])

    <!-- Alternatively, you can also include a specific color theme after the main stylesheet to alter the default color theme of the template -->
    {{-- @vite(['resources/sass/main.scss', 'resources/sass/oneui/themes/amethyst.scss', 'resources/js/oneui/app.js']) --}}

    <!-- Load and set dark mode preference (blocking script to prevent flashing) -->

    <script src="{{ asset('js/jquery/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/setTheme.js') }}"></script>
    <script src="{{ asset('js/keyboard.js') }}"></script>
    <script src="{{ asset('js/plugins/dropzone/min/dropzone.min.js') }}"></script>
    <script src="{{ asset('js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('js/plugins/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>

    @can('partyLedger.view')
        @if (request()->routeIs(
                'bank-payment-voucher.create',
                'bank-payment-voucher.edit',
                'bank-receipt-voucher.create',
                'bank-receipt-voucher.edit',
                'cash-payment-voucher.create',
                'cash-payment-voucher.edit',
                'cash-receipt-voucher.create',
                'cash-receipt-voucher.edit',
                'jv-voucher.create',
                'jv-voucher.edit'))
            <script>
                (function($) {
                    const accountSelector = [
                        'select[name="detail_account_id"]',
                        'select[name="debit_detail_account_id[]"]',
                        'select[name="credit_detail_account_id[]"]'
                    ].join(',');

                    function updateAccountLedgerLink(select) {
                        const $select = $(select);
                        let $link = $select.data('accountLedgerLink');

                        if (!$link || !$link.length) {
                            $link = $(
                                    '<a class="btn btn-sm btn-outline-primary mt-2 account-ledger-link" target="_blank" rel="noopener"></a>'
                                    )
                                .text(@json(__('messages.view_account_ledger')));
                            $select.data('accountLedgerLink', $link);

                            const $select2Container = $select.next('.select2');
                            ($select2Container.length ? $select2Container : $select).after($link);
                        }

                        const accountId = $select.val();
                        if (accountId && !Array.isArray(accountId)) {
                            const ledgerUrl = new URL(@json(route('partyAccount.ledger.report')), window.location.origin);
                            ledgerUrl.searchParams.append('detail_account_id[]', accountId);
                            $link.attr('href', ledgerUrl.toString()).show();
                        } else {
                            $link.removeAttr('href').hide();
                        }
                    }

                    $(function() {
                        $(accountSelector).each(function() {
                            updateAccountLedgerLink(this);
                        });
                    });

                    $(document).on('change select2:select select2:clear', accountSelector, function() {
                        updateAccountLedgerLink(this);
                    });

                    $(document).on('select2:open', accountSelector, function() {
                        const select = this;
                        window.setTimeout(function() {
                            updateAccountLedgerLink(select);
                        }, 0);
                    });
                })(jQuery);
            </script>
        @endif
    @endcan

    @yield('script')

    {{--  <script src="https://unpkg.com/simple-keyboard/build/index.js"></script>  --}}
    {{--  <script src="https://cdn.jsdelivr.net/npm/simple-keyboard@latest/build/index.js"></script>  --}}
    @yield('js')
</head>

<body>
    <!-- Page Container -->
    <!--
        Available classes for #page-container:

        SIDEBAR and SIDE OVERLAY

        'sidebar-r'                                 Right Sidebar and left Side Overlay (default is left Sidebar and right Side Overlay)
        'sidebar-mini'                              Mini hoverable Sidebar (screen width > 991px)
        'sidebar-o'                                 Visible Sidebar by default (screen width > 991px)
        'sidebar-o-xs'                              Visible Sidebar by default (screen width < 992px)
        'sidebar-dark'                              Dark themed sidebar

        'side-overlay-hover'                        Hoverable Side Overlay (screen width > 991px)
        'side-overlay-o'                            Visible Side Overlay by default

        'enable-page-overlay'                       Enables a visible clickable Page Overlay (closes Side Overlay on click) when Side Overlay opens

        'side-scroll'                               Enables custom scrolling on Sidebar and Side Overlay instead of native scrolling (screen width > 991px)

        HEADER

        ''                                          Static Header if no class is added
        'page-header-fixed'                         Fixed Header

        HEADER STYLE

        ''                                          Light themed Header
        'page-header-dark'                          Dark themed Header

        MAIN CONTENT LAYOUT

        ''                                          Full width Main Content if no class is added
        'main-content-boxed'                        Full width Main Content with a specific maximum width (screen width > 1200px)
        'main-content-narrow'                       Full width Main Content with a percentage width (screen width > 1200px)
    -->
    <div id="page-container"
        class="sidebar-o enable-page-overlay sidebar-dark side-scroll page-header-fixed main-content-narrow">
        <!-- Side Overlay-->
        <aside id="side-overlay" class="fs-sm">
            <!-- Side Header -->
            <div class="content-header border-bottom">
                <!-- User Avatar -->
                <a class="img-link me-1" href="javascript:void(0)">
                    <img class="img-avatar img-avatar32" src="{{ asset('media/avatars/avatar10.jpg') }}"
                        alt="">
                </a>
                <!-- END User Avatar -->

                <!-- User Info -->
                <div class="ms-2">
                    <a class="text-dark fw-semibold fs-sm" href="javascript:void(0)">John Smith</a>
                </div>
                <!-- END User Info -->

                <!-- Close Side Overlay -->
                <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                <a class="ms-auto btn btn-sm btn-alt-danger" href="javascript:void(0)" data-toggle="layout"
                    data-action="side_overlay_close">
                    <i class="fa fa-fw fa-times"></i>
                </a>
                <!-- END Close Side Overlay -->
            </div>

            <!-- END Side Header -->

            <!-- Side Content -->
            <div class="content-side">
                <p>
                    Content..
                </p>
            </div>
            <!-- END Side Content -->
        </aside>
        <!-- END Side Overlay -->

        <!-- Sidebar -->
        <!--
            Sidebar Mini Mode - Display Helper classes

            Adding 'smini-hide' class to an element will make it invisible (opacity: 0) when the sidebar is in mini mode
            Adding 'smini-show' class to an element will make it visible (opacity: 1) when the sidebar is in mini mode
                If you would like to disable the transition animation, make sure to also add the 'no-transition' class to your element

            Adding 'smini-hidden' to an element will hide it when the sidebar is in mini mode
            Adding 'smini-visible' to an element will show it (display: inline-block) only when the sidebar is in mini mode
            Adding 'smini-visible-block' to an element will show it (display: block) only when the sidebar is in mini mode
        -->

        @if (isset($selectedCompany))
            <nav id="sidebar" aria-label="Main Navigation">
                <!-- Side Header -->
                <div class="content-header">
                    <!-- Logo -->
                    <a class="font-semibold text-dual" href="/">
                        <span class="smini-visible">
                            <i class="fa fa-circle-notch text-primary"></i>
                        </span>
                        <span class="smini-hide fs-5 tracking-wider">@lang('messages.me_developers')<span
                                class="fw-normal"></span></span>
                    </a>
                    <!-- END Logo -->

                    <!-- Extra -->
                    <div class="d-flex align-items-center gap-3">
                        <!-- Dark Mode -->
                        <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-alt-secondary"
                                id="sidebar-dark-mode-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <i class="far fa-fw fa-moon" data-dark-mode-icon></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end smini-hide border-0"
                                aria-labelledby="sidebar-dark-mode-dropdown">
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2"
                                    data-toggle="layout" data-action="dark_mode_off" data-dark-mode="off">
                                    <i class="far fa-sun fa-fw opacity-50"></i>
                                    <span class="fs-sm fw-medium">Light</span>
                                </button>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2"
                                    data-toggle="layout" data-action="dark_mode_on" data-dark-mode="on">
                                    <i class="far fa-moon fa-fw opacity-50"></i>
                                    <span class="fs-sm fw-medium">Dark</span>
                                </button>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2"
                                    data-toggle="layout" data-action="dark_mode_system" data-dark-mode="system">
                                    <i class="fa fa-desktop fa-fw opacity-50"></i>
                                    <span class="fs-sm fw-medium">System</span>
                                </button>
                            </div>
                        </div>
                        <!-- END Dark Mode -->

                        <!-- Close Sidebar, Visible only on mobile screens -->
                        <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                        <a class="d-lg-none btn btn-sm btn-alt-secondary ms-1" data-toggle="layout"
                            data-action="sidebar_close" href="javascript:void(0)">
                            <i class="fa fa-fw fa-times"></i>
                        </a>
                        <!-- END Close Sidebar -->
                    </div>
                    <!-- END Extra -->
                </div>
                <!-- END Side Header -->

                <!-- Sidebar Scrolling -->
                <div class="js-sidebar-scroll">

                    <!-- Side Navigation -->
                    <div class="content-side">
                        <ul class="nav-main">
                            <li class="nav-main-item">
                                <a class="nav-main-link{{ request()->is('dashboard') ? ' active' : '' }}"
                                    href="/dashboard">
                                    <i class="nav-main-link-icon si si-cursor"></i>
                                    <span class="nav-main-link-name">@lang('menu.dashboard')</span>
                                </a>
                            </li>
                            @can('payroll.view')
                                <li class="nav-main-item">
                                    <a class="nav-main-link{{ request()->is('/payroll') ? ' active' : '' }}"
                                        href="/payroll">
                                        <i class="nav-main-link-icon si si-wallet"></i>
                                        <span class="nav-main-link-name">@lang('menu.payroll')</span>
                                    </a>
                                </li>
                            @endcan
                            {{--  <li class="nav-main-heading">Various</li>  --}}
                            <li
                                class="nav-main-item{{ request()->is('users*') ||
                                request()->is('admin/permissions*') ||
                                request()->is('admin/users-roles*') ||
                                request()->is('admin/roles*')
                                    ? ' open'
                                    : '' }}">

                                @can('admin.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-lock"></i>
                                        <span class="nav-main-link-name">@lang('menu.admin')</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('permissions.index') ? ' active' : '' }}"
                                                href="{{ route('permissions.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.users-permissions')</span>
                                            </a>
                                            <a class="nav-main-link{{ request()->routeIs('roles.index') ? ' active' : '' }}"
                                                href="{{ route('roles.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.roles-and-permissions')</span>
                                            </a>

                                            <a class="nav-main-link{{ request()->routeIs('users-roles.index') ? ' active' : '' }}"
                                                href="{{ route('users-roles.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.users-roles')</span>
                                            </a>
                                        </li>
                                    </ul>
                                @endcan
                            </li>

                            <li
                                class="nav-main-item{{ request()->is('users*') ||
                                request()->is('user-passwords*') ||
                                request()->is('companies*') ||
                                request()->is('itemRegistration*') ||
                                request()->is('groups*') ||
                                request()->is('projects*') ||
                                request()->is('cities*') ||
                                request()->is('residentials*') ||
                                request()->is('banks*') ||
                                request()->is('periods*') ||
                                request()->is('partyAccount.*') ||
                                request()->is('schedule-types*') ||
                                request()->is('casts*') ||
                                request()->is('warehouses*') ||
                                request()->is('units*') ||
                                request()->is('tehsils*') ||
                                request()->is('areas*') ||
                                request()->is('occupation-types*') ||
                                request()->is('phase-types*') ||
                                request()->is('departments*') ||
                                request()->is('road-categories*') ||
                                request()->is('road-specifications*') ||
                                request()->is('dealers*') ||
                                request()->is('parties*') ||
                                request()->is('relations*') ||
                                request()->is('registry-types*')
                                    ? ' open'
                                    : '' }}">

                                @canany(['registration.view', 'users.reset_password'])
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-plus"></i>
                                        <span class="nav-main-link-name">@lang('menu.registration')</span>
                                    </a>
                                    <ul class="nav-main-submenu">

                                        @can('user.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('users.index') ? ' active' : '' }}"
                                                    href="{{ route('users.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.users')</span>
                                                </a>
                                            </li>
                                        @endcan
                                        @can('users.reset_password')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('user-passwords.*') ? ' active' : '' }}"
                                                    href="{{ route('user-passwords.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.user-passwords')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('itemRegistration.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('itemRegistration.index') ? ' active' : '' }}"
                                                    href="{{ route('itemRegistration.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.Item-Registration')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('parties.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('parties.index') ? ' active' : '' }}"
                                                    href="{{ route('parties.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.party-registration')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('companies.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('companies.index') ? ' active' : '' }}"
                                                    href="{{ route('companies.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.companies')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        {{-- <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('unitRegistration.index') ? ' active' : '' }}"
                                                    href="{{ route('unitRegistration.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.unitRegistration')</span>
                                                </a>
                                        </li> --}}

                                        @can('relations.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('relations.index') ? ' active' : '' }}"
                                                    href="{{ route('relations.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.relations')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('groups.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('groups.index') ? ' active' : '' }}"
                                                    href="{{ route('groups.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.groups')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('projects.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('projects.*') ? ' active' : '' }}"
                                                    href="{{ route('projects.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.projects')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('cities.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('cities.index') ? ' active' : '' }}"
                                                    href="{{ route('cities.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.cities')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('residentials.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('residentials.index') ? ' active' : '' }}"
                                                    href="{{ route('residentials.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.residential-types')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('banks.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('banks.index') ? ' active' : '' }}"
                                                    href="{{ route('banks.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.banks')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('periods.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('periods.index') ? ' active' : '' }}"
                                                    href="{{ route('periods.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.schedule-periods')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('schedule-types.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('schedule-types.index') ? ' active' : '' }}"
                                                    href="{{ route('schedule-types.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.schedule-type')</span>
                                                </a>
                                            </li>
                                        @endcan
                                        @can('casts.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('casts.index') ? ' active' : '' }}"
                                                    href="{{ route('casts.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.casts')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('warehouses.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('warehouses.index') ? ' active' : '' }}"
                                                    href="{{ route('warehouses.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.warehouses')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('units.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('units.index') ? ' active' : '' }}"
                                                    href="{{ route('units.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.measurement-units')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('tehsils.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('tehsils.index') ? ' active' : '' }}"
                                                    href="{{ route('tehsils.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.tehsils')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('areas.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('areas.index') ? ' active' : '' }}"
                                                    href="{{ route('areas.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.areas')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('occupation-types.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('occupation-types.index') ? ' active' : '' }}"
                                                    href="{{ route('occupation-types.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.occupation-types')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('phase-types.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('phase-types.index') ? ' active' : '' }}"
                                                    href="{{ route('phase-types.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.phase-types')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('departments.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('departments.index') ? ' active' : '' }}"
                                                    href="{{ route('departments.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.department')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('registry-types.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('registry-types.index') ? ' active' : '' }}"
                                                    href="{{ route('registry-types.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.registry-types')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('road-categories.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs('road-categories.index') ? ' active' : '' }}"
                                                    href="{{ route('road-categories.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.road-category')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        @can('road-specifications.index')
                                            <li class="nav-main-item">
                                                <a class="nav-main-link{{ request()->routeIs(patterns: 'road-specifications.index') ? ' active' : '' }}"
                                                    href="{{ route('road-specifications.index') }}">
                                                    <span class="nav-main-link-name">@lang('menu.roads-specification')</span>
                                                </a>
                                            </li>
                                        @endcan

                                        {{-- @can('register.road-specification')  --}}
                                        {{-- <li class="nav-main-item">
                                        <a class="nav-main-link{{ request()->routeIs(patterns: 'dealers.index') ? ' active' : '' }}"
                                            href="{{ route('dealers.index') }}">
                                            <span class="nav-main-link-name">@lang('menu.dealers')</span>
                                        </a>
                                            </li> --}}
                                        {{--  @endcan  --}}
                                    </ul>
                                @endcan
                            </li>

                            <li
                                class="nav-main-item{{ request()->is('users*') ||
                                request()->is('main-heads*') ||
                                request()->is('control-heads*') ||
                                request()->is('sub-heads*') ||
                                request()->is('sub-sub-heads*') ||
                                request()->is('sub-sub-sub-heads*') ||
                                request()->is('detail-accounts*') ||
                                request()->is('products*') ||
                                request()->is('vouchers*') ||
                                request()->is('partyAccount*') ||
                                request()->is('bank-payment-voucher*') ||
                                request()->is('bank-receipt-voucher*') ||
                                request()->is('cash-payment-voucher*') ||
                                request()->is('cash-receipt-voucher*') ||
                                request()->routeIs('jv-voucher.*') ||
                                request()->routeIs('client-invoices.*') ||
                                request()->routeIs('receipts.*')
                                    ? ' open'
                                    : '' }}">

                                @can('accounts.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-calculator"></i>
                                        <span class="nav-main-link-name">@lang('menu.account_module')</span>
                                    </a>
                                @endcan
                                <ul class="nav-main-submenu">

                                    {{-- @can('user.list') --}}
                                    <li
                                        class="nav-main-item{{ request()->routeIs('main-heads.*') || request()->routeIs('control-heads.*') || request()->routeIs('sub-heads.*') || request()->routeIs('sub-sub-heads.*') || request()->routeIs('sub-sub-sub-heads.*') || request()->routeIs('detail-accounts.*') || request()->routeIs('detail-accounts.tree') || request()->routeIs('products.*') ? ' open' : '' }}">
                                        @can('chart_of_account.view')
                                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                aria-haspopup="true" aria-expanded="true" href="#">

                                                <span class="nav-main-link-name">@lang('menu.chart_of_account')</span>
                                            </a>
                                            <ul class="nav-main-submenu">
                                                @can('main_head.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('main-heads.index') ? ' active' : '' }}"
                                                            href="{{ route('main-heads.index') }}">
                                                            <span class="nav-main-link-name">@lang('menu.main-heads')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('control_head.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('control-heads.index') ? ' active' : '' }}"
                                                            href="{{ route('control-heads.index') }}">
                                                            <span class="nav-main-link-name">@lang('menu.control-heads')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('sub_head.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('sub-heads.index') ? ' active' : '' }}"
                                                            href="{{ route('sub-heads.index') }}">
                                                            <span class="nav-main-link-name">@lang('menu.sub-heads')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('sub_sub_head.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('sub-sub-heads.index') ? ' active' : '' }}"
                                                            href="{{ route('sub-sub-heads.index') }}">
                                                            <span class="nav-main-link-name">@lang('menu.sub-sub-heads')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('sub_sub_sub_head.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('sub-sub-sub-heads.index') ? ' active' : '' }}"
                                                            href="{{ route('sub-sub-sub-heads.index') }}">
                                                            <span class="nav-main-link-name">@lang('menu.sub-sub-sub-heads')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('products.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('products.index') ? ' active' : '' }}"
                                                            href="{{ route('products.index') }}">
                                                            <span class="nav-main-link-name">@lang('menu.products')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('detailAccounts.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('detail-accounts.index') ? ' active' : '' }}"
                                                            href="{{ route('detail-accounts.index') }}">
                                                            <span class="nav-main-link-name">@lang('menu.detail-accounts')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                                @can('TreeView.list')
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link{{ request()->routeIs('detail-accounts.tree') ? ' active' : '' }}"
                                                            href="{{ route('detail-accounts.tree') }}">
                                                            <span class="nav-main-link-name">@lang('menu.accounts_tree')</span>
                                                        </a>
                                                    </li>
                                                @endcan
                                            </ul>
                                        @endcan
                                    </li>

                                    <li
                                        class="nav-main-item{{ request()->routeIs('bank-payment-voucher.*') || request()->routeIs('bank-receipt-voucher.*') || request()->routeIs('bank-receipt-voucher.approval-list') || request()->routeIs('cash-payment-voucher.*') || request()->routeIs('cash-receipt-voucher.*') || request()->routeIs('jv-voucher.*') ? ' open' : '' }}">
                                        @can('vouchers.view')
                                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                aria-haspopup="true" aria-expanded="true" href="#">
                                                <span class="nav-main-link-name">@lang('menu.vouchers')</span>
                                            </a>
                                        @endcan
                                        <ul class="nav-main-submenu">
                                            @can('bpv.list')
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('bank-payment-voucher.*') ? ' active' : '' }}"
                                                        href="{{ route('bank-payment-voucher.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.bpv')</span>
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('brv.list')
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('bank-receipt-voucher.*') ? ' active' : '' }}"
                                                        href="{{ route('bank-receipt-voucher.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.brv')</span>
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('cpv.list')
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('cash-payment-voucher.*') ? ' active' : '' }}"
                                                        href="{{ route('cash-payment-voucher.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.cpv')</span>
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('crv.list')
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('cash-receipt-voucher.*') ? ' active' : '' }}"
                                                        href="{{ route('cash-receipt-voucher.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.crv')</span>
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('jv.list')
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('jv-voucher.*') ? ' active' : '' }}"
                                                        href="{{ route('jv-voucher.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.journal_voucher')</span>
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>

                                    </li>

                                    {{-- <li
                                            class="nav-main-item{{ request()->routeIs('client-invoices.*') || request()->routeIs('receipts.*') ? ' open' : '' }}">
                                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                aria-haspopup="true" aria-expanded="true" href="#">
                                                <span class="nav-main-link-name">@lang('menu.client-invoices')</span>
                                            </a>
                                            <ul class="nav-main-submenu">
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('client-invoices.*') ? ' active' : '' }}"
                                                        href="{{ route('client-invoices.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.client-invoices')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('receipts.outstanding') ? ' active' : '' }}"
                                                        href="{{ route('receipts.outstanding') }}">
                                                        <span class="nav-main-link-name">@lang('menu.outstanding-receivables')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('receipts.history') ? ' active' : '' }}"
                                                        href="{{ route('receipts.history') }}">
                                                        <span class="nav-main-link-name">@lang('menu.receipt-history')</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li> --}}

                                    <li
                                        class="nav-main-item{{ request()->routeIs('partyAccount.*') ? ' open' : '' }}">
                                        @can('partyLedger.view')
                                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                aria-haspopup="true" aria-expanded="true" href="#">
                                                <span class="nav-main-link-name">@lang('menu.ledgers')</span>
                                            </a>
                                            <ul class="nav-main-submenu">
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('partyAccount.ledger') ? ' active' : '' }}"
                                                        href="{{ route('partyAccount.ledger') }}">
                                                        <span class="nav-main-link-name">@lang('menu.party_ledger')</span>
                                                    </a>
                                                </li>

                                            </ul>
                                        @endcan
                                    </li>
                                </ul>

                            </li>


                            <li
                                class="nav-main-item{{ request()->routeIs('bookings.*') || request()->routeIs('bookingReturns.*') || request()->routeIs('registry-order.*') || request()->routeIs('possession-letter.*') ? ' open' : '' }}">
                                @can('booking-module.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-plus"></i>
                                        <span class="nav-main-link-name">@lang('menu.booking')</span>
                                    </a>
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('bookings.index') ? ' active' : '' }}"
                                                href="{{ route('bookings.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.booking_application')</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('bookings.bookingListing') ? ' active' : '' }}"
                                                href="{{ route('bookings.bookingListing') }}">
                                                <span class="nav-main-link-name">@lang('messages.bookings')</span>
                                            </a>
                                        </li>

                                        <li
                                            class="nav-main-item{{ request()->routeIs('bookingReturns.*') ? ' open' : '' }}">
                                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                aria-haspopup="true" aria-expanded="true" href="#">
                                                <span class="nav-main-link-name">@lang('menu.booking-return')</span>
                                            </a>
                                            <ul class="nav-main-submenu">
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('bookingReturns.bookingListing') ? ' active' : '' }}"
                                                        href="{{ route('bookingReturns.bookingListing') }}">
                                                        <span class="nav-main-link-name">@lang('menu.approved_bookings_cancellation')</span>
                                                    </a>
                                                </li>

                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('bookingReturns.index') ? ' active' : '' }}"
                                                        href="{{ route('bookingReturns.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.bookingReturn')</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>

                                        <li
                                            class="nav-main-item{{ request()->routeIs('registry-order.*') ? ' open' : '' }}">
                                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                aria-haspopup="true" aria-expanded="true" href="#">
                                                <span class="nav-main-link-name">@lang('menu.registry-order')</span>
                                            </a>
                                            <ul class="nav-main-submenu">
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('registry-order.bookingListing') ? ' active' : '' }}"
                                                        href="{{ route('registry-order.bookingListing') }}">
                                                        <span class="nav-main-link-name">@lang('menu.approved_bookings_registry_letters')</span>
                                                    </a>
                                                </li>

                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('registry-order.index') ? ' active' : '' }}"
                                                        href="{{ route('registry-order.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.registry-order')</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>

                                        <li
                                            class="nav-main-item{{ request()->routeIs('possession-letter.*') ? ' open' : '' }}">
                                            <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                aria-haspopup="true" aria-expanded="true" href="#">
                                                <span class="nav-main-link-name">@lang('menu.possession-letter')</span>
                                            </a>
                                            <ul class="nav-main-submenu">
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('possession-letter.bookingListing') ? ' active' : '' }}"
                                                        href="{{ route('possession-letter.bookingListing') }}">
                                                        <span class="nav-main-link-name">@lang('menu.approved_bookings_possession_letters')</span>
                                                    </a>
                                                </li>

                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('possession-letter.index') ? ' active' : '' }}"
                                                        href="{{ route('possession-letter.index') }}">
                                                        <span class="nav-main-link-name">@lang('menu.possession-letter')</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </li>

                                    </ul>
                                @endcan
                            </li>

                            <li
                                class="nav-main-item{{ request()->is('purchase-order*') || request()->is('grn*') || request()->is('purchase-invoice*') || request()->is('purchase-return*') ? ' open' : '' }}">
                                @can('purchase-module.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-basket"></i>
                                        <span class="nav-main-link-name">@lang('menu.purchase-module')</span>
                                    </a>

                                    <ul class="nav-main-submenu">
                                        <li
                                            class="nav-main-item{{ request()->routeIs('purchase-module.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('purchase-order*') ? ' active' : '' }}"
                                                href="{{ route('purchase-order.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.purchase-order')</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('grn*') ? ' active' : '' }}"
                                                href="{{ route('grn.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.grn')</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('purchase-invoice*') ? ' active' : '' }}"
                                                href="{{ route('purchase-invoice.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.purchaseInvoice')</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('purchase-return*') ? ' active' : '' }}"
                                                href="{{ route('purchase-return.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.purchaseReturn')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('plot-purchase-invoice*') ? ' active' : '' }}"
                                                href="{{ route('plot-purchase-invoice.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.plotPurchaseInvoice')</span>
                                            </a>
                                        </li>
                                    </ul>
                                @endcan
                            </li>

                            <li class="nav-main-item{{ request()->is('sale-invoice*') ? ' open' : '' }}">
                                @can('sale-module.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-basket"></i>
                                        <span class="nav-main-link-name">@lang('menu.sale-module')</span>
                                    </a>

                                    <ul class="nav-main-submenu">

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('sale-invoice*') ? ' active' : '' }}"
                                                href="{{ route('sale-invoice.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.saleInvoice')</span>
                                            </a>
                                        </li>

                                    </ul>
                                @endcan
                            </li>

                            <li
                                class="nav-main-item{{ request()->is('construction-site*') || request()->is('tender*') || request()->is('boq-masters*') || request()->is('work-orders*') || request()->is('work-progress*') || request()->is('contractor-bills*') || request()->is('construction/reports*') ? ' open' : '' }}">
                                @can('construction-module.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-home"></i>
                                        <span class="nav-main-link-name">@lang('menu.construction-module')</span>
                                    </a>

                                    <ul class="nav-main-submenu">

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('construction.reports*') ? ' active' : '' }}"
                                                href="{{ route('construction.reports.profitability') }}">
                                                <span class="nav-main-link-name">@lang('menu.construction-profitability')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('construction.reports*') ? ' active' : '' }}"
                                                href="{{ route('construction.reports.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.construction-reports')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('construction-sites*') ? ' active' : '' }}"
                                                href="{{ route('construction-sites.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.construction-site')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('tenders*') ? ' active' : '' }}"
                                                href="{{ route('tenders.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.tender')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('boq-masters*') ? ' active' : '' }}"
                                                href="{{ route('boq-masters.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.boq')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('work-orders*') ? ' active' : '' }}"
                                                href="{{ route('work-orders.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.work-order')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('work-progress*') ? ' active' : '' }}"
                                                href="{{ route('work-progress.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.work-progress')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('contractor-bills*') ? ' active' : '' }}"
                                                href="{{ route('contractor-bills.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.contractor-bill')</span>
                                            </a>
                                        </li>


                                    </ul>
                                @endcan
                            </li>
                            {{--  <li class="nav-main-item">
                                <a class="nav-main-link{{ request()->routeIs('payroll') ? ' active' : '' }}"
                                    href="{{ route('payroll') }}">
                                    <span class="nav-main-link-name">@lang('menu.payroll')</span>
                                </a>
                            </li>  --}}

                            <li
                                class="nav-main-item{{ request()->is('land-module*') || request()->is('grn*') || request()->is('land-registration*') || request()->is('transfer-land*') ? ' open' : '' }}">
                                @can('land-module.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-layers"></i>
                                        <span class="nav-main-link-name">@lang('menu.land-module')</span>
                                    </a>

                                    <ul class="nav-main-submenu">
                                        <li
                                            class="nav-main-item{{ request()->routeIs('land-module.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('land-registration*') ? ' active' : '' }}"
                                                href="{{ route('lands.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.land-registration')</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('land-transfer*') ? ' active' : '' }}"
                                                href="{{ route('land-transfers.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.land-transfer')</span>
                                            </a>
                                        </li>
                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('land-report*') ? ' active' : '' }}"
                                                href="{{ route('land-report.area-summary') }}">
                                                <span class="nav-main-link-name">@lang('menu.land-report')</span>
                                            </a>
                                        </li>
                                    </ul>
                                @endcan
                            </li>

                            <li class="nav-main-item{{ request()->is('reports*') ? ' open' : '' }}">
                                @can('reports.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-chart"></i>
                                        <span class="nav-main-link-name">@lang('menu.reports')</span>
                                    </a>

                                    <ul class="nav-main-submenu">
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.recovery.sheet.view.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.recovery.sheet.view*') ? ' active' : '' }}"
                                                href="{{ route('reports.recovery.sheet.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.recovery-sheet')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('bankBook.view') ? ' active' : '' }}"
                                                href="{{ route('bankBook.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.bank_book')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('generalJournal.ledger') ? ' active' : '' }}"
                                                href="{{ route('generalJournal.ledger') }}">
                                                <span class="nav-main-link-name">@lang('menu.general_journal_ledger')</span>
                                            </a>
                                        </li>

                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.stock-report.filter') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.stock-report.filter') ? ' active' : '' }}"
                                                href="{{ route('reports.stock-report.filter') }}">
                                                <span class="nav-main-link-name">@lang('menu.stock-report')</span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-main-item{{ request()->routeIs('available-plots.filter') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('available-plots.filter') ? ' active' : '' }}"
                                                href="{{ route('available-plots.filter') }}">
                                                <span class="nav-main-link-name">@lang('menu.available-plots-report')</span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.bill.aging.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.bill.aging.*') ? ' active' : '' }}"
                                                href="{{ route('reports.bill.aging.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.bill-aging')</span>
                                            </a>
                                        </li>
                                        {{-- <li
                                            class="nav-main-item{{ request()->routeIs('reports.account-statement.index') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.account-statement.index') ? ' active' : '' }}"
                                                href="{{ route('reports.account-statement.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.account-statement')</span>
                                            </a>
                                        </li> --}}
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.trial.balance.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.trial.balance.*') ? ' active' : '' }}"
                                                href="{{ route('reports.trial.balance.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.trial-balance')</span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.balance.sheet.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.balance.sheet.*') ? ' active' : '' }}"
                                                href="{{ route('reports.balance.sheet.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.balance-sheet')</span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.profit.loss.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.profit.loss.*') ? ' active' : '' }}"
                                                href="{{ route('reports.profit.loss.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.profit-loss')</span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.financial.activity.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.financial.activity.*') ? ' active' : '' }}"
                                                href="{{ route('reports.financial.activity.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.financial-activity')</span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.financial.position.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.financial.position.*') ? ' active' : '' }}"
                                                href="{{ route('reports.financial.position.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.financial-position')</span>
                                            </a>
                                        </li>
                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.audit.control.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.audit.control.*') ? ' active' : '' }}"
                                                href="{{ route('reports.audit.control.view') }}">
                                                <span class="nav-main-link-name">@lang('menu.audit-control')</span>
                                            </a>
                                        </li>

                                        <li
                                            class="nav-main-item{{ request()->routeIs('reports.sale-report.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('reports.sale-report.*') ? ' active' : '' }}"
                                                href="{{ route('reports.sale-report.filter') }}">
                                                <span class="nav-main-link-name">@lang('menu.sale_report')</span>
                                            </a>
                                        </li>
                                    </ul>
                                @endcan
                            </li>

                            <li
                                class="nav-main-item{{ request()->is('exective-reports*') || request()->is('exective-reports.direct-products.filter.*') || request()->routeIs('executive-reports.notebooks.*', 'executive-reports.monthly-reports.*', 'reports.trial.balance.*', 'reports.balance.sheet.*', 'reports.profit.loss.*', 'reports.bill.aging.*', 'bank-receipt-voucher.approval-list', 'products.index', 'bookings.bookingListing', 'purchase-order.index', 'grn.index', 'purchase-invoice.index', 'plot-purchase-invoice.index', 'sale-invoice.index', 'purchase-return.index', 'bookingReturns.index', 'client-invoices.index', 'contractor-bills.index') ? ' open' : '' }}">
                                @can('executive-reports.view')
                                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                        aria-haspopup="true" aria-expanded="true" href="#">
                                        <i class="nav-main-link-icon si si-chart"></i>
                                        <span class="nav-main-link-name">@lang('menu.executive-reports')</span>
                                    </a>

                                    <ul class="nav-main-submenu">
                                        @canany(['brv-approval.list', 'products.list', 'booking-module.view',
                                            'purchase-module.view', 'sale-module.view', 'construction-module.view'])
                                            <li
                                                class="nav-main-item{{ request()->routeIs('bank-receipt-voucher.approval-list', 'products.index', 'bookings.bookingListing', 'purchase-order.index', 'grn.index', 'purchase-invoice.index', 'plot-purchase-invoice.index', 'sale-invoice.index', 'purchase-return.index', 'bookingReturns.index', 'client-invoices.index', 'contractor-bills.index') ? ' open' : '' }}">
                                                <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu"
                                                    aria-haspopup="true" aria-expanded="true" href="#">
                                                    <span class="nav-main-link-name">@lang('menu.approvals')</span>
                                                </a>
                                                <ul class="nav-main-submenu">
                                                    @can('brv-approval.list')
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('bank-receipt-voucher.approval-list') ? ' active' : '' }}"
                                                                href="{{ route('bank-receipt-voucher.approval-list', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.brv_approval')</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('products.list')
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('products.index') ? ' active' : '' }}"
                                                                href="{{ route('products.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.product_approvals')</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('booking-module.view')
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('bookings.bookingListing') ? ' active' : '' }}"
                                                                href="{{ route('bookings.bookingListing', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.booking_approvals')</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('bookingReturns.index') ? ' active' : '' }}"
                                                                href="{{ route('bookingReturns.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.booking_return_approvals')</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('purchase-module.view')
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('purchase-order.index') ? ' active' : '' }}"
                                                                href="{{ route('purchase-order.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.purchase_order_approvals')</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('grn.index') ? ' active' : '' }}"
                                                                href="{{ route('grn.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.grn_approvals')</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('purchase-invoice.index') ? ' active' : '' }}"
                                                                href="{{ route('purchase-invoice.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.purchase_invoice_approvals')</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('plot-purchase-invoice.index') ? ' active' : '' }}"
                                                                href="{{ route('plot-purchase-invoice.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.plot_purchase_approvals')</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('purchase-return.index') ? ' active' : '' }}"
                                                                href="{{ route('purchase-return.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.purchase_return_approvals')</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('sale-module.view')
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('sale-invoice.index') ? ' active' : '' }}"
                                                                href="{{ route('sale-invoice.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.sale_invoice_approvals')</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('client-invoices.index') ? ' active' : '' }}"
                                                                href="{{ route('client-invoices.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.client_invoice_approvals')</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('construction-module.view')
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link{{ request()->routeIs('contractor-bills.index') ? ' active' : '' }}"
                                                                href="{{ route('contractor-bills.index', ['approval_queue' => 1]) }}">
                                                                <span class="nav-main-link-name">@lang('menu.contractor_bill_approvals')</span>
                                                            </a>
                                                        </li>
                                                    @endcan
                                                </ul>
                                            </li>
                                        @endcanany

                                        <li
                                            class="nav-main-item{{ request()->routeIs('exective-reports.direct-products.filter.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('exective-reports.direct-products.filter.*') ? ' active' : '' }}"
                                                href="{{ route('exective-reports.direct-products.filter') }}">
                                                <span class="nav-main-link-name">@lang('menu.direct-products-report')</span>
                                            </a>
                                        </li>

                                        <li
                                            class="nav-main-item{{ request()->routeIs('exective.reports.booking.report.filter.*') ? ' open' : '' }}">
                                            <a class="nav-main-link{{ request()->routeIs('exective.reports.booking.report.filter.*') ? ' active' : '' }}"
                                                href="{{ route('exective.reports.booking.report.filter') }}">
                                                <span class="nav-main-link-name">@lang('menu.booking-report')</span>
                                            </a>
                                        </li>

                                        <li class="nav-main-item{{ request()->routeIs('executive-reports.monthly-reports.*', 'reports.trial.balance.*', 'reports.balance.sheet.*', 'reports.profit.loss.*', 'reports.bill.aging.*') ? ' open' : '' }}">
                                            <a class="nav-main-link nav-main-link-submenu{{ request()->routeIs('executive-reports.monthly-reports.*', 'reports.trial.balance.*', 'reports.balance.sheet.*', 'reports.profit.loss.*', 'reports.bill.aging.*') ? ' active' : '' }}"
                                                data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                                                <span class="nav-main-link-name">@lang('menu.monthly-reports')</span>
                                            </a>
                                            <ul class="nav-main-submenu">
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('executive-reports.monthly-reports.receiving.*') ? ' active' : '' }}"
                                                        href="{{ route('executive-reports.monthly-reports.receiving.filter') }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-receiving-report')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('executive-reports.monthly-reports.expenses.*') ? ' active' : '' }}"
                                                        href="{{ route('executive-reports.monthly-reports.expenses.filter') }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-expense-report')</span>
                                                    </a>
                                                </li>
                                                {{-- <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('executive-reports.monthly-reports.payables.*') ? ' active' : '' }}"
                                                        href="{{ route('executive-reports.monthly-reports.payables.filter') }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-payable-report')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('executive-reports.monthly-reports.income.*') ? ' active' : '' }}"
                                                        href="{{ route('executive-reports.monthly-reports.income.filter') }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-income-report')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('reports.trial.balance.*') ? ' active' : '' }}"
                                                        href="{{ route('reports.trial.balance.view', ['as_of_date' => now()->endOfMonth()->format('d-m-Y')]) }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-trial-balance')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('reports.profit.loss.*') ? ' active' : '' }}"
                                                        href="{{ route('reports.profit.loss.view', ['from_date' => now()->startOfMonth()->format('Y-m-d'), 'to_date' => now()->endOfMonth()->format('Y-m-d')]) }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-profitability-report')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('reports.balance.sheet.*') ? ' active' : '' }}"
                                                        href="{{ route('reports.balance.sheet.view', ['as_of_date' => now()->endOfMonth()->format('d-m-Y')]) }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-balance-sheet')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('executive-reports.monthly-reports.cash-flow.*') ? ' active' : '' }}"
                                                        href="{{ route('executive-reports.monthly-reports.cash-flow.filter') }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-cash-flow-report')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('reports.bill.aging.*') && request('report_type') === 'receivable' ? ' active' : '' }}"
                                                        href="{{ route('reports.bill.aging.view', ['report_type' => 'receivable', 'as_of_date' => now()->endOfMonth()->format('d-m-Y')]) }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-receivables-aging')</span>
                                                    </a>
                                                </li>
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link{{ request()->routeIs('reports.bill.aging.*') && request('report_type') === 'payable' ? ' active' : '' }}"
                                                        href="{{ route('reports.bill.aging.view', ['report_type' => 'payable', 'as_of_date' => now()->endOfMonth()->format('d-m-Y')]) }}">
                                                        <span class="nav-main-link-name">@lang('menu.monthly-payables-aging')</span>
                                                    </a>
                                                </li> --}}
                                            </ul>
                                        </li>

                                        <li class="nav-main-item">
                                            <a class="nav-main-link{{ request()->routeIs('executive-reports.notebooks.*') ? ' active' : '' }}"
                                                href="{{ route('executive-reports.notebooks.index') }}">
                                                <span class="nav-main-link-name">@lang('menu.notebooks')</span>
                                            </a>
                                        </li>


                                        {{-- <li class="nav-item">

                                            <a href="{{ route('exective.reports.booking.report.filter') }}"
                                                class="nav-link">

                                                <i class="nav-icon fas fa-money-bill-wave"></i>

                                                <p>

                                                    {{ app()->getLocale() == 'ur' ? 'بکنگ پیمنٹ رپورٹ' : 'Booking Payment Report' }}

                                                </p>

                                            </a>

                                        </li> --}}

                                    </ul>
                                @endcan
                            </li>

                            <li class="nav-main-heading">More</li>
                            @can('audit-log.view')
                                <li class="nav-main-item">
                                    <a class="nav-main-link{{ request()->routeIs('audit-logs.index') ? ' active' : '' }}"
                                        href="{{ route('audit-logs.index') }}">
                                        <span class="nav-main-link-name">@lang('menu.audit-log')</span>
                                    </a>
                                </li>
                            @endcan

                        </ul>
                    </div>
                </div>
            </nav>
        @endif

        <header id="page-header">
            <!-- Header Content -->
            <div class="content-header">
                <!-- Left Section -->
                <div class="d-flex align-items-center">
                    <!-- Toggle Sidebar -->
                    <!-- Layout API, functionality initialized in Template._uiApiLayout()-->
                    <button type="button" class="btn btn-sm btn-alt-secondary me-2 d-lg-none" data-toggle="layout"
                        data-action="sidebar_toggle">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                    <!-- END Toggle Sidebar -->

                    <!-- Open Search Section (visible on smaller screens) -->
                    <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                    <button type="button" class="btn btn-sm btn-alt-secondary" data-toggle="layout"
                        data-action="header_search_on">
                        <i class="fa fa-fw fa-search"></i>
                    </button>
                    <!-- END Open Search Section -->

                    <!-- Search Form (visible on larger screens) -->
                    <div class="d-none d-md-inline-block">
                        <div class="d-flex align-items-center px-2 text-dark fw-bold">
                            @if (isset($selectedCompany))
                                <img src="{{ $selectedCompany->logo ? asset('storage/' . $selectedCompany->logo) : asset('images/avatar.jpg') }}"
                                    alt="Logo" style="height: 30px; width: auto; margin-right: 10px;" />

                                <span>{{ $selectedCompany->{'name_' . app()->getLocale()} }}</span>
                            @else
                                <i class="fa fa-building me-2 text-primary"></i>
                            @endif
                        </div>
                    </div>
                    <!-- END Search Form -->
                </div>
                <!-- END Left Section -->
                <!-- Right Section -->
                <div class="d-flex align-items-center">
                    <!-- User Dropdown -->
                    @auth
                        <div class="dropdown d-inline-block ms-2">
                            <button type="button" class="btn btn-sm btn-alt-secondary d-flex align-items-center"
                                id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                                aria-expanded="false">
                                <img class="rounded-circle"
                                    src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/avatar.jpg') }}"
                                    alt="Header Avatar" style="width: 21px;">
                                <span
                                    class="d-none d-sm-inline-block ms-2">{{ auth()->user()->{'name_' . app()->getLocale()} }}</span>
                                <i class="fa fa-fw fa-angle-down d-none d-sm-inline-block ms-1 mt-1"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-md dropdown-menu-end p-0 border-0"
                                aria-labelledby="page-header-user-dropdown">
                                <div class="p-3 text-center bg-body-light border-bottom rounded-top">
                                    <img class="img-avatar img-avatar48 img-avatar-thumb"
                                        src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/avatar.jpg') }}"
                                        alt="">
                                    <p class="mt-2 mb-0 fw-medium">{{ auth()->user()->{'name_' . app()->getLocale()} }}
                                    </p>
                                    {{--  <p class="mb-0 text-muted fs-sm fw-medium">Web Developer</p>  --}}
                                </div>
                                {{--  <div class="p-2">
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                <span class="fs-sm fw-medium">Inbox</span>
                                <span class="badge rounded-pill bg-primary ms-2">3</span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                <span class="fs-sm fw-medium">Profile</span>
                                <span class="badge rounded-pill bg-primary ms-2">1</span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                <span class="fs-sm fw-medium">Settings</span>
                                </a>
                            </div>  --}}

                                <div role="separator" class="dropdown-divider m-0"></div>
                                <div class="p-2">
                                    {{--  <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                <span class="fs-sm fw-medium">Lock Account</span>
                                </a>  --}}
                                    <a class="dropdown-item d-flex align-items-center justify-content-between"
                                        href="#"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <span class="fs-sm fw-medium">@lang('messages.logout')</span>
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endauth
                    <!-- Language Selector -->
                    <br>

                    <body>
                        <div class="language-switcher">
                            <a href="{{ route('language.switch', 'en') }}">English</a> |
                            <a href="{{ route('language.switch', 'ur') }}">اردو</a>
                        </div>
                        {{--  <!-- Session/Locale Debug - Remove after testing -->
                            <form action="{{ route('locale.change') }}" method="POST">
                    @csrf
                    <select name="locale" onchange="this.form.submit()">
                        <option value="en"{{ app()->getLocale() == 'en' ? ' selected' : '' }}>English</option>
                        <option value="es"{{ app()->getLocale() == 'es' ? ' selected' : '' }}>Urdu</option>
                        <!-- Additional language options -->
                    </select>
                        </form>  --}}

                        <!-- Page Container -->
                        <!--
                    Available classes for #page-container:

                    <!-- END User Dropdown -->

                        <!-- Notifications Dropdown -->
                        @can('view-notifications')


                            <div class="dropdown d-inline-block ms-2">
                                <button type="button" class="btn btn-sm btn-alt-secondary position-relative"
                                    id="page-header-notifications-dropdown" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false" aria-label="@lang('messages.notifications')">
                                    <i class="fa fa-fw fa-bell"></i>
                                    @if ($unreadNotificationCount > 0)
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                                        </span>
                                    @endif
                                </button>
                                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0 border-0 fs-sm"
                                    aria-labelledby="page-header-notifications-dropdown">
                                    <div
                                        class="p-2 bg-body-light border-bottom d-flex justify-content-between align-items-center rounded-top">
                                        <span class="fw-semibold">@lang('messages.notifications')</span>
                                        @if ($unreadNotificationCount > 0)
                                            <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-link p-0">
                                                    @lang('messages.mark_all_read')
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                    <ul class="nav-items mb-0">
                                        @forelse ($recentNotifications as $notification)
                                            @php
                                                $notificationData = $notification->data;
                                                $localeSuffix = app()->getLocale() === 'ur' ? 'ur' : 'en';
                                            @endphp
                                            <li class="{{ $notification->read_at ? '' : 'bg-body-light' }}">
                                                <form method="POST"
                                                    action="{{ route('notifications.open', $notification->id) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="dropdown-item text-dark d-flex align-items-start py-2 text-wrap">
                                                        <i class="fa fa-fw fa-clipboard-check text-primary me-2 mt-1"></i>
                                                        <span class="flex-grow-1">
                                                            <span
                                                                class="d-block {{ $notification->read_at ? '' : 'fw-semibold' }}">
                                                                {{ $notificationData['title_' . $localeSuffix] ?? __('messages.notifications') }}
                                                            </span>
                                                            <small class="text-muted">
                                                                {{ $notificationData['message_' . $localeSuffix] ?? '' }}
                                                                · {{ $notification->created_at->diffForHumans() }}
                                                            </small>
                                                        </span>
                                                    </button>
                                                </form>
                                            </li>
                                        @empty
                                            <li class="p-3 text-center text-muted">@lang('messages.no_notifications')</li>
                                        @endforelse
                                    </ul>
                                    <div class="p-2 border-top text-center">
                                        <a class="d-inline-block fw-medium" href="{{ route('notifications.index') }}">
                                            @lang('messages.view_all_notifications')
                                        </a>
                                    </div>
                                </div>
                            </div>

                        @endcan
                        <!-- END Notifications Dropdown -->

                        <!-- Toggle Side Overlay -->
                        <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                        {{--  <button type="button" class="btn btn-sm btn-alt-secondary ms-2" data-toggle="layout" data-action="side_overlay_toggle">
                            <i class="fa fa-fw fa-list-ul fa-flip-horizontal"></i>
                        </button>  --}}
                        <!-- END Toggle Side Overlay -->
                </div>
                <!-- END Right Section -->
            </div>
            <!-- END Header Content -->

            <!-- Header Search -->
            <div id="page-header-search" class="overlay-header bg-body-extra-light">
                <div class="content-header">
                    <div class="w-100" role="search">
                        <div class="input-group">
                            <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                            <button type="button" class="btn btn-alt-danger" data-toggle="layout"
                                data-action="header_search_off">
                                <i class="fa fa-fw fa-times-circle"></i>
                            </button>
                            <input type="search" class="form-control" placeholder="@lang('messages.search_current_page')"
                                id="page-header-search-input" data-active-page-search
                                aria-label="@lang('messages.search_current_page')">
                            <span class="input-group-text small" data-active-page-search-status aria-live="polite"></span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END Header Search -->

            <!-- Header Loader -->
            <!-- Please check out the Loaders page under Components category to see examples of showing/hiding it -->
            <div id="page-header-loader" class="overlay-header bg-body-extra-light">
                <div class="content-header">
                    <div class="w-100 text-center">
                        <i class="fa fa-fw fa-circle-notch fa-spin"></i>
                    </div>
                </div>
            </div>
            <!-- END Header Loader -->
        </header>
        <!-- END Header -->

        <!-- Main Container -->
        <main id="main-container">
            @yield('content')
        </main>
        <!-- END Main Container -->

        <!-- Footer -->
        {{--  <footer id="page-footer" class="bg-body-light">
                        <div class="content py-3">
                            <div class="row fs-sm">
                            <div class="col-sm-6 order-sm-2 py-1 text-center text-sm-end">
                                Crafted with <i class="fa fa-heart text-danger"></i> by <a class="fw-semibold" href="https://pixelcave.com" target="_blank">pixelcave</a>
                            </div>
                            <div class="col-sm-6 order-sm-1 py-1 text-center text-sm-start">
                                <a class="fw-semibold" href="https://pixelcave.com/products/oneui" target="_blank">OneUI</a> &copy; <span data-toggle="year-copy"></span>
                            </div>
                            </div>
                        </div>
                        </footer>  --}}
        <!-- END Footer -->
    </div>
    <!-- END Page Container -->
</body>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm modal-dialog-popin">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                <h5 class="modal-title" id="confirmDeleteLabel"> @lang('messages.deletion-confirm') </h5>
            </div>
            <div class="modal-body text-center">
                <p> @lang('messages.sure-to-delete')</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-sm btn-secondary"
                    data-bs-dismiss="modal">@lang('messages.cancel')</button>
                <button type="button" class="btn btn-sm btn-danger"
                    id="confirmDeleteBtn">@lang('messages.yes-delete')</button>
            </div>
        </div>
    </div>
</div>

</html>

<script>
    let formToSubmit;

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            formToSubmit = this.closest('form');
        });
    });

    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (formToSubmit) {
            formToSubmit.submit();
        }
    });

    jQuery('#tehsil-loading').show();
    $.ajax({
        // ... existing options ...
        complete: function() {
            $('#tehsil-loading').hide();
        }
    });

    //Get list of tehsils on city selection
    document.addEventListener('DOMContentLoaded', function() {

        const citySelect = document.getElementById('city_id');
        const tehsilSelect = document.getElementById('tehsil_id');
        const loadingIndicator = document.getElementById('tehsil-loading');

        citySelect.addEventListener('change', function() {
            const cityId = this.value;
            tehsilSelect.innerHTML = '<option value="">Select City First</option>';
            tehsilSelect.disabled = true;

            if (!cityId) return;

            loadingIndicator.style.display = 'block';

            fetch(`/get-tehsils/${cityId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    tehsilSelect.innerHTML = '';

                    if (data.length > 0) {
                        const defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.textContent = 'Select Tehsil';
                        tehsilSelect.appendChild(defaultOption);

                        data.forEach(tehsil => {
                            const option = document.createElement('option');
                            option.value = tehsil.id;
                            option.textContent = tehsil.name_en;
                            tehsilSelect.appendChild(option);
                        });
                    } else {
                        const noDataOption = document.createElement('option');
                        noDataOption.value = '';
                        noDataOption.textContent = 'No tehsils available';
                        tehsilSelect.appendChild(noDataOption);
                    }

                    tehsilSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    tehsilSelect.innerHTML = '<option value="">Error loading tehsils</option>';
                })
                .finally(() => {
                    loadingIndicator.style.display = 'none';
                });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Set initial RTL state
        if (document.documentElement.getAttribute('dir') === 'rtl') {
            document.body.classList.add('rtl');
            document.getElementById('page-container').classList.add('sidebar-r');
        }

        // Watch for language changes
        document.querySelectorAll('.language-switcher a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const isRtl = this.href.includes('ur');

                fetch(this.href)
                    .then(() => {
                        document.documentElement.setAttribute('dir', isRtl ? 'rtl' : 'ltr');
                        document.body.classList.toggle('rtl', isRtl);
                        document.getElementById('page-container').classList.toggle(
                            'sidebar-r', isRtl);
                        window.location.reload();
                    });
            });
        });

        // Toggle sidebar visibility
        document.querySelectorAll('[data-action="sidebar_toggle"]').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('sidebar').classList.toggle('sidebar-o');
            });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Toggle sidebar
        document.querySelectorAll('[data-action="sidebar_toggle"]').forEach(button => {
            button.addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.toggle('sidebar-o');

                // Adjust main content width
                const mainContainer = document.getElementById('main-container');
                if (sidebar.classList.contains('sidebar-o')) {
                    mainContainer.style.marginRight = '250px';
                } else {
                    mainContainer.style.marginRight = '0';
                }
            });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize RTL state
        function setRtlLayout(isRtl) {
            document.documentElement.setAttribute('dir', isRtl ? 'rtl' : 'ltr');
            document.documentElement.setAttribute('lang', isRtl ? 'ur' : 'en');

            // Adjust sidebar position
            const sidebar = document.getElementById('sidebar');
            const pageContainer = document.getElementById('page-container');

            if (isRtl) {
                sidebar.classList.add('sidebar-r');
                pageContainer.classList.add('sidebar-r');
            } else {
                sidebar.classList.remove('sidebar-r');
                pageContainer.classList.remove('sidebar-r');
            }

            // Update keyboard if exists
            if (typeof updateKeyboardLayout === 'function') {
                updateKeyboardLayout();
            }
        }

        // Set initial state
        setRtlLayout(document.documentElement.getAttribute('lang') === 'ur');

        // Handle language switch
        document.querySelectorAll('[data-language-switch]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const lang = this.getAttribute('data-language-switch');

                fetch(this.href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            setRtlLayout(lang === 'ur');
                            window.location.reload();
                        }
                    });
            });
        });
    });

    function previewImage(input) {
        const preview = document.getElementById('previewImg');
        const previewDiv = document.getElementById('imagePreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result; // Set image source
                previewDiv.style.display = 'block'; // Show the preview
            }

            reader.readAsDataURL(input.files[0]); // Convert image to Data URL
        } else {
            previewDiv.style.display = 'none'; // Hide if no file selected
        }
    }

    function previewImage2(input) {
        const preview = document.getElementById('previewImg2');
        const previewDiv = document.getElementById('imagePreview2');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result; // Set image source
                previewDiv.style.display = 'block'; // Show the preview
            }

            reader.readAsDataURL(input.files[0]); // Convert image to Data URL
        } else {
            previewDiv.style.display = 'none'; // Hide if no file selected
        }
    }

    function previewImage3(input) {
        const preview = document.getElementById('previewImg3');
        const previewDiv = document.getElementById('imagePreview3');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result; // Set image source
                previewDiv.style.display = 'block'; // Show the preview
            }

            reader.readAsDataURL(input.files[0]); // Convert image to Data URL
        } else {
            previewDiv.style.display = 'none'; // Hide if no file selected
        }
    }

    $(document).ready(function() {

        // Initialize all normal Select2 dropdowns
        $('.select2').select2({
            theme: 'bootstrap-5',
            placeholder: window.translations.selectPlaceholder
        });

        // Initialize AJAX Select2
        $('#ledger_detail_account_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: window.translations.selectPlaceholder,
            ajax: {
                url: "{{ route('clients.select2') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {

                    params.page = params.page || 1;

                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more
                        }
                    };
                },
                cache: true
            }
        });

        $('#client_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: window.translations.selectPlaceholder,
            ajax: {
                url: "{{ route('clients.select2') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {

                    params.page = params.page || 1;

                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more
                        }
                    };
                },
                cache: true
            }
        });

        $('#sub_sub_head_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: window.translations.selectPlaceholder,
            ajax: {
                url: "{{ route('detail-accounts.fetchSubSubHead') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {

                    params.page = params.page || 1;

                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more
                        }
                    };
                },
                cache: true
            }
        });


        $('#sub_sub_sub_head_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: window.translations.selectPlaceholder,
            ajax: {
                url: "{{ route('detail-accounts.fetchSubSubSubHead') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {

                    params.page = params.page || 1;

                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more
                        }
                    };
                },
                cache: true
            }
        });

    });

    window.translations = {
        selectPlaceholder: @json(__('messages.select-an-option'))
    };
</script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const content = document.getElementById('main-container');
            const searchInputs = Array.from(document.querySelectorAll('[data-active-page-search]'));
            const statusElements = Array.from(document.querySelectorAll('[data-active-page-search-status]'));
            const noMatchesText = @json(__('messages.search_no_matches'));
            const matchCountText = @json(__('messages.search_match_count', ['count' => '__COUNT__']));
            let matches = [];
            let currentMatch = -1;

            if (!content || searchInputs.length === 0) {
                return;
            }

            function clearHighlights() {
                content.querySelectorAll('.active-page-search-match').forEach(function(mark) {
                    mark.replaceWith(document.createTextNode(mark.textContent));
                });
                content.normalize();
                matches = [];
                currentMatch = -1;
            }

            function searchPage(term) {
                clearHighlights();
                const query = term.trim().toLocaleLowerCase();

                if (!query) {
                    statusElements.forEach(status => status.textContent = '');
                    return;
                }

                const walker = document.createTreeWalker(content, NodeFilter.SHOW_TEXT);
                const textNodes = [];
                let node;

                while ((node = walker.nextNode())) {
                    const parent = node.parentElement;
                    if (!parent || parent.closest('script, style, noscript, input, textarea, select, button, svg, canvas, [data-active-page-search-status]')) {
                        continue;
                    }
                    textNodes.push(node);
                }

                textNodes.forEach(function(textNode) {
                    const text = textNode.nodeValue;
                    const normalizedText = text.toLocaleLowerCase();
                    let offset = 0;
                    let matchIndex = normalizedText.indexOf(query, offset);

                    if (matchIndex === -1) {
                        return;
                    }

                    const fragment = document.createDocumentFragment();
                    while (matchIndex !== -1) {
                        fragment.append(document.createTextNode(text.slice(offset, matchIndex)));
                        const mark = document.createElement('mark');
                        mark.className = 'active-page-search-match';
                        mark.textContent = text.slice(matchIndex, matchIndex + query.length);
                        fragment.append(mark);
                        matches.push(mark);
                        offset = matchIndex + query.length;
                        matchIndex = normalizedText.indexOf(query, offset);
                    }
                    fragment.append(document.createTextNode(text.slice(offset)));
                    textNode.replaceWith(fragment);
                });

                const status = matches.length === 0
                    ? noMatchesText
                    : matchCountText.replace('__COUNT__', String(matches.length));
                statusElements.forEach(element => element.textContent = status);
            }

            searchInputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    searchInputs.forEach(otherInput => {
                        if (otherInput !== input) {
                            otherInput.value = input.value;
                        }
                    });
                    searchPage(input.value);
                });

                input.addEventListener('keydown', function(event) {
                    if (event.key !== 'Enter' || matches.length === 0) {
                        return;
                    }

                    event.preventDefault();
                    if (currentMatch >= 0) {
                        matches[currentMatch].classList.remove('is-current');
                    }
                    currentMatch = event.shiftKey
                        ? (currentMatch - 1 + matches.length) % matches.length
                        : (currentMatch + 1) % matches.length;
                    matches[currentMatch].classList.add('is-current');
                    matches[currentMatch].scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });
        });
    </script>
