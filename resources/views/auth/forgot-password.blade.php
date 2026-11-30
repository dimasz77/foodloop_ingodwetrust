@extends('layout')
@section('title', 'Lupa Kata Sandi')
@section('content')
<x-account-shell title="Lupa Kata Sandi" subtitle="Masukkan email terdaftar Anda untuk menerima tautan pengaturan ulang kata sandi.">
 <form method="POST" action="{{ route('password.email') }}" class="mx-auto max-w-md card" x-data="{busy:false}" @submit="busy=true">
  @csrf
  <label class="lbl text-base" for="em">Email</label>
  <input id="em" name="email" type="email" required autofocus class="inp rounded-xl py-3" value="{{ old('email') }}" placeholder="Masukkan email Anda" autocomplete="email" @error('email') aria-invalid="true" @enderror>
  @error('email')<p class="err">⚠ {{ $message }}</p>@enderror
  <button class="btn btn-g mt-5 w-full py-3.5 text-sm normal-case tracking-normal" :disabled="busy" x-text="busy ? 'Mengirim…' : 'Kirim Tautan Reset'">Kirim Tautan Reset</button>
  <p class="mt-4 text-center text-sm text-slate-600"><a class="font-bold text-moss underline underline-offset-2" href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
 </form>
</x-account-shell>
@endsection
