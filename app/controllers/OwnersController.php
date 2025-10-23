<?php
class OwnersController extends Controller {
    public function index(){ $this->requireRole(['admin','assistant','secretary']); $data=(new Owner())->all(); $this->view('owners/index', ['owners'=>$data]); }
    public function create(){
        $this->requireRole(['admin','assistant','secretary']);
        if($this->isPost()){
            $this->checkCsrf();
            (new Owner())->create($_POST);
            $this->redirect('owners/index');
        }
        $this->view('owners/create',['csrf'=>$this->csrfToken()]);
    }
    public function edit($id){
        $this->requireRole(['admin','assistant','secretary']);
        $model = new Owner();
        if($this->isPost()){
            $this->checkCsrf();
            $model->update($id,$_POST); $this->redirect('owners/index');
        }
        $this->view('owners/edit',['owner'=>$model->find($id),'csrf'=>$this->csrfToken()]);
    }
    public function delete($id){
        $this->requireRole(['admin','assistant','secretary']);
        (new Owner())->delete($id); $this->redirect('owners/index');
    }
}
