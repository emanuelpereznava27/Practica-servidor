<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 3 - Server Status</title>
    <style>
        body { background-color: #0d1117; color: #58a6ff; font-family: 'Courier New', Courier, monospace; padding: 40px; }
        .server-log { background: #161b22; border: 1px solid #30363d; padding: 25px; border-radius: 5px; box-shadow: 0 0 15px rgba(88, 166, 255, 0.1); }
        .cmd { color: #2ea043; font-weight: bold; }
        .data { color: #c9d1d9; margin-left: 20px; }
        hr { border: 0; border-top: 1px solid #30363d; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="server-log">
        <h2>[ SERVER_SIDE_REPORT ]</h2>
        <p><span class="cmd">user@kali:~$</span> <span class="data">get_server_info.sh</span></p>
        <hr>
        <p><b>DIRECCIÓN IP:</b> <span class="data"><?php echo $_SERVER['REMOTE_ADDR']; ?></span></p>
        <p><b>SOFTWARE:</b> <span class="data"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span></p>
        <p><b>NAVEGADOR:</b> <span class="data"><?php echo $_SERVER['HTTP_USER_AGENT']; ?></span></p>
        <p><b>MÉTODO:</b> <span class="data"><?php echo $_SERVER['REQUEST_METHOD']; ?></span></p>
        <hr>
        <p style="color: #8b949e; text-align: center;">Emanuel Perez Nava - Práctica de Servidor - 2026</p>
    </div>
</body>
</html>

