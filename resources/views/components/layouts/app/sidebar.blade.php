<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        @php
            $notificationService = new \App\Services\NotificationService();
            $unreadCount = $notificationService->getUnreadCount(auth()->id());
            $notifications = $notificationService->getUnread(auth()->id(), 5);
        @endphp

        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                @if(auth()->user()->role === 'admin')
                    {{-- Admin Menu - View Only Access --}}
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>Dashboard</flux:navlist.item>

                    <flux:navlist.group heading="Manajemen Data" class="grid" expandable>
                        <flux:navlist.item
                            icon="users"
                            :href="route('admin.users.index')"
                            :current="request()->routeIs('admin.users.*')"
                            wire:navigate>
                            Manajemen Pengguna
                        </flux:navlist.item>

                        <flux:navlist.item
                            icon="building-office"
                            :href="route('admin.sites.index')"
                            :current="request()->routeIs('admin.sites.*')"
                            wire:navigate>
                            Manajemen Site
                        </flux:navlist.item>

                        {{-- HIDDEN: Tim Khusus --}}
                        {{-- <flux:navlist.item
                            icon="user-group"
                            :href="route('admin.special-teams.index')"
                            :current="request()->routeIs('admin.special-teams.*')"
                            wire:navigate>
                            Tim Khusus
                        </flux:navlist.item> --}}

                        <flux:navlist.item
                            icon="tag"
                            :href="route('admin.ticket-types.index')"
                            :current="request()->routeIs('admin.ticket-types.*')"
                            wire:navigate>
                            Jenis Tiket
                        </flux:navlist.item>

                        <flux:navlist.item
                            icon="shield-check"
                            :href="route('admin.roles.index')"
                            :current="request()->routeIs('admin.roles.*')"
                            wire:navigate>
                            Roles & Permissions
                        </flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.group heading="Operasional" class="grid" expandable>
                        <flux:navlist.item
                            icon="ticket"
                            :href="route('tickets.index')"
                            :current="request()->routeIs('tickets.*')"
                            wire:navigate>
                            Trouble Ticket
                        </flux:navlist.item>

                        <flux:navlist.item
                            icon="bolt"
                            :href="route('mbp.index')"
                            :current="request()->routeIs('mbp.*')"
                            wire:navigate>
                            Permintaan MBP
                        </flux:navlist.item>

                        <flux:navlist.item
                            icon="banknotes"
                            :href="route('budgets.index')"
                            :current="request()->routeIs('budgets.*')"
                            wire:navigate>
                            Permintaan Budget
                        </flux:navlist.item>

                        <flux:navlist.item
                            icon="check-circle"
                            :href="route('admin.budget.confirmation.index')"
                            :current="request()->routeIs('admin.budget.confirmation.*')"
                            wire:navigate>
                            Konfirmasi Anggaran
                        </flux:navlist.item>

                        <flux:navlist.item
                            icon="arrow-path-rounded-square"
                            :href="route('budget-transfers.index')"
                            :current="request()->routeIs('budget-transfers.*')"
                            wire:navigate>
                            Transfer Budget
                        </flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.item
                        icon="chart-pie"
                        :href="route('admin.reports.index')"
                        :current="request()->routeIs('admin.reports.*')"
                        wire:navigate>
                        Laporan & Analitik
                    </flux:navlist.item>
                @else
                    {{-- Other Roles - Show Dashboard Only --}}
                    <flux:navlist.group heading="Platform" class="grid">
                        <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>Dashboard</flux:navlist.item>
                    </flux:navlist.group>
                @endif

                @if(in_array(auth()->user()->role, ['manager_operasional_rss', 'rss']))
                <flux:navlist.group heading="Manajemen" class="grid" expandable>
                    <flux:navlist.item
                        icon="ticket"
                        :href="route('tickets.index')"
                        :current="request()->routeIs('tickets.*')"
                        wire:navigate>
                        Trouble Ticket
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="banknotes"
                        :href="route('budgets.index')"
                        :current="request()->routeIs('budgets.*')"
                        wire:navigate>
                        Permintaan Budget
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="check-circle"
                        :href="route('admin.budget.confirmation.index')"
                        :current="request()->routeIs('admin.budget.confirmation.*')"
                        wire:navigate>
                        Konfirmasi Anggaran
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="arrow-path-rounded-square"
                        :href="route('budget-transfers.index')"
                        :current="request()->routeIs('budget-transfers.*')"
                        wire:navigate>
                        Transfer Budget
                    </flux:navlist.item>
                </flux:navlist.group>
                @endif

                @if(auth()->user()->role === 'hd_rss')
                <flux:navlist.group heading="Help Desk" class="grid" expandable>
                    <flux:navlist.item
                        icon="bolt"
                        :href="route('mbp.index')"
                        :current="request()->routeIs('mbp.*')"
                        wire:navigate>
                        Permintaan MBP
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="ticket"
                        :href="route('tickets.index')"
                        :current="request()->routeIs('tickets.*')"
                        wire:navigate>
                        Trouble Ticket
                    </flux:navlist.item>
                </flux:navlist.group>
                @endif

                @if(in_array(auth()->user()->role, ['engineer', 'mitra']))
                <flux:navlist.group heading="Operasional Lapangan" class="grid" expandable>
                    <flux:navlist.item
                        icon="ticket"
                        :href="route('my-tickets.index')"
                        :current="request()->routeIs('my-tickets.*')"
                        wire:navigate>
                        Tiket Saya
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="wrench-screwdriver"
                        :href="route('preventive-maintenance.index')"
                        :current="request()->routeIs('preventive-maintenance.*')"
                        wire:navigate>
                        Pemeliharaan Preventif
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="banknotes"
                        :href="route('my-budget.index')"
                        :current="request()->routeIs('my-budget.*')"
                        wire:navigate>
                        Budget Saya
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="bolt"
                        :href="route('my-mbp.index')"
                        :current="request()->routeIs('my-mbp.*')"
                        wire:navigate>
                        Tugas MBP
                    </flux:navlist.item>
                </flux:navlist.group>
                @endif
            </flux:navlist>

            <flux:spacer />

            @if(auth()->user()->role === 'admin')
            <flux:navlist variant="outline">
                <flux:navlist.item
                    icon="cog-6-tooth"
                    :href="route('admin.settings.edit')"
                    :current="request()->routeIs('admin.settings.*')"
                    wire:navigate>
                    Pengaturan Aplikasi
                </flux:navlist.item>
            </flux:navlist>
            @endif

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                    <span class="mt-0.5 truncate text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog-6-tooth" wire:navigate>
                            <span style="color: #2563eb; font-weight: 600;">Pengaturan</span>
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            <span style="color: #dc2626; font-weight: 600;">Keluar</span>
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            {{-- Mobile Notification Bell --}}
            <flux:dropdown position="bottom" align="end" class="me-2">
                <flux:button variant="ghost" size="sm" class="relative">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </flux:button>

                <flux:menu class="w-80">
                    <div class="px-4 py-3 border-b border-zinc-200 dark:border-zinc-700">
                        <h3 class="font-semibold text-sm">Notifikasi</h3>
                        @if($unreadCount > 0)
                            <p class="text-xs text-zinc-500">{{ $unreadCount }} notifikasi belum dibaca</p>
                        @endif
                    </div>

                    @if($notifications->count() > 0)
                        <div class="max-h-96 overflow-y-auto">
                            @foreach($notifications as $notification)
                                <a
                                    href="#"
                                    class="block px-4 py-3 hover:bg-zinc-50 dark:hover:bg-zinc-800 border-b border-zinc-100 dark:border-zinc-700 transition-colors cursor-pointer"
                                    onclick="showNotificationDetail(event, {{ $notification->id }}, '{{ addslashes($notification->title) }}', '{{ addslashes($notification->message) }}', '{{ $notification->created_at->format('d M Y H:i') }}', '{{ $notification->icon }}')"
                                >
                                    <div class="flex gap-3">
                                        <div class="flex-shrink-0 mt-1">
                                            @if($notification->icon === 'ticket')
                                                <div class="h-8 w-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                                                    <svg class="size-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                                                    </svg>
                                                </div>
                                            @elseif($notification->icon === 'currency-dollar')
                                                <div class="h-8 w-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                                    <svg class="size-4 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </div>
                                            @elseif($notification->icon === 'banknotes')
                                                <div class="h-8 w-8 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center">
                                                    <svg class="size-4 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="h-8 w-8 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center">
                                                    <svg class="size-4 text-zinc-600 dark:text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $notification->title }}</p>
                                            <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-0.5 line-clamp-2">{{ $notification->message }}</p>
                                            <p class="text-xs text-zinc-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <div class="px-4 py-2 border-t border-zinc-200 dark:border-zinc-700">
                            <a href="#" onclick="markAllAsRead()" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">
                                Tandai semua sudah dibaca
                            </a>
                        </div>
                    @else
                        <div class="px-4 py-8 text-center">
                            <svg class="size-12 mx-auto text-zinc-300 dark:text-zinc-600 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            <p class="text-sm text-zinc-500">Tidak ada notifikasi</p>
                        </div>
                    @endif
                </flux:menu>
            </flux:dropdown>

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                    <span class="mt-0.5 truncate text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog-6-tooth" wire:navigate>
                            <span style="color: #2563eb; font-weight: 600;">Pengaturan</span>
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            <span style="color: #dc2626; font-weight: 600;">Keluar</span>
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{-- Desktop Navbar --}}
        <div class="hidden lg:block sticky top-0 z-10 border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex items-center justify-between px-6 py-3">
                <div class="flex items-center gap-4">
                    <h1 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">
                        {{ $title ?? 'Dashboard' }}
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    {{-- Notification Bell --}}
                    <flux:dropdown position="bottom" align="end">
                        <flux:button variant="ghost" size="sm" class="relative">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </flux:button>

                        <flux:menu class="w-80">
                            <div class="px-4 py-3 border-b border-zinc-200 dark:border-zinc-700">
                                <h3 class="font-semibold text-sm">Notifikasi</h3>
                                @if($unreadCount > 0)
                                    <p class="text-xs text-zinc-500">{{ $unreadCount }} notifikasi belum dibaca</p>
                                @endif
                            </div>

                            @if($notifications->count() > 0)
                                <div class="max-h-96 overflow-y-auto">
                                    @foreach($notifications as $notification)
                                        <a
                                            href="#"
                                            class="block px-4 py-3 hover:bg-zinc-50 dark:hover:bg-zinc-800 border-b border-zinc-100 dark:border-zinc-700 transition-colors cursor-pointer"
                                            onclick="showNotificationDetail(event, {{ $notification->id }}, '{{ addslashes($notification->title) }}', '{{ addslashes($notification->message) }}', '{{ $notification->created_at->format('d M Y H:i') }}', '{{ $notification->icon }}')"
                                        >
                                            <div class="flex gap-3">
                                                <div class="flex-shrink-0 mt-1">
                                                    @if($notification->icon === 'ticket')
                                                        <div class="h-8 w-8 rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                                                            <svg class="size-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                                                            </svg>
                                                        </div>
                                                    @elseif($notification->icon === 'currency-dollar')
                                                        <div class="h-8 w-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center">
                                                            <svg class="size-4 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                            </svg>
                                                        </div>
                                                    @elseif($notification->icon === 'banknotes')
                                                        <div class="h-8 w-8 rounded-full bg-purple-100 dark:bg-purple-900 flex items-center justify-center">
                                                            <svg class="size-4 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                                                            </svg>
                                                        </div>
                                                    @else
                                                        <div class="h-8 w-8 rounded-full bg-zinc-100 dark:bg-zinc-800 flex items-center justify-center">
                                                            <svg class="size-4 text-zinc-600 dark:text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ $notification->title }}</p>
                                                    <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-0.5 line-clamp-2">{{ $notification->message }}</p>
                                                    <p class="text-xs text-zinc-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>

                                <div class="px-4 py-2 border-t border-zinc-200 dark:border-zinc-700">
                                    <a href="#" onclick="markAllAsRead()" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">
                                        Tandai semua sudah dibaca
                                    </a>
                                </div>
                            @else
                                <div class="px-4 py-8 text-center">
                                    <svg class="size-12 mx-auto text-zinc-300 dark:text-zinc-600 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                                    </svg>
                                    <p class="text-sm text-zinc-500">Tidak ada notifikasi</p>
                                </div>
                            @endif
                        </flux:menu>
                    </flux:dropdown>

                    {{-- User Avatar & Name --}}
                    <div class="flex items-center gap-3 pl-3 border-l border-zinc-200 dark:border-zinc-700">
                        <div class="flex items-center gap-2">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-full">
                                <span class="flex h-full w-full items-center justify-center rounded-full bg-blue-600 text-white text-sm font-semibold">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ auth()->user()->name }}</span>
                                <span class="text-xs text-zinc-500 capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{ $slot }}

        {{-- Flash Toast Notifications --}}
        <x-flash-toast />

        {{-- Livewire Toast Notifications --}}
        <x-toast type="success" />
        <x-toast type="error" />
        <x-toast type="warning" />
        <x-toast type="info" />

        @fluxScripts

        {{-- Additional Scripts from pages --}}
        @stack('scripts')

        {{-- Notification Detail Modal --}}
        <div id="notificationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
            <div class="bg-white dark:bg-zinc-800 rounded-lg shadow-xl max-w-lg w-full">
                <div class="flex items-start justify-between p-5 border-b border-zinc-200 dark:border-zinc-700">
                    <div class="flex items-center gap-3">
                        <div id="modalIcon"></div>
                        <h3 id="modalTitle" class="text-lg font-semibold text-zinc-900 dark:text-zinc-100"></h3>
                    </div>
                    <button onclick="closeNotificationModal()" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-5">
                    <p id="modalMessage" class="text-zinc-700 dark:text-zinc-300 whitespace-pre-wrap"></p>
                    <p id="modalTime" class="text-sm text-zinc-500 mt-4"></p>
                </div>
                <div class="flex gap-3 p-5 border-t border-zinc-200 dark:border-zinc-700">
                    <button onclick="markAsReadAndClose()" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Tandai Sudah Dibaca
                    </button>
                    <button onclick="closeNotificationModal()" class="px-4 py-2 bg-zinc-200 dark:bg-zinc-700 text-zinc-900 dark:text-zinc-100 rounded-lg hover:bg-zinc-300 dark:hover:bg-zinc-600 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <script>
            let currentNotificationId = null;

            function showNotificationDetail(event, id, title, message, time, icon) {
                event.preventDefault();
                currentNotificationId = id;

                // Set modal content
                document.getElementById('modalTitle').textContent = title;
                document.getElementById('modalMessage').textContent = message;
                document.getElementById('modalTime').textContent = time;

                // Set icon
                const iconContainer = document.getElementById('modalIcon');
                let iconColor = 'bg-zinc-100 dark:bg-zinc-800';
                let svgColor = 'text-zinc-600 dark:text-zinc-400';
                let svgPath = '';

                if (icon === 'ticket') {
                    iconColor = 'bg-blue-100 dark:bg-blue-900';
                    svgColor = 'text-blue-600 dark:text-blue-400';
                    svgPath = 'M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z';
                } else if (icon === 'currency-dollar') {
                    iconColor = 'bg-green-100 dark:bg-green-900';
                    svgColor = 'text-green-600 dark:text-green-400';
                    svgPath = 'M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
                } else if (icon === 'banknotes') {
                    iconColor = 'bg-purple-100 dark:bg-purple-900';
                    svgColor = 'text-purple-600 dark:text-purple-400';
                    svgPath = 'M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z';
                } else {
                    svgPath = 'M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0';
                }

                iconContainer.innerHTML = `
                    <div class="h-10 w-10 rounded-full ${iconColor} flex items-center justify-center">
                        <svg class="size-5 ${svgColor}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="${svgPath}" />
                        </svg>
                    </div>
                `;

                // Show modal
                document.getElementById('notificationModal').classList.remove('hidden');
            }

            function closeNotificationModal() {
                document.getElementById('notificationModal').classList.add('hidden');
                currentNotificationId = null;
            }

            function markAsReadAndClose() {
                if (!currentNotificationId) {
                    console.error('No notification ID found');
                    return;
                }

                console.log('Marking notification as read:', currentNotificationId);

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                console.log('CSRF Token:', csrfToken ? 'Found' : 'NOT FOUND');

                fetch(`/web/notifications/${currentNotificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    credentials: 'same-origin'
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Success:', data);
                    closeNotificationModal();
                    setTimeout(() => window.location.reload(), 100);
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                    alert('Gagal menandai notifikasi sebagai dibaca. Silakan coba lagi.');
                });
            }

            function markAllAsRead() {
                event.preventDefault();

                fetch('/web/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    },
                    credentials: 'same-origin'
                }).then(() => {
                    window.location.reload();
                });
            }

            // Close modal when clicking outside
            document.addEventListener('click', function(event) {
                const modal = document.getElementById('notificationModal');
                if (event.target === modal) {
                    closeNotificationModal();
                }
            });

            // Close modal with ESC key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeNotificationModal();
                }
            });
        </script>
    </body>
</html>
