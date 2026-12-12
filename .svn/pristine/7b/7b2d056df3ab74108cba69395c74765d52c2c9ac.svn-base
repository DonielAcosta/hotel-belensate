<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/w3.css">
    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/w3.js"></script>
    <script>var baseUrl= "<?php echo base_url();?>";</script>
    <script src="assets/js/functions_user.js"></script>
    <script src="assets/js/sweetalert.min.js"> </script>
<style>
  
  @media (max-width:1980px){ 

  #overflow1 {
    width: 90%;
    height: 500px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 500px;
      height: 500px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
       margin-top: 5%;
  
      }

}

@media (max-width:1180px){ 

  #overflow1 {
    width: 90%;
    height: 400px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 500px;
      height: 400px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

}

@media (max-width:600px){ 

 #overflow1 {
    width: 90%;
    height: 300px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    margin-top: 5%;
    }
  
#overflow2 {
      width: 380px;
      height: 300px;
      overflow-x: auto; 
      overflow-y: auto;
      font-size: 10px;
      margin-left: 5%;
      margin-top: 5%;
  
      }

}

   
      
</style>
<script>
$(document).ready(function(){ 
	
	noti_cmbioclave(); 

});</script>
</head>
<body>

<div class="w3-responsive w3-row w3-center">
<?php 
if (isset($compras)) {
$enero=$compras['enero'];
$febrero=$compras['febrero'];
$marzo=$compras['marzo'];
$abril=$compras['abril'];
$mayo=$compras['mayo'];
$junio=$compras['junio'];
$julio=$compras['julio'];
$agosto=$compras['agosto'];
$septiembre=$compras['septiembre'];
$octubre=$compras['octubre'];
$noviembre=$compras['noviembre'];
$diciembre=$compras['diciembre'];
}

?>

<div id="overflow1" class="w3-col s6 w3-center w3-responsive">
<script>
        google.charts.load('current', {
        'packages': ['corechart']
      });
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['MES', 'Total Compras'],
          ['ENERO', <?php echo $enero; ?>],
          ['FEBRERO', <?php echo $febrero; ?>],
          ['MARZO', <?php echo $marzo; ?>],
          ['ABRIL', <?php echo $abril; ?>],
          ['MAYO', <?php echo $mayo; ?>],
          ['JUNIO', <?php echo $junio; ?>],
          ['JULIO', <?php echo $julio; ?>],
          ['AGOSTO', <?php echo $agosto; ?>],
          ['SEPTIEMBRE', <?php echo $septiembre; ?>],
          ['OCTUBRE', <?php echo $octubre; ?>],
          ['NOVIEMBRE', <?php echo $noviembre; ?>],
          ['DICIEMBRE', <?php echo $diciembre; ?>]

        ]);

        var options = {
          title: 'Estadistica Compras',
          hAxis: {
            title: '',
            titleTextStyle: {
              color: '#333'
            }
          },
        };

        var chart = new google.visualization.AreaChart(document.getElementById('overflow1'));
        chart.draw(data, options);
      }
</script>
</div><!--overflow1 --> 


<div id="info" class="w3-modal">
		<div class="w3-modal-content w3-card-4" style="width: 500px;">
			<header class="w3-container w3-barras w3-padding-large"> 
				<span onclick="document.getElementById('info').style.display='none';" class="w3-button w3-display-topright">&times;</span>
				<h3>¡Notificación!</h3>
			</header>
			<div class="w3-container w3-center" id="reporte"></div>
		</div>
	</div>

</body>
</html>