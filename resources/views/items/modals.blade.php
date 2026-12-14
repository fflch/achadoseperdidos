<!-- New Item Modal -->
<div id="itemModal" class="modal-overlay-app">
    <div class="modal-content-app" style="max-width:600px;">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
            <h5 id="modalTitle" class="mb-0 font-weight-bold">Novo Item</h5>
            <button onclick="closeModal('itemModal')" class="close">&times;</button>
        </div>
        
        <form action="{{ route('items.store') }}" method="POST" id="itemForm" enctype="multipart/form-data">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div id="methodField"></div>
                
            <div class="form-group">
                <label>Nome do Item</label>
                <input type="text" name="name" id="itemName" required class="form-control" placeholder="Ex: Celular Samsung" value="{{ old('name') }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Descrição Detalhada</label>
                <textarea name="description" id="itemDescription" required class="form-control" rows="3" placeholder="Ex: Cor preta, com capinha azul...">{{ old('description') }}</textarea>
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Data Achado</label>
                <input type="date" name="found_at" id="itemFoundAt" class="form-control" value="{{ old('found_at', date('Y-m-d')) }}">
                @error('found_at') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Imagem (Webcam ou Arquivo)</label>
                <div class="btn-group btn-block mb-2">
                    <button type="button" onclick="toggleWebcam()" class="btn btn-outline-secondary"><i class="fas fa-camera"></i> Webcam</button>
                    <input type="file" id="fileUpload" onchange="handleCropUpload(event)" class="d-none" accept="image/*">
                    <button type="button" onclick="document.getElementById('fileUpload').click()" class="btn btn-outline-secondary"><i class="fas fa-upload"></i> Upload</button>
                </div>

                <div id="webcamContainer" class="d-none mb-2 text-center">
                    <video id="webcamVideo" autoplay playsinline class="w-100 rounded" style="background:#000;"></video>
                    <button type="button" onclick="captureCropPhoto()" class="btn btn-primary mt-2">Capturar Foto</button>
                </div>

                <div id="cropContainer" class="d-none mb-2">
                    <div style="max-height:400px; overflow:hidden; background:#000;">
                        <img id="cropImage" style="max-width:100%;">
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <button type="button" onclick="cancelCrop()" class="btn btn-secondary flex-fill">Cancelar</button>
                        <button type="button" onclick="confirmCrop()" class="btn btn-primary flex-fill">Cortar & Usar</button>
                    </div>
                </div>

                <div id="imagePreview" class="d-none border rounded p-2 text-center" style="height:200px; background:#f8f9fa;">
                    <img id="previewImg" class="d-none h-100" style="object-fit:contain;">
                    <div id="previewPlaceholder" class="d-flex align-items-center justify-content-center h-100 text-muted">
                        Nenhuma imagem selecionada
                    </div>
                </div>
                <button type="button" id="reCropBtn" onclick="startReCrop()" class="btn btn-outline-secondary btn-block mt-2 d-none">Recortar Novamente</button>
                
                <input type="hidden" name="image" id="imageInput">
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="button" onclick="closeModal('itemModal')" class="btn btn-secondary flex-fill">Cancelar</button>
                <button type="submit" class="btn btn-primary flex-fill">Salvar Item</button>
            </div>
        </form>
    </div>
</div>

<!-- Delivery Modal -->
<div id="deliveryModal" class="modal-overlay-app">
    <div class="modal-content-app">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
            <h5 class="mb-0 font-weight-bold">Registrar Entrega</h5>
            <button onclick="closeModal('deliveryModal')" class="close">&times;</button>
        </div>
        <p class="text-muted">Item: <strong id="deliveryItemName" class="text-dark"></strong></p>
        
        <form action="" method="POST" id="deliveryForm">
            @csrf
            <input type="hidden" name="item_id" id="deliveryItemId" value="{{ old('item_id') }}">
            
            <div class="form-group">
                <label>Nome do Receptor</label>
                <input type="text" name="delivered_to" id="receiver_name" required class="form-control" placeholder="Nome completo" value="{{ old('delivered_to') }}">
                @error('delivered_to') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Documento (RG/CPF)</label>
                <input type="text" name="receiver_doc" id="receiver_doc" required class="form-control" placeholder="000.000.000-00" value="{{ old('receiver_doc') }}">
                @error('receiver_doc') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="button" onclick="closeModal('deliveryModal')" class="btn btn-secondary flex-fill">Cancelar</button>
                <button type="submit" class="btn btn-primary flex-fill">Confirmar Entrega</button>
            </div>
        </form>
    </div>
</div>

<script>
function openDeliveryModal(uuid, name) {
    document.getElementById('deliveryItemId').value = uuid;
    document.getElementById('deliveryItemName').innerText = name;
    document.getElementById('deliveryForm').action = `/items/${uuid}/deliver`;
    openModal('deliveryModal');
}

function prepEditModal(item) {
    document.getElementById('modalTitle').innerText = 'Editar Item';
    document.getElementById('itemForm').action = `/items/${item.uuid}`;
    document.getElementById('methodField').innerHTML = '@method("PATCH")';
    document.getElementById('itemName').value = item.name;
    document.getElementById('itemDescription').value = item.description;
    document.getElementById('itemFoundAt').value = item.found_at ? String(item.found_at).substring(0, 10) : '';
    
    const previewImg = document.getElementById('previewImg');
    const previewPlaceholder = document.getElementById('previewPlaceholder');
    
    if (item.image_path) {
        previewImg.src = `/storage/${item.image_path}`;
        previewImg.classList.remove('d-none');
        previewPlaceholder.classList.add('d-none');
    } else {
        previewImg.src = '';
        previewImg.classList.add('d-none');
        previewPlaceholder.classList.remove('d-none');
    }
    
    openModal('itemModal');
    document.getElementById('cropContainer').classList.add('d-none');
    document.getElementById('imagePreview').classList.remove('d-none');
    document.getElementById('reCropBtn').classList.add('d-none');
}

// Cropper Logic
let cropper;
let originalImageSrc = null;

function initCropper(imageSrc) {
    const cropImage = document.getElementById('cropImage');
    if (cropper) { cropper.destroy(); cropper = null; }
    
    document.getElementById('imagePreview').classList.add('d-none');
    document.getElementById('webcamContainer').classList.add('d-none');
    document.getElementById('reCropBtn').classList.add('d-none');
    document.getElementById('cropContainer').classList.remove('d-none');
    
    cropImage.src = imageSrc;
    originalImageSrc = imageSrc;
    
    cropper = new Cropper(cropImage, { aspectRatio: NaN, viewMode: 1, autoCropArea: 1 });
}

function confirmCrop() {
    if (!cropper) return;
    const canvas = cropper.getCroppedCanvas({ maxWidth: 800, maxHeight: 800 });
    canvas.toBlob((blob) => {
        const reader = new FileReader();
        reader.readAsDataURL(blob);
        reader.onloadend = () => {
            document.getElementById('imageInput').value = reader.result;
            document.getElementById('previewImg').src = reader.result;
            document.getElementById('cropContainer').classList.add('d-none');
            document.getElementById('imagePreview').classList.remove('d-none');
            document.getElementById('previewImg').classList.remove('d-none');
            document.getElementById('previewPlaceholder').classList.add('d-none');
            document.getElementById('reCropBtn').classList.remove('d-none');
        };
    }, 'image/jpeg', 0.9);
}

function cancelCrop() {
    if (cropper) { cropper.destroy(); cropper = null; }
    document.getElementById('cropContainer').classList.add('d-none');
    const currentVal = document.getElementById('imageInput').value;
    if (currentVal) {
        document.getElementById('imagePreview').classList.remove('d-none');
        document.getElementById('reCropBtn').classList.remove('d-none');
    } else {
        document.getElementById('imagePreview').classList.remove('d-none');
        document.getElementById('previewImg').classList.add('d-none');
        document.getElementById('previewPlaceholder').classList.remove('d-none');
        document.getElementById('reCropBtn').classList.add('d-none');
    }
}

function startReCrop() {
    if (originalImageSrc) initCropper(originalImageSrc);
}

function captureCropPhoto() {
    const video = document.getElementById('webcamVideo');
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    if (typeof stopWebcam === 'function') stopWebcam();
    else document.getElementById('webcamContainer').classList.add('d-none');
    initCropper(canvas.toDataURL('image/jpeg'));
}

function handleCropUpload(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (ev) => initCropper(ev.target.result);
        reader.readAsDataURL(file);
    }
    e.target.value = '';
}

window.resetItemModal = function() {
    document.getElementById('modalTitle').innerText = 'Novo Item';
    document.getElementById('itemForm').action = "{{ route('items.store') }}";
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('itemForm').reset();
    document.getElementById('previewImg').classList.add('d-none');
    document.getElementById('previewImg').src = '';
    document.getElementById('previewPlaceholder').classList.remove('d-none');
    document.getElementById('imageInput').value = '';
    document.getElementById('cropContainer').classList.add('d-none');
    document.getElementById('imagePreview').classList.remove('d-none');
    document.getElementById('reCropBtn').classList.add('d-none');
    if (cropper) { cropper.destroy(); cropper = null; }
    originalImageSrc = null;
}
</script>
