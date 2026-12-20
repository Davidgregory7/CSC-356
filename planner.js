// The planner runs locally. No booking, payment or personal information is sent.
(() => {
    const pricing = JSON.parse(document.getElementById('prices').textContent);
    const dialog = document.getElementById('planner');
    const people = document.getElementById('people');
    const cabin = document.getElementById('cabin');
    const title = document.getElementById('trip-title');
    const journey = document.getElementById('journey');
    const save = document.getElementById('save-trip');
    const notice = document.getElementById('notice');
    const currency = new Intl.NumberFormat('en-US', {
        style: 'currency', currency: pricing.currency, maximumFractionDigits: 0
    });

    // Generate valid choices from fares.json so prices and limits have one source.
    for (let n = 1; n <= pricing.maxTravelers; n++) {
        people.add(new Option(String(n), String(n)));
    }
    pricing.cabins.forEach((item, index) => cabin.add(new Option(item.name, String(index))));

    function estimate() {
        const rate = pricing.cabins[Number(cabin.value)];
        const group = Number(people.value);
        const total = currency.format(group * rate.fare);
        const math = group + ' × ' + currency.format(rate.fare) + ' per traveler';
        document.getElementById('calculation').textContent = math;
        document.getElementById('total').textContent = total + ' USD';

        // Rebuild the text file on every change so the saved total matches the screen.
        const lines = ['ARES PASSAGE', dialog.querySelector('small').textContent,
            title.textContent, journey.textContent, rate.name + ' cabin', math,
            'Group estimate: ' + total + ' USD', notice.textContent];
        save.href = 'data:text/plain;charset=utf-8,' + encodeURIComponent(lines.join('\r\n'));
    }

    for (const button of document.querySelectorAll('.plan')) {
        button.hidden = false;
        button.addEventListener('click', () => {
            const row = button.closest('.flight');
            const departure = new Date(button.dataset.utc);
            title.textContent = row.querySelector('h3').textContent;
            journey.textContent = [row.dataset.port, button.dataset.ship,
                departure.toUTCString().replace('GMT', 'UTC')].join('  ·  ');
            notice.textContent = (departure <= new Date() ? 'Past flight. ' : '') +
                'Fictional fare estimate only. No seats are reserved.';
            estimate();
            dialog.showModal();
        });
    }
    people.addEventListener('change', estimate);
    cabin.addEventListener('change', estimate);
    document.getElementById('close-trip').addEventListener('click', () => dialog.close());
})();
