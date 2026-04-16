<div wire:key="user-profile-{{ $user->id }}">
    <style>
        .initials-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white; /* Ensure text is white */
        }
    </style>
    <div>
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">User's Profile</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        @if( Auth::user()->userlevel_id == 1 )
                        <li class="breadcrumb-item"><a href="{{ route('list-users') }}">List Users</a></li>
                        @endif
                        <li class="breadcrumb-item active">User Profile</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                <div class="card"> {{-- Outer Card --}}
                    <div class="card-body" style="background-color: #f4f6f9;">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row text-center align-items-center">
                                            <div class="col-md-12">
                                                <div class="initials-circle mx-auto" style="background-color: hsl({{ crc32($user->id) % 360 }}, 50%, 50%); width: 150px; height: 150px; font-size: 4rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                                    {{ strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 mt-4">
                                                <span class="text-center align-items-center"><h5>{{ $user->first_name }} {{ $user->middle_name ? $user->middle_name . ' ' : '' }}{{ $user->last_name }}</h5></span>
                                                <table class="text-muted mt-4">
                                                    <tr>
                                                        <td colspan='2'>
                                                            <hr>
                                                            <strong><i class="fas fa-user mr-1"></i> Personal Information</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">Email:</td>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;"><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">Local:</td>
                                                        <td style="50%; text-wrap: wrap; vertical-align: top;">{{ $user->local ?? 'N/A' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">Office:</td>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">{{ optional($user->office)->office_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">Division:</td>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">{{ optional($user->division)->division_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">Position:</td>
                                                        <td style="50%; text-wrap: wrap; vertical-align: top;">{{ optional($user->position)->position_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">User Level:</td>
                                                        <td style="50%; text-wrap: wrap; vertical-align: top;">{{ optional($user->userlevel)->userlevel_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="width:50%; text-wrap: wrap; vertical-align: top;">Status:</td>
                                                        <td style="50%; text-wrap: wrap; vertical-align: top;">{{ optional($user->status_type)->status_type_name }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="row">
                                    @if( Auth::user()->userlevel_id == 1 )
                                    <div class="col-lg-12">
                                        {{-- Document Tracking Role Card (Visible but not available/read-only) --}}
                                        <div class="card">
                                            <div class="card-header bg-secondary">
                                                <h3 class="card-title"><i class="fas fa-file-alt mr-2"></i>Document Tracking Role</h3>
                                            </div>
                                            <div class="card-body">
                                                @if ($documentTrackingRoles->count() > 0)
                                                    <table class="table table-sm table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Role</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($documentTrackingRoles as $role)
                                                                <tr>
                                                                    <td>{{ optional($role->documentRoute)->document_route_name }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                @else
                                                    <p>No document tracking roles assigned.</p>
                                                @endif
                                            </div>
                                            <div class="card-footer">
                                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addRoleModal" wire:click="openAddRoleModal">
                                                    <i class="fa fa-plus mr-1"></i> Update Role
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header bg-secondary">
                                                <h3 class="card-title"><i class="fas fa-university mr-2"></i>Educational Background</h3>
                                            </div>
                                            <div class="card-body">
                                                @if (count($educationRecords) > 0)
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th style="vertical-align: middle; text-align: center">Highest Educational Attainment</th>
                                                                <th style="vertical-align: middle; text-align: center">Name of Institution/School</th>
                                                                <th style="vertical-align: middle; text-align: center">Inclusive of Completion Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($educationRecords as $education)
                                                            <tr>
                                                                <td style="vertical-align: middle; text-align: center">{{ $education->highest_educational_attainment }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ $education->school_name }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ Carbon\Carbon::parse($education->school_inclusive_date_from)->format('F d, Y') }} to {{ Carbon\Carbon::parse($education->school_inclusive_date_to)->format('F d, Y') }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                @else
                                                    <p>No educational background found.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header bg-secondary">
                                                <h3 class="card-title"><i class="fas fa-briefcase mr-2"></i>Work Experience</h3>
                                            </div>
                                            <div class="card-body">
                                                @if (count($workExperienceRecords) > 0)
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th style="vertical-align: middle; text-align: center">Modality</th>
                                                                <th style="vertical-align: middle; text-align: center">Nature of Practice</th>
                                                                <th style="vertical-align: middle; text-align: center">Clinic/Company/Office</th>
                                                                <th style="vertical-align: middle; text-align: center">Inclusive Dates</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($workExperienceRecords as $work_experience)
                                                            <tr>
                                                                <td style="vertical-align: middle; text-align: center">{{ optional($work_experience->modality)->modality_name }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ $work_experience->nature_of_practice }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ $work_experience->facility_name }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ Carbon\Carbon::parse($work_experience->work_inclusive_date_from)->format('F d, Y') }} to {{ Carbon\Carbon::parse($work_experience->work_inclusive_date_to)->format('F d, Y') }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                @else
                                                    <p>No work experience found.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header bg-secondary">
                                                <h3 class="card-title"><i class="fas fa-chalkboard-teacher mr-2"></i>Trainings/Seminars attended</h3>
                                            </div>
                                            <div class="card-body">
                                                @if (count($trainingRecords) > 0)
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th style="vertical-align: middle; text-align: center">Modality</th>
                                                                <th style="vertical-align: middle; text-align: center">Title of Training</th>
                                                                <th style="vertical-align: middle; text-align: center">No. of Hours</th>
                                                                <th style="vertical-align: middle; text-align: center">Conducted by</th>
                                                                <th style="vertical-align: middle; text-align: center">Certificate Obtained</th>
                                                                <th style="vertical-align: middle; text-align: center">Inclusive Dates</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($trainingRecords as $training)
                                                            <tr>
                                                                <td style="vertical-align: middle; text-align: center">{{ optional($training->modality)->modality_name }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ $training->title_of_training }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ $training->number_of_hours }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ $training->conducted_by }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ $training->certificate_obtained }}</td>
                                                                <td style="vertical-align: middle; text-align: center">{{ Carbon\Carbon::parse($training->training_inclusive_date_from)->format('F d, Y') }} to {{ Carbon\Carbon::parse($training->training_inclusive_date_to)->format('F d, Y') }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                @else
                                                    <p>No trainings attended found.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>   
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Role Modal --}}
    <div class="modal fade" id="addRoleModal" tabindex="-1" role="dialog" aria-labelledby="addRoleModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-secondary">
                    <h5 class="modal-title" id="addRoleModalLabel">Add Document Tracking Roles</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" wire:click="closeAddRoleModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form wire:submit.prevent="saveDocumentRoles">
                    <div class="modal-body">
                        @if (count($availableDocumentRoutes) > 0)
                            <table class="table table-bordered table-sm">
                                <thead>
                                <tr>
                                    <th>Select</th>
                                    <th>Role Name</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($availableDocumentRoutes as $route)
                                    <tr>
                                        <td style="width: 10%; text-align: center;">
                                            <input type="checkbox" value="{{ $route->id }}" wire:model="selectedDocumentRouteIds">
                                        </td>
                                        <td>{{ $route->document_route_name }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <p>No document routes available for this user's office.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" wire:click="closeAddRoleModal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Roles</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:load', function () {
            $('#addRoleModal').on('hide.bs.modal', function () {
                Livewire.emit('closeAddRoleModal');
            });

            Livewire.on('show-add-role-modal', () => {
                $('#addRoleModal').modal('show');
            });

            Livewire.on('hide-add-role-modal', () => {
                $('#addRoleModal').modal('hide');
            });

            Livewire.on('success-message', message => {
                toastr.success(message.message);
            });
        });
    </script>
    @endpush
</div>
