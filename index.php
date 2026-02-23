<link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
<script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>

<input id="filenameee" placeholder="Nom du fichier.md" style="margin-bottom: 10px;">
<button onclick="saveContent()">Sauvegarder</button>

<textarea id="my-editor"></textarea>

<script>
    // Initialisation de l'éditeur "à la Obsidian"
    const easyMDE = new EasyMDE({
        element: document.getElementById('my-editor'),
        spellChecker: false,
        autosave: { enabled: true, uniqueId: "myEditor" },
        placeholder: "Tape ton # Titre ou tes **gras** ici...",
        // On peut cacher la barre d'outils si tu veux le look minimaliste
        toolbar: ["bold", "italic", "heading", "|", "quote", "unordered-list", "link", "preview"],
    });

    async function saveContent() {
        // On récupère le texte Markdown pur depuis l'éditeur
        const content = easyMDE.value(); 
        const filename = document.getElementById('filenameee').value;

        if(!filename) return alert("Nom du fichier manquant !");

        const data = "content=" + encodeURIComponent(content) + 
                     "&filename=" + encodeURIComponent(filename);

        const response = await fetch('save.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: data
        });

        const result = await response.text();
        alert(result);
    }
</script>