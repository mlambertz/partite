<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
  <head>
      <title>SGS - Giocate - Tools </title>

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
    <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="fas fa-spinner"></i>Squadre</a>
    <div class="dropdown-menu" aria-labelledby="dropdown02">

    <a target="_blank" class="dropdown-item" href="https://www.asianodds.com/en"><i class="fas fa-newspaper"></i> Analisi Extra</a>
    <a target="_blank" class="dropdown-item" href="./index.php?/Commenti"><i class="fas fa-newspaper"></i> Commenti</a>
    <a target="_blank" class="dropdown-item" href="./index.php?/Analisi" ><i class="fas fa-newspaper"></i> Analisi</a>
    <a target="_blank" class="dropdown-item" href="./index.php?/Squadre" ><i class="fas fa-spinner"></i> Squadre</a>
    <a target="_blank" class="dropdown-item" href="./index.php?/Risultati" aria-hidden="true" > <span class="fa fa-table"></span> Risultati</a>


    <a target="_blank" class="dropdown-item" href="https://www.sofascore.com/it/" aria-hidden="true" target="_blank" > <span class="fa fa-table"></span> Ris. Sofascore.</a>


    <a target="_blank" href=" https://www.diretta.it/calcio/inghilterra/premier-league/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Premier League</a> 

    <a target="_blank" href="https://www.diretta.it/calcio/germania/bundesliga/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati BudenLiga</a> 
    <a target="_blank" href="https://www.diretta.it/calcio/spagna/laliga/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Liga Spagnola</a>   
    <a target="svenska" href="https://www.diretta.it/calcio/svezia/allsvenskan/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Svezia</a>   
    <a target="_blank"  href="https://www.diretta.it/calcio/austria/tipico-bundesliga/classifiche/?t=foCMES4l&ts=OCEZ9kid" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span>  Austria Bundensliga</a>           


    <a target="_blank"  href="https://www.diretta.it/calcio/francia/ligue-1/" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Francia liga1 </a>           

    <a  class="dropdown-item " href="https://www.diretta.it/serie-b/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B</a>
    <a  class="dropdown-item " href="https://www.diretta.it/squadra/crotone/d8H0SxkJ/classifiche/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B 19/20</a>



    <a  target="seriaa" class="dropdown-item" href="https://www.diretta.it/serie-a/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie A</a>   
    <a target="germania" class="dropdown-item " href="https://www.diretta.it/calcio/germania/bundesliga/"  aria-hidden="true" > <span class="fa fa-table"></span> Risultati BudenLiga</a>   
    <a target="germania" class="dropdown-item " href="https://www.diretta.it/calcio/giappone/j1-league/"  aria-hidden="true" > <span class="fa fa-table"></span> Risultati Giappone J1</a>  

    </div>
    </li>

    <li class="nav-item  ">  </li>

    <li class="nav-item">
    <a target="_dati" class="nav-link" href="./index.php?/welcome/formPdf" > <i class="fas fa-plus"></i> In.to Quote</a>
    </li>
    <li class="nav-item">
    <a target="_risultati" class="nav-link" href="./index.php?/welcome/risInsert"><i class="fas fa-plus"></i> In.to Risultati</a>
    </li>

 <li class="nav-item">
                <a target="_risultati" class="nav-link" href="./index.php?/calendario"><i class="fas fa-plus"></i> Calendario </a>
              </li>



    <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle " href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-calculator"></i> Scommesse</a>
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


    <li class="nav-item active ">
    <a class="nav-link  " href="./index.php?/welcome/tools"><span class="fa fa-wrench" aria-hidden="true" ></span> Strumenti</a>
    </li>    



    </ul>
    <form class="form-inline my-2 my-lg-0">
    <input id="SearchTeamDataSquadra" class="form-control mr-sm-2" type="text" placeholder="Cerca Squadra" aria-label="Search">
    <button id="SearchTeamData"   class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
    </div>
    </nav>

    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#">Home</a></li>
      <li class="breadcrumb-item active">Strumenti</li>
    </ol>
    <span class="badge badge-pill bg-light align-text-bottom">27</span>


<main role="main">

  <!-- Main jumbotron for a primary marketing message or call to action -->
  <div class="jumbotron">


    <div class="container">
 <h2>Bias Elettronica</h2>
        <p>Si parla anche di bias o polarizzazione nei circuiti elettronici di amplificazione dei segnali audio, sia realizzati a valvole che allo stato solido. Nei circuiti amplificatori a stato solido, ed in particolare in quelli funzionanti in classe AB, il bias ha la funzione di eliminare la distorsione di crossover, che è un'alterazione della forma d'onda del segnale che avviene quando l'inviluppo del segnale passa per lo zero (crossover region). Essendo i circuiti a stato solido realizzati con transistor bipolari, la loro conduzione ha una caduta fissa di circa 0.6 V, il che significa che i segnali tra +0.6 V e -0.6 V non vengono amplificati, creando così la distorsione di crossover. Il bias applica, tramite un circuito, una leggera polarizzazione che porta i transistor al di sopra di tali soglie e fa quindi sì che l'amplificazione sia lineare anche nella regione di crossover. L'entità di tale polarizzazione si regola con un controllo di tipo semifisso detto "bias trimmer" e va regolato da un tecnico specializzato che valuta con l'ausilio di un multimetro o di un oscilloscopio, che il valore sia corretto. Valori troppo bassi del bias portano a leggere distorsioni di crossover, mentre valori troppo alti,pur non avendo effetto sull'amplificazione del segnale, portano ad un anomalo surriscaldamento dei transistor finali, che verrebbero a quel punto quasi forzati a lavorare in classe A.

La particolarità dei transistor di possedere una deriva termica positiva, ovvero la caratteristica di aumentare la propria conducibilità elettrica al salire della temperatura in maniera del tutto autonoma, fa sì che i circuiti di regolazione del bias negli amplificatori a stato solido incorporino obbligatoriamente un sistema di compensazione del bias a caldo, senza il quale il circuito tende ad autodistruggersi per surriscaldamento (effetto valanga).  </p>

<iframe width="400" height="240" src="https://www.youtube.com/embed/e01bBXDty6s" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>


<iframe width="400" height="240" src="https://www.youtube.com/embed/YkGrHbM5Ds8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      <p><a class="btn btn-primary btn-lg" href="#" role="button"> minuto 143 </a></p>
    </div>
  </div>

  <div class="container">
    <!-- Example row of columns -->
    <div class="row">
      
      <div class="col-md-4">
        <h2>Bias AI Inteligenza Artificiale</h2>
        <p>Un video molto interessante che spiega come con l'allenmanento anch le macchine possono apprendere. Questo softare ne fa uso. You tube</p>
        <p><a class="btn btn-secondary" href="https://www.youtube.com/watch?v=cYBCqMvR-uo&t=63s" target="_blank" role="button">Vedi You Tube &raquo;</a></p>
      </div>
      <div class="col-md-8">
        <h2>Aggiorna Dati   Procedura-> Start</h2>
        <p>
          Inizializza la <b>procedura Start()</b> dello Schema, inizializzando un sacco di elementi.<br>Restituisce il numero di eventi pronti ad essere valutati.Nello Storico  viene visualizzatta la sua corretta attività.<br>
          Vengono aggiornate le informazioni relativi alle squadre , tipo  Atletico Bilbao  con Bilbao ,  Mancherster City   Manchester, questa funzione , indica anche se le partite sono 1 x 2 o pareggio deve essere richiamata ogni volta che vengono inserite, nuove scommesse.<br>
        <input id="AggiornaEventi" type="button" class="btn btn-primary"  value="Aggiorna Eventi" name=""></p>
    <span id="btn_vedi_storico" class="btn btn-secondary" href="#" target="_blank" role="button">Vedi Storico &raquo;</span>
      </div>
    </div>

    <hr>

  </div> <!-- /container -->



  <div class="container">
  <!-- Example row of columns -->
  <div class="row">
  <div class="col-md-4">
  <h2> Salvataggio dati e database</h2>
  <p>        
  <a href="./index.php?/welcome/saveDatabase" class="btn btn-primary" aria-hidden="true"><span class="fa fa-floppy-o"></span> Salva il database</a> 
  <br>
  Truncate  della tabella delle scelte.<br>
  <a href="index.php?/Welcome/droptable" class="btn btn-danger" aria-hidden="true" role="button"> <span class="fa fa-trash"> </span> DB. Scelte </a>

  <h4>Recupera informazioni team</h4>

  </p>
  <p><span id="btn_vedi_storico" class="btn btn-secondary"  role="button">Vedi Storico &raquo;</span></p>
  </div>


  <div class="col-md-8">
  <h2>Gestione  parametro min max</h2>
  <p> Possibilita di modificare un paramentromin max della pagina home 
  <form   > 

  Min: <input type="number" id="aggiornadbMin" size=9 name="valoreMin" min="0.30"  value="<?php  echo $valuemin;  ?>" step=".01">Max:
  <input type="number" id="aggiornadbMax" size=9 name="valoreMax" min="0.30"  value="<?php  echo $valueMax;  ?>" step=".01">
  <input id="AggiornaTabeleDB" type="button" class="btn btn-primary" value="Aggiorna">
  </form> </p>
  <a  id="btn_vedi_storico"  class="btn btn-secondary" role="button">Vedi Storico &raquo;</a>
  </div>


  </div>
  </div>


  <div class="container">
  <!-- Example row of columns -->
  <div class="row">
  <div class="col-md-4">
  <h2> futuro </h2>
  <p>        

  </p>
  <p><span id="btn_vedi_storico" class="btn btn-secondary"  role="button">Vedi Storico &raquo;</span></p>
  </div>


  <div class="col-md-8">
  <h2>Gestione  parametro Nome Squadra</h2>
  <p> Da qui è possibile cambiare il nome delle squadre esempio Digione -> Dijion che altrimenti diretta.it non lo riconosce. 
  <form   > 

  Squadra Stanley: <input type="text" id="SquadraStanleyNome" size=10 name="sq1a" value="SquadraA" >Squadra Diretta it:
  <input type="text" id="SquadraDirettaNome" size=10 name="sqb" value="SquadraB">
  <input id="SquadraStanleyDiretta" type="button" class="btn btn-primary" value="Aggiorna">
  </form> </p>
  <a  id="btn_vedi_storico"  class="btn btn-secondary" role="button">Vedi Storico &raquo;</a>
  </div>


  </div>
  </div>



</main>
        <!-- Dialog history success -->


     <div id="ReportEventi"  title="Risultato:"  >  
          
      <span class="alert alert-success" role="alert" id="ReportEventiRest" >     ssssss </span >
    </div>
          

        <!-- Dialog history team -->
        
        <div id="HistoryTeam" title="Storico:">           
          <table id="TableRisutatiTeam" ></table>          
          
        </div>




  <link rel="stylesheet" type="text/css" href="css.css"> 



  <footer class="container">
    <p>&copy; Michael Lambertz 2017-2021</p>
    <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
  </footer>
</body>

    <script>
      $( function() {



        
  $( "#ReportEventi").dialog({
    autoOpen: false,
    height:400,
    width: 500,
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






$( "#btn_vedi_storico" ).on( "click", function(e) {
    //mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
    //invio
    //var va = 'roma';
    $.get("./index.php?/welcome/ajax_lista_storica/", function(result){
        //mk console.log(" coomento >" + result  );
              // converte da jason a ogetto jquery
              
              $("#ReportEventiRest").html(result);
             // updateListing(data[x]);
          } );      

 $( "#ReportEventi" ).dialog( "open" );
        e.preventDefault();


      });



$( "#SearchTeamData" ).on( "click", function(e) {
    //mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
    //invio
   var  va = $("#SearchTeamDataSquadra" ).val(); 

   va = va.trim();

    //var va = 'roma';
    $.get("./index.php?/welcome/ajax_squadra/?",{squadra: va}, function(result){
        //mk console.log(" coomento >" + result  );
              // converte da jason a ogetto jquery
              
              $("#TableRisutatiTeam").html(result);
             // updateListing(data[x]);
          } );      

        $( "#HistoryTeam" ).dialog( "open" );
        e.preventDefault();


      });

$( "#AggiornaEventi" ).on( "click", function(e) {

    $.get("./index.php?/config/AggiornaEventi/", function(result){
         console.log(" coomento >" + result  );             
              $("#ReportEventiRest").html(result);             
          } );    
    
 $( "#ReportEventi" ).dialog( "open" );




      });


$( "#AggiornaTabeleDB" ).on( "click", function(e) {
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
              
              $("#ReportEventiRest").html(result);
             
          } );    
    

        $( "#ReportEventi" ).dialog( "open" );
                e.preventDefault();


      });







$('#SquadraStanleyDiretta' ).on( "click", function(e)  {


  var vaD = $("#SquadraDirettaNome").val();  
  var vaS = $("#SquadraStanleyNome").val();  

  console.info(vaD );

  var ajaxtxt = "./index.php?/welcome/ajax_nomesquadra?sq1="+vaD + "&sq2="+vaS;  

  $.ajax({
    type: "GET",
    url: ajaxtxt ,
    delay: 350,
  
  success: function(msg)
  {
    console.info('cancellato '+msg);
    $("evento[mk='"+msg+"']").toggleClass('');  
    //$("evento[mk='"+va+"']").append("_d");  


  },
  error: function()
  {
    alert("Chiamata fallita, si prega di riprovare...");
  }

  });


});





});
</script>
</html>

