<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
    }

    /* Sección izquierda: Logo e identidad */
    .brand-section {
      flex: 0 0 40%;
      background: linear-gradient(135deg, #1a3a6c, #0d2b55);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 2rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
/*
    .brand-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none" stroke="%231e56a0" stroke-width="0.5" opacity="0.1"/></svg>');
      background-size: 30px 30px;
    }

    .logo {
      width: 120px;
      height: 120px;
      background: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      position: relative;
      overflow: hidden;
    }
*/
    .logo::after {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, #0d2b55, #1a3a6c);
      clip-path: polygon(0% 0%, 100% 0%, 100% 100%);
      opacity: 0.8;
    }

    .logo span {
      font-size: 2.5rem;
      font-weight: bold;
      color: white;
      position: relative;
      z-index: 2;
    }

    .brand-section h1 {
      font-size: 2.2rem;
      margin-bottom: 1rem;
      text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .brand-section p {
      font-size: 1.1rem;
      max-width: 80%;
      line-height: 1.6;
      opacity: 0.9;
    }

    /* Sección derecha: Formulario */
    .login-section {
      flex: 0 0 60%;
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem;
    }

    .login-container {
      background-color: white;
      padding: 2.5rem;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
      width: 100%;
      max-width: 420px;
      text-align: center;
    }

    .login-container h2 {
      color: #d9534f;
      margin-bottom: 1.2rem;
      font-size: 1.8rem;
    }

    .message {
      background-color: #fff3cd;
      color: #856404;
      padding: 1.2rem;
      border: 1px solid #ffeaa7;
      border-radius: 8px;
      margin-bottom: 1.8rem;
      font-size: 1rem;
      line-height: 1.5;
      text-align: left;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 14px;
      margin: 10px 0;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s;
    }

    .login-container input:focus {
      outline: none;
      border-color: #0d2b55;
      box-shadow: 0 0 0 3px rgba(13, 43, 85, 0.15);
    }

    .login-container button {
      width: 100%;
      padding: 14px;
      background: linear-gradient(to right, #0d2b55, #1a3a6c);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1.1rem;
      font-weight: 600;
      margin-top: 10px;
      transition: all 0.3s;
      box-shadow: 0 4px 10px rgba(13, 43, 85, 0.25);
    }

    .login-container button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(13, 43, 85, 0.35);
      background: linear-gradient(to right, #1a3a6c, #2a4a8c);
    }

    /* Responsive */
    @media (max-width: 992px) {
      .brand-section, .login-section {
        flex: 1;
        width: 100%;
      }
      
      .brand-section {
        padding: 1.5rem;
      }
    }

    @media (max-width: 768px) {
      .login-container {
        padding: 1.8rem;
      }
      
      .logo {
        width: 100px;
        height: 100px;
      }
    }
  </style>
</head>
<body>
	<div class="brand-section">
		<div class="logo">
			<img src="<?php echo base_url();?>assets/default/css/templete_01.png" alt="ProteoERP" style="width: 100%; height: 100%;">
		</div>
		<h1>ProteoERP</h1>
		<p>Protegemos tus datos con tecnología de vanguardia y un compromiso inquebrantable con la seguridad.</p>
	</div>
  
	<div class="login-section">
		<div class="login-container">
			<h2>Sesión Expirada</h2>
			<div class="message">
        Por seguridad, tu sesión ha finalizado debido a inactividad o por haber transcurrido el tiempo máximo permitido. 
        Por favor, inicia sesión nuevamente para continuar.
			</div>
<?php echo $cuerpo; ?>
		</div>
	</div>
</body>
</html>


