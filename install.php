<?php
// install.php
echo "=== INSTALADOR DO SISTEMA HOSPITAL LUCRÉCIA PAIM ===\n\n";

// Verifica requisitos
echo "1. Verificando requisitos...\n";
$requirements = [
    'PHP 7.4+' => version_compare(PHP_VERSION, '7.4.0', '>='),
    'PDO MySQL' => extension_loaded('pdo_mysql'),
    'JSON' => extension_loaded('json'),
    'Session' => extension_loaded('session'),
];

$allOk = true;
foreach ($requirements as $req => $status) {
    echo "   {$req}: " . ($status ? "✅ OK" : "❌ FALHOU") . "\n";
    if (!$status) $allOk = false;
}

if (!$allOk) {
    echo "\n❌ Alguns requisitos não foram atendidos. Instalação abortada.\n";
    exit(1);
}

echo "\n✅ Todos os requisitos atendidos!\n\n";

// Configuração do banco de dados
echo "2. Configuração do banco de dados:\n";
$host = readline("   Host (localhost): ") ?: 'localhost';
$dbname = readline("   Nome do banco (hospital_lucracia_paim): ") ?: 'hospital_lucracia_paim';
$username = readline("   Usuário (root): ") ?: 'root';
$password = readline("   Senha: ");
$password = $password ?: '';

// Testa conexão
try {
    $pdo = new PDO("mysql:host={$host}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "   ✅ Conexão com MySQL bem-sucedida!\n";
} catch (PDOException $e) {
    echo "   ❌ Erro de conexão: " . $e->getMessage() . "\n";
    exit(1);
}

// Cria banco de dados
echo "\n3. Criando banco de dados e tabelas...\n";
try {
    $sql = file_get_contents('setup_database.sql');
    $pdo->exec($sql);
    echo "   ✅ Banco de dados criado com sucesso!\n";
} catch (PDOException $e) {
    echo "   ❌ Erro ao criar banco: " . $e->getMessage() . "\n";
    exit(1);
}

// Atualiza arquivo de configuração
echo "\n4. Atualizando configurações...\n";
$configContent = '<?php
class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host=' . $host . ';dbname=' . $dbname . ';charset=utf8mb4",
                "' . $username . '",
                "' . $password . '",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }
    
    public static function getConnection() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }
}';

if (file_put_contents('config/database.php', $configContent)) {
    echo "   ✅ Configuração salva!\n";
} else {
    echo "   ❌ Erro ao salvar configuração.\n";
}

// Cria diretórios necessários
echo "\n5. Criando diretórios...\n";
$dirs = [
    'public/img/uploads',
    'public/css',
    'public/js',
    'app/views/layout',
    'app/views/auth',
    'app/views/paciente',
    'app/views/consulta',
    'app/views/vacina',
    'app/views/relatorio',
    'app/controllers',
    'app/models'
];

foreach ($dirs as $dir) {
    if (!file_exists($dir) && mkdir($dir, 0755, true)) {
        echo "   ✅ Criado: {$dir}\n";
    }
}

echo "\n🎉 INSTALAÇÃO CONCLUÍDA COM SUCESSO!\n\n";
echo "===========================================\n";
echo "URL de acesso: http://localhost/hospital_lucracia_paim/public/\n";
echo "Credenciais padrão:\n";
echo "  - Administrador: admin@hospital.ao / admin123\n";
echo "  - Médico: medico@hospital.ao / medico123\n";
echo "  - Enfermeiro: enfermeiro@hospital.ao / enfermeiro123\n";
echo "===========================================\n\n";
echo "⚠️  IMPORTANTE: Após o primeiro acesso, altere as senhas padrão!\n";