<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Env;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\OwnerResource;
use Illuminate\Support\Facades\Cache;

class OwnerController extends Controller
{
    // app/Http/Controllers/Api/OwnerController.php
    public function show()
    {
        // Cache owner data for 2 hours
        $owner = Cache::rememberForever('owner.data', function () {
            return User::select([
                'id',
                'name',
                'email',
                'headline',
                'bio',
                'avatar',
                'tech_stack',
                'expertise',
                'urls',
                'professional_journey',
                'hobbies',
                'languages',
                'contact_info',
                'is_owner'
            ])
                ->where('is_owner', true)
                ->first();
        });

        if (!$owner) {
            // Return cached fallback data
            return Cache::rememberForever('owner.fallback', function () {
                return response()->json([
                    "message" => "Owner not found",
                    "data" => [
                        'name' => 'Surprise Okelola',
                        'headline' => 'Social Media Manager | Digital Strategist | Video Creator',
                        'bio' => 'I\'m Surprise Okelola, a passionate social media manager and digital strategist dedicated to helping brands build meaningful online presence. With expertise in content creation, social media strategy, and video production, I transform ideas into engaging digital experiences that drive results.',
                        'avatar' => 'https://example.com/default-avatar.png',
                        'tech_stack' => [
                            ['technology' => 'TikTok', 'level' => 'Expert'],
                            ['technology' => 'Instagram', 'level' => 'Expert'],
                            ['technology' => 'YouTube', 'level' => 'Expert'],
                            ['technology' => 'Adobe Premiere Pro', 'level' => 'Expert'],
                            ['technology' => 'Content Strategy', 'level' => 'Expert'],
                            ['technology' => 'Video Editing', 'level' => 'Expert'],
                        ],
                        'expertise' => [
                            'Social Media Management',
                            'Digital Strategy',
                            'Content Creation',
                            'Video Production & Editing',
                            'Brand Building',
                        ],
                        'social_links' => [
                            'instagram' => 'https://instagram.com/surprise.okelola',
                            'tiktok' => 'https://tiktok.com/@surpriseokelola',
                            'youtube' => 'https://youtube.com/@SurpriseOkelola',
                        ],
                        'contact_methods' => [
                            'email' => 'surprise@okelola.com',
                            'whatsapp' => '+1 (555) 123-4567',
                        ],
                    ],
                    "success" => true
                ]);
            });
        }

        $data = Cache::rememberForever("owner-data.transformed", function () use ($owner) {
            return new OwnerResource($owner);
        });

        return response()->json([
            "data" => $data,
            "message" => "Owner details retrieved successfully",
            "success" => true
        ]);
    }

}
