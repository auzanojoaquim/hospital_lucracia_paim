<?php
class VacinaController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
        
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . SITE_URL . 'auth/login');
            exit();
        }
    }
    
    public function index() {
        $vacinasAplicadas = $this->getVacinasAplicadas();
        $vacinasPendentes = $this->getVacinasPendentes();
        $calendario = $this->getCalendarioVacinas();
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/vacina/index.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function aplicar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'paciente_id' => $_POST['paciente_id'],
                'vacina_id' => $_POST['vacina_id'],
                'data_aplicacao' => $_POST['data_aplicacao'],
                'dose' => $_POST['dose'],
                'lote' => $_POST['lote'],
                'aplicador_id' => $_SESSION['usuario_id'],
                'proxima_dose' => $_POST['proxima_dose'],
                'observacoes' => $_POST['observacoes']
            ];
            
            if ($this->registrarVacina($dados)) {
                $_SESSION['sucesso'] = "Vacina aplicada e registrada com sucesso!";
                header('Location: ' . SITE_URL . 'vacina');
                exit();
            } else {
                $erro = "Erro ao registrar vacina!";
            }
        }
        
        $pacientes = $this->getPacientes();
        $vacinas = $this->getTodasVacinas();
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/vacina/aplicar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function calendario() {
        $calendario = $this->getCalendarioVacinasCompleto();
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/vacina/calendario.php';
        require_once '../app/views/layout/footer.php';
    }
    
    private function getVacinasAplicadas() {
        $sql = "SELECT v.*, vac.nome as vacina_nome, 
                r.nome as paciente_nome, r.codigo_paciente,
                u.nome as aplicador_nome
                FROM vacinacao v
                JOIN vacinas vac ON v.vacina_id = vac.id
                JOIN recem_nascidos r ON v.paciente_id = r.id
                JOIN usuarios u ON v.aplicador_id = u.id
                ORDER BY v.data_aplicacao DESC
                LIMIT 50";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function getVacinasPendentes() {
        $sql = "SELECT a.*, r.nome as paciente_nome, r.codigo_paciente,
                r.data_nascimento
                FROM alertas a
                JOIN recem_nascidos r ON a.paciente_id = r.id
                WHERE a.tipo_alerta = 'vacina' 
                AND a.status = 'pendente'
                AND a.data_alerta <= CURDATE()
                ORDER BY a.data_alerta ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function getCalendarioVacinas() {
        $sql = "SELECT 
                v.nome as vacina_nome,
                COUNT(DISTINCT CASE 
                    WHEN va.data_aplicacao IS NOT NULL THEN va.paciente_id 
                END) as aplicadas,
                COUNT(DISTINCT r.id) as total_pacientes,
                ROUND(COUNT(DISTINCT CASE 
                    WHEN va.data_aplicacao IS NOT NULL THEN va.paciente_id 
                END) * 100.0 / COUNT(DISTINCT r.id), 1) as cobertura
                FROM vacinas v
                CROSS JOIN recem_nascidos r
                LEFT JOIN vacinacao va ON va.vacina_id = v.id AND va.paciente_id = r.id
                GROUP BY v.id, v.nome
                ORDER BY v.nome";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function registrarVacina($dados) {
        $sql = "INSERT INTO vacinacao 
                (paciente_id, vacina_id, data_aplicacao, dose, lote, aplicador_id, proxima_dose, observacoes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $dados['paciente_id'],
                $dados['vacina_id'],
                $dados['data_aplicacao'],
                $dados['dose'],
                $dados['lote'],
                $dados['aplicador_id'],
                $dados['proxima_dose'],
                $dados['observacoes']
            ]);
            
            // Atualiza alertas de vacinação
            $this->atualizarAlertasVacina($dados['paciente_id'], $dados['vacina_id']);
            
            // Cria alerta para próxima dose
            if (!empty($dados['proxima_dose'])) {
                $this->criarAlertaProximaDose($dados);
            }
            
            return true;
        } catch (PDOException $e) {
            error_log("Erro ao registrar vacina: " . $e->getMessage());
            return false;
        }
    }
    
    private function getPacientes() {
        $sql = "SELECT id, codigo_paciente, nome, data_nascimento 
                FROM recem_nascidos 
                ORDER BY data_nascimento DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function getTodasVacinas() {
        $sql = "SELECT * FROM vacinas ORDER BY nome";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function getCalendarioVacinasCompleto() {
        $sql = "SELECT 
                r.id as paciente_id,
                r.codigo_paciente,
                r.nome as paciente_nome,
                r.data_nascimento,
                v.id as vacina_id,
                v.nome as vacina_nome,
                v.idade_recomendada,
                va.data_aplicacao,
                va.dose,
                va.proxima_dose,
                CASE 
                    WHEN va.data_aplicacao IS NOT NULL THEN 'Aplicada'
                    WHEN DATE_ADD(r.data_nascimento, INTERVAL 
                        CAST(SUBSTRING_INDEX(v.idade_recomendada, ' ', 1) AS UNSIGNED) 
                        DAY) <= CURDATE() THEN 'Atrasada'
                    ELSE 'Pendente'
                END as status
                FROM recem_nascidos r
                CROSS JOIN vacinas v
                LEFT JOIN vacinacao va ON va.paciente_id = r.id AND va.vacina_id = v.id
                ORDER BY r.data_nascimento DESC, v.nome";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function atualizarAlertasVacina($pacienteId, $vacinaId) {
        $sql = "UPDATE alertas SET status = 'concluido'
                WHERE paciente_id = ? AND tipo_alerta = 'vacina' 
                AND status = 'pendente'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pacienteId]);
    }
    
    private function criarAlertaProximaDose($dados) {
        $sql = "SELECT nome FROM vacinas WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dados['vacina_id']]);
        $vacina = $stmt->fetch();
        
        $mensagem = "Próxima dose da vacina " . $vacina['nome'];
        if (!empty($dados['dose'])) {
            $mensagem .= " (" . $dados['dose'] . ")";
        }
        
        $sql = "INSERT INTO alertas (paciente_id, tipo_alerta, mensagem, data_alerta)
                VALUES (?, 'vacina', ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dados['paciente_id'], $mensagem, $dados['proxima_dose']]);
    }
}