<?php
class Pet {
    private PDO $db;
    public function __construct(){ $this->db = Database::getInstance(); }
    public function all(){
        return $this->db->query('SELECT p.*, o.name AS owner_name FROM pets p JOIN owners o ON o.id=p.owner_id ORDER BY p.id DESC')->fetchAll();
    }
    public function find($id){
        $st = $this->db->prepare('SELECT * FROM pets WHERE id=?'); $st->execute([$id]); return $st->fetch();
    }
    public function create($data){
        $st = $this->db->prepare('INSERT INTO pets (owner_id, name, species, breed, sex, birthdate) VALUES (?,?,?,?,?,?)');
        $st->execute([$data['owner_id'],$data['name'],$data['species'],$data['breed'],$data['sex'],$data['birthdate']]);
        return $this->db->lastInsertId();
    }
    public function update($id,$data){
        $st = $this->db->prepare('UPDATE pets SET owner_id=?, name=?, species=?, breed=?, sex=?, birthdate=? WHERE id=?');
        return $st->execute([$data['owner_id'],$data['name'],$data['species'],$data['breed'],$data['sex'],$data['birthdate'],$id]);
    }
    public function delete($id){
        $st = $this->db->prepare('DELETE FROM pets WHERE id=?');
        return $st->execute([$id]);
    }
    public function byOwner($ownerId){
        $st = $this->db->prepare('SELECT * FROM pets WHERE owner_id=?'); $st->execute([$ownerId]); return $st->fetchAll();
    }
}
