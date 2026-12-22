<div class="my-auto py-6 grid md:grid-cols-2 gap-6 items-start">

    <form class="card bg-base-100" method="POST" action="/login">
        <div class="card-body">
            <h1 class="card-title">Entrar</h1>

            <?= csrf_field() ?>
            <?php $formulario = 'login'; require base_path('views/partials/_erros.php'); ?>

            <label class="fieldset">
                E-mail
                <input type="email" name="email" autocomplete="email" class="input w-full">
            </label>

            <label class="fieldset">
                Senha
                <input type="password" name="senha" autocomplete="current-password" class="input w-full">
            </label>

            <button type="submit" class="btn btn-primary mt-2">Entrar</button>
        </div>
    </form>

    <form class="card bg-base-100" method="POST" action="/registrar">
        <div class="card-body">
            <h2 class="card-title">Criar conta</h2>

            <?= csrf_field() ?>
            <?php $formulario = 'registrar'; require base_path('views/partials/_erros.php'); ?>

            <label class="fieldset">
                Nome
                <input type="text" name="nome" autocomplete="name" class="input w-full">
            </label>

            <label class="fieldset">
                E-mail
                <input type="email" name="email" autocomplete="email" class="input w-full">
            </label>

            <label class="fieldset">
                Confirme seu e-mail
                <input type="email" name="email_confirmacao" autocomplete="email" class="input w-full">
            </label>

            <label class="fieldset">
                Senha
                <input type="password" name="senha" autocomplete="new-password" class="input w-full">
                <span>De 8 a 30 caracteres, com pelo menos um especial.</span>
            </label>

            <button type="submit" class="btn btn-secondary mt-2">Criar conta</button>
        </div>
    </form>

</div>
