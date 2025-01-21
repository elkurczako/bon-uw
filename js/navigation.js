/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus. Accessibility - aria messages
 * when opening/closing
 * Handles dropdown menu closing timeout in case non precise
 * mouse movement - accessibility
 */
( function() {
	const siteNavigation = document.getElementById( 'site-navigation' );

	// Return early if the navigation don't exist.
	if ( ! siteNavigation ) {
		return;
	}

	const button = siteNavigation.getElementsByTagName( 'button' )[ 0 ];

	// Return early if the button don't exist.
	if ( 'undefined' === typeof button ) {
		return;
	}

	const menu = siteNavigation.getElementsByTagName( 'ul' )[ 0 ];

	// Hide menu toggle button if menu is empty and return early.
	if ( 'undefined' === typeof menu ) {
		button.style.display = 'none';
		return;
	}

	if ( ! menu.classList.contains( 'nav-menu' ) ) {
		menu.classList.add( 'nav-menu' );
	}

	// Toggle the .toggled class and the aria-expanded value each time the button is clicked.
	button.addEventListener( 'click', function() {
		siteNavigation.classList.toggle( 'toggled' );

		if ( button.getAttribute( 'aria-expanded' ) === 'true' ) {
			button.setAttribute( 'aria-expanded', 'false' );
		} else {
			button.setAttribute( 'aria-expanded', 'true' );
		}
	} );

	// Remove the .toggled class and set aria-expanded to false when the user clicks outside the navigation.
	document.addEventListener( 'click', function( event ) {
		const isClickInside = siteNavigation.contains( event.target );

		if ( ! isClickInside ) {
			siteNavigation.classList.remove( 'toggled' );
			button.setAttribute( 'aria-expanded', 'false' );
		}
	} );

	// Get all the link elements within the menu.
	const links = menu.getElementsByTagName( 'a' );

	// Get all the link elements with children within the menu.
	const linksWithChildren = menu.querySelectorAll( '.menu-item-has-children > a, .page_item_has_children > a' );
	
	// Toggle focus each time a menu link is focused or blurred.
	for ( const link of links ) {
		link.addEventListener( 'focus', (evt) => {toggleFocus(evt)}, true );
		link.addEventListener( 'blur', (evt) => {toggleFocus(evt)}, true );
	}
	// setting equal height for submenu and its children
	 const subMenus = document.getElementsByClassName('sub-menu'); //obiekty
	 for (let i = 0; i < subMenus.length; i++) {
		 const grandPa = subMenus[i].parentNode.parentNode;
		 if ( grandPa.id === 'primary-menu' ) {
			 subMenus[i].classList.add('top-level-sub');
			 const elemChildren = subMenus[i].querySelectorAll(':scope > li');
			 let childrenCounter = elemChildren.length;
			 const elemSubmenus = subMenus[i].querySelectorAll('ul');
			 for (let j = 0; j < elemSubmenus.length; j++) {
				 const submenuChildren = elemSubmenus[j].querySelectorAll(':scope > li');
				 let subChildrenCount = submenuChildren.length;
				 childrenCounter = (subChildrenCount > childrenCounter) ? subChildrenCount : childrenCounter;
			 }
			 const height = childrenCounter * 3.5;
			 for (let j = 0; j < elemSubmenus.length; j++) {
				 elemSubmenus[j].dataset.height = height.toString() + 'em';
			 }
			 subMenus[i].dataset.height = height.toString() + 'em';
		 }
	 }

	// Toggle focus each time a menu link with children receive a touch event.
	// Toggle opened class when menu link with children is activated by keyboard ENTER or SPACE
	// Add aria-haspopup to links with children
	for ( const link of linksWithChildren ) {
		link.addEventListener( 'touchstart', (evt) => { toggleFocus(evt); }, false );
		link.addEventListener( 'keydown', (evt) => { submenuOpenHandle(evt); }, true);
		link.addEventListener( 'click', (evt) => { submenuOpenHandle(evt); }, true);
		link.setAttribute('aria-haspopup', 'true');
		link.setAttribute('aria-expanded', 'false'); //initial setting
	}
	// handle mouseover events for submenus. Subnemu is closed 1sec after mouse leave event.
	const menuItems = document.querySelectorAll('#primary-menu li.menu-item-has-children');
	Array.prototype.forEach.call(menuItems, function(elem){

		elem.addEventListener("mouseenter", function(event){
			if ('primary-menu' === this.parentNode.id) return; //top level menu doesn't open on hover
			let openEl = this;
			openEl.classList.add("opening");
			rightOrLeft(openEl);
			showTheSubmenu(openEl);
		});

		elem.addEventListener("mouseleave", function(event){
			let openEl = event.target;
			hideTheSubmenu(openEl);
			setTimeout(function () {
				if (openEl.classList.contains('opening')) return;
				openEl.classList.remove("opened");
			}, 700);
		});
	});

	/**
	 * Opens dropdown submenu
	 * @param openEl - list item with children
	 */
	function showTheSubmenu( openEl ) {
		openEl.classList.add("opened");
		const ulElem = openEl.querySelector('ul');
		ulElem.style.display = "initial";
		ulElem.style.overflow = "hidden";
		setTimeout(function () {
			ulElem.style.height = ulElem.dataset.height;
		}, 30);
		setTimeout(function () {
			ulElem.style.overflow = "visible";
			openEl.classList.remove('opening');
		}, 550);

	}

	/**
	 * Closes submenu with timeout
	 * Timeout prevents closing if submenu loses hover accidentally for a while
	 * @param openEl - list item with children
	 */
	function hideTheSubmenu( openEl  ) {
		const ulElem = openEl.querySelector('ul');
		setTimeout(function () {
			if ( null === ulElem || openEl.classList.contains('opening') ) return;
			ulElem.style.overflow = "hidden";
			ulElem.style.height = "0";
		}, 300);

		setTimeout(function () {
			if ( null === ulElem || openEl.classList.contains('opening')) return;
			ulElem.style.display = "none";
			ulElem.classList.remove("opened");
		}, 700);
	}
	/**
	 * Sets or removes .focus class on an element.
	 */
	function toggleFocus(evt) {
		const thisElem = evt.target;
		let action;
		if (evt.type === 'focus' || evt.type === 'blur') {
			let self = thisElem;
			// Move up through the ancestors of the current link until we hit .nav-menu.
			while (!self.classList.contains('nav-menu')) {
				// On li elements toggle the class .focus.
				if ('li' === self.tagName.toLowerCase()) {
					let text1 = self.querySelector('a').innerHTML;
					action = self.classList.toggle('focus');
					if (self.classList.contains('menu-item-has-children') && action === false) {
						setTimeout(IsFocusOnExpandedElem, 200);
					}
				}
				self = self.parentNode;
			}
		}

		if ( evt.type === 'touchstart' ) {
			const menuItem = thisElem.parentNode;
			 evt.preventDefault();
			for ( const link of menuItem.parentNode.children ) {
				if ( menuItem !== link ) {
					link.classList.remove( 'focus' );
				}
			}
			menuItem.classList.toggle( 'focus' );
			submenuOpenHandle(evt);
		}
	}
	
	/** Adds or removes "opened" class to list item with children based on key code
	*  Key selection complies with WAI specification
	 *
	 * @param evt - event
	 */
	function submenuOpenHandle(evt) {
		const thisElem = evt.target;
		const listItem = thisElem.parentNode;
		const childList = listItem.querySelector('ul');

		if ( evt.type === 'click' && ( thisElem.hash === '' || thisElem.hash === undefined ) ) {
			if ( thisElem.href  === window.location.href + "#" )	{
				evt.preventDefault();
			}
		}
		let eventKey = evt.code;
		let redFlag = false;
		if (! listItem.classList.contains('opened')) {
			switch (eventKey) { // handle event when screen reader is off
				case 'Space':
				case 'ArrowDown':
					listItem.classList.add('opening');
					rightOrLeft(listItem);
					changeOpenState(thisElem, 'true');
					redFlag = true;
					showTheSubmenu(listItem);
				break;	
			}
			if ( (evt.type === 'click' || evt.type === 'touchstart') && evt.code === undefined && redFlag === false) { // handle event when screen reader is on
				listItem.classList.add('opening');
				rightOrLeft(listItem);
				changeOpenState(thisElem, 'true');
				showTheSubmenu(listItem);
			}

		} else {
			switch (eventKey) {// handle event when screen reader is off
				case 'Space':
				case 'ArrowUp':
					changeOpenState(thisElem, 'false');
					redFlag = true;
					hideTheSubmenu( listItem );
					setTimeout(function () {
						if (listItem.classList.contains('opening')) return;
						listItem.classList.remove("opened");
					}, 700);
				break;
			}
			if ((evt.type === 'click' || evt.type === 'touchstart') && evt.code === undefined && redFlag === false) { // handle event when screen reader is on
				changeOpenState(thisElem, 'false');
				hideTheSubmenu( listItem );
				setTimeout(function () {
					if (listItem.classList.contains('opening')) return;
					listItem.classList.remove("opened");
				}, 700);
			}
		}

	}

	/**
	 * Hides submenu when it loses focus
	 */
	function IsFocusOnExpandedElem() {
		const openElements = menu.querySelectorAll( '.opened' );
		for (const menuItem of openElements) {
			if (menuItem.classList.contains( 'opened' ) && !menuItem.classList.contains( 'focus' )) {
				menuItem.classList.remove( 'opened' );
				changeOpenState( menuItem, false );
				const childUl = menuItem.querySelector('ul');
				hideTheSubmenu(childUl);
			}
		}
	}

	/** Just toggles aria-expanded attribute
	 *
	 * @param elem
	 * @param isExpanded
	 */
	function changeOpenState(elem, isExpanded) {
		if (elem.hasAttribute('aria-expanded')) {
			elem.setAttribute('aria-expanded', isExpanded);
		}
	}

	/**
	 * Prevents expanding right side menu items offscreen
	 * @param element - top level menu list item
	 */
	function rightOrLeft( element ) {
		if ( 'primary-menu' === element.parentNode.id ){
			const viewportWidth = document.documentElement.clientWidth;
			let elemX = element.getBoundingClientRect().x;
			if ( viewportWidth / 2 < elemX ) element.classList.add('expand-me-to-left');
		}
	}

		
}() );
