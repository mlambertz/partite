<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!doctype html>
<html lang="en">
  <head>
  <title>SGS - Inserimento Pronostici</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<!--fine roba mia -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="./libs/bootstrap/4.1.3/css/bootstrap.min.css" >
    <!-- Optional JavaScript -->
      <script src="./libs/jquery/3.5.0/jquery-3.5.0.js"></script>
<!-- roba mia -->

   <link rel="stylesheet" href="./libs/jquery-ui/jquery-ui.css">
    <script src="./libs/jquery-ui/jquery-ui.js"></script>
 

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  
    <script src="./libs/popper.js/1.14.3/umd/popper.min.js" ></script>

    <script src="./libs/bootstrap/4.1.3/js/bootstrap.min.js" ></script>



    <link href="./awesome5/css/all.css" rel="stylesheet"> <!--load all styles -->



  <!-- Favicons -->
  <link rel="apple-touch-icon" href="./image/favicon.ico" sizes="180x180">
  <link rel="icon" href="./image/favicon.ico" sizes="32x32" type="image/png">
  <link rel="icon" href="./image/favicon.ico" sizes="16x16" type="image/png">
  <link rel="manifest" href="./assets/img/favicons/manifest.json">
  <link rel="mask-icon" href="./assets/img/favicons/safari-pinned-tab.svg" color="#563d7c">
  <link rel="icon" href="./image/favicon.ico">
  <meta name="msapplication-config" content="./assets/img/favicons/browserconfig.xml">
  <meta name="theme-color" content="#563d7c">

        <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }


  /* classe per licona  edit di fa awesome */
    
    .edit {
      color: green ;

    }

    /* classe per licona  edit di fa awesome */
    .cancella{

      color:red ;
    }

   #datepicker {
  position: fixed;
  right: 10px;
  top: 61px;
}
  



</style>
    <!-- Custom styles for this template -->
  <link href="./libs/bootstrap/jumbotron.css" rel="stylesheet">
  </head>
    <body>
<nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <a class="navbar-brand" href="#">Scommesse</a>


        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarsExampleDefault">
          <ul class="navbar-nav mr-auto">

       

       <li class="nav-item dropdown">
         <a class="nav-link dropdown-toggle " href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-home"></span> Eventi</a>
         <div class="dropdown-menu" aria-labelledby="dropdown01">
           <a class="dropdown-item" href="./index.php?/welcome/?filtraData=oggi"><i class="fas fa-calendar-day"></i> Oggi</a>
           <a class="dropdown-item" href="./index.php?/welcome/?filtraData=domani" ><i class="fas fa-birthday-cake"></i> Domani</a>
           <a class="dropdown-item" href="./index.php?/welcome/?filtraData=all" ><i class="fas fa-calendar-week"></i> Tutti/ All </a>
         </div>
       </li>



           <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-spinner"></i>Squadre</a>
          <div class="dropdown-menu" aria-labelledby="dropdown02">

            <a class="dropdown-item" href="https://www.asianodds.com/en">Analis Extra</a>


            <a class="dropdown-item" href="./index.php?/Commenti">Commenti</a>
            <a class="dropdown-item" href="./index.php?/Analisi" >Analisi</a>
            <a class="dropdown-item" href="./index.php?/Squadre" ><i class="fas fa-spinner"></i>Squadre</a>
            <a class="dropdown-item" href="./index.php?/Risultati" aria-hidden="true" >Risultati</a>


            <a class="dropdown-item" href="https://www.sofascore.com/it/" aria-hidden="true" target="_blank" > <span class="fa fa-table"></span> Ris. Sofascore.</a>


            <a target="_blank" href=" https://www.diretta.it/calcio/inghilterra/premier-league/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Premier League</a> 

            <a target="_blank" href="https://www.diretta.it/calcio/germania/bundesliga/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati BudenLiga</a> 
            <a target="_blank" href="https://www.diretta.it/calcio/spagna/laliga/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Liga Spagnola</a>   
            <a target="svenska" href="https://www.diretta.it/calcio/svezia/allsvenskan/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Svezia</a>   
            <a target="_blank"  href="https://www.diretta.it/calcio/austria/tipico-bundesliga/classifiche/?t=foCMES4l&ts=OCEZ9kid" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span>Austria Bundensliga</a>           


            <a target="_blank"  href="https://www.diretta.it/calcio/francia/ligue-1/" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span>Risultati Francia liga1 </a>           

            <a  class="dropdown-item " href="https://www.diretta.it/serie-b/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B</a>
            <a  class="dropdown-item " href="https://www.diretta.it/squadra/crotone/d8H0SxkJ/classifiche/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B 19/20</a>



            <a  target="seriaa" class="dropdown-item" href="https://www.diretta.it/serie-a/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie A</a>   
            <a target="germania" class="dropdown-item " href="https://www.diretta.it/calcio/germania/bundesliga/"  aria-hidden="true" > <span class="fa fa-table"></span> Risultati BudenLiga</a>   
          </div>
        </li>

          <li class="nav-item  ">  </li>

          <li class="nav-item">
        <a target="_dati" class="nav-link" href="./index.php?/welcome/formPdf" >In.to Quote</a>
          </li>
          <li class="nav-item active">

        <a target="_risultati" class="nav-link" href="./index.php?/welcome/risInsert">&nbsp;In.to Risultati</a>
          </li>
 <li class="nav-item">
                <a target="_risultati" class="nav-link" href="./index.php?/calendario"><i class="fas fa-plus"></i> Calendario </a>
              </li>



          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-credit-card"></span> Scommesse</a>
            <div class="dropdown-menu" aria-labelledby="dropdown02">
                <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse&limit=15" >Tutti 15</a>
              <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse&limit=30" >Tutti 30</a>
              <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse30&limit=90" >Quelle scelte</a>
              <a class="dropdown-item" href="./index.php?/grafico/" >Grafico</a>


            </div>
          </li>



        <li class="nav-item">
              <a class="nav-link  "  href="./index.php?/welcome/BilanciamentoRiscio"><span class="fa fa-balance-scale"></span> Bilanciamento</a>
        </li>


              <li class="nav-item ">
              <a class="nav-link  " href="./index.php?/welcome/tools"><span class="fa fa-wrench" aria-hidden="true" ></span> Strumenti</a>
            </li>    



          </ul>
          <form class="form-inline my-2 my-lg-0">
            <input id="SearchTeamDataSquadra" class="form-control mr-sm-2" type="text" placeholder="Cerca Squadra" aria-label="Search">
            <button id="SearchTeamData"   class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
          </form>
        </div>
</nav>


	<!-- fine Barra di navigazione  -->
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#">Home</a></li>
			<li class="breadcrumb-item"><a href="#">Dati</a></li>
			<li class="breadcrumb-item active">Inserimento dati pdf</li>
		</ol>

		

<div id="datepicker"></div>

<?php  echo $CheckNominativi ;  ?>


<main role="main">     
	
			<h1>Inserimento dati dal Pdf </h1>
			I dati vengono copiati e incollati direttamente  dal pdf  
				Attenzione che i dati con firefox vengono copiati facilmente con Chrome no 
				Andare nella pagina di stanley e fai  stampa ,  1x2 , ng , uo , dc  in fondo alla pagina  e poi stampa
					Si possono inserire i dati anche di piu giorni, domani e dopo vengono tutti agganciati all  ultima input box
					vericare solo che non ci sono doppioni (capitato spesso) o valori  vuoti.  					
					
				<!--Calendario-->
				<div class="calendar">	<?php echo $calendar; ?></div>				
				<p>
									Il problema è il seguente, su Stanley bet hanno cambiato la tipoligia  e il testo  degli inserimenti,  mettendo la squadra Liga , mentre prima era  ITALIaa 0 i  E VIA DICENDO CHE NON ERA 	PER NULLA O POCO COMPRENSIBILE.
				</p>
				

					<img src="image/pdfStanley.png" width="70%" height="70%"></img>

				
				<p> <a href="user_guide/">User Guide</a>.</p>
			</div>
			<div>
				<form    method="post"  action="index.php?/Welcome/GetFromPdfForm">
						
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
						<TEXTAREA hidden=true NAME='pdfTableprima' ROWS='20' COLS='120' WRAP='OFF'><?php echo $pdfTableprima; ?></TEXTAREA>
						<input type='reset'>  
						<button type="submit">  <span class="fa fa-floppy-o fa-1x btn btn-default" aria-hidden="true">Prepara</span></button> 
						
					</form>
					<form    method="post"  action="index.php?/Welcome/SendToDb">
						
						<TEXTAREA NAME='sql_paramPDF' ROWS='20' COLS='150' WRAP='OFF'><?php echo $sqlresult; ?></TEXTAREA><br>
						
						
						<input type='reset'>
						<button class="fa fa-floppy-o fa-1x btn btn-primary" type="submit">  Inserisci</button>
						<br>
					</form>
					
			</div>

</main>
			        <!-- Dialog history success --> 

			        <!-- Dialog history team -->
			        
			        <div id="HistoryTeam" title="Storico:"> 
			          
			          <table id="TableRisutatiTeam" ></table>
			          
			          
			        </div>


				<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
			</div>


      

		</body>


		  <link rel="stylesheet" type="text/css" href="css.css"> 


	
	<footer class="container">
	  <p>&copy; Michael Lambertz 2017-2021</p>
	  <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
	</footer>

		<link rel="stylesheet" href="./libs/jquery/jquery-ui.css">
		<script src="./libs/jquery/jquery-ui.js"></script>
		<script>
			$( function() {
    	//var dateFormat = $( "#EventoData" ).datepicker( "option", "dateFormat" );
    //	$( "#EventoData" ).datepicker( "option", "dateFormat", "yy-mm-dd" );
//var appendText = $( "#EventoData" ).datepicker( "option", "appendText" );
$( "#EventoData" ).datepicker( "option", "defaultDate", +1 );
$( "#EventoData" ).datepicker({ dateFormat: "yymmdd" ,firstDay: 1});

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

		va.trimLeft();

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