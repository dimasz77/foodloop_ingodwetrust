<!doctype html>
<html lang="id" class="scroll-smooth"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'FoodLoop') – FoodLoop</title>
<script>/* Terapkan preferensi aksesibilitas sebelum render agar tidak berkedip */(()=>{const d=document.documentElement;d.classList.add('js');try{const p=JSON.parse(localStorage.getItem('fl-a11y')||'{}');if(p.fs)d.dataset.fs=p.fs;['hc','ul'].forEach(k=>p[k]&&d.classList.add(k));if(Object.prototype.hasOwnProperty.call(p,'rm')){d.classList.toggle('rm',!!p.rm);d.classList.toggle('motion-ok',!p.rm)}else if(matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('rm')}}catch(e){}})()</script>
<meta name="description" content="@yield('meta_description', 'FoodLoop menghubungkan pemberi surplus makanan dengan penerima dan mitra pengolah organik terdekat. Kontribusi nyata untuk SDG 2 Zero Hunger dan SDG 12.')">
<meta name="theme-color" content="#0c1f19">
<meta property="og:title" content="@yield('title', 'FoodLoop') – FoodLoop"><meta property="og:description" content="Selamatkan makanan, tutup siklusnya, nol ke TPA."><meta property="og:type" content="website">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
@fonts('jakarta')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')</head>
<body class="bg-cream font-sans text-slate-800 antialiased">
@php
  $u = auth()->user();
  $isProvider = $u?->role === 'provider';
  $nav = ['home' => ['Beranda', '🏠'], 'map' => ['Peta', '📍'], 'report.create' => ['Lapor', '➕'], 'impact' => ['Dampak', '🌍'], 'about' => ['Tentang', 'ℹ️']];
@endphp
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-2 focus:top-2 focus:z-50 focus:bg-white focus:p-2">Lewati ke konten</a>
<header class="sticky top-0 z-[1000] bg-[#0c1f19] text-white transition-shadow duration-300" :class="s&&'shadow-xl shadow-black/20'" x-data="{o:false,m:false,s:false}" @scroll.window="s=window.scrollY>10" @keydown.escape="o=false;m=false">
 <div class="relative mx-auto flex h-[4.5rem] max-w-6xl items-center justify-between px-4">
  <a href="{{ route('home') }}" class="transition hover:opacity-80" aria-label="FoodLoop – Beranda">@include('_logo', ['light' => true, 'size' => 34])</a>
  <nav class="hidden h-full items-stretch gap-7 text-[0.8125rem] font-extrabold uppercase tracking-wide md:flex" aria-label="Navigasi utama">
   @foreach($nav as $r => [$l, $i])
    @if($r != 'report.create' || !$u || $isProvider)
     <a href="{{ route($r) }}" @if(request()->routeIs($r)) aria-current="page" @endif class="relative flex items-center transition {{ request()->routeIs($r) ? 'text-lime-300' : 'text-white/90 hover:text-lime-300' }}">{{ $l }}<span class="absolute inset-x-0 bottom-0 h-[3px] rounded-t bg-lime-300 transition-transform duration-300 {{ request()->routeIs($r) ? 'scale-x-100' : 'scale-x-0' }}"></span></a>
    @endif
   @endforeach
  </nav>
  <div class="flex items-center gap-2 text-xs">
   {{-- Ikon akun: foto profil bila sudah masuk, ikon orang bila belum --}}
   <button @click="o=!o" :aria-expanded="o" aria-haspopup="menu" aria-label="{{ $u ? 'Menu akun '.$u->name : 'Masuk atau daftar' }}" title="{{ $u ? 'Akun saya' : 'Masuk / Daftar' }}" class="grid h-10 w-10 place-items-center overflow-hidden rounded-full ring-2 transition {{ $u ? 'ring-lime-300/70 hover:ring-lime-300' : 'ring-white/40 text-white hover:text-lime-300 hover:ring-lime-300' }}" :class="o&&'ring-lime-300'">
    @if($u?->avatarUrl())<img src="{{ $u->avatarUrl() }}" alt="" class="h-full w-full object-cover">
    @elseif($u)<span class="grid h-full w-full place-items-center bg-lime-300 text-sm font-extrabold text-[#0c1f19]">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
    @else<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><circle cx="12" cy="10" r="3.2"/><path d="M6.2 18.4a6.5 6.5 0 0 1 11.6 0"/></svg>@endif
   </button>
   <button class="grid h-9 w-9 place-items-center rounded-lg text-lg hover:bg-white/10 md:hidden" @click="m=!m" :aria-expanded="m" aria-label="Buka menu navigasi"><span x-text="m?'✕':'☰'">☰</span></button>
  </div>
  <div x-show="o" x-cloak x-transition.origin.top.right @click.outside="o=false" role="menu" class="absolute right-4 top-full mt-2 w-64 rounded-xl bg-white p-2 text-xs text-slate-800 shadow-xl ring-1 ring-black/5">
  @guest
   <div class="px-3 pb-2 pt-1"><b class="text-sm">Selamat datang</b><p class="text-[0.75rem] text-slate-500">Masuk untuk melapor, mengklaim, dan melihat dampak Anda.</p></div>
   <a role="menuitem" class="btn btn-g mt-1 w-full" href="{{ route('login') }}">Masuk</a>
   <a role="menuitem" class="btn btn-w mt-2 w-full" href="{{ route('register') }}">Daftar Akun Baru</a>
  @else
   <a role="menuitem" href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg border-b px-3 pb-3 pt-1 hover:bg-slate-50">
    <span class="grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-full bg-lime-300 font-extrabold text-[#0c1f19]">@if($u->avatarUrl())<img src="{{ $u->avatarUrl() }}" alt="" class="h-full w-full object-cover">@else{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}@endif</span>
    <span class="min-w-0"><b class="block truncate">{{ $u->name }}</b><span class="chip mt-0.5 bg-green-100 text-green-800">{{ $u->roleLabel() }}</span></span></a>
   <a role="menuitem" class="mt-1 block rounded-lg px-3 py-2 font-bold hover:bg-slate-50" href="{{ route('profile.edit') }}">Profil Saya</a>
   @if($isProvider)
    <a class="block rounded-lg px-3 py-2 hover:bg-slate-50" href="{{ route('report.create') }}">Buat Laporan</a><a class="block rounded-lg px-3 py-2 hover:bg-slate-50" href="{{ route('status') }}">Status Laporan</a><a class="block rounded-lg px-3 py-2 hover:bg-slate-50" href="{{ route('history') }}">Riwayat &amp; Lencana</a>
   @else
    <a class="block rounded-lg px-3 py-2 hover:bg-slate-50" href="{{ route('map') }}">Cari &amp; Klaim Makanan</a><a class="block rounded-lg px-3 py-2 hover:bg-slate-50" href="{{ route('status') }}">Klaim Saya</a><a class="block rounded-lg px-3 py-2 hover:bg-slate-50" href="{{ route('history') }}">Riwayat &amp; Lencana</a>
   @endif
   <form method="POST" action="{{ route('logout') }}">@csrf<button role="menuitem" class="block w-full rounded-lg px-3 py-2 text-left text-red-600 hover:bg-red-50">Keluar</button></form>
  @endguest
  </div>
 </div>
 <nav x-show="m" x-cloak x-transition @click.outside="m=false" class="border-t border-white/10 px-4 pb-4 pt-2 text-sm font-extrabold uppercase tracking-wide md:hidden" aria-label="Navigasi seluler">
  @foreach($nav as $r => [$l, $i])
   @if($r != 'report.create' || !$u || $isProvider)
    <a href="{{ route($r) }}" class="block border-l-[3px] px-3 py-3 {{ request()->routeIs($r) ? 'border-lime-300 text-lime-300' : 'border-transparent text-white/90' }}">{{ $l }}</a>
   @endif
  @endforeach
  @guest<a href="{{ route('login') }}" class="block border-l-[3px] border-transparent px-3 py-3 text-white/90">Masuk</a>@else<a href="{{ route('profile.edit') }}" class="block border-l-[3px] px-3 py-3 {{ request()->routeIs('profile.*') ? 'border-lime-300 text-lime-300' : 'border-transparent text-white/90' }}">Profil Saya</a>@endguest
 </nav>
</header>

@if(session('ok'))
<div x-data="{v:true}" x-init="setTimeout(()=>v=false,5500)" x-show="v" x-transition.opacity.duration.400ms role="status" class="fixed bottom-5 left-1/2 z-[2000] w-[calc(100%-2rem)] max-w-md -translate-x-1/2">
 <div class="flex animate-pop items-start gap-3 rounded-2xl bg-teal2 p-4 text-sm text-white shadow-2xl"><span class="text-lg">✅</span><p class="flex-1 font-semibold">{{ session('ok') }}</p><button @click="v=false" class="text-white/70 hover:text-white" aria-label="Tutup notifikasi">✕</button></div>
 <div class="mx-4 h-1 origin-left rounded-b bg-lime-300" style="animation:shrink 5.5s linear forwards"></div>
</div>
<style>@keyframes shrink{from{transform:scaleX(1)}to{transform:scaleX(0)}}</style>
@endif

<main id="main">
 @if($errors->any())<div class="mx-auto max-w-6xl px-4 pt-4"><div role="alert" class="animate-pop rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-900"><b>Ada yang perlu diperbaiki:</b><ul class="mt-1 list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>@endif
 @yield('content')
</main>

<footer class="relative overflow-hidden border-t border-white/10 bg-[#0c1f19] px-4 py-14 text-white">
 <x-contour class="absolute inset-0 h-full w-full opacity-[.06]" />
 <div class="relative mx-auto max-w-6xl">
  <div class="text-center" data-reveal><div class="flex justify-center">@include('_logo', ['light' => true, 'size' => 40])</div><h2 class="mt-3 text-2xl font-extrabold">Siap Menyelamatkan Makanan?</h2><p class="mx-auto mt-2 max-w-md text-xs text-white/80">Jadilah bagian dari jaringan FoodLoop dan pastikan setiap makanan menemukan tujuannya, bukan berakhir di TPA.</p>
   <div class="mt-5 flex flex-wrap justify-center gap-3">
    @if($isProvider)<a class="btn btn-lime" href="{{ route('report.create') }}">Laporkan Surplus</a><a class="btn btn-w" href="{{ route('history') }}">Lencana Saya</a>
    @elseif($u)<a class="btn btn-lime" href="{{ route('map') }}">{{ $u->role === 'processor' ? 'Cari Sisa Organik' : 'Cari Makanan Terdekat' }}</a><a class="btn btn-w" href="{{ route('history') }}">Lencana Saya</a>
    @else<a class="btn btn-lime" href="{{ route('register', ['role' => 'provider']) }}">Daftar sebagai Pemberi</a><a class="btn btn-w" href="{{ route('register', ['role' => 'recipient']) }}">Daftar sebagai Penerima</a>@endif
    <button type="button" data-install hidden class="btn bg-transparent ring-2 ring-white/60 hover:bg-white hover:!text-[#0c1f19]"><svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v8M4.5 6.5L8 10l3.5-3.5M3 13h10"/></svg>Pasang Aplikasi</button>
   </div></div>
  <div class="mt-12 grid gap-6 border-t border-white/15 pt-8 text-xs sm:grid-cols-3">
   <div><b>Hubungi Kami</b><p class="mt-2 text-white/80">Institut Teknologi Del<br>Laguboti, Sumatera Utara, Indonesia<br>Telepon: +62 8129 3859<br>Email: foodloop@example.id</p></div>
   <div><b>Jelajahi</b><p class="mt-2 flex flex-col gap-1 text-white/80"><a class="inline-flex min-h-6 items-center hover:text-white" href="{{ route('map') }}">Peta Penyelamatan</a><a class="inline-flex min-h-6 items-center hover:text-white" href="{{ route('impact') }}">Dampak Komunitas</a><a class="inline-flex min-h-6 items-center hover:text-white" href="{{ route('about') }}">Tentang &amp; SDGs</a><a class="inline-flex min-h-6 items-center hover:text-white" href="{{ route('about') }}#uji">Panduan Uji Coba</a><a class="inline-flex min-h-6 items-center hover:text-white" href="{{ route('about') }}#faq">FAQ</a></p></div>
   <div><b>Ikuti Kami</b><p class="mt-2 space-y-1 text-white/80">Facebook<br>Youtube<br>Instagram</p></div>
  </div>
  <p class="mt-8 text-center text-[0.6875rem] text-white/50">© {{ date('Y') }} FoodLoop · Angka dampak adalah estimasi.</p>
 </div>
</footer>

<button x-data="{v:false}" @scroll.window="v=window.scrollY>600" x-show="v" x-cloak x-transition @click="window.scrollTo({top:0,behavior:'smooth'})" class="fixed bottom-5 right-5 z-[1500] grid h-11 w-11 place-items-center rounded-full bg-moss text-white shadow-lg transition hover:-translate-y-1" aria-label="Kembali ke atas">↑</button>

{{-- Panel aksesibilitas: ukuran teks, kontras tinggi, garis bawah tautan, kurangi animasi --}}
<div x-data="a11y()" @keydown.escape="open=false" class="fixed bottom-5 left-5 z-[1500]">
 <button type="button" @click="open=!open" :aria-expanded="open" aria-controls="a11y-panel" class="grid h-12 w-12 place-items-center rounded-full bg-[#0c1f19] text-lime-300 shadow-lg ring-2 ring-lime-300/60 transition hover:-translate-y-1" aria-label="Pengaturan aksesibilitas" title="Aksesibilitas">
  <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="4.5" r="1.8"/><path d="M4.5 8.5l7.5 1.5 7.5-1.5M12 10v4.5M12 14.5L8.5 21M12 14.5l3.5 6.5"/></svg>
 </button>
 <div id="a11y-panel" x-show="open" x-cloak x-transition.origin.bottom.left @click.outside="open=false" role="dialog" aria-label="Pengaturan aksesibilitas" class="absolute bottom-16 left-0 w-72 rounded-2xl bg-white p-4 text-sm text-slate-800 shadow-2xl ring-1 ring-black/10">
  <p class="text-xs font-extrabold uppercase tracking-wider text-moss">Aksesibilitas</p>
  <fieldset class="mt-3"><legend class="text-xs font-bold">Ukuran teks</legend>
   <div class="mt-2 grid grid-cols-3 gap-1 rounded-lg bg-slate-100 p-1">
    @foreach(['' => 'A', '1' => 'A+', '2' => 'A++'] as $v => $l)<button type="button" @click="set('fs','{{ $v }}')" :aria-pressed="p.fs==='{{ $v }}'" class="rounded-md py-1.5 font-extrabold transition" :class="p.fs==='{{ $v }}'?'bg-white shadow text-[#0c1f19]':'text-slate-500'" style="font-size:{{ 13 + strlen($l) * 2 }}px">{{ $l }}</button>@endforeach
   </div></fieldset>
  @foreach(['hc' => ['Kontras tinggi', 'Teks lebih gelap & tegas'], 'ul' => ['Garis bawahi tautan', 'Tautan mudah dikenali'], 'rm' => ['Kurangi animasi', 'Matikan gerakan & transisi']] as $k => [$l, $d])
   <label class="mt-3 flex cursor-pointer items-center justify-between gap-3"><span><b class="block text-xs">{{ $l }}</b><span class="text-[0.6875rem] text-slate-500">{{ $d }}</span></span>
    <input type="checkbox" class="peer sr-only" :checked="p.{{ $k }}" @change="set('{{ $k }}',$event.target.checked)"><span class="h-6 w-11 shrink-0 rounded-full bg-slate-300 p-0.5 transition peer-checked:bg-moss peer-focus-visible:ring-2 peer-focus-visible:ring-lime-400 [&>i]:peer-checked:translate-x-5"><i class="block h-5 w-5 rounded-full bg-white shadow transition"></i></span></label>
  @endforeach
  <button type="button" @click="reset()" class="mt-4 w-full rounded-lg py-2 text-xs font-bold text-slate-500 hover:bg-slate-50">Kembalikan ke awal</button>
 </div>
</div>

<script>
/* Animasi muncul saat di-scroll & angka berjalan (count-up) */
(()=>{
 const fmt=(v,d)=>v.toLocaleString('id-ID',{minimumFractionDigits:d,maximumFractionDigits:d});
 const count=el=>{const to=parseFloat(el.dataset.count)||0,d=+(el.dataset.decimals||0),t0=performance.now(),dur=1400;
  const step=t=>{const p=Math.min(1,(t-t0)/dur),e=1-Math.pow(1-p,3);el.textContent=fmt(to*e,d);p<1&&requestAnimationFrame(step)};requestAnimationFrame(step)};
 const io=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;e.target.classList.add('in');e.target.querySelectorAll('[data-count]').forEach(count);e.target.dataset.count!==undefined&&count(e.target);io.unobserve(e.target)}),{threshold:.15});
 const init=()=>document.querySelectorAll('[data-reveal],[data-count]:not([data-reveal] [data-count])').forEach(el=>io.observe(el));
 document.readyState==='loading'?document.addEventListener('DOMContentLoaded',init):init();
 /* Hitung mundur umum: elemen dengan data-exp */
 window.hms=ms=>{let s=Math.max(0,ms)/1000|0;return [s/3600|0,s%3600/60|0,s%60].map(v=>String(v).padStart(2,'0')).join(':')};
 setInterval(()=>document.querySelectorAll('[data-exp]').forEach(n=>{const ms=new Date(n.dataset.exp)-Date.now();n.textContent=ms>0?hms(ms):'Habis'}),1000);
})();
/* Preferensi aksesibilitas (tersimpan di perangkat pengguna) */
function a11y() {
 const defaults = {fs:'',hc:false,ul:false,rm:matchMedia('(prefers-reduced-motion: reduce)').matches};
 const load = () => {
  try { return Object.assign({}, defaults, JSON.parse(localStorage.getItem('fl-a11y') || '{}')); }
  catch(e) { return defaults; }
 };

 return {open:false,p:load(),
  apply() {
   const d = document.documentElement;
   this.p.fs ? d.dataset.fs = this.p.fs : delete d.dataset.fs;
   ['hc','ul'].forEach(k => d.classList.toggle(k, !!this.p[k]));
   d.classList.toggle('rm', !!this.p.rm);
   if (this.p.rm) {
    d.classList.remove('motion-ok');
    document.querySelectorAll('video').forEach(v => v.pause());
   }
   try { localStorage.setItem('fl-a11y', JSON.stringify(this.p)); } catch(e) {}
  },
  set(k,v) {
   this.p[k] = v;
   if (k === 'rm') document.documentElement.classList.toggle('motion-ok', !v);
   this.apply();
  },
  reset() {
   this.p = {...defaults};
   document.documentElement.classList.remove('motion-ok');
   this.apply();
  }};
}
/* PWA: service worker + tombol pasang aplikasi */
if('serviceWorker' in navigator)window.addEventListener('load',()=>navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(()=>{}));
let installEvt=null;
window.addEventListener('beforeinstallprompt',e=>{e.preventDefault();installEvt=e;document.querySelectorAll('[data-install]').forEach(b=>b.hidden=false)});
document.addEventListener('click',async e=>{const b=e.target.closest('[data-install]');if(!b||!installEvt)return;installEvt.prompt();await installEvt.userChoice;installEvt=null;document.querySelectorAll('[data-install]').forEach(x=>x.hidden=true)});
</script>
@stack('scripts')
</body></html>
