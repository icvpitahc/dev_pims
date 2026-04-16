<div>
    <style>
        body {
            background-color: #f0f2f5;
        }
        .card {
            border: 1px solid #ddd;
            border-radius: 12px;
        }
        .form-control-plaintext {
            cursor: pointer;
            border-radius: 2rem;
            padding: 0.75rem 1.5rem;
            background-color: #f0f2f5;
            transition: background-color 0.2s ease;
        }
        .form-control-plaintext:hover {
            background-color: #e4e6e9;
        }
        .post-card, .comment-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }
        .post-actions .btn {
            font-weight: 600;
            color: #65676b;
        }
        .post-actions .btn:hover {
            background-color: #f0f2f5;
        }
        .comment-input {
            background-color: #f0f2f5;
            border-radius: 2rem;
            border: none;
        }
        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .initials-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }
        /* Photo Grid */
        .photo-grid {
            display: grid;
            gap: 2px;
            overflow: hidden;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .photo-grid-1 { grid-template-columns: 1fr; }
        .photo-grid-2 { grid-template-columns: 1fr 1fr; }
        .photo-grid-3 { grid-template-columns: 1fr 1fr; grid-template-rows: 200px 200px; }
        .photo-grid-3 img:first-child { grid-row: span 2; height: 100%; }
        .photo-grid-4 { grid-template-columns: 1fr 1fr; grid-template-rows: 200px 200px; }
        
        .photo-item {
            position: relative;
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
        }
        /* Link Preview Card */
        .link-preview-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .link-preview-card:hover {
            background-color: #f9f9f9;
            color: inherit;
        }
        .link-preview-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: #f0f2f5;
        }
        .link-preview-content {
            padding: 12px;
            border-top: 1px solid #eee;
        }
        .link-preview-domain {
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #65676b;
            margin-bottom: 4px;
        }
        .link-preview-title {
            font-weight: 600;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .link-preview-description {
            font-size: 0.875rem;
            color: #65676b;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        /* Ensure emoji picker is above everything */
        .emoji-picker, .emoji-button__picker {
            z-index: 999999 !important;
        }
    </style>
    
    <!-- Emoji Button Library -->
    <script src="https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@3.0.3/dist/index.min.js"></script>

    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- Create Post Section -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body d-flex align-items-center">
                        <div class="initials-circle mr-3" style="background-color: hsl({{ crc32(Auth::id()) % 360 }}, 50%, 50%);">
                            {{ strtoupper(substr(Auth::user()->first_name, 0, 1) . substr(Auth::user()->last_name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1" wire:click="$emit('showPostModal')">
                            <input type="text" class="form-control-plaintext" placeholder="What's on your mind, {{ Auth::user()->first_name }}?">
                        </div>
                    </div>
                </div>

                <!-- Display Posts -->
                @forelse($posts as $post)
                    <div class="card post-card mb-4">
                        <div class="card-body">
                            <!-- Post Header -->
                            <div class="d-flex align-items-center mb-3">
                                <div class="initials-circle mr-3" style="background-color: hsl({{ crc32($post->user_created->id) % 360 }}, 50%, 50%);">
                                    {{ strtoupper(substr($post->user_created->first_name, 0, 1) . substr($post->user_created->last_name, 0, 1)) }}
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0 fw-bold">{{ $post->user_created->first_name }} {{ $post->user_created->last_name }}</h6>
                                    <small class="text-muted">{{ $post->created_at->diffForHumans() }} · {{ $post->user_created->division->division_name }}</small>
                                </div>
                            </div>

                            <!-- Post Content -->
                            <h5 class="mb-3">{{ $post->title }}</h5>
                            <p style="white-space: pre-wrap; word-wrap: break-word;">{{ $post->content }}</p>

                            <!-- Attachments -->
                            @if($post->attachments->count() > 0)
                                @php
                                    $images = $post->attachments->where('file_type', 'image');
                                    $videos = $post->attachments->where('file_type', 'video');
                                    $count = $images->count();
                                    $gridClass = $count >= 4 ? 'photo-grid-4' : ($count === 3 ? 'photo-grid-3' : ($count === 2 ? 'photo-grid-2' : 'photo-grid-1'));
                                    $allImageUrls = $images->map(function($img) { return asset('storage/' . $img->file_path); })->values()->all();
                                @endphp

                                @if($count > 0)
                                    <div class="photo-grid {{ $gridClass }}">
                                        @foreach($images->take(4) as $index => $img)
                                            <img src="{{ asset('storage/' . $img->file_path) }}" class="photo-item" alt="Attachment" onclick="showImagePreview({{ $index }}, {{ json_encode($allImageUrls) }})">
                                        @endforeach
                                    </div>
                                @endif

                                @foreach($videos as $video)
                                    <div class="mb-3">
                                        <video controls class="w-100 rounded">
                                            <source src="{{ asset('storage/' . $video->file_path) }}" type="{{ $video->mime_type }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @endforeach
                            @endif

                            <!-- Link Preview -->
                            @if($post->link_meta)
                                <a href="{{ $post->link_meta['url'] }}" target="_blank" class="link-preview-card">
                                    @if(!empty($post->link_meta['image']))
                                        <img src="{{ $post->link_meta['image'] }}" class="link-preview-image" alt="Link Preview">
                                    @endif
                                    <div class="link-preview-content">
                                        <div class="link-preview-domain">{{ parse_url($post->link_meta['url'], PHP_URL_HOST) }}</div>
                                        <div class="link-preview-title">{{ $post->link_meta['title'] }}</div>
                                        <div class="link-preview-description">{{ $post->link_meta['description'] }}</div>
                                    </div>
                                </a>
                            @endif

                            <!-- Post Stats -->
                            <div class="d-flex justify-content-between text-muted mb-2">
                                <div>
                                    @if($post->likes->count() > 0)
                                        <i class="fas fa-thumbs-up text-primary"></i>
                                        {{ $post->likes->count() }}
                                    @endif
                                </div>
                                <div>
                                    {{ $post->comments->count() }} comments
                                </div>
                            </div>
                            <hr class="my-1">

                            <!-- Post Actions -->
                            <div class="d-flex justify-content-around post-actions">
                                <button type="button" class="btn btn-link text-decoration-none w-100 {{ $post->isLikedByUser() ? 'text-primary' : 'text-muted' }}" wire:click="likePost({{ $post->id }})">
                                    <i class="far fa-thumbs-up me-2"></i> Like
                                </button>
                                <button type="button" class="btn btn-link text-decoration-none text-muted w-100">
                                    <i class="far fa-comment me-2"></i> Comment
                                </button>
                            </div>
                            <hr class="my-1">

                            <!-- Comments Section -->
                            @foreach($post->comments as $comment)
                                <div class="d-flex mt-3">
                                    <div class="initials-circle mr-3" style="background-color: hsl({{ crc32($comment->user_created->id) % 360 }}, 40%, 60%); width:32px; height:32px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($comment->user_created->first_name, 0, 1) . substr($comment->user_created->last_name, 0, 1)) }}
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="bg-light p-2 rounded">
                                            <div class="d-flex justify-content-between">
                                                <span class="fw-bold">{{ $comment->user_created->first_name }} {{ $comment->user_created->last_name }}</span>
                                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-1">{{ $comment->content }}</p>
                                        </div>
                                        <div class="small ps-2">
                                            <a href="#" class="text-muted text-decoration-none {{ $comment->isLikedByUser() ? 'text-primary fw-bold' : '' }}" wire:click.prevent="likeComment({{ $comment->id }})">Like</a>
                                            @if($comment->likes->count() > 0)
                                                <span class="text-muted ms-1">· {{ $comment->likes->count() }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <!-- Add Comment -->
                            <div class="d-flex align-items-center mt-3">
                                <div class="initials-circle mr-3" style="background-color: hsl({{ crc32(Auth::id()) % 360 }}, 40%, 60%); width:32px; height:32px; font-size: 0.8rem;">
                                    {{ strtoupper(substr(Auth::user()->first_name, 0, 1) . substr(Auth::user()->last_name, 0, 1)) }}
                                </div>
                                <div class="input-group ms-3">
                                    <input type="text" class="form-control comment-input" placeholder="Write a comment..." wire:model.defer="newComment.{{ $post->id }}" wire:keydown.enter="addComment({{ $post->id }})">
                                    <button class="btn btn-link" wire:click="addComment({{ $post->id }})"><i class="fas fa-paper-plane"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card text-center">
                        <div class="card-body">
                            <p class="mb-0">No announcements yet. Be the first to post!</p>
                        </div>
                    </div>
                @endforelse

                @if(count($posts) < $totalPosts)
                    <div x-data="{
                        observe () {
                            let observer = new IntersectionObserver((entries) => {
                                entries.forEach(entry => {
                                    if (entry.isIntersecting) {
                                        @this.call('loadMore')
                                    }
                                })
                            }, {
                                root: null
                            })
                            observer.observe(this.$el)
                        }
                    }" x-init="observe"></div>
                @endif

                <div wire:loading wire:target="loadMore" class="text-center">
                    Loading more posts...
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Creating Post -->
    <div class="modal fade" id="postModal" tabindex="-1" aria-labelledby="postModalLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                <div class="modal-header border-bottom-0 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold flex-grow-1 text-center pl-4" id="postModalLabel">Create Announcement</h5>
                    <button type="button" class="close p-3" data-dismiss="modal" aria-label="Close" onclick="$('#postModal').modal('hide')" style="font-size: 2rem; font-weight: 300;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pt-2">
                    <div class="d-flex align-items-center mb-4">
                        <div class="initials-circle mr-3 shadow-sm" style="background-color: hsl({{ crc32(Auth::id()) % 360 }}, 50%, 50%); width: 45px; height: 45px; font-size: 1.1rem;">
                            {{ strtoupper(substr(Auth::user()->first_name, 0, 1) . substr(Auth::user()->last_name, 0, 1)) }}
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-0 fw-bold text-dark">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h6>
                            <span class="badge badge-light text-muted border px-2 py-1 mt-1 rounded-pill"><i class="fas fa-globe-americas me-1"></i> Public</span>
                        </div>
                    </div>

                    <input type="text" class="form-control border-0 fs-5 fw-bold px-0 mb-2 shadow-none" style="background: transparent;" placeholder="Title (Optional)" wire:model.defer="postTitle">
                    
                    <div id="emoji-wrapper" class="position-relative" wire:ignore>
                        <textarea id="postContentArea" class="form-control border-0 px-0 shadow-none" style="resize: none; font-size: 1.1rem; background: transparent;" rows="6" placeholder="What's on your mind, {{ Auth::user()->first_name }}?" wire:model.debounce.500ms="postContent"></textarea>
                        
                        <!-- Emoji Trigger -->
                        <button type="button" id="emoji-trigger" class="btn btn-link text-decoration-none position-absolute" style="bottom: 0; right: 0; font-size: 1.5rem;">
                            😊
                        </button>
                    </div>

                    <!-- Reactive Area using Alpine.js inside wire:ignore -->
                    <!-- Preview Area -->
                    <div id="preview-area">
                        @if($linkPreview)
                            <div class="position-relative mb-3">
                                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" style="z-index: 10; background-color: white;" wire:click="removeLinkPreview"></button>
                                <div class="link-preview-card">
                                    @if(!empty($linkPreview['image']))
                                        <img src="{{ $linkPreview['image'] }}" class="link-preview-image" style="height: 150px;" alt="Preview">
                                    @endif
                                    <div class="link-preview-content">
                                        <div class="link-preview-domain">{{ parse_url($linkPreview['url'], PHP_URL_HOST) }}</div>
                                        <div class="link-preview-title">{{ $linkPreview['title'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($attachments)
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach($attachments as $index => $file)
                                    <div class="position-relative" style="width: 100px; height: 100px;">
                                        @if(str_starts_with($file->getMimeType(), 'image'))
                                            <img src="{{ $file->temporaryUrl() }}" class="w-100 h-100 object-fit-cover rounded border">
                                        @else
                                            <div class="w-100 h-100 bg-dark text-white d-flex align-items-center justify-content-center rounded">Video</div>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0" style="width: 20px; height: 20px; line-height: 1;" wire:click="removeAttachment({{ $index }})">&times;</button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="border rounded-pill px-3 py-2 d-flex justify-content-between align-items-center mb-3 mt-3 shadow-sm">
                        <span class="fw-bold text-muted small ms-2">Add to your post</span>
                        <div class="d-flex gap-2">
                            <button class="btn btn-light rounded-circle text-success shadow-none" style="width: 40px; height: 40px;" onclick="document.getElementById('fileInput').click()" title="Photo/Video">
                                <i class="fas fa-photo-video fa-lg"></i>
                            </button>
                            <!-- Hidden File Input -->
                            <input type="file" id="fileInput" class="d-none" wire:model="attachments" multiple accept="image/*,video/*">
                        </div>
                    </div>
                    @error('attachments.*') <div class="text-danger small mb-2 ms-1">{{ $message }}</div> @enderror
                    @error('attachments') <div class="text-danger small mb-2 ms-1">{{ $message }}</div> @enderror

                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-primary w-100 rounded-pill fw-bold py-2" wire:click="createPost" wire:loading.attr="disabled">
                        Post
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 90vw;">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <div class="modal-body p-0 text-center position-relative">
                    <button type="button" class="close text-white" aria-label="Close" onclick="$('#imagePreviewModal').modal('hide')" style="position: absolute; top: 15px; right: 25px; z-index: 1080; font-size: 3.5rem; font-weight: 300; opacity: 0.8; text-shadow: 0 2px 5px rgba(0,0,0,0.5); outline: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    
                    <div class="d-flex align-items-center justify-content-center" style="height: 90vh;">
                        <button class="btn btn-link text-white position-absolute start-0" onclick="navigateImage(-1)" style="z-index: 1070; font-size: 2rem; text-decoration: none;">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        
                        <img id="previewImage" src="" class="img-fluid rounded" style="max-height: 90vh; max-width: 85vw; object-fit: contain;" alt="Full size preview">
                        
                        <button class="btn btn-link text-white position-absolute end-0" onclick="navigateImage(1)" style="z-index: 1070; font-size: 2rem; text-decoration: none;">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:load', function () {
            const hideModal = () => {
                // Try jQuery first (AdminLTE 3 / Bootstrap 4 standard)
                if (typeof $ !== 'undefined' && typeof $.fn.modal !== 'undefined') {
                    $('#postModal').modal('hide');
                }
                
                // Fallback for Vanilla JS / Bootstrap 5
                const modalEl = document.getElementById('postModal');
                if (modalEl) {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        if (modal) modal.hide();
                    }
                    
                    // Direct DOM manipulation fallback
                    modalEl.classList.remove('show');
                    modalEl.style.display = 'none';
                    modalEl.setAttribute('aria-hidden', 'true');
                }

                // Global cleanup
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => backdrop.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            };

            Livewire.on('showPostModal', () => {
                if (typeof $ !== 'undefined' && typeof $.fn.modal !== 'undefined') {
                    $('#postModal').modal('show');
                } else {
                    const modalEl = document.getElementById('postModal');
                    if (modalEl && typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                        if (modal) modal.show();
                    }
                }
            });

            Livewire.on('postCreated', () => {
                hideModal();
            });

            window.addEventListener('post-created', () => {
                hideModal();
                // Clear fields manually since modal is wire:ignored
                const titleInput = document.querySelector('#postModal input[wire\\:model\\.defer="postTitle"]');
                const contentArea = document.querySelector('#postContentArea');
                if (titleInput) titleInput.value = '';
                if (contentArea) {
                    contentArea.value = '';
                    contentArea.dispatchEvent(new Event('input'));
                }
            });

            // Emoji Picker
            const picker = new EmojiButton({
                position: 'bottom-start',
                zIndex: 9999,
                autoHide: false,
                rootElement: document.getElementById('emoji-wrapper')
            });

            picker.on('emoji', emoji => {
                const textarea = document.querySelector('#postContentArea');
                if (textarea) {
                    textarea.value += emoji;
                    textarea.dispatchEvent(new Event('input'));
                }
            });

            $(document).on('click', '#emoji-trigger', function() {
                picker.togglePicker(this);
            });

        });

        let currentImageIndex = 0;
        let currentImages = [];

        function showImagePreview(index, images) {
            currentImageIndex = index;
            currentImages = images;
            updatePreviewImage();

            const modalEl = document.getElementById('imagePreviewModal');
            
            // Try jQuery first (consistent with project)
            if (typeof $ !== 'undefined' && typeof $.fn.modal !== 'undefined') {
                $('#imagePreviewModal').modal('show');
            } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.show();
            }
        }

        function navigateImage(direction) {
            currentImageIndex += direction;
            if (currentImageIndex < 0) currentImageIndex = currentImages.length - 1;
            if (currentImageIndex >= currentImages.length) currentImageIndex = 0;
            updatePreviewImage();
        }

        function updatePreviewImage() {
            const imgEl = document.getElementById('previewImage');
            if (imgEl && currentImages.length > 0) {
                imgEl.src = currentImages[currentImageIndex];
            }
        }
    </script>
    @endpush
</div>
