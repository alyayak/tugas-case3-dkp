@extends('layouts.auth', ['title' => 'Daftar Akun'])

@section('content')
    <flux:card class="space-y-6">
        <div>
            <flux:heading size="lg">Buat Akun Baru</flux:heading>
            <flux:subheading>Password dienkripsi dengan <code>Hash::make()</code> sebelum disimpan.</flux:subheading>
        </div>

        <form
            method="POST"
            action="{{ route('register.store') }}"
            x-data="{
                showPassword: false,
                password: '',
                confirm: ''
            }"
            class="space-y-5"
        >
            @csrf

            <flux:field>
                <flux:label>Nama Lengkap</flux:label>
                <flux:input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama mahasiswa / admin"
                    required
                    autofocus
                />
                <flux:error name="name" />
            </flux:field>

            <flux:field>
                <flux:label>Email</flux:label>
                <flux:input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@kampus.ac.id"
                    required
                />
                <flux:error name="email" />
            </flux:field>

            <flux:field>
                <div class="flex items-center justify-between mb-1.5">
                    <flux:label>Password</flux:label>
                    <button
                        type="button"
                        x-on:click="showPassword = !showPassword"
                        class="text-xs font-medium text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200 cursor-pointer"
                        x-text="showPassword ? 'Sembunyikan' : 'Lihat Password'"
                    ></button>
                </div>
                <flux:input
                    x-bind:type="showPassword ? 'text' : 'password'"
                    name="password"
                    x-model="password"
                    placeholder="Minimal 6 karakter"
                    required
                />
                <flux:error name="password" />
            </flux:field>

            <flux:field>
                <flux:label>Konfirmasi Password</flux:label>
                <flux:input
                    x-bind:type="showPassword ? 'text' : 'password'"
                    name="password_confirmation"
                    x-model="confirm"
                    placeholder="Ulangi password"
                    required
                />
                <template x-if="confirm.length > 0">
                    <p
                        class="mt-1 text-xs font-medium"
                        x-bind:class="password === confirm ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'"
                        x-text="password === confirm ? 'Password cocok' : 'Password belum cocok'"
                    ></p>
                </template>
            </flux:field>

            <flux:button type="submit" variant="primary" class="w-full">
                Daftar &amp; Masuk
            </flux:button>
        </form>

        <flux:separator />

        <div class="text-center text-sm text-zinc-500 dark:text-zinc-400">
            Sudah punya akun?
            <flux:link href="{{ route('login') }}">Masuk di sini</flux:link>
        </div>
    </flux:card>
@endsection
