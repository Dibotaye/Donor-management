<?php

namespace App\Infrastructure\Models;

use App\Domain\Donor\Enums\DonorCategory;
use App\Domain\Donor\Enums\DonorStatus;
use App\Domain\Donor\Enums\DonorType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Donor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'donors';

    protected $fillable = [
        'first_name','last_name','email','phone','address','city','country',
        'type','category','status','organization','preferred_channel','interests',
        'engagement_score','total_donated','first_donation_date','last_donation_date',
        'tax_id','gift_aid_eligible','notes','avatar','created_by',
    ];

    protected $casts = [
        'type'                => DonorType::class,
        'category'            => DonorCategory::class,
        'status'              => DonorStatus::class,
        'interests'           => 'array',
        'gift_aid_eligible'   => 'boolean',
        'total_donated'       => 'decimal:2',
        'first_donation_date' => 'date',
        'last_donation_date'  => 'date',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function donations(): HasMany   { return $this->hasMany(Donation::class); }
    public function pledges(): HasMany     { return $this->hasMany(Pledge::class); }
    public function communications(): HasMany { return $this->hasMany(Communication::class); }
    public function notes(): HasMany       { return $this->hasMany(DonorNote::class); }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_donor')
            ->withPivot('status','registered_at')->withTimestamps();
    }

    public function recalculateTotals(): void
    {
        $q = $this->donations()->where('status', 'completed');
        $this->total_donated       = $q->sum('amount');
        $this->first_donation_date = $q->min('donation_date');
        $this->last_donation_date  = $q->max('donation_date');
        $this->save();
    }
}