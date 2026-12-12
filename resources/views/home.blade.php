<x-layouts.app title="ホーム">
    <main class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md space-y-6 rounded-xl bg-white p-8 text-center shadow-sm">

            <h1 class="text-2xl font-bold">
                {{ config('app.name') }}
            </h1>

            <p class="text-gray-600">
                ようこそ、{{ auth()->user()->name }} さん
            </p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="w-full rounded-lg bg-gray-900 px-4 py-3 font-bold text-white transition hover:bg-gray-700"
                >
                    ログアウト
                </button>
            </form>

        </div>
    </main>
</x-layouts.app>