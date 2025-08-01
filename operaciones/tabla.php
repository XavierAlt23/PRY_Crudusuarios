<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST['numero'];
    
    if (is_numeric($numero)) {
        echo '<div class="alert alert-info">';
        echo '<h5><i class="bi bi-table me-2"></i>Tabla de multiplicar del ' . $numero . '</h5>';
        echo '<div class="row">';
        
        for ($i = 1; $i <= 10; $i++) {
            $resultado = $numero * $i;
            echo '<div class="col-6 mb-2">';
            echo '<span class="badge bg-primary me-2">' . $numero . ' x ' . $i . ' = ' . $resultado . '</span>';
            echo '</div>';
        }
        
        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="alert alert-danger">Por favor ingresa un número válido</div>';
    }
} else {
    echo '<div class="alert alert-danger">Método no permitido</div>';
}
?>
