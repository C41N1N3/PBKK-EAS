<?php if (session()->getFlashdata('success')) : ?>
    <div class="fo-alert is-ok" role="status" aria-live="polite">
        <?= esc((string) session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="fo-alert is-danger" role="alert">
        <?= esc((string) session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (is_array($errors) && $errors !== []) : ?>
    <div class="fo-alert is-danger" role="alert">
        <div class="fw-bold mb-1">Periksa kembali data berikut:</div>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err) : ?>
                <li><?= esc((string) $err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
