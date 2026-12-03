<?php

declare(strict_types=1);

namespace App\Support;

use App\Services\Seo\OrganizationSchema;
use App\Services\Seo\PageMetadata;

/**
 * Microsoft Ads audience paths. The homepage block and these pages
 * are shown only to Bing / Microsoft visitors.
 */
final class AudiencePaths
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            [
                'slug' => 'homeowners',
                'image' => '/webflow-assets/images/audience/audience-homeowners.jpg',
                'image_alt' => 'California craftsman home with new white windows',
                'hero_image' => '/webflow-assets/images/audience/audience-homeowners.jpg',
                'hero_image_alt' => 'Bay Area craftsman home with newly installed white replacement windows',
                'hero_image_position' => 'center 38%',
                'process_image' => '/webflow-assets/images/audience/audience-homeowners-form.jpg',
                'process_image_alt' => 'Sunlit living room framed by new insulated white windows',
                'title' => 'Homeowners',
                'eyebrow' => 'Bay Area Homeowners',
                'card' => 'Beautiful, efficient windows and doors for the home you love.',
                'h1' => 'Windows and doors for the home you love',
                'lede' => 'A measured replacement for the house you live in: the right frame and glass for your rooms, a clear written price, and one employee-owned crew from the first visit to final cleanup.',
                'hero_cta' => 'Request a Free Estimate',
                'hero_brief_title' => 'At a glance for homeowners',
                'hero_brief_items' => [
                    ['title' => 'Itemized written quote', 'text' => 'Measured at your home, opening by opening, never guessed from a brochure.'],
                    ['title' => 'Same-day weather-tight close', 'text' => 'Every opening we open is finished, sealed, and cleaned up before the crew leaves.'],
                    ['title' => 'Long-term peace of mind', 'text' => 'Manufacturer coverage paired with AAMA-certified Bay Area installation.'],
                ],
                'hero_brief_note' => 'Replacing 3+ windows or doors? Ask about our current Bing savings and flexible financing.',
                'show_bing_savings_note' => true,
                'trust_fourth_title' => '4.9★ Bay Area Rating',
                'trust_fourth_sub' => '230+ verified homeowner reviews',
                'pillars_kicker' => 'Why homeowners choose us',
                'pillars_title' => 'Built around how your home actually feels',
                'pillars_intro' => 'Replacing windows should make your home quieter, brighter, and more comfortable without turning the process into a high-pressure sales pitch. We help you compare real options and handle every detail in-house.',
                'points' => [
                    [
                        'title' => 'Honest product guidance',
                        'text' => 'Compare vinyl, fiberglass, wood-clad, and aluminum across 11+ trusted brands for street noise, sun heat, coastal air, and budget.',
                    ],
                    [
                        'title' => 'An itemized written estimate',
                        'text' => 'We measure every opening at the house and price the exact windows, glass packages, and doors you need with zero surprise add-ons.',
                    ],
                    [
                        'title' => 'One accountable crew',
                        'text' => 'Our 100% employee-owned team measures, orders, delivers, and installs, then stands behind every sash and lock.',
                    ],
                    [
                        'title' => 'Clean, respectful installation',
                        'text' => 'Floor protection, careful trim work, haul-away of old units, and a full operation walkthrough before we consider the job complete.',
                    ],
                ],
                'process_kicker' => 'From first visit to walkthrough',
                'process_title' => 'How your replacement works',
                'process_intro' => 'No guesswork and no revolving subcontractors. Every step is scheduled clearly around your household.',
                'process_note_title' => 'Measured in person.',
                'process_note_text' => 'Every opening is sized accurately and matched to the light, sound, and exposure of each room.',
                'steps' => [
                    [
                        'title' => 'Tell us what is failing',
                        'text' => 'Drafts, traffic noise, fogged glass, stubborn sashes, or a patio door that no longer seals or slides smoothly.',
                    ],
                    [
                        'title' => 'In-home measure & written price',
                        'text' => 'A Bay Area specialist measures each opening, reviews frame and glass choices, and leaves a clear written estimate.',
                    ],
                    [
                        'title' => 'Ordering, permits & scheduling',
                        'text' => 'We verify factory lead times, coordinate city permits when required, and book install dates that fit your calendar.',
                    ],
                    [
                        'title' => 'Same-day close-up & walkthrough',
                        'text' => 'Old windows are removed and hauled away, openings are sealed tight the same day, and we test every lock with you.',
                    ],
                ],
                'systems_kicker' => 'Popular residential systems',
                'systems_title' => 'Products tailored to Bay Area homes',
                'systems_intro' => 'From quiet dual-pane vinyl upgrades to architectural wood-clad and wide patio openings, we match the system to your house and microclimate.',
                'systems' => [
                    [
                        'name' => 'Vinyl & Fiberglass Windows',
                        'meta' => 'Milgard · Anlin · Marvin',
                        'description' => 'Low-maintenance energy savings, smooth hardware, and optional acoustic laminated glass for bedrooms and busy streets.',
                        'href' => '/windows/vinyl-windows',
                        'link_label' => 'Explore vinyl windows',
                    ],
                    [
                        'name' => 'Wood-Clad & Architectural Lines',
                        'meta' => 'Marvin · Andersen · JELD-WEN',
                        'description' => 'Warm natural wood interiors paired with weather-resistant exteriors built for Craftsman, Victorian, and hillside homes.',
                        'href' => '/windows/wood-clad-windows',
                        'link_label' => 'Explore wood-clad windows',
                    ],
                    [
                        'name' => 'Entry & Patio Door Systems',
                        'meta' => 'Front Entry · French · Multi-Slide',
                        'description' => 'Insulated front doors and smooth-gliding patio systems installed by the same crew so finishes and trim stay cohesive.',
                        'href' => '/doors',
                        'link_label' => 'Explore exterior doors',
                    ],
                ],
                'faq' => [
                    [
                        'question' => 'How long does window replacement take in an occupied home?',
                        'answer' => 'Most whole-home replacement projects take one to three days depending on opening count and installation type. We work room by room and close every opening weather-tight before leaving each afternoon.',
                    ],
                    [
                        'question' => 'Do I need a permit in the Bay Area, and do you handle it?',
                        'answer' => 'Most Bay Area cities require permits and California Title 24 compliance for window replacements. We guide you through local permit requirements and supply the NFRC energy documentation inspectors expect.',
                    ],
                    [
                        'question' => 'What warranty covers my new windows and installation?',
                        'answer' => 'Coverage depends on the manufacturer and frame material, including lifetime transferable options on many vinyl lines and 20-year glass coverage on fiberglass and wood-clad series. We review every warranty term in writing before ordering.',
                    ],
                    [
                        'question' => 'Are financing options available for larger home projects?',
                        'answer' => 'Yes. We offer flexible monthly payment options through third-party financing partners subject to credit approval, and we confirm all available rates and current promotions in writing during your consultation.',
                    ],
                ],
                'form_image' => '/webflow-assets/images/audience/audience-homeowners-form.jpg',
                'form_image_alt' => 'Sunlit living room with new white windows',
                'form_kicker' => 'Free in-home estimate',
                'form_title' => 'Tell us about your home',
                'form_intro' => 'Answer three quick questions below. A Bay Area specialist will follow up with a clear next step, not a generic brochure.',
                'submit_label' => 'Request Free Estimate',
                'questions' => [
                    ['label' => 'What is bothering you most?', 'options' => ['Drafts and noise', 'Fogged or failed glass', 'Hard to open or lock', 'The way it looks', 'A door that does not seal']],
                    ['label' => 'Which part of the house?', 'options' => ['A few rooms', 'The whole house', 'Just the entry or patio']],
                    ['label' => 'When should we come measure?', 'options' => ['As soon as we can', 'This season', 'I am still planning']],
                ],
                'form_id' => 'Who: Homeowners',
            ],
            [
                'slug' => 'hoas',
                'image' => '/webflow-assets/images/audience/audience-hoas.jpg',
                'image_alt' => 'Matching townhomes with the same windows across the community',
                'hero_image' => '/webflow-assets/images/audience/audience-hoas-form.jpg',
                'hero_image_alt' => 'Matching Bay Area townhomes along a sunlit landscaped community walkway',
                'hero_image_position' => 'center 52%',
                'process_image' => '/webflow-assets/images/audience/audience-hoas.jpg',
                'process_image_alt' => 'Townhome elevations showing uniform window grids, frames, and trim across units',
                'title' => 'HOAs',
                'eyebrow' => 'HOA Boards & Community Managers',
                'card' => 'Consistent, coordinated window replacement for your whole community.',
                'h1' => 'One standard for the whole community',
                'lede' => 'Boards need matching sightlines across every building, a phased scope the association can approve cleanly, and a crew that treats every occupied townhome or condo with care.',
                'hero_cta' => 'Request a Board Proposal',
                'hero_brief_title' => 'Built for HOA approvals',
                'hero_brief_items' => [
                    ['title' => 'Locked architectural standard', 'text' => 'Frame profiles, exterior colors, and grid layouts stay identical from building one to closeout.'],
                    ['title' => 'Board-ready phased scope', 'text' => 'Clear pricing organized by sample units, buildings, or multi-year reserve cycles.'],
                    ['title' => 'Resident-first coordination', 'text' => 'Advance entry notices, dedicated site lead, and documented punch-list sign-off.'],
                ],
                'hero_brief_note' => 'Licensed Bay Area contractor (CA Lic. #'.OrganizationSchema::CSLB_LICENSE.') with 30+ years of HOA and city approval experience.',
                'show_bing_savings_note' => false,
                'trust_fourth_title' => 'HOA & City Permit Ready',
                'trust_fourth_sub' => 'Submittals, NFRC & Title 24 docs',
                'pillars_kicker' => 'Why HOA boards work with us',
                'pillars_title' => 'Consistency across every elevation and phase',
                'pillars_intro' => 'Community window replacements fail when specs drift between buildings or residents are left guessing about schedules. We keep the architectural standard locked and communication steady from sample walk to final building.',
                'points' => [
                    [
                        'title' => 'One locked specification',
                        'text' => 'Profiles, exterior finishes, grid patterns, and glass coatings stay consistent from the first building to the last phase.',
                    ],
                    [
                        'title' => 'A board-ready proposal',
                        'text' => 'Scope, phasing, product submittals, and line-item pricing organized in a format committees and boards can review and vote on.',
                    ],
                    [
                        'title' => 'Clear resident communication',
                        'text' => 'Advance scheduling notices and a dedicated site lead so residents and managers know when crews arrive and who to call.',
                    ],
                    [
                        'title' => 'Permits & Title 24 paperwork',
                        'text' => 'We provide NFRC ratings, California energy compliance documentation, and proven familiarity with Bay Area city reviews.',
                    ],
                ],
                'process_kicker' => 'Community project workflow',
                'process_title' => 'How HOA projects stay on track',
                'process_intro' => 'Work is phased deliberately so the property never feels like an open construction zone all at once.',
                'process_note_title' => 'Uniform across phases.',
                'process_note_text' => 'Lock one approved specification up front so multi-year reserve phases match down to the exterior finish.',
                'steps' => [
                    [
                        'title' => 'Sample walk & spec lock',
                        'text' => 'We walk representative units with the board or association manager and lock the exact window and door standard.',
                    ],
                    [
                        'title' => 'Phased proposal for board vote',
                        'text' => 'You receive a clear scope covering building phases, unit counts, product cut sheets, and reserve-friendly pricing.',
                    ],
                    [
                        'title' => 'Resident notices & staging plan',
                        'text' => 'Before installation starts, we align access dates, parking and staging zones, and clear homeowner notices.',
                    ],
                    [
                        'title' => 'Same-day close-up & phase sign-off',
                        'text' => 'Each residence is closed weather-tight the day we open it, followed by a documented punch list before leaving the phase.',
                    ],
                ],
                'systems_kicker' => 'Community-grade systems',
                'systems_title' => 'Approved lines built for multi-unit uniformity',
                'systems_intro' => 'We focus on long-running manufacturer series with repeatable exterior finishes so future replacements and phases always match.',
                'systems' => [
                    [
                        'name' => 'Multi-Unit Vinyl & Fiberglass',
                        'meta' => 'Milgard · Anlin · Simonton',
                        'description' => 'Reliable frame profiles, uniform exterior color coatings, and consistent grid options across townhome and condo elevations.',
                        'href' => '/windows/vinyl-windows',
                        'link_label' => 'Review vinyl options',
                    ],
                    [
                        'name' => 'Acoustic & Title 24 Glass',
                        'meta' => 'STC Sound Control · Low-E',
                        'description' => 'Laminated sound-control glazing for street-facing buildings alongside California Title 24 energy compliance documentation.',
                        'href' => '/windows/fiberglass-windows',
                        'link_label' => 'Review fiberglass options',
                    ],
                    [
                        'name' => 'Matching Patio & Balcony Doors',
                        'meta' => 'Sliding · Hinged Patio Systems',
                        'description' => 'Coordinated patio and balcony doors that preserve uniform sightlines and smooth operation across every building.',
                        'href' => '/doors/vinyl-doors',
                        'link_label' => 'Review patio doors',
                    ],
                ],
                'faq' => [
                    [
                        'question' => 'Can we lock one product standard for a multi-year reserve plan?',
                        'answer' => 'Yes. We recommend established series with consistent profiles and factory exterior colors so building one and building ten look identical even when completed across separate budget years.',
                    ],
                    [
                        'question' => 'What materials do you provide for an HOA board vote?',
                        'answer' => 'We prepare a clear written proposal with product specifications, color and grid options, phasing structure, warranty summaries, and scope notes tailored for board and architectural committee review.',
                    ],
                    [
                        'question' => 'How do you handle occupied homes and resident notices?',
                        'answer' => 'We coordinate an access schedule with your association manager ahead of time, assign a dedicated site lead, protect interior floors, and close every unit weather-tight the same day.',
                    ],
                    [
                        'question' => 'Can individual owners replace windows under our approved HOA standard?',
                        'answer' => 'Yes. Once your board establishes an approved specification, individual homeowners can also work directly with us while staying 100% compliant with the community standard.',
                    ],
                ],
                'form_image' => '/webflow-assets/images/audience/audience-hoas-form.jpg',
                'form_image_alt' => 'Matching townhomes along a landscaped walkway',
                'form_kicker' => 'Board & manager inquiry',
                'form_title' => 'Start a board-ready proposal',
                'form_intro' => 'Let us know your role and the scope you are evaluating. We reply with a practical next step for a sample walk or phased quote.',
                'submit_label' => 'Request Board Proposal',
                'questions' => [
                    ['label' => 'Who is reaching out?', 'options' => ['A board member', 'The association manager', 'An architect for the community']],
                    ['label' => 'What does the board need first?', 'options' => ['One product standard', 'A phased price', 'A plan residents can live with']],
                    ['label' => 'How wide is this phase?', 'options' => ['A sample of homes', 'One building', 'The whole community']],
                ],
                'form_id' => 'Who: HOAs',
            ],
            [
                'slug' => 'property-managers',
                'image' => '/webflow-assets/images/audience/audience-property-managers.jpg',
                'image_alt' => 'Apartment building with uniform replacement windows',
                'hero_image' => '/webflow-assets/images/audience/audience-property-managers-form.jpg',
                'hero_image_alt' => 'Multifamily apartment courtyard at dusk with warm illuminated replacement windows',
                'hero_image_position' => 'center 48%',
                'process_image' => '/webflow-assets/images/audience/audience-property-managers.jpg',
                'process_image_alt' => 'Three-story brick and stucco apartment building fitted with uniform white windows',
                'title' => 'Property Managers',
                'eyebrow' => 'Property Managers & Asset Owners',
                'card' => 'Dependable service with clear scheduling and resident communication.',
                'h1' => 'Replacement that fits an occupied building',
                'lede' => 'Units stay livable and schedules stay dependable. You get one point of contact for access, progress, and punch lists, and owners get a clean unit-by-unit record of every replacement.',
                'hero_cta' => 'Schedule a Property Walk',
                'hero_brief_title' => 'Operational control from day one',
                'hero_brief_items' => [
                    ['title' => 'Phased around occupancy', 'text' => 'Target vacant turns first, work stack by stack, or follow your exact access calendar.'],
                    ['title' => 'One point of contact', 'text' => 'Access changes, tenant questions, and daily progress run through one accountable lead.'],
                    ['title' => 'Owner-ready paper trail', 'text' => 'Unit numbers, opening counts, product lines, and warranties logged before invoicing.'],
                ],
                'hero_brief_note' => 'Apartments, condos, mixed-use buildings, and single-family rental portfolios across the Bay Area.',
                'show_bing_savings_note' => false,
                'trust_fourth_title' => 'Occupied-Building Crews',
                'trust_fourth_sub' => 'Predictable unit-by-unit access',
                'pillars_kicker' => 'Built for property operations',
                'pillars_title' => 'Less friction for tenants, fewer calls on your desk',
                'pillars_intro' => 'Managing capital projects in occupied properties comes down to reliability. We show up on the scheduled access days, protect interiors, keep common areas clear, and document every completed unit cleanly.',
                'points' => [
                    [
                        'title' => 'Phased around real occupancy',
                        'text' => 'We sequence vacant turns, individual floors, or scheduled access days so your notices stay accurate and units stay livable.',
                    ],
                    [
                        'title' => 'Single point of contact',
                        'text' => 'No handoffs between sales reps and unknown crews: scheduling, resident questions, and field adjustments go through one person.',
                    ],
                    [
                        'title' => 'Same-day weather-tight close',
                        'text' => 'Old windows are removed and hauled off-site, interiors are vacuumed clean, and every unit is locked tight before we wrap.',
                    ],
                    [
                        'title' => 'Owner-ready closeout log',
                        'text' => 'Counts, unit locations, product lines, and warranty records documented clearly for owners, capital reserves, and inspections.',
                    ],
                ],
                'process_kicker' => 'Managed-property workflow',
                'process_title' => 'How building replacements run',
                'process_intro' => 'Structured to fit unit turns, annual capital budgets, and multi-building portfolios without surprises.',
                'process_note_title' => 'Calendar-true access.',
                'process_note_text' => 'We confirm realistic daily unit counts so resident entry notices and turn dates actually hold.',
                'steps' => [
                    [
                        'title' => 'Send property & cycle scope',
                        'text' => 'Share the building type, unit count, and whether this cycle covers vacant turns, one elevation, or the full property.',
                    ],
                    [
                        'title' => 'Site walk & phased quote',
                        'text' => 'We measure accessible units, recommend durable low-maintenance lines, and map realistic access windows.',
                    ],
                    [
                        'title' => 'Coordinated unit installation',
                        'text' => 'Our AAMA-certified crew works cleanly through the approved unit sequence with clear daily updates to your office.',
                    ],
                    [
                        'title' => 'Verified unit list before billing',
                        'text' => 'Completed units, opening counts, and any punch-list sign-offs are sent back to you before we invoice the phase.',
                    ],
                ],
                'systems_kicker' => 'Durable multifamily systems',
                'systems_title' => 'Hardware and frames built for tenant longevity',
                'systems_intro' => 'We specify smooth, low-maintenance operating systems that stand up to daily tenant use and cut down on recurring service tickets.',
                'systems' => [
                    [
                        'name' => 'Low-Maintenance Vinyl Lines',
                        'meta' => 'Milgard · Anlin · Alside · Ply Gem',
                        'description' => 'Dependable sliders and single-hungs engineered for easy tenant operation, strong insulation, and straightforward long-term upkeep.',
                        'href' => '/windows/vinyl-windows',
                        'link_label' => 'Explore vinyl systems',
                    ],
                    [
                        'name' => 'Fiberglass & Aluminum Systems',
                        'meta' => 'Multi-Story · Sun-Exposed Facades',
                        'description' => 'Dimensionally stable frames that resist warping on west-facing elevations and upper-floor apartment exposures.',
                        'href' => '/windows/fiberglass-windows',
                        'link_label' => 'Explore fiberglass systems',
                    ],
                    [
                        'name' => 'Unit Sliders & Exterior Doors',
                        'meta' => 'Heavy-Duty Rollers · Multi-Point Locks',
                        'description' => 'Durable sliding patio doors and entry doors that install cleanly within scheduled unit access windows.',
                        'href' => '/doors',
                        'link_label' => 'Explore exterior doors',
                    ],
                ],
                'faq' => [
                    [
                        'question' => 'Can you replace windows in occupied units without displacing tenants?',
                        'answer' => 'Yes. Our crews work unit by unit within agreed access windows, protect floors and furniture, clean up debris, and leave every opening fully sealed and locked the same day.',
                    ],
                    [
                        'question' => 'Can we phase replacements around unit turns or annual capital budgets?',
                        'answer' => 'Yes. Many Bay Area managers start with vacant turns or priority elevations, then roll through remaining stacks on a predictable quarterly or annual schedule.',
                    ],
                    [
                        'question' => 'What records do we get for property owners and inspections?',
                        'answer' => 'We provide a unit-by-unit completion list noting opening counts, product series, NFRC/Title 24 data, and applicable manufacturer warranty details before final phase billing.',
                    ],
                    [
                        'question' => 'Do you cover portfolios across multiple Bay Area cities?',
                        'answer' => 'Yes. Our employee-owned crews serve San Francisco, the Peninsula, South Bay, East Bay, and North Bay from our Burlingame headquarters.',
                    ],
                ],
                'form_image' => '/webflow-assets/images/audience/audience-property-managers-form.jpg',
                'form_image_alt' => 'Apartment courtyard with lit windows at dusk',
                'form_kicker' => 'Property scope request',
                'form_title' => 'Send your property scope',
                'form_intro' => 'Tell us the property type, phasing preference, and what you need back first. We follow up with a clear schedule and estimate path.',
                'submit_label' => 'Request Property Estimate',
                'questions' => [
                    ['label' => 'What kind of property?', 'options' => ['Apartments', 'Condominiums', 'A portfolio of houses']],
                    ['label' => 'How should the work be phased?', 'options' => ['Vacant units first', 'One floor at a time', 'You set the access days']],
                    ['label' => 'What should we send back?', 'options' => ['A schedule', 'A unit-by-unit list', 'One person residents can call']],
                ],
                'form_id' => 'Who: Property Managers',
            ],
            [
                'slug' => 'designers-architects',
                'image' => '/webflow-assets/images/audience/audience-designers.jpg',
                'image_alt' => 'Modern home with large black-framed windows',
                'hero_image' => '/webflow-assets/images/audience/audience-designers-form.jpg',
                'hero_image_alt' => 'Modern twilight architectural corner of black-framed floor-to-ceiling glass and warm cedar soffit',
                'hero_image_position' => 'center 52%',
                'process_image' => '/webflow-assets/images/audience/audience-designers.jpg',
                'process_image_alt' => 'Contemporary stucco and cedar residence featuring dark narrow-sightline windows and entry',
                'title' => 'Designers & Architects',
                'eyebrow' => 'Design & Architecture Trade',
                'card' => 'Product options and specs to match your design intent.',
                'h1' => 'Specs that match the design',
                'lede' => 'Sightlines, custom finishes, and divided lites that stay faithful to your elevation, backed by product data, shop drawings, and Bay Area installation insight before the set is locked.',
                'hero_cta' => 'Request Specs or Pricing',
                'hero_brief_title' => 'Trade support from schematic to site',
                'hero_brief_items' => [
                    ['title' => 'Early technical data', 'text' => 'Section profiles, NFRC/Title 24 values, egress checks, and shop drawings while details can still evolve.'],
                    ['title' => 'No silent substitutions', 'text' => 'We quote the exact system you drew and flag constructability or lead-time constraints early.'],
                    ['title' => 'Burlingame showroom review', 'text' => 'Walk clients through full-size Marvin, Western, All Weather, and Andersen samples in person.'],
                ],
                'hero_brief_note' => '11+ architectural manufacturer lines, backed by AAMA-certified Bay Area installation.',
                'show_bing_savings_note' => false,
                'trust_fourth_title' => 'Burlingame Trade Showroom',
                'trust_fourth_sub' => '1676 Gilbreth Rd · Client appointments',
                'pillars_kicker' => 'Built for design teams',
                'pillars_title' => 'Protect the elevation from drawings to installation',
                'pillars_intro' => 'Great window packages break down when value engineering swaps sightlines late or field details miss the architectural intent. We support your specification early and execute cleanly on site.',
                'points' => [
                    [
                        'title' => 'Product data early',
                        'text' => 'Shop drawings, rough-opening sizing, egress verification, and Title 24 glass options while the drawings can still adjust.',
                    ],
                    [
                        'title' => 'The exact specified system',
                        'text' => 'We price the window and door series you drew and speak up candidly if a span, wind load, or detail will not build as drawn.',
                    ],
                    [
                        'title' => 'Finishes matched to the room',
                        'text' => 'Exterior anodized or painted cladding, stain-grade interior woods, divided-lite bars, and architectural hardware coordinated together.',
                    ],
                    [
                        'title' => 'Showroom to field continuity',
                        'text' => 'Review full-size corner sections with clients in Burlingame, then rely on factory-trained crews who respect crisp reveals and flashing.',
                    ],
                ],
                'process_kicker' => 'Specification workflow',
                'process_title' => 'How we partner with your studio',
                'process_intro' => 'Fast technical feedback during design development so the final bid set builds cleanly without last-minute compromises.',
                'process_note_title' => 'Sightlines stay intact.',
                'process_note_text' => 'Compare Marvin, Western Window Systems, All Weather, and Andersen side by side before locking the schedule.',
                'steps' => [
                    [
                        'title' => 'Share elevations or priorities',
                        'text' => 'Send schematic drawings, window schedules, or goals around sightlines, view corridors, acoustic rating, or egress.',
                    ],
                    [
                        'title' => 'Curated options & spec data',
                        'text' => 'We return matched systems with section details, rough-opening sizing, NFRC/Title 24 values, and budget ranges.',
                    ],
                    [
                        'title' => 'Client finish & hardware review',
                        'text' => 'Meet at our Burlingame showroom to compare interior woods, dark exterior profiles, screens, and operating door tracks.',
                    ],
                    [
                        'title' => 'Exact order & clean execution',
                        'text' => 'The specified line is what gets ordered after field verification, supplied to the GC or installed by our AAMA-certified crew.',
                    ],
                ],
                'systems_kicker' => 'Architectural collections',
                'systems_title' => 'Systems selected for proportion and performance',
                'systems_intro' => 'Access narrow-frame aluminum, custom wood-clad, and expansive multi-slide door walls across leading architectural manufacturers.',
                'systems' => [
                    [
                        'name' => 'Slim-Line Aluminum & Steel',
                        'meta' => 'Western Window Systems · All Weather · Italwindows',
                        'description' => 'Minimalist dark frames, thermally broken profiles, and expansive glass spans for modern Bay Area architecture.',
                        'href' => '/windows/aluminum-windows',
                        'link_label' => 'Explore aluminum windows',
                    ],
                    [
                        'name' => 'Architectural Wood-Clad & Fiberglass',
                        'meta' => 'Marvin Ultimate / Modern / Elevate · Andersen A & E',
                        'description' => 'Custom interior species, divided-lite profiles, and factory exterior colors suited to custom homes and historic renovations.',
                        'href' => '/windows/wood-clad-windows',
                        'link_label' => 'Explore wood-clad windows',
                    ],
                    [
                        'name' => 'Multi-Slide, Bi-Fold & Glass Walls',
                        'meta' => 'Pocket · Corner · Recessed Tracks',
                        'description' => 'Engineered indoor-outdoor moving glass walls supported with shop drawings, structural header notes, and coastal ratings.',
                        'href' => '/doors/aluminum-doors',
                        'link_label' => 'Explore architectural doors',
                    ],
                ],
                'faq' => [
                    [
                        'question' => 'Can you provide product specs and Title 24 numbers before bid day?',
                        'answer' => 'Yes. Share your schematic elevations or draft schedule and we will return frame options, rough-opening allowances, egress checks, and NFRC/Title 24 performance data early in design.',
                    ],
                    [
                        'question' => 'Can we bring homeowners to your Burlingame showroom?',
                        'answer' => 'Yes. Our showroom at 1676 Gilbreth Rd in Burlingame is open for designer and client appointments so you can compare full-size profiles, exterior colors, interior woods, and hardware in person.',
                    ],
                    [
                        'question' => 'Do you handle coastal zones, WUI fire glazing, or historic Bay Area reviews?',
                        'answer' => 'Yes. We regularly supply tempered WUI-compliant packages, coastal-rated hardware and finishes, and true or simulated divided-lite profiles that satisfy strict Peninsula, Marin, and San Francisco review boards.',
                    ],
                    [
                        'question' => 'Do you work alongside the client’s general contractor or install directly?',
                        'answer' => 'Both. We can supply the full opening package directly to the GC with labeled deliveries and field verification, or provide turnkey AAMA-certified installation.',
                    ],
                ],
                'form_image' => '/webflow-assets/images/audience/audience-designers-form.jpg',
                'form_image_alt' => 'Modern corner of black-framed glass at dusk',
                'form_kicker' => 'Architectural & design desk',
                'form_title' => 'Share your elevation or spec list',
                'form_intro' => 'Tell us where the drawings stand and what has to be right. A trade specialist will respond with specs, options, or showroom availability.',
                'submit_label' => 'Connect with Trade Support',
                'questions' => [
                    ['label' => 'Where is the design?', 'options' => ['Still exploring', 'Specs before the set is locked', 'The elevations are drawn']],
                    ['label' => 'What has to be right?', 'options' => ['Sightlines', 'The finish against the rest of the room', 'Performance, light, or egress']],
                    ['label' => 'What should we return?', 'options' => ['Product options', 'Sizes that fit the opening', 'A price for the line you specified']],
                ],
                'form_id' => 'Who: Designers and Architects',
            ],
            [
                'slug' => 'builders',
                'image' => '/webflow-assets/images/audience/audience-builders.jpg',
                'image_alt' => 'New house with windows set during construction',
                'hero_image' => '/webflow-assets/images/audience/audience-builders-form.jpg',
                'hero_image_alt' => 'New construction Bay Area residence wrapped and fitted with new windows at dusk with staged lumber',
                'hero_image_position' => 'center 48%',
                'process_image' => '/webflow-assets/images/audience/audience-builders.jpg',
                'process_image_alt' => 'House-wrapped framing elevation with newly installed nail-fin windows and lumber stack',
                'title' => 'Builders',
                'eyebrow' => 'Builders & General Contractors',
                'card' => 'A trade partner for new construction and materials-only orders.',
                'h1' => 'A trade partner for the opening package',
                'lede' => 'New-construction and remodel window and door packages, supplied material-only or installed turnkey. Field-verified to the framed opening and delivered on a schedule you can build around.',
                'hero_cta' => 'Request a Package Quote',
                'hero_brief_title' => 'Built for active job sites',
                'hero_brief_items' => [
                    ['title' => 'Supply-only or turnkey set', 'text' => 'Furnish the opening package for your crew, or have our AAMA-certified installers flash and set it.'],
                    ['title' => 'Field-verified rough openings', 'text' => 'We check framed openings on site so units set cleanly without holding up stucco or siding.'],
                    ['title' => 'One order, labeled by opening', 'text' => 'Windows and exterior doors consolidated on one schedule and tagged by floor or elevation.'],
                ],
                'hero_brief_note' => 'Custom homes, ADUs, additions, and major remodels across the San Francisco Bay Area.',
                'show_bing_savings_note' => false,
                'trust_fourth_title' => 'Supply-Only or Turnkey Set',
                'trust_fourth_sub' => 'Flexible trade & install packages',
                'pillars_kicker' => 'Built for general contractors',
                'pillars_title' => 'Keep framing, inspection, and dry-in moving',
                'pillars_intro' => 'A missed egress detail or late slider stalls every trade behind it. We run clean takeoffs from your plans, confirm realistic factory lead times early, and stay responsive when field conditions shift.',
                'points' => [
                    [
                        'title' => 'Supply-only or full installation',
                        'text' => 'Keep setting with your own carpenters on material-only orders, or turn the entire opening scope over to our AAMA-certified crew.',
                    ],
                    [
                        'title' => 'Plan takeoffs built for inspection',
                        'text' => 'Itemized quotes covering sizes, nail-fin or block frames, safety tempering, egress compliance, and California Title 24 glass.',
                    ],
                    [
                        'title' => 'Timed to your dry-in calendar',
                        'text' => 'We confirm lead times before framing closes in, verify critical rough openings on site, and stage deliveries when the job is ready.',
                    ],
                    [
                        'title' => 'A dealer who answers the phone',
                        'text' => 'One Bay Area trade partner for windows, sliders, and exterior doors, with real human support whenever a site detail changes.',
                    ],
                ],
                'process_kicker' => 'Trade package workflow',
                'process_title' => 'How builder orders run',
                'process_intro' => 'Straightforward pricing, accurate field checks, and delivery timed to real construction milestones.',
                'process_note_title' => 'Plans in, dry-in on time.',
                'process_note_text' => 'Every opening checked for egress, tempered glass, and Title 24 compliance before factory release.',
                'steps' => [
                    [
                        'title' => 'Send plans or window schedule',
                        'text' => 'Tell us if you need materials-only pricing, turnkey installation, or both side by side for your bid.',
                    ],
                    [
                        'title' => 'Complete takeoff & lead times',
                        'text' => 'We return an itemized opening quote with brand options, NFRC compliance specs, and current production windows.',
                    ],
                    [
                        'title' => 'Rough-opening field check',
                        'text' => 'Once openings are framed, we verify measurements on site before releasing the final factory order.',
                    ],
                    [
                        'title' => 'Labeled delivery or AAMA set',
                        'text' => 'Product arrives tagged by opening for your crew, or our installers flash, set, seal, and walk the punch list with your super.',
                    ],
                ],
                'systems_kicker' => 'New-construction & remodel scope',
                'systems_title' => 'One source for every exterior opening',
                'systems_intro' => 'Consolidate windows, large-span sliders, and exterior doors onto one coordinated purchase order and delivery timeline.',
                'systems' => [
                    [
                        'name' => 'New-Construction Window Packages',
                        'meta' => 'Nail-Fin · Block-Frame · ADUs & Custom Builds',
                        'description' => 'Vinyl, fiberglass, aluminum, and wood-clad packages configured to pass Title 24 inspection on the first walk.',
                        'href' => '/new-construction',
                        'link_label' => 'See new construction packages',
                    ],
                    [
                        'name' => 'Multi-Slide & Patio Door Systems',
                        'meta' => 'Western · All Weather · Marvin · Milgard',
                        'description' => 'Moving glass walls and sliding patio systems coordinated early with structural headers, sill pans, and waterproofing.',
                        'href' => '/doors/aluminum-doors',
                        'link_label' => 'Explore patio door walls',
                    ],
                    [
                        'name' => 'Entry & Exterior Door Packages',
                        'meta' => 'Fiberglass · Steel · Wood Entry',
                        'description' => 'Bundle front entries and utility exterior doors onto the same schedule and job-site delivery as your windows.',
                        'href' => '/doors/fiberglass-doors',
                        'link_label' => 'Explore entry doors',
                    ],
                ],
                'faq' => [
                    [
                        'question' => 'Do you support materials-only orders without installation?',
                        'answer' => 'Yes. Many Bay Area builders purchase the complete window and exterior door package material-only, while others bring in our AAMA-certified crews for turnkey installation or specialty multi-slide sets.',
                    ],
                    [
                        'question' => 'What do you need to price a builder package?',
                        'answer' => 'A window and door schedule, architectural elevations, or a framing rough-opening list is enough to start. Tell us your preferred material tier or specified brand and we will return a clear itemized quote.',
                    ],
                    [
                        'question' => 'When should we bring Deluxe Windows into the build schedule?',
                        'answer' => 'Ideally before framing wraps so we can lock product lead times, verify header and rough-opening requirements for large doors, and align factory delivery with your dry-in target.',
                    ],
                    [
                        'question' => 'Do you provide Title 24 and NFRC documentation for city inspection?',
                        'answer' => 'Yes. Every builder package includes the NFRC labels and energy performance documentation required for California Title 24 inspection sign-off.',
                    ],
                ],
                'form_image' => '/webflow-assets/images/audience/audience-builders-form.jpg',
                'form_image_alt' => 'New house with windows set during construction',
                'form_kicker' => 'Builder & trade desk',
                'form_title' => 'Send your plans or opening scope',
                'form_intro' => 'Let us know whether you want materials-only or a set crew and where framing stands. We respond quickly with pricing and lead times.',
                'submit_label' => 'Request Builder Quote',
                'questions' => [
                    ['label' => 'What do you want from us?', 'options' => ['Material only', 'A crew to measure and set', 'Both']],
                    ['label' => 'Where is the opening?', 'options' => ['Rough openings are ready', 'Still framing', 'A remodel, not new construction']],
                    ['label' => 'What is in the package?', 'options' => ['Windows', 'Exterior doors', 'Windows and doors']],
                ],
                'form_id' => 'Who: Builders',
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::all() as $audience) {
            if ($audience['slug'] === $slug) {
                return $audience;
            }
        }

        return null;
    }

    public static function url(string $slug): string
    {
        return '/for/'.$slug;
    }

    /**
     * @param  array<string, mixed>  $audience
     */
    public static function metadata(array $audience): PageMetadata
    {
        $base = rtrim((string) config('services.sitemap.base_url', 'https://www.deluxewindows.com'), '/');
        $path = self::url((string) $audience['slug']);
        $title = $audience['title'].' | Deluxe Windows';
        $description = (string) $audience['card'];

        return new PageMetadata(
            key: 'audience-'.$audience['slug'],
            path: $path,
            title: $title,
            description: $description,
            canonical: $base.$path,
            ogTitle: $title,
            ogDescription: $description,
            ogImage: null,
            ogType: 'website',
            robots: 'noindex,nofollow',
            twitterTitle: $title,
            twitterDescription: $description,
            twitterImage: null,
            twitterCard: 'summary_large_image',
            h1: (string) $audience['h1'],
            h1Subline: '',
            faq: is_array($audience['faq'] ?? null) ? $audience['faq'] : [],
            schema: ['primary_type' => 'WebPage'],
        );
    }
}
