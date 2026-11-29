<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

#[Fillable(['judul', 'kategori', 'deskripsi', 'details', 'berkas_foto', 'berkas_foto_samping', 'berkas_foto_belakang', 'layanan_id'])]
class Galeri extends Model
{
    protected $table = 'galeri';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'details' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Layanan, $this>
     */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    /**
     * URL publik dipakai landing page dan respons API untuk file galeri.
     */
    protected function url(): Attribute
    {
        return Attribute::get(
            fn (): string => Storage::disk('public')->url($this->berkas_foto),
        );
    }

    /**
     * URL foto tampak samping jika tersedia.
     */
    protected function urlSamping(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->berkas_foto_samping ? Storage::disk('public')->url($this->berkas_foto_samping) : null,
        );
    }

    /**
     * URL foto tampak belakang jika tersedia.
     */
    protected function urlBelakang(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->berkas_foto_belakang ? Storage::disk('public')->url($this->berkas_foto_belakang) : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return parent::toArray() + [
            'url' => Storage::disk('public')->url($this->berkas_foto),
            'url_samping' => $this->berkas_foto_samping ? Storage::disk('public')->url($this->berkas_foto_samping) : null,
            'url_belakang' => $this->berkas_foto_belakang ? Storage::disk('public')->url($this->berkas_foto_belakang) : null,
        ];
    }
}
