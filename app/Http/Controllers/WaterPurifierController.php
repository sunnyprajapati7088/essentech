<?php

namespace App\Http\Controllers;

use App\Services\ApplianceCatalogService;
use Illuminate\Http\Request;

class WaterPurifierController extends Controller
{
    public function index()
    {
        $services = ApplianceCatalogService::getWaterPurifierServices();
        $brands = ApplianceCatalogService::getWaterPurifierBrands();

        $metaTitle = 'Water Purifier Service & RO Repair in Kochi | EssenTechs';
        $metaDescription = 'Trusted RO service and water purifier repair in Kochi, Kakkanad, and Ernakulam by EssenTechs. Membrane replacement, booster pump repair, UV lamp fix, and TDS balancing.';
        $canonical = url('/water-purifier');

        $faqs = [
            [
                'q' => 'How often should RO water purifier filters be replaced in Kochi?',
                'a' => 'Typically, the sediment pre-filter every 3 to 6 months, the carbon filter every 6 to 12 months and the RO membrane every 1 to 2 years. Hard borewell water, high TDS and heavy use can shorten these. Always follow your purifier maker\'s manual.',
            ],
            [
                'q' => 'Why is my RO water purifier producing very little water or taking too long to fill?',
                'a' => 'Low pure water output is usually caused by choked pre-filters, a depleted RO membrane, or a weak 24V booster pump unable to generate the 60-80 PSI pressure required for reverse osmosis.',
            ],
            [
                'q' => 'Do you service Kent, Aquaguard, Pureit, and Livpure water purifiers?',
                'a' => 'Yes. EssenTechs services all major RO, UV, and UF water purifier brands including Kent, Eureka Forbes Aquaguard, Hindustan Unilever Pureit, Livpure, Blue Star, and AO Smith.',
            ],
            [
                'q' => 'Do your technicians check the TDS and mineral balance during service?',
                'a' => 'Yes. Every service includes a digital TDS test of both the raw input water and the purified output water, so you can see how well the purifier is working.',
            ],
            [
                'q' => 'What does an RO purifier service include?',
                'a' => 'A standard visit includes a digital TDS test of your raw and purified water, a check of the pre-filters, carbon filter and RO membrane, and a look at the pump, UV lamp, float valve and pipes for leaks.',
            ],
            [
                'q' => 'Do you service UV and UF purifiers as well as RO?',
                'a' => 'Yes. We service RO, UV and UF purifiers, and combined RO plus UV models, from brands including Kent, Aquaguard, Pureit, Livpure, Blue Star, AO Smith and Havells. EssenTechs is independent and not an authorised service centre for these brands.',
            ],
            [
                'q' => 'How much does water purifier service cost in Kochi?',
                'a' => 'It depends on the purifier and which parts need changing, such as the water filters, RO membrane, pump or UV lamp. The technician checks the purifier first and tells you the price before any part is changed.',
            ],
        ];

        return view('services.water-purifier.index', compact('services', 'brands', 'metaTitle', 'metaDescription', 'canonical', 'faqs'));
    }
}
