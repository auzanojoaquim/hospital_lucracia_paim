-- setup_database.sql
CREATE DATABASE IF NOT EXISTS hospital_lucracia_paim;
USE hospital_lucracia_paim;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('medico', 'enfermeiro', 'administrador') NOT NULL DEFAULT 'enfermeiro',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de recém-nascidos
CREATE TABLE recem_nascidos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_paciente VARCHAR(20) UNIQUE NOT NULL,
    nome VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    hora_nascimento TIME,
    sexo ENUM('M', 'F') NOT NULL,
    peso DECIMAL(4,2) NOT NULL,
    altura DECIMAL(3,1) NOT NULL,
    nome_mae VARCHAR(100) NOT NULL,
    nome_pai VARCHAR(100),
    telefone_contato VARCHAR(20),
    endereco TEXT,
    apgar_1min TINYINT CHECK (apgar_1min >= 0 AND apgar_1min <= 10),
    apgar_5min TINYINT CHECK (apgar_5min >= 0 AND apgar_5min <= 10),
    tipo_parto ENUM('normal', 'cesarea', 'forceps'),
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de vacinas padrão
CREATE TABLE vacinas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    dose_recomendada VARCHAR(50),
    idade_recomendada VARCHAR(50)
);

-- Inserir vacinas padrão
INSERT INTO vacinas (nome, descricao, dose_recomendada, idade_recomendada) VALUES
('BCG', 'Vacina contra tuberculose', 'Dose única', 'Ao nascer'),
('Hepatite B', 'Vacina contra hepatite B', '1ª dose', 'Ao nascer'),
('VIP', 'Vacina inativada contra poliomielite', '1ª dose', '2 meses'),
('Pentavalente', 'Difteria, tétano, coqueluche, hepatite B, Haemophilus influenzae b', '1ª dose', '2 meses'),
('Rotavírus', 'Vacina contra rotavírus', '1ª dose', '2 meses'),
('Pneumocócica', 'Vacina pneumocócica conjugada', '1ª dose', '2 meses');

-- Tabela de vacinação aplicada
CREATE TABLE vacinacao (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT NOT NULL,
    vacina_id INT NOT NULL,
    data_aplicacao DATE NOT NULL,
    dose VARCHAR(20),
    lote VARCHAR(50),
    aplicador_id INT NOT NULL,
    proxima_dose DATE,
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES recem_nascidos(id) ON DELETE CASCADE,
    FOREIGN KEY (vacina_id) REFERENCES vacinas(id),
    FOREIGN KEY (aplicador_id) REFERENCES usuarios(id)
);

-- Tabela de consultas
CREATE TABLE consultas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT NOT NULL,
    medico_id INT NOT NULL,
    data_consulta DATETIME NOT NULL,
    tipo_consulta ENUM('rotina', 'emergencia', 'seguimento') DEFAULT 'rotina',
    peso_atual DECIMAL(4,2),
    altura_atual DECIMAL(3,1),
    temperatura DECIMAL(3,1),
    pressao_arterial VARCHAR(10),
    batimentos_cardiacos INT,
    diagnostico TEXT,
    prescricao TEXT,
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES recem_nascidos(id) ON DELETE CASCADE,
    FOREIGN KEY (medico_id) REFERENCES usuarios(id)
);

-- Tabela de medicamentos
CREATE TABLE medicamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT NOT NULL,
    medicamento VARCHAR(100) NOT NULL,
    dosagem VARCHAR(50),
    frequencia VARCHAR(50),
    data_inicio DATE,
    data_fim DATE,
    prescritor_id INT NOT NULL,
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES recem_nascidos(id) ON DELETE CASCADE,
    FOREIGN KEY (prescritor_id) REFERENCES usuarios(id)
);

-- Tabela de alertas
CREATE TABLE alertas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    paciente_id INT NOT NULL,
    tipo_alerta ENUM('vacina', 'consulta', 'medicamento', 'geral') NOT NULL,
    mensagem TEXT NOT NULL,
    data_alerta DATE NOT NULL,
    status ENUM('pendente', 'visualizado', 'concluido') DEFAULT 'pendente',
    usuario_destino INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES recem_nascidos(id) ON DELETE CASCADE
);

-- Tabela de logs
CREATE TABLE logs_acesso (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    acao VARCHAR(100),
    tabela_afetada VARCHAR(50),
    registro_id INT,
    data_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Criar usuário administrador padrão (senha: admin123)
INSERT INTO usuarios (nome, email, senha, tipo) 
VALUES ('Administrador', 'admin@hospital.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador');

-- Criar usuário médico padrão (senha: medico123)
INSERT INTO usuarios (nome, email, senha, tipo) 
VALUES ('Dr. Silva', 'medico@hospital.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'medico');

-- Criar usuário enfermeiro padrão (senha: enfermeiro123)
INSERT INTO usuarios (nome, email, senha, tipo) 
VALUES ('Enf. Maria', 'enfermeiro@hospital.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enfermeiro');