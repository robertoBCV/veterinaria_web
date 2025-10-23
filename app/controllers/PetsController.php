<?php
class PetsController extends Controller {
    public function index(){ $this->requireRole(['admin','assistant','secretary']); $data=(new Pet())->all(); $this->view('pets/index',['pets'=>$data]); }
    public function create(){
        $this->requireRole(['admin','assistant','secretary']);
        $owners = (new Owner())->all();
        if($this->isPost()){
            $this->checkCsrf();
            (new Pet())->create($_POST); $this->redirect('pets/index');
        }
        $this->view('pets/create',['owners'=>$owners,'csrf'=>$this->csrfToken()]);
    }
    public function edit($id){
        $this->requireRole(['admin','assistant','secretary']);
        $model = new Pet();
        $owners = (new Owner())->all();
        if($this->isPost()){
            $this->checkCsrf();
            $model->update($id,$_POST); $this->redirect('pets/index');
        }
        $this->view('pets/edit',['pet'=>$model->find($id),'owners'=>$owners,'csrf'=>$this->csrfToken()]);
    }
    public function delete($id){
        $this->requireRole(['admin','assistant','secretary']);
        (new Pet())->delete($id); $this->redirect('pets/index');
    }
}
