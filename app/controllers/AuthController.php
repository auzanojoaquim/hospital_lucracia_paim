<?php
class AuthController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    public function login() {
        // Se já estiver logado, redireciona para dashboard
        if (isset($_SESSION['usuario_id'])) {
            header('Location: ' . SITE_URL . 'dashboard');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $senha = $_POST['senha'];
            
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_tipo'] = $usuario['tipo'];
                $_SESSION['usuario_email'] = $usuario['email'];
                
                header('Location: ' . SITE_URL . 'dashboard');
                exit();
            } else {
                $erro = "Email ou senha incorretos!";
                require_once '../app/views/auth/login.php';
            }
        } else {
            require_once '../app/views/auth/login.php';
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . SITE_URL . 'auth/login');
        exit();
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = filter_var($_POST['nome'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
            $tipo = $_POST['tipo'];
            
            try {
                $stmt = $this->db->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nome, $email, $senha, $tipo]);
                
                $_SESSION['sucesso'] = "Usuário cadastrado com sucesso!";
                header('Location: ' . SITE_URL . 'auth/login');
                exit();
            } catch (PDOException $e) {
                $erro = "Erro ao cadastrar: " . $e->getMessage();
                require_once '../app/views/auth/register.php';
            }
        } else {
            require_once '../app/views/auth/register.php';
        }
    }
}