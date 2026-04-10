CREATE DATABASE copa_db;
USE copa_db;

CREATE TABLE selecoes (
	id_selecao INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    grupo VARCHAR(100) NOT NULL,
    titulos INT NOT NULL,
    data_criacao VARCHAR(100) NOT NULL
);

SELECT * FROM selecoes;