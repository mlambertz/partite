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


		$this->table->set_template($template);


		$c100 =  array('id' , 'commenti'	, 'segno scelto',' Squadra A ', 'Squadra B' , 'Scelta'	, 'sec scelta'	, 'Quota');
	//	$this->table->set_heading($c100 );



		$query =  $this->analisi->get_ajax_allanalsi();

		$data['analisi'] =     $this->table->generate($query);




				
	
		
		/* TODO 
		
		devi fare questo  metti la query  
		
		
		*/		
		
		
		
	
		$this->load->view('./boot4/analisiView' ,  $data  );
		//		$this->load->view('analisiView' ,  $data  );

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
