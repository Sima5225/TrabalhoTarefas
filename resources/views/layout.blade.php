<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestão de Tarefas</title>
    <style>
        :root{
            --bg:#f5f7fb;
            --card:#ffffff;
            --muted:#6b7280;
            --accent:#2563eb;
            --success:#16a34a;
            --danger:#dc2626;
            --radius:8px;
            --max-width:1100px;
            --gap:16px;
        }
        *{box-sizing:border-box}
        body{font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:0;background:var(--bg);color:#0f172a}
        header{background:linear-gradient(90deg,#0ea5e9 0%,#2563eb 100%);color:white;padding:20px 0}
        .container{max-width:var(--max-width);margin:24px auto;padding:0 16px}
        header .container{display:flex;align-items:center;justify-content:space-between;gap:12px}
        header h1{margin:0;font-size:20px}
        nav a{color:rgba(255,255,255,0.95);text-decoration:none;margin-right:12px;font-weight:600}
        nav a:hover{text-decoration:underline}
        main{margin-top:18px}
        .card{background:var(--card);border-radius:var(--radius);box-shadow:0 6px 18px rgba(15,23,42,0.06);padding:18px}
        table{width:100%;border-collapse:collapse;background:transparent}
        th,td{padding:12px 14px;text-align:left;border-bottom:1px solid #eef2f7}
        thead th{background:transparent;color:var(--muted);font-size:13px}
        a{color:var(--accent)}
        .actions form.inline{display:inline;margin-left:6px}
        button, .btn{background:var(--accent);color:#fff;border:0;padding:8px 12px;border-radius:6px;cursor:pointer}
        button.secondary, .btn.secondary{background:#f3f4f6;color:#111;border:1px solid #e5e7eb}
        button.danger{background:var(--danger)}
        form.inline button{margin-left:8px}
        form[method="get"] input[type="text"], select, textarea, input[type="text"], input[type="search"]{padding:8px;border-radius:6px;border:1px solid #e6eef6;margin-right:8px}
        .toolbar{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:12px}
        .muted{color:var(--muted);font-size:14px}
        .flash{padding:10px;border-radius:6px;margin-bottom:12px}
        .flash.success{background:#ecfdf5;color:var(--success);border:1px solid rgba(22,163,74,0.12)}
        .flash.error{background:#fff5f5;color:var(--danger);border:1px solid rgba(220,38,38,0.08)}
        @media (max-width:700px){
            th,td{padding:10px}
            header .container{flex-direction:column;align-items:flex-start}
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div style="display:flex;align-items:center;gap:12px">
                <h1>Gestão de Tarefas</h1>
            </div>
            <nav>
                <a href="{{ route('tarefas.index') }}">Tarefas</a>
                <a href="{{ route('categorias.index') }}">Categorias</a>
            </nav>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="flash success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="flash error">
                <ul style="margin:0;padding-left:18px">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <main class="card">
            @yield('content')
        </main>
    </div>
</body>
</html>
