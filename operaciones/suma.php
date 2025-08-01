<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero1 = $_POST['numero1'];
    $numero2 = $_POST['numero2'];
    
    if (is_numeric($numero1) && is_numeric($numero2)) {
        $resultado = $numero1 + $numero2;
        echo '<div class="alert alert-success">';
        echo '<h5><i class="bi bi-check-circle me-2"></i>Resultado</h5>';
        echo '<p class="mb-0"><strong>' . $numero1 . ' + ' . $numero2 . ' = ' . $resultado . '</strong></p>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-danger">Por favor ingresa números válidos</div>';
    }
} else {
    echo '<div class="alert alert-danger">Método no permitido</div>';
}
?>
