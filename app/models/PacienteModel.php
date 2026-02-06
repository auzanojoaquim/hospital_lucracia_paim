<?php
class PacienteModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }
    
    public function cadastrar($dados) {
        $sql = "INSERT INTO recem_nascidos (
            codigo_paciente, nome, data_nascimento, hora_nascimento, 
            sexo, peso, altura, nome_mae, nome_pai, telefone_contato,
            endereco, apgar_1min, apgar_5min, tipo_parto, observacoes
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $dados['codigo_paciente'],
                $dados['nome'],
                $dados['data_nascimento'],
                $dados['hora_nascimento'],
                $dados['sexo'],
                $dados['peso'],
                $dados['altura'],
                $dados['nome_mae'],
                $dados['nome_pai'],
                $dados['telefone_contato'],
                $dados['endereco'],
                $dados['apgar_1min'],
                $dados['apgar_5min'],
                $dados['tipo_parto'],
                $dados['observacoes']
            ]);
            
            // Cria alerta de primeira consulta
            $this->criarAlertaPrimeiraConsulta($this->db->lastInsertId());
            
            return true;
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar paciente: " . $e->getMessage());
            return false;
        }
    }
    
    public function listarTodos() {
        $sql = "SELECT * FROM recem_nascidos ORDER BY data_nascimento DESC, created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function buscarPorId($id) {
        $sql = "SELECT * FROM recem_nascidos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function atualizar($id, $dados) {
        $sql = "UPDATE recem_nascidos SET 
            nome = ?, data_nascimento = ?, sexo = ?, peso = ?, altura = ?,
            nome_mae = ?, nome_pai = ?, telefone_contato = ?, endereco = ?,
            observacoes = ? WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $dados['nome'],
            $dados['data_nascimento'],
            $dados['sexo'],
            $dados['peso'],
            $dados['altura'],
            $dados['nome_mae'],
            $dados['nome_pai'],
            $dados['telefone_contato'],
            $dados['endereco'],
            $dados['observacoes'],
            $id
        ]);
    }
    
    public function getConsultas($pacienteId) {
        $sql = "SELECT c.*, u.nome as medico_nome 
                FROM consultas c 
                JOIN usuarios u ON c.medico_id = u.id 
                WHERE c.paciente_id = ? 
                ORDER BY c.data_consulta DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pacienteId]);
        return $stmt->fetchAll();
    }
    
    public function getVacinas($pacienteId) {
        $sql = "SELECT v.*, vac.nome as vacina_nome, u.nome as aplicador_nome
                FROM vacinacao v
                JOIN vacinas vac ON v.vacina_id = vac.id
                JOIN usuarios u ON v.aplicador_id = u.id
                WHERE v.paciente_id = ?
                ORDER BY v.data_aplicacao DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pacienteId]);
        return $stmt->fetchAll();
    }
    
    private function criarAlertaPrimeiraConsulta($pacienteId) {
        $sql = "INSERT INTO alertas (paciente_id, tipo_alerta, mensagem, data_alerta) 
                VALUES (?, 'consulta', 'Primeira consulta de rotina do recém-nascido', DATE_ADD(CURDATE(), INTERVAL 7 DAY))";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$pacienteId]);
    }
}