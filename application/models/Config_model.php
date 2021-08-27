<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Config_model  extends CI_Model {



  /*

   
    */

  public function HighChart( ){
    $this->load->database();

    $query = $this->db->query(" select mk5.data,  mk5.Roma, Atalanta from  mk5  inner join mk6  on  mk5.giornata = mk6.giornata" );
    $temparr =  $query->result_array();
  
    return $temparr ;

    }



  public function get_config_squadra($squadra=''){
  //parametro, val_num, val_testo, val_delete, Commento
    // non mettere gli apici che si incazza
  //eventi_futuri


     $return = NULL ;
     $this->load->database();
     
     $query = $this->db->query(" SELECT  `squadraDiretta` from schedine.config where `squadraStanley` like '{$squadra}' limit 1 "); 

     if (  $query->num_rows() > 0 ) {

      $row = $query->row();
      $ret = $row->squadraDiretta;
      $return =  (strlen($ret)> 1)? $ret : NULL ;
      

     } 


     

return $return   ;

}

/*

  Roma      22/01/2021
  TODO:    this

  Questa funzione legge i dati della tabbella di configurazine 
  inserendo il relativo parametro 
  
*/






public function get_config_value($value=''){
//parametro, val_num, val_testo, val_delete, Commento
	// non mettere gli apici che si incazza
//eventi_futuri

  $this->load->database();

  $query = $this->db->query(" SELECT val_num, val_testo from schedine.config where parametro like '{$value}' limit 1 "); 
  $row = $query->row();

  return  $row->val_num;

	

}


public function set_config_squadre($sq , $squadra1, $squadra2){

  $this->db->trans_start(); 
   $this->db->query(" insert into `schedine`.`config` (`parametro`,`squadraDiretta`,`squadraStanley`) values('{$sq}','{$squadra1}','{$squadra2}') ;  ");   
  $this->db->trans_complete();
  $error = $this->db->error(); // Has keys 'code' and 'message'

    



}




public function set_config_value($field , $value, $commento){
//pparametro, val_num, val_testo, val_delete, Commento
/*
UPDATE `schedine`.`config` SET `val_num`='0' WHERE `parametro`='valoreMax';

*/


if ($field == 'valoreMax'){

  $commento = "il valore max per le vincite";
}
if ($field == 'valoreMin'){

  $commento = "il valore minimo";
}

 $this->db->query("UPDATE `schedine`.`config` SET  `config`.`val_num`='{$value}' WHERE `config`.`parametro`='{$field}';  ");   
$error = $this->db->error(); // Has keys 'code' and 'message
  

}



/*

  Roma      24 July 2020 (Friday)/06/2020
  TODO:    NON mettere start e trans che non funzionano 
  Commento php

*/


public function  set_aggiornaNomiEventi(  )
{ 

  $query = $this->db->query("call schedine.START();");
  return $query ;
  
}





public function  set_evento_Storico( $evento , $livello ){


//   $query = $this->db->get('commenti',100 );

	$query = $this->db->query("call schedine.STORICO('{$evento }','{$livello}')");
  return $query ;


	
}




    /*
      Roma      03/06/2020
      TODO:   this
      Commento  questa funzione cancella eventuali righe bianche doppie 
      problema tra firefox e chrome
    */
    public function cancellaLineeBianche($x){
      $k  = explode("\n", $x);
      $z  =null ;
      foreach ($k as  $value) {
        # code...
      if (strlen( $value) > 0){
        $z .=  $value . "\n";
      }
      }
      return  $z; //stringa
    }
}

