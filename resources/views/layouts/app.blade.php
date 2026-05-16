<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        ITBB Smart Learning AI
    </title>

    <!-- GOOGLE FONT -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- FONT AWESOME -->

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        rel="stylesheet"
    />

    <!-- VITE -->

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- CUSTOM STYLE -->

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background:#f4f7fb;
            overflow-x:hidden;
        }

        .glass-card{
            background:rgba(255,255,255,0.7);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,0.2);
            box-shadow:0 8px 32px rgba(0,0,0,0.08);
            border-radius:24px;
        }

        .gradient-bg{
            background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e3a8a 50%,
                #2563eb 100%
            );
        }

        .ai-button{
            background:linear-gradient(
                135deg,
                #2563eb,
                #38bdf8
            );

            color:white;

            border:none;

            border-radius:14px;

            padding:12px 24px;

            font-weight:600;

            transition:0.3s;
        }

        .ai-button:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 20px rgba(37,99,235,0.3);
        }

    </style>

</head>

<body class="antialiased">

    <div class="min-h-screen">

        @include('layouts.navigation')

        <!-- HEADER -->

        @isset($header)

            <header class="py-6 px-6">

                <div class="max-w-7xl mx-auto glass-card p-6">

                    {{ $header }}

                </div>

            </header>

        @endisset

        <!-- CONTENT -->

        <main>

            {{ $slot }}

        </main>

    </div>

</body>

</html>