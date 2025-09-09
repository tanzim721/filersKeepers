<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketController extends BaseController
{
    use AuthorizesRequests;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $tickets = Auth::user()->tickets()->orderBy('created_at', 'desc')->get();
        dd($tickets);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $ticket = new Ticket();
        return view('tickets.create', compact('ticket'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'status' => 'required|in:open,in_progress,resolved,closed'
        ]);

        $validated['user_id'] = Auth::id();

        Ticket::create($validated);

        return redirect()->route('dashboard')->with('success', 'Ticket created successfully');
    }

    public function edit(Ticket $ticket)
    {
        $this->authorize('view', $ticket);
        return view('tickets.create', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'status' => 'required|in:open,in_progress,resolved,closed'
        ]);

        $ticket->update($validated);

        if ($ticket->isSynced()) {
            $ticket->update(['sync_status' => 'not_synced']);
        }

        return redirect()->route('dashboard')->with('success', 'Ticket updated successfully');
    }
}