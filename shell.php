<?php
session_start();

// Control de acceso: por defecto solo permite localhost (127.0.0.1 / ::1)
$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocalhost = in_array($remoteAddr, ['127.0.0.1', '::1'], true);
$allowRemote = getenv('PHP_SHELL_ALLOW_REMOTE') === '1';
$requiredToken = getenv('PHP_SHELL_TOKEN') ?: '';

if (!$isLocalhost) {
    if (!$allowRemote || $requiredToken === '') {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('403 Forbidden: Php_Shell solo está habilitado en localhost (127.0.0.1 / ::1).');
    }
    $providedToken = $_SERVER['HTTP_X_SHELL_TOKEN'] ?? ($_POST['auth_token'] ?? ($_SESSION['shell_auth_token'] ?? ''));
    if (!hash_equals($requiredToken, (string) $providedToken)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('403 Forbidden: Token de autenticación inválido.');
    }
    $_SESSION['shell_auth_token'] = $requiredToken;
}

// Protección CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Configura el directorio inicial si no existe
if (!isset($_SESSION['current_dir'])) {
    $_SESSION['current_dir'] = getcwd();
}

// Inicia el historial de comandos si no existe
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = '';
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $csrfPost = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], (string) $csrfPost)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('403 Forbidden: Token CSRF inválido.');
    }

    $command = $_POST["command"] ?? '';

    if (!empty($command)) {
        if (trim($command) === 'clear') {
            $_SESSION['history'] = '';
            $output = "Historial de comandos borrado.";
        } elseif (strpos($command, 'cd ') === 0) {
            $newDir = trim(substr($command, 3));
            $targetDir = str_starts_with($newDir, DIRECTORY_SEPARATOR)
                ? $newDir
                : $_SESSION['current_dir'] . DIRECTORY_SEPARATOR . $newDir;
            $realTarget = realpath($targetDir);
            if ($realTarget !== false && is_dir($realTarget) && chdir($realTarget)) {
                $_SESSION['current_dir'] = $realTarget;
                $output = "";
            } else {
                $output = "Error: No se pudo cambiar al directorio " . htmlspecialchars($newDir, ENT_QUOTES, 'UTF-8');
            }
        } else {
            chdir($_SESSION['current_dir']);
            $output = shell_exec($command . ' 2>&1');
        }

        if (trim($command) !== 'clear') {
            $currentDir = htmlspecialchars($_SESSION['current_dir'], ENT_QUOTES, 'UTF-8');
            $_SESSION['history'] .= "<div class='mb-3'><span class='badge bg-secondary font-monospace'>$currentDir $</span> <code class='text-primary fw-bold'>" . htmlspecialchars($command, ENT_QUOTES, 'UTF-8') . "</code><pre class='mt-2 p-3 bg-body-tertiary border rounded shadow-sm text-body'><code>" . htmlspecialchars((string) $output, ENT_QUOTES, 'UTF-8') . "</code></pre></div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐚 PHP Shell - UpdateUI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .ascii-art {
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.6rem;
            line-height: 1;
            opacity: 0.15;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
            pointer-events: none;
        }
        #history {
            max-height: 60vh;
            overflow-y: auto;
        }
        pre {
            white-space: pre-wrap;
            word-wrap: break-word;
        }
    </style>
    <script>
        (() => {
            'use strict'
            const getStoredTheme = () => localStorage.getItem('theme')
            const setStoredTheme = theme => localStorage.setItem('theme', theme)
            const getPreferredTheme = () => {
                const storedTheme = getStoredTheme()
                if (storedTheme) return storedTheme
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
            }
            const setTheme = theme => {
                if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.setAttribute('data-bs-theme', 'dark')
                } else {
                    document.documentElement.setAttribute('data-bs-theme', theme)
                }
            }
            setTheme(getPreferredTheme())
        })()
    </script>
</head>
<body class="bg-body-tertiary">

    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold">🧙 PHP Shell</h5>
                            <span class="badge bg-light text-primary px-3 rounded-pill">v1.2.0</span>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 bg-body">
                        <div id="history" class="mb-4">
                            <?php echo $_SESSION['history']; ?>
                        </div>

                        <form method="post" id="shell-form" class="mt-4">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="input-group shadow-sm border rounded-pill overflow-hidden bg-body-tertiary">
                                <span class="input-group-text bg-transparent border-0 px-4 font-monospace d-none d-md-block text-muted" style="font-size: 0.85rem;">
                                    <?php echo htmlspecialchars(basename($_SESSION['current_dir'])); ?> $
                                </span>
                                <input type="text" name="command" id="command" class="form-control bg-transparent border-0 py-3 px-4 shadow-none" placeholder="Ingresá un comando (ej: ls -la, whoami, clear)..." autofocus autocomplete="off">
                                <button class="btn btn-primary px-4 border-0" type="submit">
                                    <i class="bi bi-terminal"></i> <span class="d-none d-sm-inline ms-1">Ejecutar</span>
                                </button>
                            </div>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const historyContainer = document.getElementById("history");
        const scrollToBottom = () => {
            historyContainer.scrollTop = historyContainer.scrollHeight;
        };

        scrollToBottom();

        document.getElementById("shell-form").addEventListener("submit", () => {
            setTimeout(scrollToBottom, 50);
        });

        // Mantener el foco en el comando
        window.onclick = () => document.getElementById("command").focus();
    </script>
</body>
</html>