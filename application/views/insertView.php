<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Scommesse con  CodeIgniter</title>
	
	
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

<link rel="stylesheet" type="text/css" href="css.css">
	<script>
		$(document).ready(function(){
			$("#btn1").click(function(){
				$("#test1").text("Hello world!");



			});
			$("#btn2").click(function(){
				$("#test2").html("<b>Hello world!</b>");
			});
			$("#btn3").click(function(){
				$("#test3").val("Dolly Duck");
			});
		});
	</script>

<style type="text/css">

	::selection { background-color: #E13300; color: white; }
	::-moz-selection { background-color: #E13300; color: white; }

	body {
			background-color: #fff;
			margin: 40px;
			font-family: 'Alef', sans-serif;

				font-size: 15px;
			color: #4F5155;
		
		}


	a {
		color: #003399;
		background-color: transparent;
		font-weight: normal;
	}

		

	
		h3 {

			font-size: 19px;
			border: 1px;
			font-weight: bolder;
			font-style: oblique;
		}
		code {
			font-family: Consolas, Monaco, Courier New, Courier, monospace;
			font-size: 12px;
			background-color: #f9f9f9;
			border: 1px solid #D0D0D0;
			color: #002166;
			display: block;
			margin: 14px 0 14px 0;
			padding: 12px 10px 12px 10px;
		}

	#body {
		margin: 0 15px 0 15px;
	}

		.white {
		font-family: "Titillium Web", Helvetica, Arial, sans-serif;
			font-size: 15px;

			background-color: white ;
		}

		.TotaleVincita {
			color: red ;
			font-size: 15px ;

		}

		.lightgrey {
			
			 font-family: "Titillium Web", Helvetica, Arial, sans-serif;
				font-size: 15px;


			background-color: lightgrey;
		}
		.evidenzia{

				background: #d2d1d1;
		font-family: comic;
		color: black;
		width: auto ;
		border: red;
		border: ;
		padding: 14px;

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
			  font-family: "Titillium Web", Helvetica, Arial, sans-serif;
  				font-size: 1.125em;
  				line-height: 1.428571429;
  			color: #333333;
			margin: 10px;
			border: 1px solid #D0D0D0;
			box-shadow: 0 0 8px #D0D0D0;
		}

		.calendar {
	float: right;
	/* z-index: 10; */
	background-color: white;
	border: 2px solid #D0D0D0;
	margin-top: -12%;
	position: absolute;
	right: 10%;
}

</style>
</head>
<body>					<h1>Vecchia versione </h1>


	<div id="container">
	

		<ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">Home</a></li>
  <li class="breadcrumb-item active">Commenti</li>
</ol>
			<div id="body">
			
				<h1>Inserimento dati dal Pdf </h1>
		<h2>i dati vengono copiati e incollati direttamente
			dal pdf  </h2>

		<code>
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
			<p><i class="fa fa-home fa-fw" aria-hidden="true"></i>Menu principale</p>
			<p>Menu principale</p>
			<p><i class="fa fa-book fa-fw" aria-hidden="true"></i>&nbsp; <a href="./index.php?/Commenti">Commenti</a>Miei commenti</p>

				<p> <a href="./index.php">Index</a> Miei analisi </p>
			<p><i class="fa fa-book fa-fw" aria-hidden="true"></i>&nbsp;<a href="./index.php?/Analisi">Analisi</a> Analisi Dati quello che i dati scrivono invece quello che  è successo
			realmente. Vedere quanto sbagliano i pronostici, se sbagliano</p>

			<p> <a href="./index.php?/Commenti">Commenti</a> Miei commenti </p>
		<p> <a href="./index.php?/analisi">Commenti</a> Miei analisi </p>
			<p><i class="fa fa-book fa-fw" aria-hidden="true"></i>&nbsp; <a href="./index.php?/Squadre">Squadre   /Forti</a> Squadre sempre deboli che non vinogno mai o con difficolta con psicologia giu</p>

			<p><i class="fa fa-floppy-o" aria-hidden="true"></i>&nbsp; <a href="./index.php?/welcome/saveDatabase">Salva il database</a> </p>
	

			<p> <a href="./index.php?/commenti/new">Nuovo Commenti</a>  </p>

<p> <a href="./index.php?/welcome/formPdf">Inserimento dati da Pdf</a>  </p>

			<p> <a href="http://www.diretta.it" target="Diretta">Sito Diretta it </a>
			<p> <a href="https://www.stanleybet.it/sport.jsp" target="Stanleybet">Sito StanleyBet it </a>

<br> 


<form  method='post' action='dbInsert.php' name='text-wiz'> 

	 <TEXTAREA NAME='sql_param' ROWS='20' COLS='100' WRAP='OFF'> $sq </TEXTAREA><br/>
	<input type='reset' >  <input type='submit' value=inserisci></input> "

	</form>



	


	<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
</div>

</body>
</html>