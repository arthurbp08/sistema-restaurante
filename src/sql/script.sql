CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE cardapio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,
    categoria VARCHAR(50)
);

CREATE TABLE mesas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero INT NOT NULL UNIQUE,
    status ENUM('livre', 'ocupada', 'reservada') NOT NULL DEFAULT 'livre'
);

CREATE TABLE feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    mensagem TEXT NOT NULL,
    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP
);
-- Tabela principal de pedidos
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_mesa INT NOT NULL,
    data_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('aberto', 'finalizado', 'pago') NOT NULL DEFAULT 'aberto',
    valor_total DECIMAL(10, 2) DEFAULT 0.00,
    FOREIGN KEY (id_mesa) REFERENCES mesas(id)
) ENGINE=InnoDB;

-- Tabela de ligação para os itens de cada pedido
CREATE TABLE itens_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_cardapio INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (id_cardapio) REFERENCES cardapio(id)
) ENGINE=InnoDB;

-- ATENÇÃO: O nome 'pedidos_ibfk_1' é o nome padrão que o MySQL dá para a regra.
-- Se este comando der um erro dizendo que a chave não existe, me avise.

-- Primeiro, removemos a regra antiga
ALTER TABLE pedidos DROP FOREIGN KEY pedidos_ibfk_1;

-- Agora, adicionamos a regra nova com a exclusão em cascata
ALTER TABLE pedidos 
ADD CONSTRAINT pedidos_ibfk_1 
FOREIGN KEY (id_mesa) REFERENCES mesas(id) 
ON DELETE CASCADE;

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NULL
);

CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_mesa INT NOT NULL,
    data_reserva DATE NOT NULL,
    hora_reserva TIME NOT NULL,
    status ENUM('confirmada', 'cancelada', 'concluida') NOT NULL DEFAULT 'confirmada',
    observacoes TEXT,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_mesa) REFERENCES mesas(id) ON DELETE CASCADE
);



ALTER TABLE itens_pedido DROP FOREIGN KEY itens_pedido_ibfk_2;


ALTER TABLE itens_pedido 
ADD CONSTRAINT itens_pedido_ibfk_2 
FOREIGN KEY (id_cardapio) REFERENCES cardapio(id) 
ON DELETE CASCADE;