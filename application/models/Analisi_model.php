<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analisi_model  extends CI_Model {

//   public $id ;
public function get_ajax_allanalsi()	{

//   $query = $this->db->get('commenti',100 );
		
		$query = $this->db->query("SELECT * FROM schedine.analisi where data > curdate()-interval 25 day");                
		$val =         $query->result_array();
		$num =      $query->num_rows(); // numero di eventi
		echo       json_encode($val );
	
	}

public function get_last_ten_entries($like = null ) {

//   $query = $this->db->get('commenti',100 );


	if (!is_null($like) ) {

		$sql ="select

				pronostici.evento , 
				CONCAT('evento del: ',pronostici.data) , 
				CONCAT('<input id=',pronostici.idnew_table, 'sq1  type=number   placeholder=', IFNULL(Risutalti.SquadraA, 'x'),'   maxlength=3 ></input>'),
				CONCAT('<input id=',pronostici.idnew_table, 'sq2  type=number   placeholder=',IFNULL(Risutalti.SquadraB, 'x')  ,'     maxlength=3 ></input>' ),
				CONCAT('<input id=save mk=',pronostici.idnew_table, '     type=button      value=save></input>' )

				from 
				schedine.pronostici left join schedine.Risutalti 
				on pronostici.idnew_table = Risutalti.idnew_table 

				where pronostici.data <= now()    and pronostici.evento like '%" . $like ."%'     order by pronostici.data";

	} else {

		$sql ="select

		pronostici.evento , 
		CONCAT('evento del: ',pronostici.data) ,
		CONCAT('<input id=',pronostici.idnew_table, 'sq1  type=number   placeholder=', IFNULL(Risutalti.SquadraA, 'x'),'   maxlength=3 ></input>'),
		CONCAT('<input id=',pronostici.idnew_table, 'sq2  type=number   placeholder=',IFNULL(Risutalti.SquadraB, 'x')  ,'     maxlength=3 ></input>' ),
		CONCAT('<input id=save mk=',pronostici.idnew_table, '     type=button      value=save></input>' )

		from 
		schedine.pronostici left join schedine.Risutalti 
		on pronostici.idnew_table = Risutalti.idnew_table 

		where pronostici.data < now() +1 
		order by pronostici.data ";

	}


	if ($like == 'assenti')  {

		$sql ="select

		pronostici.evento , 

		CONCAT('evento del: ',pronostici.data) , 

		CONCAT('<input id=',pronostici.idnew_table, 'sq1  type=number   placeholder=', IFNULL(Risutalti.SquadraA, 'x') ,'   maxlength=3 ></input>') as A,
		CONCAT('<input id=',pronostici.idnew_table, 'sq2  type=number   placeholder=',IFNULL(Risutalti.SquadraB, 'x')  ,'     maxlength=3 ></input>' ) as B ,
		CONCAT('<input id=save mk=',pronostici.idnew_table, '     type=button      value=save></input>' )

		from 
		schedine.pronostici left  join schedine.Risutalti 
		on pronostici.idnew_table = Risutalti.idnew_table 

		where pronostici.data < now() +1  and Risutalti.SquadraA is null 
		order by pronostici.data ";

	}

// echo $sql;

	$query = $this->db->query($sql);
//console.log(a ); 
	return $query->result_array();
}
public function delete(){

	$this->db->delete('analisi',  array('idanalisi' =>  $_GET['id']));
}


public function delete_ajax($id){

//   DELETE FROM `schedine`.`analisi` WHERE `note`='92';
	$ret =  $this->db->delete('analisi',  array('note' =>  $id ));

	return $ret  ;
//   print_r($err );

}
/*
$this->idanalisi,  = $_POST[''];
$this->note,  = $_POST[''];
$this->commento,  = $_POST[''];
$this->segno,  = $_POST[''];
$this->squadra1,  = $_POST[''];
$this->squadra2,  = $_POST[''];
$this->calcolo,  = $_POST[''];
$this->data = $_POST[''];


*/



public function insert_analisi_ajax( ) {

	$id  = $_POST['id'];

	$query = $this->db->query("select `pronostici`.`SquadraHome`  ,  `pronostici`.`SquadraFuori`  from pronostici where note = {$id}" );	
	$val =    $query->result_array();

	

	$this->calcolo  		= $_POST['valore'];
	$this->commento  		= $_POST['commento'];
	$this->direttaMatch  	= $_POST['CmtDirettaLnk'];
	$this->note  			= $_POST['id'];
	$this->segno  			= $_POST['segno'];
	$this->squadra1  		= $val[0]['SquadraHome'];	
	$this->squadra2  		= $val[0]['SquadraFuori'];
  	$this->data     		= date('Y-m-d H:i:s') ; // ."".date('H:i:s');	

  //	$this->cambiaIconaFaw( $this->calcolo , $id  );


  	$this->delete_ajax($this->note); // prima di inserire controllare che non ci sia

	$this->db->insert('analisi', $this);
	$z=	$this->db->insert_id();
	echo $z ;


}



public function insert_Risutalti_ajax( $sq1 ,$sq2 , $id ) {

	$this->SquadraA  	= $sq1;
	$this->SquadraB  	= $sq2;
	$this->idnew_table  = $id ;
	$this->data  		= date('Y-m-d H:i:s') ; 

	$this->db->insert('Risutalti', $this);

	echo " inseriti  "  . $id ;

}




public function  cambiaIconaFaw($valore = 0 , $id  ){

$a ="";
switch ($valore ) {
		case "0":
		# code...
		$a = 	" <i class='fas fa-bookmark'>0</i>   " ;

		break;

		case "10":
		# code...
		$a = 	" <i class='fas fa-bookmark'>10</i>   " ;

		break;

		case "100":

		$a = 	" <i class='fas fa-bookmark'>100</i>   " ;
		break;


		case "1000":
		# code...
		$a = 	" <i class='fas fa-bookmark'>1000</i>   " ;

		break;
	
	default:
		$a = 	" <i class='fas fa-bookmark'>null</i>   " ;
		break;
}

	$a = htmlentities($a);

$query = $this->db->query(" update   Genius  set icon = '{$a}'   where evento = '{$id}' " );	



}

/*

	Roma      25 June 2020 (Thursday) 19:19
	TODO:		this

	Gli update andrebbero messi in questo maniera 

	un Object  

*/



public function update_analisi_ajax( $id ) {


	$id  = $_POST['id'];

	$query = $this->db->query("select `pronostici`.`SquadraHome`  ,  `pronostici`.`SquadraFuori`  from pronostici where note = {$id}" );	
	$val =    $query->result_array();

	// <i class="fas fa-bookmark"></i>  nuova icone bookmark


//   $this->idanalisi,  = $_POST[''];
	$this->calcolo  	= $_POST['valore'];
	$this->commento  	= $_POST['commento'];
	$this->data     	= date('Y-m-d H:i:s') ; 
	$this->direttaMatch = $_POST['CmtDirettaLnk'];
	$this->note  		= $_POST['id'];
	$this->segno  		= $_POST['segno'];
	$this->squadra1  	= $val[0]['SquadraHome'];
	$this->squadra2  	= $val[0]['SquadraFuori'];

	$this->db->update('analisi', $this, array('idanalisi' => $id));

//	$this->cambiaIconaFaw( $this->calcolo , $id  );


}

public function update_entry( $index)
{
	$this->title    = $_POST['testi'];
	$this->content  = $_POST['commenti'];
	$this->advise   = $_POST['avviso'];
//       $this->id = $_POST['id']
	$this->date     = time();
	$this->db->update('analisi', $this, array('id' => $index));



}


public function get_ajax_comment($id)
{

//   $query = $this->db->get('commenti',100 );
$query = $this->db->query(" SELECT  * FROM analisi  where note = '$id'  ");

$val =    $query->result_array();
$num =    $query->num_rows(); // numero di eventi
echo       json_encode($val );
//  echo print_r($val );
//   print_r($val );
}

public function get_ajax_segni()
{

//   $query = $this->db->get('commenti',100 );
$query = $this->db->query("SELECT concat('id=',id_pronostici,'&seg='  , segno) as seg  FROM schedine.Genius");
//console.log(a ); 

$val =         $query->result_array();
$num =      $query->num_rows(); // numero di eventi
echo       json_encode($val );
//  echo print_r($val );
//   print_r($val );
}
public function filtra()
{

//   $query = $this->db->get('commenti',100 );

	$query = $this->db->query(" SELECT 		CONCAT('<a href=index.php?/Analisi/delete?id=',
		idcommenti, 		'>', 		'Canc</a>'), 		data, 		commento,
		testi, 		CONCAT('<a href=index.php?/Analisi/filtra?id=',		advise,'>',advise,'</a>') 		FROM
		commenti 		where  advise ='" . $_GET['id'] . "'");
//console.log(a ); 
	return $query->result_array();
}



public function getGracioMatch($squadra, $limit =20 ){

	$sql ="	SELECT squadraA, squadraB , vittoria   FROM schedine.RisDiretta where RisDiretta.squadraA = '{$squadra}' or RisDiretta.squadraB ='{$squadra}' limit {$limit} " ;

	$this->load->database();

	$query = $this->db->query($sql);
	
	$val =    $query->result_array();

	return $val ;

}


}
