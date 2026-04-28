let timerInterval, timeRemaining, quizForm;

function initializeTimer(duration, formId) {
    timeRemaining = duration;
    quizForm = document.getElementById(formId);
    updateTimerDisplay();
    timerInterval = setInterval(updateTimer, 1000);
}

function updateTimer() {
    if (isSubmitted) {
        clearInterval(timerInterval);
        return;
    }

    timeRemaining--;
    updateTimerDisplay();

    if (timeRemaining <= 0) {
        submitQuizAuto();
    }
}

function updateTimerDisplay() {
    const d = document.getElementById('timerDisplay');

    if (d) {
        const m = Math.floor(timeRemaining / 60);
        const s = timeRemaining % 60;

        d.textContent =
            (m < 10 ? '0' + m : m) + ':' +
            (s < 10 ? '0' + s : s);
    }
}

function submitQuizAuto() {
    if (isSubmitted) return;

    isSubmitted = true;
    clearInterval(timerInterval);

    if (quizForm) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'auto_submit';
        input.value = '1';

        quizForm.appendChild(input);
        quizForm.submit();
    }
}

function submitQuizManual() {
    if (isSubmitted || !confirm('Submit quiz?')) return;

    isSubmitted = true;
    clearInterval(timerInterval);
    quizForm.submit();
}

window.addEventListener('beforeunload', function (e) {
    if (!isSubmitted && typeof timeRemaining !== 'undefined' && timeRemaining > 0) {
        e.preventDefault();
        e.returnValue = '';
    }
});
