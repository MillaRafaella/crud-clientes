<?php
// app/Views/clients/form.php
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_data']);

$val = function(string $key, $default='') use ($data, $old) {
    return h($old[$key] ?? $data[$key] ?? $default);
};
$err = function(string $key) use ($errors) {
    return isset($errors[$key]) ? '<div class="text-danger small">'.h($errors[$key]).'</div>' : '';
};
?>

<input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

<div class="mb-3">
  <label class="form-label">Nome *</label>
  <input type="text" name="nome" class="form-control" required value="<?= $val('nome') ?>">
  <?= $err('nome') ?>
</div>
<div class="mb-3">
  <label class="form-label">E-mail *</label>
  <input type="email" name="email" class="form-control" required value="<?= $val('email') ?>">
  <?= $err('email') ?>
</div>
<div class="mb-3">
  <label class="form-label">Telefone</label>
  <input type="text" name="telefone" class="form-control" value="<?= $val('telefone') ?>">
</div>
