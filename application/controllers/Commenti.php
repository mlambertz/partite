<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Commenti extends CI_Controller {
    
    public function index() {
        $template = array(
            'table_open'            => '<table id="tablecommenti" border="0" cellpadding="4" cellspacing="0">',

            'thead_open'            => '<thead>',
            'thead_close'           => '</thead>',

            'heading_row_start'     => '<tr>',
            'heading_row_end'       => '</tr>',
            'heading_cell_start'    => '<th>',
            'heading_cell_end'      => '</th>',

            'tbody_open'            => '<tbody>',
            'tbody_close'           => '</tbody>',

            'row_start'             => '<tr class=lightgrey>',
            'row_end'               => '</tr>',
            'cell_start'            => '<td>',
            'cell_end'              => '</td>',

            'row_alt_start'         => '<tr class=white>',
            'row_alt_end'           => '</tr>',
            'cell_alt_start'        => '<td>',
            'cell_alt_end'          => '</td>',

            'table_close'           => '</table>'
        );

        $this->load->library('calendar');       
        $data['calendar']= $this->calendar->generate();
        $this->load->library('table');
        
        $this->load->database();
        $this->load->model('commenti_model', 'commenti');
    

    
        $query = $this->commenti->get_last_ten_entries();   
        
        $c0 =  array('squadra','cmd', 'data', 'commento', 'Desc Breve', 'tipologia');

        $this->table->set_heading ($c0 );
        $this->table->set_template($template);
        $Commenti=  $this->table->generate($query);

        $data['Commenti'] = $Commenti  ;
        
        $data['Commentitesto'] =  "Commenti, domande argomenti, clicca per filtrare  "  ;

        $this->load->view ('./boot4/commentiView', $data  );
    }


    public function insert(){

        $this->load->database();
        $this->load->model('commenti_model','commenti');   
        $this->commenti->insert_commenti();

        $this->index();

    }

public function delete(){

        $this->load->database();
        $this->load->model('commenti_model','commenti');

    //  $this->commenti->testi = $this->input->post('testi');
    //  $this->commenti->commenti = $this->input->post('commenti'); 
    //  $this->commenti->id = 10 ;
        $this->commenti->delete();

        $this->index();
    }


 public function update(){

    $commenti =  new stdClass;    
    $this->load->database();

    $commenti->testi =  $_POST['testi'];
    $commenti->commento =   $_POST['commento'];
    $commenti->data =   $_POST['data'];
    $commenti->advise=  $_POST['advise'];
    $commenti->squadra =    $_POST['squadra'];
    $this->db->where('idcommenti', $_POST['idcommenti']);
    $this->db->update('commenti', $commenti);
     this->index();        

    }

public function edit_one_commenti($id){

        $this->load->database();
        $this->load->model('commenti_model', 'commenti');

    //  $this->commenti->testi = $this->input->post('testi');
    //  $this->commenti->commenti = $this->input->post('commenti'); 
    //  $this->commenti->id = 10 ;
    $ret=   $this->commenti->get_one_entries($id);

        $data['idcommenti']= $ret[0]['idcommenti'];
        $data['testi']= $ret[0]['testi'];
        $data['commento']= $ret[0]['commento'];
        $data['data']= $ret[0]['data'];
        $data['advise']= $ret[0]['advise'];
        $data['squadra']= $ret[0]['squadra'];

        $this->load->view('commentiEdit' ,  $data  );

    }
    

public function filtra(){

        $template = array(
            'table_open'            => '<table id="tablecommenti"  border="0" cellpadding="4" cellspacing="0">',

            'thead_open'            => '<thead>',
            'thead_close'           => '</thead>',

            'heading_row_start'     => '<tr>',
            'heading_row_end'       => '</tr>',
            'heading_cell_start'    => '<th>',
            'heading_cell_end'      => '</th>',

            'tbody_open'            => '<tbody>',
            'tbody_close'           => '</tbody>',

            'row_start'             => '<tr class=lightgrey>',
            'row_end'               => '</tr>',
            'cell_start'            => '<td>',
            'cell_end'              => '</td>',

            'row_alt_start'         => '<tr class=white>',
            'row_alt_end'           => '</tr>',
            'cell_alt_start'        => '<td>',
            'cell_alt_end'          => '</td>',

            'table_close'           => '</table>'
        );

        $this->load->library('calendar');       
        $data['calendar']= $this->calendar->generate();
        $this->load->library('table');
        
        $this->load->database();
        $this->load->model('commenti_model', 'commenti');
        $query = $this->commenti->filtra();
        $this->table->set_template($template);
        $Commenti=  $this->table->generate($query);
        $data['Commenti'] = $Commenti  ;        
        $data['Commentitesto'] =  "Miei commenti "  ;
        $this->load->view('./boot4/commentiView' ,  $data  );

    }
    public function new() {

        /*
            carica la pagina del form dei commenti
        */
            $this->load->view('commentiForm');

        }

    public function edit($id){
            $this->load->library('table');
            $this->load->database();
            $query = $this->db->query("SELECT *  FROM commenti ");
            $this->table->set_template($template);
            $Commenti=  $this->table->generate($query);
            $data['Commenti'] = $Commenti  ;            
            $data['Commentitesto'] =  "Miei commenti "  ;


        }
    }
