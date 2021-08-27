<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Powersquadra extends CI_Controller {

	//error_reporting(E_ERROR | E_WARNING );

	

	public function index($squadra){

		echo  $squadra  . "xxxxx";

	}
	public function getAjaxPower($squadra = null ){
		if ( is_null($squadra) ) {

			return  NULL ;
		}
		$this->load->database();
		$this->load->model('analisi_model','analisi');
		$squadra  =		$_POST['NomeSquadra'];

		$query = $this->db->query(" SELECT *   FROM `schedine`.`PowerSquadra` where squadra ='".$squadra. "'"); 
		$row = $query->row();

		if (isset($row)){


			$ret = 	 $row->Vinte.",". $row->Perse .",". $row->Pareggiate .",". $row->mediaGol .",".$row->stat_over25 . "," . $row->stat_GolGol .",". $row->GolFatti .",". $row->GolSubiti   ;	
			echo    $ret ;
		} else 
		{

			echo "non troavato";
		}

	}



	public function getAjaxMach( ){
		/*

			Devi fare aggiorna DAti altrimenti non funziona 
		*/


		$idMatch = 		$_POST['idMatch'];
		$idMatch = (isset($_POST['idMatch']))?$_POST['idMatch'] : "Nada";

		$this->load->database();

		$query = $this->db->query(" SELECT  `pronostici`.`SquadraHome` as 'Home'  , `SquadraFuori` as 'Out'   FROM `schedine`.`pronostici` where note ='".$idMatch. "';"); 

		$row = $query->row();


		if (isset($row)){


			$ret = 	 $row->Home."-". $row->Out  ;	


		} else 
		{
			$ret ="non trovato " ;
		}

		echo $ret ;

	}

}
