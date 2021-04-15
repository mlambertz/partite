<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	  <meta charset="utf-8">
   

<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

<link rel="stylesheet" type="text/css" href="css.css">
<style type="text/css">

		

		.TotaleVincita {
			color: red ;
			font-size: 15px ;

		}

		.lightgrey {
			
			 font-family: "Titillium Web", Helvetica, Arial, sans-serif;
				font-size: 15px;


			background-color: lightgrey;
		}
			.evidenzia {
				background: #e9e9e9;
				/* font-family: comic; */
				color: black;
				width: auto;
				border: red;
				border: ;
				padding: 14px;
				/* margin-left: 10px; */
				font-size: 15px;
			}

		.red {

			background: red;
			color: yellow;
		}
		p.footer {
			text-align: right;
			font-size: 11px;
			border-top: 1px solid #D0D0D0;
			line-height: 32px;
			padding: 0 10px 0 10px;
			margin: 20px 0 0 0;
		}

		#container {
			
			color: #333333;
			margin: 10px;
			border: 1px solid #D0D0D0;
			box-shadow: 0 0 8px #D0D0D0;
		}

		.evi {
			background:#F9F609;
		/*background: #72ff00; */
		color: black;
			
		}


			#NoGolSbagliato {
			background:red ;
		/*background: #72ff00; */
		color: black;
			
		}
			#NoGolGiusto {
			background:green;
		/*background: #72ff00; */
		color: black;
			
		}
		
</style>

</head>
<body>

	<div id="container">
	  <body>					<h1>Vecchia versione </h1>




	
		<ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">Home</a></li>
    <li class="breadcrumb-item"><a href="#">Dati</a></li>
  <li class="breadcrumb-item active">Inserimento dati pdf</li>
</ol>
			<div id="body">
			
				<h1>Inserimento dati dal Pdf </h1>
		<code>

		<h3>i dati vengono copiati e incollati direttamente
			dal pdf  </h3>
			<h4>Attenzione che i dati con firefox vengono copiati facilmente con Chrome no </h4>
			<h5>Andare nella pagina di stanley e fai  stampa ,  1x2 , ng , uo , dc  in fondo alla pagina  e poi stampa</h5>
		
			

		</code>
	<!--Calendario-->
			<div class="calendar">	<?php echo $calendar; ?></div>
			
			
			
			
			
				<p> <a href="./index.php?/analisi">Commenti</a> Miei analisi </p>
			<p><i class="fa fa-book fa-fw" aria-hidden="true"></i>&nbsp; <a href="./index.php?/Squadre">Squadre   /Forti</a> Squadre sempre deboli che non vinogno mai o con difficolta con psicologia giu</p>

			<p><i class="fa fa-floppy-o" aria-hidden="true"></i>&nbsp; <a href="./index.php?/welcome/saveDatabase">Salva il database</a> </p>
				<p> <a href="./index.php?/analisi/new">Nuovo Commenti</a>  </p>

			<p><i class="fa fa-pencil fa-fw" aria-hidden="true"></i>&nbsp; <a href="./index.php?/insert">Insert</a> Inserimento da Excell con </p>
			<p><i class="fa fa-pencil fa-fw" aria-hidden="true"></i>&nbsp;  <a href="./index.php?/welcome/formPdf"><button>Inserimento dati da Pdf</button></a>  </p>			
				<p> <a href="http://www.diretta.it" target="Diretta">Sito Diretta it </a>
					<p> <a href="https://www.stanleybet.it/sport.jsp" target="Stanleybet">Sito StanleyBet it </a>


						<p>Numero di eventi  registrati:</p>
						<code></code>

						<p>Scommesse</p>


						<p> <a href="user_guide/">User Guide</a>.</p>
					</div>

					<div>
					<form    method="post"  action="index.php?/Welcome/GetFromPdfForm/">
							<code> 
								<select name="days">
									<option value="1days" >1 giorno </option>

									<option value="2days">2 giorni </option>
									<option value="3days">3 giorni </option>
									<option value="4days">4 giorni </option>
									<option value="5days">5 giorni </option>
									<option value="30days">30 giorni</option>
									<option value="alldays">tutto </option>

								</select>

				<p>Date: yyyymmdd per il Db			<input type="text"  id="EventoData" name="EventoData" value="" ></input>
</p>

							
								<h3> 

								</h3>
								<table>

									<thead>  
										<tr>
											<td> evento  </td>
											<td> data </td>
											<td> descrizione </td>
											<td> segno1 </td>
											<td> segnox </td>
											<td> segno2 </td>
											<td> goal </td>
											<td> no goal </td>
											<td> under25 </td>
											<td> over25 </td>

										</tr>
									</thead>

								</table>

								<TEXTAREA NAME='pdftable' ROWS='20' COLS='100' WRAP='OFF'></TEXTAREA><br>							

								<TEXTAREA hidden=true NAME='pdfTableprima' ROWS='20' COLS='100' WRAP='OFF'><?php echo $pdfTableprima; ?></TEXTAREA>
								<input type='reset'>  
								<input type='submit' value=inserisci></input> </code>
								<br>
								
								</form>

									<form    method="post"  action="index.php?/Welcome/SendToDb">
 

								<TEXTAREA NAME='sql_paramPDF' ROWS='20' COLS='100' WRAP='OFF'><?php echo $sqlresult; ?></TEXTAREA><br>

							
								

								<input type='reset'>  
								<input type='submit' value=inserisci></input> </code>
								<br>
								</form>


							</code>	

						</div>
					



					<div>		
	<!-- Dialog history team -->
		
		<div id="HistoryTeam" hidden="false" title="Lista Storico "> 
	

			<table id="TableRisutatiTeam" ></table>
		
				
		</div>


						<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
					</div>

</body>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="https://code.jquery.com/jquery-3.1.1.slim.min.js" integrity="sha384-A7FZj7v+d/sdmMqp/nOQwliLvUsJfDHW+k9Omg/a/EheAdgtzNs3hpfag6Ed950n" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.4.0/js/tether.min.js" integrity="sha384-DztdAPBWPRXSA/3eYEEUWrWCy7G5KFbe8fFjk5JAIxUYHKkDx6Qin1DkWx51bBrb" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js" integrity="sha384-vBWWzlZJ8ea9aCX4pEW3rVHjgjt7zpkNpZk+02D9phzyeVkE+jo0ieGizqPLForn" crossorigin="anonymous"></script>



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