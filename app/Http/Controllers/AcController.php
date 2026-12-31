<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Services\ApplianceCatalogService;
use Illuminate\Http\Request;

class AcController extends Controller
{
    /**
     * Display the main AC Service & Repair category page.
     */
    public function index()
    {
        $brands = ApplianceCatalogService::getAcBrands();
        $services = ApplianceCatalogService::getAcServices();
        $problems = ApplianceCatalogService::getAcProblems();

        $faqs = [
            [
                'q' => 'How often should an AC be serviced?',
                'a' => 'Every 3 to 4 months of regular use. Kochi\'s humidity and salty coastal air make dust build up faster on the filters and coils. Between services, wash the dust filters every 2 to 3 weeks during peak summer.',
            ],
            [
                'q' => 'Why is my AC not cooling properly?',
                'a' => 'Usually dirty filters or coils, low gas from a leak, or an inverter board fault. An AC that blows room temperature air or cools very slowly most often has choked air filters, dust-packed outdoor condenser coils, low refrigerant gas caused by a micro-leak, or an inverter PCB that fails to ramp up the compressor. Our technicians run complete diagnostic checks on site.',
            ],
            [
                'q' => 'Why is water leaking from my AC?',
                'a' => 'Usually a blocked drain pipe. Dust and algae clog the condensate drain line, or the drain tray is cracked or tilted. Switch the AC off and book a visit. The technician clears the drain line with suction and checks the tray and pipe slope.',
            ],
            [
                'q' => 'Why is my AC making noise?',
                'a' => 'Unusual noises typically stem from three areas: a loose or unlubricated indoor blower fan bearing (squeaking), an unbalanced blower drum with dust accumulation (cyclical vibration), or worn outdoor compressor rubber grommets transmitting low-frequency humming through the masonry wall.',
            ],
            [
                'q' => 'When should an AC be cleaned?',
                'a' => 'Book a jet clean when airflow drops, the AC smells musty when it starts, ice forms on the copper pipes, or it has run for more than 4 months without a deep wash.',
            ],
            [
                'q' => 'Does EssenTechs service different AC brands?',
                'a' => 'Yes. We service inverter split, non-inverter split and window ACs from every brand listed on this page, including Daikin, Voltas, Blue Star, LG and Samsung. EssenTechs is an independent service provider, not an authorised service centre for any brand.',
            ],
            [
                'q' => 'How can I book AC service in Kochi?',
                'a' => 'Call or WhatsApp +91 97467 00889, or fill in the booking form on this page with your name, mobile number, AC brand, problem and area. We call you back during opening hours.',
            ],
            [
                'q' => 'Do you install and uninstall ACs?',
                'a' => 'Yes. EssenTechs installs and uninstalls split and window ACs across Kochi, for example when you move house or replace an old unit. See our installation and uninstallation service page for details, and tell us the AC type and floor when you book.',
            ],
            [
                'q' => 'What is the price of AC service or repair in Kochi?',
                'a' => 'It depends on the fault. The technician diagnoses the AC first, then gives a clear quote for any parts or gas charging before work starts.',
            ],
            [
                'q' => 'What does AC cleaning include?',
                'a' => 'AC cleaning covers the filters, the cooling coil, the blower and the drain, using a high-pressure jet wash. It clears the dust and mould that cause weak airflow, bad smell and water dripping indoors.',
            ],
            [
                'q' => 'Do you do AC gas filling in Kochi?',
                'a' => 'Yes. We refill AC gas after finding and repairing the leak, because gas does not get used up in a healthy AC. The technician checks the cooling after refilling.',
            ],
        ];

        $guides = Blog::where('status', 'published')
            ->whereIn('slug', array_filter(array_column($problems, 'guide')))
            ->pluck('title', 'slug');

        return view('services.ac.index', compact('brands', 'services', 'problems', 'faqs', 'guides'));
    }

    /**
     * Display a specific brand page under AC.
     */
    public function showBrand(string $brand)
    {
        $brands = ApplianceCatalogService::getAcBrands();
        $brandKey = strtolower(trim($brand));

        if (!array_key_exists($brandKey, $brands)) {
            abort(404);
        }

        $brandData = $brands[$brandKey];

        // Other brands for internal linking
        $otherBrands = array_filter($brands, fn($k) => $k !== $brandKey, ARRAY_FILTER_USE_KEY);

        return view('services.ac.brand', compact('brandData', 'otherBrands'));
    }
}
