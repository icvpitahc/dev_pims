<div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Document Tracking</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('module-selector') }}">Modules</a></li>
                        <li class="breadcrumb-item active">Document Tracking</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <!-- Summary Cards -->
            <div class="row">
                <div class="col-lg col-md-6 mb-4">
                    <div class="summary-card h-100 bg-secondary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="font-weight-bold">{{ $totalDocumentsInvolved }}</h3>
                                    <p class="mb-0">Total Documents Involved</p>
                                    <small>All documents involving your assigned routes.</small>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-sitemap"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-md-6 mb-4">
                    <div class="summary-card h-100 bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="font-weight-bold">{{ $totalDocumentsCreated }}</h3>
                                    <p class="mb-0">Total Documents Created</p>
                                    <small>All documents initiated by your assigned routes.</small>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-md-6 mb-4">
                    <div class="summary-card h-100 bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="font-weight-bold">{{ $pendingDocuments }}</h3>
                                    <p class="mb-0">Pending</p>
                                    <small>Documents awaiting initial action.</small>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-md-6 mb-4">
                    <div class="summary-card h-100 bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="font-weight-bold">{{ $ongoingDocuments }}<sup style="font-size: 1rem">({{ $ongoingPercentage }}%)</sup></h3>
                                    <p class="mb-0">Ongoing</p>
                                    <small>Documents currently in circulation.</small>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-tasks"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-md-6 mb-4">
                    <div class="summary-card h-100 bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="font-weight-bold">{{ $completedDocuments }}<sup style="font-size: 1rem">({{ $completedPercentage }}%)</sup></h3>
                                    <p class="mb-0">Completed</p>
                                    <small>Documents that have finished their lifecycle.</small>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg col-md-6 mb-4">
                    <div class="summary-card h-100 bg-danger">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="font-weight-bold">{{ $discardedDocuments }}<sup style="font-size: 1rem">({{ $discardedPercentage }}%)</sup></h3>
                                    <p class="mb-0">Cancelled</p>
                                    <small>Documents that have been cancelled or voided.</small>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-trash-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title"><i class="fas fa-file-alt mr-2"></i>All Documents</h3>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#createSlipModal"><i class="fas fa-plus-circle mr-2"></i>Create New Slip</button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Search and Filters -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="search" class="form-control" placeholder="Search by Tracking # or Title..." wire:model.debounce.300ms="search">
                                <div class="input-group-append">
                                    <button class="btn btn-default"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="#advancedFilters" data-toggle="collapse" class="btn btn-outline-secondary">
                                <i class="fas fa-filter mr-2"></i>Advanced Filters
                            </a>
                        </div>
                    </div>

                    <div class="collapse @if($filterStatus || $filterDocumentRoute || $filterDocumentType) show @endif" id="advancedFilters">
                        <div class="card card-body bg-light mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select class="form-control" wire:model="filterStatus">
                                            <option value="">All</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Ongoing">Ongoing</option>
                                            <option value="Completed">Completed</option>
                                            <option value="Cancelled">Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Document Route</label>
                                        <select class="form-control" wire:model="filterDocumentRoute">
                                            <option value="">All</option>
                                            @foreach($filterDocumentRoutes as $route)
                                                <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Document Type</label>
                                        <select class="form-control" wire:model="filterDocumentType">
                                            <option value="">All</option>
                                            @foreach($documentTypes as $type)
                                                <option value="{{ $type->id }}">{{ $type->document_type_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Document Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th style="text-align: center; min-width: 100px;">Actions</th>
                                    <th style="text-align: center">Status</th>
                                    <th style="text-align: center">Tracking #</th>
                                    <th style="text-align: center">Document Title</th>
                                    <th style="text-align: center">Document Type</th>
                                    <th style="text-align: center">Origin</th>
                                    <th style="text-align: center">Current Route</th>
                                    <th style="text-align: center">Updated At</th>
                                    <th style="text-align: center">Due Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($documents as $document)
                                    <tr class="
                                        @if($document->status == 'Pending') table-info @endif
                                        @if($document->status == 'Ongoing') table-warning @endif
                                        @if($document->status == 'Completed') table-success @endif
                                        @if($document->status == 'Cancelled') table-danger @endif
                                        @if($document->extremely_urgent_id == 1) urgent-row @endif
                                    ">
                                        <td style="text-align: center; white-space: nowrap;">
                                            <button class="btn btn-primary btn-sm" wire:click.prevent="editDocument({{ $document->id }})">
                                                <i class="fas fa-search"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" wire:click.prevent="confirmDelete({{ $document->id }})" @if(auth()->user()->userlevel_id != 1) disabled @endif>
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                        <td style="text-align: center">{{ $document->status }}</td>
                                        <td style="text-align: center; white-space: nowrap;">{{ $document->document_reference_code }}</td>
                                        <td style="text-align: left">{{ $document->document_title }}</td>
                                        <td style="text-align: center">{{ $document->document_type->document_type_name }}</td>
                                        <td style="text-align: center">{{ $document->documentRoute->document_route_name ?? 'N/A' }}</td>
                                        <td style="text-align: center">{{ $this->getRouteInitials($document->latestActiveLog->toDocumentRoute->document_route_name ?? 'N/A') }}</td>
                                        <td style="text-align: center">{{ $document->latestLog ? $document->latestLog->updated_at->format('M d, Y h:i A') : ($document->created_at ? $document->created_at->format('M d, Y h:i A') : 'N/A') }}</td>
                                        <td style="text-align: center">{{ $document->expected_completion_date ? \Carbon\Carbon::parse($document->expected_completion_date)->format('M d, Y') : '' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No documents found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer clearfix">
                        {{ $documents->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Edit Document Modal -->
    <div class="modal fade" id="editDocumentModal" tabindex="-1" role="dialog" aria-labelledby="editDocumentModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDocumentModalLabel">Document Monitoring Slip
                        @if ($selectedDocument)
                            <span class="badge
                                @if($selectedDocument->status == 'Pending') badge-info @endif
                                @if($selectedDocument->status == 'Ongoing') badge-warning @endif
                                @if($selectedDocument->status == 'Completed') badge-success @endif
                                @if($selectedDocument->status == 'Cancelled') badge-danger @endif
                            ">{{ $selectedDocument->status }}</span>
                        @endif
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($selectedDocument)
                        <div class="row">
                            <div class="col-8">
                                <div class="row invoice-info mb-3">
                                    <div class="col-12">
                                        <strong>Document Title:</strong><br>
                                        <span style="font-size: 1.5rem;">{{ $selectedDocument->document_title }}</span>
                                    </div>
                                </div>
                                <div class="row invoice-info">
                                    <div class="col-sm-6 invoice-col">
                                        <strong>Origin:</strong><br>
                                        {{ $selectedDocument->documentRoute->document_route_name ?? 'N/A' }}
                                    </div>
                                    <div class="col-sm-6 invoice-col">
                                        <strong>Document Date:</strong><br>
                                        {{ $selectedDocument->created_at->format('M d, Y h:i A') }}
                                    </div>
                                </div>
                                <div class="row invoice-info mt-3">
                                    <div class="col-sm-6 invoice-col">
                                        <strong>Document Type:</strong><br>
                                        {{ $selectedDocument->document_type->document_type_name }}
                                    </div>
                                    <div class="col-sm-6 invoice-col">
                                        <strong>Deadline:</strong><br>
                                        {{ $selectedDocument->expected_completion_date ? \Carbon\Carbon::parse($selectedDocument->expected_completion_date)->format('M d, Y') : '(Not set)' }}
                                    </div>
                                </div>
                                <div class="row invoice-info mt-3">
                                    <div class="col-sm-6 invoice-col">
                                        <strong>Document Sub-Type:</strong><br>
                                        {{ $selectedDocument->document_sub_type->document_sub_type_name }}
                                    </div>
                                    <div class="col-sm-6 invoice-col">
                                        <strong>Note:</strong><br>
                                        {{ $selectedDocument->note ?? '(No notes)' }}
                                    </div>
                                </div>
                                <div class="row invoice-info mt-3">
                                    <div class="col-sm-6 invoice-col">
                                        <strong>Attachments:</strong><br>
                                        {{ $selectedDocument->specify_attachments ?? '(No attachments)' }}
                                    </div>
                                </div>
                                @if($selectedDocument->extremely_urgent_id == 1)
                                <div class="row invoice-info mt-4">
                                    <div class="col-12 text-left">
                                        <div class="stamp">Extremely Urgent</div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="col-4 d-flex flex-column align-items-center justify-content-start">
                                <img src="{{ route('qr.code.generate', ['data' => base64_encode(route('documents.public.show', ['tracking_number' => \Crypt::encryptString($selectedDocument->document_reference_code)]))]) }}" alt="qrcode" style="margin-left: 5px;"/>
                                <p class="lead mt-2">Tracking #: {{ $selectedDocument->document_reference_code }}</p>
                            </div>
                        </div>

                        <hr>
                        <h5 class="mt-4 mb-3">Routing History</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr style="text-align: center; vertical-align: middle;">
                                        <th style="width: 18%;">Date Created/Received</th>
                                        <th style="width: 18%;">Date Forwarded</th>
                                        <th style="width: 7%;">From</th>
                                        <th style="width: 7%;">To</th>
                                        <th style="width: 35%;">Action/Remarks</th>
                                        <th style="width: 15%;">Name/Signature</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($selectedDocumentLogs)
                                        @foreach ($selectedDocumentLogs as $log)
                                            <tr>
                                                <td>
                                                    @if ($loop->first)
                                                        Created at {{ $log->created_at->format('M d, Y h:i A') }} by {{ $log->userCreated->signature_name }}
                                                    @else
                                                        Received at {{ $log->created_at->format('M d, Y h:i A') }} by {{ $log->userCreated->signature_name ?? '' }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($log->forwarded_date)
                                                        Forwarded at {{ $log->forwarded_date->format('M d, Y h:i A') }} by {{ $log->userForwarded->signature_name ?? '' }}
                                                    @endif
                                                </td>
                                                <td>{{ $log->fromDocumentRoute->initials ?? 'N/A' }}</td>
                                                <td>{{ $log->toDocumentRoute->initials ?? 'N/A' }}</td>
                                                <td style="white-space: pre-wrap;">{{ $log->remarks }}</td>
                                                <td>{{ $log->userForwarded->signature_name ?? '' }}</td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Action Form -->
                        <hr>
                        @if ($selectedDocument)
                            @if ($selectedDocument->isPendingReception())
                                <div class="text-center">
                                    <button class="btn btn-primary btn-lg" wire:click.prevent="receiveDocument" wire:loading.attr="disabled" wire:target="receiveDocument" :disabled="$isReceivingDocument">
                                        <span wire:loading wire:target="receiveDocument" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                        <i class="fas fa-inbox mr-2" wire:loading.remove wire:target="receiveDocument"></i> Receive Document
                                    </button>
                                </div>
                            @elseif ($selectedDocument->isReadyForAction())
                                <h5 class="mt-4 mb-3">Take Action</h5>
                                <form wire:submit.prevent="updateDocument">
                                    @if($userDocumentRoutesCount > 1)
                                        <div class="form-group">
                                            <label for="selectedUserDocumentRouteId">Act From Route <span class="text-danger">*</span></label>
                                            <select class="form-control" id="selectedUserDocumentRouteId" wire:model="selectedUserDocumentRouteId">
                                                <option value="">Select Route</option>
                                                @foreach($formDocumentRoutes as $route)
                                                    <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('selectedUserDocumentRouteId') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    @endif

                                    <div class="form-group">
                                        <label for="selectedAction">Action</label>
                                        <select class="form-control" id="selectedAction" wire:model="selectedAction">
                                            <option value="">Select Action</option>
                                            @foreach($actions as $action)
                                                <option value="{{ $action->id }}">{{ $action->action_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedAction') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    @if($selectedAction == 1) <!-- Forward -->
                                    <div class="form-group">
                                        <label for="edit_to_id">Forward To <span class="text-danger">*</span></label>
                                        <select class="form-control" id="edit_to_id" wire:model.defer="edit_to_id">
                                            <option value="">Select Route</option>
                                            @foreach($forwardToRoutes as $route)
                                                    <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                                @endforeach
                                            </select>
                                            @error('edit_to_id') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    @endif

                                    <div class="form-group">
                                        <label for="edit_remarks">Remarks</label>
                                        <textarea class="form-control" id="edit_remarks" rows="3" wire:model.defer="edit_remarks"></textarea>
                                        @error('edit_remarks') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            @endif
                        @endif
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <a href="{{ $selectedDocument ? route('documents.print', $selectedDocument->id) : '#' }}" target="_blank" class="btn btn-primary">Print</a>
                    <a href="{{ $selectedDocument ? route('documents.print.blank', $selectedDocument->id) : '#' }}" target="_blank" class="btn btn-info">Print (Blank History)</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Slip Modal -->
    <div class="modal fade" id="createSlipModal" tabindex="-1" role="dialog" aria-labelledby="createSlipModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createSlipModalLabel">Create New Document Slip</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="extremely_urgent" wire:model="extremely_urgent">
                                        <label class="custom-control-label" for="extremely_urgent" style="color: red; text-transform: uppercase;">Extremely Urgent</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="expected_completion_date">Expected Completion Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="expected_completion_date" wire:model="expected_completion_date" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="document_type_id">Document Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="document_type_id" wire:model="document_type_id">
                                        <option value="">Select Document Type</option>
                                        @foreach($documentTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->document_type_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('document_type_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="document_sub_type_id">Document Sub-Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="document_sub_type_id" wire:model="document_sub_type_id">
                                        <option value="">Select Document Sub-Type</option>
                                        @if($documentSubTypes)
                                            @foreach($documentSubTypes as $subType)
                                                <option value="{{ $subType->id }}">{{ $subType->document_sub_type_name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('document_sub_type_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        @if($userDocumentRoutesCount > 1)
                            <div class="form-group">
                                <label for="selectedUserDocumentRouteId">Create For Route <span class="text-danger">*</span></label>
                                <select class="form-control" id="selectedUserDocumentRouteId" wire:model="selectedUserDocumentRouteId">
                                    <option value="">Select Route</option>
                                    @foreach($formDocumentRoutes as $route)
                                        <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedUserDocumentRouteId') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="document_title">Document Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="document_title" placeholder="Enter document title" wire:model="document_title">
                            @error('document_title') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="specify_attachments">Attachments</label>
                            <textarea class="form-control" id="specify_attachments" rows="3" placeholder="Specify attachments" wire:model="specify_attachments"></textarea>
                            @error('specify_attachments') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="note">Note</label>
                            <textarea class="form-control" id="note" rows="3" placeholder="Enter a note" wire:model="note"></textarea>
                            @error('note') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="to_id">Forward To <span class="text-danger">*</span></label>
                            <select class="form-control" id="to_id" wire:model="to_id">
                                <option value="">Select Route</option>
                                @foreach($forwardToRoutes as $route)
                                    <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                @endforeach
                            </select>
                            @error('to_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="remarks">Remarks <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="remarks" rows="3" placeholder="Enter remarks" wire:model="remarks"></textarea>
                            @error('remarks') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" wire:click.prevent="store()">Save Slip</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteDocumentModal" tabindex="-1" aria-labelledby="deleteDocumentModalLabel" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <form autocomplete="off" wire:submit.prevent="deleteDocument">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteDocumentModalLabel">Are you sure you want to delete this record?</h5>
                    </div>
                    <div class="modal-body">
                        <p>Please enter your password to confirm deletion:</p>
                        <input type="password" wire:model="password" class="form-control" placeholder="Enter your password">
                        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <span><i class="fa fa-ban mr-2"></i>Cancel</span>
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <span><i class="fas fa-trash-alt mr-2"></i>Delete</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <style>
        .stamp {
            border: 3px double red;
            color: red;
            font-weight: bold;
            padding: 8px 20px;
            text-transform: uppercase;
            font-size: 1.5rem;
            display: inline-block;
            margin-top: 10px;
        }
        .urgent-row td {
            color: red !important;
            font-weight: bold !important;
        }
        .summary-card {
            border-radius: 0.5rem;
            border: none;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            color: #fff;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }

        .summary-card .card-body {
            padding: 1.25rem;
        }

        .summary-card .icon {
            font-size: 3.5rem;
            opacity: 0.3;
        }

        .summary-card h3 {
            font-size: 2.25rem;
        }
    </style>
    <script>
        const documentPrintRoute = "{{ route('documents.print', ['document' => '__documentId__']) }}";

        window.addEventListener('closeModal', event => {
            $('#createSlipModal').modal('hide');
        });

        window.addEventListener('document-created-and-print', event => {
            const documentId = event.detail.documentId;
            const url = documentPrintRoute.replace('__documentId__', documentId);
            window.open(url, '_blank');
            $('#createSlipModal').modal('hide');
        });

        window.addEventListener('show-edit-document-modal', event => {
            $('#editDocumentModal').modal('show');
        });

        window.addEventListener('close-edit-modal', event => {
            $('#editDocumentModal').modal('hide');
        });

        window.addEventListener('show-delete-document-modal', event => {
            $('#deleteDocumentModal').modal('show');
        });

        window.addEventListener('close-delete-document-modal', event => {
            $('#deleteDocumentModal').modal('hide');
        });
    </script>
@endpush
