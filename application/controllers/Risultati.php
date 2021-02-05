<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Risultati extends CI_Controller {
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
		$this->load->model('risultati_model','analisi');
		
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
		
		
		switch ($l) {
			case 'assenti':
			$t = "Risultati delle partite (ancora) mancanti" ;
			break;
			
			
			
			case "[Italy / Serie A]":
			$t = "[Italy / Serie A]" ;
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
			$t = "[Italy / Serie A]";
			break;
			
		}



		

		$query = $this->analisi->risultatiRegistrati($l);	
		//var_dump($query );	
		$c100 =  array('evento'	, 'data evento ',' Squadra A' , 'Squadra B ' , 'Scelta'		);
		$this->table->set_heading($c100 );
		$this->table->set_template($template);
		$Commenti=	$this->table->generate($query);
		$data['Commenti'] = $Commenti  ;		
		$data['Commentitesto'] =   "Divisione:  " . $l   ;
		$this->load->view('risultatiView' ,  $data  );
	}


}
