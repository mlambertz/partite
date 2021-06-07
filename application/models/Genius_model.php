<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Genius_model  extends CI_Model {
	const DATA_ANALISI_PARTITE = '2020-09-01';  // variabile settaggio campionato 
	public function matchPromettenti(){
		$ret = NULL  ;          
		$sql = NULL ;
		$this->load->database();
		$sql  ="DROP TABLE IF EXISTS mk " ;
		$this->db->query($sql); 
		$sql = "CREATE TEMPORARY TABLE  mk as select * from TopTeam as t   inner  join  pronostici as p on t.Squadra = p.SquadraHome where  p.data >= curdate()  and t.last5 > 8 
		union
		select * from TopTeam as t   inner  join  pronostici as p on t.Squadra = p.SquadraFuori where  p.data >= curdate()  and t.last5 > 8 ; ";
		$this->db->query($sql); 
		$sql = "select Squadra, Campionato, Last5 , Last10, mk.evento  , data ,time, SquadraHome ,SquadraFuori , concat('<span class=\'edit\'   mk=',  note,'></span> &nbsp;')   ,            
		concat('<evento mk=id=', idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
		concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) , 
		concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' ),
		concat('<evento mk=id=',idnew_table ,'&seg=segnoGG>',segnoGG,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=over25>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=under25>',segnoUnder25,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc1x>',dc1x,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc2x>',dc2x,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc12>',dc12,'</evento>' ) ,Genius.icon  from mk 
		left JOIN
		schedine.Genius ON mk.note = Genius.evento
		order by data asc ;" ;
	$risultatoObj  =   $this->db->query($sql); // $data included 3 param and binding & query to db
	if ( isset($risultatoObj) ){
		$ret  =  $risultatoObj->result_array(); 
	}
	return $ret ;
	}
	/* TODO 
	funzione per la visualizzazione degli scontri che sono 
	comuni ad entrambe. 
	*/
	public function TeamUguali( $param, $shome){
		$ret = NULL  ;          
		$sql = NULL ;
		$this->load->database();
		$sql = " CALL schedine.RISINCOMUNE('{$param}' , '{$shome}' )";		   	
		$risultatoObj  =   $this->db->query($sql); // $data included 3 param and binding & query to db
		//  $error = $this->db->error(); // Has keys 'code' and 'message'
		$ret  =  $risultatoObj->result_array(); 
	return $ret ;
	}
	/*
	Roma      this/06/2020
	TODO:		Serve a rinominare la tabella schedine e veredere
	se i risultati fanno match oppure no
	Commento php
	*/
	public function CreateSchedine(){
		$sql="
		DROP TABLE IF EXISTS `Scommesse` ;
		CREATE TABLE `Scommesse` (
		`index` int(11) NOT NULL AUTO_INCREMENT,
		`Scommessa` varchar(255) DEFAULT NULL,
		`id` int(10) DEFAULT NULL,
		`SquadraHome` varchar(45) DEFAULT NULL,
		`SquadraOUT` varchar(45) DEFAULT NULL,
		`giorno` date DEFAULT NULL,
		`UltimiRisultati` varchar(45) DEFAULT NULL,
		`segno1` double NOT NULL,
		`segnox` double NOT NULL,
		`segno2` double NOT NULL,
		`GolGolSegno` double NOT NULL,
		`SegnoNoGoal` double NOT NULL,
		`all` varchar(45) DEFAULT NULL,
		PRIMARY KEY (`index`),
		UNIQUE KEY `index_UNIQUE` (`index`)
		) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;
		";
		$query = $this->db->query( $sql );
	}
	public function RenameSchedine(){
		$sql ="drop table `schedine`.`ScommessebAK`   ;   ALTER TABLE `schedine`.`Scommesse` RENAME TO  `schedine`.`ScommessebAK` ;";
		$query = $this->db->query( $sql );
		$res =  $query->result_array();
		echo "modificato in scommesseBak";
	}
	/*
	Roma superVittoria 
	TODO:
	Commento php
	Sono le squadre che ha il segno 1 molto basso 
	1.40
	*/
	public function superVittoria ($paramMIn = 1.70 ){	
		$sql ="    SELECT   '<i class=\'fa fa-heart\' aria-hidden=\'true\'></i>Super Vittoria',               CONCAT('<span class=\'edit\'   mk=',  note,'></span> &nbsp;')               
		,  
		data,
		pronostici.evento ,                     
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) , 
		icon
		from    
		schedine.pronostici
		left JOIN
		schedine.Genius ON pronostici.note = Genius.evento
		where  
		pronostici.segno1 between 1.60 and    ".$paramMIn ." or
		pronostici.segno2 between 1.60 and  " .$paramMIn." or 
		pronostici.segnoGG between 1.60 and  " .$paramMIn." or 
		pronostici.segnoNoGol between 1.60 and  " .$paramMIn." or 
		pronostici.segnoUO2 between 1.60 and  " .$paramMIn." or 
		pronostici.dc1x between 1.60 and  " .$paramMIn." or 
		pronostici.dc2x between 1.60 and  " .$paramMIn." or 
		pronostici.dc12 between 1.60 and  " .$paramMIn." 
		having pronostici.data >= now() ";
	// ottengo il valore che cercavo 
		$query = $this->db->query( $sql );
		$res =  $query->result_array();
		return $res ;
	}
	/*
	Roma      this/06/2020
	TODO:		Forse non serve piuù
	Commento php
	*/
	public function bestSegnoGol (){ 
	/*
	Sono le squadre ce hanno il segno 1 molto ma molto basso per
	con un massimo di 6 elementi 
	*/
	$sql =" SELECT good.evento, good.data,  good.segnoGG, good.segnoNoGol, good.segnoUO2, good.segnoUnder25, good.dc1x, good.dc2x,good.dc12 FROM schedine.good inner  JOIN
	schedine.pronostici ON good.idnew_table = pronostici.idnew_table where good.data  > now() -1  limit 20     ";
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	return $res ;
	}
	/*
	Roma this
	TODO:
	Commento php
	*/
	public function bestSegno (){ 
		$sql ="  SELECT idnew_table,data, pronostici.evento , time,               CONCAT('<span class=\'edit\'   mk=',  note,'></span> &nbsp;')         
		,
		concat('<evento mk=id=', idnew_table ,'&seg=1>',100,'</evento>' ) , 
		concat('<evento mk=id=', idnew_table ,'&seg=x>',100,'</evento>' ) , 
		concat('<evento mk=id=', idnew_table ,'&seg=2>',100,'</evento>' ),
		concat('<evento mk=id',idnew_table ,'&seg=segnoGG>',100,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',100,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=over25>',100,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=under25>',100,'</evento>')  , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc1x>',100,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc2x>',100,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc12>',100,'</evento>' ) , 
		Genius.icon     
		from    
		schedine.pronostici
		left JOIN
		schedine.Genius ON pronostici.note = Genius.evento
		WHERE data >= now() and data < curdate()+3 order by pronostici.evento ,  data asc  ;
		";
	//  echo $sql ;
	// ottengo il valore che cercavo 
		$query = $this->db->query( $sql );
		$res =  $query->result_array();
		return $res ;
	}
	/*
	Roma      09:58 14 July 2020 (Tuesday)
	TODO:		this
	Commento php
	*/
	public function matchlast5($sq1 , $dalal='2020-09-01'){
		$squadraA = $sq1 ;
		$dalal=self::DATA_ANALISI_PARTITE ;
		$sql="
		SELECT 
		data, squadraA, squadraB, risA, risB, vittoria , Giornata
		FROM
		schedine.RisDiretta
		WHERE
		squadraA = '{$squadraA}' AND data > '{$dalal}'
		UNION SELECT 
		data, squadraA, squadraB, risA, Risb, vittoria, Giornata
		FROM
		schedine.RisDiretta
		WHERE
		squadraB = '{$squadraA}' AND data > '{$dalal}' order by data desc;";
		$query = $this->db->query( $sql );
		$res =  $query->result_array();
		return $res ;
	}
	public function VinceiteGG ($value=1.6){ 
	/*
	Sono le squadre ce hanno il segno 1 molto ma molto basso per
	con un massimo di 6 elementi 
	*/
	$sql ="  
	select distinct
	idnew_table, 
	pronostici.evento ,
	pronostici.data ,
	CONCAT('<span class=\'edit\'   mk=',  pronostici.note,'></span> &nbsp;')   ,
	concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
	concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
	concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
	concat('<evento mk=id=',idnew_table ,'&seg=segnoGG>',segnoGG,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',segnoNoGol,'</evento>' ) ,
	icon
	from    
	schedine.pronostici
	left JOIN
	schedine.Genius ON pronostici.note = Genius.evento
	where  
	pronostici.segnoGG < {$value}   OR  pronostici.segnoNoGol < {$value }
	having    pronostici.data >= NOW()
	order by pronostici.data asc	;";
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	return $res ;
	}
	public function bestSegno1 (){ 
	/*
	Sono le squadre ce hanno il segno 1 molto ma molto basso per
	con un massimo di 6 elementi 
	*/
	$sql ="    SELECT                 CONCAT('<span class=\'edit\'   mk=',  note,'></span> &nbsp;')               
	, 
	data,
	pronostici.evento ,                     
	concat('<evento mk=id=',idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' ),
	icon
	from    
	schedine.pronostici
	left JOIN
	schedine.Genius ON pronostici.note = Genius.evento
	where
	(pronostici.data >= now()  and   segno1 between '1.20' and '1.50') or (pronostici.data >= now()  and   segno2 between '1.20' and '1.50' )  ";
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	return $res ;
	}
	public function WeakTeam(){
	/*
	pronostici.evento siccome si trova in entrambi le 
	tabbelle non sa esattamente che cosa prendere 
	nb miki  prodotto non somma
	*/
	$sql ="Select  squadra_nome from  schedine.squadre where TipologiaSquadra='perdente'  ; ";
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	$squ = array();
	$sql = " 
	Select 
	idnew_table,
	data,
	pronostici.evento,
	CONCAT('<span class=\'edit\'   mk=',  note,'></span> &nbsp;')       
	,
	concat('<evento mk=id=',idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' ),
	concat('<evento mk=id=',idnew_table ,'&seg=segnoGG>',segnoGG,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',segnoNoGol,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=over25>',segnoUO2,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=under25>',segnoUnder25,'</evento>')  , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc1x>',dc1x,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc2x>',dc2x,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc12>',dc12,'</evento>' ) ,               
	icon
	from    
	schedine.pronostici
	left JOIN
	schedine.Genius ON pronostici.note = Genius.evento
	where ";
	//   $sql .= "  data > now() -1 and ";
	$x =0 ;
	$num = count($res);
	foreach ($res as $key=> $value) {
	# code...
		if ( $x == $num-1  ){
			$sql .=" pronostici.evento like '%" . $value['squadra_nome'] . "%' and pronostici.data >= now()   ";
	// ottengo il valore che cercavo 
		}else
		{
			$sql .=" (pronostici.evento like '%" . $value['squadra_nome'] . "%' and pronostici.data >= now() )  or ";
		}
		$x++;
	}
	$sql .= "  order by data ";
	$query = $this->db->query( $sql );
	$temparr =  $query->result_array();
	$squ[]= $temparr;
	$sql= null ; 
	// print_r($temparr);
	return $temparr  ;
	}
	/*
	Strong team una selezioni di squadre che per me sono forti 
	Graz
	Barcellona
	Real Madre
	tedesca
	juve
	che quindi hanno facilita di vincita  sono il top a volte le 
	quote sono basse, ma andare sul sicuro !!        
	ci sono altre squadre da cui scegliere le varie top class dei campionati    
	*/
	public function StrongTeam ($tipologia ){
	/*
	nb miki  prodotto non somma
	*/
	switch ($tipologia) {
		case 'TopTeam':
		$sql ="SELECT Squadra as 'squadra_nome' FROM `schedine`.`TopTeam`  order by `TopTeam`.`Last5` desc limit 12";
	# code...
		break;
		case 'Strong':
		$sql ="Select  squadra_nome from  schedine.squadre where TipologiaSquadra='vincente'  ; ";
	# code...
		break;
		case 'TopOver25':
		$sql ="SELECT Squadra as 'squadra_nome' FROM `schedine`.`TopOver25`  order by `TopOver25`.`mediaGol` desc limit 12";
	# code...
		break;
		default:
	# code...
		break;
	}
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	$squ = array();
	$sql = "   Select idnew_table,	data, 	pronostici.evento,
	concat('<span class=\'edit\'   mk=',  note,'></span> &nbsp;')   ,            
	concat('<evento mk=id=', idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' ),
	concat('<evento mk=id=',idnew_table ,'&seg=segnoGG>',segnoGG,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',segnoNoGol,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=over25>',segnoUO2,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=under25>',segnoUnder25,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc1x>',dc1x,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc2x>',dc2x,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc12>',dc12,'</evento>' ) , 
	icon 
	from    
	schedine.pronostici
	left JOIN
	schedine.Genius ON pronostici.note = Genius.evento
	where ";
	//   $sql .= "  data > now() -1 and ";
	$x =0 ;
	$num = count($res);
	foreach ($res as $key=> $value) {
	# code...
		if ( $x == $num-1  ){
			$sql .=" pronostici.evento like '%" . $value['squadra_nome'] . "%' and pronostici.data >= now()    ";
	// ottengo il valore che cercavo 
		}else
		{
			$sql .=" (pronostici.evento like '%" . $value['squadra_nome'] . "%' and pronostici.data >= now() )  or ";
		}
		$x++;
	}
	$sql .= "  order by data  asc  ";
	$query = $this->db->query( $sql );
	$temparr =  $query->result_array();
	$squ[]= $temparr;
	$sql= null ; 
	// print_r($temparr);
	$res[0] =  $temparr  ;// ARRAY RESTITUITO
	$res[1] = $query->num_rows(); // numero di eventi
	return $res ;
	}
	/*
	15 settembre 2017
	Genius model  è il  model per welcome  ,welcome view , genius model
	mi andava cosi 
	Max Advantage   e un raggruppamento per le squadre che durante il giorno hanno 
	una quota sotto l 1.50
	di solito sono squadre che possono andare al successo non hanno quote uguale a 
	zero ma un poco di piu.
	*/
	public function max_advantage($quota = '1.40'){
	// dati 4 elementi  il max che si puo ottenere
		$quota = '1.40';
		$sql =" 	 Select idnew_table,data, pronostici.evento , note as Stanley,
		concat('<evento mk=id=', idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
		concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) , 
		concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' ) ,
		concat('<evento mk=id=',idnew_table ,'&seg=segnoGG>',segnoGG,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=segnoUO2>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=segnoUnder25>',segnoUnder25,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc1x>',dc1x,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc2x>',dc2x,'</evento>' ) , 
		concat('<evento mk=id=',idnew_table ,'&seg=dc12>',dc12,'</evento>' ) , 
		icon 
		from    
		schedine.pronostici 
		left JOIN
		schedine.Genius ON pronostici.note = Genius.evento
		where  ( pronostici.segno1 < '1.40' and pronostici.data > now() )  or ( pronostici.segno2 < '1.40' and pronostici.data > now())";
	// ottengo il valore che cercavo 
		$query = $this->db->query( $sql );
		$res[0] =  $query->result_array();
		$res[1] = $query->num_rows();
		return $res ;
	}
	public function dropTable (){
	/* 
	TODO  se non cambi la pagina continui a cancellare la tabela power !!! URGENTE calcoli 
	tutte le squadre vengono azzerate 
	*/
	$sql ="TRUNCATE `schedine`.`Genius` ";
	// ottengo il valore che cercavo 
	$this->db->query( $sql );
	$this->load->model('Config_model','cfg');	 
	$data['tot_futuri'] =  $this->cfg->get_config_value('eventi_futuri');	
	}
	public function somma($date = null ){
	/*
	nb miki  prodotto non somma dei calcoli 
	*/
	//$s= date_create(date('yy-m-d'));
	//date_modify($s,"-1 days");
	//$time= date_format($s,"Y-m-d");
	if ($date == 'oggi'){
		$date = date('Y-m-d');
	} 
	if ($date == 'domani'){
		$d = date('Y-m-d');
		$date=date_create($d ) ;
		date_add($date,date_interval_create_from_date_string("1 days"));
		$date =  date_format($date,"Y-m-d");
	} 
	if ($date == 'all'){
		$date = NULL ;
	} 
	if (!is_null($date )){
		$date = date('Y-m-d');
		$sql = "
		SELECT 
		Genius.add 
		FROM
		schedine.Genius
		INNER JOIN
		schedine.pronostici ON pronostici.idnew_table = Genius.id_pronostici
		where pronostici.data = '". $date ."' " ;
	} else {
		$date = date('Y-m-d');
		$sql = "
		SELECT 
		Genius.add 
		FROM
		schedine.Genius
		INNER JOIN
		schedine.pronostici ON pronostici.idnew_table = Genius.id_pronostici
		where pronostici.data >= '". $date ."' " ;
	}
	// echo $sql ;
	//	die($sql);
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	$a = 1;
	// print_r($res);
	foreach ($res as  $key =>$value) {
	# code..
		if ($value['add'] > 0 ) {
			$a = $value['add'] * $a ;
		}
	}
	$r[0]['totale'] = $a ;   
	//  print_r($r );   
	return $r  ;
	}
	public function icons(){
		switch ($icon) {
			case 'trash':
	# code...
			$ret = "<i class=\"fa fa-trash\" aria-hidden=\"true\"></i>";
			break;
			default:
	# code...
			break;
		}
		return $ret ;
	}
	/*
	filter sono i giorni oggi , domani e dopo
	*/
	public function SquadreScelte( $filter = 'oggi'  ){
	/*
	nb miki  prodotto non somma
	*/
	$dt = date('Y-m-d');
	switch ($filter) {
		case 'ieri':
		$start = new DateTime();
		date_add($start,date_interval_create_from_date_string("-2 days"));
		$dt =   date_format($start,"Y/m/d");
		date_add($start,date_interval_create_from_date_string("-1 days"));
		$ds =   date_format($start,"Y/m/d");
	# code...
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></evento>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,       pronostici.data,  pronostici.time,         pronostici.note  , Genius.id_pronostici ,
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) , 
		schedine.Genius.segno as Scelta 
		from 
		schedine.Genius  
		inner join
		schedine.pronostici        
		ON pronostici.note= Genius.evento 
		where pronostici.data = '".$dt . "' or pronostici.data = '".$ds . "' 
		order by schedine.pronostici.data asc ";
		break;
		case 'oggi':
		$dt = date('Y-m-d');
	# code...
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></evento>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,       pronostici.data,  pronostici.time,         pronostici.note  , Genius.id_pronostici ,
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) , 
		schedine.Genius.segno as Scelta 
		from 
		schedine.Genius  
		inner join
		schedine.pronostici        
		ON pronostici.note= Genius.evento 
		where pronostici.data = '".$dt . "'
		order by schedine.pronostici.data asc ";
		break;
		case 'domani':
		$start = new DateTime();
		date_add($start,date_interval_create_from_date_string("+1 days"));
		$dt =   date_format($start,"Y/m/d");
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></evento>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,       pronostici.data,   pronostici.time,     pronostici.note   ,          pronostici.note  , Genius.id_pronostici ,
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) , 
		schedine.Genius.segno as Scelta 
		from 
		schedine.Genius  
		inner join
		schedine.pronostici        
		ON pronostici.note= Genius.evento 
		where pronostici.data = '".$dt . "'
		order by schedine.pronostici.data asc ";
		break;
		case 'scegli':
	# code...
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></a>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,    
		pronostici.data,   		pronostici.time,  
		concat('<input type=checkbox >')  as rem,		 pronostici.note  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) ,
		schedine.Genius.segno as Scelta  , Genius.add as quota 
		from 
		schedine.Genius  
		inner join
		schedine.pronostici        
		ON pronostici.note= Genius.evento where pronostici.data >= now()
		order by schedine.pronostici.data asc";
		break;
		case 'bilanciamentoRischio100':
		$sql ="Select 
				CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></a>&nbsp; '),
				CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
				pronostici.evento ,  		pronostici.data,   		pronostici.time,	 
				concat('<input type=checkbox >')  as rem,		 pronostici.note  , 		
				concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
				concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
				concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
				concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
				concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
				concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
				concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
				concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
				concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
				concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ),pronostici.time,pronostici.time, Genius.add as quota 
				FROM schedine.analisi  inner join   schedine.pronostici   on 	analisi.note = pronostici.note 
				inner join 				Genius      				ON pronostici.note= Genius.evento       
				where pronostici.data >= curdate() and analisi.calcolo > 50";
		break;
		case 'bilanciamentoRischio1000':
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></a>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,  		pronostici.data,   		pronostici.time,	 
		concat('<input type=checkbox >')  as rem,		 pronostici.note  , 		
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ),pronostici.time,pronostici.time, Genius.add as quota 
		FROM schedine.analisi  inner join   schedine.pronostici   on 	analisi.note = pronostici.note 
		inner join 				Genius      				ON pronostici.note= Genius.evento       
		where pronostici.data >= curdate() and analisi.calcolo =1000 limit 10";
		break;
		 case 'bilanciamentoRischioXdata':
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></a>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,  		pronostici.data,   		pronostici.time,	 
		concat('<input type=checkbox >')  as rem,		 pronostici.note  , 		
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ),pronostici.time,pronostici.time, Genius.add as quota 
		FROM schedine.analisi  inner join   schedine.pronostici   on 	analisi.note = pronostici.note 
		inner join 				Genius      				ON pronostici.note= Genius.evento       
		where pronostici.data >= curdate() and analisi.calcolo =1000    order by Genius.add  desc  limit 8 ";
		break ;
		case 'all':
		$start = new DateTime();
		date_add($start,date_interval_create_from_date_string("14 days"));
		$dtend =   date_format($start,'Ymd');
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></evento>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,       pronostici.data,   pronostici.time,     pronostici.note   ,          pronostici.note  , Genius.id_pronostici ,
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) , 
		schedine.Genius.segno as Scelta 
		from 
		schedine.Genius  
		inner join
		schedine.pronostici        
		ON pronostici.note= Genius.evento 
		where pronostici.data >= now()
		order by schedine.pronostici.data asc ";	
		break;
		default:
	# code...
		$sql ="Select 
		CONCAT('<a class=\'cancella\'  href=\'index.php?/welcome/deleteScelte?id=', pronostici.note,'\' ></evento>&nbsp; '),
		CONCAT('<span class=\'edit\'   mk=',pronostici.note,'></span> &nbsp;'),
		pronostici.evento ,       pronostici.data,   pronostici.time,          pronostici.note  , Genius.id_pronostici ,
		concat('<evento mk=\'id=',idnew_table ,'&seg=1\'>',segno1,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=x\'>',segnox,'</evento>' ) , 
		concat('<evento mk=\'id=', idnew_table ,'&seg=2\'>',segno2,'</evento>' ),
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoGG\'>',segnoGG,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=segnoNoGol\'>',segnoNoGol,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=over25\'>',segnoUO2,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=under25\'>',segnoUnder25,'</evento>')  , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc1x\'>',dc1x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc2x\'>',dc2x,'</evento>' ) , 
		concat('<evento mk=\'id=',idnew_table ,'&seg=dc12\'>',dc12,'</evento>' ) , 
		schedine.Genius.segno as Scelta 
		from 
		schedine.Genius  
		inner join
		schedine.pronostici        
		ON pronostici.note= Genius.evento 
		where pronostici.data = '".$dt . "'
		order by schedine.pronostici.data asc ";
		break;
		break ;
	}
	// die( $sql) ;
	//	echo  (ENVIRONMENT === 'development') ?  $sql : ''; 
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	return $res  ;
	}
	public function ajax_lista_storica(){
		$oggi = date ('Y-m-d')  ;
		$sql ="SELECT * FROM schedine.Storico where Storico.data > '{$oggi}' ";
	// ottengo il valore che cercavo 
		$query = $this->db->query( $sql );
		$res =  $query->result_array();
		return $res  ;
	}
	public function ajax_squadra( $sqa = null ){
		$oggi = date ('Ymd');
		$res[] = array('msg'=>'Squadra NON Esiste');
		$res =NULL ;
		$this->load->model('Config_model','cfg');
	$SquadraDiretta =  $this->cfg->get_config_squadra( $sqa );  //  Digione Dijon  vado a cercarle nella configurazione  , ho un sistema di memeorizzazione su tool 
	$sq  =  (!is_null($SquadraDiretta) )? $SquadraDiretta : $sqa  ;
	$this->load->database();
	$sql = " SELECT   RisDiretta.data, concat(  RisDiretta.Campionato , ' ',  RisDiretta.squadraA , ' - ' ,   RisDiretta.squadraB) as evento ,  risA , risB , squadraA, squadraB ,vittoria , Giornata FROM schedine.RisDiretta where  RisDiretta.squadraB like '".$sq."%'  
	or 
	RisDiretta.squadraA like '". $sq . "%'    having data  >= DATE(NOW() - INTERVAL 13 MONTH) order by RisDiretta.data desc  limit 60";
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	if ( isset($query) ){
		$res =  $query->result_array();
	}else {
		$res =" Squadra NON esiste ";
	}
	return $res ;
	}
	/*
	ritrovo il codice  link a codice diretta 
	*/
	public function ajax_squadra_link( $sq = null ){
	/*
	nb miki  prodotto non somma
	*/
	$res[]= null ;        
	$oggi = date ('Ymd')  ;
	if ( is_null( $sq) ){
		$ret = "Squadra non trovata "; 
	} 
	else 
	{
		$sql ="Select * from squadre  where squadra_nome like '%".$sq. "%'  "  ;
	// ottengo il valore che cercavo 
		$query = $this->db->query( $sql );
		$res =  $query->result_array();
		$ret =  "<img src=".$res[0]['squadraImmagine']." width=50 height=50>  link: <a target='_blank' class='evidenziaSquadra' href='" . $res[0]['cod_diretta_it']. "'>" . $res[0]['squadra_nome']."</a>";
	}
	return $ret  ;
	}
	public function listaEventi( $days= null ){
	/*
	nb miki  prodotto non somma
	*/
	$oggi = date ('Y-m-d')  ;
	$sql ="Select CONCAT('<a href=index.php?/welcome/delete?id=',
	note,'>del</evento>')  
	,schedine.pronostici.* from
	pronostici
	where data < '" . $oggi . "'"  ;
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res =  $query->result_array();
	return $res  ;
	}
	public function Eventi( $days = null    ){
	/*
	nb miki  prodotto non somma
	*/
	if ($days== null ){
		$oggi = date ('Y-m-d')  ;
	} else  {
		$oggi = $days;
	}
	//print_r( $days)  ;
	$sql ="Select    
	CONCAT('<span class=edit mk=',  note,'></span> &nbsp;')
	,data,
	pronostici.evento ,
	note as Stanley,
	concat('<evento mk=id=', idnew_table ,'&seg=1>',segno1,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=x>',segnox,'</evento>' ) , 
	concat('<evento mk=id=', idnew_table ,'&seg=2>',segno2,'</evento>' ) ,
	concat('<evento mk=id=',idnew_table ,'&seg=segnoGG>',segnoGG,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=segnoNoGol>',segnoNoGol,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=segnoUO2>',segnoUO2,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=segnoUnder25>',segnoUnder25,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc1x>',dc1x,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc2x>',dc2x,'</evento>' ) , 
	concat('<evento mk=id=',idnew_table ,'&seg=dc12>',dc12,'</evento>' ) , 
	icon 
	from    
	schedine.pronostici
	left JOIN
	schedine.Genius ON pronostici.note = Genius.evento
	where data= '" . $oggi . "'"  ;
	// ottengo il valore che cercavo 
	$query = $this->db->query( $sql );
	$res[0] =  $query->result_array();
	$res[1] = $query->num_rows();
	$res[2] =  $days  ."giorni fa ";
	return $res  ;  
	}
	/*
	scelto un evento mi calcoloca la somma 
	valore e aggiunge le quote 
	se clicco su  segnox1  mi fa la somma di quel valore piu
	e mi fa una tabbela sommatoria 
	*/
	public function add_elementi( )
	{
		$id =       $_GET['id'];
		$segno =    $_GET['seg']; 
		switch ($segno) {
			case '1':
	# code...
			$sql ="select segno1 as segno , note  from pronostici where idnew_table='" .$id . "'";
			$segno = '1';
			break;
			case 'x':
	# code...
			$sql ="select segnox as segno , note  from pronostici where idnew_table='" .$id . "'";
			$segno = 'x';
			break;
			case '2';
	# code...
			$sql ="select segno2 as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno='2';
			break;
			case 'segnoGG':
	# code...
			$sql ="select segnoGG as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno="segnoGG";
			break;
			case 'segnoNoGol':
	# code...
			$sql ="select segnoNoGol as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno="segnoNoGol";
			break;
			case 'under25':
	# code...
			$sql ="select segnoUnder25 as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno="under25";
			break;
			case 'over25':
	# code...
			$sql ="select segnoUO2 as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno="over25";
			break;
			case 'dc1x':
	# code...
			$sql ="select dc1x as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno="dc1x";
			break;
			case 'dc2x':
	# code...
			$sql ="select dc2x as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno="dc2x";
			break;
			case 'dc12':
	# code...
			$sql ="select dc12  as segno , note   from pronostici where idnew_table='" .$id . "'";
			$segno="dc12";
			break;
			default:
	# code...
			break;
		}
	// echo $sql ;
	// ottengo il valore che cercavo 
		$query = $this->db->query( $sql );
		$res =  $query->result_array();
	/*
	attenzione a non invertire la chiave di stanley con la chiave di idnew table 
	*/
	$a = $this->checkDuplicate('Genius' , $id );
	echo"rrr". $a ;
	if ( $a === "success"  ) {
	//   print_r($res);
	$this->evento       = $res[0]['note']; // please read the below note
	$this->add          = $res[0]['segno'];
	$this->segno        = $segno;
	$this->id_pronostici        = $id;
	$this->icon         = '<i class="fa fa-bookmark" aria-hidden="true"></i>';
	$this->icon         = '<i class="fas fa-flag-checkered"></i>';
	$_GET['id'] = NULL; 
	$_GET['seg'] = NULL ; 
	$this->db->insert('Genius', $this);
	echo  $res[0]['note']; 
	} else {
	//   print_r($res);
	$this->evento       = $res[0]['note']; // please read the below note
	$this->add          = $res[0]['segno'];
	$this->segno        = $segno;
	$this->icon         = '<i class="fas fa-flag-checkered"></i>';
	$_GET['id'] = NULL; 
	$_GET['seg'] = NULL ; 
	//	$this->db->update('analisi', $this, array('id' => $_POST['id']));
	$this->db->update('Genius', $this, array('id_pronostici'=>$id));
	echo  $res[0]['note']; 
	}}
	public function id_2_stanley($id){
	# code...
		$sql = " select evento as  idStanley  from Genius  where id_pronostici   = '".$id."'" ;    
		try {
	//  echo $sql ;
			$query = $this->db->query( $sql );
			$res =  $query->result_array();
	//  print_r($res);
	//       die();
			return $res[0]['idStanley'];
		} catch (Exception $e) {
			return "errore" . $e ;
		}
	}
	/*
	Roma 09/06/20
	TODO:
	Commento php
	verifica che non ci siano  elementi con idstanely doppi altrimenti i comment
	vanno a finire sulla partita sbagliata.
	anche quelli  passatti si legano a quelli.
	bastava mettere un delete sul evento quado  la partita ò finita
	*/
	public function checkDuplicate($table , $id){
		switch ($table) {
			case 'analisi':
	# code...
			$sql = "select count(idnew) as t  from analisi   where idanalisi = $id ";
			break;
			case 'Genius':
	# code...
			$sql = "select count(id_pronostici) as t  from Genius  where id_pronostici  = '{$id}' ";
			break;
			default:
	# code...
			$sql = "";
			break;
		}
		try {
			$query = $this->db->query( $sql );
			$res =  $query->result_array();
			print_r($res );
			if ($res[0]['t'] == 0){
				return  "success";
			}
			else 
			{
				return  "duplicato";
			}
		} catch (Exception $e) {
			return "e1028rrore" . $e ;
		}
	}
	//   public $id ;
	/*
	Questo metodo cancella un elemnto dalla lista dei pronostici, sbagliato 
	*/
	public function delete(){
		$this->db->delete('pronostici',  array('idnew_table' =>  $_GET['id']));
	}
	/*
	prima di cancellare i vecchi eventi sia in caso di variazioni
	di quote che variazione di date e poi inserisco le nuove
	si ma rischio di avere le vecchie analisi sui DATI.
	se un id di un pronostico mi arriva come uno vecchio cancello 
	i dati del vecchio 
	o lascio per il futuro ?
	*/
	public function DeleteInsert($id ){
	// 	$id  = $_POST['id'];
		$this->db->delete('pronostici',  array('note' =>  $id ));
		$this->db->delete('analisi',  array('note' =>  $id ));
		$this->db->delete('Genius',  array('evento' =>  $id ));
		$query = $this->db->query("	SELECT max(idnew_table) as uno FROM schedine.pronostici ;" );	
		$numer = $query->result_array();
		if (isset($numer)){
			$uno  = $numer[0]['uno'];
			$uno++;	 	$uno++;
			$sql1  =" update  pronostici set note={$uno}  where note={$id} " ; 
			$sql2 =" update  analisi set note={$uno}   where note={$id} "  ;
			$sql3= "update  Genius set evento={$uno}	 where evento={$id};  ";
			$this->db->query($sql1);
			$this->db->query($sql2);
			$this->db->query($sql3);
		}
		else 
		{
			die("Genius moel 1179");
		}
	}
	/*
	Dalla lista degli elementi scelti viene cancellatto un elemento Genius db
	è quella delle scelte fatte
	*/
	public function delete_scelte(){
		$id = $_GET['id'];
		$ret =  $this->db->delete('Genius',  array('evento' =>  $id )); 
	//   echo $ret ;
	// echo 'cancellato '. $id  ;
	//echo  $this->db->response() ;
	}
	/*
	Dalla lista degli elementi scelti viene cancellatto un elemento Genius db
	è quella delle scelte fatte
	*/
	public function ajax_delete_scelte($id){
		$ret =  $this->db->delete('Genius',  array('id_pronostici' =>  $id ));
	//         echo $id;
	//   echo $ret ;
	// echo 'cancellato '. $id  ;
	//echo  $this->db->response() ;
	}
	/*
	public function update_entry()
	{
	$this->title    = $_POST['testi'];
	$this->content  = $_POST['commenti'];
	$this->advise   = $_POST['avviso'];
	//       $this->id = $_POST['id']
	$this->date     = time();
	$this->db->update('commenti', $this, array('id' => $_POST['id']));
	}
	*/
	public function filtra()
	{
	//   $query = $this->db->get('commenti',100 );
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
	////mk console .log(a ); 
		return $query->result_array();
	}
	/*
	inserisce tutte i dati nella tabella pronostici
	*/
	public function SendToDb1( $sql ){
		$ret  = NULL  ; 
	// echo $sql ;
	//        $this->db->insert('pronostici', $sql);			
		$this->db->query( $sql );
	//var_export($ret );        
	//	return $ret ;
	// echo $e ;
	// ottengo il valore che cercavo 
	//$res =  $query->result_array();
	}
	}