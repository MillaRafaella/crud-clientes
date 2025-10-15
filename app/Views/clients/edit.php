<?php
// app/Views/clients/edit.php
require __DIR__ . '/../layout/header.php';
?>
<h2>Editar cliente #<?= (int)$data['id'] ?></h2>
<form method="post" action="index.php?action=update&id=<?= (int)$data['id'] ?>" autocomplete="off" class="mt-3">
  <?php require __DIR__ . '/form.php'; ?>
  <button class="btn btn-primary" type="submit">Atualizar</button>
  <a class="btn btn-secondary" href="index.php">Cancelar</a>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>
