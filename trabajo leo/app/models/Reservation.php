<?php
require_once __DIR__.'/Model.php';
class Reservation extends Model {
    public function create($usuario_id, $viaje_id, $asientos){
        $this->db->beginTransaction();
        try{
            $stmt = $this->db->prepare('INSERT INTO reservas (usuario_id, viaje_id, asientos_reservados) VALUES (?,?,?)');
            $stmt->execute([$usuario_id, $viaje_id, $asientos]);
            $stmt2 = $this->db->prepare('UPDATE viajes SET asientos_disponibles = asientos_disponibles - ? WHERE id = ? AND asientos_disponibles >= ?');
            $stmt2->execute([$asientos,$viaje_id,$asientos]);
            if($stmt2->rowCount()===0) throw new Exception('No hay asientos disponibles');
            $this->db->commit();
            return true;
        }catch(Exception $e){
            $this->db->rollBack();
            return $e->getMessage();
        }
    }
    public function forUser($user_id){
        $stmt = $this->db->prepare('SELECT r.*, v.codigo, v.origen, v.destino, v.fecha_salida FROM reservas r JOIN viajes v ON r.viaje_id = v.id WHERE r.usuario_id = ? ORDER BY r.creado_en DESC');
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
