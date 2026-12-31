/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/*
 * The listener is delegated to the document and the checked items are resolved on submit,
 * so the ids are the right ones even when the grid has been re-rendered (e.g. by a live component).
 */
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-bulk-delete')) {
        return;
    }

    event.preventDefault();

    const groupName = form.getAttribute('data-bulk-delete');

    form.querySelectorAll('input[type="hidden"][name="ids[]"]').forEach((input) => input.remove());

    document.querySelectorAll(`input[data-check-all-group="${groupName}"]`).forEach((item) => {
        if (!item.checked) {
            return;
        }

        const newItem = document.createElement('input');
        newItem.setAttribute('type', 'hidden');
        newItem.setAttribute('name', 'ids[]');
        newItem.setAttribute('value', item.value);

        form.appendChild(newItem);
    });

    form.submit();
});
