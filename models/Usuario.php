<?php

/* Modelo de usuarios (tabla tm_usuario) */
class Usuario extends Conectar
{
    /* Registra un nuevo usuario. La contraseña se guarda cifrada con password_hash (bcrypt), nunca en texto plano. */
    public function registrar_usuario($usu_nomape, $usu_correo, $usu_pass)
    {
        $conectar = parent::conexion();

        $sql = "INSERT INTO tm_usuario (usu_nomape, usu_correo, usu_pass)
                VALUES (?, ?, ?)";

        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $usu_nomape);
        $stmt->bindValue(2, $usu_correo);
        $stmt->bindValue(3, password_hash($usu_pass, PASSWORD_DEFAULT));
        return $stmt->execute();
    }

    /* Busca un usuario por su correo (consulta preparada: protegida contra inyección SQL) */
    public function get_usuario_correo($usu_correo)
    {
        $conectar = parent::conexion();

        $sql = "SELECT usu_id, usu_nomape, usu_correo, usu_pass
                FROM tm_usuario
                WHERE usu_correo = ?
                LIMIT 1";

        $stmt = $conectar->prepare($sql);
        $stmt->bindValue(1, $usu_correo);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* Verifica correo y contraseña. Devuelve los datos del usuario (sin la contraseña) o null si no coinciden. */
    public function login($usu_correo, $usu_pass)
    {
        $datos = $this->get_usuario_correo($usu_correo);
        if (count($datos) === 0) {
            return null;
        }

        $usuario = $datos[0];
        if (!password_verify($usu_pass, $usuario['usu_pass'])) {
            return null;
        }

        unset($usuario['usu_pass']);
        return $usuario;
    }
}
