

$( "#GraficoChartjs" ).dialog({
	autoOpen: false,
	width: 900,
	height: 500,
	modal: false ,
	show: {
		effect: "blind",
		duration: 500
	},
	hide: {
		effect: "explode",
		duration: 500
	}
});




// esempio <GraficButton>grafico</GraficButton>

$("GraficButton").click(function(){	
		$("GraficoChartjs").attr("hidden","false");
		$("#GraficoChartjs" ).dialog( "open" ); 


	})




$("#UltimiScontri").on("dblclick",function(){	


var va = $(this).val();
		var sq = va.split("-");
		var sqa = sq[0].trim() ;
		var sqb = sq[1].trim() ;
		

		var sqa = sqa.replace(/\//g, "-"); 

		var sqb = sqb.replace(/\//g, "-"); 

		DatiSquadra(sqa);
		DatiSquadra(sqb);


});



var randomScalingFactor = function() {

	var rda  = Math.round(Math.random() * 15); 			
	return rda ;
};

var color = Chart.helpers.color;
var cfgChart = {
	type: 'radar',
	data: {
		labels: [['Partite', 'Vinte'],['Partite', 'Perse'],  ['Partite', 'Pareggi'], 'Media Gol','GolGol','Over25','GolFatti', 'GolSubiti'  ],
		datasets: [{
			label: 'Atalanta',
			backgroundColor: color(window.chartColors.red).alpha(0.2).rgbString(),
			borderColor: window.chartColors.red,
			pointBackgroundColor: window.chartColors.red,
			data: [1,1,1,1,1,1,1,1 ]
		}, {
			label: 'Juventus',
			backgroundColor: color(window.chartColors.blue).alpha(0.2).rgbString(),
			borderColor: window.chartColors.blue,
			pointBackgroundColor: window.chartColors.blue,
			data: [1,1,1,1,1,1,1,1 ]
		}]
	},
	options: {
		legend: {
			position: 'top',
		},
		title: {
			display: true,
			text: 'Chart.js Radar Chart'
		},
		scale: {
			beginAtZero: true
		}
	}
};

window.onload = function() {
	window.myRadar = new Chart(document.getElementById('canvas'), cfgChart);
};

	/*
		document.getElementById('randomizeData').addEventListener('click', function() {
			cfgChart.data.datasets.forEach(function(dataset) {
				dataset.data = dataset.data.map(function() {
					return randomScalingFactor();
				});
			});

			window.myRadar.update();
		});

		*/
		var colorNames = Object.keys(window.chartColors);
		document.getElementById('addDataset').addEventListener('click', function() {

			var colorName = colorNames[cfgChart.data.datasets.length % colorNames.length];

			console.info(colorName);
			var newColor = window.chartColors[colorName];

			var newDataset = {
				label: 'Squadra  ' + cfgChart.data.datasets.length,
				borderColor: newColor,
				backgroundColor: color(newColor).alpha(0.2).rgbString(),
				pointBackgroundColor: newColor,
				data: []
			};

			for (var index = 0; index < cfgChart.data.labels.length; ++index) {
				newDataset.data.push(
					randomScalingFactor()
					);
			}

			cfgChart.data.datasets.push(newDataset);
			window.myRadar.update();
		});

		document.getElementById('addData').addEventListener('click', function() {
			if (cfgChart.data.datasets.length > 0) {
				cfgChart.data.labels.push('mk dataset #' + cfgChart.data.labels.length);

				cfgChart.data.datasets.forEach(function(dataset) {
					dataset.data.push(randomScalingFactor());
				});

				window.myRadar.update();
			}
		});

		document.getElementById('removeDataset').addEventListener('click', function() {
			cfgChart.data.datasets.splice(0, 1);
			window.myRadar.update();
		});

		document.getElementById('removeData').addEventListener('click', function() {
			cfgChart.data.labels.pop(); // remove the label first

			cfgChart.data.datasets.forEach(function(dataset) {
				dataset.data.pop();
			});

			window.myRadar.update();
		});




		document.getElementById('htmlSqA').addEventListener('dblclick',function(){
			var sq =	document.getElementById('htmlSqA').value;	
			DatiSquadra(sq );		

		});

		document.getElementById('htmlSqB').addEventListener('dblclick',function() {
			var sq =document.getElementById('htmlSqB').value;	
			DatiSquadra(sq );		

		});
		document.getElementById('htmlSqC').addEventListener('dblclick',function(){
			var sq =			document.getElementById('htmlSqC').value;	
			DatiSquadra(sq );	

		});


		document.getElementById('htmlSqD').addEventListener('dblclick',function(){
			var sq =			document.getElementById('htmlSqD').value;	
			DatiSquadra(sq );	

		});

		var DatiSquadra = function(squadra){	
			var ajaxtxt = "./index.php?/powersquadra/getAjaxPower/" + squadra+"/";

			console.info("sq"+ squadra );

			var dati ="NomeSquadra="+squadra ;
//invio
$.ajax({
	type: "POST",
	url: ajaxtxt ,
	data: dati,
	dataType: "html",
	success: function(msg)
	{

		console.info(msg);

		var mk= msg.split(",");

		var colorName = colorNames[cfgChart.data.datasets.length % colorNames.length];
		console.info(colorName);
		var newColor = window.chartColors[colorName];
		var newDataset = {
			label: 'Sq: ' + squadra ,
			borderColor: newColor,
			backgroundColor: color(newColor).alpha(0.2).rgbString(),
			pointBackgroundColor: newColor,
			data: []
		};




		// cancelo

window.myRadar.update();

		for (var index = 0; index < mk.length; ++index) {
			newDataset.data.push(mk[index]);
		};



		newDataset.data.push();			
		cfgChart.data.datasets.push(newDataset);
		window.myRadar.update();





	},
	error: function()
	{
		alert("Chiamata fallita, si prega di riprovare...");
		
	}

});//ajax










};