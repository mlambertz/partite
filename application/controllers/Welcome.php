     <?php
defined('BASEPATH') OR exit('No direct script access allowed');
#error_reporting(E_ERROR | E_WARNING );
// phpcs:ignore error

class Welcome extends  CI_Controller 
{
     public $squadre ;

    public function index()
     {
     $template = array(
               'table_open'            => '<table id="filtri" border="1" cellpadding="4" cellspacing="0" width="100%">',
               'thead_open'            => '<thead>',
               'thead_close'           => '</thead>',
               'heading_row_start'     => '<tr>',
               'heading_row_end'       => '</tr>',
               'heading_cell_start'    => '<th>',
               'heading_cell_end'      => '</th>',
               'tbody_open'            => '<tbody>',
               'tbody_close'           => '</tbody>',
               'row_start'             => '<tr class=lightgrey>',
               'row_end'               => '</tr>',
               'cell_start'            => '<td>',
               'cell_end'              => '</td>',
               'row_alt_start'         => '<tr class=white>',
               'row_alt_end'           => '</tr>',
               'cell_alt_start'        => '<td>',
               'cell_alt_end'          => '</td>',
               'table_close'           => '</table>'
     );
     $template2 = array(
               'table_open'            => '<table id="mk" border="1" cellpadding="4" cellspacing="0"  width="100%"> ',
               'thead_open'            => '<thead>',
               'thead_close'           => '</thead>',
               'heading_row_start'     => '<tr>',
               'heading_row_end'       => '</tr>',
               'heading_cell_start'    => '<th>',
               'heading_cell_end'      => '</th>',
               'tbody_open'            => '<tbody>',
               'tbody_close'           => '</tbody>',
               'row_start'             => '<tr class=lightgrey>',
               'row_end'               => '</tr>',
               'cell_start'            => '<td>',
               'cell_end'              => '</td>',
               'row_alt_start'         => '<tr class=white>',
               'row_alt_end'           => '</tr>',
               'cell_alt_start'        => '<td>',
               'cell_alt_end'          => '</td>',
               'table_close'           => '</table>'
     );
     $SquadreScelteTemplate = array(
               'table_open'            => '<table id="squadreScelte" border="1"  class="compact hover"  width="100%">',
               'thead_open'            => '<thead class="red" align="center">',
               'thead_close'           => '</thead>',
               'heading_row_start'     => '<tr>',
               'heading_row_end'       => '</tr>',
               'heading_cell_start'    => '<th>',
               'heading_cell_end'      => '</th>',
               'tbody_open'            => '<tbody>',
               'tbody_close'           => '</tbody>',
               'row_start'             => '<tr class=lightgrey>',
               'row_end'               => '</tr>',
               'cell_start'            => '<td>',
               'cell_end'              => '</td>',
               'row_alt_start'         => '<tr class=white>',
               'row_alt_end'           => '</tr>',
               'cell_alt_start'        => '<td>',
               'cell_alt_end'          => '</td>',
               'table_close'           => '</table>'
     );
          $this->load->library('calendar');       
          $data['calendar']= $this->calendar->generate();
          $this->load->library('table');
          $this->load->database();
          $query = $this->db->query("SELECT idnew_table,data, pronostici.evento,   
                       CONCAT('<span class=\'edit\'   mk=',  note,'></span> &nbsp;')               
               ,
               concat('<evento mk=id=', idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
               concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) , 
               concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' ) ,
               concat('<evento mk=id=',idnew_table ,'&seg=segnoGG>',segnoGG,'</evento>' ) , 
               concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',segnoNoGol,'</evento>' ) , 
               concat('<evento mk=id=',idnew_table ,'&seg=over25>',segnoUO2,'</evento>' ) , 
               concat('<evento mk=id=',idnew_table ,'&seg=under25>',segnoUnder25,'</evento>')  , 
               concat('<evento mk=id=',idnew_table ,'&seg=dc1x>',dc1x,'</evento>' ) , 
               concat('<evento mk=id=',idnew_table ,'&seg=dc2x>',dc2x,'</evento>' ) , 
               concat('<evento mk=id=',idnew_table ,'&seg=dc12>',dc12,'</evento>' ) , 
               Genius.icon     
               from    
               schedine.pronostici
               left JOIN
               schedine.Genius ON pronostici.note = Genius.evento 
               where  (segno1 < '1.39'  or  segno2 < '1.39') and  data >= now()  order by data ");
               $this->table->set_template($template);
               $c100 =  array('note'    , '<i class="fa fa-calendar" aria-hidden="true"></i>data evento ',' evento ' , 'stanley' , '1','X','2', 'GG','NoGol',  'Over25','Under25', 'DC1x','DC2x', 'DC12' , 'Scelta'         );
               $this->table->set_heading($c100 );
          $quote125=  $this->table->generate($query);
     /*
     Quote che sono al di sott dell 1.30 
     */
     $data['quote125'] = $quote125 ;         
     $data['quote125testo'] =  "Quote che sono al di sotto del 1.39"  ;
     $c1=  array('trovato !!', ' evento ','<i class="fa fa-calendar" aria-hidden="true"></i>' ,'cod Stanley ',  '1','X','2' , 'GG','NoGol',  'Over25','Under25', 'DC1X','DC2X', 'DC12' , 'Scelta'  );
     $query = null ;
     $query = $this->db->query("SELECT idnew_table,data, pronostici.evento as 'dove sei',                CONCAT('<span class=edit   mk=',  note,'></span> &nbsp;')  
          ,
          concat('<evento mk=\'id=', idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
          concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
          concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
          concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
          concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
          concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'  >',segnoUO2,'</evento>' ) , 
          concat('<evento mk=\'id=',idnew_table ,'&seg=under25\' >',segnoUnder25,'</evento>')  , 
          concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'    >',dc1x,'</evento>' ) , 
          concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'    >',dc2x,'</evento>' ) , 
          concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'    >',dc12,'</evento>' ) , 
          Genius.icon     
          from    
          schedine.pronostici
          left JOIN
          schedine.Genius ON pronostici.note = Genius.evento
          where (data >=  now() and  segno1 between 1.30 and 1.50 )or  (data >=  now() and segno2 between 1.30 and 1.50) order by data asc ");
     $this->table->set_template($template2);
     $this->table->set_heading($c1 );
     $quote175=  $this->table->generate($query);
     $query = null ; // resetta
     $data['quote175'] = $quote175  ;
     $data['quote175testo'] =  "Quote che sono al di sotto del segno 1 e segno 2 tra 1.30 e 1.60"  ;
     /*
      where (data >=  now() and segno1 < '1.60' )or (data >= now() and segno2 < '1.60') order by data
      */
      $query = $this->db->query("select      CONCAT('<span class=\'edit\'   mk=', pronostici.note,'></span> &nbsp;')           
          data,          pronostici.evento ,      concat('<evento mk=id=', idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
          concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) ,          concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' )  ,
          sum(segno1 + segno2 +segnox )   as somma    ,          icon           from           schedine.pronostici           left JOIN
          schedine.Genius ON pronostici.note = Genius.evento           
          Group by evento,data , segno1  ,segno2 , pronostici.note,idnew_table, segnox , icon  having somma > 10 and data =now()  and data =now()+2   order by data asc   ; ");
      $this->table->set_template($template2);
      $c =  array('note', '<i class="fa fa-calendar" aria-hidden="true"></i> ',' evento' ,'segno1','segnox','segno2' , 'sommatoria' , 'segno'    );
      $this->table->set_heading($c );
      $a=  $this->table->generate($query);
      $data['totale2'] = 'Total Results: ' . $query->num_rows();
      $data['a'] = $a  ;
      $data['a_testo'] = "Quote tra  la cui somma di segno1 e x e 2 e maggiore di 10 ordinati per data  futura "  ;
      $query = $this->db->query('       SELECT evento , COUNT(*) AS quanti
          FROM pronostici
          GROUP BY note , evento
          HAVING quanti > 1 ');
      $doppioni=  $this->table->generate($query);
      $data['doppioni'] = $doppioni  ;
      $data['totale'] = 'Total Results: ' . $query->num_rows();
      $filtraData   = (isset($_GET['filtraData']))     ? $_GET['filtraData']    : 'oggi';
       $data['VistaNome']  =  " " . $filtraData;
      /* Dal model ottento il prodotto  */
      $this->load->model('Genius_model','genius');
      $scr =   $this->genius->somma($filtraData); 
      /* Dal model ottento le scquadre scelte */  
      $squadre_scelte = $this->genius->SquadreScelte($filtraData);
      $c0 =  array('','', 'Evento','Data','Ora','id' ,'codSt',  '1','X','2' , 'Goal','NoGoal', 'Under25', 'Over25', '1x','2x', '12' , 'Scelta'   );
      $this->table->set_heading($c0 );
      $this->table->set_template($SquadreScelteTemplate);
      $data['SquadreScelte'] =  $this->table->generate($squadre_scelte);
     $probaly = $this->changeMoney($scr[0]['totale']);
     $VAlMonei = $this->changeMoney($scr[0]['totale']*3);
     $VAlMonei2 = $this->changeMoney($scr[0]['totale']*5);
      $data['TotaleVincita'] = " probabilita: <span class='evidenziaV'>".  $probaly . "</span> -<span class='5euro'> con   3€ </span><span class='evidenziaVincita' >" . $VAlMonei . "</span> / <span class='5euro'> 5 € </span> <span class='evidenziaVincita' >" .$VAlMonei2 ."</span>";
                    // resetto 
      $this->table->set_template($template2);
      /*eventi di oggi */
      $c1 =  array('index',' Data ','match' ,'Squadra H ',  'Squadra Out' ,'Campionato'   );

      $day=0 ;
     // $day=  $_POST['days'];
      $Eventi =     $this->genius->ProssimiPartite(10);     
      $this->table->set_heading($c1 );



      $data['eventiOggi'] =  $this->table->generate($Eventi[0]);
      $data['eventiNumero'] = " - " . $Eventi[1]  ;
      $data['eventiGiorni'] = " - " . $Eventi[2]  ;
      $c3 =     array('note3', ' evento ',' Data evento ' ,'cod Stanley ',  'segno1','segnox','segno2' , 'segnoGG','NoGol', 'Under25', 'Over25', '1x','2x', '12' , 'Scelta'    );
      $MaxAdvange = $this->genius->max_advantage();    
      $this->table->set_heading($c3 );
      $data['MassiMoVantaggio'] =  $this->table->generate($MaxAdvange[0]); 
      $data['MassiMoVantaggioTesto']= "Sono le migliori 4 piu alte top (4) giocate della giornata: ". $MaxAdvange[1] ;
     // squadre forti
      $c4 =  array('note', ' evento ',' Data evento ' ,'cod Stanley ',  '1','X','2' , 'GG','NoGol',  'Over25','Under25', 'DC1X','DC2X', 'DC12' , 'Scelta'  );
      $StrongTeam = $this->genius->StrongTeam('TopTeam');   
      $this->table->set_heading($c4 );
      $data['SqudreForti'] =  $this->table->generate($StrongTeam[0]); 
      $data['SqudreFortiTesto']= "Sono le squadre piu forti, elementi trovati: ". $StrongTeam[1] ;   
      $StrongTeam = $this->genius->StrongTeam('TopOver25'); 
      $this->table->set_heading($c4 );
      $data['SquadreOver25'] =  $this->table->generate($StrongTeam[0]);    
      $data['SquadreOver25Numero']= "num: ". $StrongTeam[1] ;
       $c4 =  array('Squadra TT ', ' Campionato ',' L5 ' ,'L10 ',  'Match','Data','Ore',' Home' , 'Out',      'Edit','1','X','2' , 'GG','NoGol',  'Over25','Under25', 'DC1X','DC2X', 'DC12' , 'Scelta');
       $this->table->set_heading($c4 );

      $weakTeam =   $this->genius->matchPromettenti(); 

      $data['SquadreDeboli'] =  $this->table->generate($weakTeam);    
      $data['SquadreDeboliTesto']= "Sono le squadre piu forte  dei campionati: " ;
      $this->load->model('Squadre_model','squadre');
      $data['SelectVincente']=      $this->squadre->select_squadre('TopPlayer');
      $data['SelectPerdente']  =  $this->squadre->select_squadre('perdente');
/*
     best segno 1  quelle che hanno segno 1 basso 
*/
     /* Dal model ottento le scquadre scelte */
     $squadre_scelte = $this->genius->bestSegno1();
     $c10 =  array('Edit','date evento', 'evento',' 1 ' ,' X ',  ' 2 ','Scelta' );
     $this->table->set_heading($c10 );
     $data['BestSegno1'] =  $this->table->generate($squadre_scelte);
// Mi sparo le informazini delle squadri vincenti / perdenti detnro una dialog nascosta
// la classe squadra l avevo gia definita prima        
     $data['squadreForti'] =  $this->DialogSquadreDeboli();
     $data['squadregol'] =    $this->filterGol();
     $data['squadreNogol'] = $this->filterNOGol();
     $data['VinciteGG'] = $this->VinciteGG();
     /***/
     $Eventi = null ;
     $c11 =  array('Descrizione', ' evento ',' Data evento ' ,'cod Stanley ',  'segno1','segnox','segno2' , 'segnoGG','NoGol', 'Under25', 'Over25', '1x','2x', '12' , 'Scelta' );
     $this->load->model('Genius_model','genius'); 
     $Eventi = $this->genius->superVittoria(1.75);     
     $this->table->set_heading($c11 );
     $data['superVittoria'] =  $this->table->generate($Eventi);
     $data['superVittoriaTesto'] = " numeri: " . count($Eventi)  ;
     $data['totelementi'] =  $this->db->count_all('pronostici');
     $data['Scommessetesto'] ="scommesse ..........modificate";
    $this->load->model('Config_model','cfg');
      $data['tot_futuri'] = $this->cfg->get_config_value('eventi_futuri');
     //$this->load->view('welcome_message' ,  $data  );
     $this->load->view('/boot4/welcomeView' ,  $data  );
          }
          public function deleteScelte()
          {
               $this->load->database();
               $this->load->model('Genius_model','genius');      
               $this->genius->delete_scelte();    
               $this->index();
          }
          public function droptable()
          {
               $this->load->database();
               $this->load->model('Genius_model','genius');      
               $this->genius->dropTable();   
               $this->index();
          }
// todo modificare da welcome a squadre  il gt non funziona
          public function insertSquadreDeboli(){
               $this->load->library('calendar');       
               $data['calendar']= $this->calendar->generate();
               $this->load->database();
               $this->load->model('Squadre_model','squadre');         
               $this->squadre->insert_squadre();  
          // vai 
     //   $this->formSquadreDeboli();
          }
          public function matchTeamUguali(){
               $SquadreScelteTemplate = array(
                    'table_open'            => '<table id="squadreScelte" border="1" cellpadding="4" cellspacing="0" width="100%">',
                    'thead_open'            => '<thead class="red" align="center">',
                    'thead_close'           => '</thead>',
                    'heading_row_start'     => '<tr>',
                    'heading_row_end'       => '</tr>',
                    'heading_cell_start'    => '<th>',
                    'heading_cell_end'      => '</th>',
                    'tbody_open'            => '<tbody>',
                    'tbody_close'           => '</tbody>',
                    'row_start'             => '<tr class=lightgrey>',
                    'row_end'               => '</tr>',
                    'cell_start'            => '<td>',
                    'cell_end'              => '</td>',
                    'row_alt_start'         => '<tr class=white>',
                    'row_alt_end'           => '</tr>',
                    'cell_alt_start'        => '<td>',
                    'cell_alt_end'          => '</td>',
                    'table_close'           => '</table>'
               );
               $squadraA =$_POST['squadraA'];
               $squadraB =$_POST['squadraB'];
               $this->load->library('table');
               $this->load->database();
               $this->load->model('Genius_model','genius');
               $squadre_scelte_risultati =   $this->genius->TeamUguali($squadraA , $squadraB); 
               $contaElementi = count($squadre_scelte_risultati);
               $contaA=0 ;
               $contaB=0 ;
               $Tot = "i risultati " ;
               foreach ($squadre_scelte_risultati as $key => $value) {
                    if ( $value['Sq1'] == $value['win1'] ) {
                         $contaA++;
                    }
                    if ( $value['Sq2']== $value['win2']) {
                         $contaB++;
                    }
                    $Tot ="tot match : ". $contaElementi . " " .$value['Sq1'] . " Vinti: " . $contaA . " / ". $value['Sq2'] . " Vinti: " . $contaB . "</br>";
               }
               //var_export($squadre_scelte_risultati);
               $c0 =  array('SquadraA', 'SquadraB', 'contro', 'Ris A','Ris B' ,'Ris A','Ris B' , 'VittoriaA', 'VittoriaB','G.ta'  );
               $this->table->set_heading($c0 );
               $this->table->set_template($SquadreScelteTemplate);
          //   echo "<b>".$squadraA."</b> -- <b>".$squadraB."</b>";
               echo  $Tot  ;
               echo   $this->table->generate($squadre_scelte_risultati);
          }
public function ajax_matchTeam5(){
     $SquadreScelteTemplate = array(
          'table_open'            => '<table id="squadreScelte" border="1" cellpadding="4" cellspacing="0" width="100%">',
          'thead_open'            => '<thead class="red" align="center">',
          'thead_close'           => '</thead>',
          'heading_row_start'     => '<tr>',
          'heading_row_end'       => '</tr>',
          'heading_cell_start'    => '<th>',
          'heading_cell_end'      => '</th>',
          'tbody_open'            => '<tbody>',
          'tbody_close'           => '</tbody>',
          'row_start'             => '<tr class=lightgrey>',
          'row_end'               => '</tr>',
          'cell_start'            => '<td>',
          'cell_end'              => '</td>',
          'row_alt_start'         => '<tr class=white>',
          'row_alt_end'           => '</tr>',
          'cell_alt_start'        => '<td>',
          'cell_alt_end'          => '</td>',
          'table_close'           => '</table>'
     );
     $squadraA =$_POST['squadraA'];
     $squadraB =$_POST['squadraB'];
     $this->load->library('table');
     $this->load->database();
     $this->load->model('Genius_model','genius');
     $squadre_scelteA =  $this->genius->matchlast5($squadraA);   
     $squadre_scelteB =  $this->genius->matchlast5($squadraB);   
foreach( $squadre_scelteA as $nome => $value){
          if (  $value['vittoria']===$squadraA      && $squadre_scelteA[$nome]['squadraA'] === $squadraA) {
                         $squadre_scelteA[$nome]['vittoria']="<span class='green'>".$squadre_scelteA[$nome]['squadraB']."</span>";
          } 
          if (  $value['vittoria']===$squadraA      && $squadre_scelteA[$nome]['squadraB'] === $squadraA) {
                         $squadre_scelteA[$nome]['vittoria']="<span class='green'>".$squadre_scelteA[$nome]['squadraA']."</span>";
          } 
          if ($squadre_scelteA[$nome]['squadraA'] === $squadraA && $squadre_scelteA[$nome]['squadraB']===$squadraB){ 
                         $squadre_scelteA[$nome]['vittoria']=">> <span class='evi'>".$value['vittoria']."</span>";
          }
          if ($squadre_scelteA[$nome]['squadraA'] === $squadraB && $squadre_scelteA[$nome]['squadraB']===$squadraA){ 
                         $squadre_scelteA[$nome]['vittoria']=">> ><span class='evi'>".$value['vittoria']."</span>";
          }
          if ($value['vittoria']!==$squadraA){
                         $squadre_scelteA[$nome]['vittoria']="<span class='red'>".$value['vittoria']."</span>";
          }
          if ($value['vittoria']==="P"){
                         $squadre_scelteA[$nome]['vittoria']="<span class='yellow'> X </span>";
          }
}
foreach( $squadre_scelteB as $nome => $value){
          if ( $value['vittoria']===$squadraB  && $squadre_scelteB[$nome]['squadraB']==$squadraB ) {
          $squadre_scelteB[$nome]['vittoria']="<span class='green'>".$squadre_scelteB[$nome]['squadraA']."</span>";
          } 
          if ( $value['vittoria']===$squadraB  && $squadre_scelteB[$nome]['squadraA']==$squadraB ) {
          $squadre_scelteB[$nome]['vittoria']="<span class='green'>".$squadre_scelteB[$nome]['squadraB']."</span>";
          } 
          if ($squadre_scelteB[$nome]['squadraA'] === $squadraB && $squadre_scelteA[$nome]['squadraB']===$squadraB){ 
                         $squadre_scelteA[$nome]['vittoria']=">> w><span class='evi'>".$value['vittoria']."</span>";
          }
          if ($value['vittoria']!==$squadraB){
                         $squadre_scelteB[$nome]['vittoria']="<span class='red'>".$value['vittoria']."</span>";
          }
          if ($value['vittoria']==="P"){
                         $squadre_scelteB[$nome]['vittoria']="<span class='yellow'> X </span>";
          }    
}
     $c0 =  array('Data', 'Squadra ', 'Squadra', '-','-' ,'Vinto','G.ta'   );
     $this->table->set_heading($c0 );
     $this->table->set_template($SquadreScelteTemplate);
     echo "<b>".$squadraA."</b>";
     echo     $this->table->generate($squadre_scelteA);
     echo "<hr>";
     echo "<b>".$squadraB."</b>";
     $this->table->set_heading($c0 );
     $this->table->set_template($SquadreScelteTemplate);
echo     $this->table->generate($squadre_scelteB);
}
public function ajax_squadra(){
     /* Dal model ottento le scquadre scelte */
     /* Dal model ottento il prodotto  */
     $SquadreScelteTemplate = array(
          'table_open'            => '<table id="squadreScelte" border="1" cellpadding="4" cellspacing="0" width="100%">',
          'thead_open'            => '<thead class="red" align="center">',
          'thead_close'           => '</thead>',
          'heading_row_start'     => '<tr>',
          'heading_row_end'       => '</tr>',
          'heading_cell_start'    => '<th>',
          'heading_cell_end'      => '</th>',
          'tbody_open'            => '<tbody>',
          'tbody_close'           => '</tbody>',
          'row_start'             => '<tr class=lightgrey>',
          'row_end'               => '</tr>',
          'cell_start'            => '<td>',
          'cell_end'              => '</td>',
          'row_alt_start'         => '<tr class=white>',
          'row_alt_end'           => '</tr>',
          'cell_alt_start'        => '<td>',
          'cell_alt_end'          => '</td>',
          'table_close'           => '</table>'
     );
     $this->load->library('table');
     $this->load->database();
     $squadra =$_GET['squadra'];
     $risultati =null ;
     $this->load->model('Genius_model','genius'); 
     $scr =    $this->genius->ajax_squadra($squadra);  
     if ( count($scr)==0 ){
          echo "<b>squadra NON trovata e/o non esiste <b>";
          die("squadra non esiste");
          exit ;
     }
     $stat_pareggiate = 0;
     $stat_perse = 0 ;
     $stat_vinte = 0 ;
     $golFatti =0 ;
     $golSubiti =0 ;
     $mediaGol=0;
     foreach ($scr as  $key=> $value) {
          $pos = 0 ;
          if  ( strcmp(trim($value['squadraA']) ,trim($squadra) ) ){
               $pos =2 ;
               $golFatti = $golFatti+ $value['risA'] ;
               $golSubiti =$golSubiti +  $value['risB'];
          }
          if  ( strcmp(trim($value['squadraB']) , trim($squadra) ) ){
               $pos =1 ;
               $golFatti =  $golFatti + $value['risB'] ;
               $golSubiti = $golSubiti + $value['risA'];
          } 
          if ( $pos == 1 &&  $value['risA'] > $value['risB']    ){
               $scr[$key]['vinto'] = "<span class='vittoria'>1 </span> ";
               $stat_vinte++;
          } else  if ( $pos == 1 &&  $value['risA'] < $value['risB']    ){
               $scr[$key]['vinto'] = "<span class='perdita'>1 </span> ";
               $stat_perse++;
          } else    if (  $pos == 2  && $value['risA'] < $value['risB'])
          {
               $scr[$key]['vinto'] = "<span class='vittoria'>2</span> ";
               $stat_vinte++;
          }
          elseif ( $pos==2 &&  $value['risA'] > $value['risB']   )
          {
               $scr[$key]['vinto'] = "<span class='perdita'>2</span> ";
               $stat_perse++;
          }    elseif ($value['risB']== $value['risA']){
               $scr[$key]['vinto'] = "X";
               $stat_pareggiate++;
          } 
          unset($scr[$key]['squadraA']) ;
          unset($scr[$key]['squadraB'])  ;   
     }
     $value['squadraA']=null ;
     $value['squadraB']=null ;
     $mediaGol =  $golSubiti /$golFatti ;
     $c0 =  array('data', 'evento', 'Sq. A', 'Sq. B', 'vittoria','giornata','col'    );
     $this->table->set_heading($c0 );
     $this->table->set_template($SquadreScelteTemplate);
/*             
Roma 25 ottobre 2017
qui restiuisco tutto la tabella 
mentre in questo modo solo l array */             
$tot  = $stat_vinte + $stat_perse + $stat_pareggiate ;
if ( !is_null($risultati) ){
     echo $this->get_tabellaGrafico( $squadra, $tot, $stat_vinte , $stat_perse ,$stat_pareggiate  , $golFatti , $golSubiti , $mediaGol   );
} else {
     echo     $this->genius->ajax_squadra_link($squadra);
     echo $this->get_tabellaGrafico( $squadra, $tot, $stat_vinte , $stat_perse ,$stat_pareggiate  , $golFatti , $golSubiti , $mediaGol  );
     echo     $this->table->generate($scr);
}
}
public function get_tabellaGrafico(  $squadra , $partite, $vittorie,$perse,$pareggio, $golSubiti  ,$golFatti , $mediaGol){
  $table= " <table> <thead>{$squadra}</thead>
        <tbody>
            <tr>
                <th>Partite</th>
                <td>{$partite}</td>                
            </tr>
            <tr>
                <th>Vinte</th>    
                <td>{$vittorie}</td>
            </tr>
            <tr>
                <th>Perse</th>            
                <td>{$perse}</td>
            </tr>
            <tr>
                <th>Pareggie</th>
                <td>{$pareggio}</td>                
            </tr>           
            <tr>
                <th>Gol Fatti</th>
                <td>{$golFatti}</td>                
            </tr>  
            <tr>
                <th>Gol Subiti</th>
                <td>{$golSubiti}</td>                
            </tr>  
            <tr>
                <th>Media Gol</th>
                <td>{$mediaGol}</td>                
            </tr>  
        </tbody> </table>";
          return  $table  ;
}
public function ajax_squadrescelte(){
               /* Dal model ottento le scquadre scelte */
               /* Dal model ottento il prodotto  */
               $SquadreScelteTemplate = array(
                    'table_open'            => '<table id="squadreScelte" border="2" cellpadding="4" cellspacing="0" width="100%">',
                    'thead_open'            => '<thead class="red" align="center">',
                    'thead_close'           => '</thead>',
                    'heading_row_start'     => '<tr>',
                    'heading_row_end'       => '</tr>',
                    'heading_cell_start'    => '<th>',
                    'heading_cell_end'      => '</th>',
                    'tbody_open'            => '<tbody>',
                    'tbody_close'           => '</tbody>',
                    'row_start'             => '<tr class=lightgrey>',
                    'row_end'               => '</tr>',
                    'cell_start'            => '<td>',
                    'cell_end'              => '</td>',
                    'row_alt_start'         => '<tr class=white>',
                    'row_alt_end'           => '</tr>',
                    'cell_alt_start'        => '<td>',
                    'cell_alt_end'          => '</td>',
                    'table_close'           => '</table>'
               );
               $this->load->library('table');
               $this->load->database();
               $this->load->model('Genius_model','genius');
               $scr =    $this->genius->somma();  
               /* Dal model ottento le scquadre scelte */
     // $filtraData = $_GET['filtraData'];
               $squadre_scelte = $this->genius->SquadreScelte("default");
               $c0 =  array('action','note', ' evento ','Descrizione',' Data ' ,'Stanley ',  ' 1 ',' X ' ,' 2 ' , ' GG ',' NG ', 'UN25', 'OV25', '1x','2x', '12' , 'Scelta'    );
               $this->table->set_heading($c0 );
               $this->table->set_template($SquadreScelteTemplate);
           /*
               Roma 12 ottobre 2017
               qui restiuisco tutto la tabella 
               mentre in questo modo solo l array
           */
               echo     $this->table->generate($squadre_scelte);
          //   echo  json_encode(  $squadre_scelte);
          }
/*
          calcolo dei nogoa
*/
public function filterGol(){
               $template = array(
                    'table_open'            => '<table id="tableGol" border="1" cellpadding="4" cellspacing="0" width="100%" >',
                    'thead_open'            => '<thead>',
                    'thead_close'           => '</thead>',
                    'heading_row_start'     => '<tr>',
                    'heading_row_end'       => '</tr>',
                    'heading_cell_start'    => '<th>',
                    'heading_cell_end'      => '</th>',
                    'tbody_open'            => '<tbody>',
                    'tbody_close'           => '</tbody>',
                    'row_start'             => '<tr class=lightgrey>',
                    'row_end'               => '</tr>',
                    'cell_start'            => '<td>',
                    'cell_end'              => '</td>',
                    'row_alt_start'         => '<tr class=white>',
                    'row_alt_end'           => '</tr>',
                    'cell_alt_start'        => '<td>',
                    'cell_alt_end'          => '</td>',
                    'table_close'           => '</table>'
               );
               $this->load->library('table');
               $this->table->set_template($template);
               $c0 =  array('evento', 'data',  'GG', 'NG', 'U25', '0V25', 'DC1X', 'DC2X','DC12');
               $this->table->set_heading($c0 );   
               $this->load->database();
               $this->load->model('Genius_model','genius');      
               $weakTeam =$this->genius->bestSegnoGol();    
          //$data['numero'] = ":  " . $weakTeam[1];
          //$this->load->view( 'SquadreDeboliinsertForm', $data  );
               return  $this->table->generate($weakTeam); 
          }
/*
          calcolo dei nogoa
*/
public function filterNOGol(){
          $template = array(
               'table_open'            => '<table  id="tableNoGol" class="mk" border="1" cellpadding="4" cellspacing="0" width="100%" >',
               'thead_open'            => '<thead>',
               'thead_close'           => '</thead>',
               'heading_row_start'     => '<tr>',
               'heading_row_end'       => '</tr>',
               'heading_cell_start'    => '<th>',
               'heading_cell_end'      => '</th>',
               'tbody_open'            => '<tbody>',
               'tbody_close'           => '</tbody>',
               'row_start'             => '<tr class=lightgrey>',
               'row_end'               => '</tr>',
               'cell_start'            => '<td>',
               'cell_end'              => '</td>',
               'row_alt_start'         => '<tr class=white>',
               'row_alt_end'           => '</tr>',
               'cell_alt_start'        => '<td>',
               'cell_alt_end'          => '</td>',
               'table_close'           => '</table>'
          );
          $this->load->library('table');
          $this->table->set_template($template);            
          $c0 =  array(    'id',  'data', 'Evento', 'Ora', 'note',' 1 ', ' X ', '2',' GolG ',' NoGol',' OV25', 'UN25 ', '1X', '2X', '12');
          $this->table->set_heading($c0 );
          $this->load->database();
          $this->load->model('Genius_model','genius');
          $weakTeam =$this->genius->bestSegno();  
          //$data['numero'] = ":  " . $weakTeam[1];
          //$this->load->view( 'SquadreDeboliinsertForm', $data  );
               return  $this->table->generate($weakTeam); 
          }
/*
          calcolo dei nogoa
*/
public function VinciteGG( ){
     $template = array(
          'table_open'            => '<table border="1" cellpadding="4" cellspacing="0" width="100%" >',
          'thead_open'            => '<thead>',
          'thead_close'           => '</thead>',
          'heading_row_start'     => '<tr>',
          'heading_row_end'       => '</tr>',
          'heading_cell_start'    => '<th>',
          'heading_cell_end'      => '</th>',
          'tbody_open'            => '<tbody>',
          'tbody_close'           => '</tbody>',
          'row_start'             => '<tr class=lightgrey>',
          'row_end'               => '</tr>',
          'cell_start'            => '<td>',
          'cell_end'              => '</td>',
          'row_alt_start'         => '<tr class=white>',
          'row_alt_end'           => '</tr>',
          'cell_alt_start'        => '<td>',
          'cell_alt_end'          => '</td>',
          'table_close'           => '</table>'
     );
     $this->load->library('table');
     $this->table->set_template($template);
     $c0 =  array('idnew_table', 'evento', 'data', 'note', 'segno1', 'segnox', 'segno2', 'segnoGG', 'segnoNoGol','icon');
     $this->table->set_heading($c0 );   
     $this->load->database();
     $this->load->model('Genius_model','genius'); 
     $weakTeam =$this->genius->VinceiteGG(); 
//$data['numero'] = ":  " . $weakTeam[1];
//$this->load->view( 'SquadreDeboliinsertForm', $data  );
     return  $this->table->generate($weakTeam); 
}
public function DialogSquadreDeboli(){
     $template = array(
          'table_open'            => '<table border="1" cellpadding="4" cellspacing="0" width="100%" >',
          'thead_open'            => '<thead>',
          'thead_close'           => '</thead>',
          'heading_row_start'     => '<tr>',
          'heading_row_end'       => '</tr>',
          'heading_cell_start'    => '<th>',
          'heading_cell_end'      => '</th>',
          'tbody_open'            => '<tbody>',
          'tbody_close'           => '</tbody>',
          'row_start'             => '<tr class=lightgrey>',
          'row_end'               => '</tr>',
          'cell_start'            => '<td>',
          'cell_end'              => '</td>',
          'row_alt_start'         => '<tr class=white>',
          'row_alt_end'           => '</tr>',
          'cell_alt_start'        => '<td>',
          'cell_alt_end'          => '</td>',
          'table_close'           => '</table>'
     );
     $this->load->library('table');
     $this->table->set_template($template);
//   $this->table->set_heading($c4 );
     $this->load->database();
     $this->load->model('Squadre_model','squadre');         
     $weakTeam =$this->squadre->ViewSquadre();    
//$data['numero'] = ":  " . $weakTeam[1];
//$this->load->view( 'SquadreDeboliinsertForm', $data  );
     return  $this->table->generate($weakTeam[0]); 
}
public function formPdf  (){
     $this->load->library('calendar');       
     $data['calendar']= $this->calendar->generate();
     $data['sqlresult']=(isset($_GET['filtraData']))   ? $_GET['pdfTableprima'] : 'dddd';
          //   $this->load->view( 'PdfinsertForm', $data  );
          $this->load->view( '/boot4/InserimentoPronosticiView', $data  );
}
public function tools  (){
      $this->load->model('Config_model','cfg');             
     $this->load->library('calendar');       
     $data['calendar']= $this->calendar->generate();
     $data['sqlresult']= "sql ";
     $data['valueMax']=$this->cfg->get_config_value('valoreMax');
     $data['valuemin']=$this->cfg->get_config_value('valoreMin');
     $this->load->view( '/boot4/viewTools', $data  );
}
/*
     Roma      19 June 2020 (Friday)0
     TODO:          this
     Commento php quest a viene chiamata Per inserimento delle Risultati 
     praticamente funziona in 2 botte
     1) la prima prende i dati rozzi  del primo campo  e li rimette  a posto 
     2) crea un sql piutttosto lungo ma ordinato e legibile eventualmente modificabile
          che viene insnerito  nel database
          Risultati Inserimento   crea una pagina vuota con gli elementi gia predispsti
          Quando i dati sono bellli e pronti dalla stessa pagina vanno a finire dnel db 
          siccome ha riutilizzato la stessa funzione deil insimrneto dati delle partite 
          faceva casino  aggiustavi una parte e spaccavi dall altra
*/
public function risInsert ( $val =null ){
echo $val;
     $this->load->library('calendar');
     $template = array(
          'table_open'            => '<table  id="tableNoGol" border="1" cellpadding="4" cellspacing="0"  >',
          'thead_open'            => '<thead>',
          'thead_close'           => '</thead>',
          'heading_row_start'     => '<tr>',
          'heading_row_end'       => '</tr>',
          'heading_cell_start'    => '<th>',
          'heading_cell_end'      => '</th>',
          'tbody_open'            => '<tbody>',
          'tbody_close'           => '</tbody>',
          'row_start'             => '<tr class=lightgrey>',
          'row_end'               => '</tr>',
          'cell_start'            => '<td>',
          'cell_end'              => '</td>',
          'row_alt_start'         => '<tr class=white>',
          'row_alt_end'           => '</tr>',
          'cell_alt_start'        => '<td>',
          'cell_alt_end'          => '</td>',
          'table_close'           => '</table>'
     );
     $this->load->library('table');
     $this->table->set_template($template);
     $c0 =  array('evento',  'SquadraA', 'SquadraB', 'ris1', 'ris2',  '', 'data','ris1t','champ','sx','gi');
     $this->table->set_heading($c0 );
     $this->load->database();
     $this->load->model('Risultati_model','risultati');

/*Visualizza gli ultimi inserimetni  */
     $campionato = (isset($_POST['campionato']))? $_POST['campionato'] : null ;
     $ultimiRisultati =$this->risultati->risultatiRegistrati($campionato);
     $data['calendar']= $this->calendar->generate();
     $data['sqlresult']= "Risultati Partite: 20 ultimi risultati ".$campionato;
     
     $web =    $this->table->generate($ultimiRisultati);    
     $data['ultimiElementiINseriti']=$web;   
     $web =$this->risultati->risultatiDoppi($campionato);


     $c0 =  array('Gi.ta',  'Teams');
     $this->table->set_heading($c0 );
     $webTable = $this->table->generate(  $web );
     
     $data['NumeriEventiInGioranta']=$webTable;   
     $this->load->model('Squadre_model','squadre');         
     $data['tipologia_squadre']    = $this->squadre->select_drop_menu_squadre();
          //   $this->load->view( 'RisinsertForm', $data  );
     $this->load->view( '/boot4/InserimentoRisultatiView', $data  );
}
     /*
     una volta che i datison stati ad occhio verificati
     li invio al database per l'insermento 
     */
     public function SendToDbRisultati(){
          $this->load->database();
          $this->load->library('calendar');       
          $data['calendar']= $this->calendar->generate();        
          $data['sqlresult'] = "" ;
          $desc          = null ;
          $sql           = $_POST['sql_paramPDF'];          
          $arr = explode("xxx", $sql );
          $ret = null;
          $arr_conta  = count($arr );   
          foreach ($arr as  $value) {
    if (strlen($value)> 25){
           $ret =        $this->db->query( $value );
     } 
}
          $_POST['sql_paramPDF'] = null ;
          $data['sql_paramPDF']=null;
          $this->risInsert();  // richiamo la mia pagina d i inserimento 
     }
/*
     una volta che i datison stati ad occhio verificati
     li invio al database per l'insermento 
     */
     public function SendToDb(){
          $this->load->library('calendar');
          $data['calendar']= $this->calendar->generate();        
          $data['sqlresult'] = "" ;
          $desc          = null ;
          $sql           = $_POST['sql_paramPDF'];     
          $arr = explode("xxx", $sql );
          $this->load->database();
          $this->load->model('Genius_model','genius');      
          $count =0 ;
          foreach ($arr as  $value) {
               if (strlen($value)> 10)
                $this->db->query( $value );  
          }
          $_POST['sql_paramPDF'] = "" ;
          $this->load->view('/boot4/PdfinsertForm', $data );
     }
     public function add(){
          /*carico il database e inserisco i valori che vogli
          */
          //die('add');
          $this->load->database();
          $this->load->model('Genius_model','genius');      
          $ret =    $this->genius->add_elementi();     
          $this->genius->somma();  
          //$this->index();
          echo $ret;
     }
     public function ajax_remove(){
          /*carico il database e inserisco i valori che vogli
          */
          //die('add');
          $this->load->database();
          $this->load->model('Genius_model','genius'); 
          $id = $_GET['id'];  
          $idStanely =   $this->genius->id_2_stanley($id);
          $ret =    $this->genius->ajax_delete_scelte($id); 
          $this->genius->somma();  
          //$this->index();
          echo $idStanely;
     }
     /*
               bilanciamento sta a significare che le perdite vengono attutite
               nel senso che invece di perdere tutto preferisco perdere suddividento
               le schedine  in maniera completamente randomica
     */
public function BilanciamentoRiscio($parameter=0){
     echo $parameter;
     //   $filtraData = $_GET['filtraData'];
     //   $filtraData = null ;
     $filtraData = 'scegli' ; // quelllo con input caseella
     $this->load->library('calendar');  
     $this->load->database();
     $this->load->model('Genius_model','genius');
     $data['calendar']= $this->calendar->generate();   
     /* Dal model ottento il prodotto  */
     $scr =    $this->genius->somma($filtraData); 
     /* Dal model ottento le scquadre scelte */
     if ( $parameter ==10){
          $filtraData = "bilanciamentoRischio100";
     }
     if ( $parameter ==1000){
          $filtraData = "bilanciamentoRischio1000";
     }
     if ( $parameter =='data'){
          $filtraData = "bilanciamentoRischioXdata";
     }
     $newArraySh = $this->genius->SquadreScelte($filtraData);    
     $elementi =         count($newArraySh);
     if ( $parameter =='data'){
     } else 
     {
          shuffle($newArraySh);
     }
     // randomizzo
//   $newArraySh =  shuffle($squadre_scelte);
// var_export($newArraySh);
     $money  = 1 ;
     $money1 =1 ;
     $money2 = 1;
     $table  = "";
     $table1  = "";
     $table2  = "";
     $pari = [];
     $dispari = [] ;
     $value = null ;
     if ($elementi >= 0 and $elementi < 11 )
     {
          //   echo " dividi et impera ";
          foreach ($newArraySh as  $key=>$value) {
                    # code...
               if ($key & 1) {
                    $pari[] = $value ;
                         //$this->table->add_row($value);
                    $money = $money  * $value['quota'];
               } else {
                         //echo $key ;
                    $dispari[] = $value; 
                    $money1 = $money1  * $value['quota'];
               }
          }
          $table  = $this->createTabella($pari);
          $table1 =      $this->createTabella($dispari);         
     } elseif ( $elementi >10 )
     {
          $c = 0 ;
                    $conta = 0; // se conta arriva a 18 fine esce
                    foreach ($newArraySh as  $key=>$value) {
                    # code...
                         if ($conta >14){
                              break ;
                         }
                         if ($c === 0 ) {
                              $pari[] = $value ;
                              $money = $money  * $value['quota'];
                              $c = 1 ;
                         //$this->table->add_row($value);
                         } elseif ($c ===1  ) {
                              $dispari[] = $value; 
                              $money1 = $money1  * $value['quota'];
                              $c = 2 ; 
                         } elseif ($c === 2) {
                              $altri[] = $value; 
                              $money2 = $money2  * $value['quota'];
                              $c = 0 ;
                         }
                         $conta++;
                    }
                    $a = $this->createTabella($pari);
                    $b =      $this->createTabella($dispari);
                    $c =      $this->createTabella($altri);
                    $table = $a ;
                    $table1 =$b ;
                    $table2 =$c  ; 
               } elseif ( $elementi >=13 and $elementi <= 15)
               {
                    foreach ($newArraySh as  $key=>$value) {
                    # code...
                         if ($key & 1) {
                              $pari[] = $value ;
                              $money = $money  * $value['quota'];
                         //$this->table->add_row($value);
                         } else {
                              echo $key ;
                              $money1 = $money1  * $value['quota'];
                              $dispari[] = $value; 
                         }
                    }
                    $a = $this->createTabella($pari);
                    $b =      $this->createTabella($dispari);
                    $c =      $this->createTabella($dispari);
                    $table = $a ;
                    $table1 =$b ;
                    $table2 =$c  ; 
               }
               //   $a = $this->table->generate($newArraySh);
     //   var_dump($table);
               $data['Rischio']   = $table   ;
               $data['MoneyRischio']   =   $money    ;
               $data['Rischio1']   = $table1   ;
               $data['MoneyRischio1']   = $money1   ;
               $data['Rischio2']   = $table2   ;
               $data['MoneyRischio2']   =  $money2 ;
               $data['RischioTesto'] = "Riordinamento per  minor rischio";
               $this->load->view('/boot4/BilanciamentoRischioView',  $data  );
          }
/*
     statistica in casa fuori casa 
*/
     public function fc(){
          $this->load->database();
          $this->load->model('Genius_model','genius');      
          $ret =    $this->genius->FuoriCasa();   
          //$this->index();
          echo $ret;
     }
    public function ajax_lista_storica()
    {
        $SquadreScelteTemplate = array(
                       'table_open'            => '<table id="squadreScelte" border="1"  class="compact hover"  width="100%">',
                       'thead_open'            => '<thead class="red" align="center">',
                       'thead_close'           => '</thead>',
                       'heading_row_start'     => '<tr>',
                       'heading_row_end'       => '</tr>',
                       'heading_cell_start'    => '<th>',
                       'heading_cell_end'      => '</th>',
                       'tbody_open'            => '<tbody>',
                       'tbody_close'           => '</tbody>',
                       'row_start'             => '<tr class=lightgrey>',
                       'row_end'               => '</tr>',
                       'cell_start'            => '<td>',
                       'cell_end'              => '</td>',
                       'row_alt_start'         => '<tr class=white>',
                       'row_alt_end'           => '</tr>',
                       'cell_alt_start'        => '<td>',
                       'cell_alt_end'          => '</td>',
                       'table_close'           => '</table>'
                  );
          $this->load->library('table');
          $this->load->model('Genius_model','genius');
          $this->load->database();
          $arr =    $this->genius->ajax_lista_storica();
          $table  =      $this->table->generate($arr);
          $this->table->set_template($SquadreScelteTemplate);
          echo   $table  ;
    }
    
            /**
            * Doc comment
            * 
            * $squadra1 = string
            * $ssquadra2 = string
            * 
            * @return string
            * */ 
    private function createTabella( $arr )
    {
          $SquadreScelteTemplate = array(
               'table_open'            => '<table id="squadreScelte" border="1"  class="compact hover"  width="100%">',
               'thead_open'            => '<thead class="red" align="center">',
               'thead_close'           => '</thead>',
               'heading_row_start'     => '<tr>',
               'heading_row_end'       => '</tr>',
               'heading_cell_start'    => '<th>',
               'heading_cell_end'      => '</th>',
               'tbody_open'            => '<tbody>',
               'tbody_close'           => '</tbody>',
               'row_start'             => '<tr class=lightgrey>',
               'row_end'               => '</tr>',
               'cell_start'            => '<td>',
               'cell_end'              => '</td>',
               'row_alt_start'         => '<tr class=white>',
               'row_alt_end'           => '</tr>',
               'cell_alt_start'        => '<td>',
               'cell_alt_end'          => '</td>',
               'table_close'           => '</table>'
          );
          $this->load->library('table');
          $c0 =  array('Action','Note', 'Evento ',' Data ','time' ,'scegli','Stanley ',  ' 1 ',' X ' ,' 2 ' , ' GG ',' NG ', 'UN25', 'OV25', '1X','2X', '12' , 'Scelta'   );
          $this->table->set_heading($c0 );
          $this->table->set_template($SquadreScelteTemplate);
          $table  =      $this->table->generate($arr);
          return  $table  ;
     }

          /**
          * Doc comment
          * 
          * $squadra1 = string
          * $ssquadra2 = string
          * 
          * @return string
          * */   
         public function GetFromDirettaForm()
         {
             $x=0;
             $sq=null;
             $this->load->model('Genius_model', 'genius');
             $this->load->library('calendar');

             $this->load->database();
             $data['calendar']= $this->calendar->generate();          
             $desc       = null  ;
             $eventoRud1 = null ;
             $eventoRud2 = null ;
             $eventoRud3 = null ;
             $sql_2form  = null  ;
             $sqli       = null  ;
             $campionato      = $_POST['campionato'];
             $dataEvento      = $_POST['EventoDataAnno'];
             $dataPrecedente    = $_POST['pdfTableprima'];
             $desci            = $_POST['pdftable'];
             $giornata        = $_POST['Giornata'];

             $this->load->model('Config_model', 'cfg'); 
             $desc  =  $this->cfg->cancellaLineeBianche($desci);
             var_export($desc);

             die();

             if (!is_null($desc)) {
                    $desc=rtrim($desc);
                    $eventoRud4= str_replace(":00 ", ":00///", $desc);
                    $eventoRud0= str_replace(":30 ", ":30///", $eventoRud4);
                    $eventoRud1= str_replace(".", ".", $eventoRud0);
                    $eventoRud2= str_replace(")", ") /n", $eventoRud1);
                    $eventoRud3= str_replace("(", "///(" ,$eventoRud2);
                    $strlinea   = explode("/n",  $eventoRud3);     
                       // values cioe la seconda riga (da non riportare) nel ciclo                            
                   $sqli = " insert into `schedine`.`RisDiretta` ( data,squadraA,squadraB,risA,risB, Campionato,RisPrimoTempo,Giornata) ";
                   $sq=null ;
               while ( $x < count($strlinea) -1  ) 
                {
                     $string = null ;
                     $risultatoPrimoTempo =  substr($strlinea[$x], -8,-1);
                     $left = ltrim($strlinea[$x]);
                     $strvalues   = explode("\n" ,$left);  
                     var_export($strvalues);
                     $InsData =$strvalues[0]; // data 13.06. 18:30
                     $pattern = '/(\d+).(\d+). (\d+):(\d+)/i';
                     // $replacement= $dataEvento.'-${2}-$1 $3:$4:00'; // dataevento 2020 2021
                     $replacement= $dataEvento.'-${2}-$1'; // dataevento 2020 2021
                     $dataE =  preg_replace($pattern, $replacement, $InsData);
                     $db_sql = str_replace("2020", $dataEvento, $dataE); //per default 2020 quest ano
                     $db_sql      =  "'". trim($db_sql)."'";
                     $db_sql      .= ",'".trim($strvalues[1])."'";
                     $db_sql      .= ",'".trim($strvalues[2])."'";


                    $db_sql .= ",'".trim($strvalues[3]) ."','".trim($strvalues[5])."'";
                    //$string ="Real Madrid 1 -";
                    $pattern = '/(\d+) - (\d+)/i';
                    $replacement = ', \'$1\', \'$2\' ';
                    $db_sqla =  preg_replace($pattern, $replacement, $db_risultato);
                    // $db_sql .= trim($db_sqla);
                    $db_sql .= ",'".trim($campionato) . "'";
                    $db_sql .= ",'".$risultatoPrimoTempo. "'";
                    $db_sql .= ",'".$giornata. "'";
                    $sq .=  $sqli   ." VALUES (" . $db_sql ."); xxx \n";
                    $x++;
        }
        $data['pdfTableprima'] = $dataPrecedente .$sq ;  // serve per memorizzare ulterirei  squadre in gionri diversi
        $data['sqlresult'] =   $dataPrecedente.$sq ;
        $this->load->model('Squadre_model','squadre');      
        $data['tipologia_squadre'] = $this->squadre->select_drop_menu_squadre();
        $this->load->view('RisinsertForm', $data );
     }
    }
public function AggiungiDataOraAuto ($string ){
//$string ="Domenica 01 marzo 2020";
$pattern = '/(\w*) (\d*) (\w*) (\d+)/i';
 $mese = array ("gennaio"=>"01","febbraio"=>"02","marzo"=>"03","aprile"=>"04","maggio"=>"05","giugno"=>"06","luglio"=>"07","agosto"=>"08","settembre"=>"09","ottobre"=>"10","novembre"=>"11","dicembre"=>"12");
$replacement = '${4}-xx-${2}';
$AnnoGiorno = preg_replace($pattern, $replacement, $string);
$replacement1 = '${3}';
$MeseLungo = preg_replace($pattern, $replacement1, $string);
$m = $mese[trim($MeseLungo)];
$ret = str_replace("xx", $m ,$AnnoGiorno);
//echo $ret ;
return $ret ;
}
public function GetFromPdfForm(){  
     /* TODO 
     devi fare questo  this 10:26  10 April 2021 (Saturday)
          1 ) verifica che non faccia parte dei nomi speciali
          2 ) verifica che stia tra le squadre e campionati
          3 ) registra eventuali erroe 
     */
     $this->load->database();
     $this->load->model('Genius_model','genius'); 
     $SquadraDacontrollare = null  ;          
     // quelli che sono nelle squadre di team 
     $sql = null ;
     $this->load->database();
     /* Fix 11:10 10 April 2021 (Saturday)
     Gli elementi che vengono  registrati come PDF possono essere minori
     di quelli creati con insert , basta mettere un uno elemento di spazio
     in fondo , cmq verificare che i due conti tornano  è semplice .
     */
     /* TODO 
     devi fare questo  Attenzione questa  è una vista sul database
     NON è precisa sulle squadre che passano dalla serie B alla A 
     perchè per farlo deve registare due eventi  fuori casa e in casa
     Potrebbero mancare degli elemeenti momentaneametne     
     */
     $sql = " select squadra  as 'team' from schedine.SquadreECampionati";           
     $query  =   $this->db->query($sql); 
     $res =  $query->result_array();
     if ( isset( $res)){
          $SquadraDacontrollare  =    $res;
     } else 
     {
            $error = $this->db->error(); 
            die($error);
     }
     $cerca  = null;
     foreach ($res as $key => $value) {
          $cerca[]  = $value['team'];
          # code...
     }
     // fine ricerca del team                     
     $checkSquadre = "Questi elementi NON sono stati trovati , corrgere Back o eliminarli  ";
     $x                       =0;
     $sq                 =null;
     $desc                    = null  ;
     $sql_2form               = null  ;
     $sqli                    = null  ;
     $dataEvento         = $_POST['EventoData'];
     $dataPrecedente     = $_POST['pdfTableprima'];
     $desc                    = $_POST['pdftable'];
     $tipologiaCampionato =$_POST['tipologiaCampionato'];
echo $tipologiaCampionato ;
     $DataAutomatica     = null ;
     if ( ! is_null($desc)   );
     {
               //   echo $desc  ;
          // totale delle linee 
             $strlinea   = explode("\n" , $desc);
//echo (ENVIRONMENT === 'development')?      print_r($strlinea):'';   
          // values cioe la seconda riga (da non riportare) nel ciclo 
     $sqli = " INSERT INTO `schedine`.`pronostici` (`note`,`time`,`evento`,`segno1`,`segnox`,`segno2`,`dc1x`,`dc2x`,`dc12`,`segnoUO2`,`segnoUnder25`,`segnoGG`,`segnoNoGol`,`data`) " ;
               //   $strvalues  = explode("\t", $strlinea[1]);
          //   echo  $colfield . "<br>";
     while (  $x < count ( $strlinea)  -1 ) 
     {
          if (strlen($strlinea[$x]) < 40){
               $DataAutomatica=  $this->AggiungiDataOraAuto($strlinea[$x]);                         
               $x++;
          }
          #12862    15:30     [Germania / Bundesliga] Augsburg - Lipsia    6,75 5,00 1,40 2,87 1,16 1,09 2,80 1,38 1,57 2,25
          $col1 = null ;
          $str1 = null ;      
          $col1 = explode ("\t", $strlinea[$x]);  
          var_dump($col1);
          $col1[12]=trim($col1[12]);    
               /* Cancello gli elementi prima  di inserirlli */
          $evento = $col1[2];
     $evento = str_replace("[Europa League / Europa League ]", "[EuropaLeague / EuropaLeague] ", $evento);
     $evento = str_replace("[Champions League / Champions League]", "[Champion / Champ]", $evento);
     $evento = str_replace("[Svezia / Svezia I Div]", "[Svezia / AllSveskan ]", $evento);
     $evento = str_replace("[Giappone / Giappone I Div]", "[Japan / J1]", $evento );
     $evento = str_replace("[Giappone / Giappone 1]", "[Japan / J1]", $evento); 
     $evento = str_replace("[Italia / Serie A]", "[Italy / Serie A]", $evento);
     $evento = str_replace("[Italia / Serie B]", "[Italy / Serie B]", $evento);
     $evento = str_replace("[Germania / Bundesliga]", "[Germany / Bunden]", $evento);
     $squadre = explode("-", $evento ); 
     $string =$squadre[0];
     $pattern = '/\[(\w*) \/ (\w*|\w*\s\w*|\w*\s\w*\s\w+)\] (\w*|\w*\s\w*)/i';
     $replacement = '${3}';
     $squadraA = preg_replace($pattern, $replacement, $string);        
     $squadraB = $squadre[1];
     $AVaString=null;
     $BVaString=null;
    echo "A " .  $squadraA . "-    " . "B". $squadraB;
     $AVaString =   $this->SquadraNome(trim($squadraA));    // vengono appicciati
     $BVaString =   $this->SquadraNome(trim($squadraB));
     $AVaString = ($AVaString === "non trovato")? trim($squadraA) :   $AVaString ;  // prima in  caso di modifiche
     $BVaString = ($BVaString === "non trovato")? trim( $squadraB) :   $BVaString ;   // prima in caso  di modifiche
          //$str= "[Spagna / LaLiga] Getafe - Barcellona"  ;
          $Numeberkey = array_search($AVaString , $cerca    ); // $key = 2;
          $Numberkey1 = array_search($BVaString , $cerca    ); // $key = 2;
          $this->load->model("Config_model","cfg");
      if (! $Numeberkey ) {
               $checkSquadre  .="<div class='alert alert-danger' ><span class='evi'>".$AVaString."</span></div>";
               $this->cfg->set_evento_Storico("errori importo " . $squadraA .">". $AVaString . ">" . $Numeberkey,0);              
          }
          if (! $Numberkey1 ) {
               $checkSquadre  .="<div class='alert alert-danger' ><span class='evi'>".$BVaString."</span></div>";
               $this->cfg->set_evento_Storico($squadraB .">". $BVaString . ">" .$Numberkey1 ,0);
          }
          $str = $evento;
          $str=substr($str,0, strpos($str, "]")+1);
          $eventoLong = $str ." ". $AVaString ." - " . "" .$BVaString ." ";
          // echo $eventoLong ."</br>";
          $col1[2]= $eventoLong; 
          $this->genius->DeleteInsert( $col1[0]); 
          array_push($col1, $DataAutomatica); // aggiungo la data alla fine
          $str1 = implode("'*'", $col1);
          // converto i decimali Us in italiani
          $str1 =  str_replace(",", ".", $str1);
          //111echo $str1;
          // converto i campi fake con lo stelletta con la virgola 
          $str1 =  str_replace("*", ",", $str1);
          //        $str1 =  str_replace("-", "0", $str1);
          //       $str1 =  str_replace(" ", "", $str1);
          $str1 = trim($str1);  
          $sq .=  $sqli   . " VALUES ('" . $str1 ."'); xxx \n";       
          $x++;
          }
     $data['pdfTableprima'] = $sq.$dataPrecedente  ;  // serve per memorizzare ulterirei  squadre in gionri diversi
     $data['sqlresult'] = $sq . $dataPrecedente;
     $data['CheckNominativi'] = $checkSquadre;
     $this->load->view('/boot4/PdfinsertForm', $data );
}
}
     /*
               inserisci i dati dalla finestra di dialogo  
               help se clicchi piu volte sullo stesso bottone non  passi ad
               update la seconda volta e va in errore .
               insert updtate   errore
               update update  no errore 
     */
public function ajax_add(){
     $this->load->database();
     $this->load->model('analisi_model','analisi');
     $id = $_POST['idanalisi'];
     if ( $id > 0 ){
     // update
          $this->analisi->update_analisi_ajax($id);
          echo "updateajax";
     } else 
     {
          // insert 
          $this->analisi->insert_analisi_ajax();
               echo "insertajax";
     }
     }
public function ajax_nomesquadra(){
     $sq1 = $_GET["sq1"];
     $sq2 = $_GET["sq2"];
      $this->load->model('Config_model','cfg');   

     $x= $this->cfg->get_config_value("squadraMax");
      $this->cfg->set_config_squadre("sq".$x , $sq1,$sq2 );
      $x++;
      $this->cfg->set_config_value("squadraMax",$x,"numero incrementale squadra");   
}
public function changeMoney(  $number ){ 

     return $number ;
// Italian national format with 2 decimals`
     $fmt = new NumberFormatter( 'de_DE', NumberFormatter::CURRENCY );
return  $fmt->formatCurrency($number, "EUR")."\n";
}
/*
     Roma      20:39/06/2020
     TODO:          squadra  nome cambia alla fase iniziale il nome della squadra inserendola in maniera
     corretta e definitiva dentro alle database scommesse. In questa maniera non bisogna 
     ricorreggere tutte le volte ma lo si fa all'nizio ed e finta
     unica accoretzza  
     siccome ci sono due squadre in diretta   che si chiama Gamba Osaka  e Cerzo Osaka che 
     in diretta   si chiamano  G-Osaka e C-Osaka , ma siccome  il trattino
     è un campo di sepazazione non puo essere camibaot
     Commento php
          quando tagli gli elementi con lo 0  esite una o piu squadre 
          come lo Schale04  quindi la striga viene sbagliata
          15:04  15 February 2021 (Monday)
          FC POrto non lo trovi percheè campionato Portoghese che non segui !!!!
*/
public   function SquadraNome($sqa)
                    {
                         $check[] = ['squadra'=>'Ascoli Calcio 1898 Fc'    ,    'nome'=>  'Ascoli'];    
                         $check[] = ['squadra'=>'Atalanta Bc'    ,    'nome'=>     'Atalanta']; 
                         $check[] = ['squadra'=>'Bologna Fc 1909'     ,    'nome'=>     'Bologna'];  
                         $check[] = ['squadra'=>'Chievo Verona'  ,    'nome'=>      'Chievo'];
                         $check[] = ['squadra'=>'Delfino Pescara 1936'     ,    'nome'=>'Pescara'];      
                         $check[] = ['squadra'=>'Fc Inter Milano'     ,    'nome'=>     'Inter'];  
                         $check[] = ['squadra'=>'Hellas Verona'  ,    'nome'=>     'Verona'];  
                         $check[] = ['squadra'=>'Ifk Goteborg'   ,    'nome'=>' Göteborg'];
                         $check[] = ['squadra'=>'Ifk Norrkoping Fk'   ,    'nome'=>'Norrkoping'];
                         $check[] = ['squadra'=>'Juventus Fc'    ,    'nome'=>     'Juventus'];  
                         $check[] = ['squadra'=>'Manchester City Fc'  ,    'nome'=>'Manchester City'];   
                         $check[] = ['squadra'=>'Manchester United'        ,'nome'=> 'Manchester Utd'];     
                         $check[] = ['squadra'=>'Parma Calcio 1913'   ,    'nome'=>        'Parma'];
                         $check[] = ['squadra'=>'Perugia Calcio Spa'       ,'nome'=>     'Perugia'];   
                         $check[] = ['squadra'=>'Real Valladolid'     ,    'nome'=> 'Valladolid'];      
                         $check[] = ['squadra'=>'Sheffield United'    ,    'nome'=> 'Sheffield Utd'];
                         $check[] = ['squadra'=>'Ss Lazio'  ,    'nome'=> ' Lazio']; 
                         $check[] = ['squadra'=>'Torino Fc' ,    'nome'=>     ' Torino']; 
                         $check[] = ['squadra'=>'Tottenham Hotspur Fc'     ,    'nome'=> 'Tottenham']; 
                         $check[] = ['squadra'=>'Varbergs Bois Fc'    ,    'nome'=>'Varbergs'];
                         $check[] = ['squadra'=>'Virtus Entella'      ,'nome'=>        'Entella'];    
                         $check[]= ['squadra'=>'Ac Monza'   ,    'nome'=>'Monza'];
                         $check[]= ['squadra'=>'Aik','nome'=>'AIK Stockholm'];            
                         $check[]= ['squadra'=>'Arminia Bielefeld'    ,    'nome'=>'Bielefeld'];
                         $check[]= ['squadra'=>'As Monaco Fc'    ,    'nome'=>  ' Monaco'];
                         $check[]= ['squadra'=>'Athletic Bilbao' ,    'nome'=>   ' Ath. Bilbao'];  
                         $check[]= ['squadra'=>'Atletico Madrid' ,    'nome'=>'Atl. Madrid'];
                         $check[]= ['squadra'=>'Augsburg'   ,    'nome'=>'Augusta'];
                         $check[]= ['squadra'=>'Bayer Leverkusen'     ,    'nome'=>'Leverkusen'];
                         $check[]= ['squadra'=>'Bayern Monaco','nome'=>'Bayern'];
                         $check[]= ['squadra'=>'Bologna Fc' ,    'nome'=>'Bologna'];
                         $check[]= ['squadra'=>'Borussia Dortmund'    ,    'nome'=>'Dortmund'];
                         $check[]= ['squadra'=>'Borussia Monchengladbach'  ,    'nome'=>'Monchengladbach'];
                         $check[]= ['squadra'=>'Cerezo Osaka','nome'=>'C/Osaka']; // occhio al trattino C-Osaka in chek
                         $check[]= ['squadra'=>'Consadole Sapporo'    ,    'nome'=>'Sapporo'];
                         $check[]= ['squadra'=>'Deportivo Alaves','nome'=>'Alaves'];
                         $check[]= ['squadra'=>'Digione Fco','nome'=>   'Dijon'];
                         $check[]= ['squadra'=>'Digione','nome'=>   'Dijon'];
                         $check[]= ['squadra'=>'Eintracht Francoforte','nome'=>'Francoforte'];
                         $check[]= ['squadra'=>'Eintracht','nome'=>'Francoforte'];
                         $check[]= ['squadra'=>'Espanyol Barcellona','nome'=>    'Espanyol'];
                         $check[]= ['squadra'=>'Espanyol Barcellona','nome'=>'Espanyol'];
                         $check[]= ['squadra'=>'Everton Fc','nome'=>'Everton'];  // modificato il 11:46 19 April 2021 (Monday)
                         $check[]= ['squadra'=>'Falkenbergs Ff','nome'=>'Falkenbergs'];
                         $check[]= ['squadra'=>'Gamba Osaka','nome'=>'G/Osaka']; // occhio al trattino è separatore
                         $check[]= ['squadra'=>'Getafe Cf','nome'=>'Getafe']; // occhio al trattino è separatore
                         $check[]= ['squadra'=>'Hertha Berlino','nome'=>'Hertha'];
                         $check[]= ['squadra'=>'Ik Sirius Fk','nome'=>'Sirius'];
                         $check[]= ['squadra'=>'Kalmar Ff','nome'=> 'Kalmar'];
                         $check[]= ['squadra'=>'Kashima Antlers','nome'=>'Kashima'];
                         $check[]= ['squadra'=>'Kashiwa Reysol','nome'=>'Kashiwa'];
                         $check[]= ['squadra'=>'Lille','nome'=>'Lilla'];                       
                         $check[]= ['squadra'=>'Lipsia','nome'=>'RB Lipsia'];
                         $check[]= ['squadra'=>'Losc Lille','nome'=>'Lilla'];
                         $check[]= ['squadra'=>'Lr Vicenza','nome'=>'Vicenza'];
                         $check[]= ['squadra'=>'Mainz','nome'=>'Magonza'];
                         $check[]= ['squadra'=>'Malmo Ff' ,'nome'=> 'Malmo FF'];                         
                         $check[]= ['squadra'=>'Manchester United Fc','nome'=>'Manchester Utd'];
                         $check[]= ['squadra'=>'Nagoya Grampus','nome'=>' Nagoya'];
                         $check[]= ['squadra'=>'Newcastle United Fc','nome'=>'Newcastle'];
                         $check[]= ['squadra'=>'Ogc Nizza','nome'=>'Nizza '];
                         $check[]= ['squadra'=>'Oita Trinita','nome'=>'Oita'];            
                         $check[]= ['squadra'=>'Olympique Marsiglia','nome'=>'Marsiglia'];
                         $check[]= ['squadra'=>'Orebro' ,'nome'=>   'Örebro'];
                         $check[]= ['squadra'=>'Ostersunds Fk','nome'=>'Östersunds'];
                         $check[]= ['squadra'=>'Paris Saint germain Fc','nome'=>'Paris SG'];
                         $check[]= ['squadra'=>'Paris Saint/Germain' ,'nome'=>'Paris SG'];
                         $check[]= ['squadra'=>'Paris Saint/germain' ,'nome'=>'Paris SG'];
                         $check[]= ['squadra'=>'Parma Calcio','nome'=>'Parma'];
                         $check[]= ['squadra'=>'Porto','nome'=>'FC Porto Portogallo'];
                         $check[]= ['squadra'=>'Rc Strasbourg Alsace','nome'=>'Strasburgo'];
                         $check[]= ['squadra'=>'Real Betis','nome'=>'Betis'];
                         $check[]= ['squadra'=>'Real Valladolid','nome'=>'Valladolid'];
                         $check[]= ['squadra'=>'Reggina 1914','nome'=>'Reggina'];
                         $check[]= ['squadra'=>'Saint Etienne','nome'=>'St. Etienne'];
                         $check[]= ['squadra'=>'Sanfrecce Hiroshima','nome'=>'Hiroshima'];                              
                         $check[]= ['squadra'=>'Schalke 04','nome'=>'Schalke'];
                         $check[]= ['squadra'=>'Sheffield United Fc','nome'=>'Sheffield Utd'];
                         $check[]= ['squadra'=>'Sheffield United','nome'=>'Sheffield Utd'];
                         $check[]= ['squadra'=>'Shimizu S/pulse','nome'=>'Shimizu'];
                         $check[]= ['squadra'=>'Shimizu Spulse','nome'=>'Shimizu'];
                         $check[]= ['squadra'=>'Shonan Bellmare','nome'=>'Shonan'];            
                         $check[]= ['squadra'=>'Spezia Calcio' ,'nome'=>'Spezia'];
                         $check[]= ['squadra'=>'Stade Rennes Fc','nome'=>'Rennes'];
                         $check[]= ['squadra'=>'Tokushima Vortis','nome'=>'Tokushima'];
                         $check[]= ['squadra'=>'Tottenham Hotspur Fc','nome'=>'Tottenham'];
                         $check[]= ['squadra'=>'Urawa Red Diamonds','nome'=>'Urawa'];
                         $check[]= ['squadra'=>'Urawa Red Diamonds','nome'=>'Urawa'];
                         $check[]= ['squadra'=>'Vegalta Sendai','nome'=>'Vegalta Sendai'];
                         $check[]= ['squadra'=>'Vicenza','nome'=>'L.R. Vicenza'];
                         $check[]= ['squadra'=>'Vissel Kobe','nome'=>'Kobe'];
                         $check[]= ['squadra'=>'Werder Brema','nome'=>'Brema'];
                         $check[]= ['squadra'=>'West Ham United Fc','nome'=>'West Ham'];
                         $check[]= ['squadra'=>'Wolverhampton','nome'=>'Wolves'];
                         $check[]= ['squadra'=>'Yokohama Marinos','nome'=>'Yokohama M.'];
                         $check[]= ['squadra'=>'Yokohama','nome'=>'Yokohama FC'];
                         $check[]= ['squadra'=>'FC Porto Portogallo','nome'=>'Porto'];              
                         $check[]= ['squadra'=>'Degerfors If','nome'=>'Degerfors'];  
                         $squad = "non trovato";            
                         foreach($check as $team ){
                         //echo $sqa  ;
                              if( strcmp( $team['squadra']  ,  $sqa  )== 0)  {            
                                        $squad =  $team['nome'];                     
                                        echo "Modificato:" . $squad . "</br>";
                                        return $squad ;
                              } 
                         }
                         return $squad  ;
          }
/*
     Roma  09/06/20
     TODO: mancavano le tabelle  mancano ancoa molte inforzione
     come le procedur e le viste
     se aggiungi unatabella qua va inserita
     Commento php
     'Genius'
     'Grafico'
     'Main'
     'Matrice'
     'Partite Paregiate'
     'PowerSquadra'
     'RisDiretta'
     'Risutalti'
     'Scommesse'
     'ScommessebAK2'
     'Scommessebak'
     'SerieA'
     'SquadreECampionati'
     'Storico'
     'TopOver25'
     'TopTeam'
     'Tornei'
     'analisi'
     'commenti'
     'config'
     'conversione'
     'giocatori'
     'good'
     'pronostici'
     'squadre'
     'squadreOption'
*/
public    function saveDatabase()
               {
                    $prefs = array(
        'tables'        => array('Grafico','Main','Genius','analisi','commenti','config','conversione','PowerSquadra','pronostici','RisDiretta','Scommesse','squadre','Storico'),   // Array of tables to backup.
        'ignore'        => array(),                     // List of tables to omit from the backup
        'format'        => 'txt',                       // gzip, zip, txt
        'filename'      => 'bkp_SchedineDb.sql',              // File name - NEEDED ONLY WITH ZIP FILES
        'add_drop'      => TRUE,                        // Whether to add DROP TABLE statements to backup file
        'add_insert'    => TRUE,                        // Whether to add INSERT data to backup file
        'newline'       => "\n"                         // Newline character used in backup file
    );
               // Load the DB utility class
                    $this->load->dbutil();
          // Backup your entire database and assign it to a variable
                    $backup = $this->dbutil->backup($prefs);
          // Load the file helper and write the file to your server
                    $this->load->helper('file');
                    write_file('/path/to/bkpSchedine.sql', $backup);
          // Load the download helper and send the file to your desktop
                    $this->load->helper('download');
                    force_download('bkpSchedine.sql', $backup);
               }
     function trim_value(&$value) 
               { 
                    $value = trim($value); 
               }
          }
          