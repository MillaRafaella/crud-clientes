<?php
// app/Models/Client.php
declare(strict_types=1);

final class Client
{
    public int $id;
    public string $nome;
    public string $email;
    public ?string $telefone;
    public string $data_cadastro;

    public static function validate(array $data): array {
        $errors = [];
        $nome = trim($data['nome'] ?? '');
        $email = trim($data['email'] ?? '');
        $telefone = trim($data['telefone'] ?? '');

        if ($nome === '') $errors['nome'] = 'Nome é obrigatório.';
        if ($email === '') {
            $errors['email'] = 'E-mail é obrigatório.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'E-mail inválido.';
        }
        // telefone opcional
        return [$errors, ['nome'=>$nome, 'email'=>$email, 'telefone'=>($telefone!==''?$telefone:null)]];
    }
}
