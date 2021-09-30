<?php
defined('BASEPATH') OR exit('No direct script access allowed');

error_reporting(E_ERROR | E_WARNING | E_PARSE);

class Grafico extends CI_Controller 
    {


    /**
    Roma      22 February 2021 (Monday)/06/2020
    TODO:       questo  è un esempio di highchart con un file 
    in formvato csv  virgolamobile  e i dati possono essere scritti
    sul file e poiproposti ad highchrat
      */

    public function index10()
    {
        $data['file']="http://localhost/scommesse/squadre.csv";
        $this->load->view('/boot4/GraficoView', $data);
    }

    public function truncate() 
    {
        $this->load->database();
        $ret = null ;         

        $param=  ltrim($squadra); 
        $param = rtrim($param);

        $sql = "truncate schedine.Grafico";
        $this->db->query($sql); // $data included 3 param and binding & query to db    
    }



    public function add($squadra)
    {

        $this->load->database();
        $ret = null;          
        $param=  ltrim($squadra); 
        $param = rtrim($param);
        $sql = "CALL schedine.AggiungiSquadraM5('{$param}')";
        $this->db->query($sql); // $data included 3 param and binding & query to db

    }


    public function del($squadra) 
    {

        $this->load->database();
        $ret = null;    
        $param =  ltrim($squadra); 
        $param = rtrim($param);
        $sql = "delete from Grafico where squadre = '{$param}'";
        $this->db->query($sql); // $data included 3 param and binding & query to db
        echo "cancellato "  . $squadra ;
    }



    /*

        Roma      22 February 2021 (Monday) 
        TODO:       this

        Dati raccolti dal database con 4 select al vole e messe in grafico
        se non vengono messe 

    */


    public function index()
    {
        echo $squadra;
        /*
        
            Roma      this/06/2020
            TODO:       this
        
            Commento php
        
        */
            $template = array(
                    'table_open'            => '<table id="datatable" border="0" cellpadding="4" cellspacing="0">',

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
        
            $this->load->library('table');
            $this->load->database();
            $this->load->model('Grafico_model', 'grafico');  
            $tabella = $this->grafico->select_grafico_squadre();
            $data['datiSquadre'] =  $tabella;
            $this->load->view('/boot4/GraficoTable', $data);
    }

    public function index2()
    {

        $template = array(
                'table_open'            => '<table id="datatable" border="0" cellpadding="4" cellspacing="0">',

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
    
        $this->load->library('table');
        $this->load->model('Config_model', 'cfg');   
        $query = $this->cfg->HighChart();

        $c100 =  array('Data'   , 'Roma','Atalanta' );
        $this->table->set_heading($c100);
        $this->table->set_template($template);
        $data['datiSquadre'] =  $this->table->generate($query);
        $this->load->view('/boot4/GraficoTable', $data);
    }

}