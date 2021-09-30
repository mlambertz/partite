<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Neurone extends CI_Controller {




    /* TODO 

    devi fare questo  io lo cancellerei   senza problemi14:22   14:22  14:22 10 April 2021 (Saturday)


    */

    public function index()
    {
        $template = array(
         'table_open'            => '<table border="0" id="tableRisultati" cellpadding="4" cellspacing="0">',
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
        $this->load->model('neurone_model', 'analisi');

        if (isset($_POST['like'])) {
          $l =$_POST['like'] ;

     } else 
     {
         $l = null ;
     }


        switch ($l) {
        case 'assenti':
            $t = "Risultati delle partite (ancora) mancanti" ;
            break;

        case "ITALIA 0 I DIVISIONE":
            $t = "ITALIA 0 I DIVISIONE / Serie A ";
            break;
        case "ITALIA 0 II DIVISIONE":
            $t = "ITALIA 0 II DIVISIONE" ;
            break;
        case "GERMANIA 0 I DIVISIONE":
            $t = "GERMANIA 0 I DIVISIONE" ;
            break;
        case "SPAGNA 0 I DIVISIONE":
            $t = "SPAGNA 0 I DIVISIONE" ;
            break;
        case "FRANCIA 0 I DIVISIONE":
            $t = "FRANCIA 0 I DIVISIONE" ;
            break;
        case "EUROPA 0 CHAMPIONS LEAGUE":
            $t = "EUROPA 0 CHAMPIONS LEAGUE" ;
            break;
        case "EUROPA 0 EUROPA LEAGUE":
            $t = "EUROPA 0 EUROPA LEAGUE" ;
            break ;
        case "AUSTRIA 0 I DIVISIONE":
            $t = "AUSTRIA 0 I DIVISIONE" ;
            break ;
        case "MONDO 0QUALIFICAZIONI MONDIAL":
            $t = "MONDO 0QUALIFICAZIONI MONDIAL" ;
            break ;
        default:
            $t = "tutti";       

     }

        $query = $this->analisi->get_last_ten_entries($l);
        $c100 =  array('evento', 'data evento ',' Squadra A' , 'Squadra B ' , 'Scelta');
        $this->table->set_heading($c100);
        $this->table->set_template($template);
        $Commenti=this->table->generate($query);
        $data['Commenti'] = $Commenti  ;
        $data['Commentitesto'] =   $t   ;

        $this->load->library('neuronelogica');
        $s = $this->neuronelogica->SquadraA('Roma');
        $data['neu']= "adfadfsadfasdfasdf" ; 
         $this->load->view('neuroneView', $data);
    }

    public function delete(){
    $this->load->database();
    $this->load->model('neurone_model','analisi');
    //	$this->commenti->testi = $this->input->post('testi');
    //	$this->commenti->commenti = $this->input->post('commenti'); 
    //	$this->commenti->id = 10 ;
    $this->analisi->delete();
    $this->index();
    }

    	/*
    	Tutti gli id che hanno un commento 
    */
    	public function ajaxanalisidel(){
    		$this->load->database();
    		$this->load->model('neurone_model','analisi');
    		$delid =		$_POST['delid'];
    		$this->analisi->delete_ajax($delid );
    			//echo  "id cancellato " .$delid ;
    		echo       "success" ;
    	}
    /*
    	Tutti gli id che hanno un commento 
    */
    	public function ajaxanalisi(){
    	  	$this->load->database();
    	  	$this->load->model('neurone_model','analisi');		
    	  	$this->analisi->get_ajax_allanalsi();
    	 }
    	public function ajaxcommento(){
    		$this->load->database();
    		$this->load->model('neurone_model','analisi');
    		$id = $_POST['id'];
    		$this->analisi->get_ajax_comment($id );
    	}
    	public function ajax_segni_scelti(){
    		$this->load->database();
    		$this->load->model('neurone_model','analisi');
    		$this->analisi->get_ajax_segni();
    	}
    	public function Neurologic(){

    		$a = new Neurone();
    		
    		$z = new Squadra("juve"); 

    		echo 	$z->nomeSquadra;

    		$a->SquadraA("Lazio");

    		echo $a->getnome() ; 
    		$a->set_golfatti( 10 ) ;
    		$a->set_golsubiti(4 ) ; 
    		$a->set_partiteVinte(20);
    		echo $a->getCalcolo();

    		$b= new Neurone(); 

    		$b->SquadraB("Roma");
    		echo  $b->getNome();
    		$b->set_golfatti(10 ) ;
    		$b->set_golsubiti(15 ) ; 
    		$b->set_partiteVinte(4);
    		echo $b->getCalcolo()  ;
    	}
    	
    	# code...
    	
    }
    class Squadra 
    {
    	
    	public   $nomeSquadra = "" ;
    	
    public $giornate = 6 ; // ultime 6 giornate 
    public $partiteVinte  =0 ;
    public $partitePerse = 0 ;
    public $partitePareggiate = 0 ;

    public $golfatti =0 ;
    public $golsubiti =0 ;

    public function __construct( $nome  )
    {
    	# code...
    	$this->nomeSquadra = $nome ; 
    	echo $this->nomeSquadra ; 

    }

    function setNome($nome){
    	$this->nomeSquadra = $nome ;		
    }

    function getNome()
    {
    	

    	return $this->nomeSquadra ;
    }
    function  getCalcolo(){
    	$ret = $this->partiteVinte * $this->golfatti * $this->golsubiti ; 	
    	return $ret ;
    }
    function set_partiteVinte ($d ) {
    	$this->partiteVinte = $d  ;
    }
    function set_partitePerse ($d ) {
    	$this->partitePerse =$d ;
    }
    function set_partitePareggiate ($d ) {
    	$this->partitePareggiate =$d  ;
    }
    function set_golfatti($d ) {
    	$this->golfatti =$d ;
    }
    function set_golsubiti($d ) {
    	$this->golsubiti =$d ;
    }
    function get_partiteVinte (){
    	return $this->partiteVinte  ;
    }
    function get_partitePerse (){
    	return $this->partitePerse  ;
    }
    function get_partitePareggiate (){
    	return $this->partitePareggiate  ;
    }
    function get_golfatti(){
    	return $this->golfatti ;
    }
    function get_golsubiti(){
    	return $this->golsubiti ;
    }
    }


    class NeuroneLogica extends Squadra
    {

    function __construct()
    {
    	# code...
    	
    }

    public function Main  ($value='')
    {
    	
    	
    }
    public function SquadraA($nome ) {
    	$a = new Squadra($nome );
    	echo ">" . $a->nomeSquadra ; 

    }
    function SquadraB($nome ) {
    	$b = new Squadra($nome );
    }
    function NeuroneBias(){
    }
    }


    ?>
