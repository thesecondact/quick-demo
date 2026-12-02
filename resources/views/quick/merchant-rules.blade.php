<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Merchant Rules — Quick</title>
<style>
:root{
    font-family:system-ui,-apple-system,sans-serif;
    color-scheme:dark;
    color:#e7edf6;
    background:#0c1220
}
*{box-sizing:border-box}
body{margin:0}
header{background:#101a2a;border-bottom:1px solid #263246;padding:20px 30px}
.brand{font-size:24px;font-weight:850}
main{max-width:1200px;margin:35px auto;padding:0 22px}
a{color:#65dac8;text-decoration:none}
h1{font-size:29px;margin:20px 0 6px}
h2{font-size:19px;margin:0 0 18px}
.muted{color:#97a9bf}
.panel{background:#172338;border:1px solid #2b3a50;border-radius:13px;padding:22px;margin-top:22px}
label{display:block;font-size:12px;color:#b6c5d6;margin-bottom:7px}
input,select{
    width:100%;padding:11px;background:#101a2a;
    border:1px solid #3b4b60;border-radius:7px;color:#e7edf6
}
button{
    border:0;border-radius:8px;background:#43bcae;
    color:#081b1c;font-weight:750;padding:11px 15px;
    cursor:pointer
}
button.secondary{background:#273951;color:#dce8f6}
button.danger{background:#492b37;color:#ffc1c9}
.fields{
    display:grid;grid-template-columns:1.2fr 1fr 1fr auto;
    gap:12px;align-items:end
}
.rule{
    border-top:1px solid #29374c;padding:17px 0
}
.rule:first-of-type{border-top:0}
.rule-actions{display:flex;gap:8px}
.alert{padding:13px;border-radius:8px;margin:18px 0;background:#194339}
.error{background:#49242c;color:#ffced5}
.rule-heading{font-weight:700;margin-bottom:10px}
@media(max-width:800px){
    .fields{grid-template-columns:1fr}
}

.rule {
    position:relative;
    padding-right:49px;
}
.rule-delete-form {
    position:absolute;
    right:0;
    top:70px;
    margin:0;
}
.trash-button {
    display:flex;
    align-items:center;
    justify-content:center;
    width:37px;
    height:38px;
    padding:0;
    border:1px solid #714452;
    border-radius:8px;
    background:#39232e;
    color:#ff9daa;
    cursor:pointer;
}
.trash-button:hover {
    background:#67303f;
    color:#fff;
}
@media(max-width:800px) {
    .rule-delete-form {
        position:static;
        margin-top:10px;
    }
}


.rule-reconcile-option {
    display:flex;
    align-items:center;
    gap:8px;
    margin:12px 0 0;
    font-size:12px;
    color:#b6c5d6;
    cursor:pointer;
}
.rule-reconcile-option input {
    width:15px;
    height:15px;
    margin:0;
    accent-color:#43bcae;
}


/* Merchant Rules sorting */
.rule-sort-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:14px;
    flex-wrap:wrap;
}
.rule-sort-header h2 {
    margin:0;
}
.rule-sort-buttons {
    display:flex;
    gap:4px;
    padding:3px;
    background:#101a2a;
    border:1px solid #34465f;
    border-radius:9px;
}
.rule-sort-buttons a {
    color:#b9cadf;
    padding:7px 14px;
    font-size:12px;
    font-weight:700;
    border-radius:6px;
}
.rule-sort-buttons a:hover {
    background:#263b54;
}
.rule-sort-buttons a.active {
    color:#091c20;
    background:#43bcae;
}
.rule-title-line {
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:10px;
}
.rule-title-line .rule-heading {
    margin-bottom:0;
    min-width:0;
    overflow-wrap:anywhere;
}
.rule-move-form {
    display:flex;
    gap:4px;
    flex-shrink:0;
}
.rule-move-form button {
    padding:3px 9px;
    background:#273951;
    color:#e7edf6;
    font-size:14px;
}


/* Merchant rule interactive category and phrase controls */
.quick-rule-category-picker { position:relative; }

.quick-category-trigger {
    width:100%;
    min-height:42px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    text-align:left;
    border:1px solid #3b4b60;
    background:#101a2a !important;
}

.quick-category-options {
    display:flex;
    flex-wrap:wrap;
    gap:7px;
    padding:10px 0 2px;
}

.quick-category-options[hidden] { display:none !important; }

.quick-category-options button {
    padding:8px 11px;
    font-size:12px;
    background:#273951;
    color:#e7edf6;
    border:1px solid #3b4b60;
}

.quick-category-options button[aria-pressed="true"] {
    background:#43bcae;
    color:#081b1c;
    border-color:#43bcae;
}

.quick-rule-phrase-chips {
    display:flex;
    flex-wrap:wrap;
    gap:6px;
    margin-bottom:7px;
}

.quick-rule-phrase-chip {
    display:inline-flex;
    align-items:center;
    gap:7px;
    max-width:100%;
    padding:6px 9px;
    border-radius:7px;
    background:#29405b;
    color:#e7edf6;
    font-size:12px;
    overflow-wrap:anywhere;
}

.quick-rule-phrase-chip button {
    padding:0 3px;
    background:transparent;
    color:#ffb7c1;
    font-size:16px;
}

.quick-rule-add-phrase {
    display:flex;
    gap:6px;
}

.quick-rule-add-phrase input {
    min-width:0;
    flex:1;
}

.quick-rule-add-phrase button {
    flex-shrink:0;
    padding:8px 11px;
    font-size:12px;
}

@media(max-width:800px) {
    .quick-rule-add-phrase { flex-wrap:wrap; }
}


/* quick-merchant-modal-layout-v1 */

.quick-rule-modal {
    width:min(720px, calc(100vw - 28px));
    max-height:calc(100dvh - 36px);
    overflow-y:auto;
    padding:24px;
    background:#192940;
    color:#e7edf6;
    border:1px solid #40536d;
    border-radius:14px;
    box-shadow:0 24px 80px #0009;
}

.quick-rule-modal::backdrop {
    background:rgba(0,0,0,.78);
}

.quick-modal-heading {
    display:flex;
    align-items:start;
    justify-content:space-between;
    gap:16px;
    margin-bottom:22px;
}

.quick-modal-heading h2 {
    margin:0;
    font-size:21px;
    overflow-wrap:anywhere;
}

.quick-modal-close {
    background:#293b54;
    color:#e7edf6;
    padding:7px 12px;
    font-size:19px;
}

.quick-rule-modal .fields {
    display:flex;
    flex-direction:column;
    align-items:stretch;
    gap:17px;
}

.quick-rule-modal .fields > div {
    width:100%;
    min-width:0;
}

.quick-rule-modal .fields > button[type=submit] {
    align-self:flex-end;
    min-width:115px;
    margin-top:8px;
}

.quick-rule-modal .quick-category-options {
    display:flex;
    flex-wrap:wrap;
    gap:7px;
    padding:11px 0;
}

.quick-rule-modal .quick-category-options[hidden] {
    display:none !important;
}

.quick-rule-modal .quick-rule-phrase-editor {
    width:100%;
}

.quick-rule-modal .quick-rule-phrase-chips {
    margin-bottom:10px;
}

.quick-rule-modal .quick-rule-phrase-chip {
    padding:9px 12px;
}

.quick-rule-modal .rule-reconcile-option {
    margin:22px 0 8px;
}

.quick-rule-modal .quick-modal-cancel {
    background:#30445f;
    color:#e7edf6;
}

.quick-modal-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:9px;
    margin-top:20px;
}

.quick-create-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
}

.quick-create-row h2 {
    margin:0;
}

.quick-rule-summary {
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    padding:3px 0 9px;
}

.quick-rule-summary-category {
    display:inline-block;
    background:#29405b;
    border:1px solid #40536d;
    padding:7px 11px;
    border-radius:7px;
    font-size:12px;
    font-weight:700;
}

.quick-rule-summary-phrases {
    display:flex;
    flex-wrap:wrap;
    gap:6px;
    flex:1;
    min-width:140px;
}

.quick-rule-summary-phrase {
    padding:6px 9px;
    background:#273951;
    border-radius:6px;
    color:#cbd9ea;
    font-size:12px;
    overflow-wrap:anywhere;
}

.quick-rule-edit {
    margin-left:auto;
    background:#273951;
    color:#e7edf6;
}

.quick-rule {
    padding-right:49px;
}

.rule {
    padding-top:15px;
    padding-bottom:15px;
}

.rule-delete-form {
    top:42px;
}

@media(max-width:800px) {
    .quick-rule-modal {
        padding:17px;
    }

    .quick-rule-summary {
        align-items:flex-start;
    }

    .rule-delete-form {
        position:absolute;
        right:0;
        top:42px;
    }
}


/* quick-clickable-merchant-words-v1 */
.quick-merchant-word-bank {
    display:flex;
    flex-direction:column;
    gap:9px;
    margin-bottom:12px;
}

.quick-word-bank-heading {
    font-size:12px;
    font-weight:700;
    color:#c7d5e6;
    margin-top:9px;
}

.quick-bank-word-buttons,
.quick-custom-phrases {
    display:flex;
    flex-wrap:wrap;
    gap:6px;
}

.quick-bank-word,
.quick-custom-phrase {
    background:#273951;
    color:#e7edf6;
    border:1px solid #40536d;
    border-radius:6px;
    padding:8px 10px;
    font-size:12px;
}

.quick-bank-word:hover,
.quick-custom-phrase:hover {
    border-color:#43bcae;
}

.quick-bank-word.selected,
.quick-custom-phrase.selected {
    background:#177b75;
    color:white;
    border-color:#43bcae;
}

.quick-matching-preview {
    padding:11px 12px;
    background:#101a2a;
    border:1px solid #3b4b60;
    border-radius:7px;
    color:#f0f5ff;
    font-weight:650;
    font-size:12px;
    min-height:39px;
    overflow-wrap:anywhere;
}

.quick-matching-preview.empty {
    color:#97a9bf;
    font-weight:400;
}

.quick-word-bank-hint {
    font-size:12px;
    color:#97a9bf;
}

.quick-rule-phrase-chips[hidden] {
    display:none !important;
}

.quick-rule-phrase-editor > .quick-rule-add-phrase {
    margin-top:6px;
}

.quick-new-bank-description {
    margin-bottom:6px;
}


/* quick-merchant-footer-cleanup-v1 */
.quick-rule-modal .quick-modal-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:10px;
    margin-top:22px;
    padding-top:15px;
    border-top:1px solid #35475f;
}

.quick-rule-modal .quick-modal-save {
    background:#43bcae;
    color:#081b1c;
    padding:11px 20px;
    min-width:100px;
}

.quick-rule-modal .quick-modal-save:hover {
    background:#58d3c4;
}

.quick-rule-modal .quick-modal-cancel {
    padding:11px 18px;
}

.quick-rule-modal .fields > button[type="submit"] {
    margin:0;
}

</style>
</head>
<body>
<header><span class="brand">quick</span></header>
<main>
<a href="{{ route('quick.index') }}">← Back to Quick</a>
<h1>Merchant Rules</h1>
<p class="muted">
Teach Quick to recognize merchants and categorize future bank transactions automatically.
</p>

@if(session('status'))
<div class="alert">{{ session('status') }}</div>
@endif

@if($errors->any())
<div class="alert error">
@foreach($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif

<section class="panel">
<h2>Create Merchant Rule</h2>
<form method="POST" action="{{ route('quick.merchant-rules.store') }}">
@csrf
<div class="fields">
<div>
<label>Bank description contains</label>
<div class="quick-rule-phrase-editor">
    <input type="hidden" name="match_text" value="{{ old('match_text') }}">
    <div class="quick-rule-phrase-chips"></div>
    <div class="quick-rule-add-phrase">
        <input type="text" maxlength="180"
               placeholder="Add a matching phrase"
               aria-label="New matching phrase">
        <button type="button" class="secondary quick-add-phrase">+ Add</button>
    </div>
</div>
</div>
<div>
<label>Display merchant as</label>
<input name="merchant_name" maxlength="180"
       value="{{ old('merchant_name') }}"
       placeholder="e.g. Phoodery" required>
</div>
<div>
<label>Default category</label>
<div class="quick-rule-category-picker">
    <input type="hidden" name="category_id" value="{{ old('category_id') }}">
    <button type="button" class="secondary quick-category-trigger"
            aria-expanded="false">
        <span class="quick-category-selected">Choose category</span>
        <span aria-hidden="true">▾</span>
    </button>
    <div class="quick-category-options" hidden>
        <button type="button" data-category-id=""
                data-category-name="Uncategorized">Uncategorized</button>
        @foreach($categories as $category)
        <button type="button"
                data-category-id="{{ $category->id }}"
                data-category-name="{{ $category->name }}">
            {{ $category->name }}
        </button>
        @endforeach
    </div>
</div>
</div>
<button type="submit">+ Add Rule</button>
</div>

<label class="rule-reconcile-option">
    <input type="checkbox" name="apply_existing" value="1" checked>
    Update matching existing transactions (preserve assigned categories)
</label>
</form>
<p class="muted" style="font-size:12px">
Matching ignores capitalization. More specific matching phrases take priority.
</p>
</section>

<section class="panel">
<div class="rule-sort-header">
<h2>Saved Rules ({{ $rules->count() }})</h2>
<div class="rule-sort-buttons">
    <a href="{{ route('quick.merchant-rules.index', ['sort' => 'alpha']) }}"
       class="{{ $sort === 'alpha' ? 'active' : '' }}">Alpha</a>
    <a href="{{ route('quick.merchant-rules.index', ['sort' => 'recent']) }}"
       class="{{ $sort === 'recent' ? 'active' : '' }}">Recent</a>
    <a href="{{ route('quick.merchant-rules.index', ['sort' => 'custom']) }}"
       class="{{ $sort === 'custom' ? 'active' : '' }}">Custom</a>
</div>
</div>
<p class="muted" style="font-size:12px;margin-bottom:20px">
Existing rules continue working without matching phrases.
Add a phrase whenever you want broader merchant recognition.
</p>

@if($rules->isEmpty())
<p class="muted">No merchant rules yet.</p>
@endif

@foreach($rules as $rule)
<div class="rule"
     data-bank-description="{{ $bankDescriptions[$rule->id] ?? $rule->merchant_name }}">
<div class="rule-title-line">
<div class="rule-heading">{{ $rule->merchant_name }}</div>
@if($sort === 'custom')
<form method="POST"
      action="{{ route('quick.merchant-rules.move', $rule) }}"
      class="rule-move-form">
    @csrf
    <button type="submit" name="direction" value="up"
            title="Move up" aria-label="Move {{ $rule->merchant_name }} up">↑</button>
    <button type="submit" name="direction" value="down"
            title="Move down" aria-label="Move {{ $rule->merchant_name }} down">↓</button>
</form>
@endif
</div>
<form method="POST"
      action="{{ route('quick.merchant-rules.update', $rule) }}">
@csrf
@method('PATCH')
<div class="fields">
<div>
<label>Bank description contains</label>
<div class="quick-rule-phrase-editor">
    <input type="hidden" name="match_text" value="{{ $rule->match_text ?? '' }}">
    <div class="quick-rule-phrase-chips"></div>
    <div class="quick-rule-add-phrase">
        <input type="text" maxlength="180"
               placeholder="Add a matching phrase"
               aria-label="New matching phrase">
        <button type="button" class="secondary quick-add-phrase">+ Add</button>
    </div>
</div>
</div>
<div>
<label>Merchant name</label>
<input name="merchant_name" maxlength="180"
       value="{{ $rule->merchant_name }}" required>
</div>
<div>
<label>Category</label>
<div class="quick-rule-category-picker">
    <input type="hidden" name="category_id" value="{{ $rule->category_id }}">
    <button type="button" class="secondary quick-category-trigger"
            aria-expanded="false">
        <span class="quick-category-selected">Choose category</span>
        <span aria-hidden="true">▾</span>
    </button>
    <div class="quick-category-options" hidden>
        <button type="button" data-category-id=""
                data-category-name="Uncategorized">Uncategorized</button>
        @foreach($categories as $category)
        <button type="button"
                data-category-id="{{ $category->id }}"
                data-category-name="{{ $category->name }}">
            {{ $category->name }}
        </button>
        @endforeach
    </div>
</div>
</div>
<button class="secondary" type="submit">Save</button>
</div>

<label class="rule-reconcile-option">
    <input type="checkbox" name="apply_existing" value="1" checked>
    Update matching existing transactions (preserve assigned categories)
</label>
</form>

<form class="rule-delete-form" method="POST"
      action="{{ route('quick.merchant-rules.destroy', $rule) }}"
      onsubmit="return confirm('Delete the merchant rule for {{ $rule->merchant_name }}?\\n\\nThis cannot be undone. Existing transactions will NOT be deleted.')">
@csrf
@method('DELETE')
<button class="trash-button" type="submit"
        title="Delete {{ $rule->merchant_name }}"
        aria-label="Delete {{ $rule->merchant_name }}">
    <svg width="17" height="17" viewBox="0 0 24 24"
         fill="none" stroke="currentColor" stroke-width="1.8"
         stroke-linecap="round" stroke-linejoin="round"
         aria-hidden="true">
        <path d="M3 6h18"/>
        <path d="M8 6V4h8v2"/>
        <path d="M19 6l-1 14H6L5 6"/>
        <path d="M10 10v7M14 10v7"/>
    </svg>
</button>
</form>


</div>
@endforeach
</section>
</main>


<script id="quick-rule-interactive-controls" data-version="quick-clickable-merchant-words-v1">
(function () {
    // Category button picker — retains existing behavior.
    document.querySelectorAll('.quick-rule-category-picker').forEach(picker => {
        const hidden = picker.querySelector('[name="category_id"]');
        const trigger = picker.querySelector('.quick-category-trigger');
        const label = picker.querySelector('.quick-category-selected');
        const options = picker.querySelector('.quick-category-options');
        const buttons = [...options.querySelectorAll('[data-category-id]')];

        function refresh() {
            const selected = buttons.find(
                b => b.dataset.categoryId === hidden.value
            ) || buttons[0];

            if (!selected) return;

            label.textContent = selected.dataset.categoryName;
            buttons.forEach(b => b.setAttribute(
                'aria-pressed', String(b === selected)
            ));
        }

        trigger.addEventListener('click', () => {
            options.hidden = !options.hidden;
            trigger.setAttribute('aria-expanded', String(!options.hidden));
        });

        buttons.forEach(b => b.addEventListener('click', () => {
            hidden.value = b.dataset.categoryId;
            options.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            refresh();
        }));

        refresh();
    });

    function parseMatching(value) {
        value = (value || '').trim();

        if (!value) return [];

        if (value.startsWith('@all:')) {
            try {
                const parsed = JSON.parse(value.slice(5));

                if (Array.isArray(parsed) &&
                    parsed.every(p => typeof p === 'string')) {
                    return parsed;
                }
            } catch (error) {}
        }

        return [value];
    }

    function serialize(phrases) {
        if (phrases.length === 0) return '';
        if (phrases.length === 1) return phrases[0];

        return '@all:' + JSON.stringify(phrases);
    }

    document.querySelectorAll('.quick-rule-phrase-editor').forEach(editor => {
        const form = editor.closest('form');
        const hidden = editor.querySelector('[name="match_text"]');
        const oldChips = editor.querySelector('.quick-rule-phrase-chips');
        const customInput = editor.querySelector(
            '.quick-rule-add-phrase input'
        );
        const addButton = editor.querySelector('.quick-add-phrase');

        const rule = editor.closest('.rule');

        let description = rule
            ? rule.dataset.bankDescription
            : '';

        const merchantInput = form.querySelector(
            '[name="merchant_name"]'
        );

        // New rules don't yet have an original transaction.
        // Use whatever bank description the user enters.
        const isNewRule = !rule;

        let phrases = parseMatching(hidden.value);

        // Remove the old duplicate chip display.
        oldChips.hidden = true;

        const wrapper = document.createElement('div');
        wrapper.className = 'quick-merchant-word-bank';

        const heading = document.createElement('div');
        heading.className = 'quick-word-bank-heading';
        heading.textContent =
            'Original bank description — click matching words';

        const bank = document.createElement('div');
        bank.className = 'quick-bank-word-buttons';

        const previewLabel = document.createElement('div');
        previewLabel.className = 'quick-word-bank-heading';
        previewLabel.textContent = 'Matching keywords';

        const preview = document.createElement('div');
        preview.className = 'quick-matching-preview';

        const customArea = document.createElement('div');
        customArea.className = 'quick-custom-phrases';

        const hint = document.createElement('div');
        hint.className = 'quick-word-bank-hint';
        hint.textContent = 'All selected words must match (AND).';

        wrapper.append(
            heading, bank, previewLabel, preview,
            customArea, hint
        );

        editor.before(wrapper);

        function containsPhrase(phrase) {
            return phrases.some(
                p => p.toLowerCase() === phrase.toLowerCase()
            );
        }

        function updatePhrase(candidate) {
            if (!candidate) return false;

            const serialized = serialize(candidate);

            if (serialized.length > 180) {
                alert('Matching keywords exceed the 180-character limit.');
                return false;
            }

            phrases = candidate;
            hidden.value = serialized;
            render();
            return true;
        }

        function togglePhrase(phrase) {
            const existing = phrases.findIndex(
                p => p.toLowerCase() === phrase.toLowerCase()
            );

            if (existing >= 0) {
                updatePhrase(phrases.filter((_, i) => i !== existing));
            } else {
                updatePhrase([...phrases, phrase]);
            }
        }

        function wordsInDescription() {
            return description.trim()
                ? description.trim().split(/\s+/)
                : [];
        }

        function render() {
            bank.replaceChildren();
            customArea.replaceChildren();

            const words = wordsInDescription();
            const uniqueWords = [...new Set(words)];

            uniqueWords.forEach(word => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'quick-bank-word';
                b.textContent = word;

                const selected = containsPhrase(word);
                b.classList.toggle('selected', selected);
                b.setAttribute('aria-pressed', String(selected));

                b.addEventListener('click', () => togglePhrase(word));
                bank.append(b);
            });

            const customPhrases = phrases.filter(
                phrase => !words.some(
                    word => word.toLowerCase() === phrase.toLowerCase()
                )
            );

            if (customPhrases.length) {
                const label = document.createElement('div');
                label.className = 'quick-word-bank-heading';
                label.textContent = 'Additional matching phrases';
                customArea.append(label);

                customPhrases.forEach(phrase => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'quick-custom-phrase selected';
                    button.textContent = phrase + ' ×';
                    button.title = 'Remove matching phrase';
                    button.addEventListener('click', () => togglePhrase(phrase));
                    customArea.append(button);
                });
            }

            preview.textContent = phrases.length
                ? phrases.join(' AND ')
                : 'No matching keywords selected';

            preview.classList.toggle('empty', !phrases.length);
        }

        function addCustom() {
            const phrase = customInput.value.trim();
            if (!phrase) return;

            if (!containsPhrase(phrase)) {
                if (!updatePhrase([...phrases, phrase])) return;
            }

            customInput.value = '';
            render();
            customInput.focus();
        }

        addButton.addEventListener('click', addCustom);

        customInput.addEventListener('keydown', event => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addCustom();
            }
        });

        if (isNewRule) {
            // For newly created rules, the description typed into
            // match_text supplies the clickable word bank.
            const source = document.createElement('input');
            source.type = 'text';
            source.className = 'quick-new-bank-description';
            source.placeholder = 'Paste original bank description';
            source.maxLength = 180;

            heading.after(source);

            source.addEventListener('input', () => {
                description = source.value;
                render();
            });

            source.addEventListener('change', () => {
                if (!phrases.length && description.trim()) {
                    updatePhrase(description.trim().split(/\s+/));
                }
            });
        }

        form.addEventListener('submit', event => {
            if (customInput.value.trim()) {
                const value = customInput.value.trim();

                if (!containsPhrase(value)) {
                    if (!updatePhrase([...phrases, value])) {
                        event.preventDefault();
                        return;
                    }
                }
            }

            if (!phrases.length) {
                event.preventDefault();
                alert('Select at least one matching word or phrase.');
                return;
            }

            hidden.value = serialize(phrases);
        });

        render();
    });
})();
</script>



<script id="quick-merchant-modal-layout-v1">
(function () {
    function makeModal(title, form) {
        const dialog = document.createElement('dialog');
        dialog.className = 'quick-rule-modal';

        const heading = document.createElement('div');
        heading.className = 'quick-modal-heading';

        const h2 = document.createElement('h2');
        h2.textContent = title;

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'quick-modal-close';
        close.textContent = '×';
        close.setAttribute('aria-label', 'Close dialog');

        close.addEventListener('click', () => {
            dialog.close();
        });

        heading.append(h2, close);
        dialog.append(heading, form);

        const footer = document.createElement('div');
        footer.className = 'quick-modal-footer';

        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.className = 'quick-modal-cancel';
        cancel.textContent = 'Cancel';

        cancel.addEventListener('click', () => {
            dialog.close();
        });

        footer.append(cancel);
        form.append(footer);

        dialog.addEventListener('click', event => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        document.body.append(dialog);
        return dialog;
    }

    function readPhrases(value) {
        value = (value || '').trim();

        if (!value) return [];

        if (value.startsWith('@all:')) {
            try {
                const parsed = JSON.parse(value.slice(5));
                if (Array.isArray(parsed)) {
                    return parsed.filter(
                        value => typeof value === 'string'
                    );
                }
            } catch (e) {
                // Retain unrecognized legacy formats.
            }
        }

        return [value];
    }

    function makeSummary(rule, form) {
        const summary = document.createElement('div');
        summary.className = 'quick-rule-summary';

        const phraseArea = document.createElement('div');
        phraseArea.className = 'quick-rule-summary-phrases';

        const hiddenPhrase = form.querySelector(
            '[name="match_text"]'
        );

        const phrases = readPhrases(hiddenPhrase?.value);

        phrases.forEach(phrase => {
            const chip = document.createElement('span');
            chip.className = 'quick-rule-summary-phrase';
            chip.textContent = phrase;
            phraseArea.append(chip);
        });

        if (!phrases.length) {
            const note = document.createElement('span');
            note.className = 'muted';
            note.textContent = 'No matching phrase';
            phraseArea.append(note);
        }

        const category = document.createElement('span');
        category.className = 'quick-rule-summary-category';

        const picker = form.querySelector(
            '.quick-rule-category-picker'
        );

        const chosen = picker?.querySelector(
            '[name="category_id"]'
        )?.value || '';

        const option = [...(
            picker?.querySelectorAll('[data-category-id]') || []
        )].find(button => button.dataset.categoryId === chosen);

        category.textContent = option?.dataset.categoryName ||
            'Uncategorized';

        const edit = document.createElement('button');
        edit.type = 'button';
        edit.className = 'quick-rule-edit';
        edit.textContent = 'Edit';

        summary.append(phraseArea, category, edit);

        return {summary, edit};
    }

    // Move Create Rule into its own modal.
    const createPanel = [...document.querySelectorAll('section.panel')]
        .find(panel => panel.querySelector(
            'form[action*="merchant-rules"]'
        ));

    if (createPanel) {
        const createForm = createPanel.querySelector('form');

        if (createForm) {
            const createModal = makeModal(
                'Create Merchant Rule',
                createForm
            );

            const heading = createPanel.querySelector('h2');

            const row = document.createElement('div');
            row.className = 'quick-create-row';

            const add = document.createElement('button');
            add.type = 'button';
            add.textContent = '+ Add Rule';

            add.addEventListener('click', () => {
                createModal.showModal();
            });

            if (heading) {
                heading.parentNode.insertBefore(row, heading);
                row.append(heading, add);
            } else {
                createPanel.prepend(row);
                row.append(add);
            }
        }
    }

    // Convert each saved rule into a compact summary + Edit modal.
    document.querySelectorAll('.rule').forEach(rule => {
        const merchantInput = rule.querySelector(
            'input[name="merchant_name"]'
        );

        if (!merchantInput) return;

        const form = merchantInput.closest('form');
        if (!form) return;

        const title = merchantInput.value || 'Merchant Rule';

        const {summary, edit} = makeSummary(rule, form);

        const heading = rule.querySelector('.rule-title-line');

        if (heading) {
            heading.after(summary);
        } else {
            rule.prepend(summary);
        }

        const dialog = makeModal(
            'Edit Merchant Rule — ' + title,
            form
        );

        edit.addEventListener('click', () => {
            dialog.showModal();
        });
    });
})();
</script>


<script id="quick-merchant-footer-cleanup-v1">
(function () {
    document.querySelectorAll('dialog.quick-rule-modal').forEach(dialog => {
        const form = dialog.querySelector('form');
        if (!form) return;

        // Remove the now-redundant heading above the word bank.
        const phraseEditor = form.querySelector(
            '.quick-rule-phrase-editor'
        );

        if (phraseEditor) {
            const field = phraseEditor.closest('.fields > div');

            if (field) {
                const label = [...field.children].find(
                    el => el.tagName === 'LABEL' &&
                    el.textContent.trim() === 'Bank description contains'
                );

                if (label) label.remove();
            }
        }

        // The modal builder already creates a footer containing Cancel.
        const footer = form.querySelector('.quick-modal-footer');
        const save = form.querySelector('.fields > button[type="submit"]');

        if (footer && save) {
            save.classList.remove('secondary');
            save.classList.add('quick-modal-save');

            save.textContent = form.method.toLowerCase() === 'post' &&
                !form.querySelector('input[name="_method"]')
                ? 'Add Rule'
                : 'Save';

            const cancel = footer.querySelector(
                '.quick-modal-cancel'
            );

            if (cancel) {
                footer.append(cancel);
            }

            footer.append(save);
        }
    });
})();
</script>

</body>
</html>
