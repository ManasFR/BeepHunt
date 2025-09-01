<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>BeepHunt</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            @import url(https://fonts.googleapis.com/css2?family=Lato&display=swap);
            @import url(https://fonts.googleapis.com/css2?family=Open+Sans&display=swap);
            @import url(https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined);
            
        </style>
    </head>
    <body>
        <div id="webcrumbs">
            <div class="min-h-screen bg-gray-50">
                <nav class="bg-white shadow-sm sticky top-0 z-10">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">
                            <div class="flex-shrink-0 flex items-center">
                                <svg
                                    class="h-8 w-auto text-primary-600"
                                    viewBox="0 0 32 32"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M16 2C8.26801 2 2 8.26801 2 16C2 23.732 8.26801 30 16 30C23.732 30 30 23.732 30 16C30 8.26801 23.732 2 16 2Z"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    ></path>
                                    <path
                                        d="M9 16L14 21L23 12"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    ></path>
                                </svg>
                                <span class="ml-2 text-xl font-bold text-gray-900">ProductPeak</span>
                            </div>
                            <div class="hidden md:ml-6 md:flex md:items-center md:space-x-4">
                                <a
                                    href="#"
                                    class="px-3 py-2 rounded-md text-sm font-medium text-gray-900 hover:bg-gray-100 transition duration-150 ease-in-out"
                                    >Discover</a
                                >
                                <a
                                    href="#"
                                    class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition duration-150 ease-in-out"
                                    >Collections</a
                                >
                                <a
                                    href="#"
                                    class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition duration-150 ease-in-out"
                                    >Submit</a
                                >
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="hidden md:block">
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
                                        >
                                            <span class="material-symbols-outlined text-gray-400">search</span>
                                        </div>
                                        <input
                                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-primary-500 focus:border-primary-500 sm:text-sm transition duration-150 ease-in-out"
                                            placeholder="Search products..."
                                            type="search"
                                        />
                                    </div>
                                </div>
                                <button
                                    class="bg-white p-1 rounded-full text-gray-600 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                >
                                    <span class="material-symbols-outlined">notifications</span>
                                </button>
                                <div class="ml-3 relative">
                                    <details class="relative">
                                        <summary class="flex text-sm rounded-full focus:outline-none">
                                            <div
                                                class="h-8 w-8 rounded-full bg-primary-500 flex items-center justify-center text-white cursor-pointer hover:bg-primary-600 transition-all duration-200"
                                            >
                                                <span>JD</span>
                                            </div>
                                        </summary>
                                        <div
                                            class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5"
                                        >
                                            <a
                                                href="#"
                                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition duration-150 ease-in-out"
                                                >Your Profile</a
                                            >
                                            <a
                                                href="#"
                                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition duration-150 ease-in-out"
                                                >Settings</a
                                            >
                                            <a
                                                href="#"
                                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition duration-150 ease-in-out"
                                                >Sign out</a
                                            >
                                        </div>
                                    </details>
                                </div>
                                <a
                                    href="{{route('register')}}"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                >
                                    Login
                                </a>
                                <a
                                    href="#"
                                    class="hidden md:inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                >
                                    Sign up
                                </a>
                            </div>
                        </div>
                    </div>
                </nav>
                {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
                <div class="bg-white">
                    <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
                        <div class="text-center">
                            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
                                <span class="block">Discover the best</span>
                                <span class="block text-primary-600">products in tech</span>
                            </h1>
                            <p
                                class="mt-3 max-w-md mx-auto text-base text-gray-500 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl"
                            >
                                Find the latest and greatest products in tech, voted by our community of tech
                                enthusiasts and professionals.
                            </p>
                            <div class="mt-5 max-w-md mx-auto sm:flex sm:justify-center md:mt-8">
                                <div class="rounded-md shadow">
                                    <a
                                        href="#"
                                        class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 md:py-4 md:text-lg md:px-10 transition duration-150 ease-in-out"
                                    >
                                        Get started
                                    </a>
                                </div>
                                <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3">
                                    <a
                                        href="#"
                                        class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-primary-600 bg-white hover:bg-gray-50 md:py-4 md:text-lg md:px-10 transition duration-150 ease-in-out"
                                    >
                                        Submit a product
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Trending categories</h2>
                        <a
                            href="#"
                            class="text-primary-600 hover:text-primary-700 font-medium transition duration-150 ease-in-out"
                        >
                            View all <span class="material-symbols-outlined align-middle text-sm">arrow_forward</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                        <a href="#" class="group">
                            <div
                                class="bg-white p-4 rounded-lg shadow-sm flex flex-col items-center justify-center hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                            >
                                <span class="material-symbols-outlined text-3xl text-primary-500 mb-2">smartphone</span>
                                <span
                                    class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition duration-150 ease-in-out"
                                    >Mobile Apps</span
                                >
                            </div>
                        </a>
                        <a href="#" class="group">
                            <div
                                class="bg-white p-4 rounded-lg shadow-sm flex flex-col items-center justify-center hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                            >
                                <span class="material-symbols-outlined text-3xl text-primary-500 mb-2">code</span>
                                <span
                                    class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition duration-150 ease-in-out"
                                    >Developer Tools</span
                                >
                            </div>
                        </a>
                        <a href="#" class="group">
                            <div
                                class="bg-white p-4 rounded-lg shadow-sm flex flex-col items-center justify-center hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                            >
                                <span class="material-symbols-outlined text-3xl text-primary-500 mb-2"
                                    >design_services</span
                                >
                                <span
                                    class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition duration-150 ease-in-out"
                                    >Design Tools</span
                                >
                            </div>
                        </a>
                        <a href="#" class="group">
                            <div
                                class="bg-white p-4 rounded-lg shadow-sm flex flex-col items-center justify-center hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                            >
                                <span class="material-symbols-outlined text-3xl text-primary-500 mb-2">smart_toy</span>
                                <span
                                    class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition duration-150 ease-in-out"
                                    >AI &amp; ML</span
                                >
                            </div>
                        </a>
                        <a href="#" class="group">
                            <div
                                class="bg-white p-4 rounded-lg shadow-sm flex flex-col items-center justify-center hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                            >
                                <span class="material-symbols-outlined text-3xl text-primary-500 mb-2">landscape</span>
                                <span
                                    class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition duration-150 ease-in-out"
                                    >Productivity</span
                                >
                            </div>
                        </a>
                        <a href="#" class="group">
                            <div
                                class="bg-white p-4 rounded-lg shadow-sm flex flex-col items-center justify-center hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                            >
                                <span class="material-symbols-outlined text-3xl text-primary-500 mb-2">paid</span>
                                <span
                                    class="text-sm font-medium text-gray-900 group-hover:text-primary-600 transition duration-150 ease-in-out"
                                    >Fintech</span
                                >
                            </div>
                        </a>
                    </div>
                </div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Today</h2>
                        <div class="flex space-x-2">
                            <button
                                class="px-3 py-1 rounded-md text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition duration-150 ease-in-out"
                            >
                                Popular
                            </button>
                            <button
                                class="px-3 py-1 rounded-md text-sm font-medium text-gray-600 bg-gray-100 hover:text-gray-900 transition duration-150 ease-in-out"
                            >
                                Newest
                            </button>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div
                            class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                        >
                            <div class="p-4 sm:p-6">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-16 w-16 rounded-lg overflow-hidden bg-gray-100">
                                        <img
                                            src="https://via.placeholder.com/150"
                                            alt="Product logo"
                                            class="h-full w-full object-contain"
                                            keywords="software, product, tech, logo"
                                        />
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <h3
                                                    class="text-lg font-medium text-gray-900 hover:text-primary-600 transition duration-150 ease-in-out"
                                                >
                                                    <a href="#">DeepWrite AI</a>
                                                </h3>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    AI-powered content writing assistant for creators
                                                </p>
                                            </div>
                                            <div class="flex flex-col items-end">
                                                <button
                                                    class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                                >
                                                    <span class="material-symbols-outlined text-base mr-1"
                                                        >arrow_upward</span
                                                    >
                                                    128
                                                </button>
                                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                                    <span
                                                        class="inline-block h-2 w-2 rounded-full bg-green-400 mr-1"
                                                    ></span>
                                                    <span>Available on Web, iOS, Android</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2 flex flex-wrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2 mb-2"
                                            >
                                                AI Tools
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-2 mb-2"
                                            >
                                                Writing
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 mb-2"
                                            >
                                                Productivity
                                            </span>
                                        </div>
                                        <div class="mt-3 flex items-center text-sm">
                                            <img
                                                src="https://randomuser.me/api/portraits/men/32.jpg"
                                                alt="Maker"
                                                class="h-6 w-6 rounded-full"
                                                keywords="avatar, person, maker, creator"
                                            />
                                            <span class="ml-2 text-gray-500"
                                                >Added by
                                                <a
                                                    href="#"
                                                    class="text-primary-600 hover:text-primary-700 transition duration-150 ease-in-out"
                                                    >Robert Chen</a
                                                ></span
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                        >
                            <div class="p-4 sm:p-6">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-16 w-16 rounded-lg overflow-hidden bg-gray-100">
                                        <img
                                            src="https://via.placeholder.com/150"
                                            alt="Product logo"
                                            class="h-full w-full object-contain"
                                            keywords="software, product, tech, logo"
                                        />
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <h3
                                                    class="text-lg font-medium text-gray-900 hover:text-primary-600 transition duration-150 ease-in-out"
                                                >
                                                    <a href="#">Figma Plugins Pro</a>
                                                </h3>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    The ultimate collection of premium Figma plugins
                                                </p>
                                            </div>
                                            <div class="flex flex-col items-end">
                                                <button
                                                    class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                                >
                                                    <span class="material-symbols-outlined text-base mr-1"
                                                        >arrow_upward</span
                                                    >
                                                    96
                                                </button>
                                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                                    <span
                                                        class="inline-block h-2 w-2 rounded-full bg-green-400 mr-1"
                                                    ></span>
                                                    <span>Available on Web</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2 flex flex-wrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-pink-100 text-pink-800 mr-2 mb-2"
                                            >
                                                Design Tools
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mr-2 mb-2"
                                            >
                                                Figma
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 mb-2"
                                            >
                                                UI/UX
                                            </span>
                                        </div>
                                        <div class="mt-3 flex items-center text-sm">
                                            <img
                                                src="https://randomuser.me/api/portraits/women/44.jpg"
                                                alt="Maker"
                                                class="h-6 w-6 rounded-full"
                                                keywords="avatar, person, maker, creator"
                                            />
                                            <span class="ml-2 text-gray-500"
                                                >Added by
                                                <a
                                                    href="#"
                                                    class="text-primary-600 hover:text-primary-700 transition duration-150 ease-in-out"
                                                    >Sarah Johnson</a
                                                ></span
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                        >
                            <div class="p-4 sm:p-6">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-16 w-16 rounded-lg overflow-hidden bg-gray-100">
                                        <img
                                            src="https://via.placeholder.com/150"
                                            alt="Product logo"
                                            class="h-full w-full object-contain"
                                            keywords="software, product, tech, logo"
                                        />
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <h3
                                                    class="text-lg font-medium text-gray-900 hover:text-primary-600 transition duration-150 ease-in-out"
                                                >
                                                    <a href="#">CodePilot</a>
                                                </h3>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    The AI-powered coding assistant for developers
                                                </p>
                                            </div>
                                            <div class="flex flex-col items-end">
                                                <button
                                                    class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                                >
                                                    <span class="material-symbols-outlined text-base mr-1"
                                                        >arrow_upward</span
                                                    >
                                                    82
                                                </button>
                                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                                    <span
                                                        class="inline-block h-2 w-2 rounded-full bg-green-400 mr-1"
                                                    ></span>
                                                    <span>Available on VSCode, Web</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2 flex flex-wrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 mr-2 mb-2"
                                            >
                                                Developer Tools
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2 mb-2"
                                            >
                                                AI
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 mb-2"
                                            >
                                                Coding
                                            </span>
                                        </div>
                                        <div class="mt-3 flex items-center text-sm">
                                            <img
                                                src="https://randomuser.me/api/portraits/men/75.jpg"
                                                alt="Maker"
                                                class="h-6 w-6 rounded-full"
                                                keywords="avatar, person, maker, creator"
                                            />
                                            <span class="ml-2 text-gray-500"
                                                >Added by
                                                <a
                                                    href="#"
                                                    class="text-primary-600 hover:text-primary-700 transition duration-150 ease-in-out"
                                                    >Michael Smith</a
                                                ></span
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition duration-150 ease-in-out border border-gray-100"
                        >
                            <div class="p-4 sm:p-6">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0 h-16 w-16 rounded-lg overflow-hidden bg-gray-100">
                                        <img
                                            src="https://via.placeholder.com/150"
                                            alt="Product logo"
                                            class="h-full w-full object-contain"
                                            keywords="software, product, tech, logo"
                                        />
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <h3
                                                    class="text-lg font-medium text-gray-900 hover:text-primary-600 transition duration-150 ease-in-out"
                                                >
                                                    <a href="#">FinTrack Pro</a>
                                                </h3>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    All-in-one personal finance management app
                                                </p>
                                            </div>
                                            <div class="flex flex-col items-end">
                                                <button
                                                    class="inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                                >
                                                    <span class="material-symbols-outlined text-base mr-1"
                                                        >arrow_upward</span
                                                    >
                                                    73
                                                </button>
                                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                                    <span
                                                        class="inline-block h-2 w-2 rounded-full bg-green-400 mr-1"
                                                    ></span>
                                                    <span>Available on Web, iOS, Android</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-2 flex flex-wrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-2 mb-2"
                                            >
                                                Finance
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-2 mb-2"
                                            >
                                                Productivity
                                            </span>
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 mb-2"
                                            >
                                                Mobile
                                            </span>
                                        </div>
                                        <div class="mt-3 flex items-center text-sm">
                                            <img
                                                src="https://randomuser.me/api/portraits/women/28.jpg"
                                                alt="Maker"
                                                class="h-6 w-6 rounded-full"
                                                keywords="avatar, person, maker, creator"
                                            />
                                            <span class="ml-2 text-gray-500"
                                                >Added by
                                                <a
                                                    href="#"
                                                    class="text-primary-600 hover:text-primary-700 transition duration-150 ease-in-out"
                                                    >Emily Taylor</a
                                                ></span
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 text-center">
                        <button
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                        >
                            Load more products <span class="material-symbols-outlined ml-2">expand_more</span>
                        </button>
                    </div>
                </div>
                <div class="bg-primary-50 py-12">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="text-center">
                            <h2 class="text-3xl font-bold text-gray-900">Stay updated with the latest products</h2>
                            <p class="mt-3 max-w-md mx-auto text-lg text-gray-500">
                                Join our newsletter and never miss out on the newest tech products and tools.
                            </p>
                            <div class="mt-8 max-w-md mx-auto">
                                <form class="sm:flex">
                                    <label for="email-address" class="sr-only">Email address</label>
                                    <input
                                        id="email-address"
                                        name="email"
                                        type="email"
                                        autocomplete="email"
                                        required=""
                                        class="w-full px-5 py-3 placeholder-gray-500 focus:ring-primary-500 focus:border-primary-500 sm:max-w-xs border-gray-300 rounded-md"
                                        placeholder="Enter your email"
                                    />
                                    <div class="mt-3 rounded-md shadow sm:mt-0 sm:ml-3 sm:flex-shrink-0">
                                        <button
                                            type="submit"
                                            class="w-full flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition duration-150 ease-in-out"
                                        >
                                            Subscribe
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="bg-white">
                    <div class="max-w-7xl mx-auto py-12 px-4 overflow-hidden sm:px-6 lg:px-8">
                        <nav class="-mx-5 -my-2 flex flex-wrap justify-center" aria-label="Footer">
                            <div class="px-5 py-2">
                                <a
                                    href="#"
                                    class="text-base text-gray-500 hover:text-gray-900 transition duration-150 ease-in-out"
                                >
                                    About
                                </a>
                            </div>
                            <div class="px-5 py-2">
                                <a
                                    href="#"
                                    class="text-base text-gray-500 hover:text-gray-900 transition duration-150 ease-in-out"
                                >
                                    Blog
                                </a>
                            </div>
                            <div class="px-5 py-2">
                                <a
                                    href="#"
                                    class="text-base text-gray-500 hover:text-gray-900 transition duration-150 ease-in-out"
                                >
                                    Submit
                                </a>
                            </div>
                            <div class="px-5 py-2">
                                <a
                                    href="#"
                                    class="text-base text-gray-500 hover:text-gray-900 transition duration-150 ease-in-out"
                                >
                                    Collections
                                </a>
                            </div>
                            <div class="px-5 py-2">
                                <a
                                    href="#"
                                    class="text-base text-gray-500 hover:text-gray-900 transition duration-150 ease-in-out"
                                >
                                    Careers
                                </a>
                            </div>
                            <div class="px-5 py-2">
                                <a
                                    href="#"
                                    class="text-base text-gray-500 hover:text-gray-900 transition duration-150 ease-in-out"
                                >
                                    Privacy
                                </a>
                            </div>
                            <div class="px-5 py-2">
                                <a
                                    href="#"
                                    class="text-base text-gray-500 hover:text-gray-900 transition duration-150 ease-in-out"
                                >
                                    Terms
                                </a>
                            </div>
                        </nav>
                        <div class="mt-8 flex justify-center space-x-6">
                            <a href="#" class="text-gray-400 hover:text-gray-500 transition duration-150 ease-in-out">
                                <i class="fa-brands fa-twitter text-xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-gray-500 transition duration-150 ease-in-out">
                                <i class="fa-brands fa-facebook text-xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-gray-500 transition duration-150 ease-in-out">
                                <i class="fa-brands fa-instagram text-xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-gray-500 transition duration-150 ease-in-out">
                                <i class="fa-brands fa-github text-xl"></i>
                            </a>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                content: ["./src/**/*.{html,js}"],
                theme: {
                    name: "Bluewave",
                    fontFamily: {
                        sans: [
                            "Open Sans",
                            "ui-sans-serif",
                            "system-ui",
                            "sans-serif",
                            '"Apple Color Emoji"',
                            '"Segoe UI Emoji"',
                            '"Segoe UI Symbol"',
                            '"Noto Color Emoji"'
                        ]
                    },
                    extend: {
                        fontFamily: {
                            title: [
                                "Lato",
                                "ui-sans-serif",
                                "system-ui",
                                "sans-serif",
                                '"Apple Color Emoji"',
                                '"Segoe UI Emoji"',
                                '"Segoe UI Symbol"',
                                '"Noto Color Emoji"'
                            ],
                            body: [
                                "Open Sans",
                                "ui-sans-serif",
                                "system-ui",
                                "sans-serif",
                                '"Apple Color Emoji"',
                                '"Segoe UI Emoji"',
                                '"Segoe UI Symbol"',
                                '"Noto Color Emoji"'
                            ]
                        },
                        colors: {
                            neutral: {
                                50: "#f7f7f7",
                                100: "#eeeeee",
                                200: "#e0e0e0",
                                300: "#cacaca",
                                400: "#b1b1b1",
                                500: "#999999",
                                600: "#7f7f7f",
                                700: "#676767",
                                800: "#545454",
                                900: "#464646",
                                950: "#282828"
                            },
                            primary: {
                                50: "#f3f1ff",
                                100: "#e9e5ff",
                                200: "#d5cfff",
                                300: "#b7a9ff",
                                400: "#9478ff",
                                500: "#7341ff",
                                600: "#631bff",
                                700: "#611bf8",
                                800: "#4607d0",
                                900: "#3c08aa",
                                950: "#220174",
                                DEFAULT: "#611bf8"
                            }
                        }
                    },
                    fontSize: {
                        xs: ["12px", {lineHeight: "19.200000000000003px"}],
                        sm: ["14px", {lineHeight: "21px"}],
                        base: ["16px", {lineHeight: "25.6px"}],
                        lg: ["18px", {lineHeight: "27px"}],
                        xl: ["20px", {lineHeight: "28px"}],
                        "2xl": ["24px", {lineHeight: "31.200000000000003px"}],
                        "3xl": ["30px", {lineHeight: "36px"}],
                        "4xl": ["36px", {lineHeight: "41.4px"}],
                        "5xl": ["48px", {lineHeight: "52.800000000000004px"}],
                        "6xl": ["60px", {lineHeight: "66px"}],
                        "7xl": ["72px", {lineHeight: "75.60000000000001px"}],
                        "8xl": ["96px", {lineHeight: "100.80000000000001px"}],
                        "9xl": ["128px", {lineHeight: "134.4px"}]
                    },
                    borderRadius: {
                        none: "0px",
                        sm: "6px",
                        DEFAULT: "12px",
                        md: "18px",
                        lg: "24px",
                        xl: "36px",
                        "2xl": "48px",
                        "3xl": "72px",
                        full: "9999px"
                    },
                    spacing: {
                        0: "0px",
                        1: "4px",
                        2: "8px",
                        3: "12px",
                        4: "16px",
                        5: "20px",
                        6: "24px",
                        7: "28px",
                        8: "32px",
                        9: "36px",
                        10: "40px",
                        11: "44px",
                        12: "48px",
                        14: "56px",
                        16: "64px",
                        20: "80px",
                        24: "96px",
                        28: "112px",
                        32: "128px",
                        36: "144px",
                        40: "160px",
                        44: "176px",
                        48: "192px",
                        52: "208px",
                        56: "224px",
                        60: "240px",
                        64: "256px",
                        72: "288px",
                        80: "320px",
                        96: "384px",
                        px: "1px",
                        0.5: "2px",
                        1.5: "6px",
                        2.5: "10px",
                        3.5: "14px"
                    }
                },
                plugins: [],
                important: "#webcrumbs"
            }
        </script>
    </body>
</html>