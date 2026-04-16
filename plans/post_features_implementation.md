# Implementation Plan: Post Features Upgrade

## Overview
This plan outlines the steps to upgrade the "Home" posting functionality to support multiple image/video attachments, rich link previews (OpenGraph), and an emoji picker.

## 1. Database Schema Changes

### A. New Table: `post_attachments`
To support multiple files per post, we will create a dedicated table.

**Migration:** `create_post_attachments_table`
*   `id` (BigInt, PK)
*   `post_id` (BigInt, FK -> posts)
*   `file_path` (String) - Path in storage
*   `file_name` (String) - Original filename
*   `file_type` (String) - 'image' or 'video'
*   `mime_type` (String)
*   `file_size` (Integer) - Bytes
*   `timestamps`

### B. Modify Table: `posts`
**Migration:** `add_link_meta_to_posts_table`
*   Add `link_meta` (JSON, nullable) - To store scraped OpenGraph data (title, description, image, url).
*   *Optional:* Drop `file_name` column if no longer needed, or keep for backward compatibility.

## 2. Backend Logic (Laravel)

### A. Models
*   **`PostAttachment` Model**: Create model with relationship `belongsTo(Post::class)`.
*   **`Post` Model**: Add `hasMany(PostAttachment::class)` relationship. Add cast for `link_meta` => `array`.

### B. Services
*   **`LinkPreviewService`**: A dedicated service class to handle URL parsing.
    *   **Method:** `getPreview(string $url)`
    *   **Logic:**
        1.  Fetch URL using `GuzzleHttp`.
        2.  Parse HTML using `DOMDocument` or regex.
        3.  Extract `<meta property="og:title">`, `og:description`, `og:image`.
        4.  Return array/DTO.

### C. Livewire Component: `Pages\Home`
*   **Traits:** Use `WithFileUploads` for handling file inputs.
*   **Properties:**
    *   `$attachments = []`: Array to hold temporary file uploads.
    *   `$linkPreview = null`: To store preview data before saving.
*   **Methods:**
    *   `updatedPostContent()`: Regex check for URLs. If found, call `LinkPreviewService` and populate `$linkPreview`.
    *   `removeAttachment($index)`: Remove file from temp array.
    *   `removeLinkPreview()`: Clear detected link preview.
    *   `createPost()`:
        *   Save `Post` with `link_meta`.
        *   Iterate `$attachments`, store files to disk (public disk), and create `PostAttachment` records.

## 3. Frontend Implementation (Blade & JS)

### A. Post Creation Form (`home.blade.php`)
*   **Emoji Picker**:
    *   Use a library like `@joeattardi/emoji-button` (via CDN).
    *   Bind picker to a trigger button.
    *   On selection, insert emoji into `postContent` (Livewire model).
*   **File Upload UI**:
    *   Hidden `input type="file" multiple`.
    *   "Photo/Video" button triggers the hidden input.
    *   **Preview Area**: Grid showing thumbnails of selected images/videos with "X" buttons to remove.
*   **Link Preview UI**:
    *   If `$linkPreview` exists, show a dismissible card with the scraped image, title, and domain.

### B. Post Feed Display (`home.blade.php`)
*   **Attachments Display**:
    *   **Images**: Use a CSS Grid layout (like Facebook's collage) depending on count (1, 2, 3, 4+).
        *   1 image: Full width.
        *   2 images: Split 50/50.
        *   3+ images: Grid with "See more" overlay if needed.
    *   **Videos**: Render generic HTML5 `<video>` player.
*   **Link Cards**:
    *   Check if `post->link_meta` is not null.
    *   Render clickable card with OpenGraph image and text.

## 4. Workflows

### Posting Workflow
1.  User types text.
2.  **Emoji**: User clicks smiley icon, picks emoji -> appended to text.
3.  **Link**: User pastes URL -> System detects -> shows preview card below text. User can remove preview if unwanted.
4.  **Files**: User clicks Photo/Video -> selects 3 images. System shows 3 thumbnails.
5.  User clicks "Post".
6.  Backend saves Post + 3 Attachments + Link Meta.
7.  Modal closes, feed refreshes.

### Viewing Workflow
1.  Feed loads posts.
2.  Post with images renders grid.
3.  Post with link renders card.
4.  Post with emoji renders native emoji text.
