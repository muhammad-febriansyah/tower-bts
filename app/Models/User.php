<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'imei',
        'role',
        'role_id',
        'no_hp',
        'whatsapp',
        'alamat',
        'area_kerja',
        'is_active',
        'budget_balance',
        'company_name',
        'contract_number',
        'contract_start',
        'contract_end',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'budget_balance' => 'decimal:2',
            'contract_start' => 'date',
            'contract_end' => 'date',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function asetLumpsumCreated()
    {
        return $this->hasMany(AsetLumpsum::class, 'created_by');
    }

    public function troubleTicketsAssigned()
    {
        return $this->hasMany(TroubleTicket::class, 'engineer_id');
    }

    public function assignedTroubleTickets()
    {
        return $this->hasMany(TroubleTicket::class, 'engineer_id');
    }

    public function troubleTicketsCreated()
    {
        return $this->hasMany(TroubleTicket::class, 'created_by');
    }

    public function budgetRequests()
    {
        return $this->hasMany(BudgetRequest::class, 'requested_by');
    }

    public function budgetReviews()
    {
        return $this->hasMany(BudgetRequest::class, 'reviewed_by');
    }

    public function budgetOperasional()
    {
        return $this->hasMany(BudgetOperasional::class, 'engineer_id');
    }

    public function budgetRealisasi()
    {
        return $this->hasMany(BudgetRealisasi::class, 'created_by');
    }

    public function mbpRequestsAsHdRss()
    {
        return $this->hasMany(MbpRequest::class, 'hd_rss_id');
    }

    public function mbpRequestsAsEngineer()
    {
        return $this->hasMany(MbpRequest::class, 'engineer_id');
    }

    public function sitesAsPic()
    {
        return $this->hasMany(Site::class, 'pic_engineer_id');
    }

    public function budgetTransfersAsSender()
    {
        return $this->hasMany(BudgetTransfer::class, 'from_rss_id');
    }

    public function budgetTransfersAsReceiver()
    {
        return $this->hasMany(BudgetTransfer::class, 'to_engineer_id');
    }

    public function specialTeamAssignments()
    {
        return $this->hasMany(TtSpecialTeamAssignment::class, 'assigned_by');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    public function troubleTicketsAsManager()
    {
        return $this->hasMany(TroubleTicket::class, 'manager_operasional_id');
    }

    public function scopeEngineers($query)
    {
        return $query->whereIn('role', ['engineer', 'mitra']);
    }

    public function scopeRss($query)
    {
        return $query->where('role', 'rss');
    }

    public function scopeManagerOperasional($query)
    {
        return $query->where('role', 'manager_operasional_rss');
    }

    public function scopeHdRss($query)
    {
        return $query->where('role', 'hd_rss');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the role that the user belongs to.
     */
    public function roleModel()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        // If using new role system
        if ($this->roleModel) {
            return $this->roleModel->hasPermission($permission);
        }

        // Fallback to old role-based checks for backward compatibility
        return $this->hasLegacyPermission($permission);
    }

    /**
     * Legacy permission check based on old role string.
     */
    protected function hasLegacyPermission(string $permission): bool
    {
        $rolePermissions = [
            'admin' => ['*'], // Admin has all permissions
            'hd_rss' => [
                'tickets.create', 'tickets.view', 'tickets.assign',
                'mbp.create', 'mbp.view', 'mbp.assign',
            ],
            'rss' => [
                'tickets.view', 'tickets.assign',
                'budget.view', 'budget.review', 'budget.approve',
            ],
            'manager_operasional_rss' => [
                'tickets.view', 'tickets.assign',
                'budget.view', 'budget.review', 'budget.approve',
                'special-teams.assign',
            ],
            'engineer' => [
                'tickets.view', 'tickets.update',
                'budget.create', 'budget.view',
            ],
            'mitra' => [
                'tickets.view', 'tickets.update',
                'budget.create', 'budget.view',
            ],
        ];

        $userPermissions = $rolePermissions[$this->role] ?? [];

        return in_array('*', $userPermissions) || in_array($permission, $userPermissions);
    }

    /**
     * Check if user has any of the given permissions.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if user has all of the given permissions.
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }
}
