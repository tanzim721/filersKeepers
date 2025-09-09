<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Services\ServiceNowService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DashboardController extends Controller
{
    use AuthorizesRequests;

    private $serviceNowService;

    public function __construct(ServiceNowService $serviceNowService)
    {
        $this->serviceNowService = $serviceNowService;
    }

    protected $middleware = ['auth'];

    public function index()
    {
        $tickets = Auth::user()->tickets()->orderBy('created_at', 'desc')->get();
        
        return view('dashboard', compact('tickets'));
    }

    public function syncAll()
    {
        $tickets = Auth::user()->tickets()->where('sync_status', '!=', 'synced')->get();
        $syncCount = 0;
        $errors = [];

        // dd($tickets);

        foreach ($tickets as $ticket) {
            if ($this->serviceNowService->syncTicket($ticket)) {
                $syncCount++;
            } else {
                $errors[] = "Failed to sync ticket: {$ticket->title}";
            }
        }

        if ($syncCount > 0) {
            session()->flash('success', "{$syncCount} tickets synced successfully");
        }
        
        if (!empty($errors)) {
            session()->flash('error', implode(', ', $errors));
        }

        return redirect()->back();
    }

    public function syncSingle(Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        if ($this->serviceNowService->syncTicket($ticket)) {
            session()->flash('success', 'Ticket synced successfully');
        } else {
            session()->flash('error', 'Failed to sync ticket');
        }

        return redirect()->back();
    }
}