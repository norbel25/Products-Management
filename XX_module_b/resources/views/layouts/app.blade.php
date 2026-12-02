<!DOCTYPE html>
<html lang="@yield('lang', 'en')">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Made in France - Products Management')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @hasSection('show_nav')
        <header class="site-header">
            <div class="header-inner">
                <a class="site-brand" href="/XX_module_b/management">
                    <span class="brand-flag" aria-hidden="true"><span></span><span></span><span></span></span>
                    <span>France Products Admin</span>
                </a>
                <nav class="site-nav" aria-label="Primary">
                    <ul>
                        <li>
                            <a href="/XX_module_b/management" @if(request()->is('XX_module_b/management')) aria-current="page" @endif>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="/XX_module_b/companies" @if(request()->is('XX_module_b/companies') || request()->is('XX_module_b/companies/new') || request()->is('XX_module_b/companies/update/*') || (request()->is('XX_module_b/companies/*') && !request()->is('XX_module_b/companies/deactivated'))) aria-current="page" @endif>
                                Companies
                            </a>
                        </li>
                        <li>
                            <a href="/XX_module_b/companies/deactivated" @if(request()->is('XX_module_b/companies/deactivated')) aria-current="page" @endif>
                                Deactivated
                            </a>
                        </li>
                        <li>
                            <a href="/XX_module_b/products" @if(request()->is('XX_module_b/products*')) aria-current="page" @endif>
                                Products
                            </a>
                        </li>
                        <li>
                            <a href="/XX_module_b/validation" @if(request()->is('XX_module_b/validation')) aria-current="page" @endif>
                                Verify GTIN
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </header>
    @endif

    @yield('content')
</body>
</html>
