CREATE TABLE TiposUtilizadores (
    id INT(1) PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL
);
 
CREATE TABLE Utilizadores (
    id INT(4) PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    dataNascimento DATE NOT NULL,
    ativo int(1) NOT NULL,
    horaReservasAuditorio int(1) NOT NULL,
    horaReservasSalaReunioes int(1) NOT NULL,
    password VARCHAR(32) NOT NULL,
    idTipoUtilizador INT NOT NULL,
    FOREIGN KEY (idTipoUtilizador) REFERENCES TiposUtilizadores(id)
);
 
CREATE TABLE TiposTickets (
    id INT(1) PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL
);
 
CREATE TABLE EstadosTickets (
    id INT(1) PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL
);
 
CREATE TABLE Tickets (
    id INT(4) PRIMARY KEY AUTO_INCREMENT,
    idTipoTicket INT(1) NOT NULL,
    idEstadoTicket INT(1) NOT NULL,
    idUtilizador INT(4) NOT NULL, -- quem cria
    idUtilizadorResponsavel(4) INT NOT NULL, -- responsável pelo ticket
    datahora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    dataReserva DATE NULL,
    descricao TEXT NOT NULL,
    ativo INT(1) NOT NULL,
    FOREIGN KEY (idTipoTicket) REFERENCES TiposTickets(id),
    FOREIGN KEY (idEstadoTicket) REFERENCES EstadosTickets(id),
    FOREIGN KEY (idUtilizador) REFERENCES Utilizadores(id),
    FOREIGN KEY (idUtilizadorResponsavel) REFERENCES Utilizadores(id)
);
 
CREATE TABLE EstadosContratos (
    id INT(1) PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL
);
 
CREATE TABLE TiposContratos (
    id INT(1) PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL,
    Mensalidade float NOT NULL
);
 
CREATE TABLE Contratos (
    id INT(4) PRIMARY KEY AUTO_INCREMENT,
    dataCriacao DATE NOT NULL,
    dataInicio DATE NOT NULL,
    dataFim DATE NOT NULL,
    idEstadoContrato INT (1) NOT NULL,
    idUtilizador INT (4) NOT NULL,
    idTipoContrato INT (1) NOT NULL,
    ativo INT(1) NOT NULL,
    FOREIGN KEY (idUtilizador) REFERENCES Utilizadores(id),
    FOREIGN KEY (idEstadoContrato) REFERENCES EstadosContratos(id),
    FOREIGN KEY (idTipoContrato) REFERENCES TiposContratos(id)
);
 
CREATE TABLE Pagamentos (
    id INT(4) PRIMARY KEY AUTO_INCREMENT,
    valor INT NOT NULL,
    comprovativo_pdf varchar(64) NOT NULL,
    datahora DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    mes INT(1) NOT NULL,
    idUtilizador INT (4) NOT NULL,
    idTipoContrato INT (1) NOT NULL,
    FOREIGN KEY (idUtilizador) REFERENCES Utilizadores(id),
    FOREIGN KEY (idTipoContrato) REFERENCES TiposContratos(id)
);
 

CREATE TABLE codigoRegistos(
    id INT(1) PRIMARY KEY AUTO_INCREMENT,
    codigo text not null,
    idTipoUtilizador INT(1) NOT NULL,
    FOREIGN KEY (idTipoUtilizador) REFERENCES TiposUtilizadores(id)
);

CREATE TABLE resets(){
    id INT PRIMARY KEY AUTO_INCREMENT,
    ultimo_reset DATE NOT NULL
}


INSERT INTO resets(ultimo_reset) VALUE (CURDATE());
-- Inserir tipos de utilizadores
INSERT INTO TiposUtilizadores(nome) VALUES
('Empreendedor'),
('Equipa Incubadora'),
('Administrador'),
('Outros');
 
-- Inserir utilizadores
INSERT INTO Utilizadores(nome, email, password, idTipoUtilizador) VALUES
('Ana Silva', 'ana@empresa.com', 'senha123', 1),
('Carlos Torres', 'carlos@incubadora.com', 'seguro456', 2),
('Joana Admin', 'admin@plataforma.com', 'admin789', 3);
 
-- Inserir tipos de tickets
INSERT INTO TiposTickets(nome) VALUES
('Reserva de Espaço'),
('Apoio Técnico'),
('Dúvidas Administrativas');
 
-- Inserir estados de tickets
INSERT INTO EstadosTickets(nome) VALUES
('Aberto'),
('Em Processo'),
('Resolvido'),
('Fechado');
 
-- Inserir estados de contratos
INSERT INTO EstadosContratos(nome) VALUES
('Ativo'),
('Expirado'),
('Cancelado');
 
-- Inserir tipos de contratos
INSERT INTO TiposContratos(nome,Mensalidade) VALUES
('Incubação Física',24.60),
('Incubação Virtual',18.45),
('Gabinete',61.50),
('Domicilio Fiscal',18.45)
  
-- Inserir contratos
INSERT INTO contratos(dataCriacao, dataInicio, dataFim, idEstadoContrato, idUtilizador, idTipoContrato) VALUES
('2024-01-01', '2024-02-01', '2025-01-31', 1, 1, 1),
('2023-03-10', '2023-04-01', '2024-03-31', 2, 2, 2);

 
-- Inserir pagamentos
INSERT INTO Pagamentos(valor, comprovativo_pdf, datahora, mes, idUtilizador, idTipoContrato) VALUES
(100, NULL, '2024-05-01 09:30:00', 5, 1, 1),
(100, NULL, '2024-06-01 10:15:00', 6, 1, 1);
 
-- Inserir tickets com o administrador (id = 3) como responsável
INSERT INTO Tickets(idTipoTicket, idEstadoTicket, idUtilizador, idUtilizadorResponsavel, descricao) VALUES
(1, 1, 1, 3, 'Reserva de espaço para reunião'),
(2, 2, 2, 3, 'Solicitação de apoio técnico no servidor'),
(3, 1, 1, 3, 'Dúvida sobre o pagamento do contrato');

INSERT INTO codigoRegistos(codigo, idTipoUtilizador) VALUES ("COD-123-E" ,1);
INSERT INTO codigoRegistos(codigo, idTipoUtilizador) VALUES ("COD-223-E" ,2);
INSERT INTO codigoRegistos(codigo, idTipoUtilizador) VALUES ("COD-323-A" ,3);
INSERT INTO codigoRegistos(codigo, idTipoUtilizador) VALUES ("COD-423-E" ,4);