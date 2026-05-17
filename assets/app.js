// === Frontend: consume el backend PHP via fetch ===

const API = './api/tasks.php'

const $form  = document.getElementById('task-form')
const $input = document.getElementById('task-input')
const $list  = document.getElementById('task-list')
const $stats = document.getElementById('stats-box')

/** Load and render all tasks from the PHP backend */
async function loadTasks() {
  try {
    const res   = await fetch(API)
    const tasks = await res.json()
    renderTasks(tasks)
  } catch (e) {
    $list.innerHTML = `<li class="loading">Error: ${e.message}</li>`
  }
}

function renderTasks(tasks) {
  if (!tasks.length) {
    $list.innerHTML = `<li class="loading">No hay tareas — agregá una arriba ↑</li>`
    return
  }
  $list.innerHTML = tasks
    .map(t => `
      <li class="${t.done ? 'done' : ''}" data-id="${t.id}">
        <button class="check" data-action="toggle">${t.done ? '✓' : '○'}</button>
        <span class="text">${escapeHtml(t.text)}</span>
        <button class="del" data-action="delete">✕</button>
      </li>
    `).join('')
}

function escapeHtml(s) {
  return s.replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]))
}

/** Add a new task */
$form.addEventListener('submit', async e => {
  e.preventDefault()
  const text = $input.value.trim()
  if (!text) return
  await fetch(API, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ text }),
  })
  $input.value = ''
  loadTasks()
  loadStats()
})

/** Delegate clicks on the task list */
$list.addEventListener('click', async e => {
  const btn = e.target.closest('button')
  if (!btn) return
  const li = btn.closest('li')
  const id = li.dataset.id
  const action = btn.dataset.action

  if (action === 'toggle') {
    await fetch(`${API}?toggle=${id}`, { method: 'POST' })
  } else if (action === 'delete') {
    await fetch(`${API}?id=${id}`, { method: 'DELETE' })
  }
  loadTasks()
  loadStats()
})

/** Server stats */
async function loadStats() {
  try {
    const res  = await fetch('./api/stats.php')
    const data = await res.json()
    $stats.textContent = JSON.stringify(data, null, 2)
  } catch (e) {
    $stats.textContent = `Error: ${e.message}`
  }
}

// Initial load
loadTasks()
loadStats()
