<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'surprise@okelola.com'],
            [
            'name' => 'Surprise Okelola',
            'password' => Hash::make('Prnzdi@m0nd'),
            'email_verified_at' => now(),
            'is_owner' => true,
            'avatar' => 'https://res.cloudinary.com/your-cloud/image/upload/v1/surprise-avatar.jpg',
            'headline' => 'Social Media Manager | Digital Strategist | Video Creator',
            'bio' => "I'm Surprise Okelola, a passionate social media manager and digital strategist dedicated to helping brands build meaningful online presence. With expertise in content creation, social media strategy, and video production, I transform ideas into engaging digital experiences that drive results. My approach combines creative storytelling with data-driven strategies to maximize brand visibility and engagement across all social platforms.",
            'tech_stack' => json_encode([
                ['technology' => 'TikTok', 'level' => 'Expert'],
                ['technology' => 'Instagram', 'level' => 'Expert'],
                ['technology' => 'YouTube', 'level' => 'Expert'],
                ['technology' => 'LinkedIn', 'level' => 'Advanced'],
                ['technology' => 'Content Strategy', 'level' => 'Expert'],
                ['technology' => 'Video Editing', 'level' => 'Expert'],
                ['technology' => 'Adobe Premiere Pro', 'level' => 'Expert'],
                ['technology' => 'Canva', 'level' => 'Expert'],
                ['technology' => 'Analytics & Insights', 'level' => 'Advanced'],
                ['technology' => 'Copywriting', 'level' => 'Advanced'],
            ]),
            'expertise' => json_encode([
                'Social Media Management',
                'Digital Strategy',
                'Content Creation',
                'Video Production & Editing',
                'Brand Building',
                'Influencer Collaboration',
                'Community Management',
                'Campaign Management',
                'Analytics & Reporting',
                'Growth Hacking'
            ]),
            'professional_journey' => json_encode([
                [
                    'position' => 'Freelance Social Media Manager & Digital Strategist',
                    'company' => 'Self-Employed',
                    'period' => 'Jan 2022 - Present',
                    'description' => 'Managing social media presence for multiple brands, developing content strategies, creating engaging video content, and helping businesses grow their online presence across all major platforms.',
                    'is_current' => true
                ],
                [
                    'position' => 'Content Creator & Video Editor',
                    'company' => 'Various Brands',
                    'period' => 'Jun 2021 - Dec 2023',
                    'description' => 'Created high-quality video content and managed social media accounts for diverse brands. Developed viral campaigns, edited professional videos, and implemented successful growth strategies.',
                    'is_current' => false
                ],
                [
                    'position' => 'Social Media Coordinator',
                    'company' => 'Digital Marketing Agency',
                    'period' => 'Jan 2021 - May 2021',
                    'description' => 'Coordinated social media campaigns for 10+ clients, managed community engagement, created content calendars, and tracked performance metrics to optimize strategy.',
                    'is_current' => false
                ]
            ]),
            'hobbies' => json_encode([
                'Creating trending content',
                'Experimenting with video effects',
                'Exploring new social media platforms',
                'Photography & Videography',
                'Graphic Design',
                'Networking with creators',
                'Reading digital marketing blogs'
            ]),
            'languages' => json_encode([
                'English (Fluent)',
                'Yoruba (Native)',
                'French (Basic)'
            ]),
            'contact_info' => json_encode([
                'email' => 'surprise@okelola.com',
                'phone' => '+1 (555) 123-4567',
                'location' => 'Lagos, Nigeria',
                'instagram' => '@surprise.okelola',
                'tiktok' => '@surpriseokelola',
                'youtube' => '@SurpriseOkelola',
                'linkedin' => 'linkedin.com/in/surprise-okelola',
            ]),
            'urls' => json_encode([
                'portfolio' => 'https://surprise-okelola.com',
                'instagram' => 'https://instagram.com/surprise.okelola',
                'tiktok' => 'https://tiktok.com/@surpriseokelola',
                'youtube' => 'https://youtube.com/@SurpriseOkelola',
                'linkedin' => 'https://linkedin.com/in/surprise-okelola',
            ])
        ]);
    }
}