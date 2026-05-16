<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Study Helper</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <div class="w-64 bg-indigo-800 text-white flex flex-col">

        <div class="p-6 text-2xl font-bold border-b border-indigo-600">
            🤖 AI Study
        </div>

        <nav class="flex-1 p-4 space-y-3">

            <a href="{{ route('dashboard') }}" 
               class="block p-3 rounded-lg hover:bg-indigo-600 transition">
                🏠 Dashboard
            </a>

            <a href="{{ route('chat') }}" 
               class="block p-3 rounded-lg hover:bg-indigo-600 transition">
                💬 Chat AI
            </a>

            <a href="#" 
               class="block p-3 rounded-lg hover:bg-indigo-600 transition">
                📚 Upload Materi
            </a>

            <a href="#" 
               class="block p-3 rounded-lg hover:bg-indigo-600 transition">
                📝 Generate Quiz
            </a>

        </nav>

        <div class="p-4 border-t border-indigo-600">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 p-2 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>

    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 p-10">

        <h1 class="text-3xl font-bold mb-6">
            👋 Asisten Belajar Pintar Modern
        </h1>

        <!-- STATISTICS -->
        <div class="grid grid-cols-3 gap-6 mb-10">

            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-gray-500">Total Chat</h2>
                <p class="text-2xl font-bold">120</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-gray-500">Materi Upload</h2>
                <p class="text-2xl font-bold">35</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-gray-500">Quiz Dibuat</h2>
                <p class="text-2xl font-bold">50</p>
            </div>

        </div>

        <!-- AI CHARACTER SECTION -->
        <div class="bg-white rounded-xl shadow p-8 flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold mb-3">
                    Belajar Jadi Lebih Mudah Dengan AI
                </h2>
                <p class="text-gray-600 mb-5">
                    Gunakan Chat AI, upload materi, dan buat quiz otomatis untuk membantu proses belajar kamu.
                </p>

                <a href="{{ route('chat') }}"
                   class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                    Mulai Sekarang
                </a>
            </div>

            <div class="flex space-x-4">
                <img src="{{ asset('images/boy.png') }}" class="w-40">
                <img src="{{ asset('images/girl.png') }}" class="w-40">
            </div>

        </div>

    </div>

</div>

</body>
</html>