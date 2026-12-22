<?php if ($validacoes = flash()->get("validacoes_{$formulario}")): ?>
    <div role="alert" class="alert alert-error">
        <ul>
            <?php foreach ($validacoes as $validacao): ?>
                <li><?= e($validacao) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
