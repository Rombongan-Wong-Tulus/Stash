<?php

namespace App\Models;

use App\Enums\ChangeAction;
use App\Enums\ChangeStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChangeRequest extends Model
{
    // tabel hanya punya created_at, tidak punya updated_at
    public const UPDATED_AT = null;

    // status, reviewed_by, reviewed_at, review_note diisi lewat service
    protected $fillable = [
        'division_id', 'item_id', 'requested_by', 'action', 'payload_json',
    ];

    protected function casts(): array
    {
        return [
            'action' => ChangeAction::class,
            'status' => ChangeStatus::class,
            'payload_json' => 'array',
            'reviewed_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
