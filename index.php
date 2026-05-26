<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';
include_once 'includes/header.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = $user['role_id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>

<style>
    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 20px;
    }
    
    .login-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04) !important;
        width: 100%;
        max-width: 430px;
        padding: 40px;
        position: relative;
        overflow: hidden;
    }
    
    /* Línea decorativa superior estilo Premium */
    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #2563eb, #3b82f6);
    }
    
    .login-title {
        text-align: center;
        margin-bottom: 8px;
        color: #0f172a !important;
        font-size: 1.85rem;
        font-weight: 800;
    }

    .login-subtitle {
        text-align: center;
        color: #64748b;
        font-size: 0.9rem;
        margin-bottom: 32px;
    }
    
    .form-group {
        margin-bottom: 24px;
    }
    
    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #334155 !important;
        font-weight: 600;
        font-size: 0.88rem;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0 !important;
        border-radius: 10px !important;
        font-size: 0.95rem;
        color: #0f172a !important;
        background-color: #ffffff !important;
    }
    
    .form-control:focus {
        border-color: #2563eb !important;
        outline: none;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12) !important;
        background-color: #fff !important;
    }
    
    .btn-submit {
        width: 100%;
        padding: 14px;
        background-color: #2563eb !important;
        color: #ffffff !important;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 12px;
        box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
    }
    
    .btn-submit:hover {
        background-color: #1d4ed8 !important;
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        transform: translateY(-1px);
    }

    .btn-submit:active {
        transform: translateY(1px);
    }
    
    .alert-danger {
        background-color: #fee2e2 !important;
        border: 1px solid #fca5a5 !important;
        color: #991b1b !important;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 24px;
        text-align: center;
        font-size: 0.9rem;
        font-weight: 500;
    }

    /* Mensaje de error dinámico por JavaScript */
    .js-error-alert {
        display: none;
        background-color: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 24px;
        text-align: center;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .register-link {
        text-align: center;
        margin-top: 28px;
        font-size: 0.9rem;
        border-top: 1px solid #f1f5f9;
        padding-top: 20px;
    }
    
    .register-link a {
        color: #2563eb !important;
        text-decoration: none;
        font-weight: 600;
    }
    
    .register-link a:hover {
        text-decoration: underline !important;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <h3 class="login-title">¡Bienvenido!</h3>
        <p class="login-subtitle">Introduce tus credenciales para acceder</p>
        
        <?php if(!empty($error)): ?>
            <div class="alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div id="jsAlert" class="js-error-alert"></div>
        
        <form id="loginForm" method="POST" action="">
            <div class="form-group">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nombre@correo.com">
            </div>
            <div class="form-group">
                <label class="form-label">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••">
            </div>
            <button type="submit" class="btn-submit">Ingresar al Sistema</button>
        </form>
        
        <div class="register-link">
            <span>¿Eres un lector nuevo?</span> <a href="registro.php">Regístrate aquí</a>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value.trim();
    var jsAlert = document.getElementById('jsAlert');
    
    // Validar si los campos están vacíos interactivamente antes de enviar al servidor
    if (email === "" || password === "") {
        e.preventDefault(); // Detener el envío del formulario
        jsAlert.textContent = "⚠️ Por favor, rellena todos los campos antes de continuar.";
        jsAlert.style.display = "block";
        
        // Animación de pequeña sacudida visual al contenedor
        jsAlert.style.animation = "shake 0.3s ease";
    }
});
</script>

<?php include_once 'includes/footer.php'; ?>