<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Variant;
use App\Models\Design;
use App\Services\PricingService;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class DesignerController extends Controller
{
    protected $pricingService;

    public function __construct(PricingService $pricingService)
    {
        $this->pricingService = $pricingService;
    }

    public function index()
    {
        // Show designer landing page with available products
        $customizableProducts = \App\Models\Product::with(['variants', 'images'])
            ->where('is_customizable', true)
            ->active()
            ->take(6)
            ->get();

        return view('designer.index', compact('customizableProducts'));
    }

    public function create(Variant $variant)
    {
        $variant->load(['product.images']);
        
        // Get pricing rule for calculations
        $pricingRule = $this->pricingService->getActivePricingRule();
        
        return view('designer.create', compact('variant', 'pricingRule'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:variants,id',
            'canvas_data' => 'required|json',
            'side' => 'required|in:front,back',
            'width_mm' => 'required|numeric|min:1',
            'height_mm' => 'required|numeric|min:1',
            'area_cm2' => 'required|numeric|min:0.1',
            'preview_image' => 'required|string', // base64 image
        ]);

        // Save design
        $design = Design::create([
            'user_id' => auth()->id(),
            'variant_id' => $request->variant_id,
            'canvas_data' => $request->canvas_data,
            'side' => $request->side,
            'width_mm' => $request->width_mm,
            'height_mm' => $request->height_mm,
            'area_cm2' => $request->area_cm2,
            'dpi_min' => $request->dpi_min ?? 150,
        ]);

        // Save preview image
        if ($request->preview_image) {
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->preview_image));
            $filename = 'designs/preview_' . $design->id . '.png';
            Storage::disk('public')->put($filename, $imageData);
            $design->update(['preview_path' => $filename]);
        }

        return response()->json([
            'success' => true,
            'design_id' => $design->id,
            'message' => 'Desain berhasil disimpan!'
        ]);
    }

    public function calculatePricing(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:variants,id',
            'area_cm2' => 'required|numeric|min:0',
            'options' => 'array',
        ]);

        $variant = Variant::findOrFail($request->variant_id);
        
        // Create temporary design for pricing calculation
        $tempDesign = new Design([
            'area_cm2' => $request->area_cm2,
        ]);

        $pricing = $this->pricingService->calculateItemPrice(
            $variant,
            $tempDesign,
            $request->options ?? []
        );

        return response()->json([
            'success' => true,
            'pricing' => $pricing,
            'formatted' => [
                'base_price' => 'Rp ' . number_format($pricing['base_price'], 0, ',', '.'),
                'print_cost' => 'Rp ' . number_format($pricing['print_cost'], 0, ',', '.'),
                'process_fee' => 'Rp ' . number_format($pricing['process_fee'], 0, ',', '.'),
                'size_surcharge' => 'Rp ' . number_format($pricing['size_surcharge'], 0, ',', '.'),
                'options_fee' => 'Rp ' . number_format($pricing['options_fee'], 0, ',', '.'),
                'subtotal' => 'Rp ' . number_format($pricing['subtotal'], 0, ',', '.'),
            ]
        ]);
    }
}
