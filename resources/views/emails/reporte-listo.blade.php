<!DOCTYPE html>
<html>
<head>
    <title>Reporte Listo</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <h2 style="color: #2d3748;">¡Hola! Tu reporte se ha generado con éxito.</h2>
    <p>El sistema ha terminado de procesar el listado de productos que solicitaste.</p>
    
    <div style="margin: 30px 0;">
        <a href="{{ $url }}" 
           style="background-color: #4a5568; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            Descargar Reporte CSV
        </a>
    </div>

    <p>Si el botón no funciona, copia y pega este enlace en tu navegador:</p>
    <p>{{ $url }}</p>

    <footer style="margin-top: 50px; font-size: 0.8em; color: #718096;">
        Este es un mensaje automático del Sistema de Inventarios UPTex.
    </footer>
</body>
</html>