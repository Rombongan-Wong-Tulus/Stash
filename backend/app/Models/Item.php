<?php

namespace App\Models;

use App\Enums\ItemStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    // status diubah lewat endpoint khusus, bukan lewat mass assignment
    // qr_code_id, division_id, created_by, code diisi server
    protected $fillable = [
        'name', 'category_id', 'quantity', 'location',
        'description', 'image_url', 'is_public',
    ];

    protected function casts(): array
    {
        return [
            'status' => ItemStatus::class,
            'is_public' => 'boolean',
            'quantity' => 'integer',
        ];
    }

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
