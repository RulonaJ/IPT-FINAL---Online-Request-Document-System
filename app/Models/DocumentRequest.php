<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DocumentRequest extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'processing', 'completed', 'rejected'];

    protected $fillable = [
        'user_id', 'document_type_id', 'purpose', 'status',
        'reference_number', 'image_path', 'admin_remarks', 'processed_at'
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($request) {
            $request->reference_number = 'DR-' . Str::upper(Str::random(10));
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    // Scopes for complex queries
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDateBetween($query, $from, $to)
    {
        return $query->whereBetween('created_at', [
            Carbon::parse($from)->startOfDay(),
            Carbon::parse($to)->endOfDay(),
        ]);
    }

    // QR Code Accessor
    public function getQrCodeAttribute()
    {
        $url = route('requests.track', $this->reference_number);
        return QrCode::size(200)->generate($url);
    }

    public function getQrCodeBase64Attribute()
    {
        $url = route('requests.track', $this->reference_number);
        return base64_encode(QrCode::format('png')->size(200)->generate($url));
    }

    public function getStatusLabelAttribute(): string
    {
        return Str::headline($this->status);
    }

    public function getStatusToneAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'amber',
            'processing' => 'sky',
            'completed' => 'emerald',
            default => 'rose',
        };
    }
}
