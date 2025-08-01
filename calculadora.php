<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora - Sistema CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .main-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        .btn-custom {
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i class="bi bi-calculator me-2"></i>
                Calculadora
            </a>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="main-card p-5">
                    <div class="text-center mb-5">
                        <i class="bi bi-calculator-fill text-primary" style="font-size: 3rem;"></i>
                        <h1 class="display-4 fw-bold text-primary mb-3">Calculadora Interactiva</h1>
                        <p class="lead text-muted">Selecciona una operación para comenzar</p>
                    </div>

                    <!-- Botones para abrir modales -->
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-plus-circle text-success mb-3" style="font-size: 2.5rem;"></i>
                                    <h5 class="card-title">Suma de Números</h5>
                                    <p class="card-text text-muted">Suma dos números enteros</p>
                                    <button type="button" class="btn btn-success btn-custom" data-bs-toggle="modal" data-bs-target="#sumaModal">
                                        <i class="bi bi-plus me-2"></i>Calcular Suma
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-x-circle text-warning mb-3" style="font-size: 2.5rem;"></i>
                                    <h5 class="card-title">Tabla de Multiplicar</h5>
                                    <p class="card-text text-muted">Genera tabla del 1 al 10</p>
                                    <button type="button" class="btn btn-warning btn-custom" data-bs-toggle="modal" data-bs-target="#tablaModal">
                                        <i class="bi bi-table me-2"></i>Ver Tabla
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-check-circle text-info mb-3" style="font-size: 2.5rem;"></i>
                                    <h5 class="card-title">Par o Impar</h5>
                                    <p class="card-text text-muted">Verifica si un número es par o impar</p>
                                    <button type="button" class="btn btn-info btn-custom" data-bs-toggle="modal" data-bs-target="#parImparModal">
                                        <i class="bi bi-question-circle me-2"></i>Verificar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="bi bi-calendar-check text-primary mb-3" style="font-size: 2.5rem;"></i>
                                    <h5 class="card-title">Calcular Edad</h5>
                                    <p class="card-text text-muted">Calcula edad según año de nacimiento</p>
                                    <button type="button" class="btn btn-primary btn-custom" data-bs-toggle="modal" data-bs-target="#edadModal">
                                        <i class="bi bi-calendar me-2"></i>Calcular Edad
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón Volver al Inicio -->
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-auto">
                <a href="index.html" class="btn btn-secondary btn-custom">
                    <i class="bi bi-arrow-left me-2"></i>Volver al Inicio
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Suma -->
    <div class="modal fade" id="sumaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Suma de Números</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="sumaForm">
                        <div class="mb-3">
                            <label for="numero1" class="form-label">Primer Número</label>
                            <input type="number" class="form-control" id="numero1" required>
                        </div>
                        <div class="mb-3">
                            <label for="numero2" class="form-label">Segundo Número</label>
                            <input type="number" class="form-control" id="numero2" required>
                        </div>
                        <button type="submit" class="btn btn-success">Calcular Suma</button>
                    </form>
                    <div id="resultadoSuma" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tabla de Multiplicar -->
    <div class="modal fade" id="tablaModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title"><i class="bi bi-table me-2"></i>Tabla de Multiplicar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="tablaForm">
                        <div class="mb-3">
                            <label for="numeroTabla" class="form-label">Número para la tabla</label>
                            <input type="number" class="form-control" id="numeroTabla" required>
                        </div>
                        <button type="submit" class="btn btn-warning">Generar Tabla</button>
                    </form>
                    <div id="resultadoTabla" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Par o Impar -->
    <div class="modal fade" id="parImparModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="bi bi-question-circle me-2"></i>Par o Impar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="parImparForm">
                        <div class="mb-3">
                            <label for="numeroParImpar" class="form-label">Ingresa un número</label>
                            <input type="number" class="form-control" id="numeroParImpar" required>
                        </div>
                        <button type="submit" class="btn btn-info">Verificar</button>
                    </form>
                    <div id="resultadoParImpar" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Calcular Edad -->
    <div class="modal fade" id="edadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-calendar-check me-2"></i>Calcular Edad</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edadForm">
                        <div class="mb-3">
                            <label for="anoNacimiento" class="form-label">Año de Nacimiento</label>
                            <input type="number" class="form-control" id="anoNacimiento" min="1900" max="2024" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Calcular Edad</button>
                    </form>
                    <div id="resultadoEdad" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función para manejar suma
        document.getElementById('sumaForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const numero1 = document.getElementById('numero1').value;
            const numero2 = document.getElementById('numero2').value;
            
            const formData = new FormData();
            formData.append('numero1', numero1);
            formData.append('numero2', numero2);
            
            fetch('./operaciones/suma.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('resultadoSuma').innerHTML = data;
            })
            .catch(error => {
                document.getElementById('resultadoSuma').innerHTML = '<div class="alert alert-danger">Error: ' + error + '</div>';
            });
        });

        // Función para manejar tabla de multiplicar
        document.getElementById('tablaForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const numero = document.getElementById('numeroTabla').value;
            
            const formData = new FormData();
            formData.append('numero', numero);
            
            fetch('./operaciones/tabla.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('resultadoTabla').innerHTML = data;
            })
            .catch(error => {
                document.getElementById('resultadoTabla').innerHTML = '<div class="alert alert-danger">Error: ' + error + '</div>';
            });
        });

        // Función para manejar par o impar
        document.getElementById('parImparForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const numero = document.getElementById('numeroParImpar').value;
            
            const formData = new FormData();
            formData.append('numero', numero);
            
            fetch('./operaciones/parimpar.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('resultadoParImpar').innerHTML = data;
            })
            .catch(error => {
                document.getElementById('resultadoParImpar').innerHTML = '<div class="alert alert-danger">Error: ' + error + '</div>';
            });
        });

        // Función para manejar cálculo de edad
        document.getElementById('edadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const ano = document.getElementById('anoNacimiento').value;
            
            const formData = new FormData();
            formData.append('ano', ano);
            
            fetch('./operaciones/edad.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('resultadoEdad').innerHTML = data;
            })
            .catch(error => {
                document.getElementById('resultadoEdad').innerHTML = '<div class="alert alert-danger">Error: ' + error + '</div>';
            });
        });
    </script>
</body>
</html>
