<?php
class RelatorioController {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
        
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . SITE_URL . 'auth/login');
            exit();
        }
    }
    
    public function index() {
        require_once '../app/views/layout/header.php';
        require_once '../app/views/relatorio/index.php';
        require_once '../app/views/layout/footer.php';
    }
    
    public function gerar() {
        $tipo = $_GET['tipo'] ?? 'nascimentos';
        $dataInicio = $_GET['data_inicio'] ?? date('Y-m-01');
        $dataFim = $_GET['data_fim'] ?? date('Y-m-d');
        
        switch ($tipo) {
            case 'nascimentos':
                $dados = $this->gerarRelatorioNascimentos($dataInicio, $dataFim);
                $titulo = "Relatório de Nascimentos";
                break;
                
            case 'consultas':
                $dados = $this->gerarRelatorioConsultas($dataInicio, $dataFim);
                $titulo = "Relatório de Consultas";
                break;
                
            case 'vacinas':
                $dados = $this->gerarRelatorioVacinas($dataInicio, $dataFim);
                $titulo = "Relatório de Vacinação";
                break;
                
            case 'estatisticas':
                $dados = $this->gerarRelatorioEstatisticas($dataInicio, $dataFim);
                $titulo = "Relatório Estatístico";
                break;
                
            default:
                $dados = [];
                $titulo = "Relatório";
        }
        
        if (isset($_GET['export']) && $_GET['export'] === 'pdf') {
            $this->exportarPDF($titulo, $dados, $tipo);
            exit();
        }
        
        if (isset($_GET['export']) && $_GET['export'] === 'excel') {
            $this->exportarExcel($titulo, $dados, $tipo);
            exit();
        }
        
        require_once '../app/views/layout/header.php';
        require_once '../app/views/relatorio/gerar.php';
        require_once '../app/views/layout/footer.php';
    }
    
    private function gerarRelatorioNascimentos($dataInicio, $dataFim) {
        $sql = "SELECT 
                DATE(data_nascimento) as data,
                COUNT(*) as total,
                SUM(CASE WHEN sexo = 'M' THEN 1 ELSE 0 END) as masculino,
                SUM(CASE WHEN sexo = 'F' THEN 1 ELSE 0 END) as feminino,
                AVG(peso) as peso_medio,
                AVG(altura) as altura_media
                FROM recem_nascidos
                WHERE data_nascimento BETWEEN ? AND ?
                GROUP BY DATE(data_nascimento)
                ORDER BY data_nascimento DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dataInicio, $dataFim]);
        $dados = $stmt->fetchAll();
        
        // Estatísticas gerais
        $sqlEstatisticas = "SELECT 
                           COUNT(*) as total,
                           SUM(CASE WHEN sexo = 'M' THEN 1 ELSE 0 END) as total_masculino,
                           SUM(CASE WHEN sexo = 'F' THEN 1 ELSE 0 END) as total_feminino,
                           AVG(peso) as peso_medio_geral,
                           AVG(altura) as altura_media_geral,
                           MIN(peso) as peso_minimo,
                           MAX(peso) as peso_maximo,
                           MIN(altura) as altura_minima,
                           MAX(altura) as altura_maxima
                           FROM recem_nascidos
                           WHERE data_nascimento BETWEEN ? AND ?";
        
        $stmt = $this->db->prepare($sqlEstatisticas);
        $stmt->execute([$dataInicio, $dataFim]);
        $estatisticas = $stmt->fetch();
        
        return [
            'detalhado' => $dados,
            'estatisticas' => $estatisticas,
            'periodo' => [$dataInicio, $dataFim]
        ];
    }
    
    private function gerarRelatorioConsultas($dataInicio, $dataFim) {
        $sql = "SELECT 
                DATE(c.data_consulta) as data,
                COUNT(*) as total_consultas,
                COUNT(DISTINCT c.paciente_id) as pacientes_atendidos,
                COUNT(DISTINCT c.medico_id) as medicos_envolvidos,
                AVG(c.peso_atual) as peso_medio_atual,
                AVG(c.altura_atual) as altura_media_atual
                FROM consultas c
                WHERE c.data_consulta BETWEEN ? AND ?
                AND c.diagnostico IS NOT NULL
                GROUP BY DATE(c.data_consulta)
                ORDER BY c.data_consulta DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dataInicio, $dataFim]);
        return $stmt->fetchAll();
    }
    
    private function gerarRelatorioVacinas($dataInicio, $dataFim) {
        $sql = "SELECT 
                v.nome as vacina_nome,
                COUNT(va.id) as total_aplicadas,
                COUNT(DISTINCT va.paciente_id) as pacientes_vacinados,
                MIN(va.data_aplicacao) as primeira_aplicacao,
                MAX(va.data_aplicacao) as ultima_aplicacao
                FROM vacinas v
                LEFT JOIN vacinacao va ON v.id = va.vacina_id 
                AND va.data_aplicacao BETWEEN ? AND ?
                GROUP BY v.id, v.nome
                ORDER BY v.nome";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$dataInicio, $dataFim]);
        return $stmt->fetchAll();
    }
    
    private function gerarRelatorioEstatisticas($dataInicio, $dataFim) {
        $estatisticas = [];
        
        // Nascimentos por tipo de parto
        $sqlPartos = "SELECT 
                     tipo_parto,
                     COUNT(*) as total,
                     ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM recem_nascidos 
                           WHERE data_nascimento BETWEEN ? AND ?), 1) as percentual
                     FROM recem_nascidos
                     WHERE data_nascimento BETWEEN ? AND ?
                     AND tipo_parto IS NOT NULL
                     GROUP BY tipo_parto";
        
        $stmt = $this->db->prepare($sqlPartos);
        $stmt->execute([$dataInicio, $dataFim, $dataInicio, $dataFim]);
        $estatisticas['partos'] = $stmt->fetchAll();
        
        // Evolução mensal
        $sqlEvolucao = "SELECT 
                       DATE_FORMAT(data_nascimento, '%Y-%m') as mes,
                       COUNT(*) as total_nascimentos,
                       AVG(peso) as peso_medio,
                       AVG(altura) as altura_media
                       FROM recem_nascidos
                       WHERE data_nascimento BETWEEN ? AND ?
                       GROUP BY DATE_FORMAT(data_nascimento, '%Y-%m')
                       ORDER BY mes DESC
                       LIMIT 12";
        
        $stmt = $this->db->prepare($sqlEvolucao);
        $stmt->execute([$dataInicio, $dataFim]);
        $estatisticas['evolucao'] = $stmt->fetchAll();
        
        // Taxa de crescimento
        $sqlCrescimento = "SELECT 
                          TIMESTAMPDIFF(DAY, rn.data_nascimento, c.data_consulta) as idade_dias,
                          AVG(c.peso_atual - rn.peso) as ganho_peso,
                          AVG(c.altura_atual - rn.altura) as ganho_altura
                          FROM consultas c
                          JOIN recem_nascidos rn ON c.paciente_id = rn.id
                          WHERE c.peso_atual IS NOT NULL
                          AND c.altura_atual IS NOT NULL
                          AND c.data_consulta BETWEEN ? AND ?
                          GROUP BY TIMESTAMPDIFF(DAY, rn.data_nascimento, c.data_consulta)
                          HAVING idade_dias BETWEEN 0 AND 365
                          ORDER BY idade_dias";
        
        $stmt = $this->db->prepare($sqlCrescimento);
        $stmt->execute([$dataInicio, $dataFim]);
        $estatisticas['crescimento'] = $stmt->fetchAll();
        
        return $estatisticas;
    }
    
    private function exportarPDF($titulo, $dados, $tipo) {
        // Para simplificar, vamos criar um HTML básico que pode ser impresso
        // Em produção, use FPDF ou TCPDF
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="relatorio_' . $tipo . '_' . date('Ymd') . '.pdf"');
        
        $html = '<html><head><meta charset="UTF-8"><style>
                body { font-family: Arial, sans-serif; }
                h1 { color: #2c3e50; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                .header { text-align: center; margin-bottom: 30px; }
                .periodo { color: #7f8c8d; margin-bottom: 20px; }
                </style></head><body>';
        
        $html .= '<div class="header">';
        $html .= '<h1>' . htmlspecialchars($titulo) . '</h1>';
        $html .= '<div class="periodo">Hospital Lucrécia Paim - ' . date('d/m/Y H:i:s') . '</div>';
        $html .= '</div>';
        
        // Conteúdo específico por tipo
        switch ($tipo) {
            case 'nascimentos':
                $html .= $this->gerarHTMLNascimentos($dados);
                break;
            case 'consultas':
                $html .= $this->gerarHTMLConsultas($dados);
                break;
            // Adicione outros casos conforme necessário
        }
        
        $html .= '</body></html>';
        
        // Em produção, gere PDF real
        // Por enquanto, retornamos HTML que pode ser salvo como PDF manualmente
        echo $html;
    }
    
    private function exportarExcel($titulo, $dados, $tipo) {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="relatorio_' . $tipo . '_' . date('Ymd') . '.xls"');
        
        echo "<table border='1'>";
        echo "<tr><th colspan='4'>$titulo - Hospital Lucrécia Paim</th></tr>";
        echo "<tr><th colspan='4'>Gerado em: " . date('d/m/Y H:i:s') . "</th></tr>";
        
        // Implemente a lógica específica para cada tipo
        switch ($tipo) {
            case 'nascimentos':
                echo "<tr><th>Data</th><th>Total</th><th>Masculino</th><th>Feminino</th></tr>";
                foreach ($dados['detalhado'] as $linha) {
                    echo "<tr>";
                    echo "<td>" . $linha['data'] . "</td>";
                    echo "<td>" . $linha['total'] . "</td>";
                    echo "<td>" . $linha['masculino'] . "</td>";
                    echo "<td>" . $linha['feminino'] . "</td>";
                    echo "</tr>";
                }
                break;
        }
        
        echo "</table>";
    }
    
    private function gerarHTMLNascimentos($dados) {
        $html = '<h2>Nascimentos por Data</h2>';
        $html .= '<table>';
        $html .= '<tr><th>Data</th><th>Total</th><th>Masculino</th><th>Feminino</th><th>Peso Médio</th><th>Altura Média</th></tr>';
        
        foreach ($dados['detalhado'] as $linha) {
            $html .= '<tr>';
            $html .= '<td>' . $linha['data'] . '</td>';
            $html .= '<td>' . $linha['total'] . '</td>';
            $html .= '<td>' . $linha['masculino'] . '</td>';
            $html .= '<td>' . $linha['feminino'] . '</td>';
            $html .= '<td>' . number_format($linha['peso_medio'], 2) . ' kg</td>';
            $html .= '<td>' . number_format($linha['altura_media'], 1) . ' cm</td>';
            $html .= '</tr>';
        }
        
        $html .= '</table>';
        
        // Estatísticas
        $html .= '<h2>Estatísticas Gerais</h2>';
        $html .= '<table>';
        $html .= '<tr><td><strong>Total de Nascimentos:</strong></td><td>' . $dados['estatisticas']['total'] . '</td></tr>';
        $html .= '<tr><td>Masculino:</td><td>' . $dados['estatisticas']['total_masculino'] . ' (' . 
                round(($dados['estatisticas']['total_masculino'] / $dados['estatisticas']['total']) * 100, 1) . '%)</td></tr>';
        $html .= '<tr><td>Feminino:</td><td>' . $dados['estatisticas']['total_feminino'] . ' (' . 
                round(($dados['estatisticas']['total_feminino'] / $dados['estatisticas']['total']) * 100, 1) . '%)</td></tr>';
        $html .= '<tr><td>Peso Médio:</td><td>' . number_format($dados['estatisticas']['peso_medio_geral'], 2) . ' kg</td></tr>';
        $html .= '<tr><td>Altura Média:</td><td>' . number_format($dados['estatisticas']['altura_media_geral'], 1) . ' cm</td></tr>';
        $html .= '</table>';
        
        return $html;
    }
    
    private function gerarHTMLConsultas($dados) {
        $html = '<h2>Consultas por Data</h2>';
        $html .= '<table>';
        $html .= '<tr><th>Data</th><th>Total Consultas</th><th>Pacientes Atendidos</th><th>Médicos Envolvidos</th></tr>';
        
        foreach ($dados as $linha) {
            $html .= '<tr>';
            $html .= '<td>' . $linha['data'] . '</td>';
            $html .= '<td>' . $linha['total_consultas'] . '</td>';
            $html .= '<td>' . $linha['pacientes_atendidos'] . '</td>';
            $html .= '<td>' . $linha['medicos_envolvidos'] . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</table>';
        return $html;
    }
}