<?php

namespace App\Http\Livewire\Pages;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Post;
use App\Models\Comment;
use App\Models\PostLike;
use App\Models\CommentLike;
use App\Models\PostAttachment;
use App\Models\Notification;
use App\Services\LinkPreviewService;
use Illuminate\Support\Facades\Auth;

class Home extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $postTitle;
    public $postContent;
    public $attachments = [];
    public $linkPreview = null;
    public $newComment = [];
    public $perPage = 10;
    public $totalPosts;

    protected $listeners = ['showPostModal'];

    public function showPostModal()
    {
        $this->dispatchBrowserEvent('openPostModal');
    }

    public function likePost($postId)
    {
        $post = Post::findOrFail($postId);
        $existingLike = PostLike::where('post_id', $postId)->where('user_id', Auth::id())->first();

        if ($existingLike) {
            // Unlike the post
            $existingLike->delete();
        } else {
            // Like the post
            PostLike::create([
                'post_id' => $postId,
                'user_id' => Auth::id(),
            ]);
            Post::where('id', $postId)->update(['updated_at' => now()]);
        }
    }

    public function likeComment($commentId)
    {
        $comment = CommentLike::where('comment_id', $commentId)->where('user_id', Auth::id())->first();

        if ($comment) {
            $comment->delete(); // Unlike
        } else {
            CommentLike::create([
                'comment_id' => $commentId,
                'user_id' => Auth::id(),
            ]);

            
        }
    }

    public function updatedPostContent($value)
    {
        // Simple regex for URL
        $pattern = '/\b(?:https?:\/\/|www\.)\S+\b/i';
        if (preg_match($pattern, $value, $matches)) {
            $url = $matches[0];
            if (!str_starts_with($url, 'http')) {
                $url = 'http://' . $url;
            }
            
            if (!$this->linkPreview || $this->linkPreview['url'] !== $url) {
                $service = new LinkPreviewService();
                $this->linkPreview = $service->getPreview($url);
            }
        } else {
            $this->linkPreview = null;
        }
    }

    public function removeAttachment($index)
    {
        array_splice($this->attachments, $index, 1);
    }

    public function removeLinkPreview()
    {
        $this->linkPreview = null;
    }

    public function updatedAttachments()
    {
        $this->validateOnly('attachments.*', [
            'attachments.*' => 'nullable|file|max:102400', // 100MB max per file
        ]);
    }

    public function createPost()
    {
        $this->validate([
            'postTitle' => 'required|max:255',
            'postContent' => 'required',
            'attachments.*' => 'nullable|file|max:102400', // 100MB max per file
        ]);

        $postData = [
            'created_by' => Auth::id(),
            'title' => $this->postTitle,
            'content' => $this->postContent,
        ];

        if ($this->linkPreview) {
            $postData['link_meta'] = $this->linkPreview;
        }

        $post = Post::create($postData);

        foreach ($this->attachments as $file) {
            $path = $file->store('post-attachments', 'public');
            
            PostAttachment::create([
                'post_id' => $post->id,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => str_starts_with($file->getMimeType(), 'image') ? 'image' : 'video',
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        // Notify all users except the author
        $users = \App\Models\User::where('id', '!=', Auth::id())->get();
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'new_post',
                'data' => [
                    'post_id' => $post->id,
                    'post_title' => $post->title,
                    'author_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                ],
            ]);
        }

        $this->reset(['postTitle', 'postContent', 'attachments', 'linkPreview']);
        $this->dispatch('postCreated');
        $this->dispatchBrowserEvent('post-created');
    }

    public function addComment($postId)
    {
        $this->validate([
            "newComment.$postId" => 'required|string|max:500',
        ]);

        $comment = Comment::create([
            'post_id' => $postId,
            'created_by' => Auth::id(),
            'content' => $this->newComment[$postId],
        ]);

        $post = Post::find($postId);
        if ($post->created_by !== Auth::id()) {
            Notification::create([
                'user_id' => $post->created_by,
                'type' => 'new_comment',
                'data' => [
                    'post_id' => $post->id,
                    'post_title' => $post->title,
                    'commenter_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                ],
            ]);
        }

        Post::where('id', $postId)->update(['updated_at' => now()]);

        // Clear the input field
        $this->newComment[$postId] = '';

        // Refresh post data
        $this->dispatch('commentAdded');
    }

    public function loadMore()
    {
        $this->perPage += 10;
    }
    
    public function render()
    {
        $this->totalPosts = Post::count();
        return view('livewire.pages.home', [
            'posts' => Post::with(['user_created', 'likes', 'comments.likes', 'attachments'])->orderBy('updated_at', 'desc')->paginate($this->perPage),
        ]);
    }
}
