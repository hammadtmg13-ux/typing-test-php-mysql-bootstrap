// TypeFlow - Typing engine, timer and live stats

const PASSAGES = [
    { title: 'The Programmer', text: 'The best programmers are not just good at writing code. They are good at reading it, understanding it, and knowing when to delete it. Simplicity is the soul of good software.' },
    { title: 'Clean Code', text: 'Clean code is simple and direct. It reads like well written prose. It never obscures the intent of the designer but rather is full of crisp abstractions and straightforward lines of control.' },
    { title: 'Debugging', text: 'Debugging is twice as hard as writing the code in the first place. Therefore, if you write the code as cleverly as possible, you are by definition not smart enough to debug it.' },
    { title: 'The Web', text: 'The web was built on simple ideas. A link connects one page to another. A form sends data to a server. A script makes the page come alive. Small pieces, loosely joined, changed the world.' },
    { title: 'Keep Learning', text: 'Every expert was once a beginner. Every project you finish teaches you something the tutorials never will. Type fast, ship often, and never stop building things that matter to you.' },
    { title: 'Focus', text: 'Deep work is the ability to focus without distraction on a cognitively demanding task. It allows you to master complicated information and produce better results in less time.' }
];

const box = document.getElementById('passageBox');
if (box) {
    const modeInput = document.getElementById('modeInput');
    const mode = parseInt(modeInput.value, 10) || 60;
    const timerEl = document.getElementById('timer');
    const wpmEl = document.getElementById('liveWpm');
    const accEl = document.getElementById('liveAcc');
    const titleEl = document.getElementById('passageTitle');
    const resultCard = document.getElementById('resultCard');

    let passageIndex = 0;
    let chars = [];
    let current = 0;
    let correct = 0;
    let typed = 0;
    let started = false;
    let finished = false;
    let startTime = 0;
    let timerId = null;
    let timeLeft = mode;

    function loadPassage(index) {
        passageIndex = index;
        const p = PASSAGES[index];
        titleEl.textContent = 'Passage: ' + p.title;
        box.innerHTML = '';
        chars = p.text.split('').map(function (ch) {
            const span = document.createElement('span');
            span.className = 'char';
            span.textContent = ch;
            box.appendChild(span);
            return span;
        });
        current = 0;
        correct = 0;
        typed = 0;
        started = false;
        finished = false;
        timeLeft = mode;
        timerEl.textContent = mode + 's';
        wpmEl.textContent = '0';
        accEl.textContent = '100%';
        resultCard.classList.add('d-none');
        chars[0].classList.add('current');
        clearInterval(timerId);
    }

    function calcWpm() {
        const minutes = (Date.now() - startTime) / 60000;
        if (minutes <= 0) return 0;
        return Math.round((correct / 5) / minutes);
    }

    function calcAccuracy() {
        if (typed === 0) return 100;
        return Math.round((correct / typed) * 100);
    }

    function updateLive() {
        wpmEl.textContent = started ? calcWpm() : 0;
        accEl.textContent = calcAccuracy() + '%';
    }

    function finish() {
        finished = true;
        clearInterval(timerId);
        const wpm = calcWpm();
        const acc = calcAccuracy();
        document.getElementById('finalWpm').textContent = wpm;
        document.getElementById('finalAcc').textContent = acc + '%';
        document.getElementById('finalCorrect').textContent = correct;
        document.getElementById('finalTotal').textContent = typed;
        resultCard.classList.remove('d-none');
        resultCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        saveResult(wpm, acc);
    }

    function saveResult(wpm, acc) {
        const msg = document.getElementById('saveMsg');
        const data = new FormData();
        data.append('wpm', wpm);
        data.append('accuracy', acc);
        data.append('mode', mode);
        data.append('correct_chars', correct);
        data.append('total_chars', typed);
        data.append('user_name', 'Hammad Khan');
        fetch('save_result.php', { method: 'POST', body: data })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                msg.textContent = res.ok ? 'Result saved to your history.' : 'Result shown above (database not connected in this preview).';
            })
            .catch(function () {
                msg.textContent = 'Result shown above (database not connected in this preview).';
            });
    }

    function startTimer() {
        startTime = Date.now();
        timerId = setInterval(function () {
            timeLeft = mode - Math.floor((Date.now() - startTime) / 1000);
            if (timeLeft <= 0) {
                timerEl.textContent = '0s';
                finish();
            } else {
                timerEl.textContent = timeLeft + 's';
                updateLive();
            }
        }, 200);
    }

    box.addEventListener('click', function () { box.focus(); });

    document.addEventListener('keydown', function (e) {
        if (finished || !box) return;
        if (document.activeElement !== box) return;
        if (e.key === 'Tab') { e.preventDefault(); return; }
        if (e.key === 'Backspace') {
            e.preventDefault();
            if (current > 0) {
                current--;
                if (chars[current].classList.contains('correct')) correct--;
                chars[current].classList.remove('correct', 'wrong');
                typed = Math.max(0, typed - 1);
                chars.forEach(function (c) { c.classList.remove('current'); });
                chars[current].classList.add('current');
                updateLive();
            }
            return;
        }
        if (e.key.length !== 1) return;
        e.preventDefault();
        if (!started) {
            started = true;
            startTimer();
        }
        if (current >= chars.length) return;
        const expected = chars[current].textContent;
        if (e.key === expected) {
            chars[current].classList.add('correct');
            correct++;
        } else {
            chars[current].classList.add('wrong');
        }
        typed++;
        chars[current].classList.remove('current');
        current++;
        if (current < chars.length) {
            chars[current].classList.add('current');
        }
        updateLive();
        if (current >= chars.length) finish();
    });

    document.getElementById('restartBtn').addEventListener('click', function () {
        loadPassage(passageIndex);
        box.focus();
    });
    document.getElementById('newPassageBtn').addEventListener('click', function () {
        loadPassage((passageIndex + 1) % PASSAGES.length);
        box.focus();
    });
    document.getElementById('againBtn').addEventListener('click', function () {
        loadPassage(passageIndex);
        box.focus();
    });

    loadPassage(0);
}
