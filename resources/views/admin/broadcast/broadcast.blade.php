@extends('layouts.admin.app')

@section('title', 'WhatsApp Broadcast Center - Skyline Grounds.')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-6 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-[3rem] shadow-2xl shadow-slate-200/80 border border-slate-100 overflow-hidden transform transition-all animate-in fade-in slide-in-from-top-4 duration-300">
        
        {{-- HEADER PANEL --}}
        <div class="p-10 bg-slate-900 text-white flex items-center gap-6 relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-3xl"></div>
            
            <div class="p-4 bg-emerald-500 rounded-2xl text-white text-2xl shadow-lg shadow-emerald-500/30 animate-pulse">
                <i class="fab fa-whatsapp"></i>
            </div>
            <div>
                <h1 class="text-2xl font-black uppercase tracking-tighter italic">WhatsApp <span class="text-emerald-400">Broadcast.</span></h1>
                <p class="text-xs text-slate-400 font-medium mt-1 leading-relaxed">Kirim pesan massal, promo eksklusif, atau info darurat cuaca ke seluruh penjelajah Skyline Grounds sekaligus.</p>
            </div>
        </div>

        {{-- FORM UTAMA --}}
        <div class="p-10 space-y-8">
            
            {{-- Flash Alert System --}}
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-2xl text-sm font-bold flex items-center gap-2 shadow-sm">
                    <i class="fas fa-check-circle text-emerald-500"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-2xl text-sm font-bold flex items-center gap-2 shadow-sm">
                    <i class="fas fa-exclamation-circle text-rose-500"></i>
                    {{ session('error') }}
                </div>
            @endif

            {{-- INDIKATOR TOTAL TARGET KONTAK --}}
            <div class="p-6 bg-slate-50 border border-slate-100 rounded-[2rem] flex items-center justify-between shadow-inner">
                <div class="flex items-center gap-3">
                    <i class="fas fa-users text-slate-400 text-lg"></i>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Target Database</p>
                        <p class="text-xs font-bold text-slate-600 italic">Pelanggan dengan nomor WA aktif</p>
                    </div>
                </div>
                <span class="px-5 py-2 bg-slate-900 text-white text-xs font-black rounded-full tracking-wider shadow-sm">
                    {{ $targetCount }} Kontak Terdeteksi
                </span>
            </div>

            <form action="{{ route('admin.broadcast.send') }}" method="POST" id="broadcastForm" class="space-y-6">
                @csrf
                
                {{-- INPUT AREA TEKS --}}
                <div class="space-y-2">
                    <label for="message" class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-2">Isi Pesan Siaran (Broadcast)</label>
                    <textarea name="message" id="message" rows="8" 
                        class="w-full p-6 bg-slate-50/50 border-2 border-slate-200 focus:border-emerald-500 focus:bg-white focus:outline-none rounded-[2rem] transition-all text-sm text-slate-800 font-bold italic placeholder:text-slate-300 shadow-inner"
                        placeholder="Contoh: 👋 Halo Sahabat Alam!&#10;&#10;Dapatkan promo potongan harga 20% untuk pemesanan tenda slot 'Explore Slots' khusus weekend ini...&#10;&#10;Salam Lestari, Skyline Grounds! ⛰️" required>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-xs text-rose-500 font-bold ml-2"><i class="fas fa-info-circle mr-1"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- CHEATSHEET TRICK MENULIS PESAN WHATSAPP --}}
                <div class="p-6 bg-amber-50/70 border border-amber-100 rounded-[2rem] text-[11px] text-amber-800 font-bold leading-relaxed space-y-2 italic">
                    <p class="font-black uppercase tracking-wider text-amber-900 not-italic flex items-center gap-2">
                        <i class="fas fa-magic text-amber-500"></i> Tips Format Teks WhatsApp (Fonnte Driver):
                    </p>
                    <div class="grid grid-cols-2 gap-2 text-amber-900/80">
                        <div>• Gunakan <span class="font-black">*teks*</span> untuk teks <b>*Tebal*</b></div>
                        <div>• Gunakan <span class="font-black">_teks_</span> untuk teks <i>_Miring_</i></div>
                        <div>• Gunakan <span class="font-black">~teks~</span> untuk teks <span class="line-through">~Coret~</span></div>
                        <div>• Gunakan <span class="font-black">Enter/Return</span> untuk baris baru</div>
                    </div>
                </div>

                {{-- BUTTON TRIGGER --}}
                <button type="submit" id="btnSubmit" class="w-full py-5 bg-emerald-500 hover:bg-emerald-400 text-white rounded-2xl font-black text-xs uppercase tracking-[0.3em] shadow-xl shadow-emerald-500/20 transition-all italic active:scale-95 border-none cursor-pointer flex items-center justify-center gap-2">
                    <i class="fas fa-paper-plane"></i> Luncurkan Broadcast Massal
                </button>
            </form>

        </div>
    </div>
</div>

<script>
    // Proteksi UX: Mencegah klik ganda sambil memberikan konfirmasi & umpan balik Asinkron
    document.getElementById('broadcastForm').addEventListener('submit', function(e) {
        // FIX BARU: Tambahkan validasi persetujuan sebelum mengirim
        const target = "{{ $targetCount }}";
        const isConfirmed = confirm(`PERINGATAN!\n\nApakah Anda yakin ingin menyiarkan pesan ini ke ${target} pelanggan sekaligus?\nPastikan Anda sudah mengecek ejaan dan format pesannya!`);
        
        if (!isConfirmed) {
            e.preventDefault(); // Batalkan pengiriman jika Admin klik 'Cancel'
            return;
        }

        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        // Update teks loading agar selaras dengan arsitektur latar belakang (Queue/Job)
        btn.innerHTML = '<i class="fas fa-spinner animate-spin mr-1"></i> Mendelegasikan ke Sistem Antrean...';
        btn.classList.remove('bg-emerald-500', 'hover:bg-emerald-400');
        btn.classList.add('bg-slate-400', 'cursor-not-allowed');
    });
</script>
@endsection