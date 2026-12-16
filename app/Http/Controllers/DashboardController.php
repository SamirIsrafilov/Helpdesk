<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

use Illuminate\Http\Request;
use App\Enums\Role;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;


class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
      $user=$request->user();
      $data=['role'=>$user->role];

      if($user->isCustomer()){
        $base=Ticket::where('user_id', $user->id);
        $data['open']=(clone $base)->where('status','!=', TicketStatus::Closed->value)->count();
        $data['closed']=(clone $base)->where('status',TicketStatus::Closed->value)->count();
      }elseif($user->isAgent()){
        $data['mine']=Ticket::where('assigned_to',$user->id)
        ->where('status','!=', TicketStatus::Closed->value)->count();
        $data['unassigned']=Ticket::whereNull('assigned_to')
        ->where('status','!=',TicketStatus::Closed->value)->count();
      }else{
        $counts=Ticket::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total','status');
        $data['byStatus']=collect(TicketStatus::cases())
        ->mapWithKeys(fn (TicketStatus $s)=>[$s->value=>['label'=> $s->label(), 'color'=>$s->color(),'total'=>$counts[$s->value]??0]]);

        $data['byAgent']=User::where('role', Role::Agent->value)
        ->withCount(['assignedTickets as active_count'=>fn($q)=>$q->where('status', '!=',TicketStatus::Closed->value)])
        ->orderBy('name')->get();

        $data['unassigned']=Ticket::whereNull('assigned_to')->count();
      }
      return view('dashboard', $data);
    }
}
