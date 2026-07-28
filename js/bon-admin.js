let menuCheckFrame = null;
jQuery( () => {
    initAdminScripts();
});

/**
 *  Initializes top level elements on menu edit screen
 *  Adds info to top level elements with submenus
 *  Starts observing menu changes
 */
/**
 * Initializes enhancements on the menu edit screen.
 */
function initAdminScripts() {
    const menuContainer = document.querySelector('#menu-to-edit');

    if (null === menuContainer) {
        return;
    }

    createMenuHelp();
    checkMenuChildren();

    /*
     * WordPress changes item classes while dragging them between levels
     * and adds new items dynamically.
     */
    const observer = new MutationObserver(() => {
        scheduleMenuChildrenCheck();
    });

    observer.observe(menuContainer, {
        childList: true,
        attributes: true,
        attributeFilter: ['class'],
        subtree: true,
    });

    /*
     * React immediately when the URL of a custom menu item is edited.
     */
    menuContainer.addEventListener('input', (event) => {
        if (!event.target.matches('.edit-menu-item-url')) {
            return;
        }

        scheduleMenuChildrenCheck();
    });
}

/**
 * Groups multiple DOM mutations into a single menu check.
 */
function scheduleMenuChildrenCheck() {
    if (null !== menuCheckFrame) {
        cancelAnimationFrame(menuCheckFrame);
    }

    menuCheckFrame = requestAnimationFrame(() => {
        menuCheckFrame = null;
        checkMenuChildren();
    });
}
/**
 * Returns the nesting depth stored in a menu item class.
 *
 * @param {HTMLElement} menuItem
 * @returns {number}
 */
function getMenuItemDepth(menuItem) {
    const depthClass = Array.from(menuItem.classList).find((className) => {
        return className.startsWith('menu-item-depth-');
    });

    if (!depthClass) {
        return 0;
    }

    const depth = Number.parseInt(
        depthClass.replace('menu-item-depth-', ''),
        10
    );

    return Number.isNaN(depth) ? 0 : depth;
}
/**
 * Checks whether the next menu item is nested below the current one.
 *
 * @param {HTMLElement} menuItem
 * @returns {boolean}
 */
function menuItemHasChildren(menuItem) {
    const nextItem = menuItem.nextElementSibling;

    if (
        !nextItem ||
        !nextItem.classList.contains('menu-item')
    ) {
        return false;
    }

    return getMenuItemDepth(nextItem) > getMenuItemDepth(menuItem);
}
/**
 * Returns the current URL assigned to a menu item.
 *
 * Custom links expose an editable URL input.
 * Pages, categories and other WordPress objects expose their URL
 * as the "Original" link.
 *
 * @param {HTMLElement} menuItem
 * @returns {string}
 */
function getMenuItemUrl(menuItem) {
    const customUrlInput = menuItem.querySelector(
        '.edit-menu-item-url'
    );

    if (customUrlInput) {
        return customUrlInput.value.trim();
    }

    const originalLink = menuItem.querySelector(
        '.link-to-original a[href]'
    );

    if (originalLink) {
        return originalLink.getAttribute('href').trim();
    }

    return '';
}
/**
 * Checks whether an item has a usable destination URL.
 *
 * An empty URL and exactly "#" mean that the item only opens a submenu.
 *
 * @param {HTMLElement} menuItem
 * @returns {boolean}
 */
function menuItemHasUsableUrl(menuItem) {
    const url = getMenuItemUrl(menuItem);

    return '' !== url && '#' !== url;
}

/**
 * Adds the help button to a menu item if it does not exist yet.
 *
 * @param {HTMLElement} menuItem
 * @returns {HTMLElement|null}
 */
function getMenuItemHelpButton(menuItem) {
    let helpButton = menuItem.querySelector(
        '.menu-item-with-children-help'
    );

    if (helpButton) {
        return helpButton;
    }

    const handle = menuItem.querySelector(
        '.menu-item-handle.ui-sortable-handle'
    );

    if (!handle) {
        return null;
    }

    helpButton = document.createElement('a');
    helpButton.classList.add(
        'menu-item-with-children-help',
        'button',
        'button-small',
        'button-secondary'
    );

    helpButton.href = '#bon-menu-help';
    helpButton.innerHTML =
        '<span class="dashicons dashicons-warning"></span>' +
        phpStrings.menuWithChildrenLabel;

    helpButton.addEventListener('click', (event) => {
        event.preventDefault();

        const help = document.querySelector('#bon-menu-help');

        if (!help) {
            return;
        }

        help.style.display = 'block';

        setTimeout(() => {
            help.scrollIntoView({
                behavior: 'smooth',
                block: 'start',
                inline: 'nearest',
            });
        }, 100);
    });

    handle.appendChild(helpButton);

    return helpButton;
}

/**
 * Updates submenu-related controls for all menu items.
 */
function checkMenuChildren() {
    const menuItems = document.querySelectorAll(
        '#menu-to-edit > .menu-item'
    );

    for (const menuItem of menuItems) {
        const hasChildren = menuItemHasChildren(menuItem);
        const hasUsableUrl = menuItemHasUsableUrl(menuItem);

        menuItem.classList.toggle(
            'menu-item-has-children',
            hasChildren
        );

        const helpButton = getMenuItemHelpButton(menuItem);

        if (helpButton) {
            helpButton.hidden = !hasChildren;
        }

        const overviewLabelField = menuItem.querySelector(
            '.field-bon-overview-link-label'
        );

        if (overviewLabelField) {
            overviewLabelField.hidden = !(
                hasChildren &&
                hasUsableUrl
            );
        }
    }
}

function createMenuHelp() {
    const postBody = document.querySelector("#post-body-content");
    if ( null !== postBody ) {
        const help = document.createElement('div');
        help.id = "bon-menu-help";
        help.classList.add("notice", "notice-info", "is-dismissible");
        help.innerHTML = '<button type="button" id="bon-help-close" class="notice-dismiss"><span class="screen-reader-text">' + phpStrings.close + '</span></button><p>' + phpStrings.menuWithChildrenInfo + "</p>";
        help.style.display = "none";
        help.querySelector('#bon-help-close').addEventListener("click", function (e) {
            e.preventDefault();
            help.style.display = "none";
        });
        postBody.insertBefore( help, postBody.querySelector( "#menu-to-edit" ) );
    }
}
