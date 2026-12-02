<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Categories — Quick</title>
<style>
:root{font-family:system-ui,-apple-system,sans-serif;color-scheme:dark;color:#e7edf6;background:#0c1220}
*{box-sizing:border-box}
body{margin:0}
a{color:#65dac8;text-decoration:none}
header{background:#101a2a;border-bottom:1px solid #263246;padding:20px 30px}
.brand{font-size:24px;font-weight:850;letter-spacing:-1px}
main{max-width:1000px;margin:35px auto;padding:0 22px}
h1{font-size:29px;margin:0 0 8px}
h2{font-size:19px;margin:0}
.muted{color:#97a9bf}
.panel{background:#172338;border:1px solid #2b3a50;border-radius:13px;padding:23px;margin-top:22px}
.row{display:flex;align-items:center;justify-content:space-between;gap:15px;flex-wrap:wrap}
.category{display:grid;grid-template-columns:minmax(130px,1fr) minmax(170px,1.3fr) auto;align-items:center;gap:14px;padding:16px 0;border-bottom:1px solid #29374c}
.category:last-child{border-bottom:0}
.category form{display:flex;gap:8px}
input{background:#101a2a;border:1px solid #3b4b60;border-radius:7px;color:white;padding:11px;min-width:0;flex:1}
button{border:0;border-radius:8px;background:#43bcae;color:#081b1c;font-weight:750;padding:11px 15px;cursor:pointer}
button.secondary{background:#273951;color:#dce8f6}
button.danger{background:#492b37;color:#ffc1c9}
small{color:#9aacbf;display:block;margin-top:5px}
.alert{padding:13px;border-radius:8px;margin:18px 0;background:#194339}
.error{background:#49242c;color:#ffced5}
@media(max-width:650px){.category{grid-template-columns:1fr}.category form{flex-wrap:wrap}}

.swatches {
    display:flex;
    gap:5px;
    align-items:center;
    flex-wrap:wrap;
    margin:7px 0;
}
.swatch {
    display:inline-flex;
    width:18px;
    height:18px;
    flex:0 0 18px;
    position:relative;
    cursor:pointer;
}
.swatch input {
    position:absolute;
    inset:0;
    opacity:0;
    width:18px;
    height:18px;
    margin:0;
    cursor:pointer;
}
.swatch-color {
    display:block;
    width:18px;
    height:18px;
    border-radius:4px;
    border:1px solid #ffffff38;
}
.swatch input:checked + .swatch-color {
    outline:2px solid #e7edf6;
    outline-offset:2px;
}
.swatch input:focus-visible + .swatch-color {
    outline:2px solid #43bcae;
    outline-offset:3px;
}
.swatch-none {
    background:linear-gradient(135deg,
        #192538 45%, #db6473 48%, #db6473 53%, #192538 56%);
}
.category form {
    flex-wrap:wrap;
}
.category .swatches {
    width:100%;
}


.color-save-status {
    display:block;
    font-size:11px;
    min-height:14px;
    color:#a9b8c9;
}
.color-save-status.saved {color:#75e0b7}
.color-save-status.failed {color:#ff9dad}




/* Clean category action layout */
.category {
    display: grid !important;
    grid-template-columns:
        minmax(150px, 1fr)
        minmax(220px, 1.35fr)
        auto auto;
    grid-template-rows: auto auto;
    align-items: center;
    column-gap: 8px;
    row-gap: 5px;
    position: relative;
    padding: 12px 0;
}

/* Allow the rename form's children into the grid */
.category > form:has(.swatches) {
    display: contents !important;
}

.category > form:has(.swatches) > input[type="text"] {
    grid-column: 2;
    grid-row: 1;
    width: 100%;
    min-width: 0;
}

.category > form:has(.swatches) > .swatches {
    grid-column: 2;
    grid-row: 2;
    width: auto;
    margin: 0;
}

/* Rename button */
.category > form:has(.swatches) > button[type="submit"] {
    grid-column: 3;
    grid-row: 1;
    position: static !important;
    inset: auto !important;
    transform: none !important;
    margin: 0 !important;
    white-space: nowrap;
}

/* Delete form and button */
.category > form:not(:has(.swatches)) {
    grid-column: 4;
    grid-row: 1;
    position: static !important;
    margin: 0 !important;
    padding: 0 !important;
    width: auto;
}

.category > form:not(:has(.swatches)) > button {
    position: static !important;
    transform: none !important;
    margin: 0 !important;
    white-space: nowrap;
}

/* Category title and transaction count */
.category > div:first-child {
    grid-column: 1;
    grid-row: 1 / span 2;
    align-self: center;
}

@media (max-width: 650px) {
    .category {
        grid-template-columns: 1fr auto auto;
    }

    .category > div:first-child {
        grid-column: 1 / -1;
        grid-row: 1;
    }

    .category > form:has(.swatches) > input[type="text"] {
        grid-column: 1;
        grid-row: 2;
    }

    .category > form:has(.swatches) > button[type="submit"],
    .category > form:not(:has(.swatches)) {
        grid-row: 2;
    }

    .category > form:has(.swatches) > button[type="submit"] {
        grid-column: 2;
    }

    .category > form:not(:has(.swatches)) {
        grid-column: 3;
    }

    .category > form:has(.swatches) > .swatches {
        grid-column: 1 / -1;
        grid-row: 3;
    }
}

</style>

<style id="quick-custom-category-styles">
.category.quick-custom-category {
    background-color: rgba(105, 169, 237, 0.075);
    border-color: rgba(105, 169, 237, 0.22);
}
</style>

</head>
<body>
<header><span class="brand">quick</span></header>

@php
$colorOptions = [
    '#43BCAE', '#69A9ED', '#B39AF5', '#E9A34B',
    '#EF8FB5', '#88C978', '#ED8585', '#9AA9BC'
];
@endphp

<main>
<a href="{{ route('quick.index') }}">← Back to Quick</a>
<div class="row" style="margin-top:24px">
<div>
<h1>Category Manager</h1>
<p class="muted">Organize how Quick classifies your transactions.</p>
</div>
<strong>{{ $categories->count() }} categories</strong>
</div>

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
<h2>Create a category</h2>
<form method="POST" action="{{ route('quick.categories.store') }}"
      class="row" style="margin-top:18px">
@csrf
<input name="name" maxlength="100" placeholder="e.g. Music Equipment"
       value="{{ old('name') }}" required>

<div class="swatches" role="group" aria-label="New category color">
    @foreach($colorOptions as $color)
    <label class="swatch" title="{{ $color }}">
        <input type="radio" name="color" value="{{ $color }}"
               @checked(old('color') === $color)>
        <span class="swatch-color" style="background:{{ $color }}"></span>
    </label>
    @endforeach
</div>
<button type="submit">+ Add Category</button>
</form>
</section>

<section class="panel">
<h2>Your categories</h2>
@if($categories->isEmpty())
<p class="muted">No categories yet. Create your first one above.</p>
@endif

@foreach($categories as $category)
<div class="category {{ $category->is_starter ? "" : "quick-custom-category" }}">
<div>
<strong>{{ $category->name }}</strong>
<small>{{ $category->transactions_count }} transactions</small>
</div>

<form method="POST"
      action="{{ route('quick.categories.update', $category) }}">
@csrf
@method('PATCH')
<input name="name" maxlength="100"
       value="{{ $category->name }}"
       aria-label="Rename {{ $category->name }}" required>

<div class="swatches category-color-picker" role="group"
     data-url="{{ route('quick.categories.color', $category) }}"
     aria-label="Color for {{ $category->name }}">
    <label class="swatch" title="No color">
        <input type="radio" name="color" value=""
               @checked(!$category->color)>
        <span class="swatch-color swatch-none"></span>
    </label>
    @foreach($colorOptions as $color)
    <label class="swatch" title="{{ $color }}">
        <input type="radio" name="color" value="{{ $color }}"
               @checked($category->color === $color)>
        <span class="swatch-color" style="background:{{ $color }}"></span>
    </label>
    @endforeach
</div>
<span class="color-save-status" aria-live="polite"></span>
<button class="secondary" type="submit">Rename</button>
</form>

<form method="POST"
      action="{{ route('quick.categories.destroy', $category) }}"
      onsubmit="return confirm('Delete this category? Its transactions will remain but become Uncategorized.')">
@csrf
@method('DELETE')
<button class="danger" type="submit">Delete</button>
</form>
</div>
@endforeach
</section>

<p class="muted" style="font-size:13px;margin-top:20px">
Deleting a category never deletes its transactions.
</p>

<section class="panel" style="margin-top:20px">
    <h2>Starter Categories</h2>
    <p class="muted" style="margin:12px 0 18px">
        Restore Quick's 12 starter categories.
        Only missing categories will be added.
        Your existing categories, colors, and transactions
        will remain unchanged.
    </p>
    <form method="POST"
          action="{{ route('quick.categories.restore-defaults') }}">
        @csrf
        <button type="submit" class="secondary">
            Restore Starter Categories
        </button>
    </form>
</section>

</main>

<script id="quick-instant-category-colors">
document.querySelectorAll('.category-color-picker').forEach(picker => {
    const radios = [...picker.querySelectorAll('input[type="radio"]')];
    const status = picker.parentElement.querySelector('.color-save-status');

    let lastSaved = radios.find(r => r.checked)?.value ?? '';
    let busy = false;

    radios.forEach(radio => {
        radio.addEventListener('change', async () => {
            if (busy) return;

            busy = true;
            status.textContent = 'Saving...';
            status.className = 'color-save-status';

            radios.forEach(r => r.disabled = true);

            try {
                const response = await fetch(picker.dataset.url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    body: JSON.stringify({
                        color: radio.value || null
                    })
                });

                if (!response.ok) {
                    throw new Error('Could not save category color');
                }

                lastSaved = radio.value;
                status.textContent = 'Saved';
                status.className = 'color-save-status saved';

            } catch (error) {
                radios.forEach(r => r.checked = r.value === lastSaved);
                status.textContent = 'Save failed';
                status.className = 'color-save-status failed';
            } finally {
                busy = false;
                radios.forEach(r => r.disabled = false);
            }
        });
    });
});
</script>

</body>
</html>
