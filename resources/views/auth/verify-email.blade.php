@extends('layout')
@section('title', 'Verifikasi Email')
@section('content')
<x-account-shell title="Verifikasi Email" subtitle="Satu langkah lagi sebelum Anda dapat melaporkan surplus atau mengklaim makanan.">
 <div class="mx-auto max-w-lg card text-center">
  <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-moss/10 text-3xl">✉️</div>
  <h2 class="mt-4 text-lg font-extrabold text-slate-900">Periksa kotak masuk Anda</h2>
  <p class="mt-2 text-sm text-slate-600">Kami telah mengirim tautan verifikasi ke <b>{{ auth()->user()->email }}</b>. Klik tautan tersebut untuk mengaktifkan akun <b>{{ auth()->user()->roleLabel() }}</b> Anda.</p>
  <form method="POST" action="{{ route('verification.send') }}" class="mt-6" x-data="{busy:false}" @submit="busy=true">
   @csrf
   <button class="btn btn-g w-full py-3 text-sm normal-case tracking-normal" :disabled="busy" x-text="busy ? 'Mengirim…' : 'Kirim Ulang Email Verifikasi'">Kirim Ulang Email Verifikasi</button>
  </form>
  <form method="POST" action="{{ route('logout') }}" class="mt-4">
   @csrf
   <button class="text-xs font-bold text-slate-500 hover:text-red-600 hover:underline">Keluar atau ganti akun</button>
  </form>
 </div>
</x-account-shell>
@endsection
