@extends('layouts.app')

@section('title', 'Designer Canvas - ' . $variant->product->name)
@section('description', 'Desain kaos custom dengan canvas profesional. Real-time pricing dan preview mockup.')

@push('styles')
<!-- Fabric.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>
<style>
    .canvas-container {
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        background: #f9fafb;
    }
    
    .tool-btn {
        @apply btn btn-sm btn-outline border-gray-300 hover:border-brand-red hover:bg-brand-red hover:text-white transition-all duration-200;
    }
    
    .tool-btn.active {
        @apply bg-brand-red text-white border-brand-red;
    }
    
    .pricing-card {
        @apply bg-white border border-gray-200 rounded-lg p-4 shadow-sm;
    }
    
    .safe-area-overlay {
        position: absolute;
        border: 2px dashed #ef4444;
        background: rgba(239, 68, 68, 0.1);
        pointer-events: none;
        z-index: 10;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50" x-data="designerApp()">
    <!-- Header -->
    <div class="bg-white border-b sticky top-16 z-40">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('designer.index') }}" class="btn btn-sm btn-ghost">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Kembali
                    </a>
                    <div>
                        <h1 class="text-xl font-bold font-jp">{{ $variant->product->name }}</h1>
                        <p class="text-sm text-gray-600">{{ $variant->color }} - {{ $variant->size }}</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button @click="saveDesign()" class="btn btn-sm btn-primary bg-brand-red border-brand-red hover:bg-red-600">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Simpan Desain
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-6">
        <div class="grid lg:grid-cols-4 gap-6">
            <!-- Tools Panel -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                    <h3 class="font-bold font-jp mb-4">Tools</h3>
                    
                    <!-- Text Tools -->
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Text</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <button @click="addText()" class="tool-btn">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                Text
                            </button>
                            <button @click="addHeading()" class="tool-btn">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Heading
                            </button>
                        </div>
                    </div>
                    
                    <!-- Shape Tools -->
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Shapes</h4>
                        <div class="grid grid-cols-2 gap-2">
                            <button @click="addRectangle()" class="tool-btn">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                </svg>
                                Rectangle
                            </button>
                            <button @click="addCircle()" class="tool-btn">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                </svg>
                                Circle
                            </button>
                        </div>
                    </div>
                    
                    <!-- Upload -->
                    <div class="mb-6">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Upload</h4>
                        <input type="file" @change="uploadImage($event)" accept="image/*" class="file-input file-input-bordered file-input-sm w-full">
                        <p class="text-xs text-gray-500 mt-1">PNG, JPG, SVG (max 15MB)</p>
                    </div>
                    
                    <!-- Actions -->
                    <div class="space-y-2">
                        <button @click="deleteSelected()" class="btn btn-sm btn-error w-full">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete
                        </button>
                        <button @click="clearCanvas()" class="btn btn-sm btn-outline w-full">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Clear All
                        </button>
                    </div>
                </div>
                
                <!-- Properties Panel -->
                <div class="bg-white rounded-lg shadow-sm p-4" x-show="selectedObject">
                    <h3 class="font-bold font-jp mb-4">Properties</h3>
                    
                    <div class="space-y-4">
                        <!-- Color -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                            <input type="color" @change="updateObjectProperty('fill', $event.target.value)" 
                                   class="w-full h-10 rounded border border-gray-300">
                        </div>
                        
                        <!-- Font Size (for text) -->
                        <div x-show="selectedObject && selectedObject.type === 'text'">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Font Size</label>
                            <input type="range" min="12" max="72" @input="updateObjectProperty('fontSize', $event.target.value)"
                                   class="range range-sm range-primary">
                        </div>
                        
                        <!-- Opacity -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Opacity</label>
                            <input type="range" min="0" max="1" step="0.1" @input="updateObjectProperty('opacity', $event.target.value)"
                                   class="range range-sm range-primary">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Canvas Area -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <!-- Canvas Tabs -->
                    <div class="tabs tabs-bordered mb-6">
                        <a class="tab" :class="{'tab-active': currentSide === 'front'}" @click="switchSide('front')">
                            Depan
                        </a>
                        <a class="tab" :class="{'tab-active': currentSide === 'back'}" @click="switchSide('back')">
                            Belakang
                        </a>
                    </div>
                    
                    <!-- Canvas Container -->
                    <div class="flex justify-center">
                        <div class="relative">
                            <canvas id="designCanvas" width="400" height="500"></canvas>
                            <!-- Safe Area Overlay -->
                            <div class="safe-area-overlay" style="top: 50px; left: 50px; width: 300px; height: 400px;"></div>
                        </div>
                    </div>
                    
                    <!-- Canvas Controls -->
                    <div class="flex justify-center space-x-4 mt-6">
                        <button @click="zoomIn()" class="btn btn-sm btn-outline">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                            </svg>
                        </button>
                        <button @click="zoomOut()" class="btn btn-sm btn-outline">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"></path>
                            </svg>
                        </button>
                        <button @click="resetZoom()" class="btn btn-sm btn-outline">Reset</button>
                    </div>
                </div>
            </div>
            
            <!-- Pricing Panel -->
            <div class="lg:col-span-1">
                <div class="pricing-card mb-6">
                    <h3 class="font-bold font-jp mb-4">Real-time Pricing</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Base Price:</span>
                            <span class="font-semibold" x-text="formatPrice(pricing.base_price)"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Print Cost:</span>
                            <span class="font-semibold" x-text="formatPrice(pricing.print_cost)"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-600">Process Fee:</span>
                            <span class="font-semibold" x-text="formatPrice(pricing.process_fee)"></span>
                        </div>
                        <div class="flex justify-between" x-show="pricing.size_surcharge > 0">
                            <span class="text-sm text-gray-600">Size Surcharge:</span>
                            <span class="font-semibold" x-text="formatPrice(pricing.size_surcharge)"></span>
                        </div>
                        <div class="flex justify-between" x-show="pricing.options_fee > 0">
                            <span class="text-sm text-gray-600">Options:</span>
                            <span class="font-semibold" x-text="formatPrice(pricing.options_fee)"></span>
                        </div>
                        <hr>
                        <div class="flex justify-between text-lg font-bold text-brand-red">
                            <span>Total:</span>
                            <span x-text="formatPrice(pricing.subtotal)"></span>
                        </div>
                    </div>
                    
                    <!-- Options -->
                    <div class="mt-6">
                        <h4 class="font-semibold mb-3">Options</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" @change="updateOptions('rush', $event.target.checked)" class="checkbox checkbox-sm checkbox-primary mr-2">
                                <span class="text-sm">Rush Order (+Rp 15.000)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" @change="updateOptions('metallic', $event.target.checked)" class="checkbox checkbox-sm checkbox-primary mr-2">
                                <span class="text-sm">Metallic Ink (+Rp 10.000)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" @change="updateOptions('glow', $event.target.checked)" class="checkbox checkbox-sm checkbox-primary mr-2">
                                <span class="text-sm">Glow in Dark (+Rp 12.000)</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Add to Cart -->
                    <button @click="addToCart()" class="btn btn-primary bg-brand-red border-brand-red hover:bg-red-600 w-full mt-6">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
                        </svg>
                        Add to Cart
                    </button>
                </div>
                
                <!-- Design Info -->
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="font-bold font-jp mb-4">Design Info</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Print Area:</span>
                            <span x-text="designInfo.area_cm2 + ' cm²'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Dimensions:</span>
                            <span x-text="designInfo.width_mm + ' × ' + designInfo.height_mm + ' mm'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Min DPI:</span>
                            <span x-text="designInfo.dpi_min" :class="{'text-red-500': designInfo.dpi_min < 150}"></span>
                        </div>
                    </div>
                    
                    <!-- DPI Warning -->
                    <div x-show="designInfo.dpi_min < 150" class="alert alert-warning mt-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <span class="text-xs">DPI rendah! Hasil cetak mungkin kurang tajam.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function designerApp() {
    return {
        canvas: null,
        currentSide: 'front',
        selectedObject: null,
        pricing: {
            base_price: {{ $variant->base_price }},
            print_cost: 0,
            process_fee: 0,
            size_surcharge: 0,
            options_fee: 0,
            subtotal: {{ $variant->base_price }}
        },
        options: {
            rush: false,
            metallic: false,
            glow: false
        },
        designInfo: {
            area_cm2: 0,
            width_mm: 0,
            height_mm: 0,
            dpi_min: 300
        },
        
        init() {
            this.initCanvas();
            this.calculatePricing();
        },
        
        initCanvas() {
            this.canvas = new fabric.Canvas('designCanvas', {
                backgroundColor: '#ffffff',
                selection: true
            });
            
            // Canvas events
            this.canvas.on('selection:created', (e) => {
                this.selectedObject = e.selected[0];
            });
            
            this.canvas.on('selection:updated', (e) => {
                this.selectedObject = e.selected[0];
            });
            
            this.canvas.on('selection:cleared', () => {
                this.selectedObject = null;
            });
            
            this.canvas.on('object:modified', () => {
                this.updateDesignInfo();
                this.calculatePricing();
            });
        },
        
        addText() {
            const text = new fabric.Text('Your Text Here', {
                left: 100,
                top: 100,
                fontFamily: 'Noto Sans JP',
                fontSize: 24,
                fill: '#000000'
            });
            this.canvas.add(text);
            this.canvas.setActiveObject(text);
        },
        
        addHeading() {
            const text = new fabric.Text('Heading Text', {
                left: 100,
                top: 100,
                fontFamily: 'Kosugi Maru',
                fontSize: 36,
                fontWeight: 'bold',
                fill: '#ef4444'
            });
            this.canvas.add(text);
            this.canvas.setActiveObject(text);
        },
        
        addRectangle() {
            const rect = new fabric.Rect({
                left: 100,
                top: 100,
                width: 100,
                height: 100,
                fill: '#ef4444',
                stroke: '#000000',
                strokeWidth: 0
            });
            this.canvas.add(rect);
            this.canvas.setActiveObject(rect);
        },
        
        addCircle() {
            const circle = new fabric.Circle({
                left: 100,
                top: 100,
                radius: 50,
                fill: '#ef4444',
                stroke: '#000000',
                strokeWidth: 0
            });
            this.canvas.add(circle);
            this.canvas.setActiveObject(circle);
        },
        
        uploadImage(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            const reader = new FileReader();
            reader.onload = (e) => {
                fabric.Image.fromURL(e.target.result, (img) => {
                    img.scale(0.5);
                    img.set({
                        left: 100,
                        top: 100
                    });
                    this.canvas.add(img);
                    this.canvas.setActiveObject(img);
                });
            };
            reader.readAsDataURL(file);
        },
        
        deleteSelected() {
            const activeObject = this.canvas.getActiveObject();
            if (activeObject) {
                this.canvas.remove(activeObject);
                this.updateDesignInfo();
                this.calculatePricing();
            }
        },
        
        clearCanvas() {
            this.canvas.clear();
            this.canvas.backgroundColor = '#ffffff';
            this.updateDesignInfo();
            this.calculatePricing();
        },
        
        updateObjectProperty(property, value) {
            const activeObject = this.canvas.getActiveObject();
            if (activeObject) {
                activeObject.set(property, value);
                this.canvas.renderAll();
            }
        },
        
        switchSide(side) {
            this.currentSide = side;
            // In a real implementation, you would save current canvas state
            // and load the canvas state for the selected side
        },
        
        zoomIn() {
            const zoom = this.canvas.getZoom();
            this.canvas.setZoom(zoom * 1.1);
        },
        
        zoomOut() {
            const zoom = this.canvas.getZoom();
            this.canvas.setZoom(zoom * 0.9);
        },
        
        resetZoom() {
            this.canvas.setZoom(1);
            this.canvas.viewportCenterObject();
        },
        
        updateDesignInfo() {
            const objects = this.canvas.getObjects();
            if (objects.length === 0) {
                this.designInfo = {
                    area_cm2: 0,
                    width_mm: 0,
                    height_mm: 0,
                    dpi_min: 300
                };
                return;
            }
            
            // Calculate bounding box of all objects
            const group = new fabric.Group(objects, { canvas: this.canvas });
            const bounds = group.getBoundingRect();
            
            // Convert pixels to mm (assuming 300 DPI)
            const pxToMm = 25.4 / 300;
            const width_mm = Math.round(bounds.width * pxToMm);
            const height_mm = Math.round(bounds.height * pxToMm);
            const area_cm2 = Math.round((width_mm * height_mm) / 100 * 100) / 100;
            
            this.designInfo = {
                area_cm2: area_cm2,
                width_mm: width_mm,
                height_mm: height_mm,
                dpi_min: 300 // Simplified calculation
            };
        },
        
        updateOptions(option, checked) {
            this.options[option] = checked;
            this.calculatePricing();
        },
        
        async calculatePricing() {
            try {
                const response = await fetch('{{ route("designer.pricing") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.Laravel.csrfToken
                    },
                    body: JSON.stringify({
                        variant_id: {{ $variant->id }},
                        area_cm2: this.designInfo.area_cm2,
                        options: this.options
                    })
                });
                
                const data = await response.json();
                if (data.success) {
                    this.pricing = data.pricing;
                }
            } catch (error) {
                console.error('Pricing calculation error:', error);
            }
        },
        
        async saveDesign() {
            const canvasData = JSON.stringify(this.canvas.toJSON());
            const previewImage = this.canvas.toDataURL('image/png');
            
            try {
                const response = await fetch('{{ route("designer.save") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.Laravel.csrfToken
                    },
                    body: JSON.stringify({
                        variant_id: {{ $variant->id }},
                        canvas_data: canvasData,
                        side: this.currentSide,
                        width_mm: this.designInfo.width_mm,
                        height_mm: this.designInfo.height_mm,
                        area_cm2: this.designInfo.area_cm2,
                        preview_image: previewImage
                    })
                });
                
                const data = await response.json();
                if (data.success) {
                    showToast('Desain berhasil disimpan!', 'success');
                } else {
                    showToast('Gagal menyimpan desain', 'error');
                }
            } catch (error) {
                console.error('Save design error:', error);
                showToast('Terjadi kesalahan', 'error');
            }
        },
        
        addToCart() {
            // Implementation for adding to cart
            showToast('Fitur keranjang akan segera tersedia!', 'info');
        },
        
        formatPrice(price) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
        }
    }
}
</script>
@endpush
