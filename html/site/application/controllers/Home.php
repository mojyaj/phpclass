<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
	    $this->load->helper('form'); // This is required when using Code Igniters Form Builder
		$this->load->view('public/home');
	}

	// Action for hitting the "Login" button on the home page
	public function login() {
	    // Handling submit button on landing page
        $this->load->library('form_validation');

        // Setting validation rules for email field and password field
        $this->form_validation->set_rules('user_name', 'User Name', 'trim|required|valid_email'); // name="", 'ERROR Message', 'trim white spaces | required field | validate email'
        // var_dump($this->form_validation->run()); exit; // Test Validation of Email field
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false){
            // We can pass data into the 'view' example: array
            $data = ['load_error'=>true];
            $this->load->view('public/home', $data);
        }
        else{
            //-- database stuff
            $this->load->model('Member');
            //echo $this->Member->user_login;exit;
            if($this->Member->user_login($this->input->post('user_name'), $this->input->post('password'))){
                $this->load->view('public/admin/home');
            }else{
                //--bad password
                $data = ['load_error'=>true,
                    'error_message'=>'Invalid Username and/or Password'];
                $this->load->view('public/home',$data);
            }
        }

        echo "login test";
    }

    public function create() {
        // Load form validation library
        $this->load->library('form_validation');

        // Set validation for 'name'
        $this->form_validation->set_rules('name', 'Name', 'trim|required');
        // Setting validation rules for email field and password field
        $this->form_validation->set_rules('cuser_name', 'User Name', 'trim|required|valid_email'); // name="", 'ERROR Message', 'trim white spaces | required field | validate email'
        // var_dump($this->form_validation->run()); exit; // Test Validation of Email field
        $this->form_validation->set_rules('cpassword1', 'Password', 'trim|required');
        // Set password confirmation validation with ' matches[ password ] '
        $this->form_validation->set_rules('cpassword2', 'Confirm Password', 'trim|required|matches[cpassword1]');

        if ($this->form_validation->run() == false){
            // We can pass data into the 'view' example: array
            $data = ['load_error'=>true];
            $this->load->view('public/home', $data);
        }
        else{
            //-- database stuff
            $this->load->model('Member');
            //echo $this->Member->user_create;exit;
            if ( $this->Member->user_create( $this->input->post('name'), $this->input->post('cuser_name'),  $this->input->post('cpassword1') )) {

                $this->load->view('public/home');
            } else{
                //--bad password
                $data = ['load_error'=>true,
                    'error_message'=>'Invalid Username and/or Password'];
                $this->load->view('public/home',$data);
            }
        }

        echo "login test";
    }


}
