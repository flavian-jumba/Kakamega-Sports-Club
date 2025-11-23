<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create memberships first
        $memberships = \App\Models\Membership::factory(5)->create();
        
        // Create categories
        $categories = \App\Models\ProductCategory::factory(5)->create();
        
        // Create users with memberships
        $users = \App\Models\User::factory(20)->create()->each(function ($user) use ($memberships) {
            $user->update(['membership_id' => $memberships->random()->id]);
        });
        
        // Create admin user
        $admin = \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@sportsclub.com',
            'membership_id' => $memberships->first()->id,
        ]);
        
        // Create facilities and related data
        $facilities = \App\Models\Facility::factory(10)->create();
        
        // Create gallery items for facilities
        $facilities->each(function ($facility) {
            \App\Models\GalleryItem::factory(rand(3, 8))->create([
                'facility_id' => $facility->id
            ]);
        });
        
        // Create events
        $events = \App\Models\Event::factory(15)->create();
        
        // Create tournaments
        \App\Models\Tournament::factory(8)->create();
        
        // Create trainers and sessions
        $trainers = \App\Models\Trainer::factory(12)->create();
        $trainingSessions = [];
        foreach ($trainers as $trainer) {
            $sessions = \App\Models\TrainingSession::factory(rand(1, 3))->create([
                'trainer_id' => $trainer->id
            ]);
            $trainingSessions = array_merge($trainingSessions, $sessions->toArray());
        }
        $trainingSessions = collect($trainingSessions);
        
        // Create bookings
        foreach ($users->random(20) as $user) {
            \App\Models\Booking::factory()->create([
                'user_id' => $user->id,
                'training_session_id' => $trainingSessions->random()['id'] ?? null,
                'event_id' => null,
                'tournament_id' => null
            ]);
        }
        
        foreach ($users->random(15) as $user) {
            \App\Models\Booking::factory()->create([
                'user_id' => $user->id,
                'training_session_id' => null,
                'event_id' => $events->random()->id,
                'tournament_id' => null
            ]);
        }
        
        // Create blog posts
        \App\Models\Post::factory(25)->create([
            'author_id' => $users->random()->id
        ]);
        
        // Create pages
        \App\Models\Page::factory(10)->create();
        
        // Create products
        $products = \App\Models\Product::factory(30)->create([
            'category_id' => $categories->random()->id
        ]);
        
        // Create orders with products
        $orders = \App\Models\Order::factory(15)->create([
            'user_id' => $users->random()->id
        ])->each(function ($order) use ($products) {
            $orderProducts = $products->random(rand(1, 5));
            foreach ($orderProducts as $product) {
                $order->products()->attach($product->id, [
                    'quantity' => rand(1, 3),
                    'price' => $product->price
                ]);
            }
            // Update order total
            $order->update([
                'total_amount' => $order->products->sum(function ($product) {
                    return $product->pivot->quantity * $product->pivot->price;
                })
            ]);
        });
        
        // Create transactions for orders
        $orders->each(function ($order) {
            \App\Models\Transaction::factory()->create([
                'user_id' => $order->user_id,
                'amount' => $order->total_amount,
                'type' => 'purchase'
            ]);
        });
        
        // Create settings
        \App\Models\Setting::factory()->create(['key' => 'site_name', 'value' => 'Premium Sports Club']);
        \App\Models\Setting::factory()->create(['key' => 'site_email', 'value' => 'info@sportsclub.com']);
        \App\Models\Setting::factory()->create(['key' => 'contact_phone', 'value' => '+1 234 567 8900']);
        \App\Models\Setting::factory()->create(['key' => 'address', 'value' => '123 Sports Avenue, Athletic City, AC 12345']);
        \App\Models\Setting::factory()->create(['key' => 'opening_hours', 'value' => 'Mon-Fri: 6AM-10PM, Sat-Sun: 7AM-9PM']);
    }
}
