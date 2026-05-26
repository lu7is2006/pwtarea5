<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Biblioteca Online</title>
    
    <meta name="color-scheme" content="light">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; transition: all 0.25s ease; }
        
        body { 
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%) !important; 
            min-height: 100vh;
            color: #1e293b !important; 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif !important;
        }
        
        .navbar { 
            background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%) !important;
            padding: 18px 0 !important; 
            margin-bottom: 40px !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .navbar .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar-brand { 
            font-weight: 700; 
            color: #ffffff !important; 
            text-decoration: none;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }
        
        .navbar-brand:hover {
            transform: scale(1.02);
            opacity: 0.9;
        }
        
        .user-info { 
            color: #f8fafc !important; 
            font-size: 0.95rem; 
            font-weight: 500;
        }
        
        .btn-danger {
            background-color: #ef4444 !important;
            color: #ffffff !important;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
        }
        .btn-danger:hover { 
            background-color: #dc2626 !important; 
            box-shadow: 0 4px 8px rgba(220, 38, 38, 0.3);
            transform: translateY(-1px);
        }
        
        .container-principal {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 20px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">📚 Sistema Biblioteca</a>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="user-info" style="margin-right: 15px;">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn-danger">Salir</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container-principal">