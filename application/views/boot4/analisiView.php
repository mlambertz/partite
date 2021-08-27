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
			<li class="breadcrumb-item">Squadre</li>
			<li class="breadcrumb-item active">Analisi</li>
		</ol>
		<div id="body">
		
		
		Questa pagina sono pulite !!!!!!!!!!!!!
    <main role="main">
      <div id="datepicker"></div>
      <!-- Main jumbotron for a primary marketing message or call to action -->
      <div class="jumbotron">
        
            <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
            Regole d'inspirazione >>
            </button>
            <br>
            <div class="collapse"  id="collapseExample">
              <br>
              <h2>Bilanciamento Partite:</h2>
              <p>
                Con una piccolo rischio  spesa  grandi entrate      suddivisione del rischio max 5 squadre     Se va in crisi per un risultato  NON tutti gli altri vengono danneggiati
                <br>Bisogna valutare di non mettere tutti i match buoni in un punto solo. E non tutti il risultato, se dividi per 3 e una va in errore cmq ti rimane il 66% della scommessa e non zero.
                Per 8 squadre vengono divisi in due gruppi, per 15 squadre  sono 3 gruppi da 5 fino ad un max di 18 eventi. Di solito sono 7 o 8.
              </p>
              <p><a href="./index.php?/welcome/BilanciamentoRiscio/10">Analisi in base</a> Sono solo e soltanto le squadre che hai dato nelle voce commento un voto da 0 a 100 , il codice 10 significa che prende in considerazione quelle <b>al di sopra del valore 10 </b> ed esclude quelle al di sotto che ritiene poco probabili.       </p>
            </div>
      </div>
      <div class="container">       <p><a href="./index.php?/welcome/BilanciamentoRiscio/10">Analisi in base 100 </a> <a href="./index.php?/welcome/BilanciamentoRiscio/1000">Analisi in base 1000 </a>Sono solo e soltanto le squadre che hai dato nelle voce commento un voto da 0 a 100 , il codice 10 significa che prende in considerazione quelle <b>al di sopra del valore 10 </b> ed esclude quelle al di sotto che ritiene poco probabili.       </p>
      <div >    
   
    <!-- fine Barra di navigazione  -->
    
      <div class="row">
        <div class="col-md-12">
          <h2>Analisi :  </h2>
          <?php  echo $analisi ;  ?>

       
        </div>
      </div>
      <hr>
      </div> <!-- /container -->
      <div class="container">
        <!-- Example row of columns -->
        <div class="row">
          <div class="col-md-12">
            <h2>Bilanciamento: 2 </h2>

            
            
          </div>
        </div>
        <hr>
        </div> <!-- /container -->
        <div class="container">
          <!-- Example row of columns -->
          <div class="row">
            <div class="col-md-12">
              <h2>Bilanciamento: 3 </h2>
            
            </div>
          </div>
          
          </div> <!-- /container -->
        </main>
     
        <!-- Dialog history success -->        <!-- Dialog history team -->
        <div id="HistoryTeam" title="Storico:">
        <table id="TableRisutatiTeam" ></table>
      </div>
      <link rel="stylesheet" type="text/css" href="css.css">
      
    </body>

  <footer class="container">
    <p>&copy; Michael Lambertz 2017-2021</p>
    <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
  </footer>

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