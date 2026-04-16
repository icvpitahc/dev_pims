# Bulletin Board Module

## Overview
The Bulletin Board module allows for internal communication through posts and updates. It supports social interactions such as comments and likes, fostering a collaborative environment.

## Key Components

### Models
- **Post**: Represents a news item, announcement, or update.
- **Comment**: User feedback or discussion on a post.
- **PostLike**: Tracks users who liked a specific post.
- **CommentLike**: Tracks users who liked a specific comment.

### Key Features
- **Content Sharing**: Users can create posts with titles, content, and optional file attachments (photos and videos).
- **Interaction**: 
  - **Comments**: Threaded discussions on posts.
  - **Likes**: Binary engagement (like/unlike) for both posts and comments.
- **Rich Media**:
  - **Image Gallery**: A lightbox-style gallery allows users to view attached photos in full screen with "Next" and "Previous" navigation controls.
  - **Video Support**: Attached videos can be played directly within the feed.
  - **Link Previews**: Automatically generates previews (title, description, image) for links shared in the post content.
  - **Emoji Support**: Integrated emoji picker for adding expressive content to posts.
- **User Context**: Methods like `isLikedByUser()` allow the UI to reflect the current user's interaction state.

## Relationships
- A **Post** has many **Comments** and **PostLikes**.
- A **Post** belongs to a creator (`created_by`) and updater (`updated_by`).
- **Comments** and **Likes** are linked to specific **Users**, enabling activity tracking.

## Technical Details
- **Livewire Components**: The module relies heavily on Livewire for real-time interactivity (posting, liking, commenting) without full page reloads.
- **Infinite Scroll**: Uses `IntersectionObserver` to load more posts as the user scrolls, replacing traditional pagination.
- **Modal Logic**:
  - The "Create Announcement" modal is designed with `wire:ignore` directives to ensure compatibility between Livewire's DOM updates and third-party libraries (like the Emoji Picker).
  - The Image Gallery uses a dedicated Bootstrap modal controlled by JavaScript to prevent unnecessary server round-trips for viewing images.