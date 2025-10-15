<?php
// app/Views/clients/create.php
require __DIR__ . '/../layout/header.php';
?>
<h2>Novo cliente</h2>
<form method="post" action="index.php?action=store" autocomplete="off" class="mt-3">
  <?php $data = ['nome'=>'','email'=>'','telefone'=>'']; ?>
  <?php require __DIR__ . '/form.php'; ?>
  <button class="btn btn-primary" type="submit">Salvar</button>
  <a class="btn btn-secondary" href="index.php">Cancelar</a>
</form>
<?php require __DIR__ . '/../layout/footer.php'; ?>
