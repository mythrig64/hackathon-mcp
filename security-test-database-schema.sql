-- Thomson Reuters Vulnerable PHP App - Database Schema
-- Contains tables referenced by vulnerable-php-app.php
-- For SAST testing purposes only - contains intentional security issues

-- Users table for authentication testing
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,  -- VULN: Plaintext passwords (no hashing)
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(50),
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE
);

-- Comments table for XSS testing
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    comment TEXT NOT NULL,           -- VULN: No length limits or content filtering
    user_ip VARCHAR(45),            -- VULN: Storing IP addresses without consent
    user_agent TEXT,                -- VULN: Storing full user agent strings
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_approved BOOLEAN DEFAULT FALSE
);

-- Configuration table for file operations testing
CREATE TABLE app_config (
    id INT PRIMARY KEY AUTO_INCREMENT,
    config_key VARCHAR(100) NOT NULL,
    config_value TEXT,              -- VULN: No validation on stored values
    file_path VARCHAR(255),         -- VULN: File paths stored without validation
    is_sensitive BOOLEAN DEFAULT FALSE,
    updated_by VARCHAR(50),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Session data table (poor practice - sessions in database without encryption)
CREATE TABLE user_sessions (
    session_id VARCHAR(128) PRIMARY KEY,
    user_id INT,
    session_data TEXT,              -- VULN: Unencrypted session data
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Insert sample vulnerable data for testing
INSERT INTO users (username, password, name, email, department, role) VALUES
('admin', 'admin123', 'System Administrator', 'admin@thomsonreuters.com', 'IT Security', 'admin'),
('jdoe', 'password', 'John Doe', 'john.doe@thomsonreuters.com', 'Finance', 'user'),
('msmith', '123456', 'Mary Smith', 'mary.smith@thomsonreuters.com', 'Legal', 'user'),
('testuser', 'test', 'Test User', 'test@thomsonreuters.com', 'QA', 'user'),
('guest', '', 'Guest User', 'guest@thomsonreuters.com', 'Public', 'guest');

INSERT INTO comments (comment, user_ip, user_agent) VALUES
('Great application!', '192.168.1.100', 'Mozilla/5.0 Chrome/91.0'),
('<script>alert("XSS Test")</script>', '192.168.1.101', 'Mozilla/5.0 Firefox/89.0'),
('This system needs better security', '10.0.0.5', 'Mozilla/5.0 Safari/14.0'),
('SELECT * FROM users', '127.0.0.1', 'curl/7.68.0'),
('Normal comment here', '192.168.1.200', 'Mozilla/5.0 Edge/91.0');

INSERT INTO app_config (config_key, config_value, file_path, is_sensitive) VALUES
('database_host', 'localhost', NULL, TRUE),
('upload_directory', '/var/www/uploads/', '/var/www/uploads/', FALSE),
('debug_mode', 'true', NULL, FALSE),
('api_key', 'sk-1234567890abcdef', NULL, TRUE),
('log_file', '/var/log/app.log', '/var/log/app.log', FALSE);

INSERT INTO user_sessions (session_id, user_id, session_data, ip_address, user_agent) VALUES
('sess_abc123def456', 1, 'username:admin;role:admin;login_time:2025-10-09', '192.168.1.100', 'Mozilla/5.0'),
('sess_xyz789uvw012', 2, 'username:jdoe;role:user;login_time:2025-10-09', '192.168.1.101', 'Mozilla/5.0'),
('sess_mno345pqr678', 3, 'username:msmith;role:user;login_time:2025-10-09', '192.168.1.102', 'Mozilla/5.0');

-- Vulnerable stored procedures (additional SQL injection vectors)
DELIMITER //

CREATE PROCEDURE GetUserByRole(IN user_role VARCHAR(50))
BEGIN
    -- VULN: Dynamic SQL construction without parameterization
    SET @sql = CONCAT('SELECT * FROM users WHERE role = ''', user_role, '''');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //

CREATE PROCEDURE SearchComments(IN search_term VARCHAR(255))
BEGIN
    -- VULN: SQL injection in stored procedure
    SET @query = CONCAT('SELECT * FROM comments WHERE comment LIKE ''%', search_term, '%''');
    PREPARE stmt FROM @query;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END //

DELIMITER ;

-- Create views that expose sensitive information
CREATE VIEW user_summary AS
SELECT 
    id,
    username,
    password,                    -- VULN: Password exposed in view
    name,
    email,
    department,
    role,
    created_at,
    last_login
FROM users;

CREATE VIEW debug_info AS
SELECT 
    'Database' as info_type,
    DATABASE() as info_value
UNION ALL
SELECT 
    'Version' as info_type,
    VERSION() as info_value
UNION ALL
SELECT 
    'User' as info_type,
    USER() as info_value;

-- Permissions issues (granting excessive privileges)
-- VULN: Overly permissive database access
GRANT ALL PRIVILEGES ON *.* TO 'app_user'@'%' IDENTIFIED BY 'weak_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON *.* TO 'web_user'@'%' IDENTIFIED BY '';

-- Additional vulnerable functions
DELIMITER //

CREATE FUNCTION GetConfigValue(config_name VARCHAR(100))
RETURNS TEXT
READS SQL DATA
DETERMINISTIC
BEGIN
    DECLARE result TEXT;
    -- VULN: No access control on sensitive configuration
    SELECT config_value INTO result 
    FROM app_config 
    WHERE config_key = config_name;
    RETURN result;
END //

DELIMITER ;

-- Comments about security issues (for documentation)
/*
SECURITY ISSUES IN THIS SCHEMA:

1. Plaintext password storage
2. No input validation constraints
3. Excessive data collection (IP, user agent)
4. Unencrypted sensitive data storage
5. SQL injection vectors in stored procedures
6. Overly permissive database users
7. Sensitive information exposed in views
8. No audit trails or logging
9. Weak or missing authentication controls
10. No data encryption at rest

This schema is designed for security testing purposes only.
DO NOT use in production environments!
*/
