<?php
class AuthController extends Controller {
    public function login(){
        if($this->isPost()){
            $this->checkCsrf();
            $email = trim($_POST['email'] ?? '');
            $pass = $_POST['password'] ?? '';
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            if($user && password_verify($pass, $user['password_hash'])){
                $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role_key'=>$user['role_key'], 'role_name'=>$user['role_name']];
                if (in_array($user['role_key'], ['admin','assistant','secretary'])) {
                    $this->redirect('admin/dashboard');
                } else {
                    $this->redirect('home/index');
                }
            } else {
                $error = 'Credenciales inválidas';
                return $this->view('auth/login', ['error'=>$error, 'csrf'=>$this->csrfToken()]);
            }
        }
        $this->view('auth/login', ['csrf'=>$this->csrfToken()]);
    }
    public function logout(){ session_destroy(); $this->redirect('auth/login'); }
    public function register(){
        if($this->isPost()){
            $this->checkCsrf();
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'owner';
            try {
                $id = (new User())->create($name,$email,$pass,$role);
                $_SESSION['flash'] = 'Registro exitoso. Inicia sesión.';
                $this->redirect('auth/login');
            } catch(Exception $e){
                $error = $e->getMessage();
                return $this->view('auth/register', ['error'=>$error, 'csrf'=>$this->csrfToken()]);
            }
        }
        $this->view('auth/register', ['csrf'=>$this->csrfToken()]);
    }
    public function forgot(){
        if($this->isPost()){
            $this->checkCsrf();
            $email = trim($_POST['email'] ?? '');
            $db = Database::getInstance();
            $st = $db->prepare('SELECT id FROM users WHERE email=?'); $st->execute([$email]); $u=$st->fetch();
            if($u){
                $token = bin2hex(random_bytes(16));
                $st = $db->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (?,?, DATE_ADD(NOW(), INTERVAL 1 HOUR))');
                $st->execute([$u['id'],$token]);
                $msg = 'Hemos registrado tu solicitud. (Simulado) Token: ' . $token;
                return $this->view('auth/forgot', ['message'=>$msg, 'csrf'=>$this->csrfToken()]);
            } else {
                $error = 'Correo no encontrado';
                return $this->view('auth/forgot', ['error'=>$error, 'csrf'=>$this->csrfToken()]);
            }
        }
        $this->view('auth/forgot', ['csrf'=>$this->csrfToken()]);
    }
}
