<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Commenti_model  extends CI_Model {

public $data;
public $testi;
public $commento;
public $advise;
public $idcommenti;


/*

    Roma      10 October 2020 (Saturday) 11:22
    TODO:        this

    Commento php

*/


public function get_last_ten_entries() 
 {



    $query = $this->db->query(" SELECT squadra,

    CONCAT('<a class=cancella href=index.php?/Commenti/delete?id=',    idcommenti,'> Del         
    </a>'), CONCAT('<a class=edit href=index.php?/Commenti/edit_one_commenti/',    idcommenti,'> edit   </a>'),    data,     commento,     testi,     CONCAT('<a href=index.php?/Commenti/filtra?id=',
    advise,'>',advise,'</a>')     FROM      commenti    order by data desc     ");

    return $query->result_array();
    }



/*

    Roma      16 July 2020 (Thursday)
    TODO:        Per fare l edit di una voce 

    Commento php

*/
public function get_one_entries($id) 
{


    $query = $this->db->query("
    SELECT `commenti`.`idcommenti`,
    `commenti`.`testi`,
    `commenti`.`commento`,
    `commenti`.`data`,
    `commenti`.`advise`,
    `commenti`.`squadra`  from commenti where idcommenti ={$id}   ");

    return $query->result_array();
    }

public function delete(){          

    $this->db->delete('commenti',  array('idcommenti' =>  $_GET['id']));
}


public function insert_commenti( ) {

    $squad  = new stdClass ;
    $squad->testi    = htmlentities ($_POST['testi']); // please read the below note
    $squad->commento = htmlentities($_POST['commenti']);
    $squad->advise   = $_POST['avviso'];
    $squad->squadraId   = $_POST['commenti_link_squadra'];
    $squad->squadra =$_POST['squadra'];
    $squad->data     = date('Y-m-d H:i:s') ; // ."".date('H:i:s');

    $this->db->insert('commenti', $squad);
}



public function update_entry() {
    $this->title    = $_POST['testi'];
    $this->content  = $_POST['commenti'];
    $this->advise   = $_POST['avviso'];
    $this->squadra =$_POST['squadra'];

    //       $this->id = $_POST['id']
    $this->date     = time();

    $this->db->update('commenti', $this, array('id' => $_POST['id']));
}


public function filtra() {
    $query = $this->db->query(" SELECT 
        CONCAT('<a href=index.php?/Commenti/delete?id=',
        idcommenti,
        '>',

        'Canc</a>'),
        data,
        commento,
        testi,

        CONCAT('<a href=index.php?/Commenti/filtra?id=',
        advise,'>',advise,'</a>')

        FROM
        commenti


        where  advise ='" . $_GET['id'] . "'");
    //console.log(a ); 
    return $query->result_array();
}





}
