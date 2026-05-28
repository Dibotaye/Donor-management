<?php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Communication extends Model
{
    use HasFactory;

    protected $table = 'communications';

    protected $fillable = [
        'donor_id','campaign_id','type','direction','subject','message',
        'status','scheduled_at','sent_at','sent_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'sent_at'      => 'datetime',
    ];

    public function donor(): BelongsTo    { return $this->belongsTo(Donor::class); }
    public function campaign(): BelongsTo { return $this->belongsTo(Campaign::class); }
    public function sentBy(): BelongsTo   { return $this->belongsTo(\App\Models\User::class, 'sent_by'); }
}