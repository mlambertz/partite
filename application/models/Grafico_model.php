<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Grafico_model  extends CI_Model {





public function select_grafico_squadre( ){


	$this->load->database();

	$sql ="select distinct  squadre from schedine.Grafico";
  $query = $this->db->query($sql);

  $temparr =  $query->result_array();
    $table = $this->select_grafico_tabella_squadre($temparr);

  return $table ;
 }



 public function select_grafico_tabella_squadre( $Squadre ){

 	$this->load->database();

 	$table = "***" ;
 	$previous = null;
  $tableIns = null ;
  $tableDt = null ;



 	for ($i=0; $i < count($Squadre); $i++) {  		

 		$sq  = $Squadre[$i]['squadre'];		
   
   $query = $this->db->query("select `Grafico`.`squadre`,`Grafico`.`data`,`Grafico`.`giornata`,`Grafico`.`punti` from schedine.Grafico where `Grafico`.`squadre`='{$sq}' " );

   $temparr[$i] =  $query->result_array();

   } 



//   echo $temparr[1][0]['squadre'];

   
$tbla ="";
$tbl =""; 


   $tbl = "<table id='datatable' hidden=true > <thead><td>Eventi</td><td>" .$temparr[0][0]['squadre']."</td> <td>" .$temparr[1][0]['squadre']."</td> <td>" .$temparr[2][0]['squadre']."</td>  <td>" .$temparr[3][0]['squadre']."</td><td>" .$temparr[4][0]['squadre']."</td>       </thead>    ";




   for ($s=0; $s < count($temparr[0])   ; $s++){

    $tbla .= "<tr> <td>".$temparr[0][$s]['data']. "</td><td>" .$temparr[0][$s]['punti']."</td> <td>" .$temparr[1][$s]['punti']."</td> <td>" .$temparr[2][$s]['punti']."</td> <td>" .$temparr[3][$s]['punti']."</td><td>" .$temparr[4][$s]['punti']."</td></tr>";



   }


   $table  = $tbl ."<tbody>" . $tbla  ."</tbody> </table>";

   return $table   ;
  }




}

