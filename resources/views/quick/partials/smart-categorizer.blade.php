{{-- QUICK SHARED CATEGORIZER V1 --}}
<script id="quick-register-smart-categorizer">
(() => {
    const token = @json(csrf_token());

    const request = async (url, data) => {
        const response = await fetch(url, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                smart_categorize: true,
                ...data
            })
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(
                result.message || 'Unable to categorize transaction.'
            );
        }

        return result;
    };


    function showRegisterCatchToast(count, already, error = null) {
        document.querySelector('.quick-register-catch-toast')?.remove();

        const toast = document.createElement('div');
        toast.className = 'quick-register-catch-toast';
        toast.setAttribute('role', 'status');

        const number = document.createElement('strong');
        number.className = 'quick-register-catch-number';
        number.textContent = error ? '!' : String(count);

        const content = document.createElement('div');
        content.className = 'quick-register-catch-content';

        const title = document.createElement('strong');
        title.textContent = error
            ? 'Save failed'
            : count > 0
                ? 'Categorization applied'
                : 'Transaction saved';

        const detail = document.createElement('span');
        detail.textContent = error
            ? error
            : count > 0
                ? `${count} transactions categorized or corrected`
                : 'No new categories needed';

        const extra = document.createElement('small');
        extra.textContent = error ? 'Your choices are still available.'
            : `${already} other matches already categorized`;

        const dismiss = document.createElement('button');
        dismiss.type = 'button';
        dismiss.textContent = '×';
        dismiss.setAttribute('aria-label', 'Dismiss');
        dismiss.addEventListener('click', () => toast.remove());

        content.append(title, detail, extra);
        toast.append(number, content, dismiss);
        document.body.append(toast);
    }

    document.querySelectorAll('.inline-category').forEach(select => {
        const row = select.closest('tr');
        if (!row || row.querySelector('.quick-register-category-button')) {
            return;
        }

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'quick-register-category-button';

        function refresh() {
            const option = select.selectedOptions[0];
            const fullName = option?.textContent.trim() || 'Uncategorized';
            trigger.textContent = fullName;
            trigger.title = fullName;
            trigger.setAttribute('aria-label', 'Category: ' + fullName);
            trigger.dataset.color = option?.dataset.color || '';
        }

        refresh();
        select.before(trigger);

        const openCategorizer = async (initialWordIndex = null) => {
            const descriptionElement = row.querySelector('.bank-description');
            const bankDescription = descriptionElement?.textContent.trim() || '';
            const words = bankDescription.split(/\s+/).filter(Boolean);
            const merchantLabel = row.querySelector('.merchant-label');
            const merchantInput = row.querySelector('.merchant-editor input');
            const merchant = merchantLabel?.textContent.trim()
                || merchantInput?.value || '';

            let category = select.value;
            let selected = Number.isInteger(initialWordIndex)
                && initialWordIndex >= 0
                && initialWordIndex < words.length
                ? [initialWordIndex]
                : [];

            const backdrop = document.createElement('div');
            backdrop.className = 'quick-register-smart-backdrop';

            const dialog = document.createElement('div');
            dialog.className = 'quick-register-smart-dialog';
            dialog.setAttribute('role', 'dialog');
            dialog.setAttribute('aria-modal', 'true');

            const heading = document.createElement('h2');
            heading.textContent = 'Categorize Transaction';

            // Read the exact signed amount from this transaction's row.
            const amountCell = row.querySelector(
                '[data-transaction-amount-cents]'
            );

            const amountCents = Number(
                amountCell?.dataset.transactionAmountCents
            );

            const amountDisplay = document.createElement('div');
            amountDisplay.className =
                'quick-categorize-transaction-amount';

            const amountLabel = document.createElement('span');
            amountLabel.textContent = 'Transaction amount';

            const amountValue = document.createElement('strong');

            if (amountCell && Number.isSafeInteger(amountCents)) {
                const absolute = Math.abs(amountCents) / 100;

                amountValue.textContent =
                    (amountCents < 0 ? '−' : amountCents > 0 ? '+' : '') +
                    new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'USD'
                    }).format(absolute);

                amountValue.className =
                    amountCents < 0 ? 'money-out' :
                    amountCents > 0 ? 'money-in' : '';
            } else {
                amountValue.textContent = 'Amount unavailable';
            }

            amountDisplay.append(amountLabel, amountValue);

            const wordTitle = document.createElement('strong');
            wordTitle.textContent = 'Original bank description — select matching words';

            // QUICK ORIGINAL DESCRIPTION HOVER V1
            wordTitle.style.cursor = 'help';
            wordTitle.title = 'Hold Option and hover to reveal original text';

            const originalTooltip = document.createElement('div');

            originalTooltip.style.cssText =
                'position:fixed;z-index:100000;' +
                'background:#0b1421;color:#e7edf6;' +
                'border:1px solid #43bcae;border-radius:9px;' +
                'padding:13px 16px;max-width:min(540px,90vw);' +
                'box-shadow:0 8px 28px #0009;' +
                'pointer-events:none;font-size:13px;' +
                'line-height:1.6;overflow-wrap:anywhere;';

            const originalHeading = document.createElement('div');
            originalHeading.textContent = '⌥ Original bank description';
            originalHeading.style.cssText =
                'color:#65dac8;font-size:11px;' +
                'font-weight:700;margin-bottom:6px';

            const originalText = document.createElement('div');
            originalText.textContent =
                descriptionElement?.textContent || bankDescription;

            originalText.style.whiteSpace = 'pre-wrap';
            originalTooltip.append(originalHeading, originalText);

            let descriptionHovered = false;

            function hideOriginalDescription() {
                originalTooltip.remove();
            }

            function showOriginalDescription() {
                if (!descriptionHovered) return;

                backdrop.append(originalTooltip);

                const rect = wordTitle.getBoundingClientRect();

                const left = Math.max(10, Math.min(
                    rect.left,
                    window.innerWidth -
                        originalTooltip.offsetWidth - 10
                ));

                let top = rect.top -
                    originalTooltip.offsetHeight - 10;

                if (top < 10) {
                    top = rect.bottom + 10;
                }

                originalTooltip.style.left = left + 'px';
                originalTooltip.style.top = top + 'px';
            }

            wordTitle.addEventListener('mouseenter', event => {
                descriptionHovered = true;
                if (event.altKey) showOriginalDescription();
            });

            wordTitle.addEventListener('mousemove', event => {
                if (event.altKey) {
                    showOriginalDescription();
                } else {
                    hideOriginalDescription();
                }
            });

            wordTitle.addEventListener('mouseleave', () => {
                descriptionHovered = false;
                hideOriginalDescription();
            });

            function originalOptionDown(event) {
                if (event.altKey && descriptionHovered) {
                    showOriginalDescription();
                }
            }

            function originalOptionUp(event) {
                if (!event.altKey) {
                    hideOriginalDescription();
                }
            }

            document.addEventListener('keydown', originalOptionDown);
            document.addEventListener('keyup', originalOptionUp);
            window.addEventListener('blur', hideOriginalDescription);



            const wordGrid = document.createElement('div');
            wordGrid.className = 'quick-register-smart-grid';

            const categoryTitle = document.createElement('strong');
            categoryTitle.textContent = 'Category';

            const categoryGrid = document.createElement('div');
            categoryGrid.className = 'quick-register-smart-grid';


            // QUICK SPENDING MODAL V1
            let spendingClass =
                amountCell?.dataset.spendingClass || 'unclassified';

            let spendingChanged = false;

            const spendingSection = document.createElement('div');
            spendingSection.style.cssText =
                'display:flex;flex-direction:column;gap:8px;' +
                'padding:10px 0;border-top:1px solid #30445e;' +
                'border-bottom:1px solid #30445e';

            const spendingTitle = document.createElement('strong');
            spendingTitle.textContent = 'Spending type';

            const spendingGrid = document.createElement('div');
            spendingGrid.className = 'quick-register-smart-grid';

            const rememberLabel = document.createElement('label');
            rememberLabel.style.cssText =
                'display:flex;align-items:center;gap:7px;' +
                'font-size:11px;cursor:pointer;white-space:nowrap;flex-shrink:0;margin:0';

            const rememberSpending = document.createElement('input');
            rememberSpending.type = 'checkbox';
            rememberSpending.checked = false;
            rememberSpending.style.cssText =
                'width:15px;height:15px;margin:0;flex:none';

            rememberLabel.append(
                rememberSpending,
                document.createTextNode('This one only')
            );

            function renderSpending() {
                spendingGrid.replaceChildren();

                const options = [
                    ['usual', 'Usual', '#206b68'],
                    ['extra', 'Unusual', '#91602c'],
                    ['unclassified', 'Not set', '#46576b'],
                    ['excluded', 'Excluded', '#55547e']
                ];

                options.forEach(([value, label, color]) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.textContent = label;

                    const active = spendingClass === value;

                    button.classList.toggle('chosen', active);
                    button.setAttribute(
                        'aria-pressed', String(active)
                    );

                    if (active) {
                        button.style.setProperty(
                            'background', color, 'important'
                        );
                    }

                    button.addEventListener('click', () => {
                        spendingClass = value;
                        spendingChanged = true;

                        if (value === 'excluded') {
                            rememberSpending.checked = true;
                            rememberSpending.dispatchEvent(
                                new Event('change', {bubbles:true})
                            );
                        }

                        renderSpending();
                    });

                    spendingGrid.append(button);
                });
            }

            const spendingReset = document.createElement('button');
            spendingReset.type = 'button';
            spendingReset.textContent = 'Use merchant default';
            spendingReset.style.cssText =
                'align-self:flex-start;background:transparent;' +
                'border:0;color:#a6b9cc;padding:2px;font-size:11px';

            spendingReset.addEventListener('click', () => {
                spendingClass = 'inherit';
                spendingChanged = true;
                rememberSpending.checked = false;
                renderSpending();
                spendingReset.textContent = 'Merchant default selected';
            });

            spendingGrid.addEventListener('click', () => {
                spendingReset.textContent = 'Use merchant default';
            });

            const spendingHint = document.createElement('small');
            spendingHint.textContent =
                'Applies to past and future matching merchants.';
            spendingHint.style.cssText =
                'color:#91a3ba;font-size:11px';

            rememberSpending.addEventListener('change', () => {
                spendingHint.textContent = rememberSpending.checked
                    ? 'Applies only to this transaction.'
                    : 'Applies to past and future matching merchants.';
            });

            // QUICK COMPACT SPENDING ROW V1
            const spendingRow = document.createElement('div');
            spendingRow.style.cssText =
                'display:flex;align-items:center;gap:10px;' +
                'flex-wrap:wrap;justify-content:space-between';

            spendingGrid.style.flex = '0 1 auto';

            rememberLabel.title =
                'Unchecked: applies to past and future matching merchants.';

            rememberSpending.addEventListener('change', () => {
                rememberLabel.title = rememberSpending.checked
                    ? 'Applies only to this transaction.'
                    : 'Applies to past and future matching merchants.';
            });

            spendingRow.append(spendingGrid, rememberLabel);

            spendingSection.append(
                spendingTitle, spendingRow, spendingReset
            );

            spendingSection.hidden = !(amountCents < 0);

            if (!(amountCents < 0)) {
                spendingSection.style.display = 'none';
            }

            renderSpending();

            const merchantTitle = document.createElement('label');
            merchantTitle.textContent = 'Display merchant as';

            const merchantField = document.createElement('input');
            merchantField.value = merchant;
            merchantField.maxLength = 180;

            const phraseTitle = document.createElement('label');
            phraseTitle.textContent = 'Matching keywords';

            const phraseField = document.createElement('input');
            phraseField.placeholder = 'Click words above';
            phraseField.maxLength = 180;

            const note = document.createElement('p');
            note.textContent = 'All selected words must match.';

            const actions = document.createElement('div');
            actions.className = 'quick-register-smart-actions';

            const cancel = document.createElement('button');
            cancel.type = 'button';
            cancel.className = 'secondary';
            cancel.textContent = 'Cancel';

            const apply = document.createElement('button');
            apply.type = 'button';
            apply.textContent = 'Apply';

            actions.append(cancel, apply);

            dialog.append(
                heading, amountDisplay, wordTitle, wordGrid,
                categoryTitle, categoryGrid,
                spendingSection,
                merchantTitle, merchantField,
                phraseTitle, phraseField, note, actions
            );

            backdrop.append(dialog);
            document.body.append(backdrop);

            const close = () => {
                document.removeEventListener('keydown', escape);
                document.removeEventListener('keydown', originalOptionDown);
                document.removeEventListener('keyup', originalOptionUp);
                window.removeEventListener('blur', hideOriginalDescription);
                hideOriginalDescription();
                backdrop.remove();
            };

            const escape = event => {
                if (event.key === 'Escape') close();
            };

            document.addEventListener('keydown', escape);
            backdrop.addEventListener('click', event => {
                if (event.target === backdrop) close();
            });
            cancel.addEventListener('click', close);

            function selectedTerms() {
                return selected.map(index => words[index]);
            }


            // quick-auto-merchant-nickname-v1
            let nicknameManuallyEdited = false;

            merchantField.addEventListener('input', () => {
                nicknameManuallyEdited = true;
            });

            function updateSuggestedNickname() {
                if (nicknameManuallyEdited) return;

                const chosen = selected
                    .slice()
                    .sort((a, b) => a - b)
                    .map(index => words[index])
                    .filter(Boolean);

                if (!chosen.length) return;

                const nickname = chosen.join(' ')
                    .toLocaleLowerCase()
                    .replace(/(^|[\s-])\p{L}/gu,
                        match => match.toLocaleUpperCase());

                merchantField.value = nickname;
            }

            function renderWords() {
                wordGrid.replaceChildren();

                words.forEach((word, index) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.textContent = word;
                    button.classList.toggle(
                        'chosen', selected.includes(index)
                    );

                    button.addEventListener('click', () => {
                        selected = selected.includes(index)
                            ? selected.filter(i => i !== index)
                            : [...selected, index];

                        selected.sort((a, b) => a - b);
                        phraseField.value = selectedTerms().join(' AND ');
                    updateSuggestedNickname();
                        renderWords();
                    });

                    wordGrid.append(button);
                });
            }

            function renderCategories() {
                categoryGrid.replaceChildren();

                [...select.options]
                    .sort((a, b) => {
                        if (!a.value) return 1;
                        if (!b.value) return -1;
                        return a.textContent.trim().localeCompare(
                            b.textContent.trim()
                        );
                    })
                    .forEach(option => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.textContent =
                        option.textContent.trim() || 'Uncategorized';

                    button.classList.toggle(
                        'chosen', category === option.value
                    );

                    button.addEventListener('click', () => {
                        category = option.value;
                        renderCategories();
                    });

                    categoryGrid.append(button);
                });
            }

            function restorePattern(pattern) {
                if (!pattern) return;

                let terms;

                if (pattern.startsWith('@all:')) {
                    try {
                        terms = JSON.parse(pattern.slice(5));
                    } catch (_) {
                        return;
                    }
                } else {
                    terms = [pattern];
                }

                if (!Array.isArray(terms)) return;

                const used = new Set();
                const indexes = [];

                for (const term of terms) {
                    const index = words.findIndex((word, i) =>
                        !used.has(i) &&
                        word.toLowerCase() === String(term).toLowerCase()
                    );

                    if (index >= 0) {
                        used.add(index);
                        indexes.push(index);
                    }
                }

                if (indexes.length === terms.length) {
                    selected = indexes.sort((a, b) => a - b);
                    phraseField.value = selectedTerms().join(' AND ');
                } else {
                    phraseField.value = terms.join(' AND ');
                }

                renderWords();
            }

            phraseField.addEventListener('input', () => {
                selected = [];
                renderWords();
            });


            // quick-register-live-apply-v2
            apply.addEventListener('click', async () => {
                if (apply.disabled) return;

                const typed = phraseField.value.trim();
                let matchWords = selectedTerms();

                if (!matchWords.length && typed) {
                    matchWords = [typed];
                }

                const payload = {
                    category_id: category || null,
                    merchant_name: merchantField.value.trim(),
                    match_words: matchWords,
                    apply_matches: Boolean(category && matchWords.length)
                };

                if (amountCents < 0 &&
                    spendingChanged) {
                    payload.spending_class = spendingClass;
                    payload.remember_spending =
                        !rememberSpending.checked &&
                        spendingClass !== 'inherit';
                }

                apply.disabled = true;
                apply.textContent = 'Saving...';

                try {

                    // QUICK AUTOMATIC CATEGORY CORRECTION V2
                    payload.replace_categories =
                        payload.apply_matches;

                    const result = await request(
                        select.dataset.url, payload
                    );

                    if (!result.success) {
                        throw new Error('Save was not confirmed.');
                    }

                    function updateDisplayedRow(target, categoryId) {
                        const targetSelect =
                            target.querySelector('.inline-category');
                        if (!targetSelect) return;

                        targetSelect.value = categoryId == null
                            ? '' : String(categoryId);
                        targetSelect.dataset.original = targetSelect.value;

                        const option = targetSelect.selectedOptions[0];
                        const label = option?.textContent.trim()
                            || 'Uncategorized';
                        const color = option?.dataset.color
                            || 'transparent';

                        const button = target.querySelector(
                            '.quick-register-category-button'
                        );

                        if (button) {
                            button.textContent = label;
                            button.title = label;
                            button.dataset.color = color === 'transparent'
                                ? '' : color;
                        }

                        target.style.setProperty(
                            '--category-row-color', color
                        );

                        const dot = target.querySelector(
                            '.quick-category-dot'
                        );
                        if (dot) dot.style.background = color;
                    }

                    updateDisplayedRow(row, result.category_id);

                    if (amountCell && result.spending_class) {
                        amountCell.dataset.spendingClass =
                            result.spending_class;
                    }

                    const changedIds = new Set(
                        (result.updated_ids || []).map(String)
                    );

                    document.querySelectorAll(
                        '.quick-transaction-check'
                    ).forEach(box => {
                        if (changedIds.has(String(box.value))) {
                            updateDisplayedRow(
                                box.closest('tr'),
                                result.category_id
                            );
                        }
                    });

                    if (result.merchant_name) {
                        if (merchantLabel) {
                            merchantLabel.textContent =
                                result.merchant_name;
                        }
                        if (merchantInput) {
                            merchantInput.value =
                                result.merchant_name;
                        }
                    }

                    // Update highlighted keywords on matching rows.
                    if (matchWords.length) {
                        document.querySelectorAll(
                            '.quick-transaction-check'
                        ).forEach(box => {
                            const target = box.closest('tr');
                            const bank = target.querySelector(
                                '.bank-description'
                            )?.textContent || '';

                            if (!matchWords.every(word =>
                                bank.toLowerCase().includes(
                                    word.toLowerCase()
                                )
                            )) return;

                            target.querySelectorAll(
                                '.quick-register-salad button'
                            ).forEach(button => {
                                const text = button.textContent
                                    .trim().toLowerCase();

                                button.classList.toggle(
                                    'chosen',
                                    matchWords.some(word =>
                                        text.includes(word.toLowerCase())
                                    )
                                );
                            });
                        });
                    }

                    close();

                    if (document.getElementById(
                        'quick-report-shared-editor-rows'
                    )) {
                        window.location.reload();
                        return;
                    }

                    showRegisterCatchToast(
                        Number(result.newly_categorized_count || 0) +
                            Number(result.recategorized_count || 0),
                        Number(result.already_categorized_count || 0) -
                            Number(result.recategorized_count || 0)
                    );

                } catch (error) {
                    showRegisterCatchToast(
                        null, 0, error.message
                    );
                } finally {
                    apply.disabled = false;
                    apply.textContent = 'Apply';
                }
            });

            renderWords();
            renderCategories();

            // Initialize the keyword field from the register word clicked.
            if (selected.length) {
                phraseField.value = selectedTerms().join(' AND ');
            }

            try {
                const saved = await request(select.dataset.url, {
                    preview_matches: true
                });

                if (document.body.contains(backdrop)) {
                    if (!spendingChanged && saved.spending_class) {
                        spendingClass = saved.spending_class;
                        renderSpending();
                    }

                    if (initialWordIndex === null) {
                        restorePattern(saved.saved_pattern);
                    }
                }
            } catch (error) {
                note.textContent =
                    'Could not load saved keywords: ' + error.message;
            }
        };

        trigger.addEventListener('click', () => openCategorizer());

        const salad = row.querySelector('.quick-register-salad');
        const original = row.querySelector('.bank-description');
        const saladWords = (original?.textContent || '')
            .trim()
            .split(/\s+/)
            .filter(Boolean);

        if (salad) {
            salad.replaceChildren();

            saladWords.forEach((word, index) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = word;
                button.title = 'Categorize using ' + word;

                button.addEventListener('click', () => {
                    openCategorizer(index);
                });

                salad.appendChild(button);
            });

            // Reflect the actual saved merchant rule in the register.
            async function refreshSavedKeywords() {
                try {
                    const saved = await request(select.dataset.url, {
                        preview_matches: true
                    });

                    let terms = [];
                    const pattern = saved.saved_pattern;

                    if (typeof pattern === 'string' && pattern) {
                        if (pattern.startsWith('@all:')) {
                            const parsed = JSON.parse(pattern.slice(5));
                            if (Array.isArray(parsed)) terms = parsed;
                        } else {
                            terms = [pattern];
                        }
                    }

                    const remaining = terms.map(term =>
                        String(term).toLowerCase()
                    );

                    [...salad.children].forEach(button => {
                        const index = remaining.indexOf(
                            button.textContent.trim().toLowerCase()
                        );

                        const chosen = index !== -1;

                        button.classList.toggle('chosen', chosen);

                        if (chosen) remaining.splice(index, 1);
                    });
                } catch (error) {
                    console.warn('Could not load saved keywords', error);
                }
            }

            refreshSavedKeywords();
        }
    });
})();
</script>
