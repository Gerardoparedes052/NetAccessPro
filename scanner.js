// #######################################################
// SCRIPT JAVASCRIPT PARA EL ESCANER QR
// #######################################################

document.addEventListener('DOMContentLoaded', () => {
    // 1. Obtener referencias a los elementos clave del DOM
    const videoElement = document.getElementById('qr-video');
    const statusElement = document.getElementById('scan-status');
    const qrCodeInput = document.getElementById('qr-code-input');
    const qrForm = document.getElementById('qr-form');

    // NOTA IMPORTANTE:
    // Esta función 'iniciarEscanner' es un pseudocódigo que simula
    // la interacción con una librería de escaneo QR real (ej: html5-qrcode).
    // En una implementación real, se necesitaría incluir y configurar esa librería.

    function iniciarEscanner() {
        // Verificar si el navegador soporta getUserMedia (acceso a la cámara)
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            statusElement.textContent = '❌ Error: Tu navegador no soporta el acceso a la cámara.';
            return;
        }

        // Configuración para acceder a la cámara
        const constraints = { video: { facingMode: "environment" } }; // Preferir la cámara trasera

        navigator.mediaDevices.getUserMedia(constraints)
            .then(stream => {
                videoElement.srcObject = stream;
                videoElement.play();
                statusElement.textContent = '✅ Escáner listo. Enfoca el código QR.';
                
                // Iniciar el ciclo de escaneo
                // En una librería real, esto sería 'scanner.start(videoElement, callback)'
                simularEscaneo(stream); 
            })
            .catch(err => {
                console.error("Error al acceder a la cámara:", err);
                statusElement.textContent = '❌ Error al acceder a la cámara. Asegúrate de dar permisos.';
            });
    }

    // --- FUNCIÓN DE SIMULACIÓN DE LECTURA (Reemplazar con librería real) ---
    // Esta función simula que, después de un tiempo, se lee un código.
    function simularEscaneo(stream) {
        let escaneado = false;
        
        // Simular que el código QR es leído después de 3 segundos
        setTimeout(() => {
            if (!escaneado) {
                // El código escaneado se inserta aquí. 
                // En un sistema real, este valor proviene de la librería.
                const codigoLeido = 'V9Xw@tXPAhnj#wV7dr0N'; 
                
                manejarCodigoEscaneado(codigoLeido, stream);
                escaneado = true;
            }
        }, 3000); 
    }
    
    // --- FUNCIÓN CLAVE: MANEJO DE LA LECTURA ---
    function manejarCodigoEscaneado(codigo, stream) {
        if (!codigo || codigo.length === 0) return;

        // 2. Detener el flujo de la cámara
        const tracks = stream.getTracks();
        tracks.forEach(track => track.stop());
        videoElement.srcObject = null;

        statusElement.textContent = `Código capturado. Validando...`;

        // 3. Insertar el valor leído en el campo oculto
        qrCodeInput.value = codigo;

        // 4. Enviar el formulario a 'proceso_qr_scan.php'
        qrForm.submit();
    }


    // 5. Inicializar el proceso de escaneo al cargar la página
    iniciarEscanner();

});