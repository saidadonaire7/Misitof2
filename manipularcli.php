<?php
require_once 'conexionf2.php';

class modificarcliente {

    // Método para obtener el total de registros de la tabla
    public static function totalRegistros() {
        try {
            $con = conexion::conectar();
            $stmt = $con->prepare("SELECT COUNT(*) as total FROM cliente");
            $stmt->execute();
            $res = $stmt->fetch(PDO::FETCH_OBJ);
            return $res ? (int)$res->total : 0;
        } catch (PDOException $e) {
            return 0;
        }
    }

    // Método para obtener los clientes paginados
    public static function limitRegistros($inicio, $porPagina) {
        try {
            $con = conexion::conectar();
            $stmt = $con->prepare("SELECT * FROM cliente LIMIT :inicio, :porpagina");
            $stmt->bindValue(':inicio', (int)$inicio, PDO::PARAM_INT);
            $stmt->bindValue(':porpagina', (int)$porPagina, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return [];
        }
    }
}
