<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('area')) {
            $query->where('area_kerja', 'like', '%' . $request->area . '%');
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('no_hp', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'imei' => 'nullable|string|unique:users,imei|size:15',
            'role' => ['required', Rule::in(['engineer', 'mitra', 'rss', 'manager_operasional_rss', 'hd_rss', 'admin'])],
            'no_hp' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'area_kerja' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'contract_number' => 'nullable|string|max:255',
            'contract_start' => 'nullable|date',
            'contract_end' => 'nullable|date|after_or_equal:contract_start',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $user = User::create($validated);

        ActivityLog::logActivity(
            'create_user',
            'user_management',
            $user,
            "Created new user: {$user->name} ({$user->role})"
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load([
            'troubleTicketsAssigned',
            'budgetRequests',
            'budgetOperasional',
        ]);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'imei' => ['nullable', 'string', 'size:15', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(['engineer', 'mitra', 'rss', 'manager_operasional_rss', 'hd_rss', 'admin'])],
            'no_hp' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'area_kerja' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'contract_number' => 'nullable|string|max:255',
            'contract_start' => 'nullable|date',
            'contract_end' => 'nullable|date|after_or_equal:contract_start',
            'is_active' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $user->update($validated);

        ActivityLog::logActivity(
            'update_user',
            'user_management',
            $user,
            "Updated user: {$user->name}"
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName = $user->name;
        $user->delete();

        ActivityLog::logActivity(
            'delete_user',
            'user_management',
            null,
            "Deleted user: {$userName}"
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::logActivity(
            'toggle_user_status',
            'user_management',
            $user,
            "User {$status}: {$user->name}"
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna berhasil {$status}.");
    }
}
