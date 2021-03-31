<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!doctype html>
<html lang="en">
<head>
	<title>SGS - Home</title>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<script src="./libs/jquery/3.5.0/jquery-3.5.0.js"></script>
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>

<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/jquery-ui.js"></script>


<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 

<link rel="stylesheet" href="./libs/jquery/jquery-ui.css">
<link rel="stylesheet" href="./libs/datatable/jquery.dataTables.min.css">



<link rel="stylesheet" type="text/css" href="css.css">


<style type="text/css">


	todo {

	background-color: red
	font-size:25;
	}

	/* classe per licona  edit di fa awesome */
	.cancella {
	color: black ;
	}
	.edit {
	color: green ;

	}

	/* classe per licona  edit di fa awesome */
	.cancella{

	color:red ;
	}


	h1 {

	font-family: 'Alef', sans-serif;
	font-size: 1.125em;
	line-height: 1.428571429;
	color: #333333;

	background-color: transparent;
	border-bottom: 1px solid #D0D0D0;
	font-size: 19px;
	font-weight: normal;
	margin: 0 0 14px 0;
	padding: 14px 15px 10px 15px;
	}


	thead {
	background: black;
	color: white;
	}


	h3 {

	font-size: 19px;
	border: 1px;
	font-weight: bolder;
	font-style: oblique;
	}


	#body {
	margin: 0 15px 0 15px;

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

	.evi1 {
	background:#72ff00;
	/*background: #72ff00; */
	color: black;

	}

	.evi2 {
	background:#448AF4;
	/*background: #72ff00; */
	color: black;

	}

	.evi3 {
	background:#F44444;
	/*background: #72ff00; */
	color: black;

	}
	.evi4 {
	background:#09E0F9;
	/*background: #72ff00; */
	color: black;

	}
	.evi7 {
	background: red;
	color: white;

	}

	.evi10 {
	background:#2DC307;
	color: white;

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

	.vittoria {

	color: white;
	background: #106500e6;
	width: 23px;


	}
	.perdita {

	background: red ;


	}

</style>

</head>
<body>

	<!-- Barra di navigazione  -->
<nav class="navbar navbar-inverse">
  			<div class="container-fluid">
			<div class="navbar-header">
					<a class="navbar-brand" href="#">Scommesse</a>
			</div>
			
			<ul class="nav navbar-nav">
				<li class="active" ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a>
				</li>
				
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Eventi</a>
					<div class="dropdown-menu" aria-labelledby="dropdown01">
						<a class="dropdown-item" href="./index.php?/welcome/?filtraData=oggi">Oggi</a>
						<a class="dropdown-item" href="./index.php?/welcome/?filtraData=domani" >Domani</a>
						<a class="dropdown-item" href="./index.php?/welcome/?filtraData=all" >Tutti</a>
					</div>
				</li>


				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle fa fa-table" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">&nbsp;Squadre</a>
					<div class="dropdown-menu" aria-labelledby="navbarDropdown">
						<a href="./index.php?/Commenti" class="fa fa-table dropdown-item " aria-hidden="true" >&nbsp;Commenti</a>
						<a href="./index.php?/Analisi" class="dropdown-item  fa fa-table " aria-hidden="true" >&nbsp;Analisi</a>

						<div class="dropdown-divider">
							<a target="_blank" href="./index.php?/Squadre" class="dropdown-item fa fa-table" aria-hidden="true">&nbsp;Squadre</a>

							<a target="_blank" href="./index.php?/Risultati"  class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati</a>
							<a target="_blank" href="https://www.diretta.it/serie-b/risultati/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie B</a>
							<a target="_blank" href="https://www.diretta.it/serie-a/risultati/"  class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie A</a>   
							<a target="_blank" href="https://www.diretta.it/calcio/germania/bundesliga/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati BudenLiga</a> 
							<a target="_blank" href="https://www.diretta.it/calcio/spagna/laliga/risultati/"  class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Liga Spagnola</a>   
							<a target="svenska" href="https://www.diretta.it/calcio/svezia/allsvenskan/risultati/"  class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Svezia</a>   
							<a target="_blank"  href="https://www.diretta.it/calcio/austria/tipico-bundesliga/classifiche/?t=foCMES4l&ts=OCEZ9kid" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Austria Bundensliga</a>  
							<a target="_blank"  href="https://www.diretta.it/calcio/giappone/j1-league/risultati/	" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Giappone</a>   
							<a target="_blank"  href="https://www.diretta.it/calcio/giappone/j1-league/risultati/	" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Giappone</a>  

								     
						</div>


			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Scommesse</a>
				<div class="dropdown-menu" aria-labelledby="dropdown01">
					<a class="dropdown-item" target="scommesse" href="./index.php?/Scommesse">Scommesse</a>
					<a class="dropdown-item" target="passato" href="./index.php?/Scommesse/?like=passato" >Scommese passato</a>
					<a class="dropdown-item" target="ieri" href="./index.php?/Scommesse/?like=ieri" >Scommesse ieri</a>
				</div>
			</li>



						<li class="nav-link" >
							<a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true">&nbsp;In.to Quote</a>
						</li>


						<li><a class="fa fa-list" aria-hidden="true"  href="./index.php?/welcome/risInsert">&nbsp;Risultati</a>
						</li>

						<li><a class="fa fa-balance-scale" aria-hidden="true"  href="./index.php?/welcome/BilanciamentoRiscio">&nbsp; B.mento</a>
						</li>

						<li><a class="fa fa-wrench" aria-hidden="true"  href="./index.php?/welcome/tools">&nbsp; Strumenti</a>
						</li>

					</ul>


					<form class="navbar-form navbar-left"  >
						<div class="form-group">
							<input type="text" class="form-control" id="SearchTeamDataSquadra"  placeholder="Search">
						</div>
						<button type="button" id="SearchTeamData" class="btn btn-default">Cerca</button>
					</form>
  		
</nav>

	<!-- fine Barra di navigazione  -->

		<!--  inzio bread crumb Barra di navigazione  -->



<ol class="breadcrumb">
	<li class="breadcrumb-item active" ><span class="fa fa-home"></span> Home</li>

	vecchia versione da togliere
</ol>

		<!--  fine  bread crumb Barra di navigazione  -->


<div id="body">

	<h4>Statistiche partite</h4>
	<h5>Numero di eventi  registrati: <?php echo $totelementi; ?> / Eventi futuri: <?php echo $tot_futuri; ?> </h5>
	<ul>
		<li><a href="http://www.diretta.it" class="fa fa-link" aria-hidden="true" target="_blank">&nbsp;Diretta it </a></li>
		<li><a href="https://www.stanleybet.it/sport.jsp"   class="fa fa-link" target="_blank">&nbsp;Stanley Bet </a></li>
	</ul>

		<!--Calendario-->
<div class="calendar">	<?php echo $calendar; ?></div>

<div class="memoText">

	<GraficButton>Grafico</GraficButton> <br>	
	<a href="./index.php?/commenti/new" target="_blank">Nuova Nota</a>
	<span id="pulisciUltimiScontri">clean</span>

	<input type="text" id="UltimiScontri" value="Juventus - Roma"> 
	
	
</div>
			

	<p>Scommesse</p>

<!-- 			<a href="index.php?/Welcome/droptable">Cancella calcoli </a>
-->			
 

<div>
	<button type="button" id="ModalWindow" class="btn btn-default"><i class="fa fa-calendar fa-lg" aria-hidden="true"></i>&nbsp;Eventi prossimi giorni </button>
	<button type="button"  id="ModalWindow0" class="btn btn-default"><i class="fa fa-bars fa-lg" aria-hidden="true"></i>&nbsp;Lista Squadre forti</button>

	<h3>	
		<i class="fa fa-university" aria-hidden="true"></i>Sommatoria :<span class="TotaleVincita"><?php echo $TotaleVincita; ?></span>
	</h3>

	La  vista principale è  quella di oggi , per poter vedere le altre viste premere su ALL o Domani <br>

	<a class="btn btn-primary" href="index.php?/welcome/?filtraData=oggi">Eventi di oggi</a>/  <a class="btn btn-primary" href="index.php?/welcome/?filtraData=domani">Eventi di  domani</a> /<a class="btn btn-primary" href="index.php?/welcome/?filtraData=all">Tutti gli eventi</a>/ <a class="btn btn-primary" href="index.php?/welcome/?filtraData=scegli">Scelta  </a> 



		<!-- Example single danger button -->

			

	<span>Ogni giorno vengono giocate decine e centinaia di partite, concentrati sull'oggi, ma domani ce ne sono anche di  pi&uacuto  , non giocare dopo che sei stanco perchè non riesci a valutare corretamente le partite 
	, questo mitico sofwre ti da una mano in questo senso
	<p>Il sistema è contro di te rubagli vincendo 2 euro (rosica rosica) che una mega vincita. 20 euro tutti i giorni dono 30 x 20 600 euro al mese .</p>
	<p>Il software è creato anzi di da indicazioni senza sbagliare   sulle partite, più indicate togliendo di mezzo quello che non lo sono e indicando anche delle mix per poter vincere.

	Ricorda che un 1.90   è troppo rischioso .



	</p>

	</span>


	<code>
			Squadre che hai scelto :<?php echo $SquadreScelte; ?>
		</code>
	</div>


	<h3>Tutti gli eventi</h3>

	<code>	Totali elementi nel db:	<?php echo $totelementi; ?> </code>

	<p> <a href="user_guide/">User Guide</a>.</p>
</div>



<div>		
	<h3><?php echo $MassiMoVantaggioTesto; ?></h3>	Massimo vantaggio		
	<code><?php echo $MassiMoVantaggio; ?> </code>	
</div>


<div>

	<h3><?php echo $quote125testo; ?></h3>
	<p> Sono delle squadre che hanno  buona possibilita di vittoria. Di solito hanno tendenza  alla vittoria. </p>			
	<code><?php echo $quote125; ?> </code>	
</div>





<div>
	<h3>Scegli tra i seguenti gol gol</h3>
	<p> Gol gol vincite  , attenzione 1 2 x sono disabilitati solo gol e non goal  </p>

	<code><?php echo $VinciteGG; ?> </code>	

</div>



<div id="tabs">
	<ul>
		<li><a href="#tabs-1">Punti per 5 </a></li>
		<li><a href="#tabs-2"><i class="fa fa-heart " aria-hidden="true"></i> &nbsp;SuperVittoria</a></li>
		<li><a href="#tabs-3">Quote175</a></li>
		<li><a href="#tabs-5">Prossimi venturi over 10</a></li>
		<li><a href="#tabs-4">Elementi duplicati</a></li>
		<li><a href="#tabs-6">Squadre Forti</a></li>
		<li><a href="#tabs-7">Squadre Deboli </a></li>
		<li><a href="#tabs-8">Squadre Gol</a></li>
		<li><a href="#tabs-9">Squadre Minority</a></li>



	</ul>



	<div id="tabs-4">
		<div>		
			<h3>Elementi duplicati</h3>	
			<h4>Non ci dovrebbero essere </h4>		

			<h4>duplicati : <?php echo $totale; ?></h4>

			<code><?php echo $doppioni; ?> </code>	



		</div>
	</div>
	<div id="tabs-2">
		<div>		
			<h3>SuperVittoria</h3>			



			<h4>Sono le squadre che hanno il valore di inferiore a 1.7: <br>
				<?php echo $superVittoriaTesto; ?></h4>

			<code><?php echo $superVittoria; ?> </code>	




			</div>

		</div>
		<div id="tabs-3">  <!-- primo tab dei tabs -->

			<div>		
				<h3><?php echo $quote175testo; ?></h3>

				<code><?php echo $quote175; ?></code>	

			</div>
	</div>

	<div id="tabs-1">
		<div>		
			<h3>Migliore scommessa per 5 punti </h3>
			<h4>Sono una serie di elementi che danno 5 punti. Calcolando la probabilita bassa</h4>
			<code><?php echo $BestSegno1; ?> </code>	

		</div>	
	</div>

	<div id="tabs-5">
		<div>		
			<h3>Eventi prossimi venturi</h3>
			<h4> <?php echo $a_testo; ?> </h4>

			<code> <?php echo $a; ?> </code>	
		</div>

	</div>

	<div id="tabs-6">
		<div>
			<h3>Squadre Forti </h3>
			<div class="evidenzia">Strong team una selezioni di squadre che per me sono forti <br>

				<ul>

					<li>Graz</li>
					<li>Barcellona </li>
					<li>Real Madrid</li>
				</ul> 
				<p>Ogni tanto dovresti andare a ricontrollore la situazione se ci sono stati capolgimenti di situazione, ovviamente
					puoi verificare lo stato con le finestre di dialogo che riportano alla squadra e alla sua situazione        
					che quindi hanno facilita di vincita  sono il top a volte le 
				quote sono basse, ma andare sul sicuro !! </p>
			</div>
			<div id="ModalWindow1" >Lista Squadre forti</div>

			<h4> <?php echo $SqudreFortiTesto; ?> </h4>
			<?php echo $SelectVincente; ?>
			<code> <?php echo $SqudreForti; ?> </code>	
		</div>

	</div>

	<div id="tabs-7">
		<div>				 				 

			<h4> <?php echo $SquadreDeboliTesto; ?> </h4>
			<div id="ModalWindow2" >Lista Squadre forti</div>

			<?php echo $SelectPerdente; ?> 		
			<code> <?php echo $SquadreDeboli; ?> </code>

		</div>    	


	</div>

	<div id="tabs-8">
		<div>				 				 

			<h4> Analisi  Gol </h4>
			<div id="ModalWindow2" >Lista Squadre gol gol </div>

			<code> <?php echo $squadregol; ?> </code>

		</div> 
	</div>

	<div id="tabs-9">
		<div>				 				 

			<h4> Analisi Minority  Report </h4>
			<div id="ModalWindow2" >Lista squadre che hanno una voce 1 x 2 o gg o nc  minore di  1.5 </div>

			<code> <?php echo $squadreNogol; ?> </code>

		</div>
	</div>
</div>  <!-- ultimo tab dei  tabs -->


<!-- Dialog Forti debogli -->

<div id="FortiDeboli" hidden="false" title="Lista Squadri Forti e deboli"> 
	<a href="index.php?/Squadre">	<button><i class="fa fa-plus-circle" aria-hidden="true"></i> Aggiungi</button></a>

	<?php echo $squadreForti; ?>

</div>



<!-- Dialog history team -->

<div id="HistoryTeam" hidden="true" title="Lista Storico "> 	
	<table id="TableRisutatiTeam" ></table>
</div>


<!-- Dialog Forti debogli -->


<div id="commento" hidden="false" title="Tuo commento personale">
	<form  id="FormCommenti" >
		<input type="hidden" id="idanalisi" name="idanalisi" value="" >

		<div class="form-group row">			

			<div class="col-sm-10">
				<input type="hidden" class="form-control"  id="commentoid" name="id" > 
			</div>

		</div>
		<div class="form-group row">			
			<label for="commentoTesto" class="col-sm-2 col-form-label">Commento</label>

			<div class="col-sm-10"> <input type="text" id="commentoTesto" value="" name="commento" class="form-control"></div>

		</div>
		<div class="form-group row">

			<label for="inputEmail3" class="col-sm-2 col-form-label">Valore</label>

			<div class="col-sm-10"><input type="number" placeholder="" id="commentovaloreTesto" name="valore" class="form-control"></div>

		</div>
		<div class="form-group row">

			<label for="inputEmail3" class="col-sm-2 col-form-label">Match</label>

			<div class="col-sm-10"> <input type="text" id="commentodireta" name="CmtDirettaLnk" placeholder="Linkdiretta.it" class="form-control" >					</div>
			<a id="commentodiretaLink"  href="" target="_blank"><i class="fa fa-anchor" aria-hidden="true"></i>link	</a> 

		</div>


		<div class="form-group row">

			<label for="inputEmail3" class="col-sm-2 col-form-label">Segno</label>

			<div class="col-sm-10"><input type="text"  placeholder="" id="segno" name="segno" class="form-control"></div>

		</div>
		<div class="form-group row">

			<label for="inputEmail3" class="col-sm-2 col-form-label">Val squ1</label>

			<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="squadra1" class="form-control"></div>

		</div>
		<div class="form-group row">

			<label for="inputEmail3" class="col-sm-2 col-form-label">val sq2</label>

			<div class="col-sm-10"><input type="text" placeholder="" id="squadra2" name="squadra2" class="form-control"></div>

		</div>

		<button id="CancellaComment" mk="" >Elimina Nota</button> 

		<input type="button" id="btn_submit" value="Aggiorna">
		<div id="divAlert"  class="alert alert-danger" >
			<strong>Danger!</strong> <span id="divAlertTxt">comment xxx cancellato</span> .
		</div>
	</form>
</div>


<!-- Dialog Eventi -->
<div id="Eventi" hidden="true" title="Eventi prossimi"> 


	<form method="post" action="index.php?/Welcome/"> 

		<p>Date: yyyymmdd per il Db			<input type="text"  id="EventoData" name="days" value="" >
		</p>



		<input type="submit" value="esegui">
	</form>



	<div>

		<h3>Eventi nella data di 		<?php echo $eventiGiorni; ?>.</h3>
		<h4>  numero di eventi per oggi 	<?php echo $eventiNumero; ?> </h4>
		<code><?php echo $eventiOggi; ?>	</code>
	</div>

</div>

<div class="disponi" ><img src="./image/Raseone_Horseshoe.png" width="100px" height="100px">

	<img src="./image/horseshoe-symbol-label-good-luck-600w-721707436.webp " width="100px" height="100px">
		<img src="./image/	little-cat-vector.webp" width="100px" height="100px">


<img src="./image/locandina.jpg" width="180px" height="209px">




</div>	


<div id="GraficoChartjs" hidden="true" title="Grafico"> 

	<div style="width:60%">
		<canvas id="canvas"></canvas>
	</div>
	<div id="MenuLaterale">doppio Click per eseguire<br>
		<button id="addDataset">Aggiungi Squadra</button>
		<button id="removeDataset">Rimuovi Squadra</button>
		<button id="addData">Aggiungi Campi </button>
		<button id="removeData">Rimuovi Campi</button>
		<input type="text" id="htmlSqA" value="Lazio" >
		<input type="text" id="htmlSqB" value="Roma">
		<input type="text" id="htmlSqC" value="Atalanta"> 
		<input type="text" id="htmlSqD" value="Atalanta"> 

	</div>

</div>

<a href="user_guide/index.html" target="_blank">Manuale codeigniter</a>
<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>




</body> 

<!--   <link rel="stylesheet" href="/resources/demos/style.css">
--> 


<!--script src="./libs/jquery/jquery-1.12.4.js"></script-->


<script src="./libs/datatable/jquery.dataTables.min.js"></script>
<script src="./application/javascript/mio.js"></script>


<script src="./application/javascript/Chartjs/chart.min.js"></script>
<script src="./application/javascript/Chartjs/utils.js"></script>
<script src="./application/javascript/grafico.js"></script>


<script>
	$( function() {
		$( "#dialog-confirm" ).dialog({
			resizable: false,
			autoOpen: false,
			height: "auto",
			width: 400,
			modal: true,
			buttons: {
				"Delete all items": function() {
					$( this ).dialog( "close" );
				},
				Cancel: function() {
					$( this ).dialog( "close" );
				}
			}
		});
	} );
</script>
<script>
	$( function() {
		$( "#tabs" ).tabs();
	} );
</script>



</html> 