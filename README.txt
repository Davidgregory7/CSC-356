Ares Passage | David Gregory | CSC-356
Final project | Mars trip planner (local Windows project)

1. Keep MySQL running on 127.0.0.1:3306. If you already created ares_passage,
   skip the original SQL import. On a fresh server run ares_passage.sql once
   in Workbench as an administrator. This provides Maya Chen, employee 1.
2. Extract the project and open the folder containing Start-Ares.ps1 in VS Code.
   Stop any previous PHP server with Ctrl+C. Use PHP 8.1+ with PDO MySQL.
3. Double-click Start-Ares.cmd in the extracted folder or run this in PowerShell
   .\Start-Ares.ps1
   If local policy blocks unsigned scripts, review the launcher and run its
   contents directly in the PowerShell terminal if permitted on your PC.
4. First run only: enter the local MySQL root password, then choose and confirm
   a DIFFERENT 12-72 character ASCII password for the employee. Input is hidden.
   The launcher runs setup.php and employee_access.sql. Do not run setup via a URL.
5. Open http://127.0.0.1:8000/ and select Plan a trip. On Departures look for MySQL schedule.
   Choose a launch site, plan a flight, change cabin and group size, then download your estimate.
   Employee login uses mchen with your separate employee password.
   Leave PowerShell open. Use Sign out when done and Ctrl+C to stop PHP.
   Run the same launcher next time. The public pages also work at the root URL.

The launcher stores a randomly generated read-only database credential under
%LOCALAPPDATA%\AresPassage\reader.key. Keep it private and outside the project.
The employee password is hashed in employee_accounts. Existing employee passwords
are never overwritten. The root password is only used during local provisioning.
Use this classroom project locally. Public deployment would require HTTPS and
additional controls such as login rate limiting.

Checks to try:
- Open intranet.php before signing in. It should redirect to login.php.
- Submit blanks, then a wrong password. Neither should open the briefing.
- Sign in as mchen. Compare the flight with the next future Tours row in Workbench.
- Sign out, then reopen intranet.php. It should return to login.php.
- The preflight checklist is temporary and clears on reload.

The tour catalog uses the dates stored in MySQL. The countdown shows the next
recurring company departure independently of filters or historical listings.
Sample schedule means database credentials are absent or MySQL is unavailable.
Start with the launcher and MySQL running to demonstrate the database requirement.
The two cabin fares in fares.json are fictional. Downloads do not reserve seats.
