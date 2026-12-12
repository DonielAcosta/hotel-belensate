<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=<?php echo $this->config->item('charset'); ?>" />
<title>Reporte::ProteoERP</title>
<?php 
    $reporte_id = uniqid('reporte_');
    echo style('reportes.css');
?>
<?php echo $head; ?>
<script type="text/javascript" language="javascript">
	function prueba(){
		var opt = {
			// Handle successful response
			onSuccess: function(t) {
			    alert(t.responseText);
			},
			// Handle 404
			on404: function(t) {
			    alert('Error 404: no se encontro la ubicacion "' + t.statusText + '".');
			},
			// Handle other errors
			onFailure: function(t) {
			    alert('Error ' + t.status + ' -- ' + t.statusText);
			}
		}
		new Ajax.Request('<?php echo site_url('reportes/consulstatus') ?>', opt);
	}
	var downloadTimer;
	var attempts = 30;
	var downloadToken = '<?php echo $reporte_id; ?>'
	document.addEventListener("DOMContentLoaded", function(event) {
		downloadTokenObj = document.getElementById( "downloadToken" );
		document.querySelector('form').append(downloadTokenObj);
    });
	function is_loaded(){
		try {
			window.parent.carga();
		}catch(error){
			//attempts = 30;
			//console.error(error);
			document.getElementById("home").className="blurme"
			document.getElementById("LoadingDiv").style.display = "flex";
			document.getElementsByName("btn_submit").disable=true;
			downloadTimer = window.setInterval( function() {

				var token = getCookie('downloadToken');
				console.log(`${token} | ${downloadToken} = ${token == downloadToken}`)
				if( (token == downloadToken) || (attempts == 0) ) {
					window.clearInterval( downloadTimer );
					expireCookie( "downloadToken" );
					attempts = 30;
					document.getElementById("LoadingDiv").style.display = "none";
					document.getElementById("home").className=""
					document.getElementsByName("btn_submit").disable=false;
					downloadToken = `reporte_${(Math.random() + 1).toString(36).substring(2)}`;
					document.getElementById( "downloadToken" ).value=downloadToken;
				}

				attempts--;
			}, 1000 );
		}
	}
	function getCookie( name ) {
		var parts = document.cookie.split(name + "=");
		if (parts.length == 2) return parts.pop().split(";").shift();
	}
	function expireCookie( cName ) {
    	document.cookie = encodeURIComponent(cName) + "=deleted; expires=" + new Date( 0 ).toUTCString();
	}

</script>
</head>
<style>
.blurme{
	-webkit-filter:blur(5px);
		-moz-filter:blur(5px);
		-o-filter:blur(5px);
		-ms-filter:blur(5px);
	filter:blur(5px);
	background-color: #ccc;
}
.LoadingDiv {
	display: flex;
	width: 100%;
	height: 100%;
	justify-content: center;
	top: 50%;
	position: fixed;
	z-index: 20;
	margin: 15px 0px 15px 0px;
	flex-direction: row;
}
.Loadingbg{
	background-color: white;
	height: 150px;
	border-radius: 10px 10px 10px 10px;
	box-shadow: 5px 5px 10px #000000a3;
}

</style>
<div class="LoadingDiv" style="display:none" id="LoadingDiv">
	<div style="height:200px;width:400px;" class="Loadingbg">
		<table style="width:90%;">
		<tr>
		    <td colspan="2"><h1 style="font-size:20px;text-align:center;color:##153955;">Sistema ProteoERP</h1></td>
		</tr>
		<tr>
		<td><img src="<?php echo site_url('images/doggydig.gif'); ?>" width="131px" height="79px" style="right: -20%;position: relative;"></td>
		<td>
		<p>Por favor espere, <br>Proteo está generando el reporte para Ud.</p>
		</td></tr>
		</table>
	</div>
</div>
<body style='background-color:white'>
	<div id='home'>
		<p><?php echo $titulo; ?></p>
		<div class="alert"><?php if(isset($error)) echo $error; ?></div>
		<input type="text" id="downloadToken" name="downloadToken" style="display:none;" value="<?php echo $reporte_id; ?>"></input>
		<p><?php echo $filtro; ?></p>
		<p><br><?php if(isset($regresar)) echo $regresar; ?></p>
	</div>
<?php 
if(isset($salida)){ ?>
	<frame width='100%' height="500"><?php echo $salida; ?></frame>
	<?php 
}
/*
* TODO: Validar Reportes a Exel
* TODO: Validar Reportes con mensajes popup
* TODO: Validar Reportes PDF
*/
?>
<script type="text/javascript">
	/*
	document.addEventListener("DOMContentLoaded", function(event) {
		var btn =document.getElementsByName("btn_submit")[0];
		if(btn == undefined){
			btn =document.getElementsByName("btnsubmit")[0];
		}
		btn.addEventListener("click", function(e) {
			setCursor( "wait", "wait" );
			var downloadToken = new Date().getTime();
			document.getElementById( "downloadToken" ).value = downloadToken;

			downloadTimer = window.setInterval( function() {
				var token = getCookie( "downloadToken" );

				if( (token == downloadToken) || (attempts == 0) ) {
					setCursor( "auto", "pointer" );
					window.clearInterval( downloadTimer );
					expireCookie( "downloadToken" );
					attempts = 30;
					document.getElementById("LoadingDiv").style.display = "none";
                	document.getElementById("home").className=""
					document.getElementsByName("btn_submit").disable=false;
				}

			attempts--;
			}, 1000 );

			document.getElementById("home").className="blurme"
			document.getElementById("LoadingDiv").style.display = "flex";
			document.getElementsByName("btn_submit").disable=true;
			
			setTimeout(function() {
                document.getElementById("LoadingDiv").style.display = "none";
                document.getElementById("home").className=""
            }, 5000);
		});
	});
	*/
</script>

</body>
</html>
