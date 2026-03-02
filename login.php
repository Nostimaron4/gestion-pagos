<?php
session_start();
include('./db_connect.php');
ob_start();
// if(!isset($_SESSION['system'])){
$system = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
foreach ($system as $k => $v) {
    $_SESSION['system'][$k] = $v;
}
// }
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Login - La Salle</title>
    <link rel="icon" type="image/x-icon" href="assets/uploads/favicon2.png">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php include('./header.php'); ?>
    <?php
    if (isset($_SESSION['login_id']))
        header("location:index.php?page=payments");
    ?>

    <style>
        :root {
            --lasalle-blue-dark: #003356;
            --lasalle-blue-light: #007bb5; /* Azul intermedio para el degradado */
            --lasalle-yellow: #FFCE00;
            --input-bg: #e2e8f0; 
        }

        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            
            /* Aquí aplicamos la imagen de fondo a pantalla completa */
            background-image: url('assets/uploads/fondologin.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Capa oscura semitransparente por si la imagen de fondo es muy brillante y no deja ver bien la tarjeta (Opcional) */
        .overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4); 
            z-index: 0;
        }

        .login-wrapper {
            position: relative;
            z-index: 1; /* Para que quede por encima del fondo */
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5); /* Sombra más fuerte porque el fondo tiene imagen */
        }

        .login-top {
            /* Aquí está el degradado: de abajo hacia arriba */
            background: linear-gradient(to top, var(--lasalle-blue-light) 0%, var(--lasalle-blue-dark) 100%);
            padding: 40px 20px;
            text-align: center;
            color: #ffffff;
        }

        .login-top img {
            width: 120px;
            margin-bottom: 15px;
            filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.3)); /* Sombra al logo para que resalte */
        }

        .login-top h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .login-top p {
            margin: 10px 0 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
        }

        .login-bottom {
            padding: 40px 30px;
            background: #ffffff;
        }

        .login-bottom h3 {
            text-align: center;
            color: var(--lasalle-blue-dark);
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 18px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .form-group {
            position: relative; /* Necesario para posicionar el ícono adentro */
            margin-bottom: 20px;
        }

        /* Estilos del ícono */
        .form-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            transition: 0.3s;
        }

        .form-control {
            width: 100%;
            /* Aumentamos el padding izquierdo (45px) para que el texto no pise el ícono */
            padding: 12px 20px 12px 45px; 
            border: none;
            border-radius: 30px;
            background-color: var(--input-bg);
            color: var(--lasalle-blue-dark);
            font-size: 14px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        /* Cuando haces click en el input, el ícono cambia de color */
        .form-control:focus ~ i {
            color: var(--lasalle-blue-dark);
        }

        .form-control:focus {
            background-color: #cbd5e1;
            box-shadow: 0 0 0 2px rgba(0, 51, 86, 0.2);
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            margin-bottom: 25px;
            color: #64748b;
        }

        .options a {
            color: var(--lasalle-blue-dark);
            text-decoration: none;
        }

        .options a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background-color: var(--lasalle-yellow);
            color: var(--lasalle-blue-dark);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #e6b800;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 206, 0, 0.4);
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #ef4444;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 15px;
            text-align: center;
            border: 1px solid #f87171;
        }
    </style>
</head>

<body>
    <div class="overlay"></div>

    <div class="login-wrapper">
        <div class="login-top">
            <img src="assets/uploads/lasallelogo2.png" alt="Logo La Salle">
            <h2>BIENVENIDO</h2>
            <p>Sistema de Gestión Académica "La Salle"</p>
        </div>

        <div class="login-bottom">
            <h3>Inicio de Sesión</h3>
            <form id="login-form">
                
                <div class="form-group">
                    <input type="text" id="username" name="username" class="form-control" placeholder="Correo electrónico" required>
                    <i class="fa-solid fa-user"></i>
                </div>
                
                <div class="form-group">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Contraseña" required>
                    <i class="fa-solid fa-lock"></i>
                </div>
                
                <div class="options">
                    <label>
                        <input type="checkbox" name="remember"> Recordarme
                    </label>
                    <a href="#">¿Olvidó su contraseña?</a>
                </div>

                <button type="submit" class="btn-login">Ingresar</button>
            </form>
        </div>
    </div>

    <?php include('./footer.php'); ?>

    <script>
        $('#login-form').submit(function(e) {
            e.preventDefault()
            $('#login-form button[type="submit"]').attr('disabled', true).html('Ingresando...');
            if ($(this).find('.alert-danger').length > 0)
                $(this).find('.alert-danger').remove();
            
            $.ajax({
                url: 'ajax.php?action=login',
                method: 'POST',
                data: $(this).serialize(),
                error: err => {
                    console.log(err)
                    $('#login-form button[type="submit"]').removeAttr('disabled').html('Ingresar');
                },
                success: function(resp) {
                    if (resp == 1) {
                        location.href = 'index.php?page=payments';
                    } else {
                        $('#login-form').prepend('<div class="alert alert-danger">El correo o la contraseña son incorrectos.</div>')
                        $('#login-form button[type="submit"]').removeAttr('disabled').html('Ingresar');
                    }
                }
            })
        })
    </script>
</body>
</html>