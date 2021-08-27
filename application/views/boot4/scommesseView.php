<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!doctype html>
<html lang="en">
<head>
<title>Bilanciamento Rischio</title>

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


  #draggable1,#draggable2 ,#draggable3 ,#draggable4 ,#draggable5,#draggable6 ,#draggable7,#draggable8,#draggable9,#draggable11  {

  
    background: #2DC307;
    box-shadow: 2px,2px,2px,aliceblue;
    background-color: #03a415c7;
    color: #fff;
    /* background-color: black; */
    border-color: #f40909;
    border-width: auto;
    border-radius: 4px;
    padding: 4px;
    align-content: ;
    border-width: medium;
    box-shadow: 5px 5px 5px hsla(143.5, 100%, 50%, 0.8);
    width: 193px;
    border-width: 24px;
    text-align: center;
  

  }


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
          <a class="nav-link dropdown-toggle " href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-home"></span> Eventi</a>
          <div class="dropdown-menu" aria-labelledby="dropdown01">
            <a class="dropdown-item" href="./index.php?/welcome/?filtraData=oggi"><i class="fas fa-calendar-day"></i> Oggi</a>
            <a class="dropdown-item" href="./index.php?/welcome/?filtraData=domani" ><i class="fas fa-birthday-cake"></i> Domani</a>
            <a class="dropdown-item" href="./index.php?/welcome/?filtraData=all" ><i class="fas fa-calendar-week"></i> Tutti/ All </a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Squadre</a>
          <div class="dropdown-menu" aria-labelledby="dropdown02">

            <a target="_blank" class="dropdown-item" href="https://www.asianodds.com/en"><i class="fas fa-newspaper"></i> Analisi Extra</a>
            <a target="_blank" class="dropdown-item" href="./index.php?/Commenti"><i class="fas fa-newspaper"></i> Commenti</a>
            <a target="_blank" class="dropdown-item" href="./index.php?/Analisi" ><i class="fas fa-newspaper"></i> Analisi</a>
            <a target="_blank" class="dropdown-item" href="./index.php?/Squadre" ><i class="fas fa-newspaper"></i> Squadre</a>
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
          <a class="nav-link dropdown-toggle active" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-calculator"></i> Scommesse</a>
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
<li class="breadcrumb-item">Home</li>
<li class="breadcrumb-item ">Analisi</li>
<li class="breadcrumb-item ">Analisi Scommesse</li>
<li class="breadcrumb-item active"><?php  echo $bredcrump; ?> </li>

</ol>



<main role="main">
<div id="datepickerno"></div>
Pagina creata il <?php  echo date("d/M/Y  G-i-s") ;  ?>
<!-- Main jumbotron for a primary marketing message or call to action -->
<div class="jumbotron">
  <div class="container">
    <h2>Analisi Automatica partite</h2>
  <div>

  Con una piccolo rischio  spesa  grandi entrate
  suddivisione del rischio max 5 squadre

  Se va in crisi per un risultato  NON tutti gli altri vengono danneggiati
  <br>Bisogna valutare di non mettere tutti i match buoni in un punto solo. E non tutti il risultato, se dividi per 3 e una va in errore cmq ti rimane il 66% della scommessa e non zero.
  Per 8 squadre vengono divisi in due gruppi, per 15 squadre  sono 3 gruppi da 5 fino ad un max di 18 eventi. Di solito sono 7 o 8 

<a class="btn btn-primary btn-lg" href="#" role="button">Learn more &raquo;</a>

</div>            

</div>
</div>

<div class="container">
<!-- Example row of columns -->
  <div class="row">


    <div class="col-md-12">


<div class="btn-group" role="group" aria-label="Button group with nested dropdown">
  <button type="button" class="btn btn-primary"><a href="./index.php?/Scommesse/?like=passato"      class="btn btn-primary">Eventi: passati</a> </button>
  <button type="button" class="btn btn-primary">  <a href="./index.php?/Scommesse/?like=ieri"               class="btn btn-primary">Eventi: Ieri</a> </button>

  <div class="btn-group" role="group">
  <button id="btnGroupDrop1" type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
  Eventi</button>
      <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
        <a href="./index.php?/scommesse/?like=scommesse&limit=10" class="dropdown-item">Eventi: 12</a>
        <a href="./index.php?/scommesse/?like=scommesse&limit=20" class="dropdown-item" >Eventi: 20</a>
        <a href="./index.php?/scommesse/?like=scommesse&limit=20" class="dropdown-item" >Eventi: 20</a> 
        <a href="./index.php?/scommesse/?like=scommesse20&limit=20" class="dropdown-item"> Eventi: 20</a> 

        <a href="./index.php?/scommesse/?like=scommesse30&limit=100"       class="dropdown-item"> Eventi: Scelti No limit</a> 
      </div>
  </div>
</div>        





        
<button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">Spiegazione delle regole.</button>
<div class="collapse"  id="collapseExample">

<miki>

        Sono eventi passati e analizzati in automatico dal programma con una data dall' inizio del campionato, circa Settembre ad un giorno prima

              <p>
                
                https://www.superscommesse.it/guide/8.9/metodo-delle-scommesse-singole.html
                https://www.superscommesse.it/guide/8.12/metodo-poisson-scommesse.html

                <span>REGOLA 1<span> <br>


               Come pronosticare il gol/no gol: le migliori strategie e sistemi

                Per puntare sulle scommesse sui gol occorre, in primis, conoscere lo stato di forma delle due squadre a confronto in una determinata partita. A tal proposito, soffermarsi sui precedenti e sulle ultime 5 uscite stagionali dei due club è sicuramente utile. Parliamo di un vero e proprio calcolo su gol/no gol o meglio conosciuto come metodo statistico gol no gol, ovvero che si basa su risultati già acquisti. Rispetto al passato, inoltre, i bookmaker hanno ampliato notevolmente il proprio palinsesto relativo alle scommesse sui gol, introducendo 

                Solitamente è opportuno tenere in cosiderazione tali fattori se si vogliono piazzare giocate nel mercato gol/no goal. Precisiamo che tali punti sono semplici riflessioni e non dati di fatto, poiché ogni partita fa storia a sé.

                -<font color="red"> Quando si affrontano due top club il segno gol sì è più indicato</font>, poiché, sulla carta, la gara potrebbe essere contraddistinta dallo spettacolo e, di conseguenza, dalle reti. Inoltre il maggior tasso tecnico delle squadre aumenta la probabilità nel corso del match di una giocata individuale risolutiva. Ovviamente se la sfida è importante per la classifica e il rischio di pareggio è alto è conveniente evitare questa scelta.

                - Se ad affrontarsi sono<font color="red">  due squadre in crisi di risultati, </font>il segno consigliato è il no gol, perché l'attenzione tattica potrebbe spingere a un atteggiamento reciproco assai prudente. 

                - Quando si sfidano una squadra in forma e una in difficoltà è opportuno puntare sul no gol, soprattutto se la squadra in forma è quella in casa. Questo perché la gara potrebbe essere "a senso unico", con una squadra in netto predominio sull'altra. In caso opposto una soluzione Gol potrebbe essere quella giusta.

               <a href="  https://www.superscommesse.it/guide/8.20/strategie-metodi-gol-no-gol.html"> https://www.superscommesse.it/guide/8.20/strategie-metodi-gol-no-gol.html</a>

              </p>

              <p>
                
                REGOLA 1<br>
                GOL GOL  factor .

                Si tratta di capire che le squadre hanno la possibilità di 

                 tra due squadre la somma di vittorie che hanno differenza di > 2 o 3, 

                 <br>

                 a volte anche i pareggi sono un buon indice perchè hanno valori altissimi rispetto ai altri valori. 
                 Ho statistiche di squadre che fanno pareggi.


                 Le squadre tedesche e giapposnese hanno valori più coerenti con le scommesse quelle italiane no.

                 Siccome la tendenza e quella di vincere con 2  / 3 attanccanti le difese non vengono o poco  coperte 
                 quindi squadre che fanno anche 2 o 3 gol  ma ne prendono ugualmente difficile trovare squadre con valori 
                 di media  gol fatti gol subiti uguale a zero . Ci sono squadre che hanno medie gol di 3 gol a partita.

                 Anche i DC12  valgono , le quote sono diverse,    GG/NG   è al 50%  mente 1 /x /2  e  33% contro 66%

                 le scommesse con  valori  <font color="red">al di sotto di 1.6</font> non dovrebbero essere giocati 

                 <br>
                 Il sistema dovrebbe scartare  in automatico le partite che non ha dati  ,  nell  da 0 a 10  le partite non dovrebbero essere prese in
                 considerazione .<br>
 

              </p>
              <p>
                
                REGOLA 2<br>
                X factor .
                Vittorie A e Vittorie B sono la differenza della partite vinte (Vit A - Vit B) > 3 , con maggiore di 3 partite di scarto e finora ha dato ottimi risultati. Molto buona , sono riuscito ad ottenere molti punti.

              </p>

              <p>
                
                REGOLA 3<br>
                Gol+Gol- / partite <br>
                La regola [2]  è relativa al fatto che l'indice delle squadre dato dai gol fatti e quelli subiti e maggiore di uno a volte arriva anche a tre , in certe anche a 3 valori molto alti. Di solito il valore della Gol Gol si abbassa considerevolmente indicando che le scommessa è corretta.


              </p>
              <p> 
                REGOLA 4<br>
                Power , alcune squadre hanno una Squadra che ho dato dei valori di Potenza. Un esempio è l'Atalanta che più di una volta è riuscita a ribaltare il risultato, anche ultimamente l' Inter è passato da 2 gol sotto il primo tempo a 3 gol sopra. Finendo 3-2 questa capacità di ribaltare il risultato è l'indice di potenza.A volte tale indice è dato dallo stato psicologico dei giocatori che vincendo sempre hanno meno stress e meno critiche.
                Paris Sant Germain, hanno squadri mediocri ma vincendo sempre alla fine risultano più efficenti.
                Atalanta, Inter , Crotone .
              </p>

              <p> 
                REGOLA 5<br>
                Molte squadre inglese non accettano la sconfitta, ci sono molti dc/12 e pochi pareggi spesso sono squadre con formazioni molto offensive dove alla fine il pareggio non acontenta nessuno.
              </p>
</miki>
</div><!--finde div collapse-->
      </div>
    </div>

   
<br>



<span id="draggable2" mk="[Francia / Ligue 1]">  [Francia / Ligue 1]</span>
<span id="draggable4" mk="[Germany / Bunden]">  [Germania / Bundesliga]</span>
<span id="draggable5" mk="[Inghilterra / Premier League]"> [Inghilterra / Premier League]</span>
<span id="draggable6" mk="[Italy / Serie A]">[Italy / Serie A]</span>
<span id="draggable7" mk="[Italy / Serie B]">[Italy / Serie B]</span>
<span id="draggable8" mk="[Japan / J1]">  [Japan / J1]</span>
<span id="draggable9" mk="[Spagna / Liga]">  [Spagna / Liga]</span>
<span id="draggable11" mk="[Svezia / AllSveskan]"> [AllSveskan]</span>

<input type="text" class="btn btn-info" name="" id="query" maxlength="25"> </input>

<i class="fas fa-file-export"></i>

<a id="QueryCreata" class="btn btn-info" > <i class="fas fa-filter"></i>Esegui filtro </a> 

  </div> <!-- /container -->


 <div class="container">
    <!-- Example row of columns -->
    <div class="row">
      

      <div class="col-md-12">
        <h2>Grafico:  </h2>


       
       <div id="GraficoChartjs"  title="Grafico"> 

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

       <p>doppio click per lo storico  delle partite </p>
     <button class="btn btn-primary"  value="pulisci" id="pulisciUltimiScontri"> 
      <span class="fa fa-eraser"></span> Pulisci

    </button>

  <button class="btn btn-primary">
    <span class="  fas fa-chart-pie"></span> 
    <GraficButton>Grafico</GraficButton>  
  </button> 

     <input type="text"   id="UltimiScontri"></input><button id="UtimiScontri" class="btn btn-primary"><span class="fas fa-history"></span> Storico</button>


     <button id="UltimiUguali" class="btn btn-primary"><i class="fas fa-equals"></i> Match Uguali</button>
      </div>
    </div>




    <hr>

  </div> <!-- /container -->


 <div class="container">
    <!-- Example row of columns -->
    <div class="row">
      

      <div class="col-md-12">
        <h2><?php echo $Scommessetesto; ?></h2>
      <div class="col-auto">
      <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="autoSizingCheck">
        <label class="form-check-label" for="autoSizingCheck">
          Abilita la modifica dei dati.
        </label>
      </div>
    </div>

        Nascondi colonne che non servono 
        <a class="toggle-vis" data-column="3">1 </a>
        <a class="toggle-vis" data-column="4">x</a>
        <a class="toggle-vis" data-column="5">2</a>
        <a class="toggle-vis" data-column="6">No Goal </a>
        <a class="toggle-vis" data-column="7">Goal</a>
        <a class="toggle-vis" data-column="8">Over25</a>
        <a class="toggle-vis" data-column="9">Under25</a>
        <a class="toggle-vis" data-column="10">DCX1</a>
        <a class="toggle-vis" data-column="11">DX2</a>
        <a class="toggle-vis" data-column="12">DC12</a>


        <br>
        <a id="AbilitaDataTable" class="btn btn-primary" >Abilita Magic data table</a>
        

        
        <?php echo $Scommesse; ?>   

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


        <input type="text"   id="UltimiScontri1">



      </div><!--find me12 -->
    </div>

    <hr>

  </div> <!-- /container -->

      <hr>Legenda colori
      <span class="evi">evi poco usato  </span>

  <span class="evi1">evi1 Sicuro squadre A    style evi1 </span>
  <span class="evi1">evi1 Sicuro squadre AA  </span>

  <span class="evi2">evi2 Sicuro squadre AAA  style evi2 </span>

  <span class="evi3"> evi Sicuro squadre BBB  style evi3 </span>
  <span class="evi4"> evi Sicuro squadre BB  style evi4 </span>

  <span class="evi5"> evi5 :Squadre B  style evi5</span>

  <span class="evi6"> evi 6:da controllare  </span>
  <span class="eviAi"> eviAI: AADati doppie combinazioni </span>

</main>
        <!-- Dialog history success -->    

<!-- Dialog history team -->

<div id="HistoryTeam" title="Storico:">           
  <table id="TableRisutatiTeam" ></table>     
</div>


<span id="nggg">gol/NoGola</span>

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
   $("#UltimiScontri,#UltimiScontri1").val("");    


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
            $("#UltimiScontri1").val(msg);    


                //console.info( msg );     

              },
              error: function(msg)
              {
                alert("Chiamata fallita, si prega di riprovare...");
                console.log("errore : " + msg);
                
              }

        });//ajax


      }

      $( "#UltimiScontri,#UltimiScontri1" ).droppable({
        classes: {
          "ui-droppable-active": "ui-state-active",
          "ui-droppable-hover": "ui-state-hover"
        },
        drop: handleDropEvent
      });



      $( "#draggable" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable1" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable2" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable3" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable4" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable5" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable6" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable7" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable8" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable9" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable10" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile
      $( "#draggable11" ).draggable({revert:"valid"});// specifica cosa deve essere draggabile

      function DropQuery( event, ui ) {
        var draggable = ui.draggable;
        console.log( 'The square with ID "' + draggable.attr('mk') + '" was dropped onto me!' );

        var c = draggable.attr('mk');
        $("#query").val(c);
        var url ="./index.php?/scommesse/?like=" + c+ "&limit=15";
          $("#QueryCreata").attr("href"  ,url );
      }    


      $( "#query" ).droppable({
        classes: {
          "ui-droppable-active": "ui-state-active",
          "ui-droppable-hover": "ui-state-hover"
        },
        drop: DropQuery
      });



    } );
  </script>
 <script>
      $( function() {


    $( "#datepicker" ).datepicker( $.datepicker.regional[ "it" ] );

    $("#nggg").on("click",function() {
      
    var     result = Math.random(1);
            result = result* 10 ;
            var dimmi ="";

         if ( ( result % 2) > 1  ){
           console.log("No Goal");
           dimmi = "NO Goal / Dispari";

         } else 

          {

            console.log("Goal");
            dimmi = "Goal / Pari";
          }
        
          $("#UltimiScontri1").html("");

          $("#UltimiScontri1").val(dimmi);
       // console.log(result );   

    });





});
</script>


<script src="./application/javascript/Chartjs/chart.min.js"></script>
<script src="./application/javascript/Chartjs/utils.js"></script>
<script src="./application/javascript/grafico.js"></script>

</html>

