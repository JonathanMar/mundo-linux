-- Estrutura do banco. O banco em si é criado pelo Docker Compose ou manualmente (veja o README).

CREATE TABLE usuario (
    usuario_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(200) NOT NULL,
    senha_hash    VARCHAR(255) NOT NULL,
    papel         ENUM('leitor', 'admin') NOT NULL DEFAULT 'leitor',
    data_cadastro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (usuario_id),
    UNIQUE KEY uk_usuario_email (email)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE comentario (
    comentario_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id      INT UNSIGNED NOT NULL,
    artigo          VARCHAR(100) NOT NULL,
    texto           TEXT NOT NULL,
    data_comentario DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (comentario_id),
    KEY idx_comentario_artigo (artigo, comentario_id),
    CONSTRAINT fk_comentario_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuario (usuario_id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE tentativa (
    tentativa_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    chave        CHAR(64) NOT NULL,
    criada_em    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (tentativa_id),
    KEY idx_tentativa_chave (chave, criada_em)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
