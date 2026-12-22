<!DOCTYPE html>
<html lang="pt-BR" data-theme="dracula">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lockbox</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex flex-col bg-base-200">

    <header class="navbar bg-base-100 px-4">
        <a href="/" class="flex-1 text-xl font-bold">LockBox</a>

        <?php if (auth()): ?>
            <span class="mr-4">Oi, <?= e(auth()->nome) ?></span>

            <form method="POST" action="/logout">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-ghost btn-sm">Sair</button>
            </form>
        <?php else: ?>
            <a href="/login" class="btn btn-ghost btn-sm">Entrar</a>
        <?php endif; ?>
    </header>

    <main class="flex-1 flex flex-col w-full max-w-screen-lg mx-auto p-4">
        <?php if ($mensagem = flash()->get('mensagem')): ?>
            <div role="status" class="alert alert-success"><?= e($mensagem) ?></div>
        <?php endif; ?>

        <?php require base_path("views/{$view}.view.php"); ?>
    </main>

</body>
</html>
