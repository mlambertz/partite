<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Squadre_model  extends CI_Model {

//   public $idnew_table ; 
public  $squadra_nome ;
public  $squadra_campionato ;
public  $squadra_note ;
public  $squadra ;
 //   public  $squadra_valore ;


public  $cod_diretta_it ;
  //  public  $new_tablecol ;
//    public  $squadraScommessa ;
public  $TipologiaSquadra ;
 //   public $id ;


/*

Questa funzione chiama una vista con i dati sempre riaggioranti
delle squadre 
  */

public function select_drop_menu_squadre( ){

  $query = $this->db->query("SELECT distinct squadra_campionato FROM schedine.squadre where squadra_campionato like '%[%' " );
  $temparr =  $query->result_array();

  // TODO   metti le squadre in ordine  alfabetico  o asc 10:23 15 April 2021 (Thursday)
  $opt= null ;

    foreach ($temparr as  $value) {
         $opt .= "<option >" . $value['squadra_campionato']. "</option>";
    }

  return $opt ;

  }


public function select_squadre( $TipologiaSquadra) {

  switch ($TipologiaSquadra) {
    case 'vincente':
            # code...
    $sql = " SELECT squadra_nome, cod_diretta_it FROM schedine.squadre where TipologiaSquadra = 'vincente' order by squadra_nome";
    break;

    case 'perdente':
            # code...
    $sql = " SELECT squadra_nome, cod_diretta_it FROM schedine.squadre where TipologiaSquadra = 'perdente' order by squadra_nome ";
    break;

    case '70':
            # code...
    $sql = " SELECT squadra_nome, cod_diretta_it FROM schedine.squadre where  squadra_valore >70 order by squadra_nome ";
    break;

    case  '60':
            # code...
    $sql = " SELECT squadra_nome, cod_diretta_it FROM schedine.squadre where  squadra_valore <60 order by squadra_nome ";
    break;


    case  'TopPlayer':
            # code...
    $sql = "SELECT squadra as squadra_nome, 1 as cod_diretta_it FROM schedine.TopTeam where last5 > 10";
    break;


    default:
            # code...
    break;
  }


    $query = $this->db->query( $sql );
    $temparr =  $query->result_array();
    $opt= null ;




    foreach ($temparr as  $value) {
         # code...
     $opt .= "<option >" . $value['squadra_nome']. "</option>";
    }

$s = "<select> ";
$s .= $opt ;
$s .= "</select>";


return $s ;
}


public function ViewTopTeam(){

  $query = $this->db->query("select * from TopTeam order by last5 desc ");
  $res =  $query->result_array();// ARRAY RESTITUITO

  //var_export($res);

return $res;

}

public function ViewOver25(){


  $sql  = "SELECT * FROM schedine.TopOver25 order by `TopOver25`.`mediaGol` desc ";

  $query = $this->db->query($sql);
  $res =  $query->result_array();// ARRAY RESTITUITO

  //var_export($res);

return $res;

}


public function ViewOtherTeam($campionato ='Serie A'){

 
          //   $query = $this->db->get('commenti',100 );
 $query = $this->db->query(" SELECT 
 CONCAT('<a class=\'cancella\'  href=\'index.php?/Squadre/delete?id=',
 idnew_table,     '  \' >',

 '</a>'),
 CONCAT('<a class=\'edit\' href=\'index.php?/Squadre/edit?id=',   idnew_table,   '  \'>',     '</a>'),
 squadra_nome,
 squadra_campionato,

 concat ('<img src=',  squadraImmagine ,' width=50px height=50px>'),
 squadra_note,
 squadra,
 squadra_valore,
 CONCAT('<a href=',cod_diretta_it,' target=_blank> link </a>'),
 squadraScommessa,
 TipologiaSquadra

 FROM squadre   where squadra_campionato like '%".$campionato."%' order by squadra_nome asc  ");


            //console.log(a ); 
             $res[0] =  $query->result_array();// ARRAY RESTITUITO
              $res[1] = $query->num_rows(); // numero di eventi
              return $res ;

}

public function ViewSquadre()
{

         //   $query = $this->db->get('commenti',100 );
$query = $this->db->query(" SELECT 
CONCAT('<a class=\'cancella\'  href=\'index.php?/Squadre/delete?id=',
idnew_table,     '  \' >',

'</a>'),
CONCAT('<a class=\'edit\' href=\'index.php?/Squadre/edit?id=',   idnew_table,   '  \'>',     '</a>'),
squadra_nome,
squadra_campionato,

concat ('<img src=',  squadraImmagine ,' width=50px height=50px>'),
squadra_note,
squadra,
squadra_valore,
CONCAT('<a href=',cod_diretta_it,' target=_blank> link </a>'),
squadraScommessa,
TipologiaSquadra

FROM squadre  order by TipologiaSquadra ");


           //console.log(a ); 
            $res[0] =  $query->result_array();// ARRAY RESTITUITO
             $res[1] = $query->num_rows(); // numero di eventi
             return $res ;
           }
public function delete(){

            $this->db->delete('squadre',  array('idnew_table' =>  $_GET['id']));
        }


public function insert_squadre( )
          {



           $this->squadra_nome    = $_POST['SquadraNome']; // please read the below note
           $this->TipologiaSquadra = $_POST['TipoSquadra'];
           $this->cod_diretta_it   = $_POST['SquadraCodDiretta'];
           $this->squadra_campionato   = $_POST['SquadraCampionato'];
           $this->squadra   = $_POST['SquadraNome'];
           $this->squadra_note   = $_POST['squadra_note'];
           $this->squadra_valore = $_POST['SquadraValore'];
           $this->squadraImmagine = $_POST['squadraImmagine'];

           $this->squadra_modulo = $_POST['SquadraModulo'];          


           $this->db->insert('squadre', $this);




         //  $this->db->update('squadre',$this, array('id' => $_POST['id']));





         }

         public function update_entry()
         {
          $this->title    = $_POST['testi'];
          $this->content  = $_POST['commenti'];
          $this->advise   = $_POST['avviso'];
    //       $this->id = $_POST['id']
          $this->date     = time();
          $this->db->update('squadre', $this, array('id' => $_POST['id']));
        }
       

public function update_squadre( )  {

           $this->squadra_nome      = $_POST['squadra_nome']; // please read the below note
           $this->TipologiaSquadra  = $_POST['TipoSquadra'];
           $this->cod_diretta_it    = $_POST['SquadraCodDiretta'];
           $this->squadra_campionato= $_POST['SquadraCampionato'];
           $this->squadra           = $_POST['squadra'];
           $this->squadra_note      = $_POST['squadra_note'];
           $this->squadra_valore    = $_POST['squadra_valore'];
          $this->squadraImmagine    = $_POST['squadraImmagine'];
         $this->squadra_modulo     = $_POST['squadra_modulo']; 
        //  var_dump($this);

           $this->db->update('squadre', $this, array('idnew_table' => $_POST['id']));
         }

         
public function edit($id){

  //   $query = $this->db->get('commenti',100 );
  $query = $this->db->query(" SELECT *  FROM `schedine`.`squadre`  where idnew_table = $id ");
  //console.log(a ); 
  $res[0] =  $query->result_array();// ARRAY RESTITUITO
  $res[1] = $query->num_rows(); // numero di eventi
  // print_r($res);
  return $res ;

} 
          

public function filtra()  {

         //   $query = $this->db->get('squadre',100 );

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
              squadre
              where  advise ='" . $_GET['id'] . "'");
            //console.log(a ); 
            return $query->result_array();
          }
        }
