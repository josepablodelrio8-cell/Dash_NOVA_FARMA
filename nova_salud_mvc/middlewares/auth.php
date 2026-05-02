<?php
function autenticarSesion(): void {
    if (!isset($_SESSION['usuario'])) {
        redirect('auth/login');
    }
}
