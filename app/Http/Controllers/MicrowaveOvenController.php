<?php

namespace App\Http\Controllers;

use App\Services\ApplianceCatalogService;
use Illuminate\Http\Request;

class MicrowaveOvenController extends Controller
{
    /**
     * Display the main Microwave Oven Service & Repair category page.
     */
    public function index()
    {
        $brands = ApplianceCatalogService::getMicrowaveBrands();

        $services = [
            [
                'title' => 'Microwave Oven Repair',
                'description' => 'Comprehensive troubleshooting for magnetrons, high-voltage diodes, transformers, and electronic inverter boards to restore safe and uniform heating.',
                'icon' => 'fas fa-tools',
                'cta_text' => 'Book Repair',
            ],
            [
                'title' => 'Microwave Oven Maintenance',
                'description' => 'Preventive inspection, radiation leakage measurement, waveguide cavity de-carbonization, and thermal protection checks to extend appliance lifespan.',
                'icon' => 'fas fa-shield-alt',
                'cta_text' => 'Schedule Service',
            ],
            [
                'title' => 'Microwave Oven Installation',
                'description' => 'Safe countertop setup, built-in cabinetry integration with recommended ventilation clearances, and dedicated electrical circuit testing.',
                'icon' => 'fas fa-plug',
                'cta_text' => 'Request Install',
            ],
            [
                'title' => 'Microwave Heating Problem',
                'description' => 'Specialized diagnostics for microwaves that turn on and count down but leave food cold. We test high-voltage loops and magnetron emissions.',
                'icon' => 'fas fa-fire',
                'cta_text' => 'Fix Heating',
            ],
            [
                'title' => 'Microwave Not Turning On',
                'description' => 'Rapid diagnosis of dead units, blown main ceramic fuses, burned thermal switches, and motherboard low-voltage power supply faults.',
                'icon' => 'fas fa-power-off',
                'cta_text' => 'Resolve Power',
            ],
            [
                'title' => 'Microwave Door Problem',
                'description' => 'Repair of stuck door hooks, worn latch micro-switches, and misaligned hinges to ensure tight cavity sealing and prevent radiation leakage.',
                'icon' => 'fas fa-door-open',
                'cta_text' => 'Fix Door Latch',
            ],
            [
                'title' => 'Microwave Power Problem',
                'description' => 'Resolution of tripped home MCB breakers, electrical buzzing, burning smells, and voltage surge damage with surge protection parts.',
                'icon' => 'fas fa-bolt',
                'cta_text' => 'Diagnose Circuit',
            ],
            [
                'title' => 'Microwave Control Panel Problem',
                'description' => 'Repair of unresponsive touch membranes, skipping rotary jog dials, frozen displays, and erratic beeping on front control interfaces.',
                'icon' => 'fas fa-sliders-h',
                'cta_text' => 'Repair Keypad',
            ],
        ];

        $faqs = [
            [
                'q' => 'How often should a microwave oven be serviced?',
                'a' => 'A microwave oven should undergo a safety and performance check every 12 to 18 months. Regular servicing verifies that the door safety interlock switches form a tight seal to prevent microwave leakage, the cooling blower is free of grease, and the mica waveguide cover is clean of food splatters.',
            ],
            [
                'q' => 'Why is my microwave oven not heating?',
                'a' => 'When a microwave runs but fails to heat, the most common causes are a blown high-voltage diode, a shorted high-voltage capacitor, an open thermal safety switch, or a deteriorated magnetron tube. Because high-voltage circuits retain electrical charge even when unplugged, diagnosis should always be performed by a trained technician.',
            ],
            [
                'q' => 'Why is my microwave not turning on?',
                'a' => 'Check the household MCB first. If your microwave shows no interior light or display at all, other common causes are a blown internal ceramic line fuse, often caused by a misaligned door micro-switch, or a failed power supply on the main PCB. Those need a technician, because the oven holds high voltage even when unplugged.',
            ],
            [
                'q' => 'Why is my microwave making unusual noises?',
                'a' => 'Loud buzzing or grinding noises usually indicate high-voltage transformer vibration, cooling fan motor bearing wear, or a struggling turntable drive motor. Crackling or popping noises signify electrical arcing near the mica waveguide plate, which requires immediate attention.',
            ],
            [
                'q' => 'Why is my microwave door not working properly?',
                'a' => 'Microwave doors rely on primary, secondary, and monitor micro-switches connected to physical spring-loaded latch hooks. If a hook chips, a spring fatigues, or the micro-switch sticks, the door may not latch or the microwave may refuse to initiate cooking for safety reasons.',
            ],
            [
                'q' => 'Does EssenTechs service different microwave oven brands?',
                'a' => 'Yes. EssenTechs services microwave ovens from many brands, including Samsung, LG, IFB, Electrolux, Bosch, Godrej, Onida, Whirlpool, Panasonic, Videocon, Sanyo, Siemens, Prestige, Haier, and Morphy Richards. We repair solo, grill, and convection models.',
            ],
            [
                'q' => 'How can I book microwave oven service?',
                'a' => 'Call or WhatsApp +91 97467 00889 with your microwave\'s brand, model, problem and area, or use our contact page. We call you back during opening hours.',
            ],
            [
                'q' => 'Is it safe to use a microwave that sparks?',
                'a' => 'No. Switch it off at the mains and stop using it. Sparks or crackling usually mean arcing near the waveguide cover, often from food splatter or a damaged cover, and it can get worse. If you smell burning or the MCB trips, don\'t restart it; call a technician.',
            ],
            [
                'q' => 'Do you repair microwaves at home?',
                'a' => 'Yes. The technician comes to your home, diagnoses the oven on site and repairs it there. Keep the brand and model ready when you book, and tell us what happens when you switch it on: no power, no heat, sparks or noise.',
            ],
            [
                'q' => 'How much does microwave oven repair cost in Kochi?',
                'a' => 'It depends on the fault and the part, such as a fuse, door switch, touch panel or magnetron. The technician checks the oven first and gives you a quote before the repair starts.',
            ],
        ];

        return view('services.microwave.index', compact('brands', 'services', 'faqs'));
    }

    /**
     * Display a specific brand page under Microwave Oven.
     */
    public function showBrand(string $brand)
    {
        $brands = ApplianceCatalogService::getMicrowaveBrands();
        $brandKey = strtolower(trim($brand));

        if (!array_key_exists($brandKey, $brands)) {
            abort(404);
        }

        $brandData = $brands[$brandKey];

        // Other brands for internal linking
        $otherBrands = array_filter($brands, fn($k) => $k !== $brandKey, ARRAY_FILTER_USE_KEY);

        return view('services.microwave.brand', compact('brandData', 'otherBrands'));
    }
}
