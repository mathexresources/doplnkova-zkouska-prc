const api = (action, data) =>
    fetch(`api.php?action=${action}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    }).then(r => r.json());

const wordInput = document.getElementById('word');
const list = document.getElementById('list');

function word() {
    return wordInput.value.toLowerCase();
}

function load() {
    if (!/^[a-z]{4}$/.test(word())) return;

    api('list', { word: word() }).then(todos => {
        list.innerHTML = '';

        todos.forEach(t => {
            const li = document.createElement('li');
            li.className = 'flex items-center gap-2 animate__animated animate__fadeInLeft';

            li.innerHTML = `
                <input type="checkbox" ${t.done ? 'checked' : ''}
                    onclick="toggleTodo('${t.id}')">
                <input value="${t.text}"
                    class="flex-1 bg-transparent border-b"
                    onchange="editTodo('${t.id}', this.value)">
                <button onclick="deleteTodo('${t.id}')">✖</button>
            `;
            list.appendChild(li);
        });
    });
}

function addTodo() {
    api('add', {
        word: word(),
        text: document.getElementById('newTodo').value
    }).then(() => {
        document.getElementById('newTodo').value = '';
        load();
    });
}

function toggleTodo(id) {
    api('toggle', { word: word(), id }).then(load);
}

function editTodo(id, text) {
    api('edit', { word: word(), id, text });
}

function deleteTodo(id) {
    api('delete', { word: word(), id }).then(load);
}

wordInput.addEventListener('input', load);
