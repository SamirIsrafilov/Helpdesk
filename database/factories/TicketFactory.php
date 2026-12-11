<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\User;



class TicketFactory extends Factory
{
 
    public function definition(): array
    {
        return [
           'user_id'=>User::factory(),
           'assigned_to'=>null,
           'category_id'=>Category::factory(),
           'subject'=>fake()->sentence(6),
           'description'=>fake()->paragraph(2,true),
           'status'=> TicketStatus::Open,
           'priority'=>fake()->randomElement(TicketPriority::cases()),
           'closed_at'=>null,
        ];
    }

    public function assignedTo(User $agent):static{
        return $this->state(fn()=>['assigned_to'=>$agent->id]);
    }

    public function status(TicketStatus $status):static{
        return $this->state(fn()=>[
            'status'=>$status,
            'closed_at'=>$status===TicketStatus::Closed ? now():null,
        ]);
    }
}
