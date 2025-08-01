<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'];
    
    if (is_numeric($numero)) {
        $numero = intval($numero);
        
        if ($numero % 2 == 0) {
            $resultado = "Par";
            $icono = "bi-check-circle";
            $clase = "success";
        } else {
            $resultado = "Impar";
            $icono = "bi-x-circle";
            $clase = "warning";
        }
        
        echo '<div class="alert alert-' . $clase . '">';
        echo '<h5><i class="' . $icono . ' me-2"></i>Resultado</h5>';
        echo '<p class="mb-0">El número <strong>' . $numero . '</strong> es <strong>' . $resultado . '</strong></p>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-danger">Por favor ingresa un número válido</div>';
    }
} else {
    echo '<div class="alert alert-danger">Método no permitido</div>';
}
?>
