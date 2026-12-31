<?php

namespace App\Http\Controllers;

use App\Services\ApplianceCatalogService;
use Illuminate\Http\Request;

class RefrigeratorController extends Controller
{
    /**
     * Display the main Refrigerator & Fridge Repair category page.
     */
    public function index()
    {
        $services = ApplianceCatalogService::getRefrigeratorServices();
        $problems = ApplianceCatalogService::getRefrigeratorProblems();
        $brands = ApplianceCatalogService::getRefrigeratorBrands();

        $metaTitle = 'Fridge Repair & Refrigerator Service in Kochi | EssenTechs';
        $metaDescription = 'Professional refrigerator and fridge repair service in Kochi, Kakkanad and Ernakulam for cooling problems, water leakage, freezer issues, unusual noise and other common refrigerator faults.';
        $canonical = url('/refrigerator-repair-service-kochi');

        $faqs = [
            [
                'q' => 'Why is my refrigerator running but not cooling properly?',
                'a' => 'Common causes include frost-choked evaporator coils due to a defective defrost timer or bimetal thermostat, low R600a/R134a refrigerant charge from a pinhole leak, or a faulty inverter compressor relay.',
            ],
            [
                'q' => 'Why is water leaking from my refrigerator?',
                'a' => 'Usually a blocked defrost drain. Ice and food bits clog the drain hole at the back of the fridge section, so water pools under the crisper or on the floor. The technician flushes the drain line and checks the drain pan.',
            ],
            [
                'q' => 'Why is my refrigerator making loud clicking or buzzing noises?',
                'a' => 'Clicking noises every few minutes are usually caused by an overload protector tripping on the compressor start relay. Buzzing or vibrating sounds often indicate a worn evaporator fan motor or loose compressor mounting pads.',
            ],
            [
                'q' => 'How often should a refrigerator be serviced in Kochi?',
                'a' => 'We recommend professional maintenance once every 12 months. This includes vacuuming dust from the condenser coils, clearing the defrost drain weep tube, checking door seal airtightness, and inspecting refrigerant operating pressures.',
            ],
            [
                'q' => 'Does EssenTechs service all major refrigerator brands?',
                'a' => 'Yes. EssenTechs services all major refrigerator brands including Samsung, LG, Whirlpool, Godrej, Haier, Panasonic, IFB, Bosch, Electrolux, Hitachi, Voltas Beko, Videocon, Kelvinator, Siemens, and Onida.',
            ],
            [
                'q' => 'Do you service double door, side-by-side, and inverter refrigerators?',
                'a' => 'Yes. We repair single door, double door, triple door, French door and side-by-side refrigerators, including inverter and frost-free models.',
            ],
            [
                'q' => 'How can I book refrigerator service in Kochi?',
                'a' => 'Call or WhatsApp +91 97467 00889 with your fridge\'s brand, model, problem and area, or use our contact page. We call you back during opening hours.',
            ],
            [
                'q' => 'Is the food safe if my fridge has stopped cooling?',
                'a' => 'Only while it is still cold. Keep the door closed as much as possible to hold the cold in. Move milk, meat and fish to another fridge or a box with ice if you can, and throw away perishable food that has turned warm or smells off. Then book a repair to find the cause.',
            ],
            [
                'q' => 'Do you do fridge gas filling with R600a and R134a?',
                'a' => 'Yes. Our technicians refill R600a and R134a, the refrigerants used in most home fridges. Low gas almost always means a leak, so the leak is traced and repaired first, then the system is refilled and the cooling is checked before the technician leaves.',
            ],
            [
                'q' => 'How much does fridge repair cost in Kochi?',
                'a' => 'It depends on the fault, the type of fridge and any parts needed. The technician inspects the fridge first, then gives you a clear quote for parts or gas filling before any work starts.',
            ],
        ];

        return view('services.refrigerator.index', compact('services', 'problems', 'brands', 'metaTitle', 'metaDescription', 'canonical', 'faqs'));
    }

    /**
     * Display a specific brand page under Refrigerator.
     */
    public function showBrand(string $brand)
    {
        $brands = ApplianceCatalogService::getRefrigeratorBrands();
        $brandKey = strtolower(trim($brand));

        if (!array_key_exists($brandKey, $brands)) {
            abort(404);
        }

        $brandData = $brands[$brandKey];

        // Other brands for internal linking
        $otherBrands = array_filter($brands, fn($k) => $k !== $brandKey, ARRAY_FILTER_USE_KEY);

        return view('services.refrigerator.brand', compact('brandData', 'otherBrands'));
    }
}
