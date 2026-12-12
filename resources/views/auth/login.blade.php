<x-layouts.guest title="ログイン">
    <div class="rounded-xl bg-white p-8 shadow-sm">

        {{-- アプリケーション名 --}}
        <h1 class="mb-8 text-center text-2xl font-bold">
            {{ config('app.name') }}
        </h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            {{-- メールアドレス --}}
            <div>
                <label for="email" class="mb-1 block text-sm font-medium">
                    メールアドレス
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                    class="w-full rounded-lg border border-gray-300 px-3 py-2"
                >

                @error('email')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- パスワード --}}
            <div>
                <label for="password" class="mb-1 block text-sm font-medium">
                    パスワード
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2"
                >

                @error('password')
                    <p class="mt-1 text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- ログイン状態の保持 --}}
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1">
                ログイン状態を保持する
            </label>

            {{-- ログインボタン --}}
            <button
                type="submit"
                class="w-full rounded-lg bg-gray-900 px-4 py-3 font-bold text-white transition hover:bg-gray-700"
            >
                ログイン
            </button>
        </form>
    </div>
</x-layouts.guest>