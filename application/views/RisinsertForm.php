<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>SGS - xxxxxxxxxx</title>



	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
	<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
	<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
	<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

	<link rel="stylesheet" type="text/css" href="css.css">
	<style type="text/css">

	</style>
</head>
<body>
	<div >
		
		<!-- Barra di navigazione  -->

		<nav class="navbar navbar-inverse">
			<div class="container-fluid">
				<div class="navbar-header">
					<a  class="navbar-brand" href="./index.php?/welcome">Scommesse</a>
				</div>
				<ul class="nav navbar-nav">
					<li ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>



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


					<li><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
					<li  ><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true">&nbsp;In.to Quote</a></li>
					<li class="active"><a class="fa fa-list" aria-hidden="true"  href="./index.php?/welcome/risInsert">&nbsp;In.to Risultati</a></li>

					<li><a class="fa fa-balance-scale" aria-hidden="true"  href="./index.php?/welcome/BilanciamentoRiscio">&nbsp; B.mento</a></li>

					<li><a class="fa fa-wrench" aria-hidden="true"  href="./index.php?/welcome/tools">&nbsp; Strumenti</a></li>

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
			<li class="breadcrumb-item active">Inserimento dati da Diretta.it</li>
		</ol>

		
			<div class="jumbotron">
				<h3>Inserimento dati risultati da Diretta it</h3>

					I dati vengono copiati e incollati direttamente  dalla pagina risultati di Diretta it, possono essere incollati tra loro anche piu eventi.<br> Questa foto spiega come  questo esempio e del campionato tedesco e indica l'area che viene copiata.<img src="./image/cutTedCampionato.png" width="30%" height="30%" alt="foto 2018/2019" style="float:left"> 

					

					Sono cambiati i campi e a destra sono comparsi i primi tempi delle partite ! prima era più semplice,ora i campi sono sul centrale e a destra c'e il primo tempo. 

					
					Nota:<br>
					Un strano comportamento e' quando i dati vengono correttamente inseriti nel database e quello che viene restituito  e' una query vuota.
					<br>
					Codeigniter intercetta  l'evento prima  e restituisce un errore che pero non e  "query empty";<br>

				<img  src="./image/CampionatoSpagnolo.png" width="30%" height="30%" alt="foto 2020 " >  

				
					
					Roma 20 June 2020 (Saturday) Si da il caso che quando la query che  viene costruita, anche molto lunga , insert int table values(xx,xx);
					ogni insert viene così accorpata e separata dal ";"  .  Hai praticamente separato le istruzioni SQL   con il separatore di php  Array Explode(";") in questo modo veniva cancellato valore ;  e l'inserimento falliva.				
				<!--Calendario-->

			</div>
		

		<div >


			<form   method="POST"  action="index.php?/Welcome/risInsert/777">				

			Filtra elementi

			<select name="campionato">
					<?php  echo $tipologia_squadre; ?>
				</select>
				<input type="submit" name="invia">
			</form>

			Ti ricorda gli ultimi elementi inseriti in ordine  di inserimento per 
			quella campionato

	<?php  echo $ultimiElementiINseriti ;  ?>
	
		
</div>





		
<form    method="POST"  action="index.php?/Welcome/GetFromDirettaForm">
		Filtra elementi
		<select name="campionato">
		<?php  echo $tipologia_squadre; ?>
		</select>



		<select   name="EventoDataAnno" >
			<option value="2017" >2017</option>
			<option value="2018" >2018</option>
			<option value="2019" >2019</option>
			<option value="2020" selected="selected">2020</option>
			<option value="2021" >2021</option>
			<option value="2022" >2022</option>
		</select>

		<input class="Giornata" type="number" min=1 max =70  name="Giornata">
				
		<table>
			<thead>  
				<tr>
					<td> Giorno  </td>
					<td> ora  </td>
					<td> Squadra A </td>
					<td> Squadra B</td>
					<td> Risultato </td>

				</tr>
			</thead>
		</table>


		<TEXTAREA NAME='pdftable' ROWS='10' COLS='70' WRAP='OFF'></TEXTAREA></br>							
		<TEXTAREA hidden=true NAME='pdfTableprima' ROWS='20' COLS='70' WRAP='OFF'><?php echo $pdfTableprima; ?></TEXTAREA>
		
		<input type='submit' value="Prepara" class="btn btn-primary">
				

</form>
			

<form    method="post"  action="index.php?/Welcome/SendToDbRisultati">

				<TEXTAREA NAME='sql_paramPDF' ROWS='20' COLS='148' WRAP='OFF'><?php echo $sqlresult; ?></TEXTAREA><br>
				<input type='reset'>  
				<input type='submit' value="Inserisci" class="btn btn-primary">
				
			</form>
		
	</div>

	<div>		
		<!-- Dialog history team -->

		<div id="HistoryTeam" hidden="false" title="Lista Storico "> 

			<table id="TableRisutatiTeam" ></table>		

		</div>


		<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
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
	modal: false ,
	show: {
		effect: "blind",
		duration: 250
	},
	hide: {
		effect: "explode",
		duration: 250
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
});
</script>
</html>