<?php

namespace App\Infrastructure\Models;

use App\Domain\Donation\Enums\DonationStatus;
use App\Domain\Donation\Enums\DonationType;
use App\Domain\Donation\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Donation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'donations';

    protected $fillable = [
        'reference','donor_id','campaign_id','amount','currency','amount_usd',
        'exchange_rate','type','status','payment_method','transaction_id',
        'is_anonymous','gift_aid','notes','receipt_number','receipt_sent_at',
        'donation_date','processed_by',
    ];

    protected $casts = [
        'type'           => DonationType::class,
        'status'         => DonationStatus::class,
        'payment_method' => PaymentMethod::class,
        'amount'         => 'decimal:2',
        'amount_usd'     => 'decimal:2',
        'exchange_rate'  => 'decimal:6',
        'is_anonymous'   => 'boolean',
        'gift_aid'       => 'boolean',
        'donation_date'  => 'date',
        'receipt_sent_at'=> 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $m) {
            $m->reference      ??= 'DON-' . strtoupper(Str::random(8));
            $m->receipt_number ??= 'RCP-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        });

        static::saved(function (self $m) {
            $m->donor->recalculateTotals();
            if ($m->campaign_id) {
                $c = $m->campaign;
                $c->raised_amount = $c->donations()->where('status', 'completed')->sum('amount');
                $c->save();
            }
        });
    }

    public function donor(): BelongsTo    { return $this->belongsTo(Donor::class); }
    public function campaign(): BelongsTo { return $this->belongsTo(Campaign::class); }
    public function processedBy(): BelongsTo { return $this->belongsTo(\App\Models\User::class, 'processed_by'); }
}