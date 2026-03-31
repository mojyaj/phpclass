<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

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

    /**
     * Dashboard = T7
     * Registration Form = T2
     * Add Marathon = T5
     * Manage Runners = T7
     * Manage Marathons = T7
     */

    /**
     * Dashboard
     */
	public function index()
	{
        // save data of our current page position
        $data = ['dashboard' => true];
		$this->load->view('public/admin/dashboard', $data);
	}

    /**
     * registration_form = T2
     */
	public function registration_form() {
        // save data of our current page position
        $data = ['registration_form' => true];
	    $this->load->view('public/admin/registration_form', $data);
    }

    /**
     * add_marathon = T5
     */
    public function add_marathon() {
        $data = ['add_marathon' => true];
        $this->load->view('public/admin/add_marathon', $data);
    }

    /**
     * manage_runners = T7
     */
    public function manage_runners() {
        $data = ['manage_runners' => true];
        $this->load->view('public/admin/manage_runners', $data);
    }

    /**
     * manage_marathon = T5
     */
    public function manage_marathons() {
        $this->load->model('Race');

        $data = [
            'manage_marathons' => true,
            'races' => $this->Race->get_races()
        ];
        $this->load->view('public/admin/manage_marathons', $data);
    }

    public function add_race() {
//       exit('it works!');
        $this->load->model('Race');

        $this->Race->add_race(
            $this->input->post('txt_name'),
            $this->input->post('txt_location'),
            $this->input->post('txt_description'),
            $this->input->post('txt_date')
        );

        redirect('/admin/manage_marathons', 'refresh');
    }

//    public function update_race()
//    {
//        $this->load->model('Race');
//        $this->Race->update_race(
//            $this->input->post('txt_name'),
//            $this->input->post('txt_location'),
//            $this->input->post('txt_description'),
//            $this->input->post('txt_date')
//        );
//
//    }

    public function update_race($id)
    {
        $this->load->model('Race');
        $data['race'] = $this->Race->get_race($id);

        $this->load->view('public/admin/update_marathon', $data);
    }

    public function delete_race($id)
    {
        $this->load->model('Race');
        $this->Race->delete_race($id);

        redirect('/admin/manage_marathons', 'refresh');
    }

    public function get_race($id)
    {
        $this->load->model('Race');
        $this->Race->get_race($id);
        $data = ['race' => $id];
        //exit('Works');
        $this->load->view('public/admin/update_marathon', $data);
    }

    public function update_race_post()
    {
        $this->load->model('Race');

        $this->Race->update_race(
            $this->input->post('txt_name'),
            $this->input->post('txt_location'),
            $this->input->post('txt_description'),
            $this->input->post('txt_date'),
            $this->input->post('txt_id')
        );

        redirect('/admin/manage_marathons', 'refresh');
    }





















    /*
     * Demo Templates
    */
    public function view_1()
    {
        $this->load->view('public/admin/1');
    }

    public function view_2()
    {
        $this->load->view('public/admin/2');
    }

    public function view_3()
    {
        $this->load->view('public/admin/3');
    }

    public function view_4()
    {
        $this->load->view('public/admin/4');
    }

    public function view_5()
    {
        $this->load->view('public/admin/5');
    }

    public function view_6()
    {
        $this->load->view('public/admin/6');
    }

    public function view_7()
    {
        $this->load->view('public/admin/7');
    }
}
