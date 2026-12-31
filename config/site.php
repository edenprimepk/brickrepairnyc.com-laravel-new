<?php

/*
|--------------------------------------------------------------------------
| Site content
|--------------------------------------------------------------------------
|
| Company details, the service catalogue and the reusable marketing copy
| that the front-end Blade views render. Keeping it here means the nav,
| footer, service grid, service detail pages and JSON-LD schema all stay
| in sync from one edit.
|
*/

return [

    'name' => 'Falcon Brickworks NYC',
    'tagline' => 'Brick Repair & Masonry Restoration',
    'url' => 'https://www.brickrepairnyc.com',

    // Where the admin panel keeps the images that blog posts use. A post's
    // /uploads/... image is fetched from here once and then served from a
    // local copy (BlogImageController).
    'blog_uploads' => 'https://blog.edenprime.net/public/uploads',

    'phone' => '(646) 653-3986',
    'phone_href' => 'tel:+16466533986',
    'phone_e164' => '+1-646-653-3986',
    'email' => 'info@brickrepairnyc.com',

    'address' => [
        'street' => '3467 Steenwick Ave',
        'locality' => 'Bronx',
        'region' => 'NY',
        'postal_code' => '10475',
        'full' => '3467 Steenwick Ave, Bronx, NY 10475',
    ],

    'hours' => 'Mon to Sat, 6:00 AM to 11:30 PM',
    'years' => '30+',
    'boroughs' => ['Manhattan', 'Brooklyn', 'Queens', 'The Bronx', 'Staten Island'],

    'credentials' => [
        ['abbr' => 'NYC DOT', 'name' => 'NYC Department of Transportation'],
        ['abbr' => 'NYC DOB', 'name' => 'NYC Department of Buildings'],
        ['abbr' => 'OSHA', 'name' => 'Occupational Safety and Health Administration'],
        ['abbr' => 'NYC Public Affairs', 'name' => 'NYC Public Affairs'],
    ],

    'stats' => [
        ['value' => '30+', 'label' => 'Years on NYC facades'],
        ['value' => '5', 'label' => 'Boroughs served'],
        ['value' => 'Free', 'label' => 'On-site estimates'],
        ['value' => 'Licensed', 'label' => 'Bonded and insured'],
    ],

    /*
    | Ordered service catalogue. `image` paths are relative to public/assets/img.
    */
    'services' => [

        'brick-pointing' => [
            'slug' => 'brick-pointing',
            'title' => 'Brick Pointing',
            'route' => 'frontend.services.brick-pointing',
            'summary' => 'When mortar joints crack or wash out, water gets in behind the brick and the trouble spreads from there. We cut the failed mortar out and pack in new, so the wall sheds water the way it used to.',
            'image' => 'services/a-mason-applies-cement-to-a-brick-to-build-a-wall-2025-01-08-09-24-38-utc_1_1_11zon.webp',
            'alt' => 'Mason applying fresh mortar to a brick joint',
            'meta_title' => 'Expert Brick Pointing Services in New York City',
            'meta_description' => 'Professional brick pointing services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Brick Pointing in NYC, Done Right for Over 30 Years',
            'body' => "We have been pointing brick in New York City for more than thirty years, on brownstones, walk-ups and commercial buildings. Pointing is the job that gets put off most often and costs the most later, because once water is behind the brick it does not stop at one joint. Our crews cut the old mortar out to full depth and pack in a mix matched to what is already on your wall, in color, texture and hardness. Call us and we will come look at the facade, show you what we would do and put a price on it in writing.",
            'highlights' => [
                'Joints cut to full depth and repacked, not skimmed over',
                'Mortar matched to the color, texture and hardness of the original',
                'Water stopped at the facade before it reaches interior walls',
            ],
        ],

        'tuckpointing' => [
            'slug' => 'tuckpointing',
            'title' => 'Tuckpointing',
            'route' => 'frontend.services.tuckpointing',
            'summary' => 'Faded, uneven joints make a good building look tired. Tuckpointing puts a clean line back into the brickwork and seals it against the weather at the same time.',
            'image' => 'services/warming-the-walls-of-the-house-to-the-cold-constr-2025-01-09-15-23-47-utc_10_11zon.webp',
            'alt' => 'Tuckpointing work in progress on a brick wall',
            'meta_title' => 'Expert Tuckpointing Services in New York City',
            'meta_description' => 'Professional tuckpointing services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Tuckpointing Across New York City, 30 Years In',
            'body' => "Tuckpointing is fine detail work, and after thirty years in New York City we have done a great deal of it. On a landmark brownstone it means matching the original joint line closely enough that the repair disappears. On a commercial facade it means sealing hundreds of feet of joint without leaving a patchy finish. Either way the wall ends up tighter against water than it was before we started. Ask to see work we have done near you and judge it for yourself.",
            'highlights' => [
                'Fine contrasting joint lines that sharpen up aged brickwork',
                'Historic brownstone detailing handled to landmark standards',
                'Weather-tight joints that hold their line season after season',
            ],
        ],

        'spot-pointing' => [
            'slug' => 'spot-pointing',
            'title' => 'Spot Pointing',
            'route' => 'frontend.services.spot-pointing',
            'summary' => 'If only a few joints have gone, there is no reason to repoint the whole wall. We deal with the bad spots, leave the sound brickwork alone and keep the bill sensible.',
            'image' => 'services/warming-the-walls-of-the-house-to-the-cold-constr-2025-01-09-01-07-59-utc_9_11zon.webp',
            'alt' => 'Localised mortar joint repair on a brick facade',
            'meta_title' => 'Expert Spot Pointing Services in New York City',
            'meta_description' => 'Professional spot pointing services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Spot Pointing in NYC for Walls That Are Mostly Sound',
            'body' => "Not every wall needs a full repoint. Plenty of the buildings we look at in New York City have a handful of joints that have opened up while the rest of the facade is still solid. Spot pointing deals with those areas and leaves everything else alone, which keeps the cost down and the wall looking consistent. We have been doing this for over thirty years for homeowners and building managers across the city, and the free inspection is what tells you which job you actually need.",
            'highlights' => [
                'Failed joints found during a free inspection before anything is quoted',
                'Repairs kept to the damaged areas, which keeps the cost down',
                'Color-matched mortar so the patches disappear into the wall',
            ],
        ],

        'brick-grinding' => [
            'slug' => 'brick-grinding',
            'title' => 'Brick Grinding',
            'route' => 'frontend.services.brick-grinding',
            'summary' => 'New mortar will not hold unless the old joint comes out first. We grind back to solid brick so the fresh mortar has something real to grip.',
            'image' => 'services/industrial-worker-using-an-grinder-for-cutting-and-2024-09-22-23-56-31-utc_3_3_11zon.webp',
            'alt' => 'Worker grinding out old mortar joints with an angle grinder',
            'meta_title' => 'Expert Brick Grinding Services in New York City',
            'meta_description' => 'Professional brick grinding services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Brick Grinding in NYC, the Step That Makes Repointing Last',
            'body' => "Grinding is the step nobody sees and everybody feels the results of. If the old joint is not cut back to solid brick, the new mortar has nothing to bond to and you are looking at the same failure again in a couple of winters. Our crews grind to full depth without chipping the brick face, and we run vacuum shrouds and site protection so your sidewalk and windows do not end up coated in dust. Thirty years of this in New York City, on everything from a single chimney to a full commercial facade.",
            'highlights' => [
                'Joints cut to full depth without chipping the brick face',
                'Dust kept down with vacuum shrouds and site protection',
                'Walls left ready for a repointing bond that actually holds',
            ],
        ],

        'brick-repair-replacement' => [
            'slug' => 'brick-repair-replacement',
            'title' => 'Brick Repair & Replacement',
            'route' => 'frontend.services.brick-repair',
            'summary' => 'Cracked and loose bricks are not just an eyesore. We cut out the failed units and set in replacements matched to what is already on your wall.',
            'image' => 'services/bricklayer-puts-bricks-to-make-a-wall-2024-10-18-08-17-59-utc_2_2_11zon.webp',
            'alt' => 'Bricklayer setting a replacement brick into a wall',
            'meta_title' => 'Brick Repair and Replacement Services in New York City',
            'meta_description' => 'Professional brick repair and replacement services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Brick Repair and Replacement Across New York City',
            'body' => "Bricks fail for a reason, usually water and sometimes movement. Before we replace anything we work out which one it is, because swapping the unit without fixing the cause only buys you a few years. Once we know, we cut out the spalled or cracked bricks and set in replacements sourced to match the size, color and texture of the originals. We have been doing this across New York City for more than thirty years, on jobs ranging from a single brick to a full wall section.",
            'highlights' => [
                'Spalled, cracked and shifted bricks cut out and reset',
                'Replacement units sourced to match size, color and texture',
                'Single-brick swaps through to full wall sections',
            ],
        ],

        'stoop-porch-repair' => [
            'slug' => 'stoop-porch-repair',
            'title' => 'Stoop & Porch Repair',
            'route' => 'frontend.services.stoop-porch-repair',
            'summary' => 'Cracked or sunken steps are a trip hazard before they are anything else. We rebuild the stoop or porch so it is safe underfoot and looks like it belongs on the block.',
            'image' => 'services/steptodown.com326603_6_11zon.webp',
            'alt' => 'Restored brick stoop on a New York row house',
            'meta_title' => 'Expert Stoop & Porch Services in New York City',
            'meta_description' => 'Professional stoop & porch services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Stoop and Porch Repair for New York Homes',
            'body' => "A settled stoop is one of the most common calls we get in New York City, and after thirty years we have rebuilt a lot of them. Treads sink, risers crack, the cheek walls start to lean, and what began as a small repair turns into a rebuild. We level and rebuild the steps, make the railings and landings sound again, and match the finish to the rest of the house so it does not look like a patch job. Brownstone stoop or concrete porch, the approach is the same.",
            'highlights' => [
                'Settled treads and risers levelled and rebuilt',
                'Loose railings, cheek walls and landings made sound again',
                'Finishes matched to historic brownstone detailing',
            ],
        ],

        'chimney-repair' => [
            'slug' => 'chimney-repair',
            'title' => 'Chimney Repair',
            'route' => 'frontend.services.chimney-repair',
            'summary' => 'A bad chimney leaks water into the roof and can turn into a fire risk. We rebuild crowns, repoint the stack and straighten what has shifted, all to code.',
            'image' => 'services/steptodown.com445426_8_8_11zon.webp',
            'alt' => 'Brick chimney undergoing masonry repair',
            'meta_title' => 'Expert Chimney Repair Services in New York City',
            'meta_description' => 'Professional chimney repair services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Chimney Repair in NYC, Weather-Tight and Up to Code',
            'body' => "Most chimney problems show up inside the house first, usually as a stain on a bedroom ceiling. By the time you see that, the crown or the flashing has been failing for a while. We rebuild crowns, repoint stacks, redo flashing and straighten chimneys that have leaned or settled, and the work is done to New York City fire and building code. Thirty years in this city, on brownstones and commercial buildings alike. Call for an inspection and we will tell you what it actually needs.",
            'highlights' => [
                'Crown rebuilds and flashing repairs that stop roof leaks',
                'Leaning and settled stacks straightened or rebuilt',
                'Work completed to New York City fire and building code',
            ],
        ],

        'brick-parapet-restoration' => [
            'slug' => 'brick-parapet-restoration',
            'title' => 'Brick Parapet Restoration',
            'route' => 'frontend.services.parapet-restoration',
            'summary' => 'The parapet takes the worst of the weather and keeps it off your roof. We rebuild or reinforce it so the leaks stop and the wall passes inspection.',
            'image' => 'services/brick parapet.webp',
            'alt' => 'Brick parapet wall being restored on a rooftop',
            'meta_title' => 'Brick Parapet Restoration Services in New York City',
            'meta_description' => 'Professional brick parapet repair services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Brick Parapet Restoration for NYC Buildings',
            'body' => "The parapet takes weather from both sides, and it is usually the first thing a facade inspection flags. We rebuild leaning and bulging parapets back to plumb, reset and seal the coping stones, and document the work so it supports your filing. We have been doing parapet restoration in New York City for over thirty years, for co-op boards, building managers and homeowners. If yours is cracked or moving, it is worth looking at before the next inspection cycle rather than after.",
            'highlights' => [
                'Leaning, bulging and cracked parapets rebuilt to plumb',
                'Coping stones reset and sealed against water entry',
                'Documentation to support facade inspection filings',
            ],
        ],

        'brick-wall-repair' => [
            'slug' => 'brick-wall-repair',
            'title' => 'Brick Wall Repair',
            'route' => 'frontend.services.brick-wall-repair',
            'summary' => 'A wall that is bulging, cracked or leaning is telling you something. We work out why, stabilize it, and fix the drainage that usually caused it.',
            'image' => 'services/steptodown.com254736_5_5_11zon.webp',
            'alt' => 'Repaired exterior brick wall on a New York building',
            'meta_title' => 'Expert Brick Wall Repair Services in New York City',
            'meta_description' => 'Professional brick wall repair services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Brick Wall Repair in NYC, Fixed at the Cause',
            'body' => "Cracks in a brick wall are a symptom, not the problem. We trace them back to the cause, which is nearly always water getting in somewhere it should not, and deal with that before we touch the cosmetics. Bulged sections get rebuilt and re-anchored, drainage and weep detailing get corrected, and the repair is matched to the existing brickwork so the wall reads as one piece again. More than thirty years of this across New York City, on both residential and commercial buildings.",
            'highlights' => [
                'Structural cracks traced to the cause, not just filled in',
                'Bulged sections rebuilt and re-anchored',
                'Drainage and weep detailing corrected to keep walls dry',
            ],
        ],

        'brick-steps-repair' => [
            'slug' => 'brick-steps-repair',
            'title' => 'Brick Steps Repair',
            'route' => 'frontend.services.brick-steps-repair',
            'summary' => 'Worn steps get more dangerous every winter. We rebuild the treads, risers and landings so the entrance is even underfoot and easy to walk.',
            'image' => 'services/brick steps repair.webp',
            'alt' => 'Rebuilt brick front steps on a residential property',
            'meta_title' => 'Expert Brick Steps Repair Services in New York City',
            'meta_description' => 'Professional brick steps repair services for residential and commercial properties across NYC. Contact us today for high-quality masonry solutions.',
            'h1' => 'Brick Steps Repair Across New York City',
            'body' => "Brick steps take more abuse than any other masonry on a building. Water sits on them, salt eats at the joints, and every freeze pushes things a little further apart. We rebuild treads, risers and landings to an even rise, use a finish that is not slippery in the rain, and match the new masonry to what is already there. Thirty years of doing this in New York City, on historic brownstone stoops and modern entryways both.",
            'highlights' => [
                'Uneven and cracked treads rebuilt to a safe, even rise',
                'Slip-resistant finishes on high-traffic entries',
                'Masonry matched so the new work reads as original',
            ],
        ],
    ],

    'process' => [
        [
            'title' => 'Free inspection',
            'body' => 'We come out, walk the facade with you and photograph what we find. Then we explain what is going on in plain language. There is no charge for the visit and nobody will call you afterwards to push a sale.',
        ],
        [
            'title' => 'Itemized written estimate',
            'body' => 'You get the scope, the materials and the timeline in writing before anyone starts. Whatever you approve is what you pay. If we open something up and find a surprise, we stop and talk to you first.',
        ],
        [
            'title' => 'Permits and site protection',
            'body' => 'Sidewalks, windows and landscaping get covered before the first tool comes out. We file whatever permits the job needs, and every crew on your building is OSHA trained.',
        ],
        [
            'title' => 'Walkthrough and cleanup',
            'body' => 'We go over every repair with you before the equipment leaves. The site gets swept, and anything we moved goes back where it was.',
        ],
    ],

    'why' => [
        [
            'title' => 'We only do masonry',
            'body' => 'Our masons do brickwork and not much else. That focus is why we can usually tell you what is happening to a wall before we open anything up.',
            'image' => 'choose-1.jpg',
        ],
        [
            'title' => 'Good materials',
            'body' => 'We buy decent brick and mortar and mix to match what is already on your building. Cheap material is the reason a lot of repairs have to be done twice.',
            'image' => 'choose-3.jpg',
        ],
        [
            'title' => 'Priced for your building',
            'body' => 'No two buildings fail in the same way. We price the job in front of us, whether that is six joints on a chimney or a whole facade.',
            'image' => 'choose-2.jpg',
        ],
        [
            'title' => 'You know where you stand',
            'body' => 'A written scope, a real timeline and a number that does not move. If something does change, you hear it from us before it costs you anything.',
            'image' => 'choose-4.jpg',
        ],
    ],

    'testimonials' => [
        [
            'quote' => 'Falcon Brickworks NYC did an outstanding job on our brownstone facade. The team was punctual, professional, and kept the area clean throughout the process. They matched the old brick perfectly. We couldn’t be happier with the result. Highly recommended!',
            'name' => 'John P.',
            'location' => 'Brooklyn, NY',
        ],
        [
            'quote' => 'We hired Falcon Brickworks NYC for chimney restoration and pointing work, and they exceeded expectations. Great communication, fair pricing, and skilled workmanship. Our home looks great, and they even helped us with filing the necessary permits.',
            'name' => 'Samantha R.',
            'location' => 'Queens, NY',
        ],
        [
            'quote' => 'Very reliable and experienced team. They repaired a damaged brick wall in our courtyard and finished everything on time. The quality of work is top-notch and they’re very responsive if you have questions. Would definitely hire them again.',
            'name' => 'Anthony G.',
            'location' => 'Manhattan, NY',
        ],
        [
            'quote' => 'After years of patchy repairs from other contractors, Falcon Brickworks NYC finally got the job done right. Their crew handled our parapet restoration with care and precision. The difference is night and day. A+ service from start to finish!',
            'name' => 'Linda M.',
            'location' => 'Bronx, NY',
        ],
    ],

    'gallery' => [
        ['image' => 'blog-1.jpg', 'caption' => 'Brick Pointing'],
        ['image' => 'blog-2.jpg', 'caption' => 'Brick Pointing NYC'],
        ['image' => 'blog-3.jpg', 'caption' => 'Brick Work NYC'],
        ['image' => 'blog-4.jpg', 'caption' => 'Brick Wall Repair'],
        ['image' => 'newimg1.jpg', 'caption' => 'Brick Repair NYC'],
        ['image' => 'who-we-are.jpg', 'caption' => 'Brick Replacement'],
    ],

    'faqs' => [
        [
            'q' => 'What is brick repair, and why is it necessary?',
            'a' => 'Brick repair means fixing damaged or deteriorating brick and mortar so the wall keeps doing its job. Left alone, a small failure lets water in and turns into a much bigger one.',
        ],
        [
            'q' => 'How do I identify if my bricks need repair?',
            'a' => 'Look for cracks, chips, flaking faces, loose bricks or mortar you can scrape out with a key. Damp patches on interior walls are another sign.',
        ],
        [
            'q' => 'What is the importance of brick maintenance?',
            'a' => 'It keeps water out, which is what causes mold, efflorescence and the freeze damage that pushes a wall apart.',
        ],
        [
            'q' => 'How often should I schedule brick maintenance?',
            'a' => 'A look every couple of years is usually enough, with cleaning and sealing roughly every two to three years depending on exposure.',
        ],
        [
            'q' => 'Can Falcon Brickworks NYC match the color and texture?',
            'a' => 'Yes. We match mortar by color and hardness and source replacement brick to suit, so repairs blend into the wall.',
        ],
        [
            'q' => 'What is brick repointing?',
            'a' => 'Repointing is cutting out failed mortar between the bricks and packing in new. It is the most common masonry repair we do.',
        ],
        [
            'q' => 'What is the cost of brick repair?',
            'a' => 'It depends on the size of the job and how much of the wall is affected. The inspection and estimate are free, so you get a real number before deciding.',
        ],
        [
            'q' => 'Is Falcon Brickworks NYC insured?',
            'a' => 'Yes. We carry full insurance and are happy to send a certificate before work starts.',
        ],
        [
            'q' => 'Do you offer emergency services?',
            'a' => 'Yes. If something is unsafe or actively leaking, call us and we will get someone out.',
        ],
        [
            'q' => 'Can you work on historical properties?',
            'a' => 'Yes. A lot of our work is on brownstones and older buildings where the repair has to match the original detailing.',
        ],
    ],
];
