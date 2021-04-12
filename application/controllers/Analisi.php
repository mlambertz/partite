<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Analisi extends CI_Controller {


	
public function index()
{

	
		$template = array(
			'table_open'            => '<table border="1" id="tableRisultati" cellpadding="4" cellspacing="0">',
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
		$this->load->model('analisi_model','analisi');
		
	//	$this->commenti->testi = $this->input->post('testi');
	//	$this->commenti->commenti = $this->input->post('commenti'); 
	//	$this->commenti->id = 10 ;
		if (isset($_POST['like'])) {
			$l =$_POST['like'] ;
			# code...
		}else 
		{
			$l = null ;
		}
		
		var_dump( $l)  ;
		switch ($l) {
			case 'assenti':
			$t = "Risultati delle partite (ancora) mancanti" ;
			break;
			
			
			
			case "ITALIA 0 I DIVISIONE":
			$t = "ITALIA 0 I DIVISIONE / Serie A " ;
			break ;
			case "ITALIA 0 II DIVISIONE":
			$t = "ITALIA 0 II DIVISIONE" ;
			break ;
			case "GERMANIA 0 I DIVISIONE":
			$t = "GERMANIA 0 I DIVISIONE" ;
			break ;
			case "SPAGNA 0 I DIVISIONE":
			$t = "SPAGNA 0 I DIVISIONE" ;
			break ;
			case "FRANCIA 0 I DIVISIONE":
			$t = "FRANCIA 0 I DIVISIONE" ;
			break ;
			case "EUROPA 0 CHAMPIONS LEAGUE":
			$t = "EUROPA 0 CHAMPIONS LEAGUE" ;
			break ;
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
			break;
			
		}

		$this->load->model('squadre_model','squadre');	

		$query = $this->analisi->get_last_ten_entries($l);	
		//var_dump($query );	
		$c100 =  array('evento'	, 'data evento ',' Squadra A' , 'Squadra B ' , 'Scelta'		);
		$this->table->set_heading($c100 );
		$this->table->set_template($template);
		$Commenti=	$this->table->generate($query);
		$data['Commenti'] = $Commenti  ;	



		
		
		/* TODO 
		
		devi fare questo  metti la query  
		
		
		*/	
		
		
		
		
		$data['select'] =$this->squadre->select_drop_menu_squadre();
	
		$data['Commentitesto'] =   $t   ;
		$this->load->view('./boot4/analisiView' ,  $data  );
		//		$this->load->view('analisiView' ,  $data  );

	}

	
	public function insert_risultati(){
		$this->load->database();
		$this->load->model('analisi_model','analisi');
		$sq1  = $_POST['sq1'];
		$sq2  = $_POST['sq2'];
		$id  = $_POST['id'];
		
		$this->analisi->insert_Risutalti_ajax($sq1, $sq2, $id );
	// 	$this->index();
	}

	public function delete(){
		$this->load->database();
		$this->load->model('analisi_model','analisi');
	//	$this->commenti->testi = $this->input->post('testi');
	//	$this->commenti->commenti = $this->input->post('commenti'); 
	//	$this->commenti->id = 10 ;
		$this->analisi->delete();
		$this->index();
	}
	
		/*
		Tutti gli id che hanno un commento 
	*/
		public function ajax_analisi_del($ret){ 			

			
			$this->load->database();
			$this->load->model('analisi_model','analisi');
		    $v = 	$this->analisi->delete_ajax($ret );

		    $return =  "NonEsiste".$ret;
		   
		    if ($v){
			$return =  "SuccessDelete". $ret ;
		    }
		    	echo $return ;

		    }
		  // echo  ($v)?  "SuccessDelete" : "no success delete" ;

		
	/*
		Tutti gli id che hanno un commento 
	*/
		public function ajaxanalisi(){
			$this->load->database();
			$this->load->model('analisi_model','analisi');		
			$this->analisi->get_ajax_allanalsi();
		}
		public function ajaxcommento(){
			$this->load->database();
			$this->load->model('analisi_model','analisi');
			$id = $_POST['id'];
			$this->analisi->get_ajax_comment($id );
		}
		public function ajax_segni_scelti(){
			$this->load->database();
			$this->load->model('analisi_model','analisi');
			$this->analisi->get_ajax_segni();
		}


public function GraficaMatch($squadra1 , $squadra2 ){		

	$this->load->model('analisi_model','analisi');
		$arrSq1= 	$this->analisi->getGracioMatch($squadra1);
		$arrSq2=	$this->analisi->getGracioMatch($squadra2);
	
		foreach( $arrSq1 as $nome => $value){

				if (  $value['vittoria']===$squadra1) {
							$arrSq1[$nome]['vittoria']="<span class='green'>".$squadra1."Analiasi 179</span>";
				} 
				if ($value['vittoria']!==$squadra1){
							$arrSq1[$nome]['vittoria']="<span class='red'>".$value['vittoria']." analisi 179 </span>";
				}

				if ($value['vittoria']==="P"){
							$arrSq1[$nome]['vittoria']="<span class='yellow'> X </span>";
				}				
		}

		foreach( $arrSq2 as $nome => $value){

				if ( $value['vittoria']===$squadra2) {
				$arrSq2[$nome]['vittoria']="<span class='green'>".$squadra2."</span>";
				} 
				if ($value['vittoria']!==$squadra2){
							$arrSq2[$nome]['vittoria']="<span class='red'>".$value['vittoria']."</span>";
				}
				if ($value['vittoria']==="P"){
							$arrSq2[$nome]['vittoria']="<span class='yellow'> X </span>";
				}	
				
		}	}

	}
