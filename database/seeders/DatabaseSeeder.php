<?php

namespace Database\Seeders;


use App\Enums\TicketStatus;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
       $categories=collect(['Texniki problem','Ödəniş','Hesab','Təklif','Digər'])
       ->map(fn(string $name)=>Category::create(['name'=>$name]));

        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $agents=collect([1,2])->map(fn(int $i)=>User::factory()->agent()->create([
            'name'=>"Agent {$i}",
            'email'=>"agent{$i}@example.com",
        ]));

        $customers=collect([1,2,3])->map(fn(int $i)=> User::factory()->create([
            'name'=>"Customer {$i}",
            'email'=>"customer{$i}@example.com",
        ]));

        foreach($customers as $customer){
            for($i=0; $i<6; $i++){
                $this->seedTicket($customer,$categories->random(),$agents);
            }
        }
    }

    private function seedTicket(User $customer, Category $category, $agents): void{
        $status=fake()->randomElement(TicketStatus::cases());
        $agent=$status===TicketStatus::Open?null :$agents->random();

        $ticket=Ticket::factory()
        ->status($status)
        ->create([
            'user_id'=>$customer->id,
            'category_id'=>$category->id,
            'assigned_to'=>$agent?->id,
        ]);

        //Tarixce: yaranma
        $ticket->statusLogs()->create([
            'user_id'=>$customer->id,
            'from_status'=>null,
            'to_status'=>TicketStatus::Open,
        ]);

        if(! $agent){
            return;
        }

        //Tarixce: agent statusu deyisdi

        $ticket->statusLogs()->create([
            'user_id'=>$agent->id,
            'from_status'=>TicketStatus::Open,
            'to_status'=>$status,
        ]);


        // Yazisma: agent cavabi musteri cavabi, agentin daxili qeydi

        Comment::factory()->create(['ticket_id'=>$ticket->id,'user_id'=>$agent->id]);
        Comment::factory()->create(['ticket_id'=>$ticket->id, 'user_id'=> $customer->id]);
        Comment::factory()->internal()->create(['ticket_id'=>$ticket->id,'user_id'=>$agent->id]);
    }
}
