<?php

namespace App\Http\Livewire\Pages\DocumentTracking;

use App\Models\Action;
use App\Models\Document;
use App\Models\DocumentLog;
use App\Models\DocumentRoute;
use App\Models\DocumentSubType;
use App\Models\DocumentType;
use App\Models\DocumentTrackingRole;
use App\Models\Office;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class ListDocuments extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $document_type_id = '';
    public $document_sub_type_id = '';
    public $document_title = '';
    public $specify_attachments = '';
    public $note = '';
    public $to_id = ''; // document_route_id for forwarding
    public $remarks = '';
    public $extremely_urgent;
    public $expected_completion_date;

    public $selectedDocument;
    public $selectedDocumentLogs;
    public $selectedAction;
    public $edit_to_id; // document_route_id for forwarding in edit modal
    public $edit_remarks;

    public $search = '';
    public $filterStatus = '';
    public $filterDocumentRoute = ''; // Changed from filterOrigin
    public $filterDocumentType = '';

    public $userDocumentRoutes = []; // Document routes associated with the current user
    public $selectedUserDocumentRouteId = ''; // For when a user has multiple roles and needs to select one

    public $totalDocumentsInvolved = 0;
    public $totalDocumentsCreated = 0;
    public $pendingDocuments = 0;
    public $ongoingDocuments = 0;
    public $completedDocuments = 0;
    public $discardedDocuments = 0;

    public $ongoingPercentage = 0;
    public $completedPercentage = 0;
    public $discardedPercentage = 0;

    public $documentSubTypes = [];
    public $documentIdToDelete;
    public $password;
    public $isReceivingDocument = false; // New property to control button state

    public function mount()
    {
        $user = auth()->user();
        $this->userDocumentRoutes = DocumentTrackingRole::where('user_id', $user->id)
                                                        ->pluck('document_route_id')
                                                        ->toArray();

        if (count($this->userDocumentRoutes) === 1) {
            $this->selectedUserDocumentRouteId = $this->userDocumentRoutes[0];
        }
    }

    private function resetInputFields()
    {
        $this->document_type_id = '';
        $this->document_sub_type_id = '';
        $this->document_title = '';
        $this->specify_attachments = '';
        $this->note = '';
        $this->to_id = ''; // Updated
        $this->remarks = '';
        $this->documentSubTypes = [];
        $this->extremely_urgent = false;
        $this->expected_completion_date = '';
        // selectedUserDocumentRouteId is handled in mount or when user selects
    }

    private function resetTakeActionFields()
    {
        $this->selectedUserDocumentRouteId = '';
        $this->selectedAction = '';
        $this->edit_to_id = '';
        $this->edit_remarks = '';
        // selectedUserDocumentRouteId is handled in mount or when user selects
    }

    public function getRouteInitials($name)
    {
        if ($name === 'N/A') {
            return 'N/A';
        }
        preg_match_all('/[A-Z]/', $name, $matches);
        return implode('', $matches[0]);
    }

    public function store()
    {
        $rules = [
            'document_type_id' => 'required',
            'document_sub_type_id' => 'required',
            'document_title' => 'required|string|max:255',
            'specify_attachments' => 'nullable|string',
            'note' => 'nullable|string',
            'to_id' => 'required|different:selectedUserDocumentRouteId', // Updated
            'remarks' => 'required|string',
            'expected_completion_date' => 'required|date|after_or_equal:today', // Updated to required
        ];

        if (count($this->userDocumentRoutes) > 1) {
            $rules['selectedUserDocumentRouteId'] = 'required|exists:document_routes,id';
        }

        $this->validate($rules);

        $user = auth()->user();
        $year = now()->year;

        $selectedRouteId = $this->selectedUserDocumentRouteId ?: (count($this->userDocumentRoutes) === 1 ? $this->userDocumentRoutes[0] : null);
        $selectedDocumentRoute = DocumentRoute::find($selectedRouteId);

        if (!$selectedDocumentRoute) {
            $this->dispatchBrowserEvent('error-message', ['message' => 'Selected document route not found.']);
            return;
        }

        $routeInitials = $this->getRouteInitials($selectedDocumentRoute->document_route_name); // Updated

        $sequence = Document::whereYear('created_at', $year)
                            ->where('document_route_id', $selectedRouteId)
                            ->count() + 1;

        $paddedSequence = str_pad($sequence, 3, '0', STR_PAD_LEFT);

        $documentReferenceCode = "{$year}-{$routeInitials}-{$paddedSequence}";

        $document = Document::create([
            'document_reference_code' => $documentReferenceCode,
            'document_type_id' => $this->document_type_id,
            'document_sub_type_id' => $this->document_sub_type_id,
            'document_title' => $this->document_title,
            'specify_attachments' => $this->specify_attachments,
            'note' => $this->note,
            'document_route_id' => $selectedRouteId,
            'office_id' => $user->office_id, // Updated to use user's office_id
            'created_by' => $user->id,
            'extremely_urgent_id' => $this->extremely_urgent ? 1 : null,
            'expected_completion_date' => $this->expected_completion_date,
        ]);

        DocumentLog::create([
            'document_id' => $document->id,
            'status_type_id' => 1, // Active
            'action_id' => 1, // Forward
            'from_id' => $selectedRouteId, // Updated
            'to_id' => $this->to_id, // Updated
            'remarks' => $this->remarks,
            'created_by' => $user->id,
            'forwarded_date' => now(),
            'forwarded_by' => $user->id,
        ]);

        $this->resetInputFields();

        $this->dispatchBrowserEvent('document-created-and-print', ['documentId' => $document->id]);
    }

    public function editDocument($documentId)
    {
        $this->resetTakeActionFields();
        $this->selectedDocument = Document::with(['document_type', 'document_sub_type', 'office', 'documentRoute'])->find($documentId); // Updated
        $this->selectedDocumentLogs = DocumentLog::with(['fromDocumentRoute', 'toDocumentRoute', 'userCreated', 'userReceived'])->where('document_id', $documentId)->get(); // Updated
        $this->dispatchBrowserEvent('show-edit-document-modal');
    }

    public function updateDocument()
    {
        
        $rules = [
            'selectedAction' => 'required',
            'edit_to_id' => 'required_if:selectedAction,1|different:selectedUserDocumentRouteId',
            'edit_remarks' => 'required|string',
        ];

        if (count($this->userDocumentRoutes) > 1) {
            $rules['selectedUserDocumentRouteId'] = 'required|exists:document_routes,id';
        }

        $this->validate($rules);

        $user = auth()->user();
        $activeLog = $this->selectedDocument->latestActiveLog;

        if ($activeLog) {
            $updateData = [
                'action_id' => $this->selectedAction,
                'to_id' => $this->edit_to_id, // Updated
                'remarks' => $this->edit_remarks,
                'updated_by' => $user->id,
            ];

            if ($this->selectedAction == 1) { // Forward
                $updateData['forwarded_date'] = now();
                $updateData['forwarded_by'] = $user->id;
            }
            // The original logic does not set status_type_id here for non-forward actions.
            // It implies status_type_id is handled elsewhere or by the Action model.
            $activeLog->update($updateData);
        }

        

        $this->dispatchBrowserEvent('success-message', ['message' => 'Document successfully updated.']);
        $this->dispatchBrowserEvent('close-edit-modal');
    }

    public function receiveDocument()
    {
        $user = auth()->user();
        $this->isReceivingDocument = true; // Disable button immediately

        try {
            // Ensure the selectedDocument is the freshest instance
            $this->selectedDocument->refresh();

            DB::transaction(function () use ($user) {
                // Re-fetch the latestActiveLog within the transaction with a lock
                $activeLog = $this->selectedDocument->latestActiveLog()->lockForUpdate()->first();

                if ($activeLog && is_null($activeLog->received_date)) {
                    $activeLog->update([
                        'received_date' => now(),
                        'status_type_id' => 2, // Inactive
                        'received_by' => $user->id,
                    ]);

                    DocumentLog::create([
                        'document_id' => $this->selectedDocument->id,
                        'status_type_id' => 1, // Active
                        'action_id' => null,
                        'from_id' => $activeLog->to_id, // Updated to use the to_id from the previous log
                        'to_id' => null,
                        'remarks' => null,
                        'created_by' => $user->id,
                        'received_date' => null,
                    ]);

                    $this->dispatchBrowserEvent('success-message', ['message' => 'Document successfully received.']);
                    $this->dispatchBrowserEvent('close-edit-modal');
                } else {
                    $this->dispatchBrowserEvent('info-message', ['message' => 'Document has already been received or is not pending reception.']);
                }
            });

            // Refresh the component to reflect the latest state
            $this->selectedDocument->refresh();
        } finally {
            $this->isReceivingDocument = false; // Re-enable button after operation (success or failure)
        }
    }
    
    public function confirmDelete($documentId)
    {
        $this->documentIdToDelete = $documentId;
        $this->password = '';
        $this->dispatchBrowserEvent('show-delete-document-modal');
    }

    public function deleteDocument()
    {
        $this->validate([
            'password' => 'required',
        ]);

        if (Hash::check($this->password, auth()->user()->password)) {
            $document = Document::findOrFail($this->documentIdToDelete);
            $document->update(['deleted_by' => auth()->id()]);
            $document->delete();
            $this->dispatchBrowserEvent('success-message', ['message' => 'Document successfully deleted.']);
            $this->dispatchBrowserEvent('close-delete-document-modal');
        } else {
            $this->dispatchBrowserEvent('error-message', ['message' => 'Incorrect Password']);
        }
        $this->password = '';
    }

    public function updatedDocumentTypeId($value)
    {
        $this->documentSubTypes = DocumentSubType::where('document_type_id', $value)->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterDocumentRoute() // Updated
    {
        $this->resetPage();
    }

    public function updatingFilterDocumentType()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();

        $baseDocumentQuery = Document::where(function ($query) use ($user) {
            $query->whereIn('document_route_id', $this->userDocumentRoutes) // Documents created by user's routes
                ->orWhereHas('logs', function ($q) use ($user) {
                    $q->whereIn('from_id', $this->userDocumentRoutes) // Documents forwarded from user's routes
                      ->orWhereIn('to_id', $this->userDocumentRoutes); // Documents forwarded to user's routes
                });
        });

        $this->totalDocumentsInvolved = (clone $baseDocumentQuery)->count();
        $this->totalDocumentsCreated = Document::whereIn('document_route_id', $this->userDocumentRoutes)->count();
        $this->pendingDocuments = (clone $baseDocumentQuery)->whereHas('latestActiveLog', fn($q) => $q->whereIn('to_id', $this->userDocumentRoutes))->count();
        $this->ongoingDocuments = (clone $baseDocumentQuery)->whereDoesntHave('latestLog', fn($q) => $q->whereIn('action_id', [2, 3]))->count();
        $this->completedDocuments = (clone $baseDocumentQuery)->whereHas('latestLog', fn($q) => $q->where('action_id', 3))->count();
        $this->discardedDocuments = (clone $baseDocumentQuery)->whereHas('latestLog', fn($q) => $q->where('action_id', 2))->count();
        
        $totalForPercentage = (clone $baseDocumentQuery)->count();
        if ($totalForPercentage > 0) {
            $this->ongoingPercentage = round(($this->ongoingDocuments / $totalForPercentage) * 100, 2);
            $this->completedPercentage = round(($this->completedDocuments / $totalForPercentage) * 100, 2);
            $this->discardedPercentage = round(($this->discardedDocuments / $totalForPercentage) * 100, 2);
        } else {
            $this->ongoingPercentage = 0;
            $this->completedPercentage = 0;
            $this->discardedPercentage = 0;
        }

        $documentTypes = DocumentType::all();
        $documents = (clone $baseDocumentQuery)->with(['document_type', 'office', 'documentRoute', 'latestLog', 'latestActiveLog.toDocumentRoute', 'logs.userReceived'])
            ->when($this->search, function ($query) {
                $query->where('document_reference_code', 'like', '%' . $this->search . '%')
                    ->orWhere('document_title', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterStatus, function ($query) {
                if ($this->filterStatus == 'Completed') {
                    $query->whereHas('latestLog', fn($q) => $q->where('action_id', 3));
                } elseif ($this->filterStatus == 'Cancelled') {
                    $query->whereHas('latestLog', fn($q) => $q->where('action_id', 2));
                } elseif ($this->filterStatus == 'Pending') {
                    $query->whereHas('latestActiveLog', fn($q) => $q->whereIn('to_id', $this->userDocumentRoutes));
                } elseif ($this->filterStatus == 'Ongoing') {
                    $query->whereDoesntHave('latestLog', fn($q) => $q->whereIn('action_id', [2, 3]));
                }
            })
            ->when($this->filterDocumentRoute, fn($q) => $q->where('document_route_id', $this->filterDocumentRoute))
            ->when($this->filterDocumentType, fn($q) => $q->where('document_type_id', $this->filterDocumentType))
            ->orderByDesc(
                DocumentLog::select('updated_at')
                    ->whereColumn('document_id', 'documents.id')
                    ->latest('updated_at')
                    ->limit(1)
            )
            ->paginate(10);
        
        $formDocumentRoutes = DocumentRoute::whereIn('id', $this->userDocumentRoutes)->get();
        $filterDocumentRoutes = DocumentRoute::all();
        $offices = Office::all(); // All offices for the originating office dropdown
        $actions = Action::all();

        // Filtered routes for "Forward To" dropdowns
        $forwardToRoutes = DocumentRoute::when($this->selectedUserDocumentRouteId, function ($query) {
            $query->where('id', '!=', $this->selectedUserDocumentRouteId);
        })->get();

        return view('livewire.pages.document-tracking.list-documents', [
            'documentTypes' => $documentTypes,
            'documents' => $documents,
            'formDocumentRoutes' => $formDocumentRoutes,
            'filterDocumentRoutes' => $filterDocumentRoutes,
            'offices' => $offices,
            'actions' => $actions,
            'userDocumentRoutesCount' => count($this->userDocumentRoutes),
            'forwardToRoutes' => $forwardToRoutes, // New
        ]);
        
    }
}
