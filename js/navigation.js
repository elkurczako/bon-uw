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
		link.addEventListener( 'focus', toggleFocus, true );
		link.addEventListener( 'blur', toggleFocus, true );
	}

	// obserwuje scrolla i nadaję klasę "showme"
		
		LasElems = document.getElementsByClassName('sub-menu'); //obiekty
		
		var intersectionOptions = { //pcje obserwatora
			root: null,  // cały viewport
			rootMargin: '0px',
			threshold: 0.1
		}
		
		let callback = (entries, observer) => { //działanie po wyzwoleniu - entries to obiekty
			entries.forEach( entry => {
				if(entry.target.classList.contains('sub-menu') && entry.intersectionRatio > 0){
					//entry.target.classList.add('showme');
					var elemtoShow = entry.target;
					var delay = setTimeout( addShowMe, 20, elemtoShow);
					//observer.unobserve(entry.target); //pokazałem i nie muszę już obserwować
				} else {
					if(entry.target.classList.contains('showme') && entry.intersectionRatio == 0){
						var elemToHide = entry.target;
						var delay = setTimeout( removeShowMe, 20, elemToHide);
					}
				}
			});
		}
		
		observer = new IntersectionObserver(callback, intersectionOptions); //obserwator
		
		for (var i = 0; i < LasElems.length; i++) {
			observer.observe(LasElems[i]); //targety obserwatora
		}
		




	// Toggle focus each time a menu link with children receive a touch event.
	// Toggle opened class when menu link with children is activated by keyboard ENTER or SPACE
	// Add aria-haspopup to links with children
	for ( const link of linksWithChildren ) {
		link.addEventListener( 'touchstart', toggleFocus, false );
		link.addEventListener( 'keydown', SubmenuOpenHandle, true);
		link.addEventListener( 'click', SubmenuOpenHandle, true);
		link.setAttribute('aria-haspopup', 'true');
		link.setAttribute('aria-expanded', 'false'); //initial setting
	}
	
	/**
	 * Sets or removes .focus class on an element.
	 */
	function toggleFocus() {
		if ( event.type === 'focus' || event.type === 'blur' ) {
			let self = this;
			console.log(event.type);
			// Move up through the ancestors of the current link until we hit .nav-menu.
			while ( ! self.classList.contains( 'nav-menu' ) ) {
				// On li elements toggle the class .focus.
				if ( 'li' === self.tagName.toLowerCase() ) {
					let text1 = self.querySelector('a').innerHTML;
					//console.log(text1);
					corobie = self.classList.toggle( 'focus' );	
					//console.log(corobie);
					if (self.classList.contains('menu-item-has-children') && corobie === false) {
						var checkIfStillOpen = setTimeout( IsFocusOnExpandedElem, 200);
					}
				}
				self = self.parentNode;
			}
		}

		if ( event.type === 'touchstart' ) {
			const menuItem = this.parentNode;
			event.preventDefault();
			for ( const link of menuItem.parentNode.children ) {
				if ( menuItem !== link ) {
					link.classList.remove( 'focus' );
				}
			}
			menuItem.classList.toggle( 'focus' );
		}
	}
	
	/* Adds or removes "opened" class to list item with children based on key code  
	*  Key selection complies with WAI specification */
	function SubmenuOpenHandle() {
		
		eventkey = event.code;
		let redflag = false;
		if (!this.parentNode.classList.contains('opened')){
			switch (eventkey) { // handle event when screenreader is off
				case 'Space':
				case 'ArrowDown':
				this.parentNode.classList.add('opened');
				changeOpenState(this, 'true');
				redflag = true;
				break;	
			}
			if (event.type === 'click' && event.code === undefined && redflag === false) { // handle event when screenreader is on
				this.parentNode.classList.add('opened');
					changeOpenState(this, 'true');
			}
		} else {
			switch (eventkey) {// handle event when screenreader is off
				case 'Space':
				case 'ArrowUp':
				this.parentNode.classList.remove('opened');
				changeOpenState(this, 'false');
				redflag = true;
				break;
			}
			if (event.type === 'click' && event.code === undefined && redflag === false) { // handle event when screenreader is on
				this.parentNode.classList.remove('opened');
				changeOpenState(this, 'false');
			}	
		}
	}
	
	function IsFocusOnExpandedElem() {
		const openElements = menu.querySelectorAll( '.opened' );
		for (const menuItem of openElements) {
			if (menuItem.classList.contains( 'opened' ) && !menuItem.classList.contains( 'focus' )) {
				menuItem.classList.remove( 'opened' );
				changeOpenState( menuItem, false );
			}
		}
	}
	
	// Just toggles aria-expanded attribute
	function changeOpenState(elem ,isopen) {
		if (elem.hasAttribute('aria-expanded')) {
			elem.setAttribute('aria-expanded', isopen);
		}
	}
	

	function addShowMe(elem) {
		elem.classList.add('showme');
	}
	function removeShowMe(elem) {
		elem.classList.remove('showme');
	}
		
}() );
