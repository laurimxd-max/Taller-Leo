<?php
require_once __DIR__.'/Model.php';
class Travel extends Model {
    public function all(){
        $stmt = $this->db->query('SELECT * FROM viajes ORDER BY fecha_salida');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function find($id){
        $stmt = $this->db->prepare('SELECT * FROM viajes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
