@php
    $selectedLang = $languages->where('code', config('app.locale') ?? 'en')->first();
@endphp

<header class="header" id="header">
    <div class="container">
        <nav class="navbar navbar-expand-xl navbar-light justify-content-between">
            <a class="navbar-brand logo" href="{{ route('home') }}">
                <img src="{{ siteLogo() }}" alt="logo">
            </a>

            <button class="header-button navbar-toggler" type="button">
                <span id="hiddenNav"><i class="las la-bars"></i></span>
            </button>

            <div class="custom-nav flex-grow-1 border-0" tabindex="-1" id="offcanvasDarkNavbar">
                <div class="custom-nav-header d-xl-none">
                    <a class="logo navbar-brand" href="{{ route('home') }}">
                        <img src="{{ siteLogo() }}" alt="">
                    </a>
                    <button type="button" class="btn-close header-close"></button>
                </div>

                <div class="custom-nav-body">
                    <ul class="navbar-nav nav-menu align-items-xl-center justify-content-end w-100">
                        <li class="nav-item {{ menuActive('home') }}">
                            <a class="nav-link" href="{{ route('home') }}">@lang('Home')</a>
                        </li>
                        @foreach ($pages as $page)
                            <li class="nav-item {{ menuActive('pages', $page->slug) }}">
                                <a class="nav-link" href="{{ route('pages', $page->slug) }}">
                                    {{ __($page->name) }}
                                </a>
                            </li>
                        @endforeach
                        <li class="nav-item {{ menuActive('blogs') }}">
                            <a class="nav-link" href="{{ route('blogs') }}">@lang('Blog')</a>
                        </li>
                        <li class="nav-item {{ menuActive('contact') }}">
                            <a class="nav-link" href="{{ route('contact') }}">@lang('Contact')</a>
                        </li>

                        <!-- Language Dropdown - Mobile -->
                        @if (gs('multi_language'))
                            <li class="nav-item d-xl-none d-block">
                                <div class="dropdown lang-box px-3 py-2">
                                    <button class="lang-box-btn w-100 text-start" data-bs-toggle="dropdown">
                                        <span class="thumb">
                                            <img class="fit-image" src="{{ @$selectedLang->image_src }}" alt="">
                                        </span>
                                        <span class="text">{{ @$selectedLang->name }}</span>
                                        <span class="icon ms-auto">
                                            <i class="fas fa-angle-down"></i>
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        @foreach ($languages as $language)
                                            <li class="lang-box-item" data-code="{{ $language->code }}">
                                                <a href="{{ route('lang', $language->code) }}" class="lang-box-link">
                                                    <div class="thumb">
                                                        <img src="{{ $language->image_src }}" alt="">
                                                    </div>
                                                    <span class="text">{{ $language->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endif

                        <!-- Download App - Mobile -->
                        <li class="nav-item d-xl-none d-block">
                            <a href="{{ asset('apk/app-release.apk') }}" 
                               class="btn w-100 btn--md pill btn--base"
                               download="interex.apk">
                                @lang('Download App')
                            </a>
                        </li>

                        <!-- Login/Dashboard - Mobile -->
                        <li class="nav-item d-xl-none d-block">
                            @auth
                                <a href="{{ route('user.home') }}" class="btn w-100 btn--md pill btn-outline--dark">
                                    <span class="icon"><i class="fa-regular fa-circle-user"></i></span>
                                    @lang('Dashboard')
                                </a>
                            @else
                                <a href="{{ route('user.login') }}" class="btn w-100 btn--md pill btn-outline--dark">
                                    <span class="icon"><i class="fa-regular fa-circle-user"></i></span>
                                    @lang('Login')
                                </a>
                            @endauth
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Desktop Version -->
            <div class="header-right d-none d-xl-flex align-items-center gap-3">
                
                @if (gs('multi_language'))
                    <div class="dropdown lang-box">
                        <button class="lang-box-btn" data-bs-toggle="dropdown">
                            <span class="thumb">
                                <img class="fit-image" src="{{ @$selectedLang->image_src }}" alt="">
                            </span>
                            <span class="text">{{ @$selectedLang->name }}</span>
                            <span class="icon">
                                <i class="fas fa-angle-down"></i>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @foreach ($languages as $language)
                                <li class="lang-box-item" data-code="{{ $language->code }}">
                                    <a href="{{ route('lang', $language->code) }}" class="lang-box-link">
                                        <div class="thumb">
                                            <img src="{{ $language->image_src }}" alt="">
                                        </div>
                                        <span class="text">{{ $language->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <a href="{{ asset('apk/app-latest.apk') }}" 
                   class="btn btn--md pill btn--base"
                   download="MyApp.apk">
                    @lang('Download App')
                </a>

                @auth
                    <a href="{{ route('user.home') }}" class="btn btn--md pill btn-outline--dark">
                        <span class="icon"><i class="fa-regular fa-circle-user"></i></span>
                        @lang('Dashboard')
                    </a>
                @else
                    <a href="{{ route('user.login') }}" class="btn btn--md pill btn-outline--dark">
                        <span class="icon"><i class="fa-regular fa-circle-user"></i></span>
                        @lang('Login')
                    </a>
                @endauth
            </div>
        </nav>
    </div>
</header>