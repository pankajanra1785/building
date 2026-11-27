<?php
/**
 * Service locations – Badangpet & Hyderabad South corridor
 */
declare(strict_types=1);

function get_locations(): array
{
    static $locations = null;
    if ($locations !== null) {
        return $locations;
    }

    $raw = [
        // Priority 1 — Core catchment
        ['slug' => 'badangpet', 'name' => 'Badangpet', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'residential villas, gated plots and mixed-use buildings', 'hook' => 'As our home base near Almasguda, Badangpet projects get fast site visits, drawing coordination and construction follow-up.'],
        ['slug' => 'almasguda', 'name' => 'Almasguda', 'aliases' => ['Almasinda'], 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'independent houses, duplexes and plot developments', 'hook' => 'Almasguda clients work with a local consultancy that understands plot sizes, setbacks and practical build sequences for the area.'],
        ['slug' => 'nadargul', 'name' => 'Nadargul', 'aliases' => ['Nadergul'], 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'homes, small commercial spaces and plot layouts', 'hook' => 'Nadargul (Nadergul) owners need clear structural advice that matches growing residential density and newer road networks.'],
        ['slug' => 'meerpet', 'name' => 'Meerpet', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'apartments, independent houses and commercial fit-outs', 'hook' => 'Meerpet’s mix of older homes and newer apartments benefits from careful RCC checks, estimation clarity and buildable architectural plans.'],
        ['slug' => 'jillelguda', 'name' => 'Jillelguda', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'residential construction and renovation strengthening', 'hook' => 'Jillelguda projects often need practical engineering that respects tight plots, neighbour walls and phased construction.'],
        ['slug' => 'balapur', 'name' => 'Balapur', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'homes, shops and community buildings', 'hook' => 'Balapur clients prefer transparent BOQ support and structural detailing before casting critical members.'],
        ['slug' => 'bn-reddy-nagar', 'name' => 'BN Reddy Nagar', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'residential and neighbourhood commercial buildings', 'hook' => 'BN Reddy Nagar work typically needs fast coordination between architecture, structure and municipal plan requirements.'],
        ['slug' => 'turkayamjal', 'name' => 'Turkayamjal', 'priority' => 1, 'region' => 'Ranga Reddy', 'focus' => 'villas, farmhouse-style homes and plotted developments', 'hook' => 'Turkayamjal’s expanding residential pockets need soil-aware foundations, clear layouts and cost-controlled execution.'],
        ['slug' => 'gurramguda', 'name' => 'Gurramguda', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'independent homes and small apartment blocks', 'hook' => 'Gurramguda owners get local structural engineering with attention to parking loads, staircase detailing and long-term durability.'],
        ['slug' => 'siva-sai-puram', 'name' => 'Siva Sai Puram', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'residential plots and custom home design', 'hook' => 'Siva Sai Puram home builders benefit from early design decisions that keep architecture and structure aligned.'],
        ['slug' => 'madhura-nagar', 'name' => 'Madhura Nagar', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'family homes and local commercial spaces', 'hook' => 'Madhura Nagar projects are planned with practical room layouts, safe structural systems and clear construction stages.'],
        ['slug' => 'hanuman-nagar', 'name' => 'Hanuman Nagar', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'residential construction and plan approvals support', 'hook' => 'Hanuman Nagar clients value dependable documentation, reinforcement detailing and on-call engineering guidance.'],
        ['slug' => 'visaka-nagar', 'name' => 'Visaka Nagar', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'homes and plot-based construction', 'hook' => 'Visaka Nagar builds get drawing-led execution support so site decisions stay close to approved structural intent.'],
        ['slug' => 'prashanth-hills', 'name' => 'Prashanth Hills', 'priority' => 1, 'region' => 'Hyderabad South', 'focus' => 'premium residences and villa-style homes', 'hook' => 'Prashanth Hills homes often need refined architectural detailing paired with robust RCC and steel design.'],
        ['slug' => 'adibatla', 'name' => 'Adibatla', 'priority' => 1, 'region' => 'Ranga Reddy', 'focus' => 'industrial, warehouse and supporting residential builds', 'hook' => 'Adibatla’s industrial corridor needs structures planned for equipment loads, larger spans and phased expansion.'],

        // Priority 2 — Nearby residential & growing areas
        ['slug' => 'jalpally', 'name' => 'Jalpally', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'growing residential communities and plot construction', 'hook' => 'Jalpally’s growth means owners need early estimation, layout planning and foundation decisions that age well.'],
        ['slug' => 'pahadi-shareef', 'name' => 'Pahadi Shareef', 'priority' => 2, 'region' => 'Hyderabad South', 'focus' => 'homes, community facilities and commercial units', 'hook' => 'Pahadi Shareef projects benefit from local site understanding and clear structural documentation for approvals.'],
        ['slug' => 'mamidipally', 'name' => 'Mamidipally', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'residential plots and low-rise construction', 'hook' => 'Mamidipally owners get practical architecture and engineering support suited to developing neighbourhood streets and plot sizes.'],
        ['slug' => 'kurmalguda', 'name' => 'Kurmalguda', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'independent houses and layout-driven builds', 'hook' => 'Kurmalguda construction works better when survey, layout and structural grids are locked early.'],
        ['slug' => 'tukkuguda', 'name' => 'Tukkuguda', 'aliases' => ['Thukkuguda'], 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'homes near industrial and logistics corridors', 'hook' => 'Tukkuguda (Thukkuguda) projects often need durable detailing and cost clarity for long-term residential use.'],
        ['slug' => 'mankhal', 'name' => 'Mankhal', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'industrial support buildings and staff housing', 'hook' => 'Mankhal work is planned for functional spans, service loads and straightforward construction sequencing.'],
        ['slug' => 'bongloor', 'name' => 'Bongloor', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'plotted homes and emerging residential clusters', 'hook' => 'Bongloor clients receive layout, structural and estimation support that keeps first-phase builds financially controlled.'],
        ['slug' => 'kongara-kalan', 'name' => 'Kongara Kalan', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'residential and light industrial buildings', 'hook' => 'Kongara Kalan projects get engineering that balances site access, soil conditions and practical architectural planning.'],
        ['slug' => 'raviryala', 'name' => 'Raviryala', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'industrial and supporting infrastructure buildings', 'hook' => 'Raviryala structures are designed with clearer load paths, serviceability checks and buildable detailing.'],
        ['slug' => 'maheshwaram', 'name' => 'Maheshwaram', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'homes, warehouses and mixed developments', 'hook' => 'Maheshwaram’s spread of residential and logistics uses needs flexible planning with strong structural fundamentals.'],
        ['slug' => 'kandukur', 'name' => 'Kandukur', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'rural-urban residential and institutional builds', 'hook' => 'Kandukur projects are supported with survey-led planning and structural design suited to local construction practices.'],
        ['slug' => 'ibrahimpatnam', 'name' => 'Ibrahimpatnam', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'town residential, commercial and institutional works', 'hook' => 'Ibrahimpatnam clients get end-to-end consultancy from concept architecture to structural drawings and BOQ.'],
        ['slug' => 'pocharam', 'name' => 'Pocharam', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'homes and small commercial developments', 'hook' => 'Pocharam builds benefit from clear drawings, reinforcement schedules and supervision checkpoints at critical stages.'],
        ['slug' => 'manchal', 'name' => 'Manchal', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'residential and community building projects', 'hook' => 'Manchal owners work with a consultancy that keeps design intent practical for local contractors and material availability.'],
        ['slug' => 'yacharam', 'name' => 'Yacharam', 'priority' => 2, 'region' => 'Ranga Reddy', 'focus' => 'homes, farmhouses and institutional facilities', 'hook' => 'Yacharam projects need careful foundation thinking and layout planning across larger or irregular plots.'],

        // Priority 3 — Hyderabad lead expansion
        ['slug' => 'lb-nagar', 'name' => 'LB Nagar', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'apartments, commercial buildings and renovations', 'hook' => 'LB Nagar property owners need fast, code-aware structural advice for busy urban plots and mixed-use buildings.'],
        ['slug' => 'vanasthalipuram', 'name' => 'Vanasthalipuram', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'residential apartments and independent houses', 'hook' => 'Vanasthalipuram projects get architectural planning and RCC design that respect dense neighbourhood constraints.'],
        ['slug' => 'hayathnagar', 'name' => 'Hayathnagar', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'homes, shops and mid-rise residential buildings', 'hook' => 'Hayathnagar clients value estimation transparency and structural clarity before committing to construction budgets.'],
        ['slug' => 'saroornagar', 'name' => 'Saroornagar', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'residential and commercial redevelopment', 'hook' => 'Saroornagar work often involves upgrading older properties with safer structural systems and better space planning.'],
        ['slug' => 'karmanghat', 'name' => 'Karmanghat', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'family homes and neighbourhood commercial units', 'hook' => 'Karmanghat builds are guided with drawing-led execution and quality checkpoints for foundations and slabs.'],
        ['slug' => 'champapet', 'name' => 'Champapet', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'residential construction and plan consultancy', 'hook' => 'Champapet owners get practical design packages that contractors can follow without guesswork.'],
        ['slug' => 'dilsukhnagar', 'name' => 'Dilsukhnagar', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'commercial fit-outs, shops and residential upgrades', 'hook' => 'Dilsukhnagar’s commercial energy needs structures and interiors planned for heavy use, access and compliance.'],
        ['slug' => 'gaddiannaram', 'name' => 'Gaddiannaram', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'homes and street-facing commercial buildings', 'hook' => 'Gaddiannaram projects benefit from compact architectural planning and reliable structural detailing.'],
        ['slug' => 'nallagandla', 'name' => 'Nallagandla', 'priority' => 3, 'region' => 'Hyderabad West', 'focus' => 'premium apartments, villas and gated community homes', 'hook' => 'Nallagandla clients expect refined architecture with strong engineering — from facade intent to slab and staircase design.'],
        ['slug' => 'chaitanyapuri', 'name' => 'Chaitanyapuri', 'priority' => 3, 'region' => 'Hyderabad East', 'focus' => 'residential and mixed neighbourhood buildings', 'hook' => 'Chaitanyapuri construction support focuses on safe RCC practice, BOQ clarity and timely drawing revisions.'],

        // Priority 4 — Wider reach
        ['slug' => 'shamshabad', 'name' => 'Shamshabad', 'priority' => 4, 'region' => 'Hyderabad South / Airport corridor', 'focus' => 'homes, hospitality and logistics-linked buildings', 'hook' => 'Shamshabad’s airport corridor growth needs durable design for residential and commercial projects with clear schedules.'],
        ['slug' => 'rajendra-nagar', 'name' => 'Rajendra Nagar', 'priority' => 4, 'region' => 'Hyderabad South', 'focus' => 'residential, institutional and research-campus support buildings', 'hook' => 'Rajendra Nagar projects are planned with careful site response, structural efficiency and clean documentation.'],
        ['slug' => 'attapur', 'name' => 'Attapur', 'priority' => 4, 'region' => 'Hyderabad South-West', 'focus' => 'apartments, villas and commercial developments', 'hook' => 'Attapur’s rapid residential demand needs architecture and structure coordinated for parking, services and liveability.'],
        ['slug' => 'uppal', 'name' => 'Uppal', 'priority' => 4, 'region' => 'Hyderabad East', 'focus' => 'mid-rise residential and commercial buildings', 'hook' => 'Uppal owners get IS-code structural design with practical architectural layouts for urban plots.'],
        ['slug' => 'nagole', 'name' => 'Nagole', 'priority' => 4, 'region' => 'Hyderabad East', 'focus' => 'apartments, duplexes and neighbourhood retail', 'hook' => 'Nagole projects benefit from metro-adjacent density planning with safe structural systems and clear BOQs.'],
        ['slug' => 'kothapet', 'name' => 'Kothapet', 'priority' => 4, 'region' => 'Hyderabad East', 'focus' => 'residential and fruit-market adjacent commercial spaces', 'hook' => 'Kothapet construction consultancy balances busy-site realities with accurate drawings and quality checkpoints.'],
        ['slug' => 'ranga-reddy-nagar', 'name' => 'Ranga Reddy Nagar', 'priority' => 4, 'region' => 'Hyderabad', 'focus' => 'homes and local commercial buildings', 'hook' => 'Ranga Reddy Nagar clients receive full-service design support from concept to structural detailing.'],
        ['slug' => 'nacharam', 'name' => 'Nacharam', 'priority' => 4, 'region' => 'Hyderabad East', 'focus' => 'industrial, laboratory and residential support buildings', 'hook' => 'Nacharam projects often need specialised load planning, service coordination and durable structural detailing.'],
        ['slug' => 'ghatkesar', 'name' => 'Ghatkesar', 'priority' => 4, 'region' => 'Hyderabad East / ORR', 'focus' => 'homes, townships and institutional campuses', 'hook' => 'Ghatkesar’s ORR-linked growth needs scalable planning, estimation discipline and strong foundation design.'],
        ['slug' => 'secunderabad', 'name' => 'Secunderabad', 'priority' => 4, 'region' => 'Hyderabad Twin City', 'focus' => 'heritage-adjacent renovations, commercial and residential works', 'hook' => 'Secunderabad projects need careful assessment of existing structures plus modern design for extensions and new builds.'],
    ];

    $locations = [];
    foreach ($raw as $i => $row) {
        $name = $row['name'];
        $slug = $row['slug'];
        $aliases = $row['aliases'] ?? [];
        $aliasText = $aliases ? ' (also known as ' . implode(', ', $aliases) . ')' : '';
        $priority = (int) $row['priority'];
        $region = $row['region'];
        $focus = $row['focus'];
        $hook = $row['hook'];

        $primary = "building construction in {$name}";
        $keywords = location_keywords($name, $aliases);

        $locations[$slug] = [
            'slug' => $slug,
            'name' => $name,
            'aliases' => $aliases,
            'priority' => $priority,
            'priority_label' => priority_label($priority),
            'region' => $region,
            'focus' => $focus,
            'hook' => $hook,
            'primary_keyword' => $primary,
            'meta_title' => "Building Construction in {$name} | House & Building Contractors | Mokshitha Associates",
            'meta_desc' => "Looking for building construction in {$name}? Mokshitha Associates offers house construction, residential building construction, architectural design, structural engineering and turnkey building support in {$name}, {$region}. Call " . SITE_PHONE . ".",
            'keywords' => $keywords,
            'hero_title' => "Building Construction Services in {$name}",
            'hero_lead' => "Mokshitha Associates is a building construction company serving {$name}{$aliasText} with house construction, residential & commercial building construction, architectural planning, structural design, estimation and site-ready building execution support.",
            'about' => build_location_about($name, $aliasText, $region, $focus, $hook),
            'local_points' => build_location_points($name, $focus, $priority),
            'services_intro' => "For building construction in {$name}, we cover planning, architecture, structure, estimation and construction guidance under one team — so your building project stays coordinated from foundation to finishing decisions.",
            'why' => build_location_why($name, $region),
            'faqs' => build_location_faqs($name, $region),
            'wa_message' => "Hello Mokshitha Associates, I need building construction / house construction services in {$name}. Please guide me.",
        ];
    }

    return $locations;
}

function priority_label(int $priority): string
{
    return match ($priority) {
        1 => 'Core service areas',
        2 => 'Nearby residential & growing areas',
        3 => 'Hyderabad expansion locations',
        default => 'Wider Hyderabad reach',
    };
}

function location_keywords(string $name, array $aliases): string
{
    $parts = [
        "building construction in {$name}",
        "house construction in {$name}",
        "home construction {$name}",
        "residential building construction {$name}",
        "building contractors in {$name}",
        "building construction company {$name}",
        "house builders {$name} Hyderabad",
        "new house construction {$name}",
        "commercial building construction {$name}",
        "villa construction {$name}",
        "RCC building construction {$name}",
        "building plan approval {$name}",
        "construction cost estimation {$name}",
        'Mokshitha Associates',
        'building construction Hyderabad',
        'house construction Badangpet',
    ];
    foreach ($aliases as $a) {
        $parts[] = "building construction in {$a}";
        $parts[] = "house construction in {$a}";
        $parts[] = "building contractors {$a}";
    }
    return implode(', ', $parts);
}

function build_location_about(string $name, string $aliasText, string $region, string $focus, string $hook): string
{
    return "If you are searching for building construction in {$name}{$aliasText}, Mokshitha Associates helps you plan and build with clarity. We support house construction, residential building construction and commercial building projects across {$region} — including {$focus}. {$hook} From architectural planning and structural design to estimation, permissions support and construction-stage guidance, our Badangpet-based team stays close enough for practical site decisions that protect cost, quality and timelines.";
}

function build_location_points(string $name, string $focus, int $priority): array
{
    $base = [
        [
            'title' => "Building construction expertise in {$name}",
            'text' => "We plan house and building construction around local plot sizes, access and construction practices common in {$name}.",
        ],
        [
            'title' => 'House construction with clear drawings',
            'text' => 'Architecture and structural drawings guide foundations, columns, beams and slabs so your building construction stays accurate on site.',
        ],
        [
            'title' => 'Transparent building cost planning',
            'text' => "Estimation and BOQ support help {$name} homeowners and builders control material quantities before construction starts.",
        ],
        [
            'title' => 'Safe, durable building standards',
            'text' => 'Building construction checks follow IS-code intent for load paths, reinforcement detailing and long-term durability.',
        ],
    ];
    if ($priority === 1) {
        $base[0]['text'] = "As a core area near Badangpet, building construction projects in {$name} get faster site coordination for {$focus}.";
    } elseif ($priority === 3) {
        $base[1]['text'] = "Urban house construction in {$name} often needs tighter planning for parking, setbacks and neighbour walls — our building drawings reflect that.";
    }
    return $base;
}

function build_location_why(string $name, string $region): array
{
    return [
        [
            'title' => 'Complete building construction support',
            'text' => "From plan to structure to estimation, one team handles the key decisions behind building construction in {$name}.",
        ],
        [
            'title' => 'Local house builders’ partner',
            'text' => "Operating from Badangpet, we support house construction and building projects across {$name} and {$region}.",
        ],
        [
            'title' => 'Contractor-ready documentation',
            'text' => 'Your building contractor gets clear drawings and schedules, reducing confusion during casting and brickwork stages.',
        ],
        [
            'title' => 'Human guidance, not jargon',
            'text' => 'We explain building options, costs and construction stages in simple language so you can decide confidently.',
        ],
    ];
}

function build_location_faqs(string $name, string $region): array
{
    return [
        [
            'q' => "Do you offer building construction services in {$name}?",
            'a' => "Yes. Mokshitha Associates provides building construction support in {$name} including house construction, residential building construction, architectural planning, structural design, estimation and construction-stage guidance for {$region} projects.",
        ],
        [
            'q' => "Can you help with house construction on my plot in {$name}?",
            'a' => "Yes. We help with house construction planning in {$name} — from building layout and elevations to RCC structural design, BOQ and practical site coordination with your building contractor.",
        ],
        [
            'q' => "Are you a building construction company near {$name}?",
            'a' => "We are a building design and construction consultancy based near Badangpet, serving {$name} with end-to-end building construction planning, engineering and execution support.",
        ],
        [
            'q' => "What details do you need to start building construction in {$name}?",
            'a' => 'Share plot location in ' . $name . ', plot size, number of floors, building type (house, duplex, apartment or commercial) and any existing plans. Call or WhatsApp ' . SITE_PHONE . ' to begin.',
        ],
        [
            'q' => "Do you provide building construction cost estimation in {$name}?",
            'a' => "Yes. Construction cost estimation and BOQ help {$name} clients plan budgets, compare contractor quotes and control variations during house and building construction.",
        ],
    ];
}

function get_location(string $slug): ?array
{
    $all = get_locations();
    return $all[$slug] ?? null;
}

function get_locations_by_priority(): array
{
    $grouped = [1 => [], 2 => [], 3 => [], 4 => []];
    foreach (get_locations() as $loc) {
        $grouped[(int) $loc['priority']][] = $loc;
    }
    return $grouped;
}

function get_nearby_locations(string $slug, int $limit = 8): array
{
    $all = array_values(get_locations());
    $current = get_location($slug);
    if (!$current) {
        return [];
    }
    $same = [];
    $other = [];
    foreach ($all as $loc) {
        if ($loc['slug'] === $slug) {
            continue;
        }
        if ((int) $loc['priority'] === (int) $current['priority']) {
            $same[] = $loc;
        } else {
            $other[] = $loc;
        }
    }
    $pool = array_merge($same, $other);
    return array_slice($pool, 0, $limit);
}

function location_url(string $slug = ''): string
{
    if ($slug === '') {
        return url('locations.php');
    }
    return url('locations/' . rawurlencode($slug));
}
