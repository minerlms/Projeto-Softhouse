-- Importe este arquivo pelo phpMyAdmin (aba Importar).
-- Pode ser importado de novo sem duplicar dados.
CREATE DATABASE IF NOT EXISTS softhouse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE softhouse;

-- ---------- Usuários (etapas 2 e 3) ----------
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuário inicial: admin@nexatech.com / senha: admin123 (troque depois)
INSERT IGNORE INTO usuarios (nome, email, senha)
VALUES ('Administrador', 'admin@nexatech.com', '$2y$10$AFILRatPaEGPDh3xA/QVAeffh0TOyUywasWAdzgdedFF0DP3N/4tC');

-- ---------- Etapa 4: conteúdos editáveis ----------
-- 1) Banner da Home (uma única linha, id = 1)
CREATE TABLE IF NOT EXISTS banner (
    id INT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    texto VARCHAR(300) NOT NULL,
    botao VARCHAR(50) NOT NULL
);

INSERT IGNORE INTO banner (id, titulo, texto, botao) VALUES
(1, 'Software sob medida para a sua empresa crescer',
    'Criamos sites, sistemas e aplicativos com foco em desempenho, segurança e facilidade de manutenção.',
    'Solicitar uma proposta');

-- 2) Soluções
CREATE TABLE IF NOT EXISTS solucoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao VARCHAR(300) NOT NULL
);

INSERT INTO solucoes (titulo, descricao)
SELECT t.titulo, t.descricao FROM (
    SELECT 'Sites e portais' AS titulo, 'Sites institucionais e portais rápidos, responsivos e fáceis de atualizar.' AS descricao
    UNION ALL SELECT 'Sistemas web', 'Sistemas de gestão sob medida para organizar processos e reduzir tarefas manuais.'
    UNION ALL SELECT 'Aplicativos', 'Apps para celular que levam o seu serviço até o cliente.'
    UNION ALL SELECT 'Integrações e APIs', 'Conexão entre sistemas, bancos de dados e serviços que a sua empresa já usa.'
) AS t
WHERE NOT EXISTS (SELECT 1 FROM solucoes);

-- 3) Serviços
CREATE TABLE IF NOT EXISTS servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao VARCHAR(300) NOT NULL
);

INSERT INTO servicos (titulo, descricao)
SELECT t.titulo, t.descricao FROM (
    SELECT 'Consultoria em software' AS titulo, 'Análise do cenário atual e plano de modernização alinhado às metas da empresa.' AS descricao
    UNION ALL SELECT 'Desenvolvimento sob demanda', 'Equipe dedicada para construir o seu produto, com entregas em etapas.'
    UNION ALL SELECT 'Suporte e sustentação', 'Correção de falhas, atualizações e evolução contínua dos sistemas em produção.'
    UNION ALL SELECT 'Treinamento', 'Capacitação da sua equipe para usar e manter as soluções entregues.'
) AS t
WHERE NOT EXISTS (SELECT 1 FROM servicos);

-- Mensagens enviadas pelo formulário de contato do site
CREATE TABLE IF NOT EXISTS mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) DEFAULT NULL,
    email VARCHAR(150) NOT NULL,
    mensagem TEXT NOT NULL,
    enviado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
