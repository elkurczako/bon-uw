docReady(function() {
    handleAccessibilityPanel();
    handleAccessibilityButtons(); //WCAG buttons
    zoomButtons(); //WCAG buttons
});

/**
 * Detecting current color scheme and scheme cookie
 * @returns theme color scheme {string}
 */


// WCAG PANEL *********************************************************************
/**
 * wcag panel observe
 */
function handleAccessibilityPanel() {
    let panelBtn = document.querySelector('#wcag-panel');
    let panel = document.querySelector('#wcag-buttons');
    if (panelBtn !== null) {
        panelBtn.addEventListener('click',toggleAccessibilityPanel, false);
    }
    if (panel !== null) {
        panel.addEventListener('focusout',(e)=>{
            const currentTarget = e.currentTarget;
            let panelBtn = document.querySelector('#wcag-panel');
            let expanded = panelBtn.getAttribute('aria-expanded');
            if (expanded === "true") {
                requestAnimationFrame(() => {
                    if (!currentTarget.contains(document.activeElement)) {
                        toggleAccessibilityPanel();
                    }
                });
            }
        });
    }
}
/**
 * wcag panel toggle
 */
function toggleAccessibilityPanel() {
    let panelBtn = document.querySelector('#wcag-panel');
    let expanded = panelBtn.getAttribute('aria-expanded');
    let panel = document.querySelector('#niewi-accessibility');
    let label = document.querySelector('#wcag-panel svg');

    if (expanded === "false") {
        panel.style.display = 'flex';
        panelBtn.setAttribute('aria-expanded', 'true');
        label.ariaLabel = phpStrings.wcagopened;
    } else {
        panel.style.display = 'none';
        panelBtn.setAttribute('aria-expanded', 'false');
        label.ariaLabel = phpStrings.wcagclosed;
    }
}
// END WCAG PANEL *********************************************************************

// COLOR SCHEMES *********************************************************************
/**
 *  start observe color scheme button -  aria-pressed
 */
function handleAccessibilityButtons() {
    var wcagBtns = document.querySelectorAll('#wcag-schemes button');
    for ( let i = 0; i < wcagBtns.length; i++) {
        if (wcagBtns[i] !== null) {
            wcagBtns[i].addEventListener("click", colorSchemeBtnAction, true);
        }
    }
}

/**
 * Handle color scheme button click
 */
function colorSchemeBtnAction() {

    let wcagbtn = {
        'dark':document.querySelector('#nightmode'),
        'light':document.querySelector('#lightmode'),
        'auto':document.querySelector('#automode'),
        'contrast':document.querySelector('#contrast'),
    };
    Object.entries(wcagbtn).forEach(([scheme, btn])=> {
            let state = btn.getAttribute('aria-pressed');
            if (this === btn) {
                if (state === 'false') {
                    btn.setAttribute('aria-pressed', 'true');
                    document.body.classList.remove('nd-dark', 'nd-light', 'nd-contrast','nd-auto');
                    setColorScheme(scheme);
                }
            } else {
                btn.setAttribute('aria-pressed', 'false');
            }
        }
    );
}

/**
 * Handle cookies when color scheme adding or removing
 */
function setColorScheme(scheme = 'auto') {
    let currentCookies = decodeURIComponent(document.cookie); //czytam istniejące cookiesy
    let ndCookies = {
        'dark':'darkScheme',
        'contrast':'contrastScheme',
        'light': 'lightScheme',
    };
    let cookieArray = currentCookies.split(';');
    for (let i = 0; i < cookieArray.length; i++) {
        let cookieName = cookieArray[i].substring(0, cookieArray[i].length - 2);
        for (const [ndKey,ndVal] of Object.entries(ndCookies)) {
            if (cookieName.trim() === ndVal) {
                if (ndKey !== scheme) {
                    document.cookie = ndVal + "=; SameSite=Lax; Secure; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
                }
            }
        }
    }
    addColorSchemeCookie(scheme);
}

/**
 * Loading dark or contrast mode stylesheet
 * @param scheme
 */
function addColorSchemeCookie(scheme = 'auto') {
    if (scheme === 'auto') {
        document.body.classList.add('nd-' + scheme);
        return;
    }
    console.log(`Adding scheme ${scheme}`);
    let cookieName = '';
    if (scheme === 'dark') {
        cookieName = 'darkScheme';
    } else if (scheme === 'contrast') {
        cookieName = 'contrastScheme';
    } else if (scheme === 'light') {
        cookieName = 'lightScheme';
    } else {
        return;
    }
    let today = new Date();
    let year = today.getFullYear();
    let month = today.getMonth();
    let day = today.getDate();
    let expire = new Date(year + 1, month, day);
    if (scheme !== 'auto') document.cookie = cookieName+"=1; SameSite=Lax; Secure; expires=" + expire + "; path=/;";
    document.body.classList.add('nd-' + scheme);
}


// END COLOR SCHEMES *********************************************************************

// FONT SIZE BUTTONS *********************************************************************
/**
 *  start observe font size change buttons
 */
function zoomButtons() {
    var zoominButton = document.querySelector('#font-increase');
    var zoomresetButton = document.querySelector('#font-reset');
    var zoomoutButton = document.querySelector('#font-decrease');
    var zoomDataElem = document.querySelector('body');
    if (zoominButton !== null) {
        zoominButton.addEventListener("click", function() {AccessibilityFontButton(true);}, true);
        zoomresetButton.addEventListener("click", AccessibilityFontReset, true);
        zoomoutButton.addEventListener("click", function() {AccessibilityFontButton(false);}, true);
        var theZoom = parseInt(zoomDataElem.dataset.currentZoom) ;
        if (theZoom > 0) {
            AccessibilitySetZoom(theZoom);
        }
    }
}

function FontCookieModify(fontCookie) {
    if (fontCookie === 0){
        var ndCurrentCookies = decodeURIComponent(document.cookie); //czytam istniejące cookiesy
        var ndCookie = "ndZoom"; //moje cookie
        var coookieArray = ndCurrentCookies.split(';'); //szukam czy istnieją już cookiesy i jeśli pasują do dowolnego mojego, usuwam.
        var l = coookieArray.length;
        for (var i = 0; i < l; i++) {
            var c = coookieArray[i];
            var cname = coookieArray[i].substring(0 , c.length -2);
            if (cname.trim() === ndCookie){	//jeśli istnieje moje cookie, to usuwam
                cname = ndCookie + "=" + fontCookie;
                document.cookie = cname + "; secure; samesite=lax; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            }
        }
    }	else {
        var dzis = new Date();
        var year = dzis.getFullYear();
        var month = dzis.getMonth();
        var day = dzis.getDate();
        var expire = new Date(year + 1, month, day);
        document.cookie = "ndZoom=" + fontCookie +"; secure; samesite=lax; expires=" + expire + "; path=/;";
    }
}

function AccessibilitySetZoom(zoom) {
    if (parseInt(zoom) === 0 || parseInt(zoom) > 8) return; //max ilość kroków zooma
    AccessibilityFontReset();
    var ShowZoom = document.getElementById('zoom-ratio');
    var zoomFactor = parseInt(zoom) * 0.2;
    var DOMElements = [ //zmiana elementów tekstowych
        'body',
    ];

    for (var i = 0; i < DOMElements.length; i++) {
        let Elems = document.getElementsByTagName(DOMElements[i]);
        for ( var j = 0; j < Elems.length; j++) {
            let currentSize = parseInt(window.getComputedStyle(Elems[j]).getPropertyValue("font-size"));
            let newSize = currentSize + currentSize * zoomFactor;
            Elems[j].style.fontSize = newSize + 'px';
        }
    }

    var library = document.getElementById('library-navigation');
    library.style.position = 'relative';
    library.style.zIndex = '0';
    var topics = document.getElementById('topic-menu');

    var libMenuitems = document.getElementsByClassName('topic-menuitem');``
    for (var p = 0 ; p < libMenuitems.length; p++) {
        libMenuitems[p].style.width = 'calc((100vw - 10rem) / 5)';
    }
    let itemWidth = parseInt(window.getComputedStyle(libMenuitems[0]).getPropertyValue("width"))
    topics.style.width = ((itemWidth * (libMenuitems.length + 1)) >1280 ) ? '100%' : 'var(--content)' ;

    if (parseInt(zoom) > 0 ) {
        let ratio = parseInt(zoom) * 20 + 100;
        ShowZoom.innerHTML = ratio +'%';
    } else {
        ShowZoom.innerHTML = ' ';
    }

    newZoom = parseInt(zoom);
    var zoomDataElem = document.querySelector('body');
    zoomDataElem.dataset.currentZoom = newZoom;
    FontCookieModify(newZoom);
}

function AccessibilityFontReset() {
    var DOMElements = [
        'body',
    ];
    for (var i = 0; i < DOMElements.length; i++) {
        let Elems = document.getElementsByTagName(DOMElements[i]);
        for ( var j = 0; j < Elems.length; j++) {
            Elems[j].style.fontSize = 'clamp(13px, 0.8vw, 36px)';
        }
    }
    document.getElementById('library-navigation').removeAttribute("style");
    var libMenuitems = document.querySelectorAll('.topic-menuitem');
    for (var l =0 ; l < libMenuitems.length; l++) {
        libMenuitems[l].removeAttribute("style");
    }
    document.getElementById('topic-menu').removeAttribute("style");

    FontCookieModify(0);
    var zoomDataElem = document.querySelector('body');
    zoomDataElem.dataset.currentZoom = 0;
}

function AccessibilityFontButton(action) {
    var zoomDataElem = document.querySelector('body');
    var prevZoom = zoomDataElem.dataset.currentZoom;
    var newZoom = 0;
    if (action === true) {
        newZoom = parseInt(prevZoom) + 1;
    } else {
        newZoom = parseInt(prevZoom) - 1;
        if (newZoom <= 0) {
            AccessibilityFontReset();
            return;
        }
    }
    AccessibilitySetZoom(newZoom);
}
// END FONT SIZE BUTTONS *********************************************************************