<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class MiniIA
{
    /* =======================
       🔍 GOOGLE SEARCH CONFIG
       ======================= */
    private string $googleApiKey = "TA_CLE_GOOGLE_API";
    private string $googleCx     = "TON_CX_GOOGLE";

    private array $salutations;
    private array $remerciements;

    public function __construct()
    {
        if (!isset($_SESSION["memoire"]) || !is_array($_SESSION["memoire"])) {
            $_SESSION["memoire"] = [];
        }

        $this->salutations = [
            "bonjour","salut","hello","yo","hey","bonsoir","bjr","cc","coucou"
        ];

        $this->remerciements = ["merci","thanks","thx"];
    }

    /* =======================
       🧠 RÉPONSE PRINCIPALE
       ======================= */
    public function repondre(string $message): string
    {
        $message = trim($message);
        if ($message === "") {
            return "❌ Message vide.";
        }

        $lower = mb_strtolower($message);

        /* RÉPONSES DIRECTES */
        if (preg_match('/lettres.*alphabet|alphabet.*lettres/i', $lower)) {
            return "🔤 Alphabet :\nA B C D E F G H I J K L M\nN O P Q R S T U V W X Y Z";
        }

        if (preg_match('/chiffres|nombres/i', $lower)) {
            return "🔢 Chiffres : 0 1 2 3 4 5 6 7 8 9";
        }

        if (preg_match('/jours.*semaine/i', $lower)) {
            return "📅 Lundi, Mardi, Mercredi, Jeudi, Vendredi, Samedi, Dimanche";
        }

        if (preg_match('/mois.*année/i', $lower)) {
            return "📆 Janvier à Décembre";
        }

        /* 🔍 GOOGLE SEARCH */
        if (strpos($lower, "recherche :") === 0 || strpos($lower, "rechercher :") === 0) {
            $q = trim(str_replace(["recherche :", "rechercher :"], "", $message));
            return $q ? $this->rechercheGoogle($q) : "❌ Précise la recherche.";
        }

        /* 📩 MAIL (DÉSACTIVÉ PROPREMENT) */
        if (strpos($lower, "mail :") === 0) {
            return "🚫 Envoi email désactivé sur ce serveur.";
        }

        /* 🧠 APPRENTISSAGE */
        if (strpos($lower, "apprendre") === 0) {
            return $this->apprendre($message);
        }

        /* SALUTATIONS */
        foreach ($this->salutations as $s) {
            if (strpos($lower, $s) !== false) {
                return "👋 Bonjour !";
            }
        }

        /* REMERCIEMENTS */
        foreach ($this->remerciements as $m) {
            if (strpos($lower, $m) !== false) {
                return "🙏 Avec plaisir.";
            }
        }

        /* MÉMOIRE */
        foreach ($_SESSION["memoire"] as $q => $r) {
            if ($this->correspond($lower, mb_strtolower($q))) {
                return $r;
            }
        }

        return "🤔 Je ne sais pas encore.\n👉 apprendre : Question = Réponse\n👉 recherche : question";
    }

    /* =======================
       🧠 APPRENTISSAGE
       ======================= */
    private function apprendre(string $message): string
    {
        if (!str_contains($message, "=")) {
            return "⚠️ apprendre : Question = Réponse";
        }

        $message = str_replace("apprendre :", "", $message);
        [$q, $r] = array_map("trim", explode("=", $message, 2));

        if ($q && $r) {
            $_SESSION["memoire"][$q] = $r;
            return "✅ Appris.";
        }

        return "❌ Apprentissage invalide.";
    }

    private function correspond(string $a, string $b): bool
    {
        return strpos($a, $b) !== false || levenshtein($a, $b) <= 4;
    }

    /* =======================
       🔍 GOOGLE SEARCH
       ======================= */
    private function rechercheGoogle(string $question): string
    {
        $url = "https://www.googleapis.com/customsearch/v1?"
             . "key={$this->googleApiKey}&cx={$this->googleCx}"
             . "&q=" . urlencode($question) . "&hl=fr&num=3";

        $json = @file_get_contents($url);
        if (!$json) {
            return "❌ Erreur Google API.";
        }

        $data = json_decode($json, true);
        if (empty($data["items"])) {
            return "🤔 Aucun résultat.";
        }

        $rep = "🔍 Résultats :\n\n";
        $i = 1;

        foreach ($data["items"] as $item) {
            $titre = trim($item["title"]);
            $resume = preg_replace('/\s+/', ' ', trim($item["snippet"]));
            $rep .= "🔹 $i) $titre\n$resume\n\n";
            $i++;
        }

        return $rep;
    }
}
