<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Tech Startup Growth Campaign - 500K Followers in 3 Months',
                'slug' => 'tech-startup-growth-campaign',
                'description' => 'Led a comprehensive social media strategy for a B2B tech startup, resulting in explosive growth across TikTok, Instagram, and LinkedIn. Developed viral-worthy content calendars, executed influencer collaborations, and implemented data-driven posting strategies.',
                'type' => 'social_media_campaign',
                'technologies' => ['TikTok', 'Instagram', 'LinkedIn', 'Content Strategy'],
                'key_features' => [
                    ['title' => '500K followers gained', 'description' => 'Achieved 500K new followers in just 3 months', 'icon' => '📈'],
                    ['title' => 'Viral content', 'description' => '15+ videos with 1M+ views each', 'icon' => '🎥'],
                    ['title' => 'Brand awareness', 'description' => '300% increase in brand mentions', 'icon' => '🎯'],
                    ['title' => 'Engagement rate', 'description' => 'Maintained 8-12% engagement rate across platforms', 'icon' => '💬'],
                ],
                'demo_url' => 'https://instagram.com/techstartup.official',
                'completion_date' => '2024-03-15',
                'status' => 'completed',
                'is_featured' => true,
                'duration' => '90',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/social-campaign-1.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/social-campaign-1-cover.jpg',
            ],
            [
                'title' => 'E-commerce Brand Rebranding - Visual Identity & Content Strategy',
                'slug' => 'ecommerce-brand-rebranding',
                'description' => 'Developed comprehensive digital strategy for e-commerce brand rebranding including content calendar, visual identity, and multi-platform social media strategy. Created cohesive brand voice across all channels.',
                'type' => 'digital_strategy',
                'technologies' => ['Brand Strategy', 'Content Planning', 'Analytics', 'Copywriting'],
                'key_features' => [
                    ['title' => 'Brand guidelines', 'description' => 'Created comprehensive 50-page brand guideline document', 'icon' => '📋'],
                    ['title' => 'Content calendar', 'description' => '6-month strategic content calendar with 200+ posts', 'icon' => '📅'],
                    ['title' => 'Audience analysis', 'description' => 'Deep-dive market research and competitor analysis', 'icon' => '🔍'],
                    ['title' => 'Growth projection', 'description' => 'Expected 250% revenue increase within 6 months', 'icon' => '📊'],
                ],
                'demo_url' => 'https://instagram.com/brandexample',
                'completion_date' => '2024-01-20',
                'status' => 'completed',
                'is_featured' => true,
                'duration' => '42',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/strategy-1.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/strategy-1-cover.jpg',
            ],
            [
                'title' => 'Cinematic Product Videos & Promotional Content Series',
                'slug' => 'cinematic-product-videos',
                'description' => 'Created a series of 12 high-quality cinematic product videos with professional color grading, motion graphics, and sound design. Perfect for TikTok, Instagram Reels, and YouTube Shorts campaigns.',
                'type' => 'video_production',
                'technologies' => ['Adobe Premiere Pro', 'After Effects', 'DaVinci Resolve', 'Motion Graphics'],
                'key_features' => [
                    ['title' => '12 videos', 'description' => 'Complete video series with consistent branding', 'icon' => '🎬'],
                    ['title' => '4K quality', 'description' => 'All videos shot and edited in 4K with HDR', 'icon' => '🎥'],
                    ['title' => 'Color grading', 'description' => 'Professional color grading and LUT application', 'icon' => '🎨'],
                    ['title' => 'Optimization', 'description' => 'Optimized for all social media platforms', 'icon' => '📱'],
                ],
                'demo_url' => 'https://youtube.com/playlist?list=video-series',
                'completion_date' => '2023-12-10',
                'status' => 'completed',
                'is_featured' => true,
                'duration' => '28',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/video-series-1.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/video-series-1-cover.jpg',
            ],
            [
                'title' => 'Influencer Collaboration & Campaign Management',
                'slug' => 'influencer-collaboration',
                'description' => 'Managed end-to-end influencer collaboration campaigns with 50+ micro and macro influencers. Coordinated content creation, briefs, approvals, and performance tracking across multiple platforms.',
                'type' => 'campaign_management',
                'technologies' => ['Influencer Outreach', 'Campaign Analytics', 'Content Coordination', 'ROI Tracking'],
                'key_features' => [
                    ['title' => '50+ influencers', 'description' => 'Coordinated with micro and macro influencers', 'icon' => '👥'],
                    ['title' => '2.5M reach', 'description' => 'Combined reach across all influencer networks', 'icon' => '📢'],
                    ['title' => '12% conversion', 'description' => 'Average conversion rate from influencer traffic', 'icon' => '💹'],
                    ['title' => 'ROI: 5x', 'description' => 'Return on investment for influencer spend', 'icon' => '💰'],
                ],
                'demo_url' => 'https://instagram.com/campaigns-page',
                'completion_date' => '2023-11-05',
                'status' => 'completed',
                'is_featured' => false,
                'duration' => '62',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/influencer-1.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/influencer-1-cover.jpg',
            ],
            [
                'title' => 'TikTok Strategy & Viral Content Framework',
                'slug' => 'tiktok-viral-framework',
                'description' => 'Developed proprietary TikTok strategy framework that consistently produces viral content. Included audience analysis, trend forecasting, content hooks, and posting schedules optimized for maximum reach.',
                'type' => 'digital_strategy',
                'technologies' => ['TikTok Algorithm', 'Trend Analysis', 'Content Strategy', 'Analytics'],
                'key_features' => [
                    ['title' => 'Viral formula', 'description' => 'Proprietary content framework with 65% viral rate', 'icon' => '⭐'],
                    ['title' => 'Trend forecasting', 'description' => '30-day trend prediction accuracy of 85%', 'icon' => '🔮'],
                    ['title' => 'Audience targeting', 'description' => 'Detailed audience segmentation and personas', 'icon' => '🎯'],
                    ['title' => 'Performance metrics', 'description' => 'Real-time dashboard with 50+ KPIs', 'icon' => '📊'],
                ],
                'demo_url' => 'https://tiktok.com/@contentcreator',
                'completion_date' => '2024-02-01',
                'status' => 'completed',
                'is_featured' => true,
                'duration' => '56',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/tiktok-strategy.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/tiktok-strategy-cover.jpg',
            ],
            [
                'title' => 'YouTube Channel Launch & Growth Strategy',
                'slug' => 'youtube-channel-launch',
                'description' => 'Launched and managed new YouTube channel from scratch to 100K subscribers in 6 months. Created content strategy, production pipeline, SEO optimization, and community management framework.',
                'type' => 'video_production',
                'technologies' => ['YouTube', 'Video SEO', 'Content Planning', 'Analytics'],
                'key_features' => [
                    ['title' => '100K subscribers', 'description' => 'Reached 100K subs in 6 months', 'icon' => '📺'],
                    ['title' => 'Consistent uploads', 'description' => '2 videos per week production schedule', 'icon' => '📅'],
                    ['title' => 'High retention', 'description' => '70% average view retention rate', 'icon' => '👁️'],
                    ['title' => 'Monetization', 'description' => 'Achieved YouTube Partner Program approval', 'icon' => '💵'],
                ],
                'demo_url' => 'https://youtube.com/channel/channelname',
                'completion_date' => '2023-10-15',
                'status' => 'completed',
                'is_featured' => false,
                'duration' => '180',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/youtube-launch.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/youtube-launch-cover.jpg',
            ],
            [
                'title' => 'Mobile App Marketing - Launch Campaign',
                'slug' => 'mobile-app-marketing',
                'description' => 'Executed comprehensive app launch marketing campaign across all social platforms. Created educational content, feature showcases, user testimonials, and ASO optimization.',
                'type' => 'social_media_campaign',
                'technologies' => ['Instagram', 'TikTok', 'YouTube', 'Facebook Ads'],
                'key_features' => [
                    ['title' => '50K app downloads', 'description' => 'First month app install target achieved', 'icon' => '📲'],
                    ['title' => 'Multi-platform', 'description' => 'Cohesive campaign across 4+ platforms', 'icon' => '🌐'],
                    ['title' => '4.8 rating', 'description' => 'Maintained app store rating throughout campaign', 'icon' => '⭐'],
                    ['title' => 'User retention', 'description' => '45% 30-day user retention rate', 'icon' => '📈'],
                ],
                'demo_url' => 'https://instagram.com/appname',
                'completion_date' => '2024-01-30',
                'status' => 'completed',
                'is_featured' => false,
                'duration' => '90',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/app-marketing.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/app-marketing-cover.jpg',
            ],
            [
                'title' => 'Corporate Video Production & Brand Documentary',
                'slug' => 'corporate-video-production',
                'description' => 'Produced a 15-minute corporate brand documentary featuring founder interviews, behind-the-scenes footage, and company culture. Shot with multiple cameras and professionally edited.',
                'type' => 'video_production',
                'technologies' => ['Videography', 'Adobe Premiere Pro', 'Sound Design', 'Motion Graphics'],
                'key_features' => [
                    ['title' => '15-minute film', 'description' => 'Professional corporate documentary', 'icon' => '🎬'],
                    ['title' => 'Storytelling', 'description' => 'Compelling narrative with brand messaging', 'icon' => '📖'],
                    ['title' => 'Production value', 'description' => 'Hollywood-level cinematography and color grading', 'icon' => '🎥'],
                    ['title' => 'Multi-format', 'description' => 'Cut for YouTube, social media, and events', 'icon' => '📺'],
                ],
                'demo_url' => 'https://youtube.com/watch?v=corporate-video',
                'completion_date' => '2023-09-20',
                'status' => 'completed',
                'is_featured' => false,
                'duration' => '42',
                'image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/corporate-doc.jpg',
                'cover_image' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/portfolio/corporate-doc-cover.jpg',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
