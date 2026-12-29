/*
| Administration FIPME.
| Chargé dans l'en-tête : les réglages d'affichage s'appliquent avant le premier rendu.
*/
(function () {
    'use strict';

    const root = document.documentElement;
    const STORAGE_KEY = 'fipme-admin';

    /* Mode clair ou sombre, menu réduit ou non */

    function loadSettings() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        } catch {
            return {};
        }
    }

    const settings = loadSettings();

    function applySettings() {
        root.dataset.theme = settings.theme === 'dark' ? 'dark' : 'light';
        root.dataset.bsTheme = root.dataset.theme;
        root.dataset.sidebarState = settings.sidebar === 'collapsed' ? 'collapsed' : 'expanded';
    }

    function changeSetting(name, value) {
        settings[name] = value;

        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
        } catch { /* Navigation privée : le réglage vaut pour cette page seulement. */ }

        applySettings();
    }

    applySettings();

    function setUpTheme() {
        const button = document.getElementById('themeToggle');

        if (!button) {
            return;
        }

        const refreshIcon = () => {
            button.firstElementChild.className = root.dataset.theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        };

        refreshIcon();
        button.addEventListener('click', () => {
            changeSetting('theme', root.dataset.theme === 'dark' ? 'light' : 'dark');
            refreshIcon();
        });
    }

    function setUpSidebar() {
        const button = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (!button) {
            return;
        }

        const isDrawer = () => window.matchMedia('(max-width: 991.98px)').matches;

        const refreshState = () => {
            button.setAttribute('aria-expanded', String(isDrawer() ? sidebar.classList.contains('is-open') : settings.sidebar !== 'collapsed'));
        };

        const openDrawer = (isOpen) => {
            sidebar.classList.toggle('is-open', isOpen);
            overlay.classList.toggle('is-open', isOpen);
            refreshState();
        };

        button.addEventListener('click', () => {
            if (isDrawer()) {
                openDrawer(!sidebar.classList.contains('is-open'));
            } else {
                changeSetting('sidebar', settings.sidebar === 'collapsed' ? 'expanded' : 'collapsed');
                refreshState();
            }
        });

        overlay.addEventListener('click', () => openDrawer(false));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open')) {
                openDrawer(false);
                button.focus();
            }
        });

        refreshState();
    }

    function setUpPasswords() {
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            const input = document.getElementById(button.dataset.togglePassword);

            button.addEventListener('click', () => {
                const isVisible = input.type === 'password';

                input.type = isVisible ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(isVisible));
                button.firstElementChild.className = isVisible ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
    }

    /* Une suppression se confirme toujours */

    function setUpConfirmations() {
        const modal = document.getElementById('confirmModal');

        if (!modal) {
            return;
        }

        let pendingForm = null;

        document.addEventListener('submit', (event) => {
            if (!event.target.matches('form[data-confirm]')) {
                return;
            }

            event.preventDefault();
            pendingForm = event.target;
            document.getElementById('confirmText').textContent = pendingForm.dataset.confirm;
            bootstrap.Modal.getOrCreateInstance(modal).show();
        });

        document.getElementById('confirmButton').addEventListener('click', () => pendingForm?.submit());
    }

    function setUpImagePreview() {
        document.querySelectorAll('input[data-preview]').forEach((input) => {
            const preview = document.getElementById(input.dataset.preview);

            input.addEventListener('change', () => {
                const [file] = input.files;

                if (file && file.type.startsWith('image/')) {
                    preview.querySelector('img').src = URL.createObjectURL(file);
                    preview.hidden = false;
                }
            });
        });
    }

    /* Taille du logo : l'aperçu suit le curseur */

    function setUpLogoSizes() {
        document.querySelectorAll('input[data-logo-size]').forEach((input) => {
            const preview = document.getElementById(`${input.id}-preview`);
            const size = document.getElementById(`${input.id}-size`);

            const refresh = () => {
                preview.style.setProperty('--logo-size', `${input.value}px`);
                size.textContent = `${input.value} px`;
            };

            input.addEventListener('input', refresh);
            refresh();
        });
    }

    /* Un fichier trop lourd est signalé tout de suite, sans attendre la fin de l'envoi */

    function setUpFileLimits() {
        document.querySelectorAll('input[data-max-megabytes]').forEach((input) => {
            input.addEventListener('change', () => {
                const limit = Number(input.dataset.maxMegabytes);
                const isTooHeavy = [...input.files].some((file) => file.size > limit * 1024 * 1024);

                input.setCustomValidity(isTooHeavy ? `Ce fichier dépasse ${limit} Mo. Choisissez-en un plus léger.` : '');
                input.reportValidity();
            });
        });
    }

    /* Un long texte peut prendre des heures : la session reste ouverte tant que la page l'est */

    function keepSessionOpen() {
        setInterval(() => fetch(location.href, { method: 'HEAD' }).catch(() => {}), 10 * 60 * 1000);
    }

    /* Éditeur de texte : le champ d'origine reste la valeur envoyée, et le serveur la nettoie */

    const EDITOR_ACTIONS = [
        { label: 'Texte', title: 'Paragraphe', command: 'formatBlock', value: 'p' },
        { label: 'Titre', title: 'Titre', command: 'formatBlock', value: 'h2' },
        { label: 'Sous-titre', title: 'Sous-titre', command: 'formatBlock', value: 'h3' },
        { icon: 'bi-type-bold', title: 'Gras', command: 'bold', isToggle: true },
        { icon: 'bi-type-italic', title: 'Italique', command: 'italic', isToggle: true },
        { icon: 'bi-list-ul', title: 'Liste à puces', command: 'insertUnorderedList', isToggle: true },
        { icon: 'bi-list-ol', title: 'Liste numérotée', command: 'insertOrderedList', isToggle: true },
        { icon: 'bi-quote', title: 'Citation', command: 'formatBlock', value: 'blockquote' },
        { icon: 'bi-link-45deg', title: 'Ajouter un lien', command: 'link' },
        { icon: 'bi-eraser', title: 'Effacer la mise en forme et les liens', command: 'clear' },
    ];

    function setUpEditor(textarea) {
        const editor = document.createElement('div');
        editor.className = 'editor';
        editor.innerHTML = `
            <div class="editor-bar" role="toolbar" aria-label="Mise en forme"></div>
            <div class="editor-link" hidden>
                <input type="url" class="form-control form-control-sm" placeholder="https://…" aria-label="Adresse du lien">
                <button type="button" class="btn btn-primary btn-sm">Ajouter</button>
            </div>
            <div class="editor-text" contenteditable="true" role="textbox" aria-multiline="true"></div>`;

        const bar = editor.querySelector('.editor-bar');
        const linkRow = editor.querySelector('.editor-link');
        const linkInput = linkRow.querySelector('input');
        const text = editor.querySelector('.editor-text');
        const label = document.querySelector(`label[for="${textarea.id}"]`);
        const toggles = [];
        let savedRange = null;

        text.innerHTML = textarea.value.trim() || '<p><br></p>';
        text.setAttribute('aria-label', label.textContent.trim());

        const save = () => {
            // Un bloc collé depuis un e-mail devient un paragraphe, seul format gardé par le site.
            text.querySelectorAll('div').forEach((block) => {
                if (!block.querySelector('p, div, ul, ol, h2, h3, blockquote')) {
                    const paragraph = document.createElement('p');
                    paragraph.append(...block.childNodes);
                    block.replaceWith(paragraph);
                }
            });
            textarea.value = text.textContent.trim() ? text.innerHTML : '';
        };

        const refreshToggles = () => {
            toggles.forEach(({ button, command }) => button.setAttribute('aria-pressed', String(document.queryCommandState(command))));
        };

        const run = (action) => {
            if (action.command === 'link') {
                const selection = document.getSelection();
                savedRange = selection.rangeCount && text.contains(selection.anchorNode) ? selection.getRangeAt(0).cloneRange() : null;
                linkRow.hidden = !linkRow.hidden;
                linkRow.hidden ? text.focus() : linkInput.focus();
                return;
            }

            text.focus();

            if (action.command === 'clear') {
                document.execCommand('removeFormat');
                document.execCommand('unlink');
                document.execCommand('formatBlock', false, 'p');
            } else {
                document.execCommand(action.command, false, action.value);
            }

            refreshToggles();
        };

        const addLink = () => {
            const address = linkInput.value.trim();

            linkRow.hidden = true;
            linkInput.value = '';
            text.focus();

            if (!address) {
                return;
            }

            const url = /^(https?:\/\/|mailto:|\/)/i.test(address) ? address : `https://${address}`;
            const selection = document.getSelection();

            if (savedRange) {
                selection.removeAllRanges();
                selection.addRange(savedRange);
            }

            if (selection.isCollapsed) {
                const link = document.createElement('a');
                link.href = url;
                link.textContent = address;
                document.execCommand('insertHTML', false, link.outerHTML);
            } else {
                document.execCommand('createLink', false, url);
            }
        };

        EDITOR_ACTIONS.forEach((action) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.title = action.title;

            if (action.icon) {
                button.setAttribute('aria-label', action.title);
                button.innerHTML = `<i class="bi ${action.icon}" aria-hidden="true"></i>`;
            } else {
                button.textContent = action.label;
            }

            if (action.isToggle) {
                button.setAttribute('aria-pressed', 'false');
                toggles.push({ button, command: action.command });
            }

            button.addEventListener('mousedown', (event) => event.preventDefault());
            button.addEventListener('click', () => run(action));
            bar.append(button);
        });

        linkRow.querySelector('button').addEventListener('click', addLink);
        linkInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addLink();
            }
        });

        text.addEventListener('keyup', refreshToggles);
        text.addEventListener('mouseup', refreshToggles);
        label.addEventListener('click', () => text.focus());
        textarea.form.addEventListener('submit', save);

        document.execCommand('defaultParagraphSeparator', false, 'p');
        textarea.hidden = true;
        textarea.after(editor);
    }

    document.addEventListener('DOMContentLoaded', () => {
        setUpTheme();
        setUpSidebar();
        setUpPasswords();
        setUpConfirmations();
        setUpImagePreview();
        setUpFileLimits();
        setUpLogoSizes();
        document.querySelectorAll('textarea[data-editor]').forEach((textarea) => {
            setUpEditor(textarea);
            keepSessionOpen();
        });

        const toast = document.querySelector('.toast');

        if (toast) {
            bootstrap.Toast.getOrCreateInstance(toast).show();
        }
    });
})();
