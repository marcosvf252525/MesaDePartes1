<?php

//TODO:Inicia la session (si no esta iniciada)
session_start();
/* TODO:Definicion de la clase Conectar */
class Conectar
{
    /* TODO: Propiedad protegida para almacenar la conexion de la base de datos */
    protected $dbh;

    /* TODO: metodo para establecer la conexion con la base de datos */
    protected function conexion()
    {
        try {
            /* TODO: intenta establecer la conexion utilizando PDO */
            $conectar = $this->dbh = new PDO("mysql:local=localhost;dbname=mesadepartes", "root", "");
            return $conectar;
        } catch (Exception $e) {
            /* TODO: en caso de error imprimi un mensaje y termina el script */
            print "error BD:" . $e->getMessage() . "<br>";
            die();
        }
    }

    /* TODO: metodo para establecer el juego de caracteres a UTF8 */
    public function set_names()
    {
        return $this->dbh->query("SET NAMES 'utf8'");
    }

    /* TODO: Metodo estatico que devuelve la ruta base del proyecto */
    public static function ruta()
    {
        return "http://localhost/MesaDePartes/";
    }
}
