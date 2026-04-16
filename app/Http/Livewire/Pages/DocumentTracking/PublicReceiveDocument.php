<?php

namespace App\Http\Livewire\Pages\DocumentTracking;

use App\Models\Document;
use App\Models\DocumentLog;
use App\Models\Action;
use App\Models\DocumentRoute; // New
use App\Models\DocumentTrackingRole; // New
use App\Models\User;
use Livewire\Component;

class PublicReceiveDocument extends Component
{
    public Document $document;
    public $id_number;
    public $employee_number;

    public $selectedAction;
    public $to_id; // Updated from to_division_id
    public $remarks;

    public $userDocumentRoutes = []; // To store document routes for the entered ID number
    public $selectedPublicDocumentRouteId = ''; // For the dropdown in the receive/take action modals
    public $showRoleSelection = false; // To control visibility of the dropdown
    public $currentUser = null; // To store the user found by ID number

    public function updatedIdNumber($value)
    {
        $this->showRoleSelection = false;
        $this->selectedPublicDocumentRouteId = '';
        $this->userDocumentRoutes = [];

        $user = User::where('employee_id_no', $value)->first();
        if ($user) {
            $userDocumentRoutes = DocumentTrackingRole::where('user_id', $user->id)
                                                        ->pluck('document_route_id')
                                                        ->toArray();
            if (count($userDocumentRoutes) > 1) {
                $this->userDocumentRoutes = DocumentRoute::whereIn('id', $userDocumentRoutes)->get();
                $this->showRoleSelection = true;
            } elseif (count($userDocumentRoutes) === 1) {
                $this->selectedPublicDocumentRouteId = $userDocumentRoutes[0];
            }
        }
    }

    public function updatedEmployeeNumber($value)
    {
        $this->showRoleSelection = false;
        $this->selectedPublicDocumentRouteId = '';
        $this->userDocumentRoutes = [];

        $user = User::where('employee_id_no', $value)->first();
        if ($user) {
            $userDocumentRoutes = DocumentTrackingRole::where('user_id', $user->id)
                                                        ->pluck('document_route_id')
                                                        ->toArray();
            if (count($userDocumentRoutes) > 1) {
                $this->userDocumentRoutes = DocumentRoute::whereIn('id', $userDocumentRoutes)->get();
                $this->showRoleSelection = true;
            } elseif (count($userDocumentRoutes) === 1) {
                $this->selectedPublicDocumentRouteId = $userDocumentRoutes[0];
            }
        }
    }

    public function receive()
    {
        $rules = [
            'id_number' => 'required|string',
        ];

        // The updatedIdNumber method will handle setting showRoleSelection and userDocumentRoutes
        // We only need to validate selectedPublicDocumentRouteId if showRoleSelection is true
        if ($this->showRoleSelection) {
            $rules['selectedPublicDocumentRouteId'] = 'required|exists:document_routes,id';
        }

        $this->validate($rules);

        $this->currentUser = User::where('employee_id_no', $this->id_number)->first();
        $activeLog = $this->document->latestActiveLog;

        if (!$this->currentUser) {
            $this->dispatchBrowserEvent('error-message', ['message' => 'Invalid ID number.']);
            return;
        }

        // If showRoleSelection is true, it means the user needs to select a role.
        // If selectedPublicDocumentRouteId is empty, it means they haven't selected one yet.
        if ($this->showRoleSelection && !$this->selectedPublicDocumentRouteId) {
            // This case should ideally be caught by validation rules, but as a safeguard:
            $this->dispatchBrowserEvent('error-message', ['message' => 'Please select a role to receive the document.']);
            return;
        }

        // If there's only one route, ensure selectedPublicDocumentRouteId is set
        if (!$this->showRoleSelection && empty($this->selectedPublicDocumentRouteId)) {
            $userDocumentRoutes = DocumentTrackingRole::where('user_id', $this->currentUser->id)
                                                        ->pluck('document_route_id')
                                                        ->toArray();
            if (count($userDocumentRoutes) === 1) {
                $this->selectedPublicDocumentRouteId = $userDocumentRoutes[0];
            } else {
                $this->dispatchBrowserEvent('error-message', ['message' => 'Could not determine the receiving role.']);
                return;
            }
        }

        if (!$activeLog || $activeLog->to_id != $this->selectedPublicDocumentRouteId) {
            $this->dispatchBrowserEvent('error-message', ['message' => 'You are not authorized to receive this document for the selected role.']);
            return;
        }

        $activeLog->update([
            'received_date' => now(),
            'status_type_id' => 2, // Inactive
            'received_by' => $this->currentUser->id,
        ]);

        DocumentLog::create([
            'document_id' => $this->document->id,
            'status_type_id' => 1, // Active
            'action_id' => null,
            'from_id' => $this->selectedPublicDocumentRouteId, // Updated
            'to_id' => null,
            'remarks' => null,
            'created_by' => $this->currentUser->id,
            'received_date' => null,
        ]);

        $this->dispatchBrowserEvent('success-message', ['message' => 'Document successfully received.']);
        $this->dispatchBrowserEvent('action-taken');
        $this->showRoleSelection = false; // Reset
        $this->selectedPublicDocumentRouteId = ''; // Reset
    }

    public function takeAction()
    {
        $rules = [
            'employee_number' => 'required|string',
            'selectedAction' => 'required',
            'to_id' => 'required_if:selectedAction,1|different:selectedPublicDocumentRouteId', // Updated
            'remarks' => 'required|string',
        ];

        if ($this->showRoleSelection) {
            $rules['selectedPublicDocumentRouteId'] = 'required|exists:document_routes,id';
        }

        $this->validate($rules);

        $this->currentUser = User::where('employee_id_no', $this->employee_number)->first();
        $activeLog = $this->document->latestActiveLog;

        if (!$this->currentUser) {
            $this->dispatchBrowserEvent('error-message', ['message' => 'Invalid Employee Number.']);
            return;
        }

        $userDocumentRoutes = DocumentTrackingRole::where('user_id', $this->currentUser->id)
                                                    ->pluck('document_route_id')
                                                    ->toArray();

        if (count($userDocumentRoutes) > 1 && !$this->selectedPublicDocumentRouteId) {
            $this->userDocumentRoutes = DocumentRoute::whereIn('id', $userDocumentRoutes)->get();
            $this->showRoleSelection = true;
            return; // Wait for user to select a role
        } elseif (count($userDocumentRoutes) === 1) {
            $this->selectedPublicDocumentRouteId = $userDocumentRoutes[0];
        }

        if (!$activeLog || $activeLog->from_id != $this->selectedPublicDocumentRouteId) { // Updated
            $this->dispatchBrowserEvent('error-message', ['message' => 'You are not authorized to take action from the selected role.']);
            return;
        }

        if ($activeLog) {
            $updateData = [
                'action_id' => $this->selectedAction,
                'remarks' => $this->remarks,
                'updated_by' => $this->currentUser->id,
            ];

            if ($this->selectedAction == 1) { // Forward
                $updateData['to_id'] = $this->to_id;
                $updateData['forwarded_date'] = now();
                $updateData['forwarded_by'] = $this->currentUser->id;
                // No new log entry is created, and status_type_id is not set to 2 for forwarding
                $activeLog->update($updateData);
            } else { // Mark as inactive for terminal actions (e.g., Complete, Discard)
                $updateData['status_type_id'] = 2;
                $activeLog->update($updateData);
            }
        }

        $this->dispatchBrowserEvent('success-message', ['message' => 'Action successfully recorded.']);
        $this->dispatchBrowserEvent('action-taken');
        $this->showRoleSelection = false; // Reset
        $this->selectedPublicDocumentRouteId = ''; // Reset
    }

    public function render()
    {
        $formDocumentRoutes = DocumentRoute::all(); // Updated
        $forwardToRoutes = DocumentRoute::when($this->selectedPublicDocumentRouteId, function ($query) {
            $query->where('id', '!=', $this->selectedPublicDocumentRouteId);
        })->get();

        return view('livewire.pages.document-tracking.public-receive-document', [
            'actions' => Action::all(),
            'formDocumentRoutes' => $formDocumentRoutes, // Updated
            'userDocumentRoutes' => $this->userDocumentRoutes, // New
            'showRoleSelection' => $this->showRoleSelection, // New
            'selectedPublicDocumentRouteId' => $this->selectedPublicDocumentRouteId, // New
            'forwardToRoutes' => $forwardToRoutes, // New
        ]);
    }
}
