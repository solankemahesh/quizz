let currentQuizId = null;
let isSubmitted = false;

function initializeQuizSecurity() {
    detectTabSwitch();
    detectRefresh();
}

function setCurrentQuizId(quizId) {
    currentQuizId = quizId;
}

function getCurrentQuizId() {
    if (currentQuizId === null) {
        currentQuizId = new URLSearchParams(window.location.search).get('quiz_id');
    }
    return currentQuizId;
}

function detectTabSwitch() {
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            reportViolation('tab_switch', true);
        }
    });
}

function detectRefresh() {
    window.addEventListener('beforeunload', function (e) {
        if (!document.hidden && !isSubmitted && typeof timeRemaining !== 'undefined' && timeRemaining > 0) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
}

function reportViolation(violationType, shouldAutoSubmit) {
    if (shouldAutoSubmit === undefined) shouldAutoSubmit = true;

    var quizId = getCurrentQuizId();
    if (!quizId) return;

    fetch('record-violation.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            quiz_id: parseInt(quizId),
            violation_type: violationType
        })
    })
    .then(function (r) {
        return r.json();
    })
    .then(function (data) {
        if (shouldAutoSubmit) {
            autoSubmitQuiz();
        }
    })
    .catch(function () {
        if (shouldAutoSubmit) {
            autoSubmitQuiz();
        }
    });
}

function autoSubmitQuiz() {
    if (isSubmitted) return;

    isSubmitted = true;
    clearInterval(timerInterval);
    window.history.replaceState(null, null, 'quiz-result.php');

    var warningModal = document.getElementById('securityWarning');
    var warningElement = document.getElementById('securityMessage');

    if (warningElement) {
        warningElement.textContent = 'Quiz auto-submitted due to security violation.';
    }

    if (warningModal) {
        warningModal.classList.remove('hidden');
    }

    if (typeof quizForm !== 'undefined' && quizForm) {
        var hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'security_violation';
        hiddenInput.value = '1';
        quizForm.appendChild(hiddenInput);

        setTimeout(function () {
            quizForm.submit();
        }, 5000);
    }
}

function hideStartWarning() {
    var startWarning = document.getElementById('startWarning');

    if (startWarning) {
        startWarning.classList.add('hidden');
    }
}