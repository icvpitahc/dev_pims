<?php

namespace App\Http\Livewire\Pages\User;

use Livewire\Component;
use App\Models\User;
use App\Models\DocumentTrackingRole;
use App\Models\DocumentRoute; // Added
use App\Models\Office; // Added
use App\Models\Education; // Assuming this model exists
use App\Models\Experience; // Assuming this model exists
use App\Models\Training; // Assuming this model exists
use Illuminate\Support\Facades\DB; // Added

class Profile extends Component
{
    public User $user;
    public $documentTrackingRoles;
    public $educationRecords;
    public $workExperienceRecords;
    public $trainingRecords;

    // Properties for Add Role Modal
    public $showAddRoleModal = false;
    public $availableDocumentRoutes = [];
    public $selectedDocumentRouteIds = [];

    public function mount(User $user)
    {
        $this->user = $user->load([
            'division',
            'status_type',
            'position',
            'office', // Ensure office is loaded
            'userlevel',
            // Add other relationships here as needed for education, experience, training
            // 'education',
            // 'experiences',
            // 'trainings',
        ]);

        $this->loadDocumentTrackingRoles();

        // Fetch other related data (placeholders for now)
        $this->educationRecords = []; // Placeholder for Education::where('user_id', $this->user->id)->get();
        $this->workExperienceRecords = []; // Placeholder for WorkExperience::where('user_id', $this->user->id)->get();
        $this->trainingRecords = []; // Placeholder for Training::where('user_id', $this->user->id)->get();
    }

    public function render()
    {
        return view('livewire.pages.user.profile');
    }

    private function loadDocumentTrackingRoles()
    {
        $this->documentTrackingRoles = DocumentTrackingRole::with('documentRoute.office')
                                        ->where('user_id', $this->user->id)
                                        ->get();
    }

    public function openAddRoleModal()
    {
        $this->resetValidation();
        $this->showAddRoleModal = true;

        // Fetch document routes matching the user's office_id
        if ($this->user->office_id) {
            $this->availableDocumentRoutes = DocumentRoute::where('office_id', $this->user->office_id)->get();
        } else {
            $this->availableDocumentRoutes = [];
        }

        // Initialize selectedDocumentRouteIds with existing roles for the user
        $this->selectedDocumentRouteIds = $this->documentTrackingRoles->pluck('document_route_id')->toArray();

        $this->dispatchBrowserEvent('show-add-role-modal');
    }

    public function closeAddRoleModal()
    {
        $this->showAddRoleModal = false;
        $this->dispatchBrowserEvent('hide-add-role-modal');
    }

    public function saveDocumentRoles()
    {
        $this->validate([
            'selectedDocumentRouteIds' => 'nullable|array',
            'selectedDocumentRouteIds.*' => 'exists:document_routes,id',
        ]);

        DB::transaction(function () {
            // Delete existing roles for the user
            DocumentTrackingRole::where('user_id', $this->user->id)->delete();

            // Insert new roles
            foreach ($this->selectedDocumentRouteIds as $documentRouteId) {
                DocumentTrackingRole::create([
                    'user_id' => $this->user->id,
                    'document_route_id' => $documentRouteId,
                ]);
            }
        });

        $this->closeAddRoleModal();
        $this->loadDocumentTrackingRoles(); // Refresh the displayed roles
        $this->dispatchBrowserEvent('success-message', ['message' => 'Document tracking roles updated successfully!']);
    }

}
