@extends('layouts.writer')

@section('dashboard-content')
<div class="space-y-5" x-data="{ showNew: false, editingId: null }">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <p class="text-[10px] uppercase tracking-[0.2em] text-[#c7a64a]">Glossary</p>
            <h2 class="mt-1 font-serif text-xl text-[#f2efe8]">
                {{ $selectedNovel ? $selectedNovel->title : 'Kata Kunci Cerita' }}
            </h2>
            <p class="mt-1 text-xs text-[#a3a3a3]">Kata kunci ini akan ditandai di chapter dan menampilkan penjelasan saat diklik pembaca.</p>
        </div>
        @if($selectedNovel)
            <button type="button" @click="showNew = !showNew; editingId = null"
                    class="px-4 py-2 bg-[#c7a64a] text-black text-xs uppercase tracking-[0.15em] font-semibold rounded-sm hover:bg-[#d4b65a] transition-colors inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Kata Kunci Baru
            </button>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-sm border border-[#c7a64a]/30 bg-[#c7a64a]/10 px-4 py-3 text-sm text-[#c7a64a]">
            {{ session('success') }}
        </div>
    @endif

    @if(! $selectedNovel)
        <div class="rounded-sm border border-white/10 bg-[#121212] p-12 text-center">
            <p class="text-sm text-[#a3a3a3]">Pilih atau buat novel terlebih dahulu untuk mulai menambahkan kata kunci.</p>
        </div>
    @else
        {{-- Form tambah --}}
        <div x-show="showNew" x-cloak class="rounded-sm border border-[#c7a64a]/25 bg-[#121212] overflow-hidden">
            <form action="{{ route('writer.novels.keywords.store', $selectedNovel) }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-[#a3a3a3] mb-2">Kata Kunci</label>
                        <input type="text" name="term" required maxlength="255" placeholder="cth. Gate of Heaven"
                               class="w-full px-3 py-2.5 text-sm bg-[#0a0a0a] border border-white/10 rounded-sm text-[#f2efe8] placeholder:text-[#a3a3a3] focus:outline-none focus:border-[#c7a64a]/40">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-[0.2em] text-[#a3a3a3] mb-2">Alias (opsional)</label>
                        <input type="text" name="aliases" maxlength="500" placeholder="Pisahkan dengan koma"
                               class="w-full px-3 py-2.5 text-sm bg-[#0a0a0a] border border-white/10 rounded-sm text-[#f2efe8] placeholder:text-[#a3a3a3] focus:outline-none focus:border-[#c7a64a]/40">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-[0.2em] text-[#a3a3a3] mb-2">Penjelasan</label>
                    <textarea name="definition" rows="3" maxlength="2000" placeholder="Jelaskan arti atau konteks kata ini untuk pembaca…"
                              class="w-full px-3 py-2.5 text-sm bg-[#0a0a0a] border border-white/10 rounded-sm text-[#f2efe8] placeholder:text-[#a3a3a3] focus:outline-none focus:border-[#c7a64a]/40"></textarea>
                </div>
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <label class="inline-flex items-center gap-2 text-xs text-[#a3a3a3] cursor-pointer">
                        <input type="checkbox" name="is_case_sensitive" value="1" class="accent-[#c7a64a]">
                        Peka huruf besar/kecil
                    </label>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="showNew = false"
                                class="px-4 py-2 text-xs font-semibold text-[#a3a3a3] hover:text-[#f2efe8] transition-colors">Batal</button>
                        <button type="submit"
                                class="px-5 py-2 bg-[#c7a64a] text-black text-xs uppercase tracking-[0.15em] font-semibold rounded-sm hover:bg-[#d4b65a] transition-colors">Simpan</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Daftar kata kunci --}}
        <div class="space-y-3">
            @forelse($keywords as $keyword)
                <div class="rounded-sm border border-white/10 bg-[#121212] overflow-hidden">
                    <div class="p-4" x-show="editingId !== {{ $keyword->id }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="font-serif text-[17px] text-[#f2efe8]">{{ $keyword->term }}</h3>
                                @if(!empty($keyword->aliases))
                                    <p class="mt-1 text-[10px] uppercase tracking-[0.18em] text-[#a3a3a3]">
                                        Alias: {{ implode(', ', $keyword->aliases) }}
                                    </p>
                                @endif
                                <p class="mt-2 text-sm text-[#a3a3a3] leading-relaxed whitespace-pre-line">{{ $keyword->definition ?: 'Belum ada penjelasan.' }}</p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" @click="editingId = {{ $keyword->id }}; showNew = false"
                                        class="p-2 rounded-sm text-[#a3a3a3] hover:text-[#c7a64a] hover:bg-white/5 transition-colors" title="Ubah">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" /></svg>
                                </button>
                                <form action="{{ route('writer.novels.keywords.destroy', [$selectedNovel, $keyword]) }}" method="POST"
                                      onsubmit="return confirm('Hapus kata kunci ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-sm text-[#a3a3a3] hover:text-red-400 hover:bg-white/5 transition-colors" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Form edit inline --}}
                    <form x-show="editingId === {{ $keyword->id }}" x-cloak
                          action="{{ route('writer.novels.keywords.update', [$selectedNovel, $keyword]) }}" method="POST" class="p-4 space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-[#a3a3a3] mb-2">Kata Kunci</label>
                                <input type="text" name="term" required maxlength="255" value="{{ $keyword->term }}"
                                       class="w-full px-3 py-2.5 text-sm bg-[#0a0a0a] border border-white/10 rounded-sm text-[#f2efe8] focus:outline-none focus:border-[#c7a64a]/40">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-[#a3a3a3] mb-2">Alias (opsional)</label>
                                <input type="text" name="aliases" maxlength="500" value="{{ implode(', ', $keyword->aliases ?? []) }}"
                                       class="w-full px-3 py-2.5 text-sm bg-[#0a0a0a] border border-white/10 rounded-sm text-[#f2efe8] focus:outline-none focus:border-[#c7a64a]/40">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.2em] text-[#a3a3a3] mb-2">Penjelasan</label>
                            <textarea name="definition" rows="3" maxlength="2000"
                                      class="w-full px-3 py-2.5 text-sm bg-[#0a0a0a] border border-white/10 rounded-sm text-[#f2efe8] focus:outline-none focus:border-[#c7a64a]/40">{{ $keyword->definition }}</textarea>
                        </div>
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <label class="inline-flex items-center gap-2 text-xs text-[#a3a3a3] cursor-pointer">
                                <input type="checkbox" name="is_case_sensitive" value="1" @checked($keyword->is_case_sensitive) class="accent-[#c7a64a]">
                                Peka huruf besar/kecil
                            </label>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="editingId = null"
                                        class="px-4 py-2 text-xs font-semibold text-[#a3a3a3] hover:text-[#f2efe8] transition-colors">Batal</button>
                                <button type="submit"
                                        class="px-5 py-2 bg-[#c7a64a] text-black text-xs uppercase tracking-[0.15em] font-semibold rounded-sm hover:bg-[#d4b65a] transition-colors">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            @empty
                <div class="rounded-sm border border-white/10 bg-[#121212] p-12 text-center">
                    <p class="text-sm text-[#a3a3a3]">Belum ada kata kunci. Tambahkan kata pertama yang ingin dijelaskan ke pembaca.</p>
                </div>
            @endforelse
        </div>
    @endif
</div>
@endsection
