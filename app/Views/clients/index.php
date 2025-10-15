<?php
// app/Views/clients/index.php
require __DIR__ . '/../layout/header.php';

$flash = $_SESSION['flash'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['flash'], $_SESSION['error']);
?>

<?php if ($flash): ?>
  <div class="alert alert-success"><?= h($flash) ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-danger"><?= h($error) ?></div>
<?php endif; ?>

<form class="row gy-2 gx-2 align-items-center mb-3" method="get">
  <div class="col-auto">
    <input type="text" class="form-control" name="q" placeholder="Buscar por nome ou e-mail" value="<?= h($q) ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-primary" type="submit">Pesquisar</button>
    <?php if ($q !== ''): ?>
      <a class="btn btn-outline-secondary" href="index.php">Limpar</a>
    <?php endif; ?>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Nome</th>
        <th>E-mail</th>
        <th>Telefone</th>
        <th>Cadastrado em</th>
        <th style="width: 180px;">Ações</th>
      </tr>
    </thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="6" class="text-center">Nenhum registro.</td></tr>
    <?php else: foreach ($rows as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= h($r['nome']) ?></td>
        <td><?= h($r['email']) ?></td>
        <td><?= h($r['telefone'] ?? '') ?></td>
        <td><?= date('d/m/Y H:i:s', strtotime($r['data_cadastro'])) ?></td>

        <td>
          <a class="btn btn-sm btn-secondary" href="index.php?action=edit&id=<?= (int)$r['id'] ?>">Editar</a>
          <form class="d-inline" action="index.php?action=delete&id=<?= (int)$r['id'] ?>" method="post" onsubmit="return confirm('Excluir este cliente?');">
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <button class="btn btn-sm btn-danger" type="submit">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<?php if ($pages > 1): ?>
  <nav aria-label="Paginação">
    <ul class="pagination">
      <?php for ($p = 1; $p <= $pages; $p++): ?>
        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
          <a class="page-link" href="index.php?<?= http_build_query(array_filter(['action'=>'index','q'=>$q?:null,'page'=>$p])) ?>">
            <?= $p ?>
          </a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>
