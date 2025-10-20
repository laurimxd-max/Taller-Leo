<?php
require_once __DIR__.'/Model.php';
class User extends Model {
    public function findByEmail($email){
        $stmt = $this->db->prepare('SELECT u.*, r.nombre as rol FROM usuarios u JOIN roles r ON u.rol_id=r.id WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function findById($id){
        $stmt = $this->db->prepare('SELECT u.*, r.nombre as rol FROM usuarios u JOIN roles r ON u.rol_id=r.id WHERE u.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
