USE knowhub;

-- Run once after migrate-communities.sql. Preserves existing users and content.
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

ALTER TABLE notifications
  DROP CONSTRAINT chk_notification_type,
  ADD COLUMN community_id BIGINT UNSIGNED NULL AFTER answer_id,
  ADD COLUMN community_invite_id BIGINT UNSIGNED NULL AFTER community_id,
  ADD CONSTRAINT chk_notification_type CHECK(type IN ('follow','answer','accepted','question_vote','answer_vote','community_invite')),
  ADD CONSTRAINT fk_notifications_community FOREIGN KEY(community_id) REFERENCES communities(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_notifications_community_invite FOREIGN KEY(community_invite_id) REFERENCES community_invites(id) ON DELETE CASCADE;
