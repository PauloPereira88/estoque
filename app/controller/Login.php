<?php 

require_once __DIR__ . '/../model/Database.php';

class Login {
    public string $email;
    public string $senha;

    public function entrar() {
        $db = new Database("usaurio");

        $login = trim($this->email);
        $cpf = preg_replace('/\D/', '', $login);

        if ($login === '') {
            return false;
        }

        if (preg_match('/^[0-9.\-\s]+$/', $login)) {
            if (strlen($cpf) !== 11) {
                return false;
            }

            $consulta = $db->execute('SELECT * FROM usuario WHERE cpf = ? LIMIT 1', [$cpf]);
        } elseif (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $consulta = $db->execute('SELECT * FROM usuario WHERE email = ? LIMIT 1', [$login]);
        } else {
            return false;
        }

        $user = $consulta ? $consulta->fetch(PDO::FETCH_ASSOC) : false;
        if (!user || (int) $user['status_usuario'] !== 1) {
            return false;
        }

        return password_verify($this->senha, $user['senha']) ? $user : false;
    }

    public function precisaTrocarSenha(array $usuario): bool
    {
        return (int) ($usuario['primeiro_acesso'] ?? 0) === 1;
    }
}

?>