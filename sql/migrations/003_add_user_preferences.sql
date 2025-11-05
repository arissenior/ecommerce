-- Migration 003 : Préférences utilisateurs
-- Date: 2024-02-01

ALTER TABLE users 
ADD COLUMN newsletter_subscribed BOOLEAN DEFAULT TRUE AFTER role,
ADD COLUMN email_notifications BOOLEAN DEFAULT TRUE AFTER newsletter_subscribed,
ADD COLUMN language VARCHAR(10) DEFAULT 'fr' AFTER email_notifications,
ADD COLUMN currency VARCHAR(3) DEFAULT 'EUR' AFTER language;

-- Table des préférences utilisateurs
CREATE TABLE user_preferences (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    preference_key VARCHAR(100) NOT NULL,
    preference_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_preference (user_id, preference_key),
    INDEX idx_user_id (user_id)
);

SELECT 'Migration 003 appliquée - Préférences utilisateurs ajoutées' as status;
