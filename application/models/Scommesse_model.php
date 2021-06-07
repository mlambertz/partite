<?php

defined('BASEPATH') OR exit('No direct script access allowed');

//ini_set('error_reporting' ,'E_STRICT' );
$_SESSION['display_errors']='ON'  ;
ini_set('max_execution_time','3500');
//ini_set('display_errors','OFF');
//E_STRICT

class Scommesse_model  extends CI_Model {


public $id ;


public function obj_squadreForti() {

    $sql = "SELECT squadre.squadra_nome as sq_nome , squadraImmagine as pic FROM schedine.squadre  ;";
    $result = $this->db->query($sql); // $data included 3 param and binding & query to db
    $ret =   $result->result_object();  

   // var_export($ret);
    return $ret ;    
}



public function  proceduraCall( $squadra) {
    //  $squadra = $this->real_escape_string( $squadra );

  $ret = NULL  ;
  $param=  ltrim ( $squadra )  ; 
  $param = rtrim($param );
  $sql = "CALL schedine.STATISTICHE2('{$param}')";
  $result = $this->db->query($sql); // $data included 3 param and binding & query to db
  $ret =   $result->result_array();                 
  mysqli_next_result( $this->db->conn_id );   // non gestisce il secondo array della procedura     va fuori sincronizzazine

return  $ret  ;      

}


public function delete_table( ) {    
        $sql = "TRUNCATE `schedine`.`Scommesse`; ";                     
        $this->db->query($sql);            
}


public function history(){
    $sql = " SELECT * FROM schedine.Scommesse     inner join      schedine.pronostici on pronostici.note = Scommesse.id ";
    $query = $this->db->query($sql);
    $ret =    $query->result_array();
    return $ret ;

}



public function default ($like = "scommesse" , $limit =15)
{



//   $query = $this->db->get('commenti',100 );

/*
viene preso il note valore e il campo riutillzato per metterci il sengo dentro

*/


//echo $like ;


if (is_null($like)){

    echo "riga 80 scommesse model";
    var_dump($like);
}
if (!is_null($like) ) {


 $sql =" 
   select 

        pronostici.evento  as evento ,
        pronostici.data ,
        CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit  
         , segno1 , segno2 , segnox , pronostici.note ,         concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 ,          concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnox ,          concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,         concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
         concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNG,          concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
         concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 ,          concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x, 
         concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x ,          concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  , 
         pronostici.evento as  valore          , icon 

        from 
         schedine.pronostici 
         left JOIN
         schedine.Genius ON pronostici.note = Genius.evento
           where         
         pronostici.data >= now() AND pronostici.data <= DATE_ADD( NOW(), INTERVAL 7 DAY )  and  pronostici.evento like '%" . $like ."%'   order  by pronostici.evento  asc  ; ";     

} else {

 $sql ="            select 

 pronostici.evento as evento  ,
 pronostici.data ,

 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit   
 , segno1 , segno2, segnox  ,pronostici.note 
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,

 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNG, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x, 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  , 
 pronostici.evento as  valore 
 , icon 

 from 
 schedine.pronostici 
 left JOIN
 schedine.Genius ON pronostici.note = Genius.evento

 where            pronostici.data >= now() AND pronostici.data <= DATE_ADD( NOW(), INTERVAL 7 DAY )  order  by pronostici.data asc   ; ";

}

if ( $like == 'passato'){

$sql ="                  select 

 pronostici.evento as evento  ,
 pronostici.data ,

 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit   
 , segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,

 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x, 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  , 
 pronostici.evento as  valore 
 , icon 

 from 
 schedine.pronostici 
 left JOIN
 schedine.Genius ON pronostici.note = Genius.evento

            where pronostici.data <= DATE_ADD( NOW(), INTERVAL -3 DAY ) order by pronostici.data asc limit 40";

}

if ($like == "tutti" ) {

$sql = " SELECT * FROM  pronostici  ; " ;

}


if ($like==="scommesse"){


  $sql ="    select distinct pronostici.note,
 pronostici.evento as evento  ,
 pronostici.data ,
 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit   
 , segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 ,  concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x,  concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  ,  pronostici.evento as  valore  , icon  , segnoUnder25,segnoUO2 from 
 schedine.pronostici 
 left JOIN
 schedine.Genius ON pronostici.note = Genius.evento 
 where        pronostici.data >= CURDATE()    AND  pronostici.data < DATE_ADD(CURDATE(), INTERVAL 10 DAY )  order by  pronostici.data asc    limit {$limit}    ";
}


if ($like =="scommesse20"){



$sql ="select  pronostici.note,
 pronostici.evento as evento  ,
  concat('<b>',pronostici.data  ,'</b>' ) as data  ,

 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit   
 , segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,
 concat('<b><evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>   </b>  ' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  , pronostici.evento as  valore ,  segnoUnder25,segnoUO2 ,analisi.calcolo

 from 
 schedine.pronostici 
 left  JOIN
  schedine.analisi ON pronostici.note = analisi.note
  where   
  pronostici.data >= curdate() and analisi.calcolo >0  order by pronostici.data  asc limit {$limit}  ;  ";



}



if ($like =="scommesse30"){



$sql =" select distinct pronostici.note,
 pronostici.evento as evento  ,
 pronostici.data , pronostici.time , 
 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit   
 , segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 ,  concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x,  concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  ,  pronostici.evento as  valore  , icon  , segnoUnder25,segnoUO2 , analisi.calcolo as 'calc'  from   schedine.pronostici  
 left  JOIN  schedine.Genius ON pronostici.note = Genius.evento  
 right  join  schedine.analisi on  pronostici.note = analisi.note 
 where analisi.calcolo > 10 and         pronostici.data >= curdate()    AND  pronostici.data < DATE_ADD(CURDATE(), INTERVAL 10 DAY )  order by  pronostici.data asc   ";



}



    $pattern = '/\[(\w*)\s.(\w*)/i';      echo "preg " . preg_match($pattern, $like  );

if (     preg_match($pattern, $like   )   ){



  $sql ="select  pronostici.note,
   pronostici.evento as evento  ,
    concat('<b>',pronostici.data  ,'</b>' ) as data  ,

   CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit   
   , segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
   concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
   concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
   concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,
   concat('<b><evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>   </b>  ' ) as segnoGG , 
   concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
   concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
   concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 , 
   concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x, 
   concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 
   concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  , pronostici.evento as  valore ,  segnoUnder25,segnoUO2 ,analisi.calcolo

   from 
   schedine.pronostici 
   left  JOIN
    schedine.analisi ON pronostici.note = analisi.note
    where   
    pronostici.data >=curdate()  and pronostici.evento like '%{$like}%'  order by pronostici.evento  asc , data asc  limit {$limit}  ;  ";

}
//

if ($like=="oggi"){


$s= date_create(date('yy-m-d'));

 date_modify($s,"1 days");
$time= date_format($s,"Y-m-d");


  $sql ="            select distinct 

 pronostici.evento as evento  ,
 pronostici.data ,
 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit ,
  segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,

 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x, 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  , 
pronostici.evento as  valore 
 , icon  , segnoUnder25,segnoUO2


 from 
 schedine.pronostici 
 left  JOIN
 schedine.Genius ON pronostici.note = Genius.evento

 where         pronostici.data ='{$time}' order by  pronostici.note desc; ";
}



//

if ($like=="ieri" ){

  $days = (isset($_GET['days']))  ? $_GET['days'] : "1" ;


 //  $days="1";

$s= date_create(date('Y-m-d'));

$meno = "-". $days . " days" ;// occhio al meno 

 date_modify($s,$meno );
$time= date_format($s,"Y-m-d");


  $sql ="            select distinct 

 pronostici.evento as evento  ,
 pronostici.data ,
 CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;') as edit ,
  segno1 , segno2, segnox  ,pronostici.note , segnoGG as segnoG , segnoNoGol as segnoN ,
 concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) as segno11 , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) as segnoxx , 
 concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ) as segno22 ,

 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) as segnoGG , 
 concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' )  as segnoNoGol, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) as segnoOv25, 
 concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>') segnoUN25 , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) as dc1x, 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) as dc2x , 

 concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) as dc12  , 
pronostici.evento as  valore 
 , icon  , segnoUnder25,segnoUO2


 from 
 schedine.pronostici 
 left  JOIN
 schedine.Genius ON pronostici.note = Genius.evento

 where         pronostici.data ='{$time}' order by  pronostici.note desc; ";
}




// echo $sql ; //todoscommesse 
$query = $this->db->query($sql);
$ret =    $query->result_array();



return $ret ;
}

}
