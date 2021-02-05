<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Config extends CI_Controller {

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
	


	/*

	Roma    17 June 2020 (Wednesday)14:55
	TODO:		Questa funzione  ti permette di cambiare correttamente i soldi in euro


	Commento php

*/
		
public function minmax(){		
	
		$desc 		= NULL ;
		$sql1  		= $_POST['valoreMin'];
		$sql2  		= $_POST['valoreMax'];

	$this->load->database();
	$this->load->model('Config_model','ttk');
	$this->ttk->set_config_value('valoremax', $sql2,'ol');	
	$this->ttk->set_config_value('valoreMin', $sql1 , 'ok');


	echo "<a href='http://localhost/scommesse/index.php?/Welcome'>Ritorna</a>";

}

/*

	Roma   14:10 06 July 2020 (Monday)   
	
	TODO:		vengono updatate tutte le SQUADRE CHE Non sono uguali a quelle di Stanlye
	Atl Bilbao  Athletico Bilbao , Real Betis  -> Betis  , Psg paris Saint Germain
	ci sono molte altre suadre

	la procedura che si chiama Start() aggiorna tutti questi dati

	Commento php

*/


public function AggiornaEventi(){


	$this->load->database();
	$this->load->model('Config_model','ttk');
	$query  = $this->ttk->set_aggiornaNomiEventi();
	$val =    $query->result_array();
	$num =    $query->num_rows(); // numero di eventi
	echo  json_encode($val );
	return 100;


	}




	/*

	Questa funzione chiama una vista con i dati sempre riaggioranti
	delle squadre 
	  */

	public function select_drop_menu_squadre( ){

	  $query = $this->db->query("SELECT * FROM schedine.squadreOption;" );
	  $temparr =  $query->result_array();
	  $opt= null ;

	    foreach ($temparr as  $value) {
	         $opt .= "" . $value['squadre']. " ";
	    }

	  return $opt ;

	  }

	

}