<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['novel_id', 'term', 'definition', 'aliases', 'is_case_sensitive', 'sort_order'])]
class NovelKeyword extends Model
{
    protected function casts(): array
    {
        return [
            'aliases' => 'array',
            'is_case_sensitive' => 'boolean',
        ];
    }

    public function novel(): BelongsTo
    {
        return $this->belongsTo(Novel::class);
    }

    /**
     * Semua varian teks yang harus di-highlight (istilah utama + alias).
     *
     * @return array<int, string>
     */
    public function getMatchTermsAttribute(): array
    {
        $terms = array_merge([$this->term], $this->aliases ?? []);

        $terms = array_values(array_unique(array_filter(array_map(
            fn ($term) => trim((string) $term),
            $terms
        ))));

        // Istilah terpanjang diproses lebih dulu agar frasa menang atas kata tunggal.
        usort($terms, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        return $terms;
    }
}
