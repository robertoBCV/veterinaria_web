<?php
class AdminController extends Controller {
    public function dashboard(){
        $this->requireRole(['admin','assistant','secretary']);
        $db = Database::getInstance();
        $stats = [
            'owners'=>$db->query('SELECT COUNT(*) c FROM owners')->fetch()['c'],
            'pets'=>$db->query('SELECT COUNT(*) c FROM pets')->fetch()['c'],
            'appointments'=>$db->query('SELECT COUNT(*) c FROM appointments')->fetch()['c'],
            'users'=>$db->query('SELECT COUNT(*) c FROM users')->fetch()['c'],
        ];
        $this->view('admin/dashboard',['stats'=>$stats]);
    }
}
