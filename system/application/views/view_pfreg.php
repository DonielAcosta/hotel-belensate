<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fivegalo - Registro</title>
  <style>
    :root {
      --bg-white: #ffffff;
      --text-dark: #4b4e54;
      --text-muted: #8e9299;
      --text-light: #b0b4ba;
      --border-input: #dfe3e8;
      --brand-orange: #f58220;
      --brand-red: #e62117;
      --brand-crimson: #d91e2a;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html,
    body {
      width: 100%;
      min-height: 100vh;
      background-color: #ffffff;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      color: var(--text-dark);
    }

    body {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px 20px;
    }

    .register-container {
      width: 100%;
      max-width: 420px;
      padding: 36px 28px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      background-color: #ffffff;
      border: 2px solid #e62117;
      border-radius: 12px;
    }

    .welcome-label {
      font-size: 11.5px;
      font-weight: 600;
      letter-spacing: 1.6px;
      text-transform: uppercase;
      color: #55585e;
      margin-bottom: 8px;
    }

    .brand-logo {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      margin-bottom: 12px;
      text-decoration: none;
    }

    .brand-logo-text {
      font-size: 31px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: lowercase;
      background: linear-gradient(90deg, #f68b1f 0%, #ef4b23 52%, #e21f26 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .subtitle {
      font-size: 12.5px;
      line-height: 1.5;
      color: var(--text-muted);
      max-width: 290px;
      margin-bottom: 20px;
    }

    .register-form {
      width: 100%;
      max-width: 315px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .input-group {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon-left {
      position: absolute;
      left: 16px;
      width: 16px;
      height: 16px;
      color: var(--text-light);
      pointer-events: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .form-input {
      width: 100%;
      height: 41px;
      padding: 0 38px 0 42px;
      border: 1px solid var(--border-input);
      border-radius: 999px;
      font-size: 13px;
      color: var(--text-dark);
      background: #ffffff;
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-input::placeholder {
      color: var(--text-light);
    }

    .form-input:focus {
      border-color: #f05a28;
      box-shadow: 0 0 0 3px rgba(240, 90, 40, 0.12);
    }

    .form-input:invalid:not(:placeholder-shown) {
      border-color: #e21f26;
    }

    .help-btn {
      position: absolute;
      right: 12px;
      width: 20px;
      height: 20px;
      border: none;
      background: transparent;
      color: #c2c6cc;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: color 0.2s ease;
    }

    .help-btn:hover {
      color: var(--brand-red);
    }

    .field-hint {
      font-size: 11px;
      color: var(--text-muted);
      text-align: left;
      padding-left: 14px;
      margin-top: -6px;
    }

    .btn-submit {
      margin-top: 4px;
      width: 100%;
      height: 43px;
      border: none;
      border-radius: 999px;
      background: linear-gradient(90deg, #f25c19 0%, #e5241b 55%, #d61b22 100%);
      color: #ffffff;
      font-size: 12.5px;
      font-weight: 600;
      letter-spacing: 1.3px;
      text-transform: uppercase;
      cursor: pointer;
      box-shadow: 0 8px 18px rgba(226, 33, 27, 0.28);
      transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .btn-submit:hover {
      filter: brightness(1.04);
      box-shadow: 0 10px 22px rgba(226, 33, 27, 0.35);
    }

    .btn-submit:active {
      transform: translateY(1px);
    }

    .login-link-text {
      margin-top: 12px;
      font-size: 11.5px;
      color: var(--text-muted);
    }

    .login-link-text a {
      color: #e32619;
      font-weight: 600;
      text-decoration: none;
    }

    .login-link-text a:hover {
      text-decoration: underline;
    }

    .divider {
      width: 100%;
      max-width: 315px;
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 14px 0 11px;
      color: #9aa0a8;
      font-size: 11.5px;
    }

    .divider::before,
    .divider::after {
      content: "";
      flex: 1;
      height: 1px;
      background: #eceef1;
    }

    .social-label {
      font-size: 11.5px;
      color: var(--text-muted);
      margin-bottom: 11px;
    }

    .social-list {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
    }

    .social-btn {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: #ffffff;
      border: 1px solid #eceef2;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: transform 0.15s ease, box-shadow 0.2s ease;
    }

    .social-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>
  <main class="register-container" aria-label="Crear cuenta">
    <p class="welcome-label">REGÍSTRATE EN</p>

    <a href="#" class="brand-logo" aria-label="Inicio Fivegalo">
      <svg width="42" height="22" viewBox="0 0 64 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
          <linearGradient id="infinityGradLeft" x1="2" y1="16" x2="62" y2="16" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#F7941D" />
            <stop offset="55%" stop-color="#EE3B24" />
            <stop offset="100%" stop-color="#DF1F26" />
          </linearGradient>
        </defs>
        <path
          d="M19.5 6C11.49 6 5 10.48 5 16C5 21.52 11.49 26 19.5 26C25.6 26 29.8 21.8 32 16C34.2 10.2 38.4 6 44.5 6C52.51 6 59 10.48 59 16C59 21.52 52.51 26 44.5 26C38.4 26 34.2 21.8 32 16"
          stroke="url(#infinityGradLeft)"
          stroke-width="4.2"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>
      <span class="brand-logo-text">fivegalo</span>
    </a>

    <p class="subtitle">
      Completa tus datos para crear tu cuenta y acceder al portal de pagos.
    </p>

    <form class="register-form" action="<?php echo site_url('portal/pfreg/registroNuevo'); ?>" method="POST">
      <div class="input-group">
        <span class="input-icon-left" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="5" width="18" height="14" rx="2.5" />
            <circle cx="8.5" cy="11.5" r="1.8" />
            <path d="M6.2 15.5c.6-1.1 1.4-1.6 2.3-1.6s1.7.5 2.3 1.6" stroke-linecap="round" />
            <path d="M13.5 10h4.5M13.5 13.5h4.5" stroke-linecap="round" />
          </svg>
        </span>
        <input
          type="text"
          class="form-input"
          id="cedula"
          name="cedula"
          placeholder="Cédula (Ej. V12369874)"
          aria-label="Cédula"
          pattern="^V[0-9]{7,9}$"
          maxlength="10"
          minlength="8"
          inputmode="text"
          autocomplete="off"
          title="Debe comenzar con V mayúscula seguida de 7 a 9 dígitos sin guiones (Ej. V12369874)"
          required
        />
        <button
          type="button"
          class="help-btn"
          title="Formato requerido: V seguido de números sin guiones (Ej. V12369874)"
          aria-label="Ayuda sobre el formato de cédula"
        >
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="12" r="9.5" />
            <path d="M9.75 9a2.25 2.25 0 0 1 4.35.8c0 1.45-2.1 2.05-2.1 3.45" stroke-linecap="round" />
            <circle cx="12" cy="16.6" r="0.8" fill="currentColor" stroke="none" />
          </svg>
        </button>
      </div>
      <span class="field-hint">Formato sin guiones: Ej. V12369874</span>

      <div class="input-group">
        <span class="input-icon-left" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M20 21a8 8 0 0 0-16 0" stroke-linecap="round" />
            <circle cx="12" cy="8" r="4" />
          </svg>
        </span>
        <input
          type="text"
          class="form-input"
          id="nombre_apellido"
          name="nombre_apellido"
          placeholder="Nombre y Apellido"
          aria-label="Nombre y Apellido"
          required
        />
      </div>

      <div class="input-group">
        <span class="input-icon-left" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path
              d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24c1.12.37 2.33.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.27.2 2.48.57 3.6a1 1 0 0 1-.24 1l-2.2 2.2z"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
        </span>
        <input
          type="tel"
          class="form-input"
          id="telefono"
          name="telefono"
          placeholder="Teléfono (Ej. 04141234567)"
          aria-label="Teléfono"
          pattern="^[0-9]{10,11}$"
          maxlength="11"
          minlength="11"
          inputmode="numeric"
          autocomplete="tel"
          title="Ingresa solo números sin guiones ni espacios (Ej. 04141234567)"
          required
        />
      </div>

      <div class="input-group">
        <span class="input-icon-left" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="m3.5 7 8.5 6 8.5-6" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </span>
        <input
          type="email"
          class="form-input"
          id="email"
          name="email"
          placeholder="Correo electrónico"
          aria-label="Correo electrónico"
          required
        />
      </div>

      <div class="input-group">
        <span class="input-icon-left" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <rect x="4" y="11" width="16" height="10" rx="2" />
            <path d="M8 11V7a4 4 0 0 1 8 0v4" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </span>
        <input
          type="password"
          class="form-input"
          id="password"
          name="password"
          placeholder="Contraseña"
          aria-label="Contraseña"
          minlength="6"
          required
        />
      </div>

      <button type="submit" class="btn-submit">REGISTRARSE</button>
    </form>

    <p class="login-link-text">
      ¿Ya tienes una cuenta? <a href="<?php echo site_url('portal/fivegalo'); ?>">Inicia sesión</a>
    </p>
  </main>

  <script>
    (function () {
      const cedulaInput = document.getElementById('cedula');
      const telefonoInput = document.getElementById('telefono');
      const emailInput = document.getElementById('email');
      const nombreInput = document.getElementById('nombre_apellido');

      if (cedulaInput) {
        cedulaInput.addEventListener('beforeinput', function (event) {
          if (event.data && event.data.includes('-')) {
            event.preventDefault();
          }
        });

        cedulaInput.addEventListener('input', function () {
          let value = this.value.replace(/-/g, '').toUpperCase();

          if (value.length > 0) {
            const firstChar = value.charAt(0) === 'V' ? 'V' : '';
            const digits = value.slice(firstChar ? 1 : 0).replace(/[^0-9]/g, '');
            value = firstChar + digits;
          }

          if (this.value !== value) {
            this.value = value;
          }
        });
      }

      if (telefonoInput) {
        telefonoInput.addEventListener('beforeinput', function (event) {
          if (event.data && /[^0-9]/.test(event.data)) {
            event.preventDefault();
          }
        });

        telefonoInput.addEventListener('input', function () {
          const digitsOnly = this.value.replace(/[^0-9]/g, '');
          if (this.value !== digitsOnly) {
            this.value = digitsOnly;
          }
        });
      }

      if (emailInput) {
        emailInput.addEventListener('input', function () {
          const start = this.selectionStart;
          const end = this.selectionEnd;
          const upper = this.value.toUpperCase();

          if (this.value !== upper) {
            this.value = upper;
            this.setSelectionRange(start, end);
          }
        });
      }
      
      if (nombreInput) {
        nombreInput.addEventListener('input', function () {
          const start = this.selectionStart;
          const end = this.selectionEnd;
          const upper = this.value.toUpperCase();

          if (this.value !== upper) {
            this.value = upper;
            this.setSelectionRange(start, end);
          }
        });
      }
    })();
  </script>
</body>
</html>