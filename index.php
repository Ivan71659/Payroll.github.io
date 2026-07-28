<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

    <!--
    Question:

    You are tasked with creating a simple payroll system that tracks employee salary updates.
    Write a PHP script that does the following:

    1. Create or connect to an SQLite database file called payroll.db.
    2. Create two tables:
       - employees: Contains the following columns:
         * id: An INTEGER that is the primary key and auto-increments.
         * name: A TEXT field for the employee's full name.
         * salary: A REAL field for the employee's current salary.
       - salary_log: Contains the following columns:
         * log_id: An INTEGER that is the primary key and auto-increments.
         * employee_id: An INTEGER field that references the id in the employees table.
         * old_salary: A REAL field storing the previous salary.
         * new_salary: A REAL field storing the updated salary.
         * changed_at: A TIMESTAMP that records the update time (default to CURRENT_TIMESTAMP).
    3. Create a trigger that automatically logs salary changes whenever an employee’s salary is updated.
    4. Insert the following data into the employees table:
       - Name: "John Doe", Salary: 50000
       - Name: "Jane Smith", Salary: 60000
    5. Perform an UPDATE statement to change John Doe’s salary to 55000.
    6. Retrieve and display the salary change log in an HTML table.
  -->

    <?php
    $db = new SQLite3("payroll.db");

    $db->exec("CREATE TABLE IF NOT EXISTS employees (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT,
        salary REAL
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS logs (
        log_id INTEGER PRIMARY KEY AUTOINCREMENT,
        employees_id INTEGER,
        old_salary REAL,
        new_salary REAL,
        changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (employees_id) REFERENCES employees(id)
    )");

    // creating the trigger
    $db->exec("CREATE TRIGGER update_log_table
        BEFORE UPDATE ON employees
        FOR EACH ROW
        BEGIN
            INSERT INTO logs (employees_id, old_salary, new_salary)
            VALUES (OLD.id, OLD.salary, NEW.salary);
        END;
    ");

    $db->exec("INSERT INTO employees (name, salary) VALUES ('John', 50000)");
    $db->exec("INSERT INTO employees (name, salary) VALUES ('Pawn', 100000)");

    // this causes the trigger to run
    $db->exec("UPDATE employees SET salary = 55000 WHERE id = 1");

    echo "<h2> Log Table </h2>";
    echo "<table border = '1'>";
    echo "<tr> <th>Name</th> <th>Old Salary</th> <th>New Salary</th> <th>Timestamp</th> </tr>";

    $result = $db->query("
        SELECT employees.name, logs.old_salary, logs.new_salary, logs.changed_at
        FROM logs
        INNER JOIN employees ON logs.employees_id = employees.id
    ");

    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row["name"] ."</td>";
        echo "<td>" . $row["old_salary"] ."</td>";
        echo "<td>" . $row["new_salary"] ."</td>";
        echo "<td>" . $row["changed_at"] ."</td>";
        echo "</tr>";
    }

    echo "</table>";

    $db->close();
    ?>
    
</body>
</html>
