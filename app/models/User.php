<?php
class User {
    private PDO $db;
    public function __construct(){ $this->db = Database::getInstance(); }
    public function findByEmail(string $email) {
        $st = $this->db->prepare('SELECT u.id, u.name, u.email, u.password_hash, r.role_key, r.name AS role_name
                                  FROM users u JOIN roles r ON r.id=u.role_id WHERE email=? LIMIT 1');
        $st->execute([$email]); return $st->fetch();
    }
    public function create(string $name, string $email, string $password, string $roleKey='owner') {
        $st = $this->db->prepare('SELECT id FROM roles WHERE role_key=?'); $st->execute([$roleKey]); $role = $st->fetch();
        if(!$role) throw new Exception('Rol inválido');
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $this->db->prepare('INSERT INTO users (name, email, password_hash, role_id) VALUES (?,?,?,?)');
        $st->execute([$name, $email, $hash, $role['id']]);
        return $this->db->lastInsertId();
    }
}
