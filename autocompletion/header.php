<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Autocomplétion One Piece</title>
</head>
<body>

<header>
    <div class="search-container">
        <input type="text" id="search" placeholder="Tape une lettre ou un nom...">
        <ul id="suggestion-list"></ul>
    </div>
</header>

<script>
const input = document.getElementById('search');
const list = document.getElementById('suggestion-list');

input.addEventListener('input', () => {
    const q = input.value.trim();

    if (q.length === 0) {
        list.innerHTML = '';
        return;
    }

    fetch('suggestions.php?q=' + encodeURIComponent(q))
    .then(response => response.json())
    .then(data => {
        list.innerHTML = '';

        data.forEach(item => {
            const li = document.createElement('li');
            const a = document.createElement('a');
            a.href = 'element.php?id=' + item.id;
            a.textContent = item.suggestion;
            li.appendChild(a);
            list.appendChild(li);
        });
    });
});
</script>
