(() => {
    const clocks = [...document.querySelectorAll('[data-dp-offer-countdown]')];
    const months = [...document.querySelectorAll('[data-dp-offer-month]')];
    if (!clocks.length && !months.length) return;

    const monthFormat = new Intl.DateTimeFormat('id-ID', { month: 'long', timeZone: 'Asia/Jakarta' });
    const dayInSeconds = 86400;
    const wibOffsetInSeconds = 7 * 3600;
    const pad = (value) => String(value).padStart(2, '0');
    let displayedMonth = '';

    function update() {
        const now = Date.now();
        const month = monthFormat.format(now);
        if (month !== displayedMonth) {
            months.forEach((label) => { label.textContent = month; });
            displayedMonth = month;
        }

        // WIB is UTC+07:00. Recompute from local midnight so a sleeping tab catches up.
        const wibSeconds = Math.floor(now / 1000) + wibOffsetInSeconds;
        const secondsLeft = dayInSeconds - (wibSeconds % dayInSeconds);
        const hours = Math.floor(secondsLeft / 3600);
        const minutes = Math.floor((secondsLeft % 3600) / 60);
        const seconds = secondsLeft % 60;
        clocks.forEach((clock) => {
            clock.dateTime = `PT${hours}H${minutes}M${seconds}S`;
            clock.textContent = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
            clock.hidden = false;
        });
    }

    update();
    setInterval(update, 1000);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) update();
    });
})();
