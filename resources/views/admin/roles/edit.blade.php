<x-layouts.app title="Edit Role">
    <div class="space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <flux:heading size="xl" class="mb-2">Edit Role: {{ $role->display_name }}</flux:heading>
                <flux:subheading>Update role dan permissions</flux:subheading>
            </div>
            <flux:button href="{{ route('admin.roles.index') }}" variant="ghost" icon="arrow-left" wire:navigate>
                Kembali
            </flux:button>
        </div>

        {{-- Form --}}
        <form action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Role Information --}}
                <div class="lg:col-span-1">
                    <flux:card>
                        <flux:heading size="lg" class="mb-4">Informasi Role</flux:heading>

                        <div class="space-y-4">
                            <div>
                                <flux:label for="name">Name (slug)</flux:label>
                                <flux:input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $role->name) }}"
                                    required
                                />
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <flux:label for="display_name">Display Name</flux:label>
                                <flux:input
                                    id="display_name"
                                    name="display_name"
                                    type="text"
                                    value="{{ old('display_name', $role->display_name) }}"
                                    required
                                />
                                @error('display_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <flux:label for="description">Description</flux:label>
                                <flux:textarea
                                    id="description"
                                    name="description"
                                    rows="3"
                                >{{ old('description', $role->description) }}</flux:textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center">
                                <input
                                    type="checkbox"
                                    id="is_active"
                                    name="is_active"
                                    value="1"
                                    class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                    {{ old('is_active', $role->is_active) ? 'checked' : '' }}
                                />
                                <label for="is_active" class="ml-2 text-sm font-medium text-gray-700 cursor-pointer">Active</label>
                            </div>

                            <div class="pt-4 border-t border-gray-200">
                                <p class="text-sm text-gray-500">
                                    Users dengan role ini: <strong>{{ $role->users()->count() }}</strong>
                                </p>
                            </div>
                        </div>
                    </flux:card>
                </div>

                {{-- Permissions --}}
                <div class="lg:col-span-2">
                    <flux:card>
                        <div class="flex justify-between items-center mb-4">
                            <flux:heading size="lg">Permissions</flux:heading>
                            <div class="space-x-2">
                                <flux:button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    onclick="checkAll()">
                                    Select All
                                </flux:button>
                                <flux:button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    onclick="uncheckAll()">
                                    Unselect All
                                </flux:button>
                            </div>
                        </div>

                        <div class="space-y-6">
                            @foreach($groupedPermissions as $group => $permissions)
                                <div class="border-b border-gray-200 pb-4 last:border-0">
                                    <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ $group }}</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        @foreach($permissions as $permission)
                                            <div class="flex items-start">
                                                <input
                                                    type="checkbox"
                                                    id="permission_{{ $permission->id }}"
                                                    name="permissions[]"
                                                    value="{{ $permission->id }}"
                                                    class="permission-checkbox mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                                    {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                                />
                                                <div class="ml-3">
                                                    <label for="permission_{{ $permission->id }}" class="text-sm font-medium text-gray-700 cursor-pointer">
                                                        {{ $permission->display_name }}
                                                    </label>
                                                    @if($permission->description)
                                                        <p class="text-xs text-gray-500">{{ $permission->description }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('permissions')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </flux:card>
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex gap-3 mt-6">
                <flux:button type="submit" variant="primary">
                    Update Role
                </flux:button>
                <flux:button href="{{ route('admin.roles.index') }}" variant="ghost" wire:navigate>
                    Batal
                </flux:button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function checkAll() {
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                checkbox.checked = true;
            });
        }

        function uncheckAll() {
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                checkbox.checked = false;
            });
        }
    </script>
    @endpush
</x-layouts.app>
