<?php
class DashboardController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
        
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . SITE_URL . 'auth/login');
            exit();
        }
    }
    
    public function index() {
        $dados = [
            'total_pacientes' => $this->getTotalPacientes(),
            'pacientes_mes' => $this->getPacientesMes(),
            'consultas_hoje' => $this->getConsultasHoje(),
            'vacinas_pendentes' => $this->getVacinasPendentes(),
            'nascimentos_diarios' => $this->getNascimentosUltimos7Dias(),
            'alertas_pendentes' => $this->getAlertasPendentes(),
            'estatisticas_partos' => $this->getEstatisticasPartos(),
            'crescimento_media' => $this->getMediaCrescimento()
        ];
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/dashboard/index.php';
        require_once '../app/views/layout/footer.php';
    }
    
    private function getTotalPacientes() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM recem_nascidos");
        return $stmt->fetch()['total'];
    }
    
    private function getPacientesMes() {
        $mes = date('m');
        $ano = date('Y');
        $sql = "SELECT COUNT(*) as total FROM recem_nascidos 
                WHERE MONTH(data_nascimento) = ? AND YEAR(data_nascimento) = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mes, $ano]);
        return $stmt->fetch()['total'];
    }
    
    private function getConsultasHoje() {
        $hoje = date('Y-m-d');
        $sql = "SELECT COUNT(*) as total FROM consultas WHERE DATE(data_consulta) = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$hoje]);
        return $stmt->fetch()['total'];
    }
    
    private function getVacinasPendentes() {
        $sql = "SELECT COUNT(*) as total FROM alertas 
                WHERE tipo_alerta = 'vacina' AND status = 'pendente' 
                AND data_alerta <= CURDATE()";
        $stmt = $this->db->query($sql);
        return $stmt->fetch()['total'];
    }
    
    private function getNascimentosUltimos7Dias() {
        $sql = "SELECT DATE(data_nascimento) as data, COUNT(*) as total 
                FROM recem_nascidos 
                WHERE data_nascimento >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                GROUP BY DATE(data_nascimento) 
                ORDER BY data_nascimento";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function getAlertasPendentes() {
        $sql = "SELECT a.*, r.nome as paciente_nome, r.codigo_paciente
                FROM alertas a
                JOIN recem_nascidos r ON a.paciente_id = r.id
                WHERE a.status = 'pendente' AND a.data_alerta <= CURDATE()
                ORDER BY a.data_alerta ASC
                LIMIT 10";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function getEstatisticasPartos() {
        $sql = "SELECT 
                tipo_parto,
                COUNT(*) as total,
                ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM recem_nascidos), 1) as percentual
                FROM recem_nascidos 
                WHERE tipo_parto IS NOT NULL
                GROUP BY tipo_parto";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    private function getMediaCrescimento() {
        $sql = "SELECT 
                AVG(peso) as peso_medio,
                AVG(altura) as altura_media,
                MIN(peso) as peso_minimo,
                MAX(peso) as peso_maximo
                FROM recem_nascidos";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
}