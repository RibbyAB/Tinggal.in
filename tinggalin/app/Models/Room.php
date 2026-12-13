<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'floor',
        'type',
        'price',
        'capacity',
        'status',
        'facilities',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'floor' => 'integer',
        'capacity' => 'integer',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    /** Foto kamar di public/images/rooms berdasarkan tipe & lantai. */
    protected function image(): Attribute
    {
        return Attribute::get(fn () => 'images/rooms/kamar-'.strtolower($this->type).'-'.($this->floor >= 3 ? 2 : 1).'.png');
    }

    /** Fasilitas (disimpan dipisah koma) menjadi array. */
    protected function facilityList(): Attribute
    {
        return Attribute::get(fn () => collect(explode(',', (string) $this->facilities))
            ->map(fn ($f) => trim($f))->filter()->values()->all());
    }

    public function scopeBrowsable($query)
    {
        return $query->whereIn('status', ['AVAILABLE', 'OCCUPIED'])->orderBy('room_number');
    }

    /** Ikon Bootstrap Icons untuk satu nama fasilitas. */
    public static function facilityIcon(string $name): string
    {
        $n = strtolower($name);

        return match (true) {
            $n === 'ac' || str_contains($n, 'air con') => 'bi-snow',
            str_contains($n, 'wifi') => 'bi-wifi',
            str_contains($n, 'mandi dalam'), str_contains($n, 'water heater') => 'bi-droplet',
            str_contains($n, 'kamar mandi') => 'bi-droplet-half',
            str_contains($n, 'lemari') => 'bi-archive',
            str_contains($n, 'meja') => 'bi-lamp',
            str_contains($n, 'parkir') => 'bi-p-circle',
            str_contains($n, 'kipas') => 'bi-fan',
            str_contains($n, 'tv') => 'bi-tv',
            default => 'bi-check2-circle',
        };
    }
}
