<?php

namespace App\Http\Controllers;

use App\Services\ApplianceCatalogService;
use Illuminate\Http\Request;

class WashingMachineController extends Controller
{
    /**
     * Display the main Washing Machine Repair category page.
     */
    public function index()
    {
        $services = ApplianceCatalogService::getWashingMachineServices();
        $problems = ApplianceCatalogService::getWashingMachineProblems();
        $brands = ApplianceCatalogService::getWashingMachineBrands();

        $metaTitle = 'Washing Machine Repair & Service in Kochi | EssenTechs';
        $metaDescription = 'Professional washing machine repair and service in Kochi, Kakkanad and Ernakulam for drainage, spinning, water leakage, vibration, door and other common washing machine problems.';
        $canonical = url('/washing-machine-repair-service-kochi');

        $faqs = [
            [
                'q' => 'Why is my washing machine not spinning or extracting water?',
                'a' => 'Common causes include a worn drive belt, motor capacitor breakdown, worn direct-drive motor hall sensors, or an unlevel load triggering a safety unbalance (UE) switch error.',
            ],
            [
                'q' => 'Why is my washing machine not draining water?',
                'a' => 'Drainage failure (error codes OE, 5E, E20) is usually caused by coins, safety pins, or lint clogging the bottom drain pump filter, or a burnt magnetic drain pump motor. Switch off and unplug the machine, then book a visit; don\'t open the pump housing while it holds water.',
            ],
            [
                'q' => 'What causes my washing machine to vibrate and make banging noises during spin cycles?',
                'a' => 'Excessive vibration is typically caused by worn hydraulic tub shock absorbers, detached stabilizer springs, or degraded stainless-steel drum bearings and spider arm assemblies.',
            ],
            [
                'q' => 'Why is water leaking from my front-load washing machine?',
                'a' => 'Water leakage from the front is commonly due to a torn or mouldy silicone door rubber gasket (boot bellow), an unseated dispenser drawer, or loose internal hose clamps.',
            ],
            [
                'q' => 'Do you service both front-load and top-load washing machines?',
                'a' => 'Yes. EssenTechs provides component-level repair for front-load, top-load, and semi-automatic washing machines across all leading brands including IFB, LG, Samsung, Bosch, and Whirlpool.',
            ],
            [
                'q' => 'Does EssenTechs service all major washing machine brands in Kochi?',
                'a' => 'Yes, for the brands listed on this page, including Samsung, LG, IFB, Whirlpool and Bosch, in front-load, top-load and semi-automatic models. EssenTechs is independent and is not an authorised service centre for these brands.',
            ],
            [
                'q' => 'How can I book washing machine repair in Kochi?',
                'a' => 'Call or WhatsApp +91 97467 00889 with your machine\'s brand, model, problem and area, or use our contact page. We call you back during opening hours.',
            ],
            [
                'q' => 'What is the price of washing machine repair in Kochi?',
                'a' => 'It depends on the fault and the part. After inspecting the machine, the technician gives a clear estimate covering any parts needed, such as a pump, belt, seal or valve, before work begins.',
            ],
            [
                'q' => 'What should I do before the technician arrives?',
                'a' => 'Note the brand, model and any error code on the display. If the machine is leaking or smells burnt, switch it off, unplug it and close the water inlet tap. Clear space around the machine so the technician can move it and reach the back panel.',
            ],
        ];

        return view('services.washing-machine.index', compact('services', 'problems', 'brands', 'metaTitle', 'metaDescription', 'canonical', 'faqs'));
    }

    /**
     * Display a specific brand page under Washing Machine.
     */
    public function showBrand(string $brand)
    {
        $brands = ApplianceCatalogService::getWashingMachineBrands();
        $brandKey = strtolower(trim($brand));

        if (!array_key_exists($brandKey, $brands)) {
            abort(404);
        }

        $brandData = $brands[$brandKey];

        // Other brands for internal linking
        $otherBrands = array_filter($brands, fn($k) => $k !== $brandKey, ARRAY_FILTER_USE_KEY);

        return view('services.washing-machine.brand', compact('brandData', 'otherBrands'));
    }
}
