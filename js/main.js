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

docReady(function(){
	archiveView();
    initTabList()
});

//obserwuje przyciski zmiany wyglądy  list/grid
function archiveView() {
	const listButton = document.querySelector('#list-view-btn');
	const gridButton = document.querySelector('#grid-view-btn');
	if (listButton !== null) {
		listButton.addEventListener('click',changeView, false);
		gridButton.addEventListener('click',changeView, false);
	}
}	

//zmienia widok archiwum
function changeView() {
	const articles = document.getElementById('post-list');
	const listButton = document.querySelector('#list-view-btn');
	const gridButton = document.querySelector('#grid-view-btn');
	let view = '';
	if (articles !== null) {
		if ( this === listButton ) {
			view = 'list';
			articles.classList.remove('grid');
			articles.classList.add('list');
			listButton.setAttribute('aria-pressed','true');
			gridButton.setAttribute('aria-pressed','false');
		} else {
			view = 'grid';
			articles.classList.add('grid');
			articles.classList.remove('list');
			listButton.setAttribute('aria-pressed','false');
			gridButton.setAttribute('aria-pressed','true');
		}
		setArchiveCookie(view);

	}
}
function setArchiveCookie(view) {
	var ndCookie =  "ArchView"; //moje cookie
	var dzis = new Date();
	var year = dzis.getFullYear();
	var month = dzis.getMonth();
	var day = dzis.getDate();
	var expire = new Date(year + 1, month, day);
	document.cookie = ndCookie + "=" + view +"; SameSite=Lax; Secure; expires=" + expire + "; path=/;";
}


/**
 * Tablist functions
 */

function initTabList() {
    const smartPanel = document.getElementsByClassName('smart-panel');
    if ( null !== smartPanel ) {
        for (let i = 0 ; i < smartPanel.length; i++) {
            const tabs = smartPanel[i].querySelectorAll('[role="tab"]');
            for ( let j = 0; j < tabs.length; j++) {
                initTab(tabs[j]);
            }
            if ( tabs.length > 0 ) tabs[0].dispatchEvent(new Event('click'));
        }
    }
}

function initTab( tab ) {
    tab.addEventListener('click', (evt) => {
        activateTab(evt);
    });
    tab.addEventListener('keyup', (evt) => {
        tabKeyEvents(evt);
    });
}
function activateTab( evt ) {
    evt.preventDefault();
    const tab = evt.currentTarget;
    const tabPanel = document.getElementById(tab.getAttribute('aria-controls'));
    deactivateTab();
    tab.setAttribute('aria-selected', 'true');
    tabPanel.classList.add('active');
}


function deactivateTab() {
    const activeTab = document.querySelector('.tab[aria-selected="true"]');
    if (null !== activeTab) {
        activeTab.setAttribute('aria-selected', 'false');

        const activePanel = document.getElementById(activeTab.getAttribute('aria-controls'));
        activePanel.classList.remove('active');
    }
}

function tabKeyEvents(evt) {
    console.log('Keyup EVENT');
}