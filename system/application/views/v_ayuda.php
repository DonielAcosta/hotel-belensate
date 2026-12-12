<!DOCTYPE html>
<html>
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
    <script>
$(document).ready(function(){ 
	
	noti_cmbioclave(); 

});</script>
</head>
<style>
body {
  align-content: center;
  
}

* {
  box-sizing: border-box;
}

img {
  vertical-align: middle;
}

#overflow1 {
    width: 200px;
    height: 150px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    }

 #overflow2 {
    width: 800px;
    height: 1000px;
    overflow-x: auto; 
    overflow-y: auto;
    font-size: 10px;
    margin-left: 5%;
    }

/* Hide the images by default */
.imgpedidos {
  display: none;
}

.imgpagos {
  display: none;
}

.imgconsultas {
  display: none;
}

.imgcuentas {
  display: none;
}

/* Add a pointer when hovering over the thumbnail images */
.cursor {
  cursor: pointer;
}

.container {
  position: relative;
}

/* Next & previous buttons */
.prev,
.next {
  cursor: pointer;
  position: absolute;
  top: 40%;
  width: auto;
  padding: 16px;
  margin-top: -50px;
  color: red;
  font-weight: bold;
  font-size: 20px;
  border-radius: 0 3px 3px 0;
  user-select: none;
  -webkit-user-select: none;
}

/* Position the "next button" to the right */
.next {
  right: 0;
  border-radius: 3px 0 0 3px;
}

/* On hover, add a black background color with a little bit see-through */
.prev:hover,
.next:hover {
  background-color: rgba(0, 0, 0, 0.8);
}

/* Container for image text */
.caption-container {
  text-align: center;
  background-color: #222;
  padding: 2px 16px;
  color: white;
}

.row:after {
  content: "";
  display: table;
  clear: both;
}

/* Six columns side by side */
.column {
  float: left;
  width: 16.66%;
}

/* Add a transparency effect for thumnbail images */
.demo {
  opacity: 0.6;
}

.demo2 {
  opacity: 0.6;
}

.demo3 {
  opacity: 0.6;
}

.demo4 {
  opacity: 0.6;
}

.active,
.demo:hover {
  opacity: 1;
}

.demo2:hover {
  opacity: 1;
}

.demo3:hover {
  opacity: 1;
}

.demo4:hover {
  opacity: 1;
}

</style>
<body>

<div class="w3-row">
  <div id="overflow1" class="w3-col s6 w3-center">
  <table class="w3-table-all w3-hoverable w3-centered">
  <tr class="w3-barras">
    <th>Manual</th>
    <th>Link</th>
  </tr>
  <tr>
    <td>Guia Pedido</td>
    <td><a href="#ayudapedidos">Clic aquí.</a></td>
  </tr>
  <tr>
    <td>Guia Pago</td>
    <td><a href="#ayudapagos">Clic aquí.</a></td>
  </tr>
  <tr>
    <td>Guia Consulta</td>
    <td><a href="#ayudaconsultas">Clic aquí.</a></td>
  </tr>
  <tr>
    <td>Guia Cuenta</td>
    <td><a href="#ayudacuentas">Clic aquí.</a></td>
  </tr>
</table>
</div>


<div id="overflow2" class="w3-col s6">
  
  
<div id="ayudapedidos" class="container">

    <div class="imgpedidos">
        <img class="w3-images" src="images/ayuda/pedido1.jpg" style="width:95%">
    </div>

    <div class="imgpedidos">
    <img src="images/ayuda/pedido2.jpg" style="width:95%">
    </div>

  <div class="imgpedidos">
    <img src="images/ayuda/pedido3.jpg" style="width:95%">
  </div>
    
  <div class="imgpedidos">
    <img src="images/ayuda/pedido4.jpg" style="width:95%">
  </div>

  <div class="imgpedidos">
    <img src="images/ayuda/pedido5.jpg" style="width:95%">
  </div>

   <a class="prev" onclick="plusSlides(-1)">❮</a>
  <a class="next" onclick="plusSlides(1)">❯</a>

  <div class="caption-container">
    <p id="caption"></p>
  </div>

  <div class="row">
    <div class="column">
      <img class="demo cursor" src="images/ayuda/pedido1.jpg" style="width:95%" onclick="currentSlide(1)" alt="Paso 1/5">
    </div>
    <div class="column">
      <img class="demo cursor" src="images/ayuda/pedido2.jpg" style="width:95%" onclick="currentSlide(2)" alt="Paso 2/5">
    </div>
    <div class="column">
      <img class="demo cursor" src="images/ayuda/pedido3.jpg" style="width:95%" onclick="currentSlide(3)" alt="Paso 3/5">
    </div>   
    <div class="column">
      <img class="demo cursor" src="images/ayuda/pedido4.jpg" style="width:95%" onclick="currentSlide(4)" alt="Paso 4/5">
    </div>
    <div class="column">
      <img class="demo cursor" src="images/ayuda/pedido5.jpg" style="width:95%" onclick="currentSlide(5)" alt="Paso 5/5">
    </div>
  </div>

  </div><br><br>

  <div id="ayudapagos" class="container">

    <div class="imgpagos">
        <img  src="images/ayuda/pago1.jpg" style="width:95%">
    </div>

    <div class="imgpagos">
    <img src="images/ayuda/pago2.jpg" style="width:95%">
    </div>

  <div class="imgpagos">
    <img src="images/ayuda/pago3.jpg" style="width:95%">
  </div>
    
  <div class="imgpagos">
    <img src="images/ayuda/pago4.jpg" style="width:95%">
  </div>

  <div class="imgpagos">
    <img src="images/ayuda/pago5.jpg" style="width:95%">
  </div>


   <a class="prev" onclick="plusSlides2(-1)">❮</a>
  <a class="next" onclick="plusSlides2(1)">❯</a>

  <div class="caption-container">
    <p id="caption2"></p>
  </div>

  <div class="row">
    <div class="column">
      <img class="demo2 cursor" src="images/ayuda/pago1.jpg" style="width:95%" onclick="currentSlide2(1)" alt="Paso 1/5">
    </div>
    <div class="column">
      <img class="demo2 cursor" src="images/ayuda/pago2.jpg" style="width:95%" onclick="currentSlide2(2)" alt="Paso 2/5">
    </div>
    <div class="column">
      <img class="demo2 cursor" src="images/ayuda/pago3.jpg" style="width:95%" onclick="currentSlide2(3)" alt="Paso 3/5">
    </div>   
    <div class="column">
      <img class="demo2 cursor" src="images/ayuda/pago4.jpg" style="width:95%" onclick="currentSlide2(4)" alt="Paso 4/5">
    </div>

     <div class="column">
      <img class="demo2 cursor" src="images/ayuda/pago5.jpg" style="width:95%" onclick="currentSlide2(5)" alt="Paso 5/5">
    </div>
    
  </div>

  </div><br><br>

  <div id="ayudaconsultas" class="container">

    <div class="imgconsultas">
        <img  src="images/ayuda/consulta1.jpg" style="width:95%">
    </div>

    <div class="imgconsultas">
    <img src="images/ayuda/consulta2.jpg" style="width:95%">
    </div>

  <div class="imgconsultas">
    <img src="images/ayuda/consulta3.jpg" style="width:95%">
  </div>


   <a class="prev" onclick="plusSlides3(-1)">❮</a>
  <a class="next" onclick="plusSlides3(1)">❯</a>

  <div class="caption-container">
    <p id="caption3"></p>
  </div>

  <div class="row">
    <div class="column">
      <img class="demo3 cursor" src="images/ayuda/consulta1.jpg" style="width:95%" onclick="currentSlide3(1)" alt="Paso 1/3">
    </div>
    <div class="column">
      <img class="demo3 cursor" src="images/ayuda/consulta2.jpg" style="width:95%" onclick="currentSlide3(2)" alt="Paso 2/3">
    </div>
    <div class="column">
      <img class="demo3 cursor" src="images/ayuda/consulta3.jpg" style="width:95%" onclick="currentSlide3(3)" alt="Paso 3/3">
    </div>   

    
  </div>

  </div><br><br>

  <div id="ayudacuentas" class="container">

    <div class="imgcuentas">
        <img  src="images/ayuda/cuenta1.jpg" style="width:95%">
    </div>

    <div class="imgcuentas">
    <img src="images/ayuda/cuenta2.jpg" style="width:95%">
    </div>

  <div class="imgcuentas">
    <img src="images/ayuda/cuenta3.jpg" style="width:95%">
  </div>


   <a class="prev" onclick="plusSlides4(-1)">❮</a>
  <a class="next" onclick="plusSlides4(1)">❯</a>

  <div class="caption-container">
    <p id="caption4"></p>
  </div>

  <div class="row">
    <div class="column">
      <img class="demo4 cursor" src="images/ayuda/cuenta1.jpg" style="width:95%" onclick="currentSlide4(1)" alt="Paso 1/3">
    </div>
    <div class="column">
      <img class="demo4 cursor" src="images/ayuda/cuenta2.jpg" style="width:95%" onclick="currentSlide4(2)" alt="Paso 2/3">
    </div>
    <div class="column">
      <img class="demo4 cursor" src="images/ayuda/cuenta3.jpg" style="width:95%" onclick="currentSlide4(3)" alt="Paso 3/3">
    </div>   

    
  </div>

  </div>


</div>

</div>



<script>
var slideIndex = 1;
showSlides(slideIndex);

function plusSlides(n) {
  showSlides(slideIndex += n);
}

function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("imgpedidos");
  var dots = document.getElementsByClassName("demo");
  var captionText = document.getElementById("caption");
  if (n > slides.length) {slideIndex = 1}
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " active";
  captionText.innerHTML = dots[slideIndex-1].alt;
}

var slideIndex2 = 1;
showSlides2(slideIndex2);

function plusSlides2(n) {
  showSlides2(slideIndex2 += n);
}

function currentSlide2(n) {
  showSlides2(slideIndex2 = n);
}

function showSlides2(n) {
  var i;
  var slides = document.getElementsByClassName("imgpagos");
  var dots = document.getElementsByClassName("demo2");
  var captionText = document.getElementById("caption2");
  if (n > slides.length) {slideIndex2 = 1}
  if (n < 1) {slideIndex2 = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex2-1].style.display = "block";
  dots[slideIndex2-1].className += " active";
  captionText.innerHTML = dots[slideIndex2-1].alt;
}

var slideIndex3 = 1;
showSlides3(slideIndex3);

function plusSlides3(n) {
  showSlides3(slideIndex3 += n);
}

function currentSlide3(n) {
  showSlides3(slideIndex3 = n);
}

function showSlides3(n) {
  var i;
  var slides = document.getElementsByClassName("imgconsultas");
  var dots = document.getElementsByClassName("demo3");
  var captionText = document.getElementById("caption3");
  if (n > slides.length) {slideIndex3 = 1}
  if (n < 1) {slideIndex3 = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex3-1].style.display = "block";
  dots[slideIndex3-1].className += " active";
  captionText.innerHTML = dots[slideIndex3-1].alt;
}

var slideIndex4 = 1;
showSlides4(slideIndex4);

function plusSlides4(n) {
  showSlides4(slideIndex4 += n);
}

function currentSlide4(n) {
  showSlides4(slideIndex4 = n);
}

function showSlides4(n) {
  var i;
  var slides = document.getElementsByClassName("imgcuentas");
  var dots = document.getElementsByClassName("demo4");
  var captionText = document.getElementById("caption4");
  if (n > slides.length) {slideIndex4 = 1}
  if (n < 1) {slideIndex4 = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex4-1].style.display = "block";
  dots[slideIndex4-1].className += " active";
  captionText.innerHTML = dots[slideIndex4-1].alt;
}


</script>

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
