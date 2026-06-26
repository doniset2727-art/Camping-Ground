@extends('layouts.admin.app')

@section('content')
<div class="px-6 py-8">
    {{-- HEADER SECTION --}}
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tight italic">Moderasi Ulasan</h2>
            <p class="text-sm text-slate-500 font-medium mt-1">Pantau, analisis, dan kelola pengalaman para petualang Skyline Grounds.</p>
        </div>
        <div class="bg-white px-4 py-2 rounded-xl shadow-sm border border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-star text-lg"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Ulasan</p>
                <p class="text-xl font-black text-slate-800">{{ $reviews->total() }}</p>
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-2xl shadow-sm flex items-center gap-3">
            <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
            <p class="text-emerald-800 font-bold text-sm">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-2xl shadow-sm flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
            <p class="text-red-800 font-bold text-sm">{{ session('error') }}</p>
        </div>
    @endif

    {{-- MAIN TABLE CARD --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200">
                        <th class="py-5 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pengulas</th>
                        <th class="py-5 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tempat & Pesanan</th>
                        <th class="py-5 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Rating</th>
                        <th class="py-5 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Isi Ulasan</th>
                        <th class="py-5 px-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            {{-- KOLOM PENGULAS --}}
                            <td class="py-4 px-6 align-top">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 overflow-hidden border border-slate-200 flex-shrink-0">
                                        <img src="{{ $review->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($review->user->first_name.' '.$review->user->last_name).'&background=f8fafc&color=334155&bold=true' }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">{{ $review->user->first_name }} {{ $review->user->last_name }}</p>
                                        <p class="text-[10px] text-slate-400 font-semibold mt-0.5">{{ $review->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- KOLOM TEMPAT & PESANAN --}}
                            <td class="py-4 px-6 align-top">
                                <div class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wide border border-emerald-100/50 mb-1.5">
                                    <i class="fas fa-campground"></i>
                                    {{ $review->campingGround->name ?? 'Area Dihapus' }}
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">INV: <span class="text-slate-600">{{ $review->booking->invoice_number ?? 'N/A' }}</span></p>
                            </td>

                            {{-- KOLOM RATING --}}
                            <td class="py-4 px-6 align-top">
                                <div class="flex items-center gap-1 text-amber-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star text-xs"></i>
                                        @else
                                            <i class="far fa-star text-xs text-slate-200"></i>
                                        @endif
                                    @endfor
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 mt-1">Bintang {{ $review->rating }}</p>
                            </td>

                            {{-- KOLOM ISI ULASAN --}}
                            <td class="py-4 px-6 align-top">
                                <p class="text-sm text-slate-600 italic leading-relaxed max-w-md line-clamp-3 group-hover:line-clamp-none transition-all duration-300">
                                    "{{ $review->comment }}"
                                </p>
                            </td>

                            {{-- KOLOM AKSI --}}
                            <td class="py-4 px-6 align-top text-center">
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-full bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center transition-all shadow-sm border border-rose-100 mx-auto" title="Hapus Ulasan">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 border border-slate-100">
                                    <i class="fas fa-comment-slash"></i>
                                </div>
                                <p class="text-slate-400 font-bold uppercase tracking-widest text-sm">Belum ada ulasan yang masuk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($reviews->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection