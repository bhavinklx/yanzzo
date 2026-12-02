<?php

namespace Database\Seeders;

use App\Models\Bcategory;
use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Seed industrial pre-owned machinery blog categories and articles for Yanzzo.
     */
    public function run(): void
    {
        $categoriesData = [
            [
                'bcategory_title'        => 'Buying Guides',
                'bcategory_slug'         => 'buying-guides',
                'bcategory_meta_title'   => 'Used Machinery Buying Guides | Yanzzo Blog',
                'bcategory_meta_keyword' => 'used machinery buying guide, pre-owned machines India, industrial equipment checklist',
                'bcategory_meta_desc'    => 'Practical checklists and technical buying guides for evaluating pre-owned CNC, packaging, metalworking, and utility machinery in India.',
                'bcategory_order'        => 2,
                'bcategory_status'       => '1',
            ],
            [
                'bcategory_title'        => 'Selling Tips',
                'bcategory_slug'         => 'selling-tips',
                'bcategory_meta_title'   => 'Tips for Selling Used Factory Machinery | Yanzzo Blog',
                'bcategory_meta_keyword' => 'sell used machinery India, industrial asset liquidation, machine valuation tips',
                'bcategory_meta_desc'    => 'Learn how factory owners price, photograph, document, and sell surplus industrial machinery faster on Yanzzo.',
                'bcategory_order'        => 3,
                'bcategory_status'       => '1',
            ],
            [
                'bcategory_title'        => 'Maintenance & Inspection',
                'bcategory_slug'         => 'maintenance-inspection',
                'bcategory_meta_title'   => 'Machine Inspection & Maintenance Guides | Yanzzo Blog',
                'bcategory_meta_keyword' => 'used machine inspection, industrial compressor load test, slitting machine maintenance',
                'bcategory_meta_desc'    => 'Engineering inspection routines, load tests, and preventive maintenance tips for pre-owned industrial equipment.',
                'bcategory_order'        => 4,
                'bcategory_status'       => '1',
            ],
            [
                'bcategory_title'        => 'Industry Insights',
                'bcategory_slug'         => 'industry-insights',
                'bcategory_meta_title'   => 'Indian Manufacturing & MSME Machinery Insights | Yanzzo Blog',
                'bcategory_meta_keyword' => 'MSME machinery ROI, used vs new machines India, pre-owned industrial equipment market',
                'bcategory_meta_desc'    => 'Capital budgeting, ROI comparisons, and market trends helping Indian MSMEs scale production with pre-owned machinery.',
                'bcategory_order'        => 5,
                'bcategory_status'       => '1',
            ],
        ];

        $categoryIds = [];
        $existingUpdate = Bcategory::where('bcategory_slug', 'update')->first();
        if ($existingUpdate) {
            $categoryIds['update'] = $existingUpdate->bcategory_id;
        } else {
            $updateCategory = Bcategory::create([
                'bcategory_title'        => 'Update',
                'bcategory_slug'         => 'update',
                'bcategory_meta_title'   => 'Yanzzo Platform Updates | Yanzzo Blog',
                'bcategory_meta_keyword' => 'Yanzzo updates, pre-owned machinery marketplace',
                'bcategory_meta_desc'    => 'Latest platform features and marketplace announcements from Yanzzo.',
                'bcategory_order'        => 1,
                'bcategory_status'       => '1',
            ]);
            $categoryIds['update'] = $updateCategory->bcategory_id;
        }

        foreach ($categoriesData as $catData) {
            $category = Bcategory::updateOrCreate(
                ['bcategory_slug' => $catData['bcategory_slug']],
                $catData
            );
            $categoryIds[$catData['bcategory_slug']] = $category->bcategory_id;
        }

        $blogsData = [
            [
                'bcategory_slug'      => 'buying-guides',
                'blog_title'          => 'Complete Checklist Before Buying a Used CNC or Metal Machining Center in India',
                'blog_slug'           => 'complete-checklist-buying-used-cnc-metal-machining-center-india',
                'blog_date'           => '2026-11-28',
                'blog_image'          => 'blog-cnc-inspection.webp',
                'blog_short_desc'     => 'Inspect spindle runout, backlash, CNC controller health, and maintenance logs before committing to a pre-owned VMC or CNC turning center.',
                'blog_desc'           => <<<'HTML'
<p>Acquiring a pre-owned CNC turning center, Vertical Machining Center (VMC), or horizontal boring mill can reduce your capital expenditure by 35% to 55% compared to a new machine. However, precision metalworking leaves zero margin for hidden mechanical wear. Before finalizing a purchase through <strong>Yanzzo</strong>, use this structured shop-floor inspection checklist.</p>

<h3>1. Verify Spindle Condition and Thermal Behavior</h3>
<p>The spindle is the heart of any CNC machine. Ask the seller to run the machine under power for at least 30 to 45 minutes across low, medium, and maximum RPM steps.</p>
<ul>
    <li><strong>Listen for bearing noise:</strong> High-pitched whining or grinding at higher speeds often signals worn angular contact bearings.</li>
    <li><strong>Check spindle taper &amp; runout:</strong> Use a calibrated test bar and dial indicator to verify BT40/BT50 or HSK taper runout stays within OEM tolerance.</li>
    <li><strong>Monitor drawbar clamping force:</strong> Weak tool retention causes chatter and poor surface finish during heavy roughing cuts.</li>
</ul>

<h3>2. Inspect Guideways, Ball Screws, and Axis Backlash</h3>
<p>Pull back the telescopic way covers on the X, Y, and Z axes to look for scoring, rust pitting, or uneven lubrication patterns. If possible, run a quick circular interpolation (ballbar) test or check repeatability with a dial gauge when reversing axis direction—excessive lost motion indicates worn ball screws or thrust bearings.</p>

<h3>3. Evaluate the CNC Control System and Electrical Cabinet</h3>
<p>Confirm the controller make and generation (such as Fanuc, Siemens, or Mitsubishi) and check that servo drives, PLC modules, and spare I/O boards are still supported in India. Inspect the electrical cabinet for bypassed relays, brittle wiring, oily dust buildup, or failing cabinet air-conditioners.</p>

<h3>4. Review Service Records, Coolant Pumps &amp; Accessories</h3>
<p>Request the original machine manual, electrical ladder diagrams, parameter backup USB/cards, and preventive maintenance logs. A seller who maintains clean documentation usually runs a disciplined shop floor—and you can confirm these details directly on <strong>Yanzzo Chat</strong> before scheduling your physical trial cut.</p>
HTML,
                'blog_meta_title'     => 'Checklist Before Buying a Used CNC Machining Center in India | Yanzzo',
                'blog_meta_keyword'   => 'used CNC machine checklist, buy used VMC India, CNC spindle inspection, pre-owned metal machining',
                'blog_meta_desc'      => 'Follow this shop-floor checklist covering spindle runout, ball screws, CNC controls, and service logs before buying a used CNC or VMC in India.',
                'blog_canonical'      => 'https://yanzzo.com/blogs/complete-checklist-buying-used-cnc-metal-machining-center-india',
                'blog_order'          => 6,
                'blog_status'         => '1',
                'blog_popular_status' => '1',
            ],
            [
                'bcategory_slug'      => 'selling-tips',
                'blog_title'          => 'How to Price and Sell Your Idle Factory Machinery Faster on Yanzzo',
                'blog_slug'           => 'how-to-price-and-sell-idle-factory-machinery-faster-yanzzo',
                'blog_date'           => '2026-11-22',
                'blog_image'          => 'blog-sell-machinery.webp',
                'blog_short_desc'     => 'Clean presentation, accurate nameplate specifications, realistic pricing, and quick buyer responses help convert surplus equipment into working capital fast.',
                'blog_desc'           => <<<'HTML'
<p>Idle equipment sitting in a factory bay ties up floor space, accrues depreciation, and drains maintenance budgets. Whether you are upgrading to higher-tonnage lines or restructuring a plant, listing directly on <strong>Yanzzo</strong> connects you with serious industrial buyers without middleman markups. Here is how top sellers close deals faster.</p>

<h3>1. Clean the Machine and Shoot Clear Daylight Photos</h3>
<p>First impressions determine inquiry volume. Wipe down hydraulic oil film, clear metal chips or scrap, and take sharp photos from four angles—front, side control panel, close-up of the working bed/spindle, and the OEM specification nameplate. Always verify that photos show the exact machine being sold.</p>

<h3>2. Include Complete Technical Specs in Your Listing</h3>
<p>Serious plant engineers filter listings by capacity before reaching out. Make sure your Yanzzo listing states:</p>
<ul>
    <li><strong>Make, model number, and year of manufacture</strong></li>
    <li><strong>Rated capacity or working envelope</strong> (e.g., clamping force in tons, kVA rating, CFM output, or web width in mm)</li>
    <li><strong>Current operational status</strong> (under power and testable vs. disconnected in storage)</li>
    <li><strong>City and industrial estate location</strong> so buyers can plan rigging and transport costs</li>
</ul>

<h3>3. Set a Realistic Market Price</h3>
<p>Benchmark your machine against comparable pre-owned models in India factoring in age, running hours, controller obsolescence, and tooling included. Adding clear details about included transformers, chillers, or dies justifies a stronger valuation and avoids lowball inquiries.</p>

<h3>4. Respond Promptly via Direct Chat</h3>
<p>Buyers actively shortlisting machinery often message three or four sellers in a single afternoon. Responding quickly on <strong>Yanzzo Chat</strong> with a short walkaround video of the machine running under load builds immediate buyer confidence and accelerates inspection visits.</p>
HTML,
                'blog_meta_title'     => 'How to Price and Sell Idle Factory Machinery Faster | Yanzzo Blog',
                'blog_meta_keyword'   => 'sell used machinery India, price surplus factory machines, Yanzzo seller tips',
                'blog_meta_desc'      => 'Practical steps to photograph, specify, price, and sell pre-owned industrial equipment faster to verified buyers on Yanzzo.',
                'blog_canonical'      => 'https://yanzzo.com/blogs/how-to-price-and-sell-idle-factory-machinery-faster-yanzzo',
                'blog_order'          => 5,
                'blog_status'         => '1',
                'blog_popular_status' => '1',
            ],
            [
                'bcategory_slug'      => 'industry-insights',
                'blog_title'          => 'Used vs. New Industrial Machinery: Smart ROI Guide for Indian MSMEs',
                'blog_slug'           => 'used-vs-new-industrial-machinery-smart-roi-guide-indian-msmes',
                'blog_date'           => '2026-11-15',
                'blog_image'          => 'blog-msme-roi.webp',
                'blog_short_desc'     => 'Compare upfront CapEx, lead times, depreciation, and payback periods to decide when pre-owned machinery outperforms buying brand new.',
                'blog_desc'           => <<<'HTML'
<p>For growing Indian MSMEs across automotive ancillaries, packaging, textiles, plastics, and food processing, capacity expansion decisions hinge on one metric: how fast a machine pays for itself. Choosing well-maintained pre-owned machinery can dramatically improve return on invested capital—if applied to the right production stage.</p>

<h3>1. Immediate Lead-Time Advantage</h3>
<p>New imported or custom-built industrial machinery often carries delivery lead times of 4 to 9 months plus customs clearance and commissioning delays. Pre-owned machines already installed inside Indian plants can be inspected, rigged, and producing revenue within 2 to 4 weeks—helping MSMEs capture seasonal or OEM contract orders immediately.</p>

<h3>2. Lower Fixed Cost Per Unit Produced</h3>
<p>Consider a packaging converter or precision job-shop comparing a ₹45 lakh brand-new line against a ₹22 lakh 5-year-old European or Japanese equivalent. Lower EMI burden reduces your break-even volume, leaving healthier cash flow for raw materials and skilled operators.</p>

<h3>3. Where Pre-Owned Makes the Highest Sense</h3>
<ul>
    <li><strong>Proven heavy iron machines:</strong> Hydraulic presses, conventional lathes, injection molding machines, and boilers retain structural rigidity for decades when serviced properly.</li>
    <li><strong>Parallel capacity expansion:</strong> Adding a second identical machine to handle overflow shifts without over-leveraging the balance sheet.</li>
    <li><strong>New product line pilots:</strong> Testing customer demand in a new category before investing in greenfield automation.</li>
</ul>

<h3>4. Factoring Total Landed Cost</h3>
<p>Always calculate total landed cost: purchase price + rigging/crane charges + flatbed transport + electrical commissioning + initial preventive service (seals, filters, oil change). Comparing transparent quotes directly with sellers on <strong>Yanzzo</strong> helps MSME promoters lock in predictable payback periods.</p>
HTML,
                'blog_meta_title'     => 'Used vs New Industrial Machinery ROI Guide for Indian MSMEs | Yanzzo',
                'blog_meta_keyword'   => 'used vs new machinery ROI, Indian MSME capital equipment, pre-owned industrial machines',
                'blog_meta_desc'      => 'Evaluate CapEx savings, delivery lead times, and total landed cost when choosing between used and new machinery for your MSME plant.',
                'blog_canonical'      => 'https://yanzzo.com/blogs/used-vs-new-industrial-machinery-smart-roi-guide-indian-msmes',
                'blog_order'          => 4,
                'blog_status'         => '1',
                'blog_popular_status' => '1',
            ],
            [
                'bcategory_slug'      => 'maintenance-inspection',
                'blog_title'          => 'Key Inspection Points When Purchasing Pre-Owned Packaging and Slitting Machines',
                'blog_slug'           => 'key-inspection-points-pre-owned-packaging-slitting-machines',
                'blog_date'           => '2026-11-08',
                'blog_image'          => 'blog-packaging-machine.webp',
                'blog_short_desc'     => 'What to test on web tension controllers, pneumatic air shafts, slitter blades, and PLC drives before buying a used slitter rewinder or pouching line.',
                'blog_desc'           => <<<'HTML'
<p>High-speed packaging lines—including slitting-rewinding machines, rotogravure presses, FFS pouch makers, and core cutters—deliver strong margins only when web alignment and tension remain rock-steady. When evaluating a used converting or packaging machine, focus on these high-wear assemblies.</p>

<h3>1. Web Tension Control and Load Cells</h3>
<p>Inconsistent tension creates telescoping rolls, film wrinkling, and high scrap rates. Inspect powder brakes, pneumatic clutches, dancer rollers, and load-cell amplifiers. During a live trial run with jumbo film or paper stock, watch whether web tension stabilizes smoothly during acceleration and deceleration.</p>

<h3>2. Inspect Rollers, Nip Cylinders, and Edge Guides</h3>
<ul>
    <li><strong>Rubber and chrome rollers:</strong> Look for knife cuts, glazed rubber surfaces, flat spots, or peeling chrome plating that will mark printed laminate.</li>
    <li><strong>Web guiding sensors:</strong> Test ultrasonic or optical edge-guide actuators for fast, jitter-free tracking response.</li>
    <li><strong>Pneumatic air shafts:</strong> Check bladders and leaf keys for air leaks under clamping pressure.</li>
</ul>

<h3>3. Slitting Blade Holders and Knife Shafts</h3>
<p>Examine shear and razor knife holders for bearing play, and check whether the bottom hardened anvil rollers have been ground down close to their minimum service diameter. Confirm what spare blades, spacers, and core adapters accompany the machine.</p>

<h3>4. Drives, PLC Firmware, and Safety Interlocks</h3>
<p>Check VFD/AC servo drive error histories and verify emergency stops, light curtains, and static eliminator bars work reliably. Using <strong>Yanzzo</strong>, you can request actual roll samples slit on the machine before scheduling your plant visit.</p>
HTML,
                'blog_meta_title'     => 'Inspection Guide for Used Packaging & Slitting Machines | Yanzzo Blog',
                'blog_meta_keyword'   => 'used slitting rewinding machine, pre-owned packaging machinery inspection, web tension check',
                'blog_meta_desc'      => 'Learn how to check web tension, chrome rollers, pneumatic shafts, and PLC drives when buying a used packaging or slitting machine.',
                'blog_canonical'      => 'https://yanzzo.com/blogs/key-inspection-points-pre-owned-packaging-slitting-machines',
                'blog_order'          => 3,
                'blog_status'         => '1',
                'blog_popular_status' => '1',
            ],
            [
                'bcategory_slug'      => 'maintenance-inspection',
                'blog_title'          => 'Industrial Air Compressors & Generators: Pre-Purchase Load Test & Maintenance Guide',
                'blog_slug'           => 'industrial-air-compressors-generators-pre-purchase-load-test-guide',
                'blog_date'           => '2026-11-02',
                'blog_image'          => 'blog-compressor-generator.webp',
                'blog_short_desc'     => 'How to check screw airend hours, oil carryover, receiver hydrotest validity, and DG set load bank performance before buying utility equipment.',
                'blog_desc'           => <<<'HTML'
<p>Every manufacturing plant relies on clean compressed air and dependable backup power. Because rotary screw air compressors and industrial diesel generator (DG) sets accumulate high continuous operating hours, a visual inspection alone is never enough. Follow these pre-purchase checks to avoid expensive overhauls.</p>

<h3>1. Air Compressor Airend &amp; Pressure Build-Up Checks</h3>
<p>Check the controller hour meter and compare total run hours against loaded hours. A well-maintained screw airend typically requires major bearing overhaul every 30,000 to 40,000 hours.</p>
<ul>
    <li><strong>Monitor temperature rise:</strong> Discharge air temperature should stay well below shutdown thresholds under full load pressure.</li>
    <li><strong>Check for oil carryover:</strong> Excess oil mist at the outlet or saturated air-oil separators increases downstream filter costs.</li>
    <li><strong>Verify receiver tank safety:</strong> Inspect air receiver welds, safety relief valves, and Form-8 / pressure vessel test certificates.</li>
</ul>

<h3>2. Diesel Generator (DG) Set Load Bank Testing</h3>
<p>Never buy a used DG set after seeing it start only at zero load. Ask to run a stepped load test up to 75–80% of rated kVA capacity while monitoring:</p>
<ul>
    <li><strong>Exhaust smoke color:</strong> Heavy black or blue smoke under load indicates injector wear, turbocharger issues, or worn piston rings.</li>
    <li><strong>Voltage &amp; frequency stability:</strong> Confirm the AVR holds steady voltage and frequency across sudden load steps.</li>
    <li><strong>Blow-by &amp; coolant leaks:</strong> Check crankcase breather pressure and radiator core cleanliness after 30 minutes at operating temperature.</li>
</ul>

<h3>3. Compare Utility Listings Transparently</h3>
<p>Check whether dryers, line filters, acoustic canopies, and AMF panels are bundled with the unit before finalizing transport on <strong>Yanzzo</strong>.</p>
HTML,
                'blog_meta_title'     => 'Used Air Compressor & Generator Load Test Guide | Yanzzo Blog',
                'blog_meta_keyword'   => 'used screw air compressor inspection, pre-owned diesel generator load test, industrial utility machinery',
                'blog_meta_desc'      => 'Pre-purchase inspection checklist for rotary screw air compressors and industrial DG sets: airend hours, oil carryover, and load testing.',
                'blog_canonical'      => 'https://yanzzo.com/blogs/industrial-air-compressors-generators-pre-purchase-load-test-guide',
                'blog_order'          => 2,
                'blog_status'         => '1',
                'blog_popular_status' => '0',
            ],
            [
                'bcategory_slug'      => 'update',
                'blog_title'          => '5 Ways Direct Buyer-Seller Chat on Yanzzo Saves Time and Brokerage Costs',
                'blog_slug'           => '5-ways-direct-buyer-seller-chat-yanzzo-saves-time-brokerage',
                'blog_date'           => '2026-10-25',
                'blog_image'          => 'blog-yanzzo-marketplace.webp',
                'blog_short_desc'     => 'Why communicating directly with verified machine owners on Yanzzo eliminates information delays, commission markups, and mismatched specs.',
                'blog_desc'           => <<<'HTML'
<p>Traditional used machinery trading often involves three layers of brokers—slowing down technical answers, inflating machine prices by 8% to 15%, and creating confusion over actual machine condition. <strong>Yanzzo</strong> was built to put verified plant buyers and factory owners in direct contact from inquiry #1.</p>

<h3>1. Zero Commission Dilution</h3>
<p>When you negotiate directly with the machine owner, every rupee stays transparent between buyer and seller. Sellers retain fairer asset value while buyers acquire equipment closer to true market price.</p>

<h3>2. Faster Technical Q&amp;A</h3>
<p>Instead of waiting days for a middleman to relay questions about spindle taper, power rating, or PLC fault codes, you can message the seller directly in real time via <strong>Yanzzo Chat</strong>—complete with clickable machine references for every thread.</p>

<h3>3. Clear Written Negotiation Trail</h3>
<p>Every price discussion, list of included tooling, and inspection schedule stays recorded in one clean chat history inside your Yanzzo account—making internal management approvals much simpler.</p>

<h3>4. Browse Across All Core Industrial Verticals</h3>
<p>From CNC metalworking, woodworking lines, and plastic molding to packaging, pharmaceutical, textile, boilers, and compressors, Yanzzo organizes verified listings by clear industry categories and subcategories so engineers find exact matches in seconds.</p>

<h3>5. Schedule Plant Trials With Confidence</h3>
<p>Once technical details align in chat, coordinate factory gate passes, power-on trial runs, and crane rigging schedules directly with the owner. Explore active listings today or list your surplus machinery in minutes.</p>
HTML,
                'blog_meta_title'     => 'Direct Buyer-Seller Machinery Chat Benefits | Yanzzo Blog',
                'blog_meta_keyword'   => 'Yanzzo chat, direct used machinery marketplace India, buy sell factory equipment without broker',
                'blog_meta_desc'      => 'See how direct buyer-seller communication on Yanzzo eliminates brokerage delays, keeps specs accurate, and speeds up factory machinery deals.',
                'blog_canonical'      => 'https://yanzzo.com/blogs/5-ways-direct-buyer-seller-chat-yanzzo-saves-time-brokerage',
                'blog_order'          => 1,
                'blog_status'         => '1',
                'blog_popular_status' => '1',
            ],
        ];

        foreach ($blogsData as $data) {
            $slug = $data['blog_slug'];
            $popularStatus = $data['blog_popular_status'];
            $bcategoryId = $categoryIds[$data['bcategory_slug']] ?? $categoryIds['update'];

            unset($data['bcategory_slug'], $data['blog_popular_status']);
            $data['bcategory_id'] = $bcategoryId;

            $blog = Blog::updateOrCreate(
                ['blog_slug' => $slug],
                $data
            );

            // blog_popular_status is not in Blog::$fillable; assign explicitly
            $blog->blog_popular_status = $popularStatus;
            $blog->save();
        }
    }
}
