<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Calendario extends CI_Controller 
{
    public function index()
    {

        $this->load->database();
        $this->load->model('Squadre_model','squadre');      
        $data['tipologia_squadre']  = $this->squadre->select_drop_menu_squadre();
        

        $this->load->view("./boot4/InserimentoCalendarioView", $data );

        
    }







}
