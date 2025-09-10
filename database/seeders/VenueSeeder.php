<?php
namespace Database\Seeders;

use App\Models\Venue;
use Illuminate\Database\Seeder;

class VenueSeeder extends Seeder
{
    public function run()
    {
        // Clear existing venues to avoid duplicate slugs
        Venue::truncate();

        $venues = [
            [
                'name' => 'Crystal Palace Event Hall',
                'image' => 'https://i.imgur.com/go5jedh.jpeg',
                'location' => 'Lekki',
                'price_per_day' => 1500000,
                'venue_type' => 'Banquet hall',
                'guest_capacity' => '500-1000',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => 15,
                'user_id' => null,
            ],
            [
                'name' => 'Urban Bistro',
                'image' => 'https://i.imgur.com/O9Mrbyq.jpeg',
                'location' => 'Victoria Island',
                'price_per_day' => 300000,
                'venue_type' => 'Restaurant',
                'guest_capacity' => '50-100',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => null,
                'user_id' => null,
            ],
            [
                'name' => 'Skyline Co-Work Hub',
                'image' => 'https://i.imgur.com/JaVyHkA.jpeg',
                'location' => 'Yaba',
                'price_per_day' => 180000,
                'venue_type' => 'Coworking Space',
                'guest_capacity' => '1-50',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => null,
                'user_id' => null,
            ],
            [
                'name' => 'Serenity Garden Venue',
                'image' => 'https://i.imgur.com/ux4pNzQ.jpeg',
                'location' => 'Ikoyi',
                'price_per_day' => 450000,
                'venue_type' => 'Garden',
                'guest_capacity' => '200-500',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => 10,
                'user_id' => null,
            ],
            [
                'name' => 'Horizon Conference Center',
                'image' => 'https://i.imgur.com/mJjtbMn.jpeg',
                'location' => 'Ikeja',
                'price_per_day' => 500000,
                'venue_type' => 'Conference Room',
                'guest_capacity' => '100-200',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => null,
                'user_id' => null,
            ],
            [
                'name' => 'Elite Boardroom',
                'image' => 'https://i.imgur.com/mGugBoU.jpeg',
                'location' => 'Lekki',
                'price_per_day' => 120000,
                'venue_type' => 'Meeting Room',
                'guest_capacity' => '1-50',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => null,
                'user_id' => null,
            ],
            [
                'name' => 'Starlight Event Arena',
                'image' => 'https://i.imgur.com/eN9z6nZ.jpeg',
                'location' => 'Surulere',
                'price_per_day' => 800000,
                'venue_type' => 'Event Center',
                'guest_capacity' => '500-1000',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => 20,
                'user_id' => null,
            ],
            [
                'name' => 'Coastal Breeze Beach Resort',
                'image' => 'https://i.imgur.com/leEPzpQ.jpeg',
                'location' => 'Epe',
                'price_per_day' => 600000,
                'venue_type' => 'Beach',
                'guest_capacity' => '200-500',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => null,
                'user_id' => null,
            ],
            [
                'name' => 'Pulse Recording Studio',
                'image' => 'https://i.imgur.com/f6VWLA3.jpeg',
                'location' => 'Yaba',
                'price_per_day' => 200000,
                'venue_type' => 'Recording Studio',
                'guest_capacity' => '1-50',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => null,
                'user_id' => null,
            ],
            [
                'name' => 'Majestic Rooftop Lounge',
                'image' => 'https://i.imgur.com/zNI0dLp.jpeg',
                'location' => 'Ikoyi',
                'price_per_day' => 900000,
                'venue_type' => 'Rooftop',
                'guest_capacity' => '100-200',
                'rating' => 0.0,
                'ratings_count' => 0,
                'discount' => null,
                'user_id' => null,
            ],
        ];

        foreach ($venues as $venue) {
            Venue::create($venue);
        }
    }
}
