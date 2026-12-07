<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;


//  (User Email Verification other functionality completed only this added only)
//  class User extends Authenticatable  == > class User extends Authenticatable implements MustVerifyEmail

class User extends Authenticatable 
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'full_name',
        'father_name',
        'cnic',
        'phone',
        'mobile',
        'address',
        'picture',
        'modules',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'plain_password',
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
            'modules' => 'array',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->user_type === 'SuperAdmin' || $this->hasRole('SuperAdmin');
    }

    public function hasModule(string $module): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (in_array($module, $this->modules ?? [], true)) {
            return true;
        }

        return $this->hasPermissionForModule($module);
    }

    /**
     * Match a module name against the existing Spatie permissions
     * (e.g. "Add New Customers" maps to "add new customers").
     * This keeps module rights and role permissions in sync.
     */
    protected function hasPermissionForModule(string $module): bool
    {
        $normalized = strtolower(trim(preg_replace('/[^a-z0-9]+/i', ' ', $module) ?? ''));

        if ($normalized === '') {
            return false;
        }

        return $this->getAllPermissions()
            ->contains(static fn ($permission) => strtolower($permission->name) === $normalized);
    }


    /**
     * CONFIGURATION: Activity Log Options
     * Purpose: Defines how the Spatie Activity Log should behave for this specific model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            /* 
               WHY 'logOnly': Security and Privacy. 
               We only track name and email. We avoid logging 'password' or 'remember_token' 
               for security reasons.
            */
            ->logOnly(['name', 'email','user_type', 'ip'])

            /* 
               WHY 'logOnlyDirty': Efficiency. 
               If a user clicks "Save" without changing anything, no log is created. 
               It keeps the database clean and small.
            */
            ->logOnlyDirty()

            /* 
               WHY 'useLogName': Organization. 
               Labels these logs as 'user'. This allows you to filter logs specifically 
               for the User module in your admin dashboard.
            */
            ->useLogName('user')

            /* 
               WHY 'dontSubmitEmptyLogs': Data integrity. 
               Prevents saving a record if the 'logOnly' fields didn't change.
            */
            ->dontSubmitEmptyLogs();
    }

    /**
     * CUSTOMIZATION: Tap Activity
     * Purpose: To inject dynamic request data (like IP and User Type) into the log 
     * that is not part of the User model itself.
     */
    public function tapActivity(Activity $activity, string $eventName)
    {
        /* 
           WHY 'ip': Traceability and Security. 
           If a malicious change happens, you can track the physical location/source 
           via the IP address.
        */
        $activity->properties = $activity->properties->put('ip', request()->ip());

        /* 
           WHY 'user_type': Role context. 
           In systems with multiple guards (Admin vs Customer), this tells you 
           exactly what 'kind' of user performed the action, which is vital for audits.
        */
        if (auth()->check()) {
            $activity->properties = $activity->properties->put('user_type', auth()->user()->user_type);
        }
    }

    /**
     * Accounts created by this user.
     */
    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    /**
     * Store an encrypted copy of the user's password for admin lookup display.
     */
    public function setDisplayPassword(string $plainPassword): void
    {
        if (Schema::hasColumn($this->getTable(), 'plain_password')) {
            $this->plain_password = Crypt::encryptString($plainPassword);
        }
    }

    /**
     * Retrieve the decrypted original password for the admin users list.
     */
    public function getDisplayPassword(): ?string
    {
        if (!Schema::hasColumn($this->getTable(), 'plain_password') || empty($this->plain_password)) {
            return null;
        }

        try {
            return Crypt::decryptString($this->plain_password);
        } catch (\Throwable) {
            return $this->plain_password;
        }
    }
}
