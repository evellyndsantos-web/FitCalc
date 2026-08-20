<?php
// IDENTIFICAR QUAIS SÃO OS ARQUIVOS QUE
// DEVERÃO SER EXECUTADO AUTOMATICAMENTE ENQUANTO EU ULIITZAR
// O SITE
namespace Model;

// USANDO AS CREDENCIAIS (PRECISA INFORMAR ONDE ELAS ESTÃO NÉ)
// DIR = DIRETÓRIO (QUAL É O LOCAL? QUAL É A PASTA? QUAL É O CAMINHO?)
require_once __DIR__ . "/../Config/configuration.php";

use PDO;
use PDOException;

//CONEXÃO COM BANCO DE DADOS 
class Connection {
//**
// 1° DEFINIR UM ATRIBUTO RESPONÁVEL POR:
// CONTER A CONEXÃO COM BANCO DE DADOS (ESTABELECER A CONEXÃO COM FITCALC NO MYSQL)
// A) SE A CONEXÃO EXISTIR, ENTRE NO BANCO 
// B) SE A CONEXÃO NÃO EXISTIR, CRIE E ULTILIZE AS CREDENCIAIS DE ACESSO */

/**
 * STATIC SIGNIFICA "ESTÁTICO", OU SEJA:
 * TODA FUNÇÃO OU ATRIBUTO QUE CONTENHA ESSA PALAVRA NÃO IRÁ SOFRE ALTERAÇÕES
 * EXTERNAS, SERÁ APENAS RESPONSÁVEL POR UMA ÚNICA TAREFA UTILITÁRIA.
 */

private static $stmt;

public static function getInstance(): PDO
 {
    try {
        if (empty(self:: $stmt)){
            self::$stmt = new PDO("mysql:host=". DB_HOST . ";port=". DB_PORT . ";dbnome=" . DB_NAME . "", DB_USER, DB_PASSWORD);
        }
    } catch (PDOException $erro) {
        // Finalize qualquer tenatativa de conexão com a seguinte mensagem:
        die ("Erro na conexão" . $erro->getMessage());
    }

    return self::$stmt;
}

}
