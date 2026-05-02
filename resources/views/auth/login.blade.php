@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="grid min-h-[calc(100vh-3rem)] place-items-center py-10">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-5 grid h-16 w-16 place-items-center rounded-md bg-gradient-to-br from-gold to-[#ffe08a] text-2xl font-black text-[#111827]">PX</div>
            <h1 class="font-serif text-5xl text-ink">Payroll Access</h1>
            <p class="mt-3 text-sm text-muted">Sign in with your account and selected role.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="rounded-md border border-line bg-panel p-6 shadow-2xl shadow-black/20">
            @csrf
            <div class="space-y-5">
                <div>
                    <label for="role" class="mb-2 block text-sm font-semibold text-ink">Role</label>
                    <select id="role" name="role" class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none transition focus:border-gold focus:ring-2 focus:ring-gold/30">
                        @foreach (['admin' => 'Admin', 'finance' => 'Finance', 'employee' => 'Employee'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('role') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-ink">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none transition placeholder:text-muted focus:border-gold focus:ring-2 focus:ring-gold/30" placeholder="admin@payroll.com">
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-ink">Password</label>
                    <input id="password" name="password" type="password" required class="w-full rounded-md border border-line bg-shell px-3 py-3 text-ink outline-none transition placeholder:text-muted focus:border-gold focus:ring-2 focus:ring-gold/30" placeholder="password">
                </div>
                <label class="flex items-center gap-3 text-sm text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line bg-shell text-gold focus:ring-gold">
                    Remember this browser
                </label>
                <button class="flex w-full items-center justify-center gap-2 rounded-md bg-gradient-to-r from-gold to-[#ffd56b] px-4 py-3 font-bold text-[#111827] shadow-lg shadow-gold/10 transition hover:-translate-y-0.5">
                    <i data-lucide="log-in" class="h-5 w-5"></i>
                    Sign in
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
