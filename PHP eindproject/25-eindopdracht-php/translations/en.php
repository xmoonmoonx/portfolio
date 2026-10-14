<?php
declare(strict_types=1);

return [
    // ── Navigation ──────────────────────────────────────────
    'nav.home'          => 'Home',
    'nav.login'         => 'Log in',
    'nav.logout'        => 'Log out',
    'nav.new_post'      => 'New post',

    // ── Site identity ──────────────────────────────────────────
    'site.title'        => 'Blog',

    // ── Index ───────────────────────────────────────────────
    'index.title'       => 'Latest posts',
    'index.welcome'     => 'Welcome to the blog. Posts will appear here soon.',
    'index.read_more'   => 'Read more',

    // ── Post ────────────────────────────────────────────────
    'post.by'           => 'By',
    'post.published_on' => 'Published on',
    'post.updated_on'   => 'Updated on',
    'post.edit'         => 'Edit',
    'post.delete'       => 'Delete',

    // ── Comments ────────────────────────────────────────────
    'comment.title'     => 'Comments',
    'comment.write'     => 'Write a comment',
    'comment.submit'    => 'Submit',
    'comment.name'      => 'Your name',
    'comment.reply'     => 'Reply',
    'comment.deleted'   => 'This comment has been removed.',
    'comment.deleted_reason' => 'This comment has been removed: %reason%.',

    // ── Auth ────────────────────────────────────────────────
    'auth.username'     => 'Username',
    'auth.password'     => 'Password',
    'auth.login'        => 'Log in',
    'auth.error'        => 'Invalid username or password.',

    // ── Search ──────────────────────────────────────────────
    'search.title'      => 'Search',
    'search.placeholder'=> 'Search by title, author, or content…',
    'search.submit'     => 'Search',
    'search.no_results' => 'No results found.',
    'search.results_for'=> 'Results for',

    // ── Sort ────────────────────────────────────────────────
    'sort.newest'       => 'Newest first',
    'sort.oldest'       => 'Oldest first',
    'sort.author_az'    => 'Author A–Z',
    'sort.author_za'    => 'Author Z–A',

    // ── Post form ────────────────────────────────────────────
    'post.create'       => 'Create post',
    'post.edit_title'   => 'Edit post',
    'post.title_label'  => 'Title',
    'post.content_label'=> 'Content',
    'post.status_label' => 'Status',
    'post.status_draft' => 'Draft',
    'post.status_published' => 'Published',
    'post.save'         => 'Save',
    'post.confirm_delete' => 'Are you sure you want to delete this post?',
    'post.deleted'      => 'Post deleted.',

    // ── Comment moderation ───────────────────────────────────
    'comment.delete_title'  => 'Delete comment',
    'comment.reason_label'  => 'Reason for deletion',
    'comment.confirm_delete'=> 'Delete this comment',
    'comment.no_comments'   => 'No comments yet. Be the first!',
    'comment.login_to_moderate' => 'Log in to moderate comments.',
    'comment.post_as_visitor' => 'Posting as visitor',
    'comment.post_as_user'  => 'Posting as',

    // ── Blacklist ────────────────────────────────────────────
    'error.blacklist'       => 'Your text contains a prohibited word: %words%.',
    'error.blacklist_title' => 'Your title contains a prohibited word: %words%.',

    // ── Errors ──────────────────────────────────────────────
    'error.403.title'   => '403 — Forbidden',
    'error.403.message' => 'You do not have permission to access this page.',
    'error.403.back'    => 'Back to home',
    'error.404.title'   => '404 — Not found',
    'error.404.message' => 'The page you are looking for does not exist.',
    'error.404.back'    => 'Back to home',

    // ── Footer ──────────────────────────────────────────────
    'footer.copyright'  => '© %year% Kevin van Dijk',

    // ── Last visited ────────────────────────────────────────
    'last_visit'        => 'Last visited: %datetime%',
    'last_visit.first'  => 'Welcome! This is your first visit.',
];
