<?php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'events';

    protected $fillable = [
        'name','description','type','status','location','is_virtual','virtual_link',
        'start_date','end_date','capacity','ticket_price','funds_raised',
        'campaign_id','image','created_by',
    ];

    protected $casts = [
        'is_virtual'   => 'boolean',
        'start_date'   => 'datetime',
        'end_date'     => 'datetime',
        'ticket_price' => 'decimal:2',
        'funds_raised' => 'decimal:2',
    ];

    public function campaign(): BelongsTo { return $this->belongsTo(Campaign::class); }

    public function donors(): BelongsToMany
    {
        return $this->belongsToMany(Donor::class, 'event_donor')
            ->withPivot('status','registered_at')->withTimestamps();
    }
}