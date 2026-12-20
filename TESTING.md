# Ares Passage test plan
Run Start-Ares.cmd with the seeded MySQL database. Open http://127.0.0.1:8000/.
Use the original five tours and fares.json values. Repeat after changes to the data,
filters, session handling or CSS. Record the page, input and actual result for any failure.

| Area | Steps | Pass condition |
| --- | --- | --- |
| Database | Open Plan a trip. Compare the rows with Tours, Spacecraft and Spaceports in Workbench. | MySQL schedule appears with five rows. The Jan 15, 2027 flight uses Red Falcon at Gulf Starport. |
| Accuracy | Select each launch site and then All spaceports. | Each site shows one matching flight. Reset shows five. |
| Accuracy | Plan Olympus Mons with 3 Panorama travelers. Download and open the file. | Both totals equal 3 × $165,000 = $495,000. The file names Red Falcon and Gulf Starport. |
| Reliability | Open intranet.php signed out. Enter a wrong password, then the correct mchen credentials. Sign out and revisit the private URL. | Only the valid session displays the briefing. Both signed-out visits return to login.php. |
| Reliability | In a new terminal without launcher credentials run php -S 127.0.0.1:8031 and visit departures.php on that port. | Sample schedule is clearly labeled. Return to the launcher URL for MySQL data. |
| UI | At 390 × 844, filter for Gulf Starport. Choose 8 Standard travelers. | No horizontal scrolling. The quote shows $1,000,000. |
| UI | At 1220 × 800, open the planner and press Escape. | Dialog closes and filtering still works. |
