<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">


	<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 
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
    <link rel="stylesheet" href="./awesome/css/font-awesome.min.css">
    <!-- Favicons -->
    <link rel="apple-touch-icon" href="./assets/img/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="./assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="./assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">

    <link rel="manifest" href="./assets/img/favicons/manifest.json">
    <link rel="mask-icon" href="./assets/img/favicons/safari-pinned-tab.svg" color="#563d7c">
    <link rel="icon" href="./assets/img/favicons/favicon.ico">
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
   
    
    </style>
    <!-- Custom styles for this template -->
    <link href="./libs/bootstrap/jumbotron.css" rel="stylesheet">
  </head>
  <body>          <h1>Vecchia versione </h1>

    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
      <a class="navbar-brand" href="#">Scommesse</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarsExampleDefault">
        <ul class="navbar-nav mr-auto">
          
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-home">Eventi</a>
            <div class="dropdown-menu" aria-labelledby="dropdown01">
              <a class="dropdown-item" href="./index.php?/welcome/?filtraData=oggi">Oggi</a>
              <a class="dropdown-item" href="./index.php?/welcome/?filtraData=domani" >Domani</a>
              <a class="dropdown-item" href="./index.php?/welcome/?filtraData=all" >Tutti</a>
            </div>
          </li>
         <li class="nav-item dropdown">
           <a class="nav-link dropdown-toggle active" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Squadre</a>
           <div class="dropdown-menu" aria-labelledby="dropdown02">

             <a class="dropdown-item" href="https://www.asianodds.com/en">Analis Extra</a>


             <a class="dropdown-item" href="./index.php?/Commenti">Commenti</a>
             <a class="dropdown-item" href="./index.php?/Analisi" >Analisi</a>
             <a class="dropdown-item" href="./index.php?/Squadre" >Squadre</a>
             <a class="dropdown-item" href="./index.php?/Risultati" aria-hidden="true" > <span class="fa fa-table"></span> Risultati</a>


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
            <a class="nav-link" href="./index.php?/welcome/formPdf" >In.to Quote</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="./index.php?/welcome/risInsert" > <span class="fa fa-bars"></span> In.to Risultati</a>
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
			<li class="breadcrumb-item">Analisi</li>
			<li class="breadcrumb-item active">commenti</li>
		</ol>
			<div id="body">
			<h4>Commenti</h4>
					<ul>
						<li><a href="http://www.diretta.it" class="fa fa-link" aria-hidden="true" target="_blank">&nbsp;Diretta it </a></li>
				<li><a href="https://www.stanleybet.it/sport.jsp"   class="fa fa-link" target="_blank">&nbsp;Stanley Bet </a></li>
				</ul>
			
	
		<div id="datepicker"></div>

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
			<p> <a class="btn btn-primary" href="./index.php?/commenti/new">Nuovo Commenti</a>  </p>


		

			
		</div>

		<div>		
			<h3><?php echo $Commentitesto; ?></h3>
			
			<code><?php echo $Commenti; ?> </code>	

		</div>

		

		<!-- Dialog history team -->
		
		<div id="HistoryTeam" title="Lista Storico "> 
	

			<table id="TableRisutatiTeam" ></table>
		
				
		</div>



<div>		


		<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
	</div>




    <script>
      $( function() {



         
  $( "#HistoryTeam").dialog({
    autoOpen: false,
    height:500,
    width: 750,
    modal: true ,
     buttons: [
      {
        text: "Chiudi",
        click: function() {
          $( this ).dialog( "close" );
        }
      }
    ],  

    show: {
      effect: "blind",
      duration: 250
    },
    hide: {
      effect: "explode",
      duration: 550
    }
  });







$( "#SearchTeamData" ).on( "click", function(e) {
    //mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
    //invio
   var  va = $("#SearchTeamDataSquadra" ).val(); 

   

    //var va = 'roma';
    $.get("./index.php?/welcome/ajax_squadra/?",{squadra: va}, function(result){
        //mk console.log(" coomento >" + result  );
              // converte da jason a ogetto jquery
              
              $("#TableRisutatiTeam").html(result);
             // updateListing(data[x]);
          } );      

        $( "#HistoryTeam" ).dialog( "open" );
        e.preventDefault();


      });});
      
      </script>
</html> 