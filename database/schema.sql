CREATE DATABASE IF NOT EXISTS knowhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE knowhub;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS reports, notifications, community_invites, follows, bookmarks, answer_votes, question_votes, question_tags, tags, answers, questions, community_members, communities, categories, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  bio VARCHAR(500) NOT NULL DEFAULT '',
  avatar_path VARCHAR(255) NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'member',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_user_role CHECK (role IN ('member','moderator')),
  INDEX idx_users_name (full_name)
) ENGINE=InnoDB;

CREATE TABLE categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  slug VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(240) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE communities (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  creator_id BIGINT UNSIGNED NOT NULL,
  category_id BIGINT UNSIGNED NULL,
  name VARCHAR(80) NOT NULL,
  description VARCHAR(500) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_communities_creator FOREIGN KEY(creator_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_communities_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
  INDEX idx_communities_created (created_at, id)
) ENGINE=InnoDB;

CREATE TABLE community_members (
  community_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  role VARCHAR(10) NOT NULL DEFAULT 'member',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY(community_id, user_id),
  CONSTRAINT chk_community_member_role CHECK(role IN ('owner','member')),
  CONSTRAINT fk_community_members_community FOREIGN KEY(community_id) REFERENCES communities(id) ON DELETE CASCADE,
  CONSTRAINT fk_community_members_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_community_members_user (user_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE follows (
  follower_id BIGINT UNSIGNED NOT NULL,
  followed_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY(follower_id, followed_id),
  CONSTRAINT chk_follow_not_self CHECK(follower_id <> followed_id),
  CONSTRAINT fk_follows_follower FOREIGN KEY(follower_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_follows_followed FOREIGN KEY(followed_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_follows_followed (followed_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE questions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  category_id BIGINT UNSIGNED NOT NULL,
  community_id BIGINT UNSIGNED NULL,
  title VARCHAR(180) NOT NULL,
  body TEXT NOT NULL,
  accepted_answer_id BIGINT UNSIGNED NULL,
  is_hidden TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_questions_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_questions_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  CONSTRAINT fk_questions_community FOREIGN KEY(community_id) REFERENCES communities(id) ON DELETE SET NULL,
  INDEX idx_questions_feed (created_at, id),
  INDEX idx_questions_category (category_id, created_at),
  INDEX idx_questions_community (community_id, created_at),
  FULLTEXT INDEX ft_questions (title, body)
) ENGINE=InnoDB;

CREATE TABLE answers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  body TEXT NOT NULL,
  is_hidden TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_answers_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE,
  CONSTRAINT fk_answers_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_answers_question (question_id, created_at),
  INDEX idx_answers_user (user_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE reports (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reporter_id BIGINT UNSIGNED NOT NULL,
  question_id BIGINT UNSIGNED NULL,
  answer_id BIGINT UNSIGNED NULL,
  reason VARCHAR(30) NOT NULL,
  details VARCHAR(500) NOT NULL DEFAULT '',
  status VARCHAR(20) NOT NULL DEFAULT 'open',
  reviewed_by BIGINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  reviewed_at TIMESTAMP NULL,
  CONSTRAINT chk_report_target CHECK ((question_id IS NOT NULL) <> (answer_id IS NOT NULL)),
  CONSTRAINT chk_report_reason CHECK (reason IN ('spam','harassment','wrong_topic','unsafe','other')),
  CONSTRAINT chk_report_status CHECK (status IN ('open','dismissed','actioned','restored')),
  CONSTRAINT fk_reports_reporter FOREIGN KEY(reporter_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_reports_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE,
  CONSTRAINT fk_reports_answer FOREIGN KEY(answer_id) REFERENCES answers(id) ON DELETE CASCADE,
  CONSTRAINT fk_reports_reviewer FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_reports_queue (status, created_at)
) ENGINE=InnoDB;

ALTER TABLE questions ADD CONSTRAINT fk_questions_accepted_answer FOREIGN KEY(accepted_answer_id) REFERENCES answers(id) ON DELETE SET NULL;

CREATE TABLE community_invites (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  community_id BIGINT UNSIGNED NOT NULL,
  inviter_id BIGINT UNSIGNED NOT NULL,
  invitee_id BIGINT UNSIGNED NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  responded_at TIMESTAMP NULL,
  CONSTRAINT chk_community_invite_status CHECK(status IN ('pending','accepted','declined')),
  CONSTRAINT fk_community_invites_community FOREIGN KEY(community_id) REFERENCES communities(id) ON DELETE CASCADE,
  CONSTRAINT fk_community_invites_inviter FOREIGN KEY(inviter_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_community_invites_invitee FOREIGN KEY(invitee_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_community_invites_inbox (invitee_id, status, created_at),
  INDEX idx_community_invites_community (community_id, invitee_id, status)
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  recipient_id BIGINT UNSIGNED NOT NULL,
  actor_id BIGINT UNSIGNED NOT NULL,
  type VARCHAR(24) NOT NULL,
  question_id BIGINT UNSIGNED NULL,
  answer_id BIGINT UNSIGNED NULL,
  community_id BIGINT UNSIGNED NULL,
  community_invite_id BIGINT UNSIGNED NULL,
  vote_value TINYINT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  read_at TIMESTAMP NULL,
  CONSTRAINT chk_notification_type CHECK(type IN ('follow','answer','accepted','question_vote','answer_vote','community_invite')),
  CONSTRAINT chk_notification_vote CHECK(vote_value IS NULL OR vote_value IN (-1,1)),
  CONSTRAINT fk_notifications_recipient FOREIGN KEY(recipient_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_actor FOREIGN KEY(actor_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_answer FOREIGN KEY(answer_id) REFERENCES answers(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_community FOREIGN KEY(community_id) REFERENCES communities(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_community_invite FOREIGN KEY(community_invite_id) REFERENCES community_invites(id) ON DELETE CASCADE,
  INDEX idx_notifications_inbox (recipient_id, read_at, created_at)
) ENGINE=InnoDB;

CREATE TABLE tags (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(30) NOT NULL UNIQUE,
  slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE question_tags (
  question_id BIGINT UNSIGNED NOT NULL,
  tag_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY(question_id, tag_id),
  CONSTRAINT fk_qt_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE,
  CONSTRAINT fk_qt_tag FOREIGN KEY(tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE question_votes (
  question_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  vote_value TINYINT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY(question_id, user_id),
  CONSTRAINT chk_question_vote CHECK(vote_value IN (-1,1)),
  CONSTRAINT fk_qv_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE,
  CONSTRAINT fk_qv_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE answer_votes (
  answer_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  vote_value TINYINT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY(answer_id, user_id),
  CONSTRAINT chk_answer_vote CHECK(vote_value IN (-1,1)),
  CONSTRAINT fk_av_answer FOREIGN KEY(answer_id) REFERENCES answers(id) ON DELETE CASCADE,
  CONSTRAINT fk_av_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE bookmarks (
  user_id BIGINT UNSIGNED NOT NULL,
  question_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY(user_id, question_id),
  CONSTRAINT fk_bookmarks_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_bookmarks_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB;
