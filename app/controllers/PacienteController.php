<?php
class PacienteController {
    private $db;
    private $pacienteModel;
    
    public function __construct() {
        $this->db = Database::getConnection();
        require_once '../app/models/PacienteModel.php';
        $this->pacienteModel = new PacienteModel();
        
        // Verifica se está logado
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . SITE_URL . 'auth/login');
            exit();
        }
    }
    
    public function index() {
        $pacientes = $this->pacienteModel->listarTodos();
        
        // Carrega a view
        require_once '../app/views/layout/header.php';
        require_once '../app/views/paciente/listar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function cadastrar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'codigo_paciente' => $this->gerarCodigoPaciente(),
                'nome' => $_POST['nome'],
                'data_nascimento' => $_POST['data_nascimento'],
                'hora_nascimento' => $_POST['hora_nascimento'],
                'sexo' => $_POST['sexo'],
                'peso' => $_POST['peso'],
                'altura' => $_POST['altura'],
                'nome_mae' => $_POST['nome_mae'],
                'nome_pai' => $_POST['nome_pai'],
                'telefone_contato' => $_POST['telefone_contato'],
                'endereco' => $_POST['endereco'],
                'apgar_1min' => $_POST['apgar_1min'],
                'apgar_5min' => $_POST['apgar_5min'],
                'tipo_parto' => $_POST['tipo_parto'],
                'observacoes' => $_POST['observacoes']
            ];
            
            if ($this->pacienteModel->cadastrar($dados)) {
                $_SESSION['sucesso'] = "Recém-nascido cadastrado com sucesso!";
                header('Location: ' . SITE_URL . 'paciente');
                exit();
            } else {
                $erro = "Erro ao cadastrar paciente!";
            }
        }
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/paciente/cadastro.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function editar($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'nome' => $_POST['nome'],
                'data_nascimento' => $_POST['data_nascimento'],
                // ... outros campos
            ];
            
            if ($this->pacienteModel->atualizar($id, $dados)) {
                $_SESSION['sucesso'] = "Dados atualizados com sucesso!";
                header('Location: ' . SITE_URL . 'paciente');
                exit();
            }
        }
        
        $paciente = $this->pacienteModel->buscarPorId($id);
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/paciente/editar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function visualizar($id) {
        $paciente = $this->pacienteModel->buscarPorId($id);
        $consultas = $this->pacienteModel->getConsultas($id);
        $vacinas = $this->pacienteModel->getVacinas($id);
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/paciente/visualizar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    private function gerarCodigoPaciente() {
        $ano = date('Y');
        $mes = date('m');
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM recem_nascidos WHERE YEAR(data_nascimento) = $ano AND MONTH(data_nascimento) = $mes");
        $resultado = $stmt->fetch();
        $sequencia = str_pad($resultado['total'] + 1, 3, '0', STR_PAD_LEFT);
        
        return "RN-$ano$mes-$sequencia";
    }
}