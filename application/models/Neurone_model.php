<?php
class Neurone_model  extends CI_Model {

					//   public $id ;

public function get_ajax_allanalsi()	{

$query 	=		 $this->db->query("SELECT distinct note  FROM schedine.analisi ");                
$val 		=         $query->result_array();
$num 	=      $query->num_rows(); // numero di eventi
echo       json_encode($val );
}

public function get_last_ten_entries($like = null ) {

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

	}else {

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



	$query = $this->db->query($sql);
//console.log(a ); 
	return $query->result_array();
}
public function delete(){

	$this->db->delete('analisi',  array('idanalisi' =>  $_GET['id']));
}


public function delete_ajax($id){

//   DELETE FROM `schedine`.`analisi` WHERE `idanalisi`='92';


	$this->db->delete('analisi',  array('idanalisi' =>  $id ));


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
public function insert_analisi_ajax( )
{
//   $this->idanalisi,  = $_POST[''];
	$this->note  = $_POST['id'];
	$this->commento  = $_POST['commento'];
	$this->segno  = $_POST['segno'];
	$this->squadra1  = $_POST['squadra1'];
	$this->squadra2  = $_POST['squadra2'];
	$this->calcolo  = $_POST['valore'];
	$this->direttaMatch  = $_POST['direttaMatch'];



// auto this->data = $_POST[''];
$this->data     = date('Y-m-d H:i:s') ; // ."".date('H:i:s');
$this->db->insert('analisi', $this);


}



public function insert_Risutalti_ajax( $sq1 ,$sq2 , $id ) {


	$this->SquadraA  = $sq1;
	$this->SquadraB  = $sq2;
	$this->idnew_table  = $id ;

$this->data     = date('Y-m-d H:i:s') ; // ."".date('H:i:s');

//echo $_SERVER['REMOTE_ADDR'];

// auto this->data = $_POST[''];
//   $this->data     = date('Y-m-d H:i:s') ; // ."".date('H:i:s');
$this->db->insert('Risutalti', $this);

echo " inseriti  "  . $id ;

}





public function update_analisi_ajax( $id ){
//   $this->idanalisi,  = $_POST[''];
	$this->note  = $_POST['id'];
	$this->commento  = $_POST['commento'];
	$this->segno  = $_POST['segno'];
	$this->squadra1  = $_POST['squadra1'];
	$this->squadra2  = $_POST['squadra2'];
	$this->calcolo  = $_POST['valore'];
	$this->direttaMatch  = $_POST['direttaMatch'];

// auto this->data = $_POST[''];

//2017-10-01 00:21:00
$this->data     = date('Y-m-d H:i:s') ; // ."".date('H:i:s');


$this->db->update('analisi', $this, array('idanalisi' => $id));
}
public function update_entry() {
	$this->title    = $_POST['testi'];
	$this->content  = $_POST['commenti'];
	$this->advise   = $_POST['avviso'];
//       $this->id = $_POST['id']
	$this->date     = time();
	$this->db->update('analisi', $this, array('id' => $_POST['id']));
}

public function get_ajax_comment($id) {

//   $query = $this->db->get('commenti',100 );
	$query = $this->db->query(" SELECT       *                                 


		FROM
		analisi  
		where note = '$id'  ");
//console.log(a ); 

	$val =         $query->result_array();
$num =      $query->num_rows(); // numero di eventi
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

	$query = $this->db->query(" SELECT 
		CONCAT('<a href=index.php?/Analisi/delete?id=',
		idcommenti,
		'>',

		'Canc</a>'),
		data,
		commento,
		testi,

		CONCAT('<a href=index.php?/Analisi/filtra?id=',
		advise,'>',advise,'</a>')
		FROM
		commenti
		where  advise ='" . $_GET['id'] . "'");
//console.log(a ); 
	return $query->result_array();
}
}
