<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentCleanupSeeder extends Seeder
{
    /**
     * Replace legacy DreamSports / badminton placeholder records in services, testimonials, and sample products.
     */
    public function run(): void
    {
        $serviceUpdates = [
            1 => [
                'service_title' => 'Verified Onboarding',
                'service_desc' => '<p>Create your free Yanzzo buyer or seller account in minutes to explore verified machinery or submit your surplus equipment.</p>',
            ],
            2 => [
                'service_title' => 'Leading OEM Brands',
                'service_desc' => '<p>Discover pre-owned CNC machining, packaging, plastic molding, and utility machines from trusted Indian and global manufacturers.</p>',
            ],
            3 => [
                'service_title' => 'Pan-India Network',
                'service_desc' => '<p>Connect directly with plant owners, MSME manufacturers, and machinery buyers across India with transparent communication.</p>',
            ],
            4 => [
                'service_title' => 'Yanzzo Marketplace',
                'service_desc' => '<p>Yanzzo is India\'s trusted marketplace for pre-owned industrial machinery—helping factories buy and sell quality used equipment effortlessly.</p>',
            ],
            8 => [
                'service_title' => 'Direct Buyer-Seller Chat',
                'service_desc' => '<p>Message verified machine owners directly inside Yanzzo Chat to discuss running condition, tooling, pricing, and factory inspection dates.</p>',
            ],
            9 => [
                'service_title' => 'Faster Plant Liquidation',
                'service_desc' => '<p>Upgrading a production line or clearing floor space? List idle machinery once and connect directly with active industrial buyers across India.</p>',
            ],
        ];

        foreach ($serviceUpdates as $id => $data) {
            Service::where('service_id', $id)->update($data);
        }

        $testimonialUpdates = [
            1 => [
                'testimonial_title' => 'Rajesh Kulkarni',
                'testimonial_designation' => 'Plant Director, Pune',
                'testimonial_desc' => '<p>We sourced a pre-owned VMC directly from a Gujarat factory through Yanzzo and saved nearly 40% compared to buying new. Direct chat made pre-inspection seamless.</p>',
            ],
            2 => [
                'testimonial_title' => 'Sandeep Patel',
                'testimonial_designation' => 'Managing Partner, Ahmedabad',
                'testimonial_desc' => '<p>Listing our idle slitting-rewinding line on Yanzzo brought serious factory buyers within days—no middleman markups, clear specs, and fast inspection visits.</p>',
            ],
            3 => [
                'testimonial_title' => 'Vikramaditya Nair',
                'testimonial_designation' => 'Operations Head, Chennai',
                'testimonial_desc' => '<p>Comparing rotary screw air compressors with verified running hours used to take weeks of broker calls. On Yanzzo, our team shortlisted and closed in one week.</p>',
            ],
            4 => [
                'testimonial_title' => 'Ariyan Rusov',
                'testimonial_designation' => 'Industrial Engineer, Bengaluru',
                'testimonial_desc' => '<p>Transparent machine specs and direct owner messaging helped us verify spindle health and electrical load requirements before scheduling a live trial cut.</p>',
            ],
        ];

        foreach ($testimonialUpdates as $id => $data) {
            Testimonial::where('testimonial_id', $id)->update($data);
        }

        $slittingSpec = '<p><strong>Machine Condition:</strong> Ready for live power-on trial run<br>'
            . '<strong>Web Width:</strong> 1300 mm &ndash; 1600 mm<br>'
            . '<strong>Unwind / Rewind:</strong> Pneumatic air shaft with auto tension control<br>'
            . '<strong>Drive System:</strong> Variable Frequency AC Drive (VFD)<br>'
            . '<strong>Included Accessories:</strong> Core cutter attachment, trim blower, and spare slitting blades</p>';

        $slittingDesc = '<p>Well-maintained pre-owned slitting, rewinding, and core cutting line suitable for BOPP, polyester film, paper, and flexible packaging converters. Inspectable under power with complete electrical and mechanical verification.</p>';

        foreach ([7, 9, 11] as $pid) {
            $slugSuffix = $pid === 7 ? '' : '-' . $pid;
            Product::where('product_id', $pid)->update([
                'product_slug' => 'used-slitting-rewinding-automatic-core-cutter' . $slugSuffix,
                'product_short_desc' => 'Industrial slitting, rewinding, and core cutting machine with air shafts, VFD drive, and pneumatic tension control.',
                'product_desc' => $slittingDesc,
                'product_specification' => $slittingSpec,
            ]);
        }

        // Deduplicate any remaining duplicate product slugs and clean legacy placeholder text
        $seenSlugs = [];
        foreach (Product::orderBy('product_id')->get() as $prod) {
            $updates = [];
            $baseSlug = trim((string) $prod->product_slug);
            if ($baseSlug !== '') {
                $targetSlug = in_array($baseSlug, $seenSlugs, true) ? ($baseSlug . '-' . $prod->product_id) : $baseSlug;
                while (in_array($targetSlug, $seenSlugs, true)) {
                    $targetSlug .= '-' . $prod->product_id;
                }
                $seenSlugs[] = $targetSlug;
                if ($targetSlug !== $baseSlug) {
                    $updates['product_slug'] = $targetSlug;
                }
            }

            $combinedText = trim((string) ($prod->product_specification . ' ' . $prod->product_short_desc . ' ' . $prod->product_desc . ' ' . $prod->product_meta_desc . ' ' . $prod->product_meta_title));
            if ($combinedText === '' || preg_match('/badminton|coach|kevin|dreamsports|karaoke|yaarioke|machines is an online marketplace|lorem ipsum|amethyst/i', $combinedText)) {
                $updates['product_short_desc'] = 'Industrial slitting, rewinding, and core cutting machine with air shafts, VFD drive, and pneumatic tension control.';
                $updates['product_desc'] = $slittingDesc;
                $updates['product_specification'] = $slittingSpec;
                $updates['product_meta_title'] = $prod->product_title . ' | Yanzzo';
                $updates['product_meta_keyword'] = $prod->product_title . ', used machinery India, Yanzzo';
                $updates['product_meta_desc'] = 'Buy pre-owned industrial slitting, rewinding, and core cutting machinery directly from verified plant owners on Yanzzo.';
            }

            if (!empty($updates)) {
                Product::where('product_id', $prod->product_id)->update($updates);
            }
        }

        Product::where('product_id', 1)->update([
            'product_slug' => 'used-hydraulic-hot-press-woodworking-machine',
            'product_short_desc' => 'Heavy-duty pre-owned hydraulic hot press for plywood, veneer lamination, and woodworking plants.',
            'product_desc' => '<p>Heavy-duty multi-daylight hydraulic hot press engineered for uniform platen heating and high-pressure bonding in plywood and furniture manufacturing units.</p>',
            'product_specification' => '<p><strong>Application:</strong> Plywood, flush door &amp; veneer lamination<br><strong>Heating System:</strong> Thermal fluid / steam platen heating<br><strong>Control Panel:</strong> Auto pressure &amp; temperature timer<br><strong>Condition:</strong> Tested hydraulic cylinders and leak-free seals</p>',
        ]);
    }
}
