<?php

namespace App\Infrastructure\Models;

use App\Domain\Campaign\Enums\CampaignStatus;
use App\Domain\Campaign\Enums\CampaignType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Campaign extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'campaigns';

    protected $fillable = [
        'name','slug','description','type','status','goal_amount','raised_amount',
        'currency','start_date','end_date','image','is_featured','allow_recurring',
        'thank_you_message','created_by',
    ];

    protected $casts = [
        'type'           => CampaignType::class,
        'status'         => CampaignStatus::class,
        'goal_amount'    => 'decimal:2',
        'raised_amount'  => 'decimal:2',
        'is_featured'    => 'boolean',
        'allow_recurring'=> 'boolean',
        'start_date'     => 'date',
        'end_date'       => 'date',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (self $m) {
            if (empty($m->slug)) {
                $m->slug = Str::slug($m->name);
            }
        });
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->goal_amount <= 0) return 0;
        return min(100, round(($this->raised_amount / $this->goal_amount) * 100, 1));
    }

    public function donations(): HasMany    { return $this->hasMany(Donation::class); }
    public function pledges(): HasMany      { return $this->hasMany(Pledge::class); }
    public function events(): HasMany       { return $this->hasMany(Event::class); }
    public function communications(): HasMany { return $this->hasMany(Communication::class); }
}