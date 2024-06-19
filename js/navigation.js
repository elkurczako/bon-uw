/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus.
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
	// handle Srolling and toggle of class "showme" for sub menus
	const subMenus = document.getElementsByClassName('sub-menu'); //obiekty
	const intersectionOptions = {
		root: null,  // whole viewport
		rootMargin: '0px',
		threshold: 0.1
	};
	let observerCallback = (entries, observer) => {
			entries.forEach( entry => {
				if(entry.target.classList.contains('sub-menu') && entry.intersectionRatio > 0){
					let elemToShow = entry.target;
					setTimeout(addShowMe, 20, elemToShow);
				} else {
					if(entry.target.classList.contains('sub-menu') && entry.target.classList.contains('showme') && entry.intersectionRatio === 0){
						const elemToHide = entry.target;
						setTimeout(removeShowMe, 20, elemToHide);
					}
				}
			});
		}
		
	let observer = new IntersectionObserver(observerCallback, intersectionOptions);
	for (let i = 0; i < subMenus.length; i++) {
		observer.observe(subMenus[i]);
	}
	function addShowMe(elem) {
		elem.classList.add('showme');
	}
	function removeShowMe(elem) {
		elem.classList.remove('showme');
	}

	// Toggle focus each time a menu link with children receive a touch event.
	// Toggle opened class when menu link with children is activated by keyboard ENTER or SPACE
	// Add aria-haspopup to links with children
	for ( const link of linksWithChildren ) {
		link.addEventListener( 'touchstart', (evt) => {console.log(`TOUCHSTART FIRED`); toggleFocus(evt);}, false );
		link.addEventListener( 'keydown', (evt) => {submenuOpenHandle(evt);}, true);
		link.addEventListener( 'click', (evt) => {submenuOpenHandle(evt);}, true);
		link.setAttribute('aria-haspopup', 'true');
		link.setAttribute('aria-expanded', 'false'); //initial setting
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
			 console.log(`preventing touchstart`);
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
		console.log(`event `, evt);
		if ( evt.type === 'click' && ( thisElem.hash === '' || thisElem.hash === undefined ) ) {
			if ( thisElem.href  === window.location.href + "#" )	{
				console.log(`Preventing anchor follow`);
				evt.preventDefault();
			}
		}
		let eventKey = evt.code;
		let redFlag = false;
		if (! thisElem.parentNode.classList.contains('opened')) {
			switch (eventKey) { // handle event when screenreader is off
				case 'Space':
				case 'ArrowDown':
					thisElem.parentNode.classList.add('opened');
					changeOpenState(thisElem, 'true');
					redFlag = true;
				break;	
			}
			if ( (evt.type === 'click' || evt.type === 'touchstart') && evt.code === undefined && redFlag === false) { // handle event when screenreader is on
				thisElem.parentNode.classList.add('opened');
				changeOpenState(thisElem, 'true');
			}
		} else {
			switch (eventKey) {// handle event when screenreader is off
				case 'Space':
				case 'ArrowUp':
					thisElem.parentNode.classList.remove('opened');
					changeOpenState(thisElem, 'false');
					redFlag = true;
				break;
			}
			if ((evt.type === 'click' || evt.type === 'touchstart') && evt.code === undefined && redFlag === false) { // handle event when screenreader is on
				thisElem.parentNode.classList.remove('opened');
				changeOpenState(thisElem, 'false');
			}	
		}
	}

	/**
	 */
	function IsFocusOnExpandedElem() {
		const openElements = menu.querySelectorAll( '.opened' );
		for (const menuItem of openElements) {
			if (menuItem.classList.contains( 'opened' ) && !menuItem.classList.contains( 'focus' )) {
				menuItem.classList.remove( 'opened' );
				changeOpenState( menuItem, false );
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

		
}() );
