USE knowhub;

-- Adds classroom demo content for topics that were empty in the starter seed.
-- Every insert is safe to re-run, so local walkthrough data is not duplicated.
INSERT INTO users(full_name,username,email,password_hash,bio,role)
SELECT 'KnowHub Moderator','moderator.demo','moderator@example.test',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'Demo account for reviewing community reports during a local walkthrough.','moderator'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='moderator.demo');

UPDATE users
SET avatar_path=CASE username
  WHEN 'mariam.h' THEN 'assets/images/avatars/mariam.svg'
  WHEN 'omar.codes' THEN 'assets/images/avatars/omar.svg'
  WHEN 'nour.data' THEN 'assets/images/avatars/nour.svg'
  WHEN 'youssef.dev' THEN 'assets/images/avatars/youssef.svg'
  WHEN 'moderator.demo' THEN 'assets/images/avatars/moderator.svg'
  ELSE avatar_path
END
WHERE username IN ('mariam.h','omar.codes','nour.data','youssef.dev','moderator.demo')
AND avatar_path IS NULL;

INSERT INTO questions(user_id,category_id,title,body,created_at)
SELECT u.id,c.id,'How do I decide what to do with missing values before training a model?','I have a small dataset where a few columns contain missing values. How can I tell whether to remove rows, impute values, or add a missing-value indicator, and how do I avoid learning preprocessing choices from the test set?',NOW()-INTERVAL 5 HOUR
FROM users u JOIN categories c ON c.slug='data-science'
WHERE u.username='youssef.dev' AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.title='How do I decide what to do with missing values before training a model?');

INSERT INTO questions(user_id,category_id,title,body,created_at)
SELECT u.id,c.id,'Why does a Python generator use less memory than a list?','I understand that a generator yields values as I iterate, while a list stores them. When is that difference important in a real program, and what should I consider if I need to loop over the results more than once?',NOW()-INTERVAL 8 HOUR
FROM users u JOIN categories c ON c.slug='python'
WHERE u.username='mariam.h' AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.title='Why does a Python generator use less memory than a list?');

INSERT INTO questions(user_id,category_id,title,body,created_at)
SELECT u.id,c.id,'What happens when a browser connects to a website over HTTPS?','I know that DNS and TLS are involved, but I am unsure about the order. Could someone walk through what happens from entering a URL until the browser receives and displays the page?',NOW()-INTERVAL 12 HOUR
FROM users u JOIN categories c ON c.slug='computer-networks'
WHERE u.username='nour.data' AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.title='What happens when a browser connects to a website over HTTPS?');

INSERT INTO questions(user_id,category_id,title,body,created_at)
SELECT u.id,c.id,'What should a student app do instead of storing passwords in plain text?','I am building a small PHP app for a course project. Which standard tools should I use to store and verify passwords, and what other basic protections should surround the sign-in form?',NOW()-INTERVAL 18 HOUR
FROM users u JOIN categories c ON c.slug='cybersecurity'
WHERE u.username='omar.codes' AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.title='What should a student app do instead of storing passwords in plain text?');

INSERT INTO questions(user_id,category_id,title,body,created_at)
SELECT u.id,c.id,'How can I plan a realistic revision week before exams?','I have several courses and limited study time each day. What is a practical way to break revision into focused sessions, check what I remember, and leave room for rest?',NOW()-INTERVAL 1 DAY
FROM users u JOIN categories c ON c.slug='study-lounge'
WHERE u.username='nour.data' AND NOT EXISTS (SELECT 1 FROM questions q WHERE q.title='How can I plan a realistic revision week before exams?');

INSERT INTO answers(question_id,user_id,body,created_at)
SELECT q.id,u.id,'First inspect why values are missing and how that pattern relates to the target and other features. Fit imputation and any missingness indicators on the training split only, then apply the same fitted transformation to validation and test data. Compare a simple baseline with alternatives using a metric that matters for your task.',NOW()-INTERVAL 4 HOUR
FROM questions q JOIN users u ON u.username='nour.data'
WHERE q.title='How do I decide what to do with missing values before training a model?'
AND NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND a.user_id=u.id);

INSERT INTO answers(question_id,user_id,body,created_at)
SELECT q.id,u.id,'A list evaluates and stores all its items immediately, which is useful when you need indexing or repeated passes. A generator computes each item when requested, so it can process large or even unbounded sequences with less memory. Remember that a generator is usually consumed as you iterate; create a new one if you need another pass.',NOW()-INTERVAL 6 HOUR
FROM questions q JOIN users u ON u.username='omar.codes'
WHERE q.title='Why does a Python generator use less memory than a list?'
AND NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND a.user_id=u.id);

INSERT INTO answers(question_id,user_id,body,created_at)
SELECT q.id,u.id,'The browser first resolves the hostname through DNS. It then opens a transport connection, negotiates TLS and checks the site certificate, sends an HTTP request, and receives a response. The browser parses the HTML, fetches referenced resources, builds the page structure and styles, then paints the result. Caches can shorten several of these steps.',NOW()-INTERVAL 10 HOUR
FROM questions q JOIN users u ON u.username='youssef.dev'
WHERE q.title='What happens when a browser connects to a website over HTTPS?'
AND NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND a.user_id=u.id);

INSERT INTO answers(question_id,user_id,body,created_at)
SELECT q.id,u.id,'Use PHP password_hash() to create a salted password hash and password_verify() to check a sign-in attempt. Do not encrypt passwords for later recovery or invent a hashing scheme. Also use HTTPS in deployment, CSRF protection for state-changing forms, rate limits or delays for repeated failures, and generic sign-in errors.',NOW()-INTERVAL 20 HOUR
FROM questions q JOIN users u ON u.username='mariam.h'
WHERE q.title='What should a student app do instead of storing passwords in plain text?'
AND NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND a.user_id=u.id);

INSERT INTO answers(question_id,user_id,body,created_at)
SELECT q.id,u.id,'Start by listing the courses and the specific topics you need to revisit. Use short blocks with one clear goal, then close your notes and try to recall or solve something from memory. Revisit difficult topics after a gap, and keep a little unscheduled time for rest or surprises instead of filling every hour.',NOW()-INTERVAL 22 HOUR
FROM questions q JOIN users u ON u.username='omar.codes'
WHERE q.title='How can I plan a realistic revision week before exams?'
AND NOT EXISTS (SELECT 1 FROM answers a WHERE a.question_id=q.id AND a.user_id=u.id);

UPDATE questions q
JOIN answers a ON a.question_id=q.id
JOIN users u ON u.id=a.user_id AND u.username='nour.data'
SET q.accepted_answer_id=a.id
WHERE q.title='How do I decide what to do with missing values before training a model?'
AND q.accepted_answer_id IS NULL;

INSERT IGNORE INTO tags(name,slug) VALUES
('missing-values','missing-values'),('imputation','imputation'),('generators','generators'),
('memory','memory'),('https','https'),('dns','dns'),('tls','tls'),
('password-storage','password-storage'),('authentication','authentication'),
('study-skills','study-skills'),('revision','revision');

INSERT IGNORE INTO question_tags(question_id,tag_id)
SELECT q.id,t.id FROM questions q JOIN tags t ON t.name IN ('missing-values','imputation')
WHERE q.title='How do I decide what to do with missing values before training a model?';
INSERT IGNORE INTO question_tags(question_id,tag_id)
SELECT q.id,t.id FROM questions q JOIN tags t ON t.name IN ('generators','memory')
WHERE q.title='Why does a Python generator use less memory than a list?';
INSERT IGNORE INTO question_tags(question_id,tag_id)
SELECT q.id,t.id FROM questions q JOIN tags t ON t.name IN ('https','dns','tls')
WHERE q.title='What happens when a browser connects to a website over HTTPS?';
INSERT IGNORE INTO question_tags(question_id,tag_id)
SELECT q.id,t.id FROM questions q JOIN tags t ON t.name IN ('password-storage','authentication')
WHERE q.title='What should a student app do instead of storing passwords in plain text?';
INSERT IGNORE INTO question_tags(question_id,tag_id)
SELECT q.id,t.id FROM questions q JOIN tags t ON t.name IN ('study-skills','revision')
WHERE q.title='How can I plan a realistic revision week before exams?';

INSERT IGNORE INTO question_votes(question_id,user_id,vote_value)
SELECT q.id,u.id,1 FROM questions q JOIN users u ON u.username='mariam.h'
WHERE q.title='How do I decide what to do with missing values before training a model?'
AND q.user_id<>u.id;
INSERT IGNORE INTO question_votes(question_id,user_id,vote_value)
SELECT q.id,u.id,1 FROM questions q JOIN users u ON u.username='nour.data'
WHERE q.title='Why does a Python generator use less memory than a list?'
AND q.user_id<>u.id;
INSERT IGNORE INTO question_votes(question_id,user_id,vote_value)
SELECT q.id,u.id,1 FROM questions q JOIN users u ON u.username='omar.codes'
WHERE q.title='What happens when a browser connects to a website over HTTPS?'
AND q.user_id<>u.id;
INSERT IGNORE INTO question_votes(question_id,user_id,vote_value)
SELECT q.id,u.id,1 FROM questions q JOIN users u ON u.username='youssef.dev'
WHERE q.title='How can I plan a realistic revision week before exams?'
AND q.user_id<>u.id;

INSERT IGNORE INTO follows(follower_id,followed_id)
SELECT follower.id,followed.id FROM users follower JOIN users followed
WHERE (follower.username='mariam.h' AND followed.username='omar.codes')
OR (follower.username='omar.codes' AND followed.username='nour.data')
OR (follower.username='youssef.dev' AND followed.username='mariam.h');

INSERT INTO notifications(recipient_id,actor_id,type,created_at)
SELECT followed.id,follower.id,'follow',NOW()-INTERVAL 2 HOUR
FROM users follower JOIN users followed
WHERE follower.username='mariam.h' AND followed.username='omar.codes'
AND NOT EXISTS (SELECT 1 FROM notifications n WHERE n.recipient_id=followed.id AND n.actor_id=follower.id AND n.type='follow');
INSERT INTO notifications(recipient_id,actor_id,type,created_at)
SELECT followed.id,follower.id,'follow',NOW()-INTERVAL 4 HOUR
FROM users follower JOIN users followed
WHERE follower.username='omar.codes' AND followed.username='nour.data'
AND NOT EXISTS (SELECT 1 FROM notifications n WHERE n.recipient_id=followed.id AND n.actor_id=follower.id AND n.type='follow');
INSERT INTO notifications(recipient_id,actor_id,type,created_at)
SELECT followed.id,follower.id,'follow',NOW()-INTERVAL 6 HOUR
FROM users follower JOIN users followed
WHERE follower.username='youssef.dev' AND followed.username='mariam.h'
AND NOT EXISTS (SELECT 1 FROM notifications n WHERE n.recipient_id=followed.id AND n.actor_id=follower.id AND n.type='follow');

INSERT IGNORE INTO bookmarks(user_id,question_id)
SELECT u.id,q.id FROM users u JOIN questions q
WHERE u.username='mariam.h'
AND q.title='Why does a Python generator use less memory than a list?';
