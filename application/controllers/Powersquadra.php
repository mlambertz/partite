<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Powersquadra extends CI_Controller {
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

			$query = $this->db->query(" SELECT *   FROM `schedine`.`PowerSquadra` where squadra ='".$squadra. "';"); 
			$row = $query->row();

		$ret = 	 $row->Vinte.",". $row->Perse .",". $row->Pareggiate .",". $row->mediaGol .",".$row->stat_over25 . "," . $row->stat_GolGol .",". $row->GolFatti .",". $row->GolSubiti   ;	
				echo    $ret ;
		}


	}
