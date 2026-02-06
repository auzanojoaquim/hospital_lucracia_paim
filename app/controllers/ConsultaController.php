<?php
class ConsultaController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
        
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . SITE_URL . 'auth/login');
            exit();
        }
        
        // Verifica se é médico ou administrador
        if (!in_array($_SESSION['usuario_tipo'], ['medico', 'administrador'])) {
            header('Location: ' . SITE_URL . 'dashboard');
            exit();
        }
    }
    
    public function index() {
        $consultas = $this->listarConsultas();
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/consulta/listar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function agendar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'paciente_id' => $_POST['paciente_id'],
                'medico_id' => $_SESSION['usuario_id'],
                'data_consulta' => $_POST['data_consulta'] . ' ' . $_POST['hora_consulta'],
                'tipo_consulta' => $_POST['tipo_consulta'],
                'motivo' => $_POST['motivo']
            ];
            
            if ($this->agendarConsulta($dados)) {
                $_SESSION['sucesso'] = "Consulta agendada com sucesso!";
                header('Location: ' . SITE_URL . 'consulta');
                exit();
            } else {
                $erro = "Erro ao agendar consulta!";
            }
        }
        
        $pacientes = $this->listarPacientes();
        require_once '../app/views/layout/header.php';
        require_once '../app/views/consulta/agendar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function registrar($consultaId = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'peso_atual' => $_POST['peso_atual'],
                'altura_atual' => $_POST['altura_atual'],
                'temperatura' => $_POST['temperatura'],
                'pressao_arterial' => $_POST['pressao_arterial'],
                'batimentos_cardiacos' => $_POST['batimentos_cardiacos'],
                'diagnostico' => $_POST['diagnostico'],
                'prescricao' => $_POST['prescricao'],
                'observacoes' => $_POST['observacoes']
            ];
            
            if ($this->registrarConsulta($consultaId, $dados)) {
                $_SESSION['sucesso'] = "Consulta registrada com sucesso!";
                header('Location: ' . SITE_URL . 'consulta');
                exit();
            }
        }
        
        $consulta = $this->buscarConsulta($consultaId);
        $paciente = $this->buscarPaciente($consulta['paciente_id']);
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/consulta/registrar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    private function listarConsultas() {
        $sql = "SELECT c.*, r.nome as paciente_nome, r.codigo_paciente, 
                u.nome as medico_nome, u.tipo as medico_tipo
                FROM consultas c
                JOIN recem_nascidos r ON c.paciente_id = r.id
                JOIN usuarios u ON c.medico_id = u.id
                ORDER BY c.data_consulta DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function agendarConsulta($dados) {
        $sql = "INSERT INTO consultas (paciente_id, medico_id, data_consulta, tipo_consulta, observacoes)
                VALUES (?, ?, ?, ?, ?)";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $dados['paciente_id'],
                $dados['medico_id'],
                $dados['data_consulta'],
                $dados['tipo_consulta'],
                $dados['motivo']
            ]);
            
            // Cria alerta para a consulta
            $this->criarAlertaConsulta($dados['paciente_id'], $dados['data_consulta']);
            
            return true;
        } catch (PDOException $e) {
            error_log("Erro ao agendar consulta: " . $e->getMessage());
            return false;
        }
    }
    
    private function registrarConsulta($consultaId, $dados) {
        $sql = "UPDATE consultas SET 
                peso_atual = ?, altura_atual = ?, temperatura = ?,
                pressao_arterial = ?, batimentos_cardiacos = ?,
                diagnostico = ?, prescricao = ?, observacoes = ?
                WHERE id = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $dados['peso_atual'],
                $dados['altura_atual'],
                $dados['temperatura'],
                $dados['pressao_arterial'],
                $dados['batimentos_cardiacos'],
                $dados['diagnostico'],
                $dados['prescricao'],
                $dados['observacoes'],
                $consultaId
            ]);
        } catch (PDOException $e) {
            error_log("Erro ao registrar consulta: " . $e->getMessage());
            return false;
        }
    }
    
    private function listarPacientes() {
        $sql = "SELECT id, codigo_paciente, nome, data_nascimento FROM recem_nascidos 
                ORDER BY data_nascimento DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function buscarConsulta($id) {
        $sql = "SELECT * FROM consultas WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    private function buscarPaciente($id) {
        $sql = "SELECT * FROM recem_nascidos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    private function criarAlertaConsulta($pacienteId, $dataConsulta) {
        $sql = "INSERT INTO alertas (paciente_id, tipo_alerta, mensagem, data_alerta) 
                VALUES (?, 'consulta', 'Consulta médica agendada', DATE(?) - INTERVAL 1 DAY)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pacienteId, $dataConsulta]);
    }
}