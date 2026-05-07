CREATE DATABASE escape_room;

USE escape_room;

CREATE TABLE teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    player_one VARCHAR(100) NOT NULL,
    player_two VARCHAR(100),
    player_three VARCHAR(100),
    player_four VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    finished_at TIMESTAMP NULL,
    duration_sec int NULL,
    completed BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
);

-- puzzle attempts voor als we uitgebreidere score willen

/*CREATE TABLE puzzle_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    puzzle_id INT NOT NULL,
    correct BOOLEAN DEFAULT FALSE,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (puzzle_id) REFERENCES puzzles(id) ON DELETE CASCADE
); */

CREATE TABLE final_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    entered_code VARCHAR(50) NOT NULL,
    correct BOOLEAN DEFAULT FALSE,
    entered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE
);