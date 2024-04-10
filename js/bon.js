//Obsługa pełnego załadowania DOM zamiast jQuery
(function(funcName, baseObj) {
    "use strict";    
    funcName = funcName || "docReady";
    baseObj = baseObj || window;
    var readyList = [];
    var readyFired = false;
    var readyEventHandlersInstalled = false;
   
    function ready() {
        if (!readyFired) {
            readyFired = true;
            for (var i = 0; i < readyList.length; i++) {
                readyList[i].fn.call(window, readyList[i].ctx);
            }
            readyList = [];
        }
    }
    
    function readyStateChange() {
        if ( document.readyState === "complete" ) {
            ready();
        }
    }
    
    baseObj[funcName] = function(callback, context) {
        if (typeof callback !== "function") {
            throw new TypeError("callback for docReady(fn) must be a function");
        }
        if (readyFired) {
            setTimeout(function() {callback(context);}, 1);
            return;
        } else {
            readyList.push({fn: callback, ctx: context});
        }
        if (document.readyState === "complete" || (!document.attachEvent && document.readyState === "interactive")) {
            setTimeout(ready, 1);
        } else if (!readyEventHandlersInstalled) {
            if (document.addEventListener) {
                document.addEventListener("DOMContentLoaded", ready, false);
                window.addEventListener("load", ready, false);
            } else {
                document.attachEvent("onreadystatechange", readyStateChange);
                window.attachEvent("onload", ready);
            }
            readyEventHandlersInstalled = true;
        }
    }
})("docReady", window);

// FUNKCJE PO ZAŁADOWANIU DOM ***************************************
//jak załaduje się lub odświeża strona, sprawdzam, czy nie włączono któregoś ze stylów dla WCAG 
// !!!!!!! Przerzuciłem to do header.php, bo dorzucenie elementu do headera powodowało jego przeładowanie w DOM
// i w konsekwencji ponowne załadowanie wszystkich skryptów. JS robił się 2 razy... meh...


docReady(function(){
	bon_handle_contrast_button();
//	ndAccessibility();
//	testZoom();
	zoomButtons();
	archiveView();
});

//obserwuje przyciski zmiany wyglądy  list/grid
function archiveView() {
	var listButton = document.querySelector('#list-view-btn');
	var gridButton = document.querySelector('#grid-view-btn');
	if (listButton !== null) {
		listButton.addEventListener('click',changeListView, false);
		gridButton.addEventListener('click',changeGridView, false);	
	}
}	

//zmienia widok archiwum
function changeListView() {
	var articles = document.getElementById('post-list');
	var lbutton = document.querySelector('#list-view-btn');
	var pbutton = document.querySelector('#grid-view-btn');
	if (articles !== null) {
		if (articles.classList.contains('grid-view') ) articles.classList.remove('grid-view');
		lbutton.setAttribute('aria-pressed','true');
		lbutton.classList.add('btn-pressed');
		pbutton.setAttribute('aria-pressed','false');
		pbutton.classList.remove('btn-pressed');
		if (! lbutton.classList.contains('default-view')) {
			setArchiveCookie('add');
		} else {
			setArchiveCookie('remove')
		}
	}
}

function changeGridView() {
	var articles = document.getElementById('post-list');
	var lbutton = document.querySelector('#list-view-btn');
	var pbutton = document.querySelector('#grid-view-btn');
	if (articles !== null) {
		if (! articles.classList.contains('grid-view') ) articles.classList.add('grid-view');
		pbutton.setAttribute('aria-pressed','true');
		pbutton.classList.add('btn-pressed');
		lbutton.setAttribute('aria-pressed','false');
		lbutton.classList.remove('btn-pressed');
		if (! pbutton.classList.contains('default-view')) {
			setArchiveCookie('add');
		} else {
			setArchiveCookie('remove')
		}
	}
	
}

function setArchiveCookie(aciton) {
	var ndCookie =  "ArchView"; //moje cookie
	if (aciton === 'remove')	{
		var ndCurrentCookies = decodeURIComponent(document.cookie); //czytam istniejące cookiesy
		var coookieArray = ndCurrentCookies.split(';'); //szukam czy istnieją już cookiesy i jeśli pasują do dowolnego mojego, usuwam.
		var l = coookieArray.length;
		for (var i = 0; i < l; i++) {
			var c = coookieArray[i];
			var cname = coookieArray[i].substring(0 , c.length -2);
			if (cname.trim() == ndCookie){	//jeśli istnieje moje cookie, to usuwam
				cname = ndCookie + "=";
				document.cookie = cname + "; SameSite=Lax; Secure; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
			}
		}
	}
	if (aciton === 'add')	{
		var dzis = new Date();
		var year = dzis.getFullYear();
		var month = dzis.getMonth();
		var day = dzis.getDate();
		var expire = new Date(year + 1, month, day);
		document.cookie = ndCookie + "=1; SameSite=Lax; Secure; expires=" + expire + "; path=/;"; 
	}
}

// Sprawdza jaki jest zoom
 function testZoom() {
	window.addEventListener("resize", getSizes, false);
 }

function getSizes() {
	let out = document.querySelector(".search-field");
	let body = document.body;
	let zoom = body.clientWidth + "px x " +	body.clientHeight + "px";
	out.placeholder = zoom;
}
// Przyciski zmiany wielkości czcionki
function zoomButtons() {
	var zoominButton = document.querySelector('#font-increase');
	var zoomresetButton = document.querySelector('#font-reset');
	var zoomoutButton = document.querySelector('#font-decrease');
	if (zoominButton !== null) {
	zoominButton.addEventListener("click", function() {AccessibilityFontButton(true);}, true);
		zoomresetButton.addEventListener("click", AccessibilityFontReset, true);
		zoomoutButton.addEventListener("click", function() {AccessibilityFontButton(false);}, true);
		var theZoom = parseInt(zoominButton.dataset.currentZoom) ;
	//	// console.log('odczytany przy wczytywaniu dataset theZoom to ' + theZoom);
		if (theZoom > 0) {
			AccessibilitySetZoom(theZoom); 
		}
	}
}

function FontCookieModify(fontCookie) {
//	// console.log('mam zmnienić cookie na ' + fontCookie);
	if (fontCookie === 0){
		var ndCurrentCookies = decodeURIComponent(document.cookie); //czytam istniejące cookiesy
//		// console.log('ndCurrentCookies ' + ndCurrentCookies);
		var ndCookie = "ndZoom"; //moje cookie
		var coookieArray = ndCurrentCookies.split(';'); //szukam czy istnieją już cookiesy i jeśli pasują do dowolnego mojego, usuwam.
		var l = coookieArray.length;
		for (var i = 0; i < l; i++) {
			var c = coookieArray[i];
			var cname = coookieArray[i].substring(0 , c.length -2);
			// console.log('cname.trim() ' + cname.trim());
			if (cname.trim() == ndCookie){	//jeśli istnieje moje cookie, to usuwam
				cname = ndCookie + "=" + fontCookie;
				document.cookie = cname + "; secure; samesite=lax; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
				// console.log('ustawiam cookie na ' + fontCookie + ' i usuwam - ' + cname + "; secure; samesite=lax; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;");
			}
		}
	}	else {
		var dzis = new Date();
		var year = dzis.getFullYear();
		var month = dzis.getMonth();
		var day = dzis.getDate();
		var expire = new Date(year + 1, month, day);
		document.cookie = "ndZoom=" + fontCookie +"; secure; samesite=lax; expires=" + expire + "; path=/;";
		// console.log('ustawiam cookie na ' + fontCookie);
	}
}

function AccessibilitySetZoom(zoom) {
	if (parseInt(zoom) === 0 || parseInt(zoom) > 8) return; //max ilość kroków zooma
	AccessibilityFontReset();
	var ShowZoom = document.getElementById('zoom-ratio');
	var zoomFactor = parseInt(zoom) * 0.2;
	var DOMElements = [ //zmiana elementów tekstowych
		'body', 
		'button', 
		'input', 
		'select', 
		'optgroup', 
		'textarea'
		];
	
		for (var i = 0; i < DOMElements.length; i++) {
			let Elems = document.getElementsByTagName(DOMElements[i]);
			for ( var j = 0; j < Elems.length; j++) {
				let currentSize = parseInt(window.getComputedStyle(Elems[j]).getPropertyValue("font-size"));
				let newSize = currentSize + currentSize * zoomFactor;
				Elems[j].style.fontSize = newSize + 'px';
			}
		}
	var wcagbtn = document.getElementsByClassName('wcag-btn'); //zmiana samych guziczków
	for (var k = 0; k < wcagbtn.length; k++) {
		let currentSize = parseInt(window.getComputedStyle(wcagbtn[k]).getPropertyValue("width"));		
		let newSize = currentSize + currentSize * zoomFactor;
			wcagbtn[k].style.width = newSize + 'px';
			wcagbtn[k].style.height = newSize + 'px';
	}
	var ShowZoom = document.getElementById('zoom-ratio');
	if (parseInt(zoom) > 0 ) {
		let ratio = parseInt(zoom) * 20 + 100;
		ShowZoom.innerHTML = ratio +'%';
	} else {
		ShowZoom.innerHTML = ' ';
	}
	// if (parseInt(zoom) >= 4) {
		// var buttonSet = document.querySelector('#wcag-buttons'); // jeśli jest zoom to ustaiwma je na sztywno
		// buttonSet.style.display = 'inline-block';
	// }
	newZoom = parseInt(zoom);
	var zoomDataElem = document.getElementById('font-increase');
	zoomDataElem.dataset.currentZoom = newZoom;
	// console.log('Ustawiam data zoom na ' + zoomDataElem.dataset.currentZoom);
	FontCookieModify(newZoom);
}

function AccessibilityFontReset() {
	var DOMElements = [
		'body', 
		'button', 
		'input', 
		'select', 
		'optgroup', 
		'textarea'
		];
	for (var i = 0; i < DOMElements.length; i++) {
		let Elems = document.getElementsByTagName(DOMElements[i]);
		for ( var j = 0; j < Elems.length; j++) {
			Elems[j].style.fontSize = 'calc(13px + (36 - 13) * ((100vw - 1367px) / (3840 - 1367)))';
		}
	}
	var wcagbtn = document.getElementsByClassName('wcag-btn');
	let buttonSet = document.querySelector('#wcag-buttons');
	buttonSet.removeAttribute("style");
	for (var k = 0; k < wcagbtn.length; k++) {
		wcagbtn[k].style.width = '2.5rem';
		wcagbtn[k].style.height = '2.5rem';
	}
	FontCookieModify(0);
	var zoomDataElem = document.getElementById('font-increase');
	zoomDataElem.dataset.currentZoom = 0;
}

function AccessibilityFontButton(action) {
	var zoomDataElem = document.getElementById('font-increase');
	var prevZoom = zoomDataElem.dataset.currentZoom;
	if (action === true) {
		var newZoom = parseInt(prevZoom) + 1;
		// console.log('było zoom '+ prevZoom + ' i zmieniam na ' + newZoom);
	} else { 
		var newZoom = parseInt(prevZoom) - 1;
		// console.log('było zoom '+ prevZoom + ' i zmieniam na ' + newZoom);
		if (newZoom <= 0) {
			AccessibilityFontReset();
			return;
		}
	}
	AccessibilitySetZoom(newZoom);
}

// Efekty przycisków - , kontrast, i kolory- kontrolowane za pomocą cookies i linkowanych arkuszy stylów w head
// 
function ndAccessibility(ndCook) {
	var ndCurrentCookies = decodeURIComponent(document.cookie); //czytam istniejące cookiesy
	var ndCookie =  "ndContrast"; //moje cookie
	var coookieArray = ndCurrentCookies.split(';'); //szukam czy istnieją już cookiesy i jeśli pasują do dowolnego mojego, usuwam.
	var l = coookieArray.length;
	var cookieRemove = 0
	for (var i = 0; i < l; i++) {
		var c = coookieArray[i];
		var cname = coookieArray[i].substring(0 , c.length -2);
		if (cname.trim() == ndCookie){	//jeśli istnieje moje cookie, to usuwam
			cname = ndCookie + "=";
			document.cookie = cname + "; SameSite=Lax; Secure; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
			cookieRemove = 1;
			// i wywalić arkusz z DOM jeśli istnieje
			var existID = document.getElementById("nd-dark-css");
			if (existID !== null) existID.parentNode.removeChild(existID);
		}
	}
	if (cookieRemove === 0)	{//teraz trzeba dodać nowe cookie jeśli nie usuwałem
		var dzis = new Date();
		var year = dzis.getFullYear();
		var month = dzis.getMonth();
		var day = dzis.getDate();
		var expire = new Date(year + 1, month, day);
		document.cookie = ndCookie + "=1; SameSite=Lax; Secure; expires=" + expire + "; path=/;"; 
		// i dodać arkusz w DOM
		// tworzę link do arkusza stylów
		var ndHead = document.getElementsByTagName("head")[0];
		var htmlURI = object_name.templateUrl;
		var	ndLink = document.createElement("link");
			ndLink.id = "nd-dark-css" ;
			ndLink.rel = "stylesheet" ;
			ndLink.href = htmlURI + "/css/scheme-dark.css"; 
			ndLink.type = "text/css";
			ndHead.appendChild(ndLink);
	}	
}

//przenoszę focus po kliknięciu przycisku myszką żeby przycisk nie zostawał aktywny 
 function wcagRemoveFocus() {
	x = document.getElementById("site-logo");
	x.focus();
}

//obsługa buttona wcag - aria-pressed
function bon_contrast_btn_used() {
	var wcagbtn = document.querySelector('#nightmode');
	if (wcagbtn !== null) {
		var state = wcagbtn.getAttribute('aria-pressed');
		if (state === 'false') {
			wcagbtn.setAttribute('aria-pressed','true');
		} else {
			wcagbtn.setAttribute('aria-pressed','false');
		}
	}
}

// funkcja startowa buttona wcag - do zmiany aria-pressed
function bon_handle_contrast_button() {
	var wcagbtn = document.querySelector('#nightmode');
	if (wcagbtn !== null) {
		wcagbtn.addEventListener("click", bon_contrast_btn_used, true);
	}
}
//koniec efektów WCAG
