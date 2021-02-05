
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
  <title>SGS - Gestione Squadre </title>
  <meta charset="utf-8">
 
	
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

	<div id="container">
	
	<nav class="navbar navbar-inverse"
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="./index.php?/welcome">Scommesse</a>
    </div>
    <ul class="nav navbar-nav">
          <li ><a href="./index.php?/Welcome">Home</a></li>
      <li class="active" ><a href="./index.php?/Squadre">Squadre  </a></li>
      <li><a href="./index.php?/Commenti ">Commenti</a></li>

        				<li><a href="./index.php?/Scommesse">Scommesse</a></li>

      <li  ><a href="./index.php?/welcome/formPdf">Inser.to Pdf</a></li>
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
		<ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">Home</a></li>
  <li class="breadcrumb-item active">Squadre deboli</li>
</ol>

		<div id="body">

		<code>
		<table>
			
			<tr><td>Valore </td><td>Segno </td></tr>
	
<tr> <td>1	 </td>  <td>Super Vittoria</td></tr>
<tr> <td>1,3</td>  	 <td>Segno 1-1-x</td></tr>
<tr> <td>1,9</td>  	 <td>Segno 1-x</td></tr>
<tr> <td>2,1</td>  	 <td>Segno 1-2</td></tr>
<tr> <td>4	 </td>  <td>Segno X-X </td></tr>
<tr> <td>5	 </td>  <td>segno X-2 </td></tr>


		</table>
			

		</code>

	<!--Calendario-->
			<div class="calendar">	<?php echo $calendar; ?></div>
			
			<p><i class="fa fa-home fa-lg" aria-hidden="true"></i>&nbsp;Menu principale</p>

			<p><i class="fa fa-book fa-lg" aria-hidden="true"></i>&nbsp;<a href="./index.php?/Commenti">Commenti</a>Miei commenti</p>

			<p><i class="fa fa-book fa-lg" aria-hidden="true"></i>&nbsp;<a href="./index.php?/Analisi">Analisi</a> Analisi Dati quello che i dati scrivono invece quello che  è successo
			realmente. Vedere quanto sbagliano i pronostici, se sbagliano</p>

			

			<p><i class="fa fa-book fa-lg" aria-hidden="true"></i>&nbsp; <a href="./index.php?/Squadre">Squadre   /Forti</a> Squadre sempre deboli che non vinogno mai o con difficolta con psicologia giu</p>

				<br>
			 <a href="./index.php?/welcome/saveDatabase">
					<button type="button" class="btn btn-default"><i class="fa fa-floppy-o fa-lg" aria-hidden="true"></i>&nbsp; Salva il database</button>
			</a>

			<br>
			<a href="./index.php?/insert"><button type="button" class="btn btn-default"><i class="fa fa-pencil fa-lg" aria-hidden="true"></i>&nbsp; Insert Inserimento da Excell  </button></a>

				<span id="aggiorna" >Aggiorna commenti</span>

<br>

			<p> <a href="./index.php?/welcome/formPdf">
				<button type="button" class="btn btn-default"><i class="fa fa-pencil fa-lg" aria-hidden="true"></i>&nbsp; Dati da Pdf</button>
			</a>  </p>			
			<p> <a href="http://www.diretta.it" target="_blank">Sito Diretta it </a>
			<p> <a href="https://www.stanleybet.it/sport.jsp" target="_blank">Sito StanleyBet it </a>
			</p>
			

			<a href="http://www.diretta.it/calcio/austria/tipico-bundesliga/">Sturm - tipico bundelsigna</a>

			

			

			<p>Scommesse</p>
			<code>Eventi con indice al di sotto di 1.25</code>

<!-- 			<a href="index.php?/Welcome/droptable">Cancella calcoli </a>
 -->			<a href="index.php?/Welcome/droptable"><button><i class="fa fa-trash fa-lg" aria-hidden="true"></i>&nbsp;Cancella Scelte </button></a>(drop della tabella)

			
 		<div>
 			<div id="ModalWindow" ><button type="button" class="btn btn-default"><i class="fa fa-calendar fa-lg" aria-hidden="true"></i>&nbsp;Eventi prossimi giorni </button></div>
   			<div id="ModalWindow0" ><button type="button" class="btn btn-default"><i class="fa fa-bars fa-lg" aria-hidden="true"></i>&nbsp;Lista Squadre forti</button></div>

		
			
		</div>
			<p> <a href="user_guide/">User Guide</a>.</p>
		</div>



			<form  method='POST' action='./index.php?/Welcome/insertSquadreDeboli/' > 

						Tipologia della squadre: <select  name="TipoSquadra">
							
						<option value="perdente" >Perdente</option>
						<option value="vincente">Vincente</option>
			
						</select><br>

       Nome della Squadra:<input  type="text" name="SquadraNome" ></input><br>
       Squadra Campionato:<input type="text"  name="SquadraCampionato" ></input><br>
       Codice Diretta it:<input type="text"  name="SquadraCodDiretta" ></input><br>
       Squadra Valore: <input type="text"  name="SquadraValore" value='0'></input><br>


			Commento: <TEXTAREA NAME='squadra_note' ROWS='10' COLS='100' WRAP='OFF'></TEXTAREA><br>
			<input type='reset' value='Reset'></input >	 	 	 
					       <button type="submit" class="btn btn-default">Cerca</button></div>
		
     </form>







    <div align="center">       Squadre gia inserite      <?php echo $numero; ?>
   <?php echo $squadre; ?></div>
   
   	<!-- Dialog history team -->
		
		<div id="HistoryTeam" hidden="false" title="Lista Storico "> 
	

			<table id="TableRisutatiTeam" ></table>
		
				
		</div>

		<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
	</div>


   <link rel="stylesheet" href="./libs/jquery/jquery-ui.css">
<!--   <link rel="stylesheet" href="/resources/demos/style.css">
 -->  <script src="./libs/jquery/jquery-1.12.4.js"></script>
  <script src="./libs/jquery/jquery-ui.js"></script>
 <script src="./libs/datatable/jquery.dataTables.min.js"></script>


	 <script>
  $( function() {
  

    $(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");


// init datatable  do si
$('#tableSquadre').DataTable( { "pageLength": 50});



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