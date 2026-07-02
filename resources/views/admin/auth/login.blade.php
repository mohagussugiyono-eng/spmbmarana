<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin SPMB</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-sky-50 text-slate-800">

    <section class="min-h-screen flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <div
                    class="mx-auto w-16 h-16 rounded-3xl bg-emerald-600 flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-emerald-600/20">
                    M
                </div>

                <h1 class="mt-5 text-3xl font-black text-slate-950">
                    Login Admin SPMB
                </h1>

                <p class="mt-2 text-sm text-slate-600">
                    Masuk untuk mengelola data pendaftaran murid baru.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-6 sm:p-8">
                <form action="{{ route('admin.login.proses') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-slate-700">
                            Email
                        </label>
                        <input type="email" name="email" value="{{ old('email', 'admin@spmb.com') }}" required
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="admin@spmb.com">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700">
                            Password
                        </label>
                        <input type="password" name="password" required
                            class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                            placeholder="Masukkan password">
                    </div>

                    <button type="submit"
                        class="w-full rounded-2xl bg-emerald-600 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700">
                        Masuk
                    </button>
                </form>
            </div>

            <div class="mt-5 text-center">
                <a href="{{ route('home') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-800">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

</body>

</html>
