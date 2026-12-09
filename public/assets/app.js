'use strict';

for (const form of document.querySelectorAll('form[data-confirm]')) {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
}

const pomodoro = document.querySelector('[data-pomodoro]');
if (pomodoro) {
    setupPomodoro(pomodoro);
}

function setupPomodoro(panel) {
    const durations = { focus: 25 * 60_000, break: 5 * 60_000 };
    const labels = { focus: 'Фокус', break: 'Перерыв' };
    const storageKey = panel.dataset.storageKey;
    const clock = panel.querySelector('[data-clock]');
    const clockLabel = panel.querySelector('[data-clock-label]');
    const clockTime = panel.querySelector('[data-clock-time]');
    const start = panel.querySelector('[data-start]');
    const startLabel = panel.querySelector('[data-start-label]');
    const playIcon = panel.querySelector('[data-play]');
    const pauseIcon = panel.querySelector('[data-pause]');
    const message = panel.querySelector('[data-timer-message]');
    const modes = panel.querySelectorAll('[data-mode]');

    let state = fresh('focus');
    try {
        state = decode(window.localStorage.getItem(storageKey));
    } catch {
        // The timer still works in the open page if browser storage is disabled.
    }

    function fresh(mode) {
        return { mode, remaining: durations[mode], endsAt: null };
    }

    function decode(raw) {
        try {
            const value = JSON.parse(raw);
            if (value && (value.mode === 'focus' || value.mode === 'break')
                && Number.isInteger(value.remaining) && value.remaining >= 0
                && value.remaining <= durations[value.mode]
                && (value.endsAt === null || (Number.isSafeInteger(value.endsAt) && value.endsAt > 0))) {
                return value;
            }
        } catch {
            // A missing or unreadable value starts a fresh focus session.
        }
        return fresh('focus');
    }

    function save() {
        try {
            window.localStorage.setItem(storageKey, JSON.stringify(state));
        } catch {
            // The current state remains available in memory.
        }
    }

    function remainingTime() {
        if (state.endsAt === null) {
            return state.remaining;
        }
        return Math.min(durations[state.mode], Math.max(0, state.endsAt - Date.now()));
    }

    function setText(element, value) {
        if (element.textContent !== value) {
            element.textContent = value;
        }
    }

    function render() {
        const remaining = remainingTime();
        if (state.endsAt !== null && remaining === 0) {
            state = { ...state, remaining: 0, endsAt: null };
            save();
        }

        const running = state.endsAt !== null;
        const seconds = Math.ceil(remaining / 1000);
        const minutes = String(Math.floor(seconds / 60)).padStart(2, '0');
        const rest = String(seconds % 60).padStart(2, '0');
        const elapsed = (1 - remaining / durations[state.mode]) * 360;

        clock.style.setProperty('--elapsed', elapsed + 'deg');
        setText(clockLabel, labels[state.mode]);
        setText(clockTime, minutes + ':' + rest);
        setText(startLabel, running ? 'Пауза' : (remaining === 0 ? 'Повторить' : 'Начать'));
        playIcon.hidden = running;
        pauseIcon.hidden = !running;
        const finished = state.mode === 'focus'
            ? 'Фокус-сессия завершена. Время для перерыва.'
            : 'Перерыв завершён. Можно начать новую сессию.';
        setText(message, remaining === 0 ? finished : '');
        for (const button of modes) {
            button.setAttribute('aria-pressed', String(button.dataset.mode === state.mode));
        }
    }

    start.addEventListener('click', () => {
        const remaining = remainingTime();
        if (state.endsAt !== null) {
            state = { ...state, remaining, endsAt: null };
        } else {
            const next = remaining || durations[state.mode];
            state = { ...state, remaining: next, endsAt: Date.now() + next };
        }
        save();
        render();
    });

    panel.querySelector('[data-reset]').addEventListener('click', () => {
        state = fresh(state.mode);
        save();
        render();
    });

    for (const button of modes) {
        button.addEventListener('click', () => {
            if (button.dataset.mode !== state.mode) {
                state = fresh(button.dataset.mode);
                save();
                render();
            }
        });
    }

    window.addEventListener('storage', (event) => {
        if (event.key === storageKey) {
            state = decode(event.newValue);
            render();
        }
    });
    document.addEventListener('visibilitychange', render);
    window.setInterval(render, 250);
    render();
}
