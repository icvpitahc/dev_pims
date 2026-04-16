<div>
    @php
        $activeLog = $document->latestActiveLog;
    @endphp

    <div class="text-center mt-4">
        @if ($activeLog && is_null($activeLog->received_date) && !is_null($activeLog->to_id))
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#receiveDocumentModal">
                <i class="fas fa-file-import me-2"></i>Receive Document
            </button>
        @elseif ($activeLog && is_null($activeLog->action_id))
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#takeActionModal">
                <i class="fas fa-play me-2"></i>Take Action
            </button>
        @endif
    </div>

    <!-- Receive Document Modal -->
    <div class="modal fade" id="receiveDocumentModal" tabindex="-1" aria-labelledby="receiveDocumentModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form wire:submit.prevent="receive">
                    <div class="modal-header">
                        <h5 class="modal-title" id="receiveDocumentModalLabel">Receive Document</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="id_number">ID Number</label>
                            <input type="text" class="form-control" id="id_number" placeholder="Enter your ID number" wire:model="id_number">
                            @error('id_number') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        @if($showRoleSelection)
                            <div class="form-group">
                                <label for="selectedPublicDocumentRouteId">Receive For Role <span class="text-danger">*</span></label>
                                <select class="form-control" id="selectedPublicDocumentRouteId" wire:model="selectedPublicDocumentRouteId">
                                    <option value="">Select Role</option>
                                    @foreach($userDocumentRoutes as $route)
                                        <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedPublicDocumentRouteId') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Take Action Modal -->
    <div class="modal fade" id="takeActionModal" tabindex="-1" aria-labelledby="takeActionModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="takeAction">
                    <div class="modal-header">
                        <h5 class="modal-title" id="takeActionModalLabel">Take Action</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="employee_number">Your Employee Number</label>
                            <input type="text" class="form-control" id="employee_number" placeholder="Enter your Employee Number to verify" wire:model="employee_number">
                            @error('employee_number') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <hr>
                        @if($showRoleSelection)
                            <div class="form-group">
                                <label for="selectedPublicDocumentRouteId">Act From Role <span class="text-danger">*</span></label>
                                <select class="form-control" id="selectedPublicDocumentRouteId" wire:model="selectedPublicDocumentRouteId">
                                    <option value="">Select Role</option>
                                    @foreach($userDocumentRoutes as $route)
                                        <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedPublicDocumentRouteId') <span class="text-danger">{{ $message }}</span> @enderror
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
                            <label for="to_id">Forward To <span class="text-danger">*</span></label>
                            <select class="form-control" id="to_id" wire:model.defer="to_id">
                                <option value="">Select Route</option>
                                @foreach($forwardToRoutes as $route)
                                        <option value="{{ $route->id }}">{{ $route->document_route_name }}</option>
                                    @endforeach
                                </select>
                                @error('to_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="remarks">Remarks <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="remarks" rows="3" wire:model.defer="remarks"></textarea>
                            @error('remarks') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
