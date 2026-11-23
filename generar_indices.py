
from pathlib import Path

# Carpeta donde se encuentra este script
raiz = Path(__file__).parent

for carpeta in raiz.iterdir():

    # Ignorar archivos y carpetas ocultas
    if not carpeta.is_dir() or carpeta.name.startswith("."):
        continue

    # Buscar archivos PHP de esa carpeta
    archivos = sorted(
        [archivo for archivo in carpeta.iterdir()
         if archivo.is_file() and archivo.suffix.lower() == ".php"],
        key=lambda x: x.name.lower()
    )

    botones = ""

    for archivo in archivos:
        nombre = archivo.stem.replace("_", " ").replace("-", " ")

        botones += f"""
        <div class="col-6 col-md-4 col-lg-3">
            <div class="ejercicio text-center">
                <h5 class="fw-bold mb-3">{nombre}</h5>
                <a href="{archivo.name}" class="btn btn-primary w-100">
                    Abrir ejercicio
                </a>
            </div>
        </div>
        """

    html = f"""<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{carpeta.name}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {{
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }}

        header {{
            background: linear-gradient(135deg, #0d6efd, #073b85);
            color: white;
        }}

        main {{
            flex: 1;
        }}

        .ejercicio {{
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            transition: 0.2s;
        }}

        .ejercicio:hover {{
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }}

        footer {{
            background: #212529;
            color: #adb5bd;
        }}
    </style>
</head>

<body>

    <header class="py-5">
        <div class="container">
            <span class="badge bg-light text-primary mb-3">PROGRAMACIÓN PHP</span>
            <h1 class="display-5 fw-bold">{carpeta.name}</h1>
            <p class="lead mb-1">Colección de ejercicios prácticos</p>
            <p class="mb-0 opacity-75">Izan Rico Blanco</p>
        </div>
    </header>

    <main class="container py-5">
        <h2 class="h3 fw-bold mb-1">Ejercicios disponibles</h2>
        <p class="text-secondary mb-4">Selecciona un ejercicio para comenzar.</p>

        <div class="row g-3">
            {botones}
        </div>
    </main>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1">{carpeta.name} · Desarrollo web</p>
            <small>IES Playamar · Izan Rico Blanco</small>
        </div>
    </footer>

</body>
</html>
"""

    (carpeta / "index.html").write_text(html, encoding="utf-8")

    print(f"Index creado: {carpeta.name}/index.html")

print("Proceso terminado.")
