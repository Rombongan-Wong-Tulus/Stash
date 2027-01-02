<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    // Kode divisi adalah primary key, bukan angka auto-increment
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['name', 'code'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'division_id', 'code');
    }

    public function qrCodes(): HasMany
    {
        return $this->hasMany(QrCode::class, 'division_id', 'code');
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'division_id', 'code');
    }

    public function changeRequests(): HasMany
    {
        return $this->hasMany(ChangeRequest::class, 'division_id', 'code');
    }
}
