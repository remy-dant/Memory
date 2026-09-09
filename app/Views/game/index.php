<h2>Memory - Jouer</h2>
<div class="game-setup">
    <form id="setup">
        <label>Nombre de paires (3-12)
            <input type="number" id="pairs" name="pairs" value="6" min="3" max="12">
        </label>
        <button id="start">Démarrer</button>
    </form>
    <div id="moves">Compteur de coup: <span id="movesCount">0</span></div>
</div>

<div id="board" class="board"></div>

<div id="resultModal" class="modal" style="display:none;">
    <div class="modal-body">
        <h3>Partie terminée</h3>
        <p>Votre score: <span id="finalScore"></span></p>
        <a href="<?= $baseUrl ?>/?r=game/index">Rejouer</a>
    </div>
</div>
