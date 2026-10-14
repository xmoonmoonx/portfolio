<?php
declare(strict_types=1);

/*
@HEADER_START
Module: public/index.php
Role: HTTP front controller

Purpose:
- Bootstraps application and dispatches request to appropriate handler

Primary responsibilities:
- Load Composer autoloader
- Initialize PDO connection
- Initialize services (Translator, AuthService, Slugger, BlacklistService, SanitizationService)
- Initialize Twig environment with translation function
- Initialize repositories (Post, User, Comment, Blacklist)
- Extract route from request URI
- Dispatch to matching handler
- Render response

Inputs:
- HTTP request — browser — $_SERVER['REQUEST_URI']

Outputs:
- HTML response — browser — via echo

Side effects:
- session (auth)
- cookies (locale, last_visited)

Dependencies:
- Internal: config/database.php, App\Service\*, App\Infrastructure\*
- External: Twig, Composer autoloader
@HEADER_END
*/

// ── Bootstrap ───────────────────────────────────────────────
require_once __DIR__ . '/../vendor/autoload.php';

use App\Service\Translator;
use App\Service\AuthService;
use App\Service\Slugger;
use App\Service\BlacklistService;
use App\Service\SanitizationService;
use App\Domain\Post;
use App\Domain\PostStatus;
use App\Domain\Comment;
use App\Infrastructure\PostRepository;
use App\Infrastructure\UserRepository;
use App\Infrastructure\CommentRepository;
use App\Infrastructure\BlacklistRepository;

$pdo = require __DIR__ . '/../config/database.php';

$postRepository = new PostRepository($pdo);
$userRepository = new UserRepository($pdo);
$commentRepository = new CommentRepository($pdo);
$blacklistRepository = new BlacklistRepository($pdo);

$authService = new AuthService($userRepository);
$slugger = new Slugger($postRepository);
$blacklistService = new BlacklistService($blacklistRepository);
$sanitizationService = new SanitizationService();

// ── i18n ────────────────────────────────────────────────────
$locale = $_COOKIE['locale'] ?? 'en';
$allowedLocales = ['en', 'nl', 'es'];
if (!in_array($locale, $allowedLocales, true)) {
    $locale = 'en';
}

$translator = new Translator(
    translationsPath: __DIR__ . '/../translations',
    locale: $locale,
);

// ── Auth ────────────────────────────────────────────────────
$currentUser = $authService->currentUser();

// ── Last visited cookie ──────────────────────────────────────
$lastVisited = $_COOKIE['last_visited'] ?? null;
setcookie('last_visited', date('Y-m-d H:i:s'), [
    'expires' => time() + 365 * 24 * 60 * 60,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// ── Twig ────────────────────────────────────────────────────
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false,
    'debug' => true,
    'strict_variables' => true,
    'autoescape' => 'html',
]);

$twig->addFunction(new \Twig\TwigFunction('t', function (string $key, array $params = []) use ($translator): string {
    return $translator->t($key, $params);
}));

$twig->addGlobal('locale', $locale);
$twig->addGlobal('availableLocales', $allowedLocales);
$twig->addGlobal('basePath', '/REA-Kevin/PHP/25-eindopdracht-php/public');
$twig->addGlobal('currentUser', $currentUser);
$twig->addGlobal('lastVisited', $lastVisited);

// ── Routing ─────────────────────────────────────────────────
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$basePath = '/REA-Kevin/PHP/25-eindopdracht-php/public';
if (str_starts_with($uri, $basePath)) {
    $route = substr($uri, strlen($basePath)) ?: '/';
} else {
    $route = $uri;
}
$route = rtrim($route, '/') ?: '/';

// ── Language switch ─────────────────────────────────────────
if ($route === '/lang' && isset($_GET['locale'])) {
    $newLocale = $_GET['locale'];
    if (in_array($newLocale, $allowedLocales, true)) {
        setcookie('locale', $newLocale, [
            'expires' => time() + 365 * 24 * 60 * 60,
            'path' => '/',
            'samesite' => 'Lax',
        ]);
    }
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? $basePath . '/'));
    exit;
}

// ── Helper: require login ───────────────────────────────────
$requireLogin = function () use ($currentUser, $basePath): void {
    if (!$currentUser) {
        header('Location: ' . $basePath . '/login');
        exit;
    }
};

// ── Helper: render post page with comments ──────────────────
$renderPostPage = function (Post $post, array $extraVars = []) use (
    $twig, $translator, $userRepository, $commentRepository
): void {
    $author = $userRepository->findById($post->getAuthorId());
    $comments = $commentRepository->findByPostId($post->getId());

    echo $twig->render('post.html.twig', array_merge([
        'pageTitle' => $post->getTitle(),
        'post'      => $post,
        'author'    => $author,
        'comments'  => $comments,
    ], $extraVars));
};

// ── Dispatch ────────────────────────────────────────────────
$postsPerPage = 5;

switch (true) {
    // ── Login ───────────────────────────────────────────────
    case $route === '/login' && $method === 'GET':
        if ($currentUser) {
            header('Location: ' . $basePath . '/');
            exit;
        }
        echo $twig->render('login.html.twig', [
            'pageTitle' => $translator->t('auth.login'),
            'error' => false,
        ]);
        break;

    case $route === '/login' && $method === 'POST':
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $authService->login($username, $password);

        if ($user) {
            header('Location: ' . $basePath . '/');
            exit;
        }

        echo $twig->render('login.html.twig', [
            'pageTitle' => $translator->t('auth.login'),
            'error' => true,
        ]);
        break;

    // ── Logout ──────────────────────────────────────────────
    case $route === '/logout':
        $authService->logout();
        header('Location: ' . $basePath . '/');
        exit;

    // ── Create post ─────────────────────────────────────────
    case $route === '/new' && $method === 'GET':
        $requireLogin();
        echo $twig->render('post-form.html.twig', [
            'pageTitle' => $translator->t('post.create'),
            'post' => null,
        ]);
        break;

    case $route === '/new' && $method === 'POST':
        $requireLogin();
        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $status = $_POST['status'] ?? 'DRAFT';

        $errors = [];
        if ($title === '') {
            $errors[] = $translator->t('post.title_label') . ' is required.';
        }
        if ($content === '') {
            $errors[] = $translator->t('post.content_label') . ' is required.';
        }

        // Blacklist check on title
        $titleHits = $blacklistService->check($title);
        if ($titleHits) {
            $errors[] = $translator->t('error.blacklist_title', ['words' => implode(', ', $titleHits)]);
        }

        // Blacklist check on content (strip HTML for checking)
        $contentHits = $blacklistService->check(strip_tags($content));
        if ($contentHits) {
            $errors[] = $translator->t('error.blacklist', ['words' => implode(', ', $contentHits)]);
        }

        if ($errors) {
            echo $twig->render('post-form.html.twig', [
                'pageTitle' => $translator->t('post.create'),
                'post' => null,
                'errors' => $errors,
                'title' => $title,
                'content' => $content,
                'status' => $status,
            ]);
            break;
        }

        $content = $sanitizationService->sanitize($content);

        $slug = $slugger->slugify($title);
        $post = new Post(
            id: 0,
            authorId: $currentUser->getId(),
            title: $title,
            slug: $slug,
            content: $content,
            publishedAt: new \DateTimeImmutable(),
            updatedAt: null,
            status: PostStatus::from($status),
        );

        $postRepository->save($post);
        if ($status === 'PUBLISHED') {
            header('Location: ' . $basePath . '/' . $slug);
        } else {
            header('Location: ' . $basePath . '/');
        }
        exit;

    // ── Edit post ───────────────────────────────────────────
    case str_starts_with($route, '/edit/') && $method === 'GET':
        $requireLogin();
        $slug = substr($route, 6);
        $post = $postRepository->findBySlug($slug);

        if (!$post || $post->getAuthorId() !== $currentUser->getId()) {
            http_response_code(403);
            echo $twig->render('403.html.twig', [
                'pageTitle' => $translator->t('error.403.title'),
            ]);
            break;
        }

        echo $twig->render('post-form.html.twig', [
            'pageTitle' => $translator->t('post.edit_title'),
            'post' => $post,
        ]);
        break;

    case str_starts_with($route, '/edit/') && $method === 'POST':
        $requireLogin();
        $slug = substr($route, 6);
        $post = $postRepository->findBySlug($slug);

        if (!$post || $post->getAuthorId() !== $currentUser->getId()) {
            http_response_code(403);
            echo $twig->render('403.html.twig', [
                'pageTitle' => $translator->t('error.403.title'),
            ]);
            break;
        }

        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $status = $_POST['status'] ?? 'DRAFT';

        $errors = [];
        if ($title === '') {
            $errors[] = $translator->t('post.title_label') . ' is required.';
        }
        if ($content === '') {
            $errors[] = $translator->t('post.content_label') . ' is required.';
        }

        // Blacklist check on title
        $titleHits = $blacklistService->check($title);
        if ($titleHits) {
            $errors[] = $translator->t('error.blacklist_title', ['words' => implode(', ', $titleHits)]);
        }

        // Blacklist check on content
        $contentHits = $blacklistService->check(strip_tags($content));
        if ($contentHits) {
            $errors[] = $translator->t('error.blacklist', ['words' => implode(', ', $contentHits)]);
        }

        if ($errors) {
            echo $twig->render('post-form.html.twig', [
                'pageTitle' => $translator->t('post.edit_title'),
                'post' => $post,
                'errors' => $errors,
                'title' => $title,
                'content' => $content,
                'status' => $status,
            ]);
            break;
        }

        $content = $sanitizationService->sanitize($content);

        $updatedPost = new Post(
            id: $post->getId(),
            authorId: $post->getAuthorId(),
            title: $title,
            slug: $post->getSlug(),
            content: $content,
            publishedAt: $post->getPublishedAt(),
            updatedAt: new \DateTimeImmutable(),
            status: PostStatus::from($status),
        );

        $postRepository->save($updatedPost);
        header('Location: ' . $basePath . '/' . $post->getSlug());
        exit;

    // ── Delete post ─────────────────────────────────────────
    case str_starts_with($route, '/delete/') && !str_starts_with($route, '/delete-comment/'):
        $requireLogin();
        $slug = substr($route, 8);
        $post = $postRepository->findBySlug($slug);

        if (!$post || $post->getAuthorId() !== $currentUser->getId()) {
            http_response_code(403);
            echo $twig->render('403.html.twig', [
                'pageTitle' => $translator->t('error.403.title'),
            ]);
            break;
        }

        $postRepository->delete($post->getId());
        header('Location: ' . $basePath . '/');
        exit;

    // ── Post comment ────────────────────────────────────────
    case preg_match('#^/comment/(.+)$#', $route, $m) === 1 && $method === 'POST':
        $slug = $m[1];
        $post = $postRepository->findBySlug($slug);

        if (!$post || !$post->isPublished()) {
            http_response_code(404);
            echo $twig->render('404.html.twig', [
                'pageTitle' => $translator->t('error.404.title'),
            ]);
            break;
        }

        $commentContent = trim($_POST['content'] ?? '');
        $visitorName = $currentUser ? null : trim($_POST['visitor_name'] ?? '');

        $errors = [];
        if ($commentContent === '') {
            $errors[] = $translator->t('comment.write') . ' is required.';
        }
        if (!$currentUser && ($visitorName === null || $visitorName === '')) {
            $errors[] = $translator->t('comment.name') . ' is required.';
        }

        // Blacklist check on comment content
        $contentHits = $blacklistService->check($commentContent);
        if ($contentHits) {
            $errors[] = $translator->t('error.blacklist', ['words' => implode(', ', $contentHits)]);
        }

        // Blacklist check on visitor name
        if ($visitorName) {
            $nameHits = $blacklistService->check($visitorName);
            if ($nameHits) {
                $errors[] = $translator->t('error.blacklist', ['words' => implode(', ', $nameHits)]);
            }
        }

        if ($errors) {
            $renderPostPage($post, [
                'commentErrors' => $errors,
                'commentContent' => $commentContent,
                'commentName' => $visitorName ?? '',
            ]);
            break;
        }

        $commentContent = $sanitizationService->sanitizeComment($commentContent);

        $comment = new Comment(
            id: 0,
            postId: $post->getId(),
            parentCommentId: null,
            createdByUserId: $currentUser?->getId(),
            visitorName: $visitorName,
            content: $commentContent,
            ipAddress: $_SERVER['REMOTE_ADDR'] ?? null,
            createdAt: new \DateTimeImmutable(),
        );

        $commentRepository->save($comment);
        header('Location: ' . $basePath . '/' . $slug . '#comments');
        exit;

    // ── Delete comment (moderation) ─────────────────────────
    case preg_match('#^/delete-comment/(\d+)$#', $route, $m) === 1 && $method === 'GET':
        $requireLogin();
        $commentId = (int) $m[1];
        $comment = $commentRepository->findById($commentId);

        if (!$comment || $comment->isDeleted()) {
            http_response_code(404);
            echo $twig->render('404.html.twig', [
                'pageTitle' => $translator->t('error.404.title'),
            ]);
            break;
        }

        $post = $postRepository->findById($comment->getPostId());
        $authorName = $comment->getVisitorName();
        if ($comment->getCreatedByUserId()) {
            $commentAuthor = $userRepository->findById($comment->getCreatedByUserId());
            $authorName = $commentAuthor ? $commentAuthor->getDisplayName() : 'Unknown';
        }

        echo $twig->render('delete-comment.html.twig', [
            'pageTitle' => $translator->t('comment.delete_title'),
            'comment' => $comment,
            'authorName' => $authorName,
            'postSlug' => $post ? $post->getSlug() : '',
        ]);
        break;

    case preg_match('#^/delete-comment/(\d+)$#', $route, $m) === 1 && $method === 'POST':
        $requireLogin();
        $commentId = (int) $m[1];
        $comment = $commentRepository->findById($commentId);

        if (!$comment || $comment->isDeleted()) {
            http_response_code(404);
            echo $twig->render('404.html.twig', [
                'pageTitle' => $translator->t('error.404.title'),
            ]);
            break;
        }

        $reason = trim($_POST['reason'] ?? '');
        if ($reason === '') {
            $reason = 'No reason provided';
        }

        $commentRepository->softDelete($commentId, $currentUser->getId(), $reason);

        $post = $postRepository->findById($comment->getPostId());
        header('Location: ' . $basePath . '/' . ($post ? $post->getSlug() : '') . '#comments');
        exit;

    // ── Search ─────────────────────────────────────────────
    case $route === '/search':
        $query = trim($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $offset = ($page - 1) * $postsPerPage;

        if ($query === '') {
            header('Location: ' . $basePath . '/');
            exit;
        }

        $posts = $postRepository->search($query, $postsPerPage, $offset);
        $totalPosts = $postRepository->countSearch($query);
        $totalPages = (int) ceil($totalPosts / $postsPerPage);

        echo $twig->render('index.html.twig', [
            'pageTitle'  => $translator->t('search.results_for') . ': ' . $query,
            'posts'      => $posts,
            'page'       => $page,
            'totalPages' => $totalPages,
            'sort'       => 'new',
            'query'      => $query,
            'isSearch'   => true,
        ]);
        break;

    // ── Homepage (post listing) ─────────────────────────────
    case $route === '/':
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $sort = $_GET['sort'] ?? 'new';
        $offset = ($page - 1) * $postsPerPage;

        $posts = $postRepository->listPublished($postsPerPage, $offset, $sort);
        $totalPosts = $postRepository->countPublished();
        $totalPages = (int) ceil($totalPosts / $postsPerPage);

        echo $twig->render('index.html.twig', [
            'pageTitle'  => $translator->t('index.title'),
            'posts'      => $posts,
            'page'       => $page,
            'totalPages' => $totalPages,
            'sort'       => $sort,
        ]);
        break;

    // ── Single post by slug ─────────────────────────────────
    default:
        $slug = ltrim($route, '/');
        $post = $postRepository->findBySlug($slug);

        if ($post && $post->isPublished()) {
            $renderPostPage($post);
        } else {
            http_response_code(404);
            echo $twig->render('404.html.twig', [
                'pageTitle' => $translator->t('error.404.title'),
            ]);
        }
        break;
}
