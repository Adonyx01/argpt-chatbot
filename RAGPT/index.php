<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mini IA PHP</title>

<style>
body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(120deg, #0f0f1a 0%, #1b1f3b 50%, #0a0a14 100%);
    font-family: "Inter", system-ui, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}


body::before {
    content: "";
    position: absolute;
    inset: 0;
    background: 
        radial-gradient(circle at 20% 30%, #4f7cff88, transparent 40%),
        radial-gradient(circle at 80% 70%, #6d5cff99, transparent 45%);
    filter: blur(80px);
    z-index: 0;
}


.chat-container {
    position: relative;
    z-index: 1;
    width: 420px;
    height: 620px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(20px);
    border-radius: 22px;
    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 0 30px 80px rgba(0,0,0,0.6);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}


.header {
    padding: 18px;
    text-align: center;
    font-size: 18px;
    font-weight: 600;
    color: white;
    background: linear-gradient(90deg, #4f7cff, #6d5cff);
}


.notice {
    font-size: 12px;
    color: #ccc;
    text-align: center;
    padding: 8px;
    background: rgba(255,255,255,0.05);
}


.messages {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
}


.message {
    max-width: 75%;
    padding: 12px 16px;
    margin: 10px 0;
    border-radius: 18px;
    font-size: 14px;
    line-height: 1.4;
    backdrop-filter: blur(10px);
}


.user {
    margin-left: auto;
    background: linear-gradient(135deg, #4f7cff, #6d5cff);
    color: white;
    border-bottom-right-radius: 6px;
}


.ia {
    background: rgba(255,255,255,0.12);
    color: white;
    border-bottom-left-radius: 6px;
}


.footer {
    display: flex;
    padding: 12px;
    gap: 10px;
    background: rgba(0,0,0,0.3);
    backdrop-filter: blur(15px);
}


.footer input {
    flex: 1;
    padding: 14px;
    border-radius: 12px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.12);
    color: white;
}


.footer button {
    padding: 0 22px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #4f7cff, #6d5cff);
    color: white;
    font-weight: 600;
    transition: 0.3s;
}

.footer button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #6d5cffaa;
}

</style>
</head>

<body>

<div class="chat-container">
    <div class="header">
        A&R GPT
    </div>

    <div class="notice">
    <p><strong>Commandes disponibles :</strong></p>

    <ul>
        <li>
            <strong>apprendre : Question = Réponse</strong><br>
            ➜ Apprendre une nouvelle réponse à l’IA
        </li>

        <li>
            <strong>mail : email + sujet + message</strong><br>
            ➜ Envoyer un email via Gmail
        </li>

        <li>
            <strong>recherche : question</strong><br>
            ➜ Lancer une recherche Google (3 résultats max)
        </li>

        <li>
            <strong>rechercher : question</strong><br>
            ➜ Variante de la commande recherche
        </li>
    </ul>
</div>

    <div class="messages" id="messages"></div>

    <div class="footer">
        <input type="text" id="input" placeholder="Écris ton message...">
        <button onclick="envoyer()">▶</button>
    </div>
</div>

<script>
const input = document.getElementById("input");
const messages = document.getElementById("messages");

input.addEventListener("keydown", e => {
    if (e.key === "Enter") envoyer();
});

function envoyer() {
    const text = input.value.trim();
    if (!text) return;

    ajouterMessage("Utilisateur", text, "user");
    input.value = "";

    const loadingId = ajouterMessage("IA", "⏳ Réflexion en cours...", "ia");

    fetch("action.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: text })
    })
    .then(res => {
        if (!res.ok) throw new Error("Erreur serveur");
        return res.json();
    })
    .then(data => {
        mettreAJourMessage(loadingId, "IA", data.ia ?? "❌ Réponse vide", "ia");
    })
    .catch(err => {
        mettreAJourMessage(loadingId, "IA", "❌ Erreur de communication", "ia");
        console.error(err);
    });
}

function ajouterMessage(auteur, texte, classe) {
    const div = document.createElement("div");
    div.className = "message " + classe;
    div.textContent = `${auteur} : ${texte}`;
    messages.appendChild(div);
    messages.scrollTop = messages.scrollHeight;
    return div;
}

function mettreAJourMessage(div, auteur, texte, classe) {
    div.className = "message " + classe;
    div.textContent = `${auteur} : ${texte}`;
    messages.scrollTop = messages.scrollHeight;
}
</script>


</body>
</html>
