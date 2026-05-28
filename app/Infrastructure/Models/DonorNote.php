<?php

namespace App\Infrastructure\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonorNote extends Model
{
    use HasFactory;

    protected $table = 'donor_notes';

    protected $fillable = ['donor_id','content','type','created_by'];

    public function donor(): BelongsTo     { return $this->belongsTo(Donor::class); }
    public function createdBy(): BelongsTo { return $this->belongsTo(\App\Models\User::class, 'created_by'); }
}