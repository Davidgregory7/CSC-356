// PHP supplies seconds for the interval. Browser dates use milliseconds.
const departure = document.getElementById('departure');
const interval = Number(departure.dataset.interval) * 1000;
let launch = Date.parse(departure.dateTime);
const minute = 60000;
const advice = document.getElementById('advice');
let timer;

function updateClock() {
    clearTimeout(timer);
    const now = Date.now();

    // Skip missed flights if this tab was asleep for several weeks.
    if (now >= launch) {
        launch += (Math.floor((now - launch) / interval) + 1) * interval;
        departure.dateTime = new Date(launch).toISOString();
        departure.textContent = new Date(launch).toUTCString().replace('GMT', 'UTC');
    }
    document.getElementById('local').textContent = 'Your time · ' +
        new Date(launch).toLocaleString(undefined, {dateStyle:'medium', timeStyle:'short'});

    // Round up so the last minute never shows zero before liftoff.
    const remaining = launch - now;
    const total = Math.ceil(remaining / minute);
    const parts = {days: Math.floor(total / 1440),
                   hours: Math.floor(total / 60) % 24, minutes: total % 60};
    for (const unit in parts) {
        document.getElementById(unit).textContent = String(parts[unit]).padStart(2, '0');
    }
    document.getElementById('clock').hidden = false;

    // Check the shortest window first because it also falls within a week.
    let message;
    if (remaining < 60 * minute) {
        message = 'Boarding now. Head to the launch gate.';
    } else if (remaining < 1440 * minute) {
        message = 'Check-in is open. Have your boarding pass ready.';
    } else if (remaining < 7 * 1440 * minute) {
        message = 'Pack your bags! We leave in less than a week.';
    } else {
        message = 'Review your itinerary and schedule your flight briefing.';
    }
    if (advice.textContent !== message) advice.textContent = message;

    // Align updates to the next minute instead of counting timer ticks.
    timer = setTimeout(updateClock, minute - (now % minute) + 10);
}

document.addEventListener('visibilitychange', updateClock);
updateClock();
