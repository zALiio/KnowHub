USE knowhub;

-- Run once against an existing KnowHub database. This migration preserves all current data.
ALTER TABLE users ADD COLUMN avatar_path VARCHAR(255) NULL AFTER bio;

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

CREATE TABLE notifications (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  recipient_id BIGINT UNSIGNED NOT NULL,
  actor_id BIGINT UNSIGNED NOT NULL,
  type VARCHAR(24) NOT NULL,
  question_id BIGINT UNSIGNED NULL,
  answer_id BIGINT UNSIGNED NULL,
  vote_value TINYINT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  read_at TIMESTAMP NULL,
  CONSTRAINT chk_notification_type CHECK(type IN ('follow','answer','accepted','question_vote','answer_vote')),
  CONSTRAINT chk_notification_vote CHECK(vote_value IS NULL OR vote_value IN (-1,1)),
  CONSTRAINT fk_notifications_recipient FOREIGN KEY(recipient_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_actor FOREIGN KEY(actor_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_question FOREIGN KEY(question_id) REFERENCES questions(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_answer FOREIGN KEY(answer_id) REFERENCES answers(id) ON DELETE CASCADE,
  INDEX idx_notifications_inbox (recipient_id, read_at, created_at)
) ENGINE=InnoDB;
