<div class="hero flex-1">
    <div class="hero-content">
        <div>
            <p class="py-2">Bem-vindo ao</p>
            <h1 class="text-5xl font-bold">LockBox</h1>
            <p class="py-4">onde você guarda <span class="italic">tudo</span> com segurança</p>

            <?php if (! auth()): ?>
                <a href="/login" class="btn btn-primary">Começar</a>
            <?php endif; ?>
        </div>
    </div>
</div>
