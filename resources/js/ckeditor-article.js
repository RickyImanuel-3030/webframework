function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
}

async function uploadToServer(file) {
  const form = new FormData();
  form.append('file', file);

  const res = await fetch('/admin/media', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': csrfToken() || '' },
    body: form,
  });

  if (!res.ok) {
    const txt = await res.text().catch(() => '');
    throw new Error(`Upload gagal (${res.status}). ${txt}`);
  }

  return await res.json();
}

function getSelectionRange(root) {
  const selection = window.getSelection();
  if (!selection || !selection.rangeCount) return null;

  const range = selection.getRangeAt(0);
  const ancestor = range.commonAncestorContainer;
  const anchor = ancestor.nodeType === Node.ELEMENT_NODE ? ancestor : ancestor.parentNode;

  if (!anchor || !root.contains(anchor)) return null;
  return range;
}

function closestWithin(node, selector, root) {
  if (!node) return null;

  const element = node.nodeType === Node.ELEMENT_NODE ? node : node.parentElement;
  if (!element) return null;

  const closest = element.closest(selector);
  return closest && root.contains(closest) ? closest : null;
}

function unwrapElement(el) {
  const parent = el.parentNode;
  if (!parent) return;

  while (el.firstChild) {
    parent.insertBefore(el.firstChild, el);
  }

  parent.removeChild(el);
}

function insertHtmlAtCursor(html) {
  document.execCommand('insertHTML', false, html);
}

function placeCaretAtStart(node) {
  if (!node) return;

  const range = document.createRange();
  range.selectNodeContents(node);
  range.collapse(true);

  const selection = window.getSelection();
  selection?.removeAllRanges();
  selection?.addRange(range);
}

function selectNodeContents(node) {
  if (!node) return;

  const range = document.createRange();
  range.selectNodeContents(node);

  const selection = window.getSelection();
  selection?.removeAllRanges();
  selection?.addRange(range);
}

function escapeHtml(value) {
  return String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

function normalizeUrl(url) {
  const trimmed = String(url || '').trim();
  if (!trimmed) return '';

  if (/^(https?:|mailto:|tel:)/i.test(trimmed)) {
    return trimmed;
  }

  return `https://${trimmed}`;
}

const toolbarIcons = {
  heading: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h3v6h10V5h3v14h-3v-5H7v5H4z"/></svg>',
  fontSize: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19h3l1.2-3h7.6l1.2 3h3L14 5h-4zm5.4-6L12 6.7l2.6 6.3z"/></svg>',
  bold: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h7a4 4 0 0 1 0 8H7zm0 8h8a4 4 0 0 1 0 8H7z"/></svg>',
  italic: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 5h9v2h-3.5l-4 10H15v2H6v-2h3.5l4-10H10z"/></svg>',
  underline: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4v7a5 5 0 0 0 10 0V4h-2v7a3 3 0 0 1-6 0V4zM5 20h14v2H5z"/></svg>',
  strike: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11h16v2H4zm8-7c-3.3 0-5.5 1.8-5.5 4.5 0 1.5.8 2.8 2.2 3.7h4.9c1.6.5 2.4 1.2 2.4 2.3 0 1.5-1.3 2.5-3.6 2.5-2 0-3.8-.8-5-2.1l-1.6 1.9C7.3 18.4 9.5 19 12 19c3.8 0 6.2-1.8 6.2-4.8 0-1.3-.5-2.4-1.5-3.2H8.5c-.9-.4-1.5-1-1.5-1.8 0-1.3 1.2-2.2 3.1-2.2 1.7 0 3.1.5 4.3 1.5l1.5-1.9C14.6 4.8 13.4 4 12 4z"/></svg>',
  unorderedList: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h12v2H8zm0 5h12v2H8zm0 5h12v2H8zM4.5 7.5A1.5 1.5 0 1 1 4.5 4a1.5 1.5 0 0 1 0 3.5zm0 5A1.5 1.5 0 1 1 4.5 9a1.5 1.5 0 0 1 0 3.5zm0 5A1.5 1.5 0 1 1 4.5 14a1.5 1.5 0 0 1 0 3.5z"/></svg>',
  orderedList: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6h11v2H9zm0 5h11v2H9zm0 5h11v2H9zM4 4h2v6H4V8H2V6h2zm-1 9h3a2 2 0 1 1 0 4H4v1h3v2H3v-3h3a1 1 0 1 0 0-2H3z"/></svg>',
  link: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.6 13.4a1 1 0 0 0 1.4 1.4l4.2-4.2a3 3 0 0 0-4.2-4.2L9.9 8.5a1 1 0 1 1-1.4-1.4l2.1-2.1a5 5 0 0 1 7 7l-4.2 4.2a3 3 0 0 1-4.2 0zm2.8-2.8a1 1 0 0 0-1.4-1.4L7.8 13.4a3 3 0 0 0 4.2 4.2l2.1-2.1a1 1 0 0 1 1.4 1.4l-2.1 2.1a5 5 0 1 1-7-7z"/></svg>',
  quote: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 18H3v-5c0-3.3 1.8-5.6 5-7l1 1.8C7.1 8.8 6 10.2 6 12h1zm11 0h-4v-5c0-3.3 1.8-5.6 5-7l1 1.8c-1.9 1-3 2.4-3 4.2h1z"/></svg>',
  outdent: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 6h9v2h-9zm0 5h9v2h-9zm0 5h9v2h-9zM4 12l4-4v3h2v2H8v3z"/></svg>',
  indent: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h9v2H4zm0 5h9v2H4zm0 5h9v2H4zm10-4h2V9l4 4-4 4v-3h-2z"/></svg>',
  table: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v14H3zm2 2v2h14V7zm0 4v2h4v-2zm6 0v2h8v-2zm-6 4v2h4v-2zm6 0v2h8v-2z"/></svg>',
  image: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zm2 2v10h12V7zm2 8 2.5-3 2 2.5L15 11l3 4zm1-5.5A1.5 1.5 0 1 1 9 6a1.5 1.5 0 0 1 0 3.5z"/></svg>',
  video: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h11a2 2 0 0 1 2 2v2.5l3.5-2v7L17 13.5V16a2 2 0 0 1-2 2H4z"/></svg>',
  undo: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5a7 7 0 1 1-6.4 9.8l1.8-.8A5 5 0 1 0 12 7H8.4l2.3 2.3-1.4 1.4L4.6 6l4.7-4.7 1.4 1.4L8.4 5z"/></svg>',
  redo: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5a7 7 0 1 0 6.4 9.8l-1.8-.8A5 5 0 1 1 12 7h3.6l-2.3 2.3 1.4 1.4L19.4 6l-4.7-4.7-1.4 1.4L15.6 5z"/></svg>',
  listStyle: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h12v2H8zm0 5h12v2H8zm0 5h12v2H8zM3 5h3v3H3zm0 5h3v3H3zm0 5h3v3H3z"/></svg>',
};

function normalizeFontTags(container) {
  const map = {
    '1': 'text-tiny',
    '2': 'text-small',
    '3': '',
    '4': '',
    '5': 'text-big',
    '6': 'text-huge',
    '7': 'text-huge',
  };

  container.querySelectorAll('font').forEach((font) => {
    const span = document.createElement('span');
    const mappedClass = map[String(font.getAttribute('size') || '').trim()] || '';
    if (mappedClass) {
      span.className = mappedClass;
    }
    span.innerHTML = font.innerHTML;
    font.replaceWith(span);
  });
}

function normalizeBlockDivs(container) {
  container.querySelectorAll('div').forEach((div) => {
    if (div.closest('figure, li, td, th, blockquote, .article-editor-toolbar')) return;

    const p = document.createElement('p');
    p.innerHTML = div.innerHTML.trim() === '' ? '<br>' : div.innerHTML;
    div.replaceWith(p);
  });
}

function cleanSpans(container) {
  container.querySelectorAll('span').forEach((span) => {
    const allowedClasses = ['text-tiny', 'text-small', 'text-big', 'text-huge'];
    const classes = Array.from(span.classList).filter((item) => allowedClasses.includes(item));

    if (classes.length) {
      span.className = classes.join(' ');
    } else {
      span.removeAttribute('class');
    }

    if (!span.attributes.length) {
      unwrapElement(span);
    }
  });
}

function normalizeEditorHtml(html) {
  const container = document.createElement('div');
  container.innerHTML = html;

  normalizeFontTags(container);
  normalizeBlockDivs(container);
  cleanSpans(container);

  return container.innerHTML.trim();
}

function wrapSelectionWithClass(root, className) {
  const range = getSelectionRange(root);
  if (!range) return;

  const fontSpan = closestWithin(range.startContainer, 'span.text-tiny, span.text-small, span.text-big, span.text-huge', root);

  if (range.collapsed) {
    if (fontSpan) {
      fontSpan.className = className;
      selectNodeContents(fontSpan);
    }
    return;
  }

  removeFontSizeClass(root);

  const fragment = range.extractContents();
  const span = document.createElement('span');
  if (className) {
    span.className = className;
  }
  span.appendChild(fragment);
  range.insertNode(span);
  selectNodeContents(span);
}

function removeFontSizeClass(root) {
  const range = getSelectionRange(root);
  if (!range) return;

  root.querySelectorAll('span.text-tiny, span.text-small, span.text-big, span.text-huge').forEach((span) => {
    if (range.intersectsNode(span)) {
      unwrapElement(span);
    }
  });
}

function currentList(root) {
  const selection = window.getSelection();
  const node = selection?.anchorNode;
  return closestWithin(node, 'ol, ul', root);
}

function currentOrderedList(root) {
  const list = currentList(root);
  return list?.tagName?.toLowerCase() === 'ol' ? list : null;
}

function closestBlock(root, node) {
  return closestWithin(node, 'p, div, h2, h3, h4, blockquote, li', root);
}

function selectedBlocks(root) {
  const range = getSelectionRange(root);
  if (!range) return [];

  const blocks = [];
  const walker = document.createTreeWalker(root, NodeFilter.SHOW_ELEMENT, {
    acceptNode(node) {
      if (!node.matches('p, div, h2, h3, h4, blockquote, li')) {
        return NodeFilter.FILTER_SKIP;
      }

      if (!range.intersectsNode(node)) {
        return NodeFilter.FILTER_SKIP;
      }

      return NodeFilter.FILTER_ACCEPT;
    },
  });

  while (walker.nextNode()) {
    const block = walker.currentNode;
    if (!blocks.some((item) => item.contains(block) || block.contains(item))) {
      blocks.push(block);
    }
  }

  if (blocks.length) {
    return blocks;
  }

  const fallback = closestBlock(root, range.startContainer);
  return fallback ? [fallback] : [];
}

function unwrapList(list) {
  const fragment = document.createDocumentFragment();

  Array.from(list.children).forEach((item) => {
    if (item.tagName?.toLowerCase() !== 'li') return;

    const paragraph = document.createElement('p');
    paragraph.innerHTML = item.innerHTML.trim() || '<br>';
    fragment.appendChild(paragraph);
  });

  list.replaceWith(fragment);
}

function convertList(list, targetTag) {
  const replacement = document.createElement(targetTag);

  Array.from(list.attributes).forEach((attribute) => {
    if (targetTag === 'ol' || attribute.name !== 'type') {
      replacement.setAttribute(attribute.name, attribute.value);
    }
  });

  replacement.innerHTML = list.innerHTML;
  list.replaceWith(replacement);
  return replacement;
}

function createListFromBlocks(root, tagName, type) {
  const blocks = selectedBlocks(root);
  if (!blocks.length) {
    insertHtmlAtCursor(`<${tagName}><li><br></li></${tagName}><p><br></p>`);
    placeCaretAtStart(closestWithin(window.getSelection()?.anchorNode, 'li', root));
    return currentList(root);
  }

  const firstBlock = blocks[0];
  const list = document.createElement(tagName);
  firstBlock.parentNode?.insertBefore(list, firstBlock);

  if (tagName === 'ol' && type && type !== '1') {
    list.setAttribute('type', type);
  }

  blocks.forEach((block) => {
    const item = document.createElement('li');
    if (block.tagName?.toLowerCase() === 'li') {
      item.innerHTML = block.innerHTML.trim() || '<br>';
      const parentList = block.parentElement;
      list.appendChild(item);

      if (parentList && parentList.children.length === 1) {
        parentList.remove();
      } else {
        block.remove();
      }
      return;
    }

    item.innerHTML = block.innerHTML.trim() || '<br>';
    list.appendChild(item);
    block.remove();
  });

  placeCaretAtStart(list.querySelector('li'));
  return list;
}

function toggleList(root, tagName, type = '1') {
  const list = currentList(root);

  if (list?.tagName?.toLowerCase() === tagName) {
    unwrapList(list);
    return;
  }

  if (list) {
    const converted = convertList(list, tagName);
    if (tagName === 'ol' && type && type !== '1') {
      converted.setAttribute('type', type);
    }
    if (tagName === 'ol' && (!type || type === '1')) {
      converted.removeAttribute('type');
    }
    placeCaretAtStart(converted.querySelector('li'));
    return;
  }

  createListFromBlocks(root, tagName, type);
}

function upsertLink(root, url) {
  const normalizedUrl = normalizeUrl(url);
  if (!normalizedUrl) return;

  const range = getSelectionRange(root);
  if (!range) return;

  const existingLink = closestWithin(range.startContainer, 'a', root);
  if (existingLink) {
    existingLink.setAttribute('href', normalizedUrl);
    existingLink.setAttribute('target', '_blank');
    existingLink.setAttribute('rel', 'noopener noreferrer');
    return;
  }

  if (range.collapsed) {
    const text = window.prompt('Teks tautan', normalizedUrl) || normalizedUrl;
    insertHtmlAtCursor(
      `<a href="${escapeHtml(normalizedUrl)}" target="_blank" rel="noopener noreferrer">${escapeHtml(text)}</a>`
    );
    return;
  }

  const fragment = range.extractContents();
  const link = document.createElement('a');
  link.href = normalizedUrl;
  link.target = '_blank';
  link.rel = 'noopener noreferrer';
  link.appendChild(fragment);
  range.insertNode(link);
  placeCaretAtStart(link);
}

function applyOrderedListType(root, type) {
  let list = currentOrderedList(root);
  if (!list) {
    const current = currentList(root);
    if (current?.tagName?.toLowerCase() === 'ul') {
      list = convertList(current, 'ol');
    } else {
      list = createListFromBlocks(root, 'ol', type);
    }
  }

  if (!list) return;

  if (!type || type === '1') {
    list.removeAttribute('type');
  } else {
    list.setAttribute('type', type);
  }
}

function createToolbarButton(icon, title, onClick) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'article-editor-btn';
  button.innerHTML = icon;
  button.title = title;
  button.setAttribute('aria-label', title);
  button.addEventListener('mousedown', (event) => event.preventDefault());
  button.addEventListener('click', onClick);
  return button;
}

function createToolbarSelect(options, icon, title, onChange) {
  const wrapper = document.createElement('label');
  wrapper.className = 'article-editor-select-wrap';

  const iconBox = document.createElement('span');
  iconBox.className = 'article-editor-select-icon';
  iconBox.innerHTML = icon;

  const select = document.createElement('select');
  select.className = 'article-editor-select';
  select.setAttribute('aria-label', title);
  select.title = title;

  options.forEach((option) => {
    const item = document.createElement('option');
    item.value = option.value;
    item.textContent = option.label;
    select.appendChild(item);
  });

  select.addEventListener('change', () => onChange(select.value, select));
  wrapper.append(iconBox, select);
  return wrapper;
}

window.initCkeditorArticle = async function(selector, initialHtml) {
  const host = document.querySelector(selector);
  if (!host) return null;

  const target = document.querySelector(host.dataset.target || '#content_html');
  const hidden = target && target.tagName === 'TEXTAREA' ? target : null;
  if (!hidden) return null;

  host.innerHTML = '';
  host.classList.add('article-editor-host');

  const shell = document.createElement('div');
  shell.className = 'article-editor-shell';

  const toolbar = document.createElement('div');
  toolbar.className = 'article-editor-toolbar';

  const content = document.createElement('div');
  content.className = 'article-editor-content';
  content.contentEditable = 'true';
  content.setAttribute('data-placeholder', 'Tulis isi berita di sini...');
  content.innerHTML = initialHtml || '';

  const imageInput = document.createElement('input');
  imageInput.type = 'file';
  imageInput.accept = 'image/*';
  imageInput.className = 'hidden';
  let lastRange = null;

  function saveSelection() {
    const range = getSelectionRange(content);
    if (range) {
      lastRange = range.cloneRange();
    }
  }

  function restoreSelection() {
    if (!lastRange) return;

    const selection = window.getSelection();
    selection?.removeAllRanges();
    selection?.addRange(lastRange);
  }

  function runEditorCommand(callback) {
    content.focus();
    restoreSelection();
    callback();
    saveSelection();
    syncToTextarea();
  }

  const headingSelect = createToolbarSelect([
    { value: 'p', label: 'Paragraf' },
    { value: 'h2', label: 'Heading 2' },
    { value: 'h3', label: 'Heading 3' },
    { value: 'h4', label: 'Heading 4' },
  ], toolbarIcons.heading, 'Heading', (value, select) => {
    runEditorCommand(() => {
      document.execCommand('formatBlock', false, value);
    });
    select.value = 'p';
  });

  const fontSizeSelect = createToolbarSelect([
    { value: 'default', label: 'Font default' },
    { value: 'text-tiny', label: 'Font tiny' },
    { value: 'text-small', label: 'Font small' },
    { value: 'text-big', label: 'Font big' },
    { value: 'text-huge', label: 'Font huge' },
  ], toolbarIcons.fontSize, 'Ukuran font', (value, select) => {
    runEditorCommand(() => {
      if (value === 'default') {
        removeFontSizeClass(content);
      } else {
        wrapSelectionWithClass(content, value);
      }
    });
    select.value = 'default';
  });

  const orderedStyleSelect = createToolbarSelect([
    { value: '1', label: 'Number 1,2,3' },
    { value: 'A', label: 'Huruf A,B,C' },
    { value: 'a', label: 'Huruf a,b,c' },
    { value: 'I', label: 'Roman I,II' },
    { value: 'i', label: 'Roman i,ii' },
  ], toolbarIcons.listStyle, 'Gaya numbered list', (value) => {
    runEditorCommand(() => {
      applyOrderedListType(content, value);
    });
  });

  toolbar.append(
    headingSelect,
    fontSizeSelect,
    createToolbarButton(toolbarIcons.bold, 'Bold', () => runEditorCommand(() => document.execCommand('bold'))),
    createToolbarButton(toolbarIcons.italic, 'Italic', () => runEditorCommand(() => document.execCommand('italic'))),
    createToolbarButton(toolbarIcons.underline, 'Underline', () => runEditorCommand(() => document.execCommand('underline'))),
    createToolbarButton(toolbarIcons.strike, 'Strikethrough', () => runEditorCommand(() => document.execCommand('strikeThrough'))),
    createToolbarButton(toolbarIcons.unorderedList, 'Bullet list', () => runEditorCommand(() => toggleList(content, 'ul'))),
    createToolbarButton(toolbarIcons.orderedList, 'Numbered list', () => runEditorCommand(() => toggleList(content, 'ol'))),
    orderedStyleSelect,
    createToolbarButton(toolbarIcons.link, 'Insert link', () => {
      saveSelection();
      const url = window.prompt('Masukkan URL tautan');
      if (!url) return;
      runEditorCommand(() => {
        upsertLink(content, url);
      });
    }),
    createToolbarButton(toolbarIcons.quote, 'Blockquote', () => runEditorCommand(() => document.execCommand('formatBlock', false, 'blockquote'))),
    createToolbarButton(toolbarIcons.outdent, 'Outdent', () => runEditorCommand(() => document.execCommand('outdent'))),
    createToolbarButton(toolbarIcons.indent, 'Indent', () => runEditorCommand(() => document.execCommand('indent'))),
    createToolbarButton(toolbarIcons.table, 'Insert table', () => {
      saveSelection();
      const rows = Math.max(1, Number.parseInt(window.prompt('Jumlah baris', '2') || '2', 10) || 2);
      const cols = Math.max(1, Number.parseInt(window.prompt('Jumlah kolom', '2') || '2', 10) || 2);
      let html = '<figure class="table"><table><tbody>';
      for (let row = 0; row < rows; row += 1) {
        html += '<tr>';
        for (let col = 0; col < cols; col += 1) {
          html += '<td>Kolom</td>';
        }
        html += '</tr>';
      }
      html += '</tbody></table></figure><p><br></p>';
      runEditorCommand(() => {
        insertHtmlAtCursor(html);
      });
    }),
    createToolbarButton(toolbarIcons.image, 'Upload image', () => {
      saveSelection();
      imageInput.click();
    }),
    createToolbarButton(toolbarIcons.video, 'Embed video', () => {
      saveSelection();
      const url = window.prompt('Masukkan tautan video YouTube atau Vimeo');
      if (!url) return;
      runEditorCommand(() => {
        insertHtmlAtCursor(`<figure class="media"><oembed url="${url.replace(/"/g, '&quot;')}"></oembed></figure><p><br></p>`);
      });
    }),
    createToolbarButton(toolbarIcons.undo, 'Undo', () => runEditorCommand(() => document.execCommand('undo'))),
    createToolbarButton(toolbarIcons.redo, 'Redo', () => runEditorCommand(() => document.execCommand('redo'))),
  );

  shell.append(toolbar, content, imageInput);
  host.appendChild(shell);

  document.execCommand('defaultParagraphSeparator', false, 'p');

  async function onImageSelected() {
    const [file] = imageInput.files || [];
    if (!file) return;

    try {
      const data = await uploadToServer(file);
      runEditorCommand(() => {
        insertHtmlAtCursor(`<figure class="image image-style-block"><img src="${data.url}" alt=""><figcaption></figcaption></figure><p><br></p>`);
      });
    } catch (error) {
      window.alert(error instanceof Error ? error.message : 'Upload gambar gagal.');
    } finally {
      imageInput.value = '';
    }
  }

  function syncToTextarea() {
    hidden.value = normalizeEditorHtml(content.innerHTML);
  }

  imageInput.addEventListener('change', onImageSelected);
  content.addEventListener('input', syncToTextarea);
  content.addEventListener('blur', syncToTextarea);
  content.addEventListener('mouseup', saveSelection);
  content.addEventListener('keyup', saveSelection);
  content.addEventListener('focus', saveSelection);
  toolbar.addEventListener('click', () => {
    window.setTimeout(syncToTextarea, 0);
  });
  toolbar.addEventListener('change', () => {
    window.setTimeout(syncToTextarea, 0);
  });

  syncToTextarea();

  return {
    getData() {
      syncToTextarea();
      return hidden.value;
    },
    focus() {
      content.focus();
    },
  };
};
