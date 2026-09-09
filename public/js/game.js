document.addEventListener('DOMContentLoaded', () => {
    const setup = document.getElementById('setup');
    const board = document.getElementById('board');
    const movesCount = document.getElementById('movesCount');
    const pairsInput = document.getElementById('pairs');
    const resultModal = document.getElementById('resultModal');
    const finalScore = document.getElementById('finalScore');

    // Utiliser BASE_URL si défini, sinon fallback
    const baseUrl = (typeof BASE_URL !== 'undefined' ? BASE_URL : '') || '';

    let cards = [];
    let first = null; let second = null; let moves = 0; let matched = 0; let totalPairs = 0;

    async function load(pairs) {
        const res = await fetch(baseUrl + '/?r=game/data&pairs=' + pairs);
        cards = await res.json();
        totalPairs = pairs;
        renderBoard(cards);
    }

    function renderBoard(list) {
        board.innerHTML = '';
        // adjust columns depending on pairs
        const cols = Math.min(6, Math.max(3, Math.ceil(Math.sqrt(list.length))));
        board.style.gridTemplateColumns = `repeat(${cols},80px)`;
        moves = 0; matched = 0; movesCount.textContent = 0;

        list.forEach(c => {
            const el = document.createElement('div');
            el.className = 'card';
            el.dataset.id = c.id;
            el.dataset.pair = c.pairId;
            el.innerHTML = '<div class="face"></div>';
            el.addEventListener('click', () => onCardClick(el, c));
            board.appendChild(el);
        });
    }

    function onCardClick(el, c) {
        if (el.classList.contains('flipped')) return;
        el.classList.add('flipped');
        el.textContent = c.face;
        if (!first) first = { el, c };
        else if (!second && el !== first.el) {
            second = { el, c };
            moves++; movesCount.textContent = moves;
            // check
            if (first.c.pairId == second.c.pairId) {
                matched++;
                first = null; second = null;
                if (matched === totalPairs) finish();
            } else {
                setTimeout(() => {
                    first.el.classList.remove('flipped'); first.el.textContent = '';
                    second.el.classList.remove('flipped'); second.el.textContent = '';
                    first = null; second = null;
                }, 700);
            }
        }
    }

    async function finish() {
        const score = (moves / totalPairs).toFixed(2);
        finalScore.textContent = score;
        resultModal.style.display = 'flex';
        // send to server
        await fetch(baseUrl + '/?r=game/submit', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `pairs=${totalPairs}&moves=${moves}`
        });
    }

    setup.addEventListener('submit', (e) => {
        e.preventDefault();
        const pairs = parseInt(pairsInput.value) || 6;
        load(pairs);
    });

    // auto start
    load(parseInt(pairsInput.value || 6));
});
