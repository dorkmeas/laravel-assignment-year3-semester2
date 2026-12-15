<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_invalid_transition_is_rejected(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $category = Category::create([
            'slug' => 'test',
            'name_en' => 'Test',
            'name_km' => 'សាកល្បង',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $ticket = Ticket::create([
            'ticket_number' => 'CD-2026-00099',
            'student_id' => $student->id,
            'category_id' => $category->id,
            'title' => 'Test',
            'description' => 'Desc',
            'location' => 'A-1',
            'status' => TicketStatus::Submitted,
            'submitted_at' => now(),
        ]);

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $service = app(TicketWorkflowService::class);

        $this->expectException(\InvalidArgumentException::class);
        $service->transition($ticket, TicketStatus::Closed, $admin);
    }
}
