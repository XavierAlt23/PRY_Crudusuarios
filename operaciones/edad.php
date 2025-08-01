<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $anoNacimiento = $_POST['ano'];
    
    if (is_numeric($anoNacimiento)) {
        $anoActual = date('Y');
        $edad = $anoActual - $anoNacimiento;
        
        if ($edad >= 0 && $edad <= 150) {
            echo '<div class="alert alert-success">';
            echo '<h5><i class="bi bi-calendar-check me-2"></i>Resultado</h5>';
            echo '<p class="mb-0">Si naciste en <strong>' . $anoNacimiento . '</strong>, tienes <strong>' . $edad . ' años</strong></p>';
            echo '<small class="text-muted">Cálculo basado en el año ' . $anoActual . '</small>';
            echo '</div>';
        } else {
            echo '<div class="alert alert-warning">La edad calculada no parece válida. Verifica el año de nacimiento.</div>';
        }
    } else {
        echo '<div class="alert alert-danger">Por favor ingresa un año válido</div>';
    }
} else {
    echo '<div class="alert alert-danger">Método no permitido</div>';
}
?>
