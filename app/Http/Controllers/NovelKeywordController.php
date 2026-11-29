<?php

namespace App\Http\Controllers;

use App\Models\Novel;
use App\Models\NovelKeyword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NovelKeywordController extends Controller
{
    public function store(Request $request, Novel $novel): RedirectResponse
    {
        Gate::authorize('update', $novel);

        $validated = $this->validateKeyword($request);

        $novel->keywords()->create([
            'term' => $validated['term'],
            'definition' => $validated['definition'] ?? null,
            'aliases' => $this->parseAliases($validated['aliases'] ?? null),
            'is_case_sensitive' => $request->boolean('is_case_sensitive'),
            'sort_order' => ((int) $novel->keywords()->max('sort_order')) + 1,
        ]);

        return redirect()
            ->route('writer.glossary', ['novel_id' => $novel->id])
            ->with('success', 'Kata kunci berhasil ditambahkan.');
    }

    public function update(Request $request, Novel $novel, NovelKeyword $keyword): RedirectResponse
    {
        Gate::authorize('update', $novel);
        $this->ensureBelongsToNovel($novel, $keyword);

        $validated = $this->validateKeyword($request);

        $keyword->update([
            'term' => $validated['term'],
            'definition' => $validated['definition'] ?? null,
            'aliases' => $this->parseAliases($validated['aliases'] ?? null),
            'is_case_sensitive' => $request->boolean('is_case_sensitive'),
        ]);

        return redirect()
            ->route('writer.glossary', ['novel_id' => $novel->id])
            ->with('success', 'Kata kunci berhasil diperbarui.');
    }

    public function destroy(Novel $novel, NovelKeyword $keyword): RedirectResponse
    {
        Gate::authorize('update', $novel);
        $this->ensureBelongsToNovel($novel, $keyword);

        $keyword->delete();

        return redirect()
            ->route('writer.glossary', ['novel_id' => $novel->id])
            ->with('success', 'Kata kunci berhasil dihapus.');
    }

    private function validateKeyword(Request $request): array
    {
        return $request->validate([
            'term' => 'required|string|max:255',
            'definition' => 'nullable|string|max:2000',
            'aliases' => 'nullable|string|max:500',
            'is_case_sensitive' => 'nullable|boolean',
        ]);
    }

    private function ensureBelongsToNovel(Novel $novel, NovelKeyword $keyword): void
    {
        abort_unless($keyword->novel_id === $novel->id, 404);
    }

    /**
     * Alias dipisah dengan koma atau baris baru.
     *
     * @return array<int, string>|null
     */
    private function parseAliases(?string $raw): ?array
    {
        if (! $raw) {
            return null;
        }

        $aliases = array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', $raw))));

        return $aliases ?: null;
    }
}
