<?php
class Appointment {
    private PDO $db;
    public function __construct(){ $this->db = Database::getInstance(); }
    public function all(){
        return $this->db->query('SELECT a.*, p.name AS pet_name, o.name AS owner_name, s.name AS service_name
                                 FROM appointments a
                                 JOIN pets p ON p.id=a.pet_id
                                 JOIN owners o ON o.id=a.owner_id
                                 LEFT JOIN services s ON s.id=a.service_id
                                 ORDER BY a.date_time DESC')->fetchAll();
    }
    public function find($id){
        $st = $this->db->prepare('SELECT * FROM appointments WHERE id=?'); $st->execute([$id]); return $st->fetch();
    }
    public function create($data){
        $st = $this->db->prepare('INSERT INTO appointments (owner_id, pet_id, service_id, date_time, notes, status) VALUES (?,?,?,?,?,?)');
        $st->execute([$data['owner_id'],$data['pet_id'],$data['service_id'],$data['date_time'],$data['notes'],$data['status'] ?? 'scheduled']);
        return $this->db->lastInsertId();
    }
    public function update($id,$data){
        $st = $this->db->prepare('UPDATE appointments SET owner_id=?, pet_id=?, service_id=?, date_time=?, notes=?, status=? WHERE id=?');
        return $st->execute([$data['owner_id'],$data['pet_id'],$data['service_id'],$data['date_time'],$data['notes'],$data['status'],$id]);
    }
    public function delete($id){
        $st = $this->db->prepare('DELETE FROM appointments WHERE id=?');
        return $st->execute([$id]);
    }
}
