
/* Qo‘shimcha brauzer namunalari; ma’lumot serverga yuborilmaydi. */

const cards = [...document.querySelectorAll('.card[data-topics]')];
const categories = [...document.querySelectorAll('[data-category]')];
const status = document.querySelector('.filter-status');

let currentCategory = 'all';
let currentQuery = '';

function applyFilter() {
  let visible = 0;

  for (const card of cards) {
    const topicMatch = currentCategory === 'all' ||
      card.dataset.topics.split(' ').includes(currentCategory);

    const textMatch = card.textContent.toLocaleLowerCase('uz').includes(currentQuery);

    card.hidden = !(topicMatch && textMatch);

    if (!card.hidden) visible++;
  }

  if (status) {
    status.textContent = `${visible} ta maqola topildi.`;
    status.classList.toggle('sr-only', visible > 0);
  }
}

categories.forEach(button => button.addEventListener('click', () => {
  currentCategory = button.dataset.category;
  currentQuery = '';

  categories.forEach(item => {
    const active = item === button;
    item.setAttribute('aria-pressed', String(active));
    item.classList.toggle('is-selected', active);
  });

  applyFilter();
}));

const dialog = document.querySelector('.search-dialog');

document.querySelector('[data-search-open]')?.addEventListener('click', () => {
  if (!dialog) return;
  dialog.showModal();
  dialog.querySelector('input')?.focus();
});

document.querySelectorAll('.search-form').forEach(form => {
  form.addEventListener('submit', event => {
    event.preventDefault();

    currentCategory = 'all';
    currentQuery = form.elements.q.value.trim().toLocaleLowerCase('uz');

    categories.forEach(item => {
      const active = item.dataset.category === 'all';
      item.setAttribute('aria-pressed', String(active));
      item.classList.toggle('is-selected', active);
    });

    applyFilter();

    if (dialog?.open) dialog.close();

    location.hash = 'maqolalar';
  });
});

document.querySelectorAll('.mobile-menu a').forEach(link => {
  link.addEventListener('click', () => {
    document.querySelector('.mobile-menu').open = false;
  });
});

const chatForm = document.querySelector('.chat-form');

chatForm?.addEventListener('submit', event => {
  event.preventDefault();

  const input = chatForm.elements.xabar;
  const text = input.value.trim();

  if (!text) return;

  const box = document.createElement('div');
  box.className = 'message';

  const name = document.createElement('strong');
  name.textContent = 'Siz · mahalliy namuna';

  const paragraph = document.createElement('p');
  paragraph.textContent = text;

  box.append(name, paragraph);

  const messages = document.querySelector('.messages');
  messages.append(box);
  messages.scrollTop = messages.scrollHeight;

  input.value = '';
  input.focus();
});
