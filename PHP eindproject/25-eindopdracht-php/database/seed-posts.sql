-- seed-posts.sql
-- Sample blog posts for development.
-- Run after seed.sql.
--
-- Usage: mysql -u root blog < database/seed-posts.sql

INSERT INTO posts (author_id, title, slug, content, status, published_at) VALUES
(1, 'Welcome to the Blog',
 'welcome-to-the-blog',
 '<p>This is the very first post on our blog. We are excited to share our thoughts, ideas, and stories with you. Stay tuned for more content!</p><p>This blog is built from scratch using PHP, MariaDB, and Twig. It features a clean architecture with proper separation of concerns.</p>',
 'PUBLISHED', '2026-02-20 10:00:00'),

(4, 'The Adventures of Sherlock Holmes — A Summary',
 'adventures-of-sherlock-holmes',
 '<p>The Adventures of Sherlock Holmes is a collection of twelve short stories by Arthur Conan Doyle, first published in 1892. The stories chronicle the cases of the brilliant detective Sherlock Holmes and his loyal companion Dr. John Watson.</p><p>From "A Scandal in Bohemia" to "The Adventure of the Copper Beeches," each story presents a unique puzzle that Holmes must solve using his extraordinary powers of observation and deduction.</p><p>These stories established many of the conventions of the detective fiction genre and remain beloved classics of English literature.</p>',
 'PUBLISHED', '2026-02-22 14:30:00'),

(4, 'Pride and Prejudice — A Timeless Classic',
 'pride-and-prejudice',
 '<p>Jane Austen''s Pride and Prejudice, first published in 1813, follows the turbulent relationship between Elizabeth Bennet and Fitzwilliam Darcy. Set in rural England, the novel explores themes of love, reputation, and class.</p><p>Elizabeth must overcome her initial prejudice against the seemingly proud Mr. Darcy, while Darcy must confront his own pride and social assumptions. Their journey toward mutual understanding and love remains one of the most celebrated stories in English literature.</p>',
 'PUBLISHED', '2026-02-25 09:15:00'),

(1, 'Building a Blog from Scratch',
 'building-a-blog-from-scratch',
 '<p>In this post, we explore the architecture decisions behind building a blog system using vanilla PHP. No frameworks — just clean, well-organized code.</p><p>The system uses a layered architecture: domain objects that hold state, services that enforce business rules, and repositories that handle database persistence. Twig handles the presentation layer, keeping logic out of templates.</p><p>This approach demonstrates that you do not need a heavy framework to build a well-structured application.</p>',
 'PUBLISHED', '2026-02-28 16:45:00'),

(1, 'Draft Post — Work in Progress',
 'draft-post-wip',
 '<p>This post is still being written and should not appear on the public index.</p>',
 'DRAFT', '2026-03-01 08:00:00');
