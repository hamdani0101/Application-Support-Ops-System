<?php

namespace App\Http\Controllers;

use App\Models\Log as TicketLog;
use App\Models\Ticket;
use App\Models\User;
use App\Services\LogViewer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    /**
     * List tickets. Regular users only see their own; ops see everything.
     */
    public function index(Request $request, LogViewer $logViewer)
    {
        $user = $request->user();

        $query = Ticket::query()
            ->with(['creator', 'assignee'])
            ->latest();

        if (! $user->isOps()) {
            $query->where('created_by', $user->id);
        }

        if (in_array($request->status, Ticket::statuses(), true)) {
            $query->where('status', $request->status);
        }

        if (in_array($request->priority, Ticket::priorities(), true)) {
            $query->where('priority', $request->priority);
        }

        if ($user->isOps() && $request->assigned === 'me') {
            $query->where('assigned_to', $user->id);
        }

        if ($user->isOps() && $request->assigned === 'unassigned') {
            $query->whereNull('assigned_to');
        }

        return view('tickets.index', [
            'tickets' => $query->paginate(10)->withQueryString(),
            'statuses' => Ticket::statusLabels(),
            'priorities' => Ticket::priorityLabels(),
            'logSummary' => $user->isOps() ? $logViewer->summary() : null,
        ]);
    }

    /**
     * Show the report-a-problem form.
     */
    public function create()
    {
        return view('tickets.create', [
            'priorities' => Ticket::priorityLabels(),
        ]);
    }

    /**
     * Store a newly reported ticket.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', Rule::in(Ticket::priorities())],
        ]);

        $ticket = Ticket::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => Ticket::STATUS_OPEN,
            'created_by' => $request->user()->id,
        ]);

        $this->writeLog('info', sprintf(
            'Ticket #%d "%s" was created by %s.',
            $ticket->id,
            $ticket->title,
            $request->user()->name,
        ));

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Ticket submitted. Operations will follow up shortly.');
    }

    /**
     * Show a ticket. Users may only see their own.
     */
    public function show(Request $request, Ticket $ticket)
    {
        $this->ensureCanView($request->user(), $ticket);

        $ticket->load(['creator', 'assignee']);

        return view('tickets.show', [
            'ticket' => $ticket,
            'opsUsers' => $request->user()->isOps()
                ? User::where('role', '>=', User::ROLE_OPS)->orderBy('name')->get()
                : collect(),
            'statuses' => Ticket::statusLabels(),
            'priorities' => Ticket::priorityLabels(),
        ]);
    }

    /**
     * Ops: change the ticket status.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Ticket::statuses())],
        ]);

        $previous = $ticket->status;
        $ticket->update(['status' => $data['status']]);

        $this->writeLog('info', sprintf(
            'Ticket #%d status changed from %s to %s by %s.',
            $ticket->id,
            $previous,
            $ticket->status,
            $request->user()->name,
        ));

        return back()->with('success', 'Ticket status updated.');
    }

    /**
     * Ops: assign the ticket to an operations user.
     */
    public function assign(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'assigned_to' => [
                'nullable',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query->where('role', '>=', User::ROLE_OPS)
                ),
            ],
        ]);

        $ticket->update(['assigned_to' => $data['assigned_to'] ?? null]);

        $assignee = $ticket->assigned_to
            ? User::find($ticket->assigned_to)
            : null;

        $this->writeLog('info', sprintf(
            'Ticket #%d was %s by %s.',
            $ticket->id,
            $assignee ? 'assigned to '.$assignee->name : 'unassigned',
            $request->user()->name,
        ));

        return back()->with('success', 'Assignee updated.');
    }

    /**
     * Regular users may only view their own tickets.
     */
    protected function ensureCanView(User $user, Ticket $ticket): void
    {
        if ($user->isOps() || (int) $ticket->created_by === (int) $user->id) {
            return;
        }

        abort(403, 'You are not allowed to view this ticket.');
    }

    protected function writeLog(string $level, string $message): void
    {
        TicketLog::create([
            'level' => $level,
            'message' => $message,
        ]);
    }
}
