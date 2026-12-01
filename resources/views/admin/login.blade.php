<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin | {{ $setting->school_name }}</title>
    <script src="https://cdn.tailwindcss.com/3.4.17?plugins=forms"></script>
</head>
<body class="grid min-h-screen place-items-center bg-gradient-to-br from-blue-900 to-slate-900 p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-xl">
        <div class="text-center">
            @if($setting->logo_url)<img src="{{ $setting->logo_url }}" alt="Logo" class="mx-auto h-16 w-16 object-contain">@endif
            <h1 class="mt-3 text-xl font-bold text-slate-900">Login Admin</h1>
            <p class="text-sm text-slate-500">{{ $setting->school_name }}</p>
        </div>

        @if($errors->any())
            <div class="mt-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>
            <div>
                <label class="text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-700"> Ingat saya
            </label>
            <button class="w-full rounded-lg bg-blue-700 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Masuk</button>
        </form>
        <a href="{{ route('home') }}" class="mt-4 block text-center text-sm text-slate-500 hover:text-blue-700">&larr; Kembali ke website</a>
    </div>
</body>
</html>
