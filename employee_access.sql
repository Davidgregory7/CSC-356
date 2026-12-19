-- Incremental update for the existing ares_passage database.
-- One login per employee. Existing tours and employees stay intact.
CREATE TABLE IF NOT EXISTS employee_accounts (
    employee_id INT PRIMARY KEY,
    userid VARCHAR(40) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    FOREIGN KEY (employee_id) REFERENCES Employees(employee_id)
) ENGINE=InnoDB;
