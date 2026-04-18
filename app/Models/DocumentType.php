<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'fee', 'requires_image'];

    protected $casts = [
        'fee' => 'decimal:2',
        'requires_image' => 'boolean',
    ];

    public function requests()
    {
        return $this->hasMany(DocumentRequest::class);
    }
}
