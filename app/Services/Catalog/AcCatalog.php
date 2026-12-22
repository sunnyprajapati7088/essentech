<?php

namespace App\Services\Catalog;

class AcCatalog
{
    /**
     * Get all 11 AC Service Categories
     */
    public static function getServices(): array
    {
        return [
            [
                'title' => 'AC Repair',
                'description' => 'Fast component-level diagnostics and repair for inverter PCB boards, dual rotary compressors, starting capacitors, and electrical contactors.',
                'icon' => 'fas fa-wrench',
                'cta_text' => 'Book AC Repair',
                'badge' => 'All AC Types'
            ],
            [
                'title' => 'AC Service',
                'description' => 'Comprehensive multi-point inspection including operating pressure verification, electrical current draw analysis, and louver calibration.',
                'icon' => 'fas fa-cogs',
                'cta_text' => 'Book AC Service',
                'badge' => 'Annual Care'
            ],
            [
                'title' => 'AC Installation',
                'description' => 'Professional split and window AC mounting, vibration-damped outdoor bracket installation, vacuum-tested copper line flaring, and electrical wiring.',
                'icon' => 'fas fa-tools',
                'cta_text' => 'Request Installation',
                'badge' => 'Vacuum Tested'
            ],
            [
                'title' => 'AC Maintenance',
                'description' => 'Preventive maintenance programs and Annual Maintenance Contracts (AMC) to minimize unexpected breakdowns and sustain optimal energy ratings.',
                'icon' => 'fas fa-calendar-check',
                'cta_text' => 'Get Maintenance',
                'badge' => 'Preventive'
            ],
            [
                'title' => 'Split AC Service',
                'description' => 'Dedicated indoor and outdoor servicing for high-wall split air conditioners, including deep chemical foam washing and cross-flow barrel de-moulding.',
                'icon' => 'fas fa-snowflake',
                'cta_text' => 'Service Split AC',
                'badge' => 'Split Systems'
            ],
            [
                'title' => 'Window AC Service',
                'description' => 'Complete slide-out chassis washing, condenser descaling, fan motor bearing lubrication, and thermostat recalibration for window units.',
                'icon' => 'fas fa-window-maximize',
                'cta_text' => 'Service Window AC',
                'badge' => 'Window Units'
            ],
            [
                'title' => 'AC Inspection',
                'description' => 'Pre-season full health audit checking suction/discharge pressures, delta-T air temperature split, earthing resistance, and coil corrosion.',
                'icon' => 'fas fa-clipboard-check',
                'cta_text' => 'Schedule Inspection',
                'badge' => 'Thorough'
            ],
            [
                'title' => 'AC Cooling Problem',
                'description' => 'Accurate troubleshooting for weak airflow, slow temperature drop, frozen copper pipes, and low refrigerant gas using electronic halogen detectors.',
                'icon' => 'fas fa-temperature-low',
                'cta_text' => 'Restore Cooling',
                'badge' => 'Most Common'
            ],
            [
                'title' => 'AC Water Leakage Repair',
                'description' => 'High-pressure condensate line suction clearing, drain pan algae treatment, pipe re-pitching, and crack repairs to eliminate indoor dripping.',
                'icon' => 'fas fa-tint',
                'cta_text' => 'Stop Water Leak',
                'badge' => 'Leak Proof'
            ],
            [
                'title' => 'AC Gas/Leakage Diagnosis',
                'description' => 'Nitrogen hold testing up to 350 PSI, electronic sniffer pinhole leak location, copper brazing, and precision digital scale refrigerant refilling (R32, R410A).',
                'icon' => 'fas fa-gas-pump',
                'cta_text' => 'Fix Gas Leak',
                'badge' => 'Pure Gas'
            ],
            [
                'title' => 'AC Electrical Repair',
                'description' => 'Micro-soldering burned IPM power chips, replacing communication optocouplers, replacing dual run capacitors, and rewiring burned MCB switches.',
                'icon' => 'fas fa-bolt',
                'cta_text' => 'Fix Electrical',
                'badge' => 'Microchip Tech'
            ],
        ];
    }

    /**
     * Common AC problems and solutions, one entry per problem.
     * 'guide' is the slug of the matching blog post (linked only while it is published).
     */
    public static function getProblems(): array
    {
        return [
            [
                'title' => 'AC Not Cooling',
                'keyword' => 'ac not cooling',
                'symptom' => 'The AC runs but blows room-temperature air, or the compressor cuts off after a few minutes and the room stays warm.',
                'cause' => 'Choked condenser coils, a weak compressor capacitor, low refrigerant gas from a leak, an overheating outdoor unit, or a failed inverter board.',
                'solution' => 'Outdoor and indoor coil cleaning, capacitor and sensor testing, leak detection, and gas refilling only after the leak is fixed.',
                'guide' => 'ac-not-cooling-common-causes-and-solutions',
            ],
            [
                'title' => 'AC Cooling Slowly',
                'keyword' => 'ac low cooling',
                'symptom' => 'Air feels slightly cool, but the room takes more than 45 to 60 minutes to become comfortable and electricity bills go up.',
                'cause' => 'Dust on the indoor filters and cooling fins, a dirty outdoor condenser, a small gas leak, or an AC that is too small for the room.',
                'solution' => 'Deep jet cleaning, filter cleaning, operating pressure check, and an inverter compressor performance test.',
                'guide' => 'ac-not-cooling-common-causes-and-solutions',
            ],
            [
                'title' => 'AC Leaking Water Indoors',
                'keyword' => 'ac water leakage',
                'symptom' => 'Water drips from the front casing, runs down the wall behind the unit, or collects on the floor below it.',
                'cause' => 'Drain pipe or tray blocked with dust and slime, a cracked tray, a loose drain hose, a unit that is not level, or ice melting from a frozen coil.',
                'solution' => 'Drain line flush, tray cleaning or replacement, hose re-fitting, slope correction, and fixing the cause of any ice.',
                'guide' => 'why-is-my-ac-leaking-water-inside-room',
            ],
            [
                'title' => 'AC Not Turning On',
                'keyword' => 'ac not turning on',
                'symptom' => 'No beep or display when you press the remote, or the unit does not respond even to the button on the front panel.',
                'cause' => 'Tripped MCB, blown fuse on the indoor PCB, failed power supply circuit, or a damaged cable.',
                'solution' => 'Supply voltage and breaker check, fuse replacement, cable continuity test, and indoor PCB repair.',
            ],
            [
                'title' => 'AC Making Noise',
                'keyword' => 'ac making noise',
                'symptom' => 'Squeaking, rattling, or loud rumbling sounds during operation.',
                'cause' => 'Unbalanced cross-flow blower barrel with dust clumps, dry blower motor bushings, or loose casing screws.',
                'solution' => 'Blower wheel balancing, high-temperature bushing lubrication, and casing damper tightening.'
            ],
            [
                'title' => 'AC Compressor Problem',
                'keyword' => 'ac compressor problem',
                'symptom' => 'Outdoor fan spins but compressor does not start, or vibrates heavily with a loud humming noise.',
                'cause' => 'Weak dual run capacitor, burnt terminal pins, open motor winding, or inverter IPM chip failure.',
                'solution' => 'Capacitor replacement, terminal lug recrimping, or inverter PCB driver module replacement.'
            ],
            [
                'title' => 'AC Gas Leakage and Low Gas',
                'keyword' => 'ac gas leakage',
                'symptom' => 'Cooling drops over weeks, ice forms on the thin copper pipe, or there is oily residue around the pipe joints.',
                'cause' => 'Pinhole corrosion on copper pipes from coastal humidity, loose flare nuts, or moisture left in the system by an earlier gas charge.',
                'solution' => 'Electronic leak detection, brazing, nitrogen pressure test, full vacuuming, and gas charging to the maker\'s specification.',
            ],
            [
                'title' => 'AC PCB Faults and Error Codes',
                'keyword' => 'ac pcb problem',
                'symptom' => 'Lights blink or the display shows a code (e.g., E1, F3, CH05), or the indoor louvers close straight after starting.',
                'cause' => 'Voltage surges that damage the board, a failed room or coil temperature sensor, or a communication fault between the units.',
                'solution' => 'On-site PCB diagnostics, sensor testing and replacement, and component-level board repair.',
            ],
            [
                'title' => 'AC Remote Not Working',
                'keyword' => 'ac remote not working',
                'symptom' => 'Handheld remote display works, but AC does not beep or accept mode/temperature changes.',
                'cause' => 'Defective infrared sensor diode on the indoor display receiver board, or corroded battery terminals.',
                'solution' => 'Display board sensor replacement or universal remote programming.'
            ],
            [
                'title' => 'AC Fan Not Working',
                'keyword' => 'ac fan not working',
                'symptom' => 'Indoor unit turns on and compressor engages, but no cold air is blown out of the horizontal louver.',
                'cause' => 'Seized blower motor bearing, blown fan capacitor on the indoor board, or jammed blower barrel.',
                'solution' => 'Replacing blower motor capacitor, lubricating bearings, or installing new BLDC fan motor.'
            ],
            [
                'title' => 'AC Outdoor Unit Not Working',
                'keyword' => 'ac outdoor unit not working',
                'symptom' => 'Indoor unit runs continuously blowing warm room air, but outdoor unit remains silent.',
                'cause' => 'Communication wire severed, outdoor PCB power fuse blown, or outdoor compressor contactor burnt.',
                'solution' => 'Signal wire testing, outdoor board fuse replacement, and magnetic contactor renewal.'
            ],
            [
                'title' => 'AC Bad Smell',
                'keyword' => 'ac bad smell',
                'symptom' => 'Musty, damp, or sour moldy smell fills the room as soon as the AC blower starts.',
                'cause' => 'Algae, bacteria, and fungal mould colonies breeding in the damp cooling fins and dark condensate tray.',
                'solution' => 'Deep antimicrobial foam wash, high-pressure jet cleaning of blower barrel, and coil sanitization.'
            ],
            [
                'title' => 'AC Freezing or Ice Formation',
                'keyword' => 'ac ice formation',
                'symptom' => 'Frost or ice covers the indoor coil and copper pipes, or bits of ice come out of the louvers.',
                'cause' => 'Choked air filters, a failed blower fan, or low refrigerant gas.',
                'solution' => 'De-icing the coil, cleaning the filters and coil, blower check, and leak and gas pressure check.',
            ],
        ];
    }
}
