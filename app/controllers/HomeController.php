<?php
class HomeController extends Controller {
    public function index(){
        $db = Database::getInstance();
        $services = $db->query('SELECT * FROM services ORDER BY name')->fetchAll();
        if($this->isPost()){
            $this->checkCsrf();
            $o = new Owner();
            $ownerId = $o->create([
                'name'=>$_POST['owner_name'],
                'phone'=>$_POST['owner_phone'],
                'email'=>$_POST['owner_email'],
                'address'=>$_POST['owner_address']
            ]);
            $p = new Pet();
            $petId = $p->create([
                'owner_id'=>$ownerId,
                'name'=>$_POST['pet_name'],
                'species'=>$_POST['species'],
                'breed'=>$_POST['breed'],
                'sex'=>$_POST['sex'],
                'birthdate'=>$_POST['birthdate']
            ]);
            $a = new Appointment();
            $a->create([
                'owner_id'=>$ownerId,
                'pet_id'=>$petId,
                'service_id'=>$_POST['service_id'],
                'date_time'=>$_POST['date_time'],
                'notes'=>$_POST['notes'] ?? '',
                'status'=>'scheduled'
            ]);
            $_SESSION['flash'] = '¡Cita reservada! Nos pondremos en contacto contigo.';
            $this->redirect('home/index');
        }
        $this->view('home/index', ['csrf'=>$this->csrfToken(), 'services'=>$services]);
    }
}
