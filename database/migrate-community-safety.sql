USE knowhub;

-- Run once after migrate-social-features.sql. This preserves existing content.
ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'member' AFTER avatar_path;
ALTER TABLE users ADD CONSTRAINT chk_user_role CHECK (role IN ('member','moderator'));
ALTER TABLE questions ADD COLUMN is_hidden TINYINT(1) NOT NULL DEFAULT 0 AFTER accepted_answer_id;
ALTER TABLE answers ADD COLUMN is_hidden TINYINT(1) NOT NULL DEFAULT 0 AFTER body;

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

INSERT INTO categories(name,slug,description)
VALUES ('Study Lounge','study-lounge','Casual campus conversations, study habits, project showcases, and posts that do not fit a technical topic.');
