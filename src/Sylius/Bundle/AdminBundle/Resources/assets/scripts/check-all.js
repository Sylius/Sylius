/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/*
 * The listeners are delegated to the document and the checkboxes are resolved when the event fires,
 * so the selection keeps working when the grid is re-rendered (e.g. by a live component).
 */

const getGroupItems = (groupName) => Array.from(document.querySelectorAll(`[data-check-all-group="${groupName}"]`));

const refreshGroup = (groupName) => {
    const groupItems = getGroupItems(groupName);
    const checkedCount = groupItems.filter((item) => item.checked).length;

    document.querySelectorAll(`[data-check-all="${groupName}"]`).forEach((trigger) => {
        trigger.indeterminate = checkedCount > 0 && checkedCount < groupItems.length;
        trigger.checked = checkedCount > 0 && checkedCount === groupItems.length;
    });

    document.querySelectorAll(`[data-check-all-action="${groupName}"]`).forEach((button) => {
        button.disabled = checkedCount === 0;
    });
};

const refreshAllGroups = () => {
    const groupNames = new Set(
        Array.from(document.querySelectorAll('[data-check-all], [data-check-all-group]'))
            .map((element) => element.getAttribute('data-check-all') ?? element.getAttribute('data-check-all-group'))
    );

    groupNames.forEach(refreshGroup);
};

document.addEventListener('change', (event) => {
    const { target } = event;

    if (!(target instanceof HTMLInputElement)) {
        return;
    }

    if (target.hasAttribute('data-check-all')) {
        const groupName = target.getAttribute('data-check-all');
        const groupItems = getGroupItems(groupName);
        const isAnyChecked = groupItems.some((item) => item.checked);

        groupItems.forEach((item) => {
            item.checked = !isAnyChecked;
        });
        refreshGroup(groupName);

        return;
    }

    if (target.hasAttribute('data-check-all-group')) {
        refreshGroup(target.getAttribute('data-check-all-group'));
    }
});

// Live components keep the checkbox states changed by the user when they re-render, so they have to be refreshed
document.addEventListener('live:connect', (event) => {
    event.detail.component.on('render:finished', refreshAllGroups);
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', refreshAllGroups);
} else {
    refreshAllGroups();
}
