<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Squadre extends CI_Controller {

	public function index()
	{

		$template = array(
			'table_open'            => '<table border="1" id="tableSquadre" cellpadding="4" cellspacing="0">',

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
		$this->table->set_template($template);

		$this->load->library('calendar');

		$data['calendar']= $this->calendar->generate();
		$data['sqlresult']= "";
	//   $this->table->set_heading($c4 );
		$c100 =  array('Canc'	, 'Edita',' nome ' , 'campionat0' , 'logo','commento','squadra', 'Val Num','Cod Diretta', 'num' , 'tipologia'		);

		$top =  array('Squadra'	, 'Campionato',' Giocate ' , '- Last5 / max(15) - ' , '- Last10 / max(30)-'		);
		$this->table->set_heading($c100 );
		$this->load->database();
		$this->load->model('Squadre_model','squadre');	
			
		$weakTeam =$this->squadre->ViewSquadre();	

		$data['squadre'] 			=  $this->table->generate($weakTeam[0]);
		$data['numero'] 			= ":  " . $weakTeam[1];
		$data['tipologia_squadre']	= $this->squadre->select_drop_menu_squadre();

		$this->table->set_heading($c100 );
		$weakTeam =$this->squadre->ViewOtherTeam('Serie A');	
		$data['squadreA'] =   $this->table->generate($weakTeam[0]);
		$data['numeroSquadreA'] = ":  " . $weakTeam[1];

		$this->table->set_heading($c100 );
		$weakTeam =$this->squadre->ViewOtherTeam('[Svezia / AllSveskan]');	
		$data['squadreSvezia'] =   $this->table->generate($weakTeam[0]);
		$data['numeroSvezia'] = ":  " . $weakTeam[1];

		$this->table->set_heading($c100 );
		$weakTeam =$this->squadre->ViewOtherTeam('Serie B');	
		$data['squadreSerieB'] =   $this->table->generate($weakTeam[0]);
		$data['numeroSquadreB'] = ":  " . $weakTeam[1];


		$this->table->set_heading($c100 );
		$weakTeam =$this->squadre->ViewOtherTeam('[Japan / J1]');	
		$data['squadreSerieJ1'] =   $this->table->generate($weakTeam[0]);
		$data['numeroSquadreJ1'] = ":  " . $weakTeam[1];

		$this->table->set_heading($c100 );
		$weakTeam =$this->squadre->ViewOtherTeam('[Germania / Bundesliga]');	
		$data['squadreSerieDE'] =   $this->table->generate($weakTeam[0]);
		$data['numeroSquadreDE'] = ":  " . $weakTeam[1];


		$this->table->set_heading($c100 );
		$weakTeam =$this->squadre->ViewOtherTeam('[Francia / Ligue 1]');	
		$data['squadreSerieFR'] =   $this->table->generate($weakTeam[0]);
		$data['numeroSquadreFR'] = ":  " . $weakTeam[1];

		

		$this->table->set_heading($top);
		$tb = 	$this->squadre->ViewTopTeam();
		$data['TopTeam']=  $this->table->generate($tb );	

		$top =  array('Squadra'	, 'Campionato',' partite  ' , '-Media Gol  - ' 	);


			$this->table->set_heading($top);
			$tb = 	$this->squadre->ViewOver25();
			$data['TopOver25']=  $this->table->generate($tb );	

				
		

	//	$this->load->view( 'SquadreView', $data  );
		$this->load->view( './boot4/SquadreView', $data  );

	}


	public function delete(){

		$id = $_GET['id']	;

		$this->load->database();
		$this->load->model('squadre_model','squadre');
		$this->squadre->delete($id);
		$this->index();

	}

	public function new() {

	/*
		carica la pagina del form dei commenti
	*/

		$this->load->view('commentiEdit');
	}


	public function edit (){
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');

		$id  = $_GET['id'];
		$this->load->database();
		$this->load->model('squadre_model','squadre');
		$res = $this->squadre->edit($id);

	//$data = $res[0];
		$data['idnew_table']= $res[0][0]['idnew_table'];
		$data['squadra_nome']= $res[0][0]['squadra_nome'];	

		$data['squadra_campionato']= $res[0][0]['squadra_campionato'];		

		$data['squadraScommessa']= $res[0][0]['squadraScommessa'];
		$data['TipologiaSquadra']= $res[0][0]['TipologiaSquadra'];

		$data['cod_diretta_it']= $res[0][0]['cod_diretta_it'];
		$data['squadra_valore']= $res[0][0]['squadra_valore'];

		$data['squadra']= $res[0][0]['squadra'];
		$data['squadra_note']= $res[0][0]['squadra_note'];
		$data['SquadraImmagine']=$res[0][0]['squadraImmagine'];

		$data['squadra_modulo']=$res[0][0]['squadra_modulo'];

		$this->load->view('SquadreEditView' , $data );
          //$this->index();
	}

	public function insertSquadreDeboli(){

		$this->load->library('calendar');		
		$data['calendar']= $this->calendar->generate();

		$this->load->database();
		$this->load->model('Squadre_model','squadre');		
		$this->squadre->insert_squadre();	

	// vai 
		$this->index();

	}


	public function save_update ()   {

		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->form_validation->set_rules('squadra_nome', 'Nome della squadra', 'required');

		if ($this->form_validation->run() == FALSE)
		{
			$this->load->view('SquadreView');
		}
		else
		{

			$this->load->database();
			$this->load->model('squadre_model','squadre');
			$this->squadre->update_squadre();

			//$this->load->view('formsuccess');

			$this->index();
		}
	}

}
