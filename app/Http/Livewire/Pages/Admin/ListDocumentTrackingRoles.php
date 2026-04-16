<?php

namespace App\Http\Livewire\Pages\Admin;

use Livewire\Component;
use App\Models\DocumentRoute;
use App\Models\User;
use Livewire\WithPagination;

class ListDocumentTrackingRoles extends Component
{
    use WithPagination;

    public $search = '';
    public $paginate = 10;

    public $showEditModal = false;
    public $editingRouteId;
    public $editingRouteName;
    public $members = []; // Users associated with the role
    public $nonMembers = []; // Users not associated with the role
    public $memberSearch = ''; // Search for members
    public $nonMemberSearch = ''; // Search for non-members

    protected $listeners = ['refreshDocumentRoutes' => '$refresh', 'showToast' => 'showToast'];

    public function render()
    {
        $documentRoutes = DocumentRoute::with('office')
            ->where(function ($query) {
                $query->where('document_route_name', 'like', '%' . $this->search . '%')
                      ->orWhereHas('office', function ($query) {
                          $query->where('office_name', 'like', '%' . $this->search . '%');
                      });
            })
            ->paginate($this->paginate);

        // Filter and sort members
        $filteredMembers = collect($this->members)->filter(function ($user) {
            return str_contains(strtolower($user['last_name']), strtolower($this->memberSearch)) ||
                   str_contains(strtolower($user['first_name']), strtolower($this->memberSearch));
        })->sortBy('last_name')->values()->all();

        // Filter and sort non-members
        $filteredNonMembers = collect($this->nonMembers)->filter(function ($user) {
            return str_contains(strtolower($user['last_name']), strtolower($this->nonMemberSearch)) ||
                   str_contains(strtolower($user['first_name']), strtolower($this->nonMemberSearch));
        })->sortBy('last_name')->values()->all();

        return view('livewire.pages.admin.list-document-tracking-roles', [
            'documentRoutes' => $documentRoutes,
            'members' => $filteredMembers,
            'nonMembers' => $filteredNonMembers,
        ]);
    }

    public function openEditModal($routeId)
    {
        $this->editingRouteId = $routeId;
        $documentRoute = DocumentRoute::findOrFail($routeId);
        $this->editingRouteName = $documentRoute->document_route_name;

        $associatedUserIds = $documentRoute->users->pluck('id')->toArray();
        $allUsers = User::orderBy('last_name')->get();

        $this->members = [];
        $this->nonMembers = [];

        foreach ($allUsers as $user) {
            if (in_array($user->id, $associatedUserIds)) {
                $this->members[] = $user->toArray();
            } else {
                $this->nonMembers[] = $user->toArray();
            }
        }

        $this->members = collect($this->members)->sortBy('last_name')->values()->all();
        $this->nonMembers = collect($this->nonMembers)->sortBy('last_name')->values()->all();

        $this->showEditModal = true;
        $this->dispatchBrowserEvent('show-edit-modal');
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingRouteId = null;
        $this->editingRouteName = null;
        $this->members = [];
        $this->nonMembers = [];
        $this->memberSearch = '';
        $this->nonMemberSearch = '';
    }

    public function updatedMemberSearch()
    {
        $this->dispatchBrowserEvent('show-edit-modal'); // Re-emit to keep modal open
    }

    public function updatedNonMemberSearch()
    {
        $this->dispatchBrowserEvent('show-edit-modal'); // Re-emit to keep modal open
    }

    public function addMember($userId)
    {
        $userToAdd = collect($this->nonMembers)->firstWhere('id', $userId);
        if ($userToAdd) {
            $this->nonMembers = collect($this->nonMembers)->filter(fn($user) => $user['id'] !== $userId)->values()->all();
            $this->members[] = $userToAdd;
            $this->members = collect($this->members)->sortBy('last_name')->values()->all();
        }
        $this->dispatchBrowserEvent('show-edit-modal'); // Re-emit to keep modal open
    }

    public function removeMember($userId)
    {
        $userToRemove = collect($this->members)->firstWhere('id', $userId);
        if ($userToRemove) {
            $this->members = collect($this->members)->filter(fn($user) => $user['id'] !== $userId)->values()->all();
            $this->nonMembers[] = $userToRemove;
            $this->nonMembers = collect($this->nonMembers)->sortBy('last_name')->values()->all();
        }
        $this->dispatchBrowserEvent('show-edit-modal'); // Re-emit to keep modal open
    }

    public function saveChanges()
    {
        $documentRoute = DocumentRoute::findOrFail($this->editingRouteId);
        $documentRoute->users()->sync(collect($this->members)->pluck('id')->toArray());

        session()->flash('message', 'Document tracking roles updated successfully.');
        $this->closeEditModal();
        $this->dispatch('refreshDocumentRoutes');
        $this->dispatchBrowserEvent('hide-edit-modal');
        $this->dispatchBrowserEvent('showToast', ['message' => 'Document tracking roles updated successfully.']);
    }
}
