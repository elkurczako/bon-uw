/**
 * Main navigation.
 *
 * Handles:
 * - the mobile menu toggle;
 * - opening and closing nested submenus;
 * - synchronizing aria-expanded;
 * - closing submenus when focus leaves a branch;
 * - closing submenus after clicking outside the navigation;
 * - closing the current submenu with Escape.
 */
( function() {
	const siteNavigation = document.getElementById( 'site-navigation' );

	if ( ! siteNavigation ) {
		return;
	}

	const menu = siteNavigation.querySelector( '#primary-menu' );
	const menuToggle = siteNavigation.querySelector( '.menu-toggle' );
	const headerInner = document.getElementById( 'header-inner' );
	const compactMenuMedia = window.matchMedia(
		'(max-width: 66rem)'
	);
	let backdropUpdateFrame = null;

	if ( ! menu ) {
		if ( menuToggle ) {
			menuToggle.hidden = true;
		}

		return;
	}

	menu.classList.add( 'nav-menu' );

	const submenuButtons = menu.querySelectorAll( '.submenu-toggle' );

	/**
	 * Returns the menu item containing a submenu button.
	 *
	 * @param {HTMLElement} button Submenu button.
	 * @return {HTMLElement|null}
	 */
	function getMenuItem( button ) {
		return button.closest( '.menu-item-has-children' );
	}

	/**
	 * Returns the direct submenu of a menu item.
	 *
	 * @param {HTMLElement} menuItem Menu item.
	 * @return {HTMLElement|null}
	 */
	function getSubmenu( menuItem ) {
		if ( ! menuItem ) {
			return null;
		}

		return menuItem.querySelector( ':scope > .sub-menu' );
	}

	/**
	 * Returns the direct submenu button of a menu item.
	 *
	 * @param {HTMLElement} menuItem Menu item.
	 * @return {HTMLElement|null}
	 */
	function getSubmenuButton( menuItem ) {
		if ( ! menuItem ) {
			return null;
		}

		return menuItem.querySelector( ':scope > .submenu-toggle' );
	}

	/**
	 * Measures the lowest edge of all currently open submenus
	 * and stores the required backdrop height in a CSS custom property.
	 */
	function updateMenuBackdropHeight() {
		if ( ! headerInner ) {
			return;
		}

		/*
 		* The desktop backdrop is not used in the compact layout.
 		*/
		if ( siteNavigation.classList.contains( 'is-compact' ) ) {
			headerInner.style.setProperty(
				'--menu-backdrop-height',
				'0px'
			);

			return;
		}

		const headerBottom = headerInner.getBoundingClientRect().bottom;
		let lowestSubmenuBottom = headerBottom;

		/*
         * Closed submenus have inert. Only currently open branches
         * should affect the backdrop height.
         */
		const openSubmenus = menu.querySelectorAll(
			'.sub-menu:not([inert])'
		);

		for ( const submenu of openSubmenus ) {
			const submenuRect = submenu.getBoundingClientRect();

			lowestSubmenuBottom = Math.max(
				lowestSubmenuBottom,
				submenuRect.bottom
			);
		}

		const backdropHeight = Math.max(
			0,
			Math.ceil( lowestSubmenuBottom - headerBottom )
		);

		headerInner.style.setProperty(
			'--menu-backdrop-height',
			`${ backdropHeight }px`
		);
	}
	/**
	 * Schedules one backdrop measurement after the menu state
	 * and browser layout have been updated.
	 */
	function scheduleMenuBackdropUpdate() {
		if ( ! headerInner ) {
			return;
		}

		if ( backdropUpdateFrame !== null ) {
			cancelAnimationFrame( backdropUpdateFrame );
		}

		backdropUpdateFrame = requestAnimationFrame( function() {
			backdropUpdateFrame = null;
			updateMenuBackdropHeight();
		} );
	}

	/**
	 * Closes a menu item and all nested open menu items.
	 *
	 * @param {HTMLElement} menuItem Menu item to close.
	 */
	function closeMenuItem( menuItem ) {
		if ( ! menuItem ) {
			return;
		}

		const nestedOpenItems = menuItem.querySelectorAll(
			'.menu-item-has-children.is-open'
		);

		for ( const nestedItem of nestedOpenItems ) {
			const nestedSubmenu = getSubmenu( nestedItem );
			const nestedButton = getSubmenuButton( nestedItem );

			/*
             * Disable the submenu immediately for keyboard users
             * and assistive technologies. CSS may still animate it visually.
             */
			if ( nestedSubmenu ) {
				nestedSubmenu.inert = true;
				nestedSubmenu.setAttribute( 'aria-hidden', 'true' );
			}

			nestedItem.classList.remove( 'is-open' );

			if ( nestedButton ) {
				nestedButton.setAttribute( 'aria-expanded', 'false' );
			}
		}

		const submenu = getSubmenu( menuItem );
		const button = getSubmenuButton( menuItem );

		if ( submenu ) {
			submenu.inert = true;
			submenu.setAttribute( 'aria-hidden', 'true' );
		}

		menuItem.classList.remove( 'is-open' );

		if ( button ) {
			button.setAttribute( 'aria-expanded', 'false' );
		}
		scheduleMenuBackdropUpdate();
	}

	/**
	 * Closes the open siblings of a menu item.
	 *
	 * @param {HTMLElement} menuItem Menu item whose siblings should close.
	 */
	function closeSiblingItems( menuItem ) {
		const parentList = menuItem.parentElement;

		if ( ! parentList ) {
			return;
		}

		for ( const sibling of parentList.children ) {
			if (
				sibling !== menuItem &&
				sibling.classList.contains( 'is-open' )
			) {
				closeMenuItem( sibling );
			}
		}
	}

	/**
	 * Opens a menu item.
	 *
	 * @param {HTMLElement} menuItem Menu item to open.
	 */
	function openMenuItem( menuItem ) {
		const button = getSubmenuButton( menuItem );
		const submenu = getSubmenu( menuItem );

		if ( ! button || ! submenu ) {
			return;
		}

		closeSiblingItems( menuItem );

		/*
         * Make the submenu available before it becomes visually visible.
         */
		submenu.removeAttribute( 'aria-hidden' );
		submenu.inert = false;

		menuItem.classList.add( 'is-open' );
		button.setAttribute( 'aria-expanded', 'true' );
		scheduleMenuBackdropUpdate();
	}

	/**
	 * Toggles a menu item.
	 *
	 * @param {HTMLElement} menuItem Menu item to toggle.
	 */
	function toggleMenuItem( menuItem ) {
		if ( menuItem.classList.contains( 'is-open' ) ) {
			closeMenuItem( menuItem );
		} else {
			openMenuItem( menuItem );
		}
	}

	/**
	 * Closes all open submenu branches.
	 */
	function closeAllSubmenus() {
		const openItems = menu.querySelectorAll(
			'.menu-item-has-children.is-open'
		);

		for ( const menuItem of openItems ) {
			closeMenuItem( menuItem );
		}
	}

	/**
	 * Closes the mobile navigation.
	 */
	function closeMobileMenu() {
		siteNavigation.classList.remove( 'toggled' );

		if ( menuToggle ) {
			menuToggle.setAttribute(
				'aria-expanded',
				'false'
			);
		}
	}

	/**
	 * Returns the current value of the site's own text zoom.
	 *
	 * @return {number}
	 */
	function getCurrentZoom() {
		const currentZoom = Number.parseInt(
			document.body.dataset.currentZoom ?? '0',
			10
		);

		return Number.isNaN( currentZoom )
			? 0
			: currentZoom;
	}

	/**
	 * Switches the navigation between desktop and compact layouts.
	 */
	function updateNavigationLayout() {
		const shouldBeCompact =
			compactMenuMedia.matches ||
			getCurrentZoom() >= 4;

		const wasCompact =
			siteNavigation.classList.contains( 'is-compact' );

		siteNavigation.classList.toggle(
			'is-compact',
			shouldBeCompact
		);

		/*
         * Close the navigation when switching between layouts.
         */
		if ( wasCompact !== shouldBeCompact ) {
			closeAllSubmenus();
			closeMobileMenu();
		}

		scheduleMenuBackdropUpdate();
	}

	for ( const button of submenuButtons ) {
		const menuItem = getMenuItem( button );
		const submenu = getSubmenu( menuItem );

		if ( ! menuItem || ! submenu ) {
			continue;
		}
		const isOpen = menuItem.classList.contains( 'is-open' );

		submenu.inert = ! isOpen;

		if ( isOpen ) {
			submenu.removeAttribute( 'aria-hidden' );
		} else {
			submenu.setAttribute( 'aria-hidden', 'true' );
		}
		/*
		 * A native button already converts Enter and Space into a click,
		 * so a separate keydown handler is unnecessary.
		 */
		button.addEventListener( 'click', function() {
			toggleMenuItem( menuItem );
		} );

		/*
		 * Close this branch only when focus moves outside the whole li.
		 * Moving into a nested submenu leaves the parent open.
		 */
		menuItem.addEventListener( 'focusout', function( event ) {
			const nextFocusedElement = event.relatedTarget;

			if (
				nextFocusedElement &&
				menuItem.contains( nextFocusedElement )
			) {
				return;
			}

			closeMenuItem( menuItem );
		} );
	}

	if ( menuToggle ) {
		menuToggle.addEventListener( 'click', function() {
			const isOpen = siteNavigation.classList.toggle( 'toggled' );

			menuToggle.setAttribute(
				'aria-expanded',
				isOpen ? 'true' : 'false'
			);

			if ( ! isOpen ) {
				closeAllSubmenus();
			}
		} );
	}

	siteNavigation.addEventListener( 'keydown', function( event ) {
		if ( event.key !== 'Escape' ) {
			return;
		}

		const focusedElement = event.target;

		if ( ! ( focusedElement instanceof Element ) ) {
			return;
		}

		const currentOpenItem = focusedElement.closest(
			'.menu-item-has-children.is-open'
		);

		if ( currentOpenItem ) {
			event.preventDefault();

			const button = getSubmenuButton( currentOpenItem );

			closeMenuItem( currentOpenItem );

			if ( button ) {
				button.focus();
			}
			closeMenuItem( currentOpenItem );

			return;
		}

		if ( siteNavigation.classList.contains( 'toggled' ) ) {
			event.preventDefault();
			closeMobileMenu();

			if ( menuToggle ) {
				menuToggle.focus();
			}
		}
	} );

	document.addEventListener( 'click', function( event ) {
		if ( siteNavigation.contains( event.target ) ) {
			return;
		}

		closeAllSubmenus();
		closeMobileMenu();
	} );

	compactMenuMedia.addEventListener(
		'change',
		updateNavigationLayout
	);

	const zoomObserver = new MutationObserver(
		updateNavigationLayout
	);

	zoomObserver.observe( document.body, {
		attributes: true,
		attributeFilter: [ 'data-current-zoom' ],
	} );

	window.addEventListener(
		'resize',
		scheduleMenuBackdropUpdate
	);

	if ( headerInner && 'ResizeObserver' in window ) {
		const menuResizeObserver = new ResizeObserver(
			scheduleMenuBackdropUpdate
		);

		menuResizeObserver.observe( headerInner );

		for ( const submenu of menu.querySelectorAll( '.sub-menu' ) ) {
			menuResizeObserver.observe( submenu );
		}
	}

	updateNavigationLayout();

}() );