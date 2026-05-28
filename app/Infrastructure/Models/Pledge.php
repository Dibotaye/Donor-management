<?php

namespace App\Infrastructure\Models;

use App\Domain\Donation\Enums\PledgeStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Pledge extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pledges';

    protected $fillable = [
        'reference','donor_id','campaign_id','amount','currency','amount_paid',
        'frequency','status','pledge_date','due_date','fulfilled_date','notes','created_by',
    ];

    protected $casts = [
        'status'        => PledgeStatus::class,
        'amount'        => 'decimal:2',
        'amount_paid'   => 'decimal:2',
        'pledge_date'   => 'date',
        'due_date'      => 'date',
        'fulfilled_date'=> 'date',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(fn(self $m) => $m->reference ??= 'PLG-' . strtoupper(Str::random(8)));
    }

    public function getBalanceAttribute(): float
    {
        return (float) $this->amount - (float) $this->amount_paid;
    }

    public function donor(): BelongsTo    { return $this->belongsTo(Donor::class); }
    public function campaign(): BelongsTo { return $this->belongsTo(Campaign::class); }
}