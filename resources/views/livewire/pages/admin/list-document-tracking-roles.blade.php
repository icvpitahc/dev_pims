<div>    
    <div>
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Document Tracking Roles</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Document Tracking Roles</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
            <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-filter mr-2"></i>Filter</h3>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="row mb-2">
                                        <div class="col-12">
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-search"></i></span>
                                                </div>
                                                <input type="search" wire:model.debounce.500ms="search" class="form-control" placeholder="Search by name or description" aria-label="search" aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-content-center">
                                        <div class="d-flex">
                                            <div>
                                                <div class="form-group">
                                                    <label style="white-space: nowrap;">Per Page</label>
                                                    <select wire:model="paginate" name="paginate" id="paginate" class="form-control">
                                                        <option value="10">10</option>
                                                        <option value="20">20</option>
                                                        <option value="30">30</option>
                                                        <option value="40">40</option>
                                                        <option value="50">50</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>    
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-folder mr-2"></i>Document Tracking Roles List</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Actions</th>
                                            <th>ID</th>
                                            <th>Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documentRoutes as $route)
                                            <tr>
                                                <td>
                                                    <button wire:click="openEditModal({{ $route->id }})" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                </td>
                                                <td>{{ $route->id }}</td>
                                                <td>{{ $route->document_route_name }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{ $documentRoutes->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Document Tracking Role Modal -->
    <div class="modal fade" id="editDocumentTrackingRoleModal" tabindex="-1" role="dialog" aria-labelledby="editDocumentTrackingRoleModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDocumentTrackingRoleModalLabel">Edit Document Tracking Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeEditModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="roleName">Role Name</label>
                            <input type="text" class="form-control" id="roleName" wire:model="editingRouteName" disabled>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Members of Role</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    </div>
                                    <input type="search" wire:model.debounce.500ms="memberSearch" class="form-control" placeholder="Search members">
                                </div>
                                <div class="user-list-container" style="max-height: 300px; overflow-y: auto; border: 1px solid #ced4da; padding: 5px;">
                                    @foreach($members as $user)
                                        <div class="d-flex justify-content-between align-items-center py-1" wire:key="member-{{ $user['id'] }}">
                                            <span>{{ $user['first_name'] }} {{ $user['last_name'] }}</span>
                                            <button wire:click.prevent="removeMember({{ $user['id'] }})" class="btn btn-sm btn-danger">
                                                <i class="fas fa-minus-circle"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>Non-Members</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    </div>
                                    <input type="search" wire:model.debounce.500ms="nonMemberSearch" class="form-control" placeholder="Search non-members">
                                </div>
                                <div class="user-list-container" style="max-height: 300px; overflow-y: auto; border: 1px solid #ced4da; padding: 5px;">
                                    @foreach($nonMembers as $user)
                                        <div class="d-flex justify-content-between align-items-center py-1" wire:key="nonmember-{{ $user['id'] }}">
                                            <span>{{ $user['first_name'] }} {{ $user['last_name'] }}</span>
                                            <button wire:click.prevent="addMember({{ $user['id'] }})" class="btn btn-sm btn-success">
                                                <i class="fas fa-plus-circle"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeEditModal">Cancel</button>
                    <button type="button" class="btn btn-primary" wire:click="saveChanges">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            window.addEventListener('show-edit-modal', event => {
                $('#editDocumentTrackingRoleModal').modal('show');
            });

            window.addEventListener('hide-edit-modal', event => {
                $('#editDocumentTrackingRoleModal').modal('hide');
            });

            window.addEventListener('showToast', event => {
                toastr.success(event.detail.message, 'Success!');
            });
        </script>
    @endpush
</div>
