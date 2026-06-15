<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Gestão de Tarefas</title>
</head>
<body class="min-h-screen bg-base-200 text-base-content">
    <div class="navbar bg-primary text-primary-content shadow-lg">
        <div class="container mx-auto flex flex-wrap items-center justify-between px-4 py-4">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center">
                <div class="text-2xl font-bold">Gestão de Tarefas</div>
                <div class="text-sm opacity-80">Organize tarefas e categorias com clareza</div>
            </div>
            <div class="flex flex-wrap gap-2">
                <a class="btn btn-ghost btn-sm text-white" href="{{ route('tarefas.index') }}">Tarefas</a>
                <a class="btn btn-ghost btn-sm text-white" href="{{ route('categorias.index') }}">Categorias</a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="alert alert-success shadow-lg mb-4">
                <div>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error shadow-lg mb-4">
                <div>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-error shadow-lg mb-4">
                <div>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <main class="card bg-base-100 shadow-xl">
            <div class="card-body">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
