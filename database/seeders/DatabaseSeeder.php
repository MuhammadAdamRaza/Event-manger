<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Event;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $organizer = User::firstOrCreate(
            ['email' => 'organizer@stagepass.pk'],
            [
                'name' => 'StagePass Live Productions',
                'password' => 'password123',
                'role' => UserRole::Organizer,
            ]
        );

        $attendee = User::firstOrCreate(
            ['email' => 'attendee@stagepass.pk'],
            [
                'name' => 'Adam Raza',
                'password' => 'password123',
                'role' => UserRole::Attendee,
            ]
        );

        $secondAttendee = User::firstOrCreate(
            ['email' => 'sara@stagepass.pk'],
            [
                'name' => 'Sara Khan',
                'password' => 'password123',
                'role' => UserRole::Attendee,
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@stagepass.pk'],
            [
                'name' => 'Bilal Gate Lead',
                'password' => 'password123',
                'role' => UserRole::Staff,
            ]
        );

        if (Event::count() > 0) {
            $firstEvent = Event::orderBy('id')->first();
            if ($firstEvent) {
                PromoCode::firstOrCreate(
                    ['event_id' => $firstEvent->id, 'code' => 'SAVE20'],
                    ['discount_type' => 'percent', 'discount_value' => 20, 'max_uses' => 50]
                );
            }

            return;
        }

        $catalog = [
            [
                'title' => 'Pakistan AI & Cloud Architecture Summit',
                'category' => 'Tech & AI',
                'city' => 'Lahore',
                'venue' => 'Expo Center Hall 2, Johar Town',
                'image_url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
                'starts_at' => now()->addDays(6)->setTime(10, 0),
                'ends_at' => now()->addDays(6)->setTime(18, 0),
                'description' => 'A full-day flagship engineering summit exploring distributed systems, generative AI agents, and high-concurrency architectures with live hands-on labs.',
                'tiers' => [
                    ['name' => 'Early Bird Builder', 'price' => 2000, 'capacity' => 80, 'sold_count' => 64],
                    ['name' => 'Executive VIP Lounge', 'price' => 6500, 'capacity' => 25, 'sold_count' => 24],
                ],
            ],
            [
                'title' => 'Qawwali & Soul Under The Stars',
                'category' => 'Live Music',
                'city' => 'Lahore',
                'venue' => 'Alhamra Open Air Amphitheatre',
                'image_url' => 'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1200&q=80',
                'starts_at' => now()->addDays(11)->setTime(20, 0),
                'ends_at' => now()->addDays(11)->setTime(23, 30),
                'description' => 'An acoustic night of traditional Sufi qawwali fused with contemporary ambient strings under the winter sky.',
                'tiers' => [
                    ['name' => 'Gallery Seating', 'price' => 2500, 'capacity' => 150, 'sold_count' => 118],
                    ['name' => 'Front Diwan Enclosure', 'price' => 5500, 'capacity' => 40, 'sold_count' => 33],
                ],
            ],
            [
                'title' => 'Product Design & Interactive Motion Workshop',
                'category' => 'Workshop',
                'city' => 'Karachi',
                'venue' => 'NIC Studio, Shahrah-e-Faisal',
                'image_url' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1200&q=80',
                'starts_at' => now()->addDays(16)->setTime(14, 0),
                'ends_at' => now()->addDays(16)->setTime(18, 30),
                'description' => 'Intensive studio session on crafting editorial design systems, micro-interactions, and high-converting checkout flows.',
                'tiers' => [
                    ['name' => 'Studio Seat', 'price' => 3000, 'capacity' => 35, 'sold_count' => 21],
                ],
            ],
            [
                'title' => 'Founders & Venture Capital Forum',
                'category' => 'Conference',
                'city' => 'Islamabad',
                'venue' => 'Serena Grand Ballroom',
                'image_url' => 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1200&q=80',
                'starts_at' => now()->addDays(24)->setTime(9, 30),
                'ends_at' => now()->addDays(24)->setTime(17, 0),
                'description' => 'Connect with regional seed funds, angel syndicates, and breakout SaaS founders pitching live on the main stage.',
                'tiers' => [
                    ['name' => 'Founder Pass', 'price' => 4000, 'capacity' => 120, 'sold_count' => 72],
                    ['name' => 'Investor Dinner Access', 'price' => 12000, 'capacity' => 30, 'sold_count' => 22],
                ],
            ],
            [
                'title' => 'Indus Contemporary Art & Film Biennale',
                'category' => 'Arts & Culture',
                'city' => 'Karachi',
                'venue' => 'Frere Hall Heritage Gardens',
                'image_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80',
                'starts_at' => now()->addDays(32)->setTime(16, 0),
                'ends_at' => now()->addDays(32)->setTime(22, 0),
                'description' => 'Independent cinema screenings, architectural light installations, and curator-led heritage walks.',
                'tiers' => [
                    ['name' => 'Day Pass', 'price' => 1200, 'capacity' => 200, 'sold_count' => 95],
                    ['name' => 'Patron All-Access', 'price' => 3500, 'capacity' => 50, 'sold_count' => 28],
                ],
            ],
            [
                'title' => 'Full-Stack Engineering Masterclass',
                'category' => 'Tech & AI',
                'city' => 'Islamabad',
                'venue' => 'NSTP Auditorium, H-12',
                'image_url' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
                'starts_at' => now()->addDays(39)->setTime(11, 0),
                'ends_at' => now()->addDays(39)->setTime(16, 30),
                'description' => 'Deep dive into building real-time production SPAs, database concurrency locking, and automated test suites.',
                'tiers' => [
                    ['name' => 'Community Pass', 'price' => 0, 'capacity' => 90, 'sold_count' => 68],
                    ['name' => 'Pro Workshop Kit', 'price' => 2500, 'capacity' => 40, 'sold_count' => 31],
                ],
            ],
        ];

        $createdTiers = [];
        foreach ($catalog as $item) {
            $tiers = $item['tiers'];
            unset($item['tiers']);

            $event = $organizer->events()->create($item);
            foreach ($tiers as $t) {
                $createdTiers[] = $event->ticketTypes()->create($t);
            }
        }

        // Booking 1: Attendee (2 passes on AI Summit - 1 already checked in, 1 valid)
        $b1 = Booking::create([
            'user_id' => $attendee->id,
            'ticket_type_id' => $createdTiers[0]->id,
            'quantity' => 2,
            'total_amount' => $createdTiers[0]->price * 2,
            'status' => 'confirmed',
        ]);
        $b1->tickets()->create([
            'ticket_type_id' => $createdTiers[0]->id,
            'user_id' => $attendee->id,
            'checked_in_at' => now()->subMinutes(18),
        ]);
        $b1->tickets()->create([
            'ticket_type_id' => $createdTiers[0]->id,
            'user_id' => $attendee->id,
        ]);

        // Booking 2: Attendee (2 passes on Qawwali Night - both valid)
        $b2 = Booking::create([
            'user_id' => $attendee->id,
            'ticket_type_id' => $createdTiers[3]->id,
            'quantity' => 2,
            'total_amount' => $createdTiers[3]->price * 2,
            'status' => 'confirmed',
        ]);
        $b2->tickets()->createMany([
            ['ticket_type_id' => $createdTiers[3]->id, 'user_id' => $attendee->id],
            ['ticket_type_id' => $createdTiers[3]->id, 'user_id' => $attendee->id],
        ]);

        // Booking 3: Second Attendee (1 VIP pass checked in for Gate Scanner history)
        $b3 = Booking::create([
            'user_id' => $secondAttendee->id,
            'ticket_type_id' => $createdTiers[1]->id,
            'quantity' => 1,
            'total_amount' => $createdTiers[1]->price,
            'status' => 'confirmed',
        ]);
        $b3->tickets()->create([
            'ticket_type_id' => $createdTiers[1]->id,
            'user_id' => $secondAttendee->id,
            'checked_in_at' => now()->subMinutes(6),
        ]);
    }
}
