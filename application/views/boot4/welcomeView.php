<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!doctype html>
<html lang="en">
<head>
  <title>SGS - Home</title>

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


  <script src="./libs/datatable/jquery.dataTables.min.js"></script>
  <script src="./application/javascript/mio.js"></script>


  <link rel="stylesheet" href="./libs/datatable/jquery.dataTables.min.css">
  <!-- fine roba mia -->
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

    edit { width: 100px; height: 100px; padding: 0.5em; float: left; margin: 10px 10px 10px 0; }
    #droppable { width: 150px; height: 50px; padding: 0.5em; float: left; margin: 10px; }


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
         <a class="nav-link dropdown-toggle active" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-home"></span> Eventi</a>
         <div class="dropdown-menu" aria-labelledby="dropdown01">
           <a class="dropdown-item" href="./index.php?/welcome/?filtraData=oggi"><i class="fas fa-calendar-day"></i> Oggi</a>
           <a class="dropdown-item" href="./index.php?/welcome/?filtraData=domani" ><i class="fas fa-birthday-cake"></i> Domani</a>
           <a class="dropdown-item" href="./index.php?/welcome/?filtraData=all" ><i class="fas fa-calendar-week"></i> Tutti/ All </a>
         </div>
       </li>


       <li class="nav-item dropdown">
         <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-spinner"></i> Squadre</a>
         <div class="dropdown-menu" aria-labelledby="dropdown02">

           <a target="_blank" class="dropdown-item" href="https://www.asianodds.com/en"><i class="fas fa-newspaper"></i> Analisi Extra</a>
           <a target="_blank" class="dropdown-item" href="./index.php?/Commenti"><i class="fas fa-newspaper"></i> Commenti</a>
           <a target="_blank" class="dropdown-item" href="./index.php?/Analisi" ><i class="fas fa-newspaper"></i> Analisi</a>
           <a target="_blank" class="dropdown-item" href="./index.php?/Squadre" ><i class="fas fa-spinner"></i> Squadre</a>
           <a target="_blank" class="dropdown-item" href="./index.php?/Risultati" aria-hidden="true" > <span class="fa fa-table"></span> Risultati</a>


        

           <a target="_blank" class="dropdown-item" href=" https://www.diretta.it/calcio/norvegia/eliteserien/risultati/" aria-hidden="true" target="_blank" > <span class="fa fa-table"></span>Norvegia Elite Serien.</a>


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


 <ol class="breadcrumb">
  <li class="breadcrumb-item active">Home</li>
</ol>
<h4>Statistiche partite</h4>
<h5>Numero di eventi  registrati:
  <span class="badge badge-pill bg-light align-text-bottom"><?php echo $totelementi; ?></span>
  / Scommesse da analizzare : <span class="badge badge-pill bg-light align-text-bottom"><?php echo $tot_futuri; ?> </span>
</h5>
<div class="memoText">
  <span class="fas fa-chart-line"></span> <GraficButton>Grafico</GraficButton> <br>
  <a href="./index.php?/commenti/new" target="_blank">Nuova Nota</a>
  <span id="pulisciUltimiScontri" class="fa fa-trash"></span>
  <span id="UltimiUguali" class="fa fa-bars">Match</span>

  <input type="text" id="UltimiScontri"  value="Juventus - Roma">
</div>
<div align="right">
  <button type="button" id="ModalWindow" class="btn btn-info"><i class="fa fa-calendar fa-lg" aria-hidden="true"></i>&nbsp;Eventi prossimi giorni </button>
  <button type="button"  id="ModalWindow0" class="btn btn-info"><i class="fa fa-bars fa-lg" aria-hidden="true"></i>&nbsp;Lista Squadre forti</button>
  <br>
  <br>
</div>

<div class="col-md-12">
  <h5>Questa è la visualizzazione per eventi  :<u> <?php echo $VistaNome; ?></u></h5>

  <h5>I  dati riguardano una vincita per  <?php echo $TotaleVincita; ?></h5>
  <br>
  <a class="btn btn-primary" href="index.php?/welcome/?filtraData=oggi">Eventi di oggi</a>
  <a class="btn btn-primary" href="index.php?/welcome/?filtraData=domani">Eventi di  domani</a>
  <a class="btn btn-primary" href="index.php?/welcome/?filtraData=all">Tutti gli eventi</a>
  <a class="btn btn-primary" href="index.php?/welcome/?filtraData=ieri">Eventi di ieri</a>
  <div class="col-auto">
    <div class="form-check mb-2">
      <div class="alert alert-danger" > 
      <input class="form-check-input" type="checkbox" id="autoSizingCheck">
      <label class="form-check-label" for="autoSizingCheck">
        Abilita la modifica dei dati. Per impedire che vengano cliccati erronmente alcuni valori.
      </label>
      </div>
    </div>
    <span>
      <miki>Ogni giorno vengono giocate decine e centinaia di partite, concentrati sull'oggi, ma domani ce ne sono anche di  più  , non giocare dopo che sei stanco perchè non riesci a valutare corretamente le partite
        , questo mitico sofwre ti da una mano in questo senso       Il sistema è contro di te rubagli vincendo 2 euro (rosica rosica) che una mega vincita. 20 euro tutti i giorni dono 30 x 20 600 euro al mese .
        Il software è creato anzi di da indicazioni senza sbagliare   sulle partite, più indicate togliendo di mezzo quello che non lo sono e indicando anche delle mix per poter vincere. Ricorda che un 1.90   è troppo rischioso .


    <br> <br>  <u>  Canali Televisivi in ligua Ucraina con diretta su partite serie A e Champions. Devi attivare Acestream</u>
        <br> canale  1 : <a  href="https://tiny.one/matvf1ua" target="_blank"> https://tiny.one/matvf1ua</a>

        <br> canale 2 : <a href="https://tiny.one/matvf2ua" target="_blank"> https://tiny.one/matvf2ua</a>

       <br> canale 3 : <a href="https://tiny.one/matvf3ua" target="_blank"> https://tiny.one/matvf3ua</a>

       <br> canale mata : <a href="https://tiny.one/matvmtv" target="_blank"> https://tiny.one/matvmtv</a>//acestream://493cdbeb9463e19bb2ec72e60357d60072e3f908
       



      </miki>
    </span>
    <br>
    <h6  > <font color="red">Squadre che hai scelto :</font></h6>

    <button class="btn btn-info" id="abilitaBottone">abilita</button>
    <?php echo $SquadreScelte; ?>

  </div>
</div>
<main role="main">
  <!-- Main jumbotron for a primary marketing message or call to action -->
  <div class="">
    <!-- Example row of columns -->
    <div >
      <div class="col-md-12">
        <h5><?php echo $quote125testo; ?></h5>
        <p> Sono delle squadre che hanno  buona possibilita di vittoria. Di solito hanno tendenza  alla vittoria. </p>
        <?php echo $quote125; ?>
      </div>
    </div>
    <hr>
    <br>


  </div> <!-- /container -->
  <div class="">
    <!-- Example row of columns -->
    <div >
      <div class="col-md-12">
        <h5>Scegli tra i seguenti gol gol</h5>
        <p> Gol gol vincite  , attenzione 1 2 x sono disabilitati solo gol e non goal  </p>
        <?php echo $VinciteGG; ?>
      </div>
    </div>
  </div>
  <hr>
  <br>

  <div>
    <div class="col-md-12">

      <h5><?php echo $MassiMoVantaggioTesto; ?></h5>  Massimo vantaggio
      <?php echo $MassiMoVantaggio; ?>
    </div>
  </div>


</main>
<br>
<br>
<div id="tabs">
  <ul>
    <li><a href="#tabs-1"><i class="fas fa-coins"></i>Punti per 5 </a></li>
    <li><a href="#tabs-2"><i class="fa fa-heart " aria-hidden="true"></i> &nbsp;SuperVittoria</a></li>
    <li><a href="#tabs-3"><i class="fas fa-bullhorn"></i>&nbsp;Quote 1.75</a></li>
    <li><a href="#tabs-5"><i class="far fa-hand-point-up"></i>&nbsp;Squadre Top Over 2.5</a></li>
    <li><a href="#tabs-6"><i class="far fa-gem"></i>&nbsp;Squadre Forti</a></li>
    <li><a href="#tabs-7"><i class="fas fa-gem"></i>&nbsp;Squadre Top Team </a></li>
    <li><a href="#tabs-8"><i class="fas fa-filter"></i>&nbsp;Squadre Gol</a></li>
    <li><a href="#tabs-9"><i class="fab fa-pied-piper-square"></i>&nbsp;Squadre Minority</a></li>
  </ul>


  <div id="tabs-1">
    <div>
      <h4>Migliore scommessa per 5 punti </h4>
      <h6>Sono una serie di elementi che danno 5 punti. Calcolando la probabilita bassa</h6>
      <?php echo $BestSegno1; ?>
    </div>
  </div>
  <div id="tabs-2">
    <div>
      <h4>SuperVittoria</h4>
      <h6>Sono le squadre che hanno il segno1 , segnox , segno2 tra  <font color="red">1.65</font> e max <font color="red" >1.75</font>:         <?php echo $superVittoriaTesto; ?> </h6>

      <?php echo $superVittoria; ?>
    </div>
  </div>
  <div id="tabs-3">  <!-- primo tab dei tabs -->
    <div>

      <h6><?php echo $quote175testo; ?></h6>
      <?php echo $quote175; ?>
    </div>
  </div>
  
  <div id="tabs-5">
    <div>
      <h6>Eventi prossimi venturi con squadre aventi  media gol over 1.85 a partia cioè over25 sono <?php echo $SquadreOver25Numero; ?></h6>
      <?php echo $SquadreOver25; ?> 
    </div>
  </div>

  <div id="tabs-6">
    <div>
      <h4>Squadre Forti </h4>
      <div class="evidenzia">Strong team una selezioni di squadre che per me sono forti <br>
        <ul>
          <li>Lille</li>
          <li>Barcellona </li>
          <li>Real Madrid</li>
        </ul>
        <miki>Queste squadre forti provengono, da un filtro che ordina le migliori squadre che hanno gli ultimi last5 e last10 partite più alte. Questo è fatto in automatico , ogni volta che vai sulla procedura Start() in pannello di controllo, la lista infatti parte con il Barcello che ha 12 punti su 15, con questo sistema non devi aggiornare le partite (potenza ) per modificare i dati . </miki>
      </div>
      <div id="ModalWindow1" >Lista Squadre forti</div>
      <h4> <?php echo $SqudreFortiTesto; ?> </h4>
      <?php echo $SelectVincente; ?>
      <?php echo $SqudreForti; ?>
    </div>
  </div>
  <div id="tabs-7">
    <div>
      <h4> <?php echo $SquadreDeboliTesto; ?> </h4>
      <div id="ModalWindow2" >Lista Squadre forti</div>
      <?php echo $SelectPerdente; ?>
      <?php echo $SquadreDeboli; ?>
    </div>
  </div>
  <div id="tabs-8">
    <div>
      <h4> Analisi  Gol </h4>
      <div id="ModalWindow2" >Lista Squadre gol gol </div>
      <?php echo $VinciteGG; ?>
    </div>
  </div>
  <div id="tabs-9">
    <div>
      <h4> Analisi Minority  Report </h4>
      <div id="ModalWindow2" >Lista squadre che hanno una voce 1 x 2 o gg o nc  minore di  1.5 </div>
      <?php echo $squadreNogol; ?>
    </div>
  </div>
</div>  <!-- ultimo tab dei  tabs -->
<!-- Dialog Forti debogli -->


<!-- Dialog Forti debogli -->
        <div id="commento"  title="Tuo commento personale">
          <form  id="FormCommenti" >
            <input type="hidden" id="idanalisi" name="idanalisi" value="" >

            <div class="form-group row">

              <div class="col-sm-10">
                <input type="hidden" class="form-control"  id="commentoid" name="id" > 
              </div>

            </div>
            <div class="form-group row">      
              <label for="commentoTesto" class="col-sm-2 col-form-label">Commento <i class="fas fa-pen"></i> </label>
              <div class="col-sm-10"> 
                <input type="text" id="commentoTesto" value="" name="commento" class="form-control">
              </div>

            </div>
            
            <div class="form-group row">
              <label for="inputEmail3" class="col-sm-2 col-form-label">Valore <i class="fas fa-info-circle"></i></label>
              <div class="col-sm-10">

<!--                 <input type="number" placeholder="cod 100 buoni cod 1000 pari " id="commentovaloreTesto" name="valore" class="form-control"></div>
 -->



                

                 <select id="commentovaloreTesto" name="valore" class="custom-select custom-select-sm" >
                   <option value="1000">Prima Scelta</option>
                   <option value="100">Seconda SCelta</option>
                   <option value="10">Da Analizzare</option>
                   <option value="-1" selected>Scartare !! </option>
                 </select>



               </div>
            
            </div>
            <div class="form-group row">

              <label for="inputEmail3" class="col-sm-2 col-form-label">Match <i class="fas fa-pen"></i> </label>
              <div class="col-sm-10"> <input type="text" id="commentodireta" name="CmtDirettaLnk" placeholder="Linkdiretta.it" class="form-control" >         </div>
              <a id="commentodiretaLink"  href="" target="_blank"><i class="fa fa-anchor" aria-hidden="true"></i>link  </a> 
            </div>


            <div class="form-group row">

              <label for="inputEmail3" class="col-sm-2 col-form-label">Segno <i class="fas fa-pen"></i> </label>
              <div class="col-sm-10"><input type="text"  placeholder="" id="segno" name="segno" class="form-control"></div>

            </div>
          
            <button id="CancellaComment" mk="" >Elimina Nota</button> 

            <input type="button" id="btn_submit" value="Aggiorna">
            <div id="divAlert"  class="alert alert-danger" >
              <strong>Aggiorna!</strong> <span id="divAlertTxt">comment xxx cancellato</span> .
            </div>
          </form>
        </div> <!--fine commenti -->     




<!-- Dialog Eventi -->



<div id="Eventi"  title="Eventi prossimi">
  <form method="post" action="index.php?/Welcome/">
    <p>Date: yyyymmdd per il Db     <input type="text"  id="EventoData" name="days" value="" > </p>
    <input type="submit" value="esegui">
  </form>
  <div>
    <h3>Eventi nella data di    <?php echo $eventiGiorni; ?>.</h3>
    <h4>  numero di eventi per oggi   <?php echo $eventiNumero; ?> </h4>
    <?php echo $eventiOggi; ?>
  </div>
</div>


<!-- Dialog Forti debogli -->
<div id="FortiDeboli"  title="Lista Squadri Forti e deboli">
  <a href="index.php?/Squadre"> <button><i class="fa fa-plus-circle" aria-hidden="true"></i> Aggiungi</button></a>
  <?php echo $squadreForti; ?>
</div>
<div id="GraficoChartjs"  title="Grafico">
  <div style="width:60%">
    <canvas id="canvas"></canvas>
  </div>
  <div id="MenuLaterale">doppio Click per eseguire<br>
    <button id="addDataset">Aggiungi Squadra</button>
    <button id="removeDataset">Rimuovi Squadra</button>
    <button id="addData">Aggiungi Campi </button>
    <button id="removeData">Rimuovi Campi</button>
    <input  id="htmlSqA" value="Lazio" type="text" >
    <input id="htmlSqB" value="Roma" type="text">
    <input  id="htmlSqC" value="Atalanta" type="text">
    <input id="htmlSqD" value="Atalanta" type="text">
  </div>
</div>
<div class="disponi" >
  <img width="100px" height="100px" src="./image/Raseone_Horseshoe.png" >
  <img width="100px" height="100px" src="./image/horseshoe-symbol-label-good-luck-600w-721707436.webp ">
  <img width="100px" height="100px" src="./image/little-cat-vector.webp" >
  <img width="180px" height="209px" src="./image/locandina.jpg" >
</div>
<!-- Dialog history success -->
<div id="ReportEventi"  title="Risultato:" >
  <span class="alert alert-success" role="alert" id="ReportEventiRest" >     ssssss </span >
</div>
<!-- Dialog history team -->
<div id="HistoryTeam" title="Storico:"  >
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

  $( ".edit" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile

  function handleDropEvent( event, ui ) {
    var draggable = ui.draggable;
    console.log( 'The square with ID "' + draggable.attr('mk') + '" was dropped onto me!' );
    var isS =  draggable.attr('mk'); 
   // $("#UltimiScontri").val( "sq"+isS );
   console.log("codiceMatch " +  isS  ); 
   $("#UltimiScontri").val("");    


       // $.post("./index.php?/welcome/matchTeamUguali/", {squadraA:sqa , squadraB:sqb  }, function(result){

    //  var   ajaxtxt ="./index.php?/welcome/matchTeamUguali/";
    var ajaxtxt = "./index.php?/powersquadra/getAjaxMach/";
    var  dt = "idMatch=" + isS   +"";
        //invio
        $.ajax({
          type: "POST",
          url: ajaxtxt ,
          dataType: "html",
          data : dt ,
          success: function(msg)
          {

            $("#UltimiScontri").val(msg);    

                //console.info( msg );     

              },
              error: function(msg)
              {
                alert("Chiamata fallita, si prega di riprovare...");
                console.log("errore : " + msg);
                
              }

        });//ajax


      }

      $( "#UltimiScontri" ).droppable({
        classes: {
          "ui-droppable-active": "ui-state-active",
          "ui-droppable-hover": "ui-state-hover"
        },
        drop: handleDropEvent
      });
    } );
  </script>
  <script>
    $( function() {
      $( "#tabs" ).tabs();

      $('#abilitaBottone').on( "click", function(event)  {

        var table = $('#squadreScelte').DataTable({
          "scrollCollapse": false,
          "paging": true,
          "pageLength": 10
        });

      });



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
    });
  </script>
  <script src="./application/javascript/Chartjs/chart.min.js"></script>
  <script src="./application/javascript/Chartjs/utils.js"></script>
  <script src="./application/javascript/grafico.js"></script>
  </html>