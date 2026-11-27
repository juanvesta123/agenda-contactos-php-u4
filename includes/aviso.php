<?php if ($mensaje): ?>
    <p class="aviso <?= escapar($mensaje['tipo']) ?>" role="<?= $mensaje['tipo'] === 'error' ? 'alert' : 'status' ?>">
        <?= escapar($mensaje['mensaje']) ?>
    </p>
<?php endif; ?>
