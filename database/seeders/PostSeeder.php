<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::insert([
            [
                'title' => 'Why Kotda is the Next Investment Hotspot',
                'slug' => 'why-kotda-is-the-next-investment-hotspot',
                'excerpt' => 'With the expressway operational and the airport approved, Kotda\'s highway corridor is drawing serious investor attention.',
                'content' => '<p>Kotda is emerging as one of the most talked-about investment corridors near Dholera SIR. With the Ahmedabad-Bhavnagar Highway (NH-751) now operational and Dholera International Airport under construction, the region is seeing unprecedented interest from investors.</p><p>The Tata Electronics semiconductor fabrication plant, reported at ₹91,000 crore, is already under construction. This anchor project alone is expected to create thousands of high-skilled jobs, driving housing demand across the wider corridor.</p><p>What makes Kotda stand out is its position on an established highway with existing local activity — unlike schemes deep inside still-developing activation zones. Buyers can drive to the site today, see the road frontage, and make an informed decision.</p>',
                'featured_image' => 'assets/img/blog/48eaef25ba7b9f00fb81b0d5550788adf3b3c795-1200x800.avif',
                'category' => 'Location',
                'is_published' => true,
                'published_at' => '2026-06-15 10:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tata Semiconductor: A Game-Changer for Dholera Real Estate',
                'slug' => 'tata-semiconductor-game-changer-dholera-real-estate',
                'excerpt' => 'The Rs 91,000 crore fab under construction will bring thousands of high-skilled jobs — and housing demand — to the region.',
                'content' => '<p>The Tata Electronics semiconductor fabrication plant being built at Dholera SIR represents one of the largest single investments in Gujarat\'s recent history. Reported at approximately ₹91,000 crore, the facility is being developed in partnership with Powerchip Semiconductor Manufacturing Corporation.</p><p>A semiconductor fab of this scale doesn\'t just bring direct employment — it creates an entire ecosystem. Supporting industries, component suppliers, logistics providers, and service businesses will all establish a presence nearby. Each of these brings workers who need housing.</p><p>For plot investors in Kotda, this means sustained housing demand over the coming years as the fab ramps up production and supporting industries cluster around it.</p>',
                'featured_image' => 'assets/img/blog/semiconductor.webp',
                'category' => 'Industry',
                'is_published' => true,
                'published_at' => '2026-05-20 14:30:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'NRI Guide: Investing in The Hanudharaa from Abroad',
                'slug' => 'nri-guide-investing-hanudharaa-from-abroad',
                'excerpt' => 'Step-by-step process for NRIs to secure a gated plot in Kotda, with full documentation and remote management.',
                'content' => '<p>Non-Resident Indians looking to invest in Indian real estate face unique challenges — from documentation requirements to remote property management. This guide walks NRIs through the process of securing a freehold plot at The Hanudharaa in Kotda, Dholera.</p><p><strong>Step 1: Documentation</strong> — NRIs need a valid passport, PAN card (or Form 60), and proof of overseas address. All documents must be self-attested.</p><p><strong>Step 2: Power of Attorney</strong> — If you cannot be present for registration, you can execute a Power of Attorney in favor of a trusted representative in India. This must be notarized and apostilled in your country of residence.</p><p><strong>Step 3: Title Verification</strong> — Always conduct independent title verification through a local legal advisor before making any payment.</p><p><strong>Step 4: FEMA Compliance</strong> — NRI property purchases in India are governed by FEMA regulations. Funds must be remitted through normal banking channels via NRE/NRO accounts.</p>',
                'featured_image' => 'assets/img/blog/3c7af0b56a7cbf9685dbd8bbd30b11b534c207b5-1200x800.webp',
                'category' => 'NRI',
                'is_published' => true,
                'published_at' => '2026-04-10 09:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
