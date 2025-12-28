<x-layouts.app title="Akses Ditolak">
    <div class="flex items-center justify-center min-h-[60vh]">
        <div class="max-w-md w-full">
            <flux:card class="text-center p-8">
                <div class="mb-6">
                    <div class="mx-auto w-20 h-20 bg-red-100 dark:bg-red-900/20 rounded-full flex items-center justify-center">
                        <flux:icon.shield-exclamation class="size-10 text-red-600 dark:text-red-400" />
                    </div>
                </div>

                <flux:heading size="xl" class="mb-2">Akses Ditolak</flux:heading>

                <flux:subheading class="mb-6">
                    Anda tidak memiliki izin untuk mengakses halaman ini.
                </flux:subheading>

                @if(isset($exception) && $exception->getMessage())
                <div class="mb-6 p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        {{ $exception->getMessage() }}
                    </p>
                </div>
                @endif

                <div class="space-y-3">
                    <flux:button
                        variant="primary"
                        href="{{ route('dashboard') }}"
                        wire:navigate
                        icon="home"
                        class="w-full">
                        Kembali ke Dashboard
                    </flux:button>

                    @if(auth()->check() && auth()->user()->role !== 'admin')
                    <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg text-left">
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-2">
                            <strong>Catatan untuk role {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}:</strong>
                        </p>
                        <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1 list-disc list-inside">
                            @if(in_array(auth()->user()->role, ['rss', 'manager_operasional_rss']))
                                <li>Akses menu Budget Management</li>
                                <li>Monitoring Trouble Tickets</li>
                                <li>Transfer Budget</li>
                            @elseif(auth()->user()->role === 'hd_rss')
                                <li>Buat Trouble Ticket</li>
                                <li>Assign Engineer ke Ticket</li>
                                <li>Kelola Permintaan MBP</li>
                            @elseif(in_array(auth()->user()->role, ['engineer', 'mitra']))
                                <li>Gunakan aplikasi mobile Flutter</li>
                                <li>Akses fitur lapangan lengkap di mobile</li>
                            @endif
                        </ul>
                    </div>
                    @endif
                </div>
            </flux:card>

            @if(app()->environment('local'))
            <div class="mt-4 p-4 bg-gray-100 dark:bg-gray-800 rounded-lg">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">
                    <strong>Debug Info (Local Environment Only):</strong>
                </p>
                <div class="text-xs text-gray-600 dark:text-gray-300 space-y-1">
                    <p><strong>User:</strong> {{ auth()->user()->name ?? 'Guest' }}</p>
                    <p><strong>Email:</strong> {{ auth()->user()->email ?? 'N/A' }}</p>
                    <p><strong>Role:</strong> {{ auth()->user()->role ?? 'N/A' }}</p>
                    <p><strong>URL Attempted:</strong> {{ request()->url() }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-layouts.app>
