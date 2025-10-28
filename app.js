async function ajouterNote() {
    const titre = document.getElementById('titre').value;
    const contenu = document.getElementById('contenu').value;

    if (titre && contenu) {
        await fetch('api/add_note.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ titre, contenu })
        });

        document.getElementById('titre').value = '';
        document.getElementById('contenu').value = '';
        chargerNotes();
    } else {
        alert('Remplis tous les champs !');
    }
}

async function chargerNotes() {
    const response = await fetch('api/get_notes.php');
    const notes = await response.json();

    const notesContainer = document.getElementById('notes');
    notesContainer.innerHTML = '';

    notes.forEach(note => {
        const noteDiv = document.createElement('div');
        noteDiv.className = 'note';

        noteDiv.innerHTML = `
            <h3>${note.titre}</h3>
            <p>${note.contenu}</p>
            <small>Créé le ${note.date_creation}</small>
            <br>
            <button onclick="supprimerNote(${note.id})">Supprimer</button>
            <button onclick="editerNote(${note.id}, '${note.titre}', '${note.contenu}')">Modifier</button>
        `;

        notesContainer.appendChild(noteDiv);
    });
}

async function supprimerNote(id) {
    if (confirm('Supprimer cette note ?')) {
        await fetch('api/delete_note.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id })
        });
        chargerNotes();
    }
}

function editerNote(id, titre, contenu) {
    const nouveauTitre = prompt('Modifier le titre :', titre);
    const nouveauContenu = prompt('Modifier le contenu :', contenu);

    if (nouveauTitre !== null && nouveauContenu !== null) {
        fetch('api/update_note.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id, titre: nouveauTitre, contenu: nouveauContenu })
        }).then(() => chargerNotes());
    }
}

// Charger les notes au démarrage
chargerNotes();
