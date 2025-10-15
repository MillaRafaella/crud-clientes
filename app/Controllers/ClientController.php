<?php
// app/Controllers/ClientController.php
declare(strict_types=1);

require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../Models/Client.php';

final class ClientController
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $where = '';
        $params = [];
        if ($q !== '') {
            $where = 'WHERE nome LIKE :q OR email LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }

        $countSql = "SELECT COUNT(*) AS total FROM clients {$where}";
        $stmt = $this->pdo->prepare($countSql);
        $stmt->execute($params);
        $total = (int)$stmt->fetch()['total'];

        $sql = "SELECT * FROM clients {$where} ORDER BY id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $pages = (int)ceil($total / $perPage);

        require __DIR__ . '/../Views/clients/index.php';
    }

    public function create(): void
    {
        $data = ['nome'=>'', 'email'=>'', 'telefone'=>''];
        $errors = [];
        require __DIR__ . '/../Views/clients/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?action=index');
        if (!csrf_check($_POST['csrf'] ?? '')) {
            $_SESSION['error'] = 'CSRF inválido.';
            redirect('index.php?action=create');
        }
        [$errors, $data] = Client::validate($_POST);
        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_data'] = $data;
            redirect('index.php?action=create');
        }
        try {
            $sql = 'INSERT INTO clients (nome, email, telefone) VALUES (:nome, :email, :telefone)';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $data['nome'],
                ':email'=> $data['email'],
                ':telefone'=> $data['telefone'],
            ]);
            $_SESSION['flash'] = 'Cliente criado com sucesso!';
            redirect('index.php?action=index');
        } catch (\PDOException $e) {
            if ($e->errorInfo[1] == 1062) { // duplicate
                $_SESSION['error'] = 'Este e-mail já está cadastrado.';
            } else {
                $_SESSION['error'] = 'Erro ao criar: ' . $e->getMessage();
            }
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_data'] = $data;
            redirect('index.php?action=create');
        }
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) redirect('index.php?action=index');
        $stmt = $this->pdo->prepare('SELECT * FROM clients WHERE id = :id');
        $stmt->execute([':id'=>$id]);
        $row = $stmt->fetch();
        if (!$row) {
            $_SESSION['error'] = 'Registro não encontrado.';
            redirect('index.php?action=index');
        }
        $data = $row;
        $errors = [];
        require __DIR__ . '/../Views/clients/edit.php';
    }

    public function update(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?action=index');
        if (!csrf_check($_POST['csrf'] ?? '')) {
            $_SESSION['error'] = 'CSRF inválido.';
            redirect('index.php?action=edit&id=' . $id);
        }
        [$errors, $data] = Client::validate($_POST);
        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_data'] = $data;
            redirect('index.php?action=edit&id=' . $id);
        }
        try {
            $sql = 'UPDATE clients SET nome=:nome, email=:email, telefone=:telefone WHERE id=:id';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $data['nome'],
                ':email'=> $data['email'],
                ':telefone'=> $data['telefone'],
                ':id' => $id,
            ]);
            $_SESSION['flash'] = 'Cliente atualizado!';
            redirect('index.php?action=index');
        } catch (\PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $_SESSION['error'] = 'Este e-mail já está cadastrado.';
            } else {
                $_SESSION['error'] = 'Erro ao atualizar: ' . $e->getMessage();
            }
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_data'] = $data;
            redirect('index.php?action=edit&id=' . $id);
        }
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id || $_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?action=index');
        if (!csrf_check($_POST['csrf'] ?? '')) {
            $_SESSION['error'] = 'CSRF inválido.';
            redirect('index.php?action=index');
        }
        $stmt = $this->pdo->prepare('DELETE FROM clients WHERE id = :id');
        $stmt->execute([':id'=>$id]);
        $_SESSION['flash'] = 'Cliente excluído!';
        redirect('index.php?action=index');
    }
}
