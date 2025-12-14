<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->database();
        $this->load->library('session'); 
        $this->load->model('user_model');

    }

    public function index() {
        log_message('info', 'index login called'); // ✅ log step start
        $this->load->view('login_view');
    }

    public function all_users() {
        $datum = $this->user_model->get_all_users();
        foreach($datum as $data) {
            var_dump($data);
        }
    }

    public function authenticate() {        
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('login_view');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            log_message('info', 'Authenticate called with payload: ' . $username . ', ' . $password); // ✅ log step start

            if ($this->user_model->login($username, $password)) {
                log_message('info', 'sign in success ' . $username . ', ' . $password); // ✅ log step start
                $this->session->set_userdata('username', $username);
                log_message('info', 'redirecting to home' . $username . ', ' . $password); // ✅ log step start
                redirect('home');
            } else {
                log_message('info', 'sign in failed ' . $username . ', ' . $password); // ✅ log step start
                $data['error'] = 'Invalid username or password';
                $this->load->view('login_view', $data);
            }
        }
    }

    public function logout() {
        $this->session->unset_userdata('username');
        $this->session->sess_destroy();
        redirect('login');
    }
}