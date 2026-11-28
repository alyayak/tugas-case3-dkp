@extends('layouts.auth', ['title' => 'Masuk'])

@section('content')
    <flux:card class="space-y-6">
        <div>
            <flux:heading size="lg">Masuk ke Akun</flux:heading>
            <flux:subheading>Sistem Login mandiri menggunakan Hash &amp; Auth Laravel.</flux:subheading>
        </div>

        <form
            method="POST"
            action="{{ route('login.store') }}"
            x-data="{
                showPassword: false,
                email: @js(old('email', '')),
                password: '',
                fillDemo() {
                    this.email = 'admin@inventarisku.test';
                    this.password = 'password';
                }
            }"
            class="space-y-5"
        >
            @csrf

            <flux:field>
                <flux:label>Email</flux:label>
                <flux:input
                    type="email"
                    name="email"
                    x-model="email"
                    placeholder="admin@inventarisku.test"
                    required
                    autofocus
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
                    placeholder="Masukkan password"
                    required
                />
                <flux:error name="password" />
            </flux:field>

            <div class="flex items-center justify-between">
                <flux:checkbox name="remember" label="Ingat saya" />
                <button
                    type="button"
                    x-on:click="fillDemo()"
                    class="text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 cursor-pointer"
                >
                    Isi Akun Demo
                </button>
            </div>

            <flux:button type="submit" variant="primary" class="w-full">
                Masuk
            </flux:button>
        </form>

        <flux:separator />

        <div class="text-center text-sm text-zinc-500 dark:text-zinc-400">
            Belum punya akun?
            <flux:link href="{{ route('register') }}">Daftar sekarang</flux:link>
        </div>
    </flux:card>
@endsection
