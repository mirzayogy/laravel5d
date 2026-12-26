<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintStatusHistory extends Model
{
    // Tabel ini hanya punya created_at, tidak punya updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'complaint_id',
        'changed_by',
        'old_status',
        'new_status',
        'note',
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}