<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-teal-50 to-blue-50 antialiased">
        <div class="flex min-h-screen items-center justify-center p-4">
            {{-- Login Container --}}
            <div class="w-full max-w-md space-y-8">
                {{-- Title --}}
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-gray-900">Selamat Datang</h1>
                </div>

                {{-- Login Card --}}
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
                    {{ $slot }}
                </div>

                {{-- Footer --}}
                <div class="text-center">
                    <p class="text-sm text-gray-600">
                        &copy; {{ date('Y') }} {{ $appSettings->site_name ?? 'Tower BTS Management' }}. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
