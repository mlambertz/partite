<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Commenti-Edit</title>

	
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

<link rel="stylesheet" type="text/css" href="css.css">

<style type="text/css">

			p.footer {
				text-align: right;
				font-size: 11px;
				border-top: 1px solid #D0D0D0;
				line-height: 32px;
				padding: 0 10px 0 10px;
				margin: 20px 0 0 0;
			}

			#container {
				margin: 10px;
				border: 1px solid #D0D0D0;
				box-shadow: 0 0 8px #D0D0D0;
			}
	</style>
</head>
<body>
	<h1>Vecchia versione </h1>

	<div id="container">
	
	<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
	  	<span class="navbar-brand" href="./index.php?/welcome">Scommesse  </span >
    </div>
    <ul class="nav navbar-nav">
      <li ><a href="./index.php?/Squadre">Squadre  </a></li>
      <li class="active" ><a href="./index.php?/Commenti ">Commenti</a></li>
        <li><a href="./index.php?/Analisi">Analisi</a></li>
        				<li><a href="./index.php?/Scommesse">Scommesse</a></li>

      <li  ><a href="./index.php?/welcome/formPdf">Inser.to Pdf</a></li>
    </ul>
    <form class="navbar-form navbar-left" action="./welcome/squadra" type="post" >
      <div class="form-group">
        <input type="text" class="form-control" placeholder="Search">
      </div>
      <button type="submit" class="btn btn-default">Cerca</button>
    </form>
  </div>
</nav>
		<ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">Home</a></li>
  <li class="breadcrumb-item active">Commenti</li>
</ol>
	



			<div id="body">
			
				<h1>Inserimento dati dal Pdf </h1>
		<h2>i dati vengono copiati e incollati direttamente
			dal pdf  </h2>

		<code>



<form  method='POST' action='./index.php?/commenti/update/' > 

	
Squadra	<input type="text"  name="squadra" value="<?php  echo $squadra;  ?>">
	<input type="text"  name="data" value="<?php  echo $data;  ?>">



<input type="hidden"  name="idcommenti" value="<?php  echo $idcommenti ;  ?>">
			Descrizione breve: <input type="text" name="testi" value="<?php  echo $testi;  ?>">
			<br>

						Descrizione breve: <select  name="advise">
							
						<option value="Domanda">Domanda</option>
						<option value="Consigli">Consigli</option>
						<option value="Provare">Provare</option>
						<option value="Notizia">Notizia</option>

						</select><br>


			Commento: <TEXTAREA NAME='commento' ROWS='20' COLS='100' WRAP='OFF'>  <?php  echo $commento;  ?>
			  </TEXTAREA><br>
			  						Squadra  breve: <select name="commenti_link_squadra"><option value="127">AIK</option>
			  <option value="65">Alaves</option>
			  <option value="128">Ascoli</option>
			  <option value="79">Atalanta</option>
			  <option value="86">Atletico Madrid</option>
			  <option value="57">Barcellona</option>
			  <option value="108">Bayer Leverkusen</option>
			  <option value="104">Bayern Monaco</option>
			  <option value="21">Benevento</option>
			  <option value="90">Benfica</option>
			  <option value="125">Bologna</option>
			  <option value="139">Bordeau</option>
			  <option value="44">Bournemouth</option>
			  <option value="55">Brondby </option>
			  <option value="83">Cagliari</option>
			  <option value="46">Carpi</option>
			  <option value="66">Celta Vigo</option>
			  <option value="141">Chelsea</option>
			  <option value="6">Chievo Verona</option>
			  <option value="33">Colonia</option>
			  <option value="70">Crotone</option>
			  <option value="92">CSKA Mosca</option>
			  <option value="26">Digione</option>
			  <option value="31">Dortmund</option>
			  <option value="101">Eibar</option>
			  <option value="152">Elche</option>
			  <option value="13">FAC Wien</option>
			  <option value="138">Falkeberg</option>
			  <option value="81">Fiorentina</option>
			  <option value="36">Foggia</option>
			  <option value="144">Hacken</option>
			  <option value="38">Hannover</option>
			  <option value="71">Hellas Verona</option>
			  <option value="54">Hobro</option>
			  <option value="32">Hoffenheim</option>
			  <option value="102">Inter</option>
			  <option value="56">Juventus</option>
			  <option value="24">Kapfenberg</option>
			  <option value="157">Kawasaki</option>
			  <option value="37">Kristiansund</option>
			  <option value="135">Lask</option>
			  <option value="124">Lazio</option>
			  <option value="29">Lione</option>
			  <option value="156">Liverpool</option>
			  <option value="64">Malaga</option>
			  <option value="143">Malmo FF</option>
			  <option value="51">Manchester city</option>
			  <option value="52">Manchester united</option>
			  <option value="11">Mattesburg</option>
			  <option value="25">Metz</option>
			  <option value="75">Milan</option>
			  <option value="140">Mjallby</option>
			  <option value="69">Monaco</option>
			  <option value="150">Monchengladbach </option>
			  <option value="153">Napoli </option>
			  <option value="78">Neustadt</option>
			  <option value="53">Nordsjaelland</option>
			  <option value="134">Norrkoping</option>
			  <option value="103">Olympique Marsiglia </option>
			  <option value="76">Paris Saint Germain</option>
			  <option value="148">Parma</option>
			  <option value="47">Perugia</option>
			  <option value="35">Pro vercelli</option>
			  <option value="40">Randers</option>
			  <option value="106">RB Lipsia</option>
			  <option value="137">Real Madrid</option>
			  <option value="142">Rennes</option>
			  <option value="2">Roma</option>
			  <option value="49">Roseborg</option>
			  <option value="126">Salburg</option>
			  <option value="80">Sampdoria</option>
			  <option value="48">Sarpsborg</option>
			  <option value="133">Sassuolo</option>
			  <option value="147">Sirius</option>
			  <option value="67">Siviglia</option>
			  <option value="1">Spal</option>
			  <option value="158">Spezia</option>
			  <option value="27">Strasburgo</option>
			  <option value="59">Sturm Graz </option>
			  <option value="82">Torino</option>
			  <option value="149">Tottenham</option>
			  <option value="84">Udinese</option>
			  <option value="107">Werder Brema</option>
			  <option value="45">West ham</option>



			  						</select>

			<input type='reset' value='Reset'>  <input type='submit' value='Aggiorna'></input> 


		</form>	

		</code>

				<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
	</div>

</body>
		</html>