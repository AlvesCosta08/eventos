<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arquivo muito grande — ADTC2 Eventos</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #eef2f7; color: #17243a; font: 16px/1.6 system-ui, sans-serif; }
        main { width: min(100%, 480px); padding: 32px; border-radius: 20px; background: #fff; box-shadow: 0 12px 40px #17243a18; }
        h1 { font-size: 1.65rem; line-height: 1.25; margin: 0 0 16px; }
        p { margin: 0 0 16px; }
        a { display: inline-block; background: #2454ce; color: white; border-radius: 10px; padding: 12px 20px; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <main>
        <h1>O envio excedeu o limite permitido</h1>
        <p>O servidor não conseguiu receber os arquivos enviados.</p>
        <p>Para vídeos de eventos, escolha um arquivo de até <strong>5 MB</strong>. Se o problema persistir, tente um arquivo ainda menor.</p>
        <p>Volte ao cadastro e confira os dados antes de tentar novamente.</p>
        <a href="{{ route('eventos.index') }}">Ir para eventos</a>
    </main>
</body>
</html>