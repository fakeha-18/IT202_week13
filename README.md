# IT202 Week 13

For this assignment, I created two student search pages to show the difference between a regular SQL query and a prepared statement. Both pages let the user enter a student's name and display the matching information in a table. The second page uses a prepared statement to prevent user input from changing the query.

The pages use a temporary SQLite database with fictional student records from students.csv. This keeps the intentionally vulnerable example separate from any real student information. PHP needs PDO SQLite enabled. The professor requested the existing Student DB table; this sample is a substitute, not a connection to that table. Confirm the isolated setup with the instructor before publishing.

## Testing
Open each page and search for Sara Malik. Both should show student 103. Search for a nonexistent name to check the empty result. Take screenshots of the actual results and CSV for Canvas.

## Links (planned, not verified)
- https://web.njit.edu/~fi53/week13/sqlinjection.php
- https://web.njit.edu/~fi53/week13/preventsqlinjection.php
- GitHub: add your actual repository URL after publishing.
