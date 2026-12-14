@extends('laravel-usp-theme::master')

@section('styles')
    @parent
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    @stack('styles')
@endsection

@section('javascripts_bottom')
    @parent
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

    @stack('scripts')
    
    <script>
        function openModal(id) {
            var modal = document.getElementById(id);
            if (modal) modal.style.display = 'flex';
        }
        function closeModal(id) {
            var modal = document.getElementById(id);
            if (modal) modal.style.display = 'none';
        }
        
        var webcamStream = null;
        var activeCamera = 'user';
        
        async function toggleWebcam() {
            var container = document.getElementById('webcamContainer');
            var video = document.getElementById('webcamVideo');
            if (webcamStream) {
                stopWebcam();
                container.classList.add('d-none');
            } else {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    alert("Acesso à câmera bloqueado pelo navegador! O acesso direto exige conexão segura (HTTPS ou localhost).\n\nCaso esteja desenvolvendo localmente, ative no Chrome: chrome://flags/#unsafely-treat-insecure-origin-as-secure");
                    return;
                }
                try {
                    var constraints = { video: true };
                    try {
                        webcamStream = await navigator.mediaDevices.getUserMedia(constraints);
                    } catch (basicErr) {
                        constraints = { video: { facingMode: activeCamera, width: { ideal: 1280 }, height: { ideal: 720 } } };
                        webcamStream = await navigator.mediaDevices.getUserMedia(constraints);
                    }
                    video.autoplay = true;
                    video.playsInline = true;
                    video.muted = true;
                    video.srcObject = webcamStream;
                    video.oncanplay = function() { container.classList.remove('d-none'); };
                } catch (err) {
                    alert('Erro ao acessar webcam: ' + (err.message || 'Erro desconhecido'));
                }
            }
        }
        
        function stopWebcam() {
            if (webcamStream) {
                webcamStream.getTracks().forEach(function(track) { track.stop(); });
                webcamStream = null;
                document.getElementById('webcamContainer').classList.add('d-none');
            }
        }
        
        function capturePhoto() {
            var video = document.getElementById('webcamVideo');
            if (video.readyState === video.HAVE_ENOUGH_DATA) processVideoCapture(video);
            else video.addEventListener('loadeddata', function() { processVideoCapture(video); });
        }
        
        function processVideoCapture(video) {
            var canvas = document.createElement('canvas');
            canvas.width = video.videoWidth || video.clientWidth;
            canvas.height = video.videoHeight || video.clientHeight;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            var dataUrl = canvas.toDataURL('image/jpeg', 0.85);
            document.getElementById('imageInput').value = dataUrl;
            document.getElementById('previewImg').src = dataUrl;
            document.getElementById('previewImg').classList.remove('d-none');
            document.getElementById('previewPlaceholder').classList.add('d-none');
            stopWebcam();
        }
        
        function handleFileUpload(e) {
            var file = e.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(ev) {
                    document.getElementById('imageInput').value = ev.target.result;
                    document.getElementById('previewImg').src = ev.target.result;
                    document.getElementById('previewImg').classList.remove('d-none');
                    document.getElementById('previewPlaceholder').classList.add('d-none');
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection

@section('content')
    {{ $slot }}
@endsection
