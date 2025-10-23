<?php
class AppointmentsController extends Controller {
    public function index(){ $this->requireRole(['admin','assistant','secretary']); $data=(new Appointment())->all(); $this->view('appointments/index',['appointments'=>$data]); }
    public function create(){
        $this->requireRole(['admin','assistant','secretary']);
        $owners = (new Owner())->all();
        $pets = (new Pet())->all();
        $services = Database::getInstance()->query('SELECT * FROM services')->fetchAll();
        if($this->isPost()){
            $this->checkCsrf();
            (new Appointment())->create($_POST); $this->redirect('appointments/index');
        }
        $this->view('appointments/create',['owners'=>$owners,'pets'=>$pets,'services'=>$services,'csrf'=>$this->csrfToken()]);
    }
    public function edit($id){
        $this->requireRole(['admin','assistant','secretary']);
        $model = new Appointment();
        $owners = (new Owner())->all();
        $pets = (new Pet())->all();
        $services = Database::getInstance()->query('SELECT * FROM services')->fetchAll();
        if($this->isPost()){
            $this->checkCsrf();
            $model->update($id,$_POST); $this->redirect('appointments/index');
        }
        $this->view('appointments/edit',['appointment'=>$model->find($id),'owners'=>$owners,'pets'=>$pets,'services'=>$services,'csrf'=>$this->csrfToken()]);
    }
    public function delete($id){
        $this->requireRole(['admin','assistant','secretary']);
        (new Appointment())->delete($id); $this->redirect('appointments/index');
    }
}
