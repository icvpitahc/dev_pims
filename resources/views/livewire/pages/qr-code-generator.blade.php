<div id="qr-code-generator-component">
    <div>
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">
                            <i class="fas fa-qrcode mr-2 text-primary"></i>QR Code Generator
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active">QR Code Generator</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Input Section -->
                    <div class="col-lg-7">
                        <div class="card card-primary card-outline">
                            <div class="card-header bg-gradient-primary">
                                <h3 class="card-title"><i class="fas fa-edit mr-2"></i>Create Your QR Code</h3>
                            </div>
                            <div class="card-body">
                                <!-- QR Type Selection -->
                                <div class="form-group">
                                    <label for="qrType" class="font-weight-bold">
                                        <i class="fas fa-list-ul mr-1 text-muted"></i>QR Code Type
                                    </label>
                                    <select wire:model="qrType" class="form-control form-control-lg" id="qrType">
                                        @foreach($qrTypes as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Dynamic Input Fields Based on Type -->
                                <div class="input-section mt-4">
                                    @if(in_array($qrType, ['text', 'url']))
                                        <div class="form-group">
                                            <label for="qrText" class="font-weight-bold">
                                                <i class="fas fa-font mr-1 text-muted"></i>{{ $qrType === 'url' ? 'URL/Link' : 'Text Content' }}
                                            </label>
                                            <input type="text" wire:model.debounce.300ms="qrText" class="form-control form-control-lg" id="qrText" 
                                                placeholder="{{ $qrType === 'url' ? 'https://example.com' : 'Enter your text here...' }}">
                                        </div>
                                    @elseif($qrType === 'email')
                                        <div class="form-group">
                                            <label for="qrText" class="font-weight-bold">
                                                <i class="fas fa-envelope mr-1 text-muted"></i>Email Address
                                            </label>
                                            <input type="email" wire:model.debounce.300ms="qrText" class="form-control form-control-lg" id="qrText" placeholder="email@example.com">
                                        </div>
                                    @elseif($qrType === 'phone')
                                        <div class="form-group">
                                            <label for="qrText" class="font-weight-bold">
                                                <i class="fas fa-phone mr-1 text-muted"></i>Phone Number
                                            </label>
                                            <input type="tel" wire:model.debounce.300ms="qrText" class="form-control form-control-lg" id="qrText" placeholder="+639123456789">
                                        </div>
                                    @elseif($qrType === 'sms')
                                        <div class="form-group">
                                            <label for="qrText" class="font-weight-bold">
                                                <i class="fas fa-sms mr-1 text-muted"></i>SMS (Number:Message)
                                            </label>
                                            <input type="text" wire:model.debounce.300ms="qrText" class="form-control form-control-lg" id="qrText" placeholder="+639123456789:Your message here">
                                        </div>
                                    @elseif($qrType === 'vcard')
                                        <div class="vcard-section">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="vcardName" class="font-weight-bold">
                                                            <i class="fas fa-user mr-1 text-muted"></i>Full Name *
                                                        </label>
                                                        <input type="text" wire:model.debounce.300ms="vcardName" class="form-control" id="vcardName" placeholder="Juan Dela Cruz">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="vcardPhone" class="font-weight-bold">
                                                            <i class="fas fa-phone mr-1 text-muted"></i>Phone Number
                                                        </label>
                                                        <input type="tel" wire:model.debounce.300ms="vcardPhone" class="form-control" id="vcardPhone" placeholder="+639123456789">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="vcardEmail" class="font-weight-bold">
                                                            <i class="fas fa-envelope mr-1 text-muted"></i>Email Address
                                                        </label>
                                                        <input type="email" wire:model.debounce.300ms="vcardEmail" class="form-control" id="vcardEmail" placeholder="email@example.com">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="vcardOrganization" class="font-weight-bold">
                                                            <i class="fas fa-building mr-1 text-muted"></i>Organization
                                                        </label>
                                                        <input type="text" wire:model.debounce.300ms="vcardOrganization" class="form-control" id="vcardOrganization" placeholder="Company Name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="vcardTitle" class="font-weight-bold">
                                                            <i class="fas fa-id-badge mr-1 text-muted"></i>Job Title
                                                        </label>
                                                        <input type="text" wire:model.debounce.300ms="vcardTitle" class="form-control" id="vcardTitle" placeholder="Software Developer">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="vcardAddress" class="font-weight-bold">
                                                            <i class="fas fa-map-marker-alt mr-1 text-muted"></i>Address
                                                        </label>
                                                        <input type="text" wire:model.debounce.300ms="vcardAddress" class="form-control" id="vcardAddress" placeholder="123 Main Street, City">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($qrType === 'wifi')
                                        <div class="wifi-section">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="wifiSsid" class="font-weight-bold">
                                                            <i class="fas fa-wifi mr-1 text-muted"></i>Network Name (SSID) *
                                                        </label>
                                                        <input type="text" wire:model.debounce.300ms="wifiSsid" class="form-control" id="wifiSsid" placeholder="WiFi Network Name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="wifiPassword" class="font-weight-bold">
                                                            <i class="fas fa-key mr-1 text-muted"></i>Password
                                                        </label>
                                                        <input type="text" wire:model.debounce.300ms="wifiPassword" class="form-control" id="wifiPassword" placeholder="WiFi Password">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="wifiEncryption" class="font-weight-bold">
                                                            <i class="fas fa-lock mr-1 text-muted"></i>Encryption Type
                                                        </label>
                                                        <select wire:model="wifiEncryption" class="form-control" id="wifiEncryption">
                                                            <option value="WPA">WPA/WPA2</option>
                                                            <option value="WEP">WEP</option>
                                                            <option value="nopass">No Password</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" wire:model="wifiHidden" class="custom-control-input" id="wifiHidden">
                                                            <label class="custom-control-label font-weight-bold" for="wifiHidden">Hidden Network</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Design Options -->
                                <div class="design-options mt-4">
                                    <div class="card card-outline card-secondary">
                                        <div class="card-header bg-gradient-secondary">
                                            <h3 class="card-title"><i class="fas fa-palette mr-2"></i>Design Options</h3>
                                            <div class="card-tools">
                                                <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-expand-arrows-alt mr-1 text-muted"></i>Size: <span class="text-primary">{{ $size }}px</span>
                                                        </label>
                                                        <input type="range" wire:model="size" min="150" max="500" step="10" class="form-control-range custom-range" id="size">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-paint-brush mr-1 text-muted"></i>Foreground
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" wire:model="foregroundColor" class="form-control form-control-color" id="foregroundColor">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-fill-drip mr-1 text-muted"></i>Background
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="color" wire:model="backgroundColor" class="form-control form-control-color" id="backgroundColor">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-shield-alt mr-1 text-muted"></i>Error Correction
                                                            @if($logo)
                                                                <span class="badge badge-info ml-1">Auto: High</span>
                                                            @endif
                                                        </label>
                                                        <select wire:model="errorCorrectionLevel" class="form-control" id="errorCorrectionLevel" @if($logo) disabled title="Error correction is automatically set to High when a logo is present"@endif>
                                                            @foreach($errorCorrectionLevels as $value => $label)
                                                                <option value="{{ $value }}" @if($logo && $value !== 'H') disabled @endif>{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                        @if($logo)
                                                            <small class="text-info"><i class="fas fa-lock mr-1"></i>Locked to High for logo readability</small>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-border-style mr-1 text-muted"></i>Margin: <span class="text-primary">{{ $margin }}</span>
                                                        </label>
                                                        <input type="range" wire:model="margin" min="0" max="10" step="1" class="form-control-range custom-range" id="margin">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-th mr-1 text-muted"></i>Dot Style
                                                        </label>
                                                        <select wire:model="dotStyle" class="form-control" id="dotStyle">
                                                            @foreach($dotStyles as $value => $label)
                                                                <option value="{{ $value }}">{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Logo Upload -->
                                <div class="logo-upload mt-3">
                                    <div class="card card-outline card-warning">
                                        <div class="card-header bg-gradient-warning">
                                            <h3 class="card-title"><i class="fas fa-image mr-2"></i>Add Logo (Optional)</h3>
                                            <div class="card-tools">
                                                <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                                <i class="fas fa-info-circle mr-2"></i>
                                                <strong>Note:</strong> When a logo is added, error correction is automatically set to "High (30%)" and logo size is limited to 30% to ensure QR code readability.
                                            </div>
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-upload mr-1 text-muted"></i>Upload Logo Image
                                                        </label>
                                                        <div class="custom-file">
                                                            <input type="file" wire:model="logo" class="custom-file-input @error('logo') is-invalid @enderror" id="logo" accept="image/*">
                                                            <label class="custom-file-label" for="logo">Choose file...</label>
                                                        </div>
                                                        @error('logo')
                                                            <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                                        @enderror
                                                        <small class="text-muted">Max file size: 1MB. Supported formats: JPG, PNG, GIF</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">
                                                            <i class="fas fa-search-plus mr-1 text-muted"></i>Logo Size: <span class="text-warning">{{ $logoSize }}%</span>
                                                        </label>
                                                        <input type="range" wire:model="logoSize" min="10" max="30" step="5" class="form-control-range custom-range" id="logoSize">
                                                        <small class="text-muted">Max 30% for readability</small>
                                                    </div>
                                                </div>
                                            </div>
                                            @if($logo)
                                                <div class="mt-2 logo-preview">
                                                    <img src="{{ $logo->temporaryUrl() }}" alt="Logo Preview" class="img-thumbnail" style="max-height: 80px;">
                                                    <button type="button" wire:click="$set('logo', null)" class="btn btn-sm btn-outline-danger ml-2">
                                                        <i class="fas fa-times"></i> Remove
                                                    </button>
                                                </div>
                                            @endif

                                            <!-- Logo Border Options -->
                                            @if($logo)
                                            <div class="mt-3 pt-3 border-top">
                                                <h5 class="text-muted mb-3"><i class="fas fa-border-style mr-2"></i>Logo Border Settings</h5>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <div class="custom-control custom-switch">
                                                                <input type="checkbox" wire:model="logoBorderEnabled" class="custom-control-input" id="logoBorderEnabled">
                                                                <label class="custom-control-label font-weight-bold" for="logoBorderEnabled">Enable Border</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold small">Border Color</label>
                                                            <input type="color" wire:model="logoBorderColor" class="form-control form-control-color form-control-sm" id="logoBorderColor">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold small">Width: {{ $logoBorderWidth }}px</label>
                                                            <input type="range" wire:model="logoBorderWidth" min="1" max="8" step="1" class="form-control-range" id="logoBorderWidth">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold small">Radius: {{ $logoBorderRadius }}px</label>
                                                            <input type="range" wire:model="logoBorderRadius" min="0" max="20" step="1" class="form-control-range" id="logoBorderRadius">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- QR Code Border Options -->
                                <div class="qr-border-options mt-3">
                                    <div class="card card-outline card-info">
                                        <div class="card-header bg-gradient-info">
                                            <h3 class="card-title"><i class="fas fa-expand mr-2"></i>QR Code Border</h3>
                                            <div class="card-tools">
                                                <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-switch">
                                                            <input type="checkbox" wire:model="qrBorderEnabled" class="custom-control-input" id="qrBorderEnabled">
                                                            <label class="custom-control-label font-weight-bold" for="qrBorderEnabled">Enable Border</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Border Color</label>
                                                        <input type="color" wire:model="qrBorderColor" class="form-control form-control-color" id="qrBorderColor">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Width: {{ $qrBorderWidth }}px</label>
                                                        <input type="range" wire:model="qrBorderWidth" min="2" max="15" step="1" class="form-control-range custom-range" id="qrBorderWidth">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="font-weight-bold">Radius: {{ $qrBorderRadius }}px</label>
                                                        <input type="range" wire:model="qrBorderRadius" min="0" max="30" step="1" class="form-control-range custom-range" id="qrBorderRadius">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="action-buttons mt-4">
                                    <button type="button" wire:click="resetForm" class="btn btn-lg btn-outline-secondary btn-block">
                                        <i class="fas fa-undo mr-2"></i>Reset All
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="col-lg-5">
                        <div class="card card-success card-outline sticky-top" style="top: 20px; z-index: 1000;">
                            <div class="card-header bg-gradient-success">
                                <h3 class="card-title"><i class="fas fa-eye mr-2"></i>QR Code Preview</h3>
                            </div>
                            <div class="card-body text-center">
                                <div id="qr-code-container" class="qr-preview-box d-flex justify-content-center align-items-center mb-4" style="min-height: 320px;">
                                    <canvas id="qr-code-canvas" wire:ignore></canvas>
                                    <div id="qr-placeholder" class="text-muted">
                                        <i class="fas fa-qrcode fa-6x mb-3" style="opacity: 0.3;"></i>
                                        <p class="lead">Enter content to generate QR code</p>
                                    </div>
                                </div>
                                
                                <div id="download-buttons" class="download-section mt-3" style="display: none;">
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="button" id="download-png" class="btn btn-lg btn-success btn-block btn-gradient">
                                                <i class="fas fa-download mr-2"></i>PNG
                                            </button>
                                        </div>
                                        <div class="col-6">
                                            <button type="button" id="download-svg" class="btn btn-lg btn-info btn-block btn-gradient">
                                                <i class="fas fa-download mr-2"></i>SVG
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
    let qrCodeGenerated = false;
    
    document.addEventListener('DOMContentLoaded', function() {
        initQrGenerator();
    });
    
    document.addEventListener('livewire:load', function() {
        initQrGenerator();
    });
    
    function initQrGenerator() {
        // Watch for Livewire updates
        if (window.Livewire) {
            Livewire.hook('message.processed', (message, component) => {
                setTimeout(generateQRCode, 50);
            });
            
            // Also hook into element updates
            Livewire.hook('element.updated', (el, component) => {
                setTimeout(generateQRCode, 50);
            });
        }
        
        // Initial generation
        setTimeout(generateQRCode, 200);
    }
    
    // Also listen for input changes directly
    document.addEventListener('input', function(e) {
        if (e.target.closest('[wire\\:id]')) {
            setTimeout(generateQRCode, 350);
        }
    });
    
    document.addEventListener('change', function(e) {
        if (e.target.closest('[wire\\:id]')) {
            setTimeout(generateQRCode, 100);
        }
    });

    /**
     * Trim whitespace and transparent areas from an image
     * Returns a canvas with the trimmed image and its new dimensions
     */
    function trimImageWhitespace(img) {
        // Create a canvas to analyze the image
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const data = imageData.data;
        
        // Find the bounds of non-transparent/non-white content
        let top = canvas.height;
        let left = canvas.width;
        let right = 0;
        let bottom = 0;
        
        // Threshold for considering a pixel as "empty" (transparent or near-white)
        const alphaThreshold = 10; // Alpha below this is considered transparent
        const whiteThreshold = 250; // RGB values above this are considered white
        
        for (let y = 0; y < canvas.height; y++) {
            for (let x = 0; x < canvas.width; x++) {
                const idx = (y * canvas.width + x) * 4;
                const r = data[idx];
                const g = data[idx + 1];
                const b = data[idx + 2];
                const a = data[idx + 3];
                
                // Check if pixel is NOT transparent and NOT white
                const isOpaque = a > alphaThreshold;
                const isNotWhite = r < whiteThreshold || g < whiteThreshold || b < whiteThreshold;
                
                if (isOpaque && isNotWhite) {
                    if (x < left) left = x;
                    if (x > right) right = x;
                    if (y < top) top = y;
                    if (y > bottom) bottom = y;
                }
            }
        }
        
        // If no content found, return original image
        if (left >= right || top >= bottom) {
            return { img: img, width: img.width, height: img.height };
        }
        
        // Add a small margin (1px) to avoid cutting off edge pixels
        left = Math.max(0, left - 1);
        top = Math.max(0, top - 1);
        right = Math.min(canvas.width - 1, right + 1);
        bottom = Math.min(canvas.height - 1, bottom + 1);
        
        // Create trimmed canvas
        const trimmedWidth = right - left + 1;
        const trimmedHeight = bottom - top + 1;
        const trimmedCanvas = document.createElement('canvas');
        const trimmedCtx = trimmedCanvas.getContext('2d');
        trimmedCanvas.width = trimmedWidth;
        trimmedCanvas.height = trimmedHeight;
        
        // Draw only the trimmed portion
        trimmedCtx.drawImage(canvas, left, top, trimmedWidth, trimmedHeight, 0, 0, trimmedWidth, trimmedHeight);
        
        return { img: trimmedCanvas, width: trimmedWidth, height: trimmedHeight };
    }

    function generateQRCode() {
        const canvas = document.getElementById('qr-code-canvas');
        const placeholder = document.getElementById('qr-placeholder');
        const downloadButtons = document.getElementById('download-buttons');
        
        if (!canvas) return;

        // Get Livewire component data - specifically from the QR code generator component
        const qrComponent = document.getElementById('qr-code-generator-component');
        if (!qrComponent) {
            setTimeout(generateQRCode, 200);
            return;
        }
        
        const componentId = qrComponent.getAttribute('wire:id');
        const component = Livewire.find(componentId);
        
        if (!component) {
            setTimeout(generateQRCode, 200);
            return;
        }

        const data = component.get('qrCodeData');
        
        if (!data || data.trim() === '') {
            canvas.style.display = 'none';
            placeholder.style.display = 'block';
            downloadButtons.style.display = 'none';
            return;
        }

        const size = parseInt(component.get('size')) || 300;
        const foregroundColor = component.get('foregroundColor') || '#000000';
        const backgroundColor = component.get('backgroundColor') || '#ffffff';
        let errorCorrectionLevel = component.get('errorCorrectionLevel') || 'M';
        const margin = parseInt(component.get('margin')) || 4;
        const dotStyle = component.get('dotStyle') || 'square';
        const logoUrl = component.get('logoUrl');
        let logoSize = parseInt(component.get('logoSize')) || 20;

        // Border options
        const qrBorderEnabled = component.get('qrBorderEnabled') === true || component.get('qrBorderEnabled') === 'true' || component.get('qrBorderEnabled') === 1;
        const qrBorderColor = component.get('qrBorderColor') || '#000000';
        const qrBorderWidth = parseInt(component.get('qrBorderWidth')) || 4;
        const qrBorderRadius = parseInt(component.get('qrBorderRadius')) || 8;

        const logoBorderEnabled = component.get('logoBorderEnabled') === true || component.get('logoBorderEnabled') === 'true' || component.get('logoBorderEnabled') === 1;
        const logoBorderColor = component.get('logoBorderColor') || '#000000';
        const logoBorderWidth = parseInt(component.get('logoBorderWidth')) || 2;
        const logoBorderRadius = parseInt(component.get('logoBorderRadius')) || 4;

        // When logo is present, force high error correction and limit logo size for readability
        if (logoUrl) {
            errorCorrectionLevel = 'H'; // Force high error correction when logo is present
            logoSize = Math.min(logoSize, 30); // Cap logo size at 30% for readability
        }

        try {
            // Create QR code
            const qr = qrcode(0, errorCorrectionLevel);
            qr.addData(data);
            qr.make();

            // Calculate dimensions
            const moduleCount = qr.getModuleCount();
            const cellSize = Math.floor((size - margin * 2) / moduleCount);
            let actualSize = cellSize * moduleCount + margin * 2;

            // Add space for QR border if enabled
            let qrBorderOffset = 0;
            if (qrBorderEnabled) {
                qrBorderOffset = qrBorderWidth + 10;
                actualSize += qrBorderOffset * 2;
            }

            canvas.width = actualSize;
            canvas.height = actualSize;

            const ctx = canvas.getContext('2d');

            // Draw main background
            ctx.fillStyle = backgroundColor;
            ctx.fillRect(0, 0, actualSize, actualSize);

            // Draw QR border if enabled
            if (qrBorderEnabled) {
                ctx.strokeStyle = qrBorderColor;
                ctx.lineWidth = qrBorderWidth;
                roundRect(ctx, qrBorderOffset / 2, qrBorderOffset / 2, actualSize - qrBorderOffset, actualSize - qrBorderOffset, qrBorderRadius);
                ctx.stroke();
            }

            // Draw QR background area
            ctx.fillStyle = backgroundColor;
            if (qrBorderEnabled) {
                roundRect(ctx, qrBorderOffset, qrBorderOffset, actualSize - qrBorderOffset * 2, actualSize - qrBorderOffset * 2, 0);
                ctx.fill();
            }

            // Draw QR modules
            ctx.fillStyle = foregroundColor;
            const qrOffset = qrBorderEnabled ? qrBorderOffset : 0;

            for (let row = 0; row < moduleCount; row++) {
                for (let col = 0; col < moduleCount; col++) {
                    if (qr.isDark(row, col)) {
                        const x = qrOffset + margin + col * cellSize;
                        const y = qrOffset + margin + row * cellSize;

                        if (dotStyle === 'rounded') {
                            drawRoundedRect(ctx, x, y, cellSize, cellSize, cellSize * 0.3);
                        } else if (dotStyle === 'dots') {
                            ctx.beginPath();
                            ctx.arc(x + cellSize / 2, y + cellSize / 2, cellSize / 2, 0, Math.PI * 2);
                            ctx.fill();
                        } else {
                            ctx.fillRect(x, y, cellSize, cellSize);
                        }
                    }
                }
            }

            // Draw logo if exists
            if (logoUrl) {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = function() {
                    // Trim whitespace/transparent areas from the logo
                    const trimmedCanvas = trimImageWhitespace(img);
                    const trimmedImg = trimmedCanvas.img;
                    const trimmedWidth = trimmedCanvas.width;
                    const trimmedHeight = trimmedCanvas.height;
                    
                    const qrInnerSize = qrBorderEnabled ? actualSize - qrBorderOffset * 2 : actualSize;
                    const logoMaxSize = qrInnerSize * (logoSize / 100);
                    const aspectRatio = trimmedWidth / trimmedHeight;
                    let logoWidth, logoHeight;
                    
                    if (aspectRatio > 1) {
                        logoWidth = Math.min(trimmedWidth, logoMaxSize);
                        logoHeight = logoWidth / aspectRatio;
                    } else {
                        logoHeight = Math.min(trimmedHeight, logoMaxSize);
                        logoWidth = logoHeight * aspectRatio;
                    }
                    
                    // Calculate minimal padding for the logo
                    // Border will be drawn INSIDE this area to not increase total coverage
                    const totalPadding = logoBorderEnabled ? Math.max(logoBorderWidth + 1, 3) : 2;

                    // Calculate logo position centered within the QR code
                    const logoX = (actualSize - logoWidth) / 2;
                    const logoY = (actualSize - logoHeight) / 2;

                    // Background area coordinates (includes space for border)
                    const bgX = logoX - totalPadding;
                    const bgY = logoY - totalPadding;
                    const bgWidth = logoWidth + totalPadding * 2;
                    const bgHeight = logoHeight + totalPadding * 2;

                    // Draw white background for logo with rounded corners (tight fit)
                    ctx.fillStyle = backgroundColor;
                    roundRect(ctx, bgX, bgY, bgWidth, bgHeight, logoBorderRadius);
                    ctx.fill();

                    // Draw border INSIDE the background area to avoid increasing coverage
                    if (logoBorderEnabled) {
                        ctx.strokeStyle = logoBorderColor;
                        ctx.lineWidth = logoBorderWidth;
                        // Draw border slightly inside to keep it within the white area
                        const borderInset = logoBorderWidth / 2;
                        roundRect(ctx, bgX + borderInset, bgY + borderInset, bgWidth - borderInset * 2, bgHeight - borderInset * 2, Math.max(0, logoBorderRadius - borderInset));
                        ctx.stroke();
                    }

                    // Draw trimmed logo with tight fit (no extra margins)
                    ctx.drawImage(trimmedImg, logoX, logoY, logoWidth, logoHeight);
                };
                img.src = logoUrl;
            }

            // Show canvas, hide placeholder
            canvas.style.display = 'block';
            placeholder.style.display = 'none';
            downloadButtons.style.display = 'block';
            
            qrCodeGenerated = true;
        } catch (e) {
            console.error('Error generating QR code:', e);
            canvas.style.display = 'none';
            placeholder.style.display = 'block';
            downloadButtons.style.display = 'none';
        }
    }

    function drawRoundedRect(ctx, x, y, width, height, radius) {
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.lineTo(x + width - radius, y);
        ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
        ctx.lineTo(x + width, y + height - radius);
        ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
        ctx.lineTo(x + radius, y + height);
        ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
        ctx.lineTo(x, y + radius);
        ctx.quadraticCurveTo(x, y, x + radius, y);
        ctx.closePath();
        ctx.fill();
    }

    // Helper function for drawing rounded rectangle path (without fill)
    function roundRect(ctx, x, y, width, height, radius) {
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.lineTo(x + width - radius, y);
        ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
        ctx.lineTo(x + width, y + height - radius);
        ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
        ctx.lineTo(x + radius, y + height);
        ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
        ctx.lineTo(x, y + radius);
        ctx.quadraticCurveTo(x, y, x + radius, y);
        ctx.closePath();
    }

    // Download functions
    document.addEventListener('click', function(e) {
        if (e.target.id === 'download-png' || e.target.closest('#download-png')) {
            const canvas = document.getElementById('qr-code-canvas');
            if (canvas && canvas.style.display !== 'none') {
                const link = document.createElement('a');
                link.download = 'qrcode-' + Date.now() + '.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            }
        }

        if (e.target.id === 'download-svg' || e.target.closest('#download-svg')) {
            const canvas = document.getElementById('qr-code-canvas');
            if (canvas && canvas.style.display !== 'none') {
                const svgData = canvasToSVG(canvas);
                const blob = new Blob([svgData], { type: 'image/svg+xml' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.download = 'qrcode-' + Date.now() + '.svg';
                link.href = url;
                link.click();
                URL.revokeObjectURL(url);
            }
        }
    });

    function canvasToSVG(canvas) {
        const width = canvas.width;
        const height = canvas.height;
        const dataURL = canvas.toDataURL('image/png');
        
        var xmlDecl = '<' + '?' + 'xml version="1.0" encoding="UTF-8"' + '?' + '>';
        var svgOpen = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="' + width + '" height="' + height + '" viewBox="0 0 ' + width + ' ' + height + '">';
        var svgImage = '<image width="' + width + '" height="' + height + '" xlink:href="' + dataURL + '"/>';
        var svgClose = '</svg>';
        
        return xmlDecl + svgOpen + svgImage + svgClose;
    }
    
    // Update file input label
    document.addEventListener('change', function(e) {
        if (e.target.type === 'file') {
            const label = e.target.nextElementSibling;
            if (label && e.target.files.length > 0) {
                label.textContent = e.target.files[0].name;
            }
        }
    });
</script>
@endpush

@push('styles')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .bg-gradient-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
    }
    .btn-gradient {
        border: none;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }
    #download-png {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    #download-svg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .form-control-color {
        height: 45px;
        padding: 5px;
        cursor: pointer;
        border-radius: 8px;
    }
    .custom-range {
        height: 8px;
        border-radius: 4px;
    }
    #qr-code-canvas {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }
    .qr-preview-box {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 16px;
        padding: 30px;
        min-height: 320px;
    }
    .sticky-top {
        position: sticky;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border: none;
    }
    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }
    .card-header h3 {
        color: #fff;
        font-weight: 600;
    }
    .form-control-lg {
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 16px;
    }
    .form-control {
        border-radius: 8px;
    }
    .btn-lg {
        border-radius: 10px;
        padding: 12px 24px;
    }
    .input-section, .design-options, .logo-upload, .action-buttons {
        animation: fadeIn 0.3s ease;
    }
    @@keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .logo-preview {
        display: flex;
        align-items: center;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .custom-file-label {
        border-radius: 8px;
    }
    .custom-switch .custom-control-label {
        cursor: pointer;
    }
</style>
@endpush
