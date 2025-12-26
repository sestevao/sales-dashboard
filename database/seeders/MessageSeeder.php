<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have at least one user
        $user = User::first();

        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        // Create a system sender (or just another user)
        $systemUser = User::where('email', 'system@example.com')->first();
        if (!$systemUser) {
            $systemUser = User::factory()->create([
                'name' => 'System Administrator',
                'email' => 'system@example.com',
            ]);
        }

        // Create dummy messages
        $messages = [
            [
                'subject' => 'Welcome to Sales Dashboard',
                'content' => "Welcome to your new dashboard! \n\nHere you can track sales, orders, and products. \n\nLet us know if you have any questions.",
                'created_at' => now()->subDays(5),
            ],
            [
                'subject' => 'Weekly Sales Report',
                'content' => "Here is your weekly sales report. \n\n- Total Sales: $12,450\n- Top Product: Wireless Headphones\n- New Customers: 24\n\nKeep up the good work!",
                'created_at' => now()->subDays(2),
            ],
            [
                'subject' => 'System Maintenance Notification',
                'content' => "Scheduled maintenance will occur on Sunday at 2:00 AM EST. \n\nThe system will be unavailable for approximately 30 minutes.",
                'created_at' => now()->subHours(4),
            ],
            [
                'subject' => 'New Feature: Leaderboard',
                'content' => "We've just added a new Leaderboard feature! \n\nCheck out who the top performers are this month in the Leaderboard tab.",
                'created_at' => now()->subMinutes(30),
            ]
        ];

        foreach ($messages as $msg) {
            Message::create([
                'sender_id' => $systemUser->id,
                'recipient_id' => $user->id,
                'subject' => $msg['subject'],
                'content' => $msg['content'],
                'is_read' => false,
                'created_at' => $msg['created_at'],
            ]);
        }
    }
}
