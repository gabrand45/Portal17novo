-- ============================================
-- Portal de Notícias: Cinema, Séries e Streaming
-- dump.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS portal17;
USE portal17;

-- Tabela de Usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    sexo CHAR(1) NOT NULL,
    fone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de Notícias
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    noticia TEXT NOT NULL,
    data DATETIME DEFAULT CURRENT_TIMESTAMP,
    autor INT NOT NULL,
    imagem VARCHAR(255),
    categoria VARCHAR(50) DEFAULT 'Geral',
    FOREIGN KEY (autor) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Usuário de exemplo (senha: 123456)
INSERT INTO usuarios (nome, sexo, fone, email, senha) VALUES
('Admin CinePortal', 'M', '(51) 99999-0000', 'admin@cineportal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Notícias de exemplo
INSERT INTO noticias (titulo, noticia, autor, imagem, categoria) VALUES
('Novo filme da Marvel é anunciado para 2025', 'A Marvel Studios revelou hoje um novo projeto cinematográfico que promete surpreender fãs do mundo inteiro. Com um elenco estelar e direção premiada, o filme chega aos cinemas em 2025 trazendo personagens inéditos ao universo cinematográfico Marvel. Os produtores prometem uma história emocionante que vai conectar diversas linhas narrativas do universo expandido.', 1, NULL, 'Cinema'),
('Netflix anuncia 3ª temporada de série brasileira', 'A plataforma de streaming confirmou a renovação de uma das séries brasileiras mais assistidas de sua história. A produção nacional ganhou reconhecimento internacional e a terceira temporada já tem data prevista de estreia para o segundo semestre. O elenco completo retorna com novos personagens que prometem agitar a trama.', 1, NULL, 'Streaming'),
('Oscar 2025: confira os favoritos da temporada', 'A corrida pelo Oscar já começou e os especialistas apontam os principais candidatos às estatuetas douradas. Filmes de diferentes países disputam palco a palco as indicações mais importantes da premiação. Este ano promete surpresas, com produções independentes desafiando grandes estúdios nas categorias principais de Melhor Filme e Melhor Direção.', 1, NULL, 'Cinema'),
('Disney+ lança pacote com ESPN e Hulu no Brasil', 'A Disney anunciou a chegada do pacote combinado de suas plataformas de streaming ao mercado brasileiro. Os assinantes poderão acessar conteúdo do Disney+, ESPN e Hulu em uma única assinatura com preço especial de lançamento. A novidade chega em resposta à crescente competição no mercado de streaming nacional.', 1, NULL, 'Streaming');
