<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>SGS - Giocate - Tools </title>
	
	
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

	     

  <link rel="stylesheet" type="text/css" href="css.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

<style type="text/css">
	
	
</style>
</head>
<body>
	<div id="container">
		
	<!-- Barra di navigazione  -->
	

	<nav class="navbar navbar-inverse">
  		<div class="container-fluid">
		<div class="navbar-header">
	  	<a  class="navbar-brand" href="./index.php?/welcome">Scommesse</a>
		</div>
		<ul class="nav navbar-nav">
				<li  ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>



	<li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle fa fa-table" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Squadre
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
       <a href="./index.php?/Commenti"class="fa fa-table dropdown-item " aria-hidden="true" >&nbsp;Commenti</a>


       <a href="./index.php?/Analisi" class="dropdown-item  fa fa-table " aria-hidden="true" >&nbsp;Analisi</a>
          <div class="dropdown-divider"></div>
         <a href="./index.php?/Squadre" class="dropdown-item fa fa-table" aria-hidden="true">&nbsp;Squadre  </a>

         <a href="./index.php?/Risultati" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati</a>

          <a href="https://www.diretta.it/serie-b/risultati/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie B</a>
  <a href="https://www.diretta.it/serie-a/risultati/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie A</a>

        </div>
      </li>
				<li ><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
				<li  ><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true"">&nbsp;In.to Quote</a></li>
					<li><a class="fa fa-list" aria-hidden="true"  href="./index.php?/welcome/risInsert">&nbsp;In.to Risultati</a></li>
			
					<li><a class="fa fa-balance-scale" aria-hidden="true"  href="./index.php?/welcome/BilanciamentoRiscio">&nbsp; B.mento</a></li>

					<li class="active" ><a class="fa fa-wrench" aria-hidden="true"  href="./index.php?/welcome/tools">&nbsp; Strumenti</a></li>

		</ul>

		
		<form class="navbar-form navbar-left"  >
	  <div class="form-group">
		<input type="text" class="form-control" id="SearchTeamDataSquadra"  placeholder="Search">
	  </div>
	  <button type="button" id="SearchTeamData" class="btn btn-default">Cerca</button>
		</form>
  		</div>
	</nav>

<!-- fine Barra di navigazione  -->
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#">Home</a></li>
			<li class="breadcrumb-item"><a href="#">Dati</a></li>
			<li class="breadcrumb-item active">Tools</li>
		</ol>
		<div id="body">




			<div class="row">  <div class="col-md-2">Database</div>
        <div class="col-md-10"> Si tratta di alcune tabelle e database ,</div>
      
      </div>
			
			<h1>Pagina per la gestione di alcuni parametri </h1>

<h3>Bias</h3>
<div class="jumbotron">Si parla anche di bias o polarizzazione nei circuiti elettronici di amplificazione dei segnali audio, sia realizzati a valvole che allo stato solido. Nei circuiti amplificatori a stato solido, ed in particolare in quelli funzionanti in classe AB, il bias ha la funzione di eliminare la distorsione di crossover, che è un'alterazione della forma d'onda del segnale che avviene quando l'inviluppo del segnale passa per lo zero (crossover region). Essendo i circuiti a stato solido realizzati con transistor bipolari, la loro conduzione ha una caduta fissa di circa 0.6 V, il che significa che i segnali tra +0.6 V e -0.6 V non vengono amplificati, creando così la distorsione di crossover. Il bias applica, tramite un circuito, una leggera polarizzazione che porta i transistor al di sopra di tali soglie e fa quindi sì che l'amplificazione sia lineare anche nella regione di crossover. L'entità di tale polarizzazione si regola con un controllo di tipo semifisso detto "bias trimmer" e va regolato da un tecnico specializzato che valuta con l'ausilio di un multimetro o di un oscilloscopio, che il valore sia corretto. Valori troppo bassi del bias portano a leggere distorsioni di crossover, mentre valori troppo alti,pur non avendo effetto sull'amplificazione del segnale, portano ad un anomalo surriscaldamento dei transistor finali, che verrebbero a quel punto quasi forzati a lavorare in classe A.

La particolarità dei transistor di possedere una deriva termica positiva, ovvero la caratteristica di aumentare la propria conducibilità elettrica al salire della temperatura in maniera del tutto autonoma, fa sì che i circuiti di regolazione del bias negli amplificatori a stato solido incorporino obbligatoriamente un sistema di compensazione del bias a caldo, senza il quale il circuito tende ad autodistruggersi per surriscaldamento (effetto valanga). 
</div>
			


<!--Calendario-->
<div class="calendar">	<?php echo $calendar; ?></div>				

<p> <a href="user_guide/">User Guide</a>.</p>
</div>

<code><h5>Aggiorna Dati   Procedura-> Start</h5>
<br>
Vengono aggiornate le informazioni relativi alle squadre , tipo  Atletico Bilbao  con Bilbao ,  Mancherster City   Manchester, questa funzione 
deve essere richiamata ogni volta che vengono inserite, nuove scommesse.
				<input id="AggiornaEventi" type="button" class="btn btn-primary"  value="Aggiorna Eventi" name="">


<br>



	<h5>Gestione  parametro min max </h5>

		Possibilita di modificare un paramentromin max della pagina home 
<form   > 
			
<input type="number" id="aggiornadbMin" name="valoreMin" min="0.30"  value="<?php  echo $valuemin;  ?>" step=".01">Min</input>
<input type="number" id="aggiornadbMax" name="valoreMax" min="0.30"  value="<?php  echo $valueMax;  ?>" step=".01">Max</input>
			<input id="AggiornaTabeleDB" type="button" class="btn btn-primary" value="Aggiorna">
		</form>		

<br>

		
		<h5>Salvataggio dati e database </h5>


			
<a href="./index.php?/welcome/saveDatabase" class="fa fa-floppy-o fa-lg btn btn-primary" aria-hidden="true"> Salva il database</a> 


<a href="index.php?/Welcome/droptable" class="fa fa-trash fa-lg  btn btn-danger" aria-hidden="true" role="button"> Scelte </a>(truncate  della tabella)
			
		<h5>Recupera informazioni team</h5>

	<todo>	recupera i team </todo>
			
				<!-- Dialog history team -->
				
				<div id="HistoryTeam" hidden="false" title="Risultato:"> 					
					<table id="TableRisutatiTeam" ></table>						
				</div>
				
</body>
		<link rel="stylesheet" href="./libs/jquery/jquery-ui.css">
		<script src="./libs/jquery/jquery-ui.js"></script>
		<script>
			$( function() {
    	//var dateFormat = $( "#EventoData" ).datepicker( "option", "dateFormat" );
    //	$( "#EventoData" ).datepicker( "option", "dateFormat", "yy-mm-dd" );
//var appendText = $( "#EventoData" ).datepicker( "option", "appendText" );
$( "#EventoData" ).datepicker( "option", "defaultDate", +1 );
$( "#EventoData" ).datepicker({ dateFormat: "yymmdd" });
//$( "#EventoData" ).datepicker({ "option", "appendText", "(yyyy-mm-dd)" });
$( "#HistoryTeam").dialog({
	autoOpen: false,
	width: 700,
	height: 500,
	modal: true ,
	show: {
		effect: "blind",
		duration: 250
	},
	hide: {
		effect: "explode",
		duration: 550
	}
});
$( "#SearchTeamData" ).on( "click", function() {
		//mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
		//invio
		var va = $("#SearchTeamDataSquadra" ).val(); 
		//var va = 'roma';
		$.get("./index.php?/welcome/ajax_squadra/?",{squadra: va}, function(result){
				//mk console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery
							
							$("#TableRisutatiTeam").html(result);
					   // updateListing(data[x]);
					} ); 

		
		
		
				//    $("span").html(result);

				$( "#HistoryTeam" ).dialog( "open" );

			});

$( "#AggiornaEventi" ).on( "click", function() {
		//mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
		//invio
		//var va = 'roma';
		///
		$.get("./index.php?/config/AggiornaEventi/", function(result){
				 console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery
							
							$("#TableRisutatiTeam").html(result);
					   
					} ); 		
		
				//    $("span").html(result);

				$( "#HistoryTeam" ).dialog( "open" );

			});


$( "#AggiornaTabeleDB" ).on( "click", function() {
		//mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
		//invio
		//var va = 'roma';
		//method='POST' action='./index.php?/Config/minmax/
		///

				var vmax = $("#aggiornadbMax" ).val(); 

		var vmix = $("#aggiornadbMin" ).val(); 
		console.info(vmax);

		$.post("./index.php?/Config/minmax/",{valoreMin:vmix,valoreMax:vmax}, function(result){
				 console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery
							
							$("#TableRisutatiTeam").html(result);
					   
					} ); 		
		
				//    $("span").html(result);

				$( "#HistoryTeam" ).dialog( "open" );

			});



});
</script>
</html>