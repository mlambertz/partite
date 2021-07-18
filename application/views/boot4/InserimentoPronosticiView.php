<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Inserisci Scommesse</title>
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
    
    <script src="./libs/popper.js/1.14.3/umd/popper.min.js"  crossorigin="anonymous"></script>
    <script src="./libs/bootstrap/4.1.3/js/bootstrap.min.js"  crossorigin="anonymous"></script>
    <link href="./awesome5/css/all.css" rel="stylesheet"> <!--load all styles -->
    <!-- Favicons -->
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
            <a class="nav-link dropdown-toggle active" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-home"></span> Eventi</a>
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
        </div>
      </li>

          <li class="nav-item  ">  </li>

          <li class="nav-item active">
            <a target="_dati" class="nav-link" href="./index.php?/welcome/formPdf" > <i class="fas fa-plus"></i> In.to Quote</a>
          </li>
          <li class="nav-item">
            <a target="_risultati" class="nav-link" href="./index.php?/welcome/risInsert"><i class="fas fa-plus"></i> In.to Risultati</a>
          </li>

 <li class="nav-item">
                <a target="_risultati" class="nav-link" href="./index.php?/calendario"><i class="fas fa-plus"></i> Calendario </a>
              </li>



          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-calculator"></i> Scommesse</a>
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
      <li class="breadcrumb-item"><a href="http://localhost/scommesse/index.php?/welcome/">Home</a></li>
      <li class="breadcrumb-item"><a href="#">Dati</a></li>
      <li class="breadcrumb-item ">Inserimento dati pdf</li>
    </ol>
    <span class="badge badge-pill bg-light align-text-bottom">27</span>
    <main role="main">
      
      <div id="datepicker"></div>
      <!-- Main jumbotron for a primary marketing message or call to action -->
      <div class="jumbotron">
        <div class="container">
          <h2>Inserimento dati dal Pdf </h2>
          <p>
            I dati vengono copiati e incollati direttamente  dal pdf
            Attenzione che i dati con firefox vengono copiati facilmente con Chrome no
            Andare nella pagina di stanley e fai  stampa ,  1x2 , ng , uo , dc  in fondo alla pagina  e poi stampa
            Si possono inserire i dati anche di piu giorni, domani e dopo vengono tutti agganciati all  ultima input box
            vericare solo che non ci sono doppioni (capitato spesso) o valori  vuoti.
            Il problema è il seguente, su Stanley bet hanno cambiato la tipoligia  e il testo  degli inserimenti,  mettendo la squadra Liga , mentre prima era  ITALIaa 0 i  E VIA DICENDO CHE NON ERA  PER NULLA O POCO COMPRENSIBILE.
          </p>
          <img src="image/pdfStanley.png" class="img-thumbnail"></img>
          <p><a class="btn btn-primary btn-lg" href="#" role="button">Learn more &raquo;</a></p>
        </div>
      </div>
      <div class="container">
        <!-- Example row of columns -->
        <div class="row">
          <div class="col-md-8">
            <h2>Inserimento:  </h2>

            <form    method="post"  action="index.php?/Welcome/GetFromPdfForm">aa
              
              <p>Date: yyyymmdd per il Db     <input type="text"  id="EventoData" name="EventoData" value="" ></input>
              </p>
              <div class="alert alert-info" role="alert">  La data viene presa in automatico solo nel caso di eventi diversi </div>

              
             
            <div class="alert alert-warning" role="alert">  Attezione alla squadra giappone <b>Shimizu S-pulse</b> togliere il trattino che sbaglia i dati <b>Shimizu S/pulse</b>.</div>

           

           <div class="alert alert-warning" role="alert"> 
            Attezione alla squadra francese <b>Paris Saint-germain</b> togliere il trattino e mettere / <b>Paris Saint/Germain</b>.
           </div>

           <div class="alert alert-danger" role="alert"> 
            Questi sono i campi che arrivano su risdiretta, e hanno uno brevita nella lunghezzase sono differente vanno corretti
            a mano.           update set  
          </div>

       

          
     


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
  <select name="tipologiaCampionato" id="tipologiaCampionato" >  

   <option  value="[Austria / Bundesliga]">  [Austria / Bundesliga]</option>
   <option  value="[Francia / Ligue 1]">  [Francia / Ligue 1]</option>
   <option  value="[Germany / Bunden]">  [Germania / Bundesliga]</option>
   <option  value="[Inghilterra / Premier League]">  [Inghilterra / Premier League]</option>
   <option  value="[Italy / Serie A]">[Italy / Serie A]</option>
   <option  value="[Italy / Serie B]">  [Italy / Serie B]</option>
   <option  value="[Japan / J1]">  [Japan / J1]</option>
        <option value='[Spagna / LaLiga]'>[Spagna / LaLiga]</option>
   <option  value="[Svezia / AllSveskan]">  [Svezia / AllSveskan]</option>

  </select>


  <button class="btn btn-info"   id="ModificaCampionato"><span class="fas fa-floppy-o"></span> Modifica</button>              

    <TEXTAREA NAME='pdftable' ROWS='20' COLS='150' WRAP='OFF'></TEXTAREA><br>
    
    <TEXTAREA   id="pdfTableprima" NAME="pdfTableprima" ROWS='20' COLS='150' WRAP='OFF '><?php echo $pdfTableprima; ?></TEXTAREA>
              <input type='reset' class="btn btn-default">
              <button type="submit"  class="btn btn-primary" aria-hidden="true"><span  class="fa fa-floppy-o fa-1x"></span>Prepara</button>
              <br>
              
            </form>
          <form    method="post"  action="index.php?/Welcome/SendToDb">
              
              <TEXTAREA NAME='sql_paramPDF' ROWS='20' COLS='150' WRAP='OFF'><?php echo $sqlresult; ?></TEXTAREA><br>
              
              
              <input type='reset'>
              <button class="btn btn-primary" type="submit"><span class="fa fa-floppy-o"></span> Inserisci</button>
              <br>
            </form>
          </div>
        </div>
        <hr>
        </div> <!-- /container -->
        <div class="container">
          <!-- Example row of columns -->
          <div class="row">
            <div class="col-md-12">
              
            </div>
          </div>
          <hr>
          </div> <!-- /container -->
        </main>
        <!-- Dialog history success -->
        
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
    $( "#EventoData" ).datepicker( "option", "defaultDate", +1 );
    $( "#EventoData" ).datepicker({ dateFormat: "yymmdd" ,firstDay: 1});
    $(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
    $(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");
    
    
    $( "#HistoryTeam").dialog({
    autoOpen: false,
    height:500,
    width: 750,
    modal: true ,
    buttons: [
    {
    text: "Ok",
    click: function() {
    $( this ).dialog( "close" );
    }
    },
    {
    text: "Cancel",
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
    $("#SearchTeamDataSquadra" ).bind("paste", function(e){
    // access the clipboard using the api
    var pastedData = e.originalEvent.clipboardData.getData('text');
    //var va = 'roma';
    $.get("./index.php?/welcome/ajax_squadra/?",{squadra: pastedData}, function(result){
    //mk console.log(" coomento >" + result  );
    // converte da jason a ogetto jquery
    
    $("#TableRisutatiTeam").html(result);
    // updateListing(data[x]);
    } );
    
    
    
    //    $("span").html(result);
    
    $( "#HistoryTeam" ).dialog( "open" );
    
    } );


    // new 

    $("#ModificaCampionato").on( "click", function(e) {


      // TODO     bisogna indicare che sono modificate in automatico

     
      //  ="staiamo qui a [ Rom ]  Shimizu S-pulse che cazzo ";
      var k     =       $("textarea[name=pdftable]").val();
      var tipo  =  $("select[name=tipologiaCampionato]").val();

      var Paris = k.replace("Paris Saint-germain", "Paris Saint/Germain");
      var shi   = Paris.replace("Shimizu S-pulse", "Shimizu S/pulse");
      var verona   = shi.replace("Hellas Verona", "Verona");
      var halm   = verona.replace("Halmstads", "Halmstad"); // squadra Svedese  cambia un s

    //  var halm   = halm.replace("Vicenza", "L.R. Vicenza"); // squadra Svedese  cambia un s


      


      // var bold = k.replace(/\[(.*)\]/g,  tipo );
      var   bold = halm.replace(/\[(.*\/.*)\]/g,  tipo );

    //  console.info(ret );

      $("textarea[name=pdftable]").val(bold + "\n");


    });



    // tasto f1
    evidenzia();
    function evidenzia(){
    
    var numero = 0;
    var content = "";
    var va=0;
    //var txt = $("input").val();
    /*
    il processo di post  e piu lento del processo di inseimento dati
    che viene dopo quindi ..... i dati ajax arrivano dopo che soono
    stati inseriti i dati nel field attributo
    */
    $.post("./index.php?/analisi/ajax_segni_scelti/", {id: va}, function(result){
    //mk console.log(" coomento >" + result  );
    // converte da jason a ogetto jquery
    var data = jQuery.parseJSON(result);
    //mk console.log ( "elementi " + data.length);
    numero  = data.length;
    content = " ";
    for (var x = 0; x < data.length; x++) {
    va = data[x].seg;
    $("evento[mk='"+va+"']").addClass("evi");
    
    }
    
    
    
    //    $("span").html(result);
    });
    
    }
    $( "#SearchTeamData" ).on( "click", function(e) {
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
    $( "#HistoryTeam" ).dialog( "open" );
    e.preventDefault();
    });
    $("#SearchTeamDataSquadra" ).bind("paste", function(e){
    // access the clipboard using the api
    var pastedData = e.originalEvent.clipboardData.getData('text');
    //var va = 'roma';
    $.get("./index.php?/welcome/ajax_squadra/?",{squadra: pastedData}, function(result){
    //mk console.log(" coomento >" + result  );
    // converte da jason a ogetto jquery
    
    $("#TableRisutatiTeam").html(result);
    // updateListing(data[x]);
    } );
    
    
    
    
    //    $("span").html(result);
    
    $( "#HistoryTeam" ).dialog( "open" );
    
    } );
    // tasto f1
    
    });
    </script>
  </html>