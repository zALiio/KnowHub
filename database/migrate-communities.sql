USE knowhub;

-- Run once after the social-features and community-safety migrations.
-- Adds user-created communities while preserving all existing KnowHub data.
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

ALTER TABLE questions
  ADD COLUMN community_id BIGINT UNSIGNED NULL AFTER category_id,
  ADD CONSTRAINT fk_questions_community FOREIGN KEY(community_id) REFERENCES communities(id) ON DELETE SET NULL,
  ADD INDEX idx_questions_community (community_id, created_at);
