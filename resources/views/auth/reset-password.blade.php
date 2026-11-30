@extends('layout')
@section('title', 'Atur Ulang Kata Sandi')
@section('content')
<x-account-shell title="Atur Ulang Kata Sandi" subtitle="Buat kata sandi baru yang kuat untuk akun FoodLoop Anda.">
 <form method="POST" action="{{ route('password.update') }}" class="mx-auto max-w-md card" x-data="{busy:false,show:false}" @submit="busy=true">
  @csrf
  <input type="hidden" name="token" value="{{ $token }}">
  <div>
   <label class="lbl text-base" for="em">Email</label>
   <input id="em" name="email" type="email" required class="inp rounded-xl py-3" value="{{ old('email', $email) }}" autocomplete="email" @error('email') aria-invalid="true" @enderror>
   @error('email')<p class="err">⚠ {{ $message }}</p>@enderror
  </div>
  <div class="mt-4">
   <label class="lbl text-base" for="pw">Kata sandi baru</label>
   <div class="relative">
    <input id="pw" name="password" :type="show?'text':'password'" required minlength="6" class="inp rounded-xl py-3 pr-20" autocomplete="new-password" placeholder="Minimal 6 karakter">
    <button type="button" class="absolute inset-y-0 right-3 text-xs font-bold text-slate-500 hover:text-moss" @click="show=!show" x-text="show?'Sembunyikan':'Lihat'">Lihat</button>
   </div>
   @error('password')<p class="err">⚠ {{ $message }}</p>@enderror
  </div>
  <div class="mt-4">
   <label class="lbl text-base" for="pc">Ulangi kata sandi baru</label>
   <input id="pc" name="password_confirmation" :type="show?'text':'password'" required class="inp rounded-xl py-3" autocomplete="new-password" placeholder="Ketik ulang kata sandi">
  </div>
  <button class="btn btn-g mt-6 w-full py-3.5 text-sm normal-case tracking-normal" :disabled="busy" x-text="busy ? 'Menyimpan…' : 'Simpan Kata Sandi Baru'">Simpan Kata Sandi Baru</button>
 </form>
</x-account-shell>
@endsection
