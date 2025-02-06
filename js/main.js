/** Obsługa pełnego załadowania DOM zamiast jQuery
 * - bo vanilla JS jest OK.
 */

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

/**
 *  Core theme JS functions init
 */
docReady(function(){
    archiveViewInit();
    let
    timeout = false, // holder for timeout id
    delay = 250; // delay after event is "complete" to run callback
    window.onresize = () =>{
        // clear the timeout
        clearTimeout(timeout);
        // start timing for event "completion"
        timeout = setTimeout( archiveViewInit, delay);
    }
	archiveView();
    initTabList();
    initSlider();
    initNews();
    markDocLinks();
    setTimeout(()=>{AddLightboxLinks();},500);
    lightbox.option({ 'albumLabel': "Obraz %1 z %2" })
});

/**
 *  Changes archive and widget visibility and style
 *  according to current viewport size
 */
function archiveViewInit() {
    const
        postList = document.getElementById('post-list'),
        currentDesktopView = bonGetCookie('ArchView'),
        siblingWidget = document.querySelector('.widget_sibling_pages'),
        mobileView = window.matchMedia("(max-width: 37.5em)");

    if ( mobileView.matches ) {
        if (null !== postList) postList.classList.add('grid');
        if (null !== siblingWidget) siblingWidget.style.display = 'none';

    } else {
        if ( null !== postList && 'list' === currentDesktopView ) postList.classList.remove('grid');
        if (null !== siblingWidget) siblingWidget.style.display = 'block';

    }
}

/** Observing archive display buttons (list/grid)
 *
 */
function archiveView() {
	const listButton = document.querySelector('#list-view-btn');
	const gridButton = document.querySelector('#grid-view-btn');
	if (listButton !== null) {
		listButton.addEventListener('click',changeView, false);
		gridButton.addEventListener('click',changeView, false);
	}
}	

/**
 *  Change archive view
 */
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
 *  Standard cookie reader
 * @param c_name
 * @returns {string}
 */
function bonGetCookie(c_name) {
    let c_start;
    let c_end;
    if (document.cookie.length > 0) {
        c_start = document.cookie.indexOf(c_name + "=");
        if (c_start !== -1) {
            c_start = c_start + c_name.length + 1;
            c_end = document.cookie.indexOf(";", c_start);
            if (c_end === -1) {
                c_end = document.cookie.length;
            }
            return document.cookie.substring(c_start, c_end);
        }
    }
    return "";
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
            // if ( tabs.length > 0 ) tabs[0].dispatchEvent(new Event('click'));
            if ( tabs.length > 0 ) switchTab(tabs[0]);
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

function activateTab(evt) {
    console.log(evt);
    evt.preventDefault();
    const tab = evt.currentTarget;
    switchTab(tab);
}

function switchTab( tab ) {
    let currentSmartPanel = tab.parentNode;
    while ( currentSmartPanel.classList.contains('smart-panel') === false ) {
        currentSmartPanel = currentSmartPanel.parentNode;
    }

    const tabPanel = currentSmartPanel.querySelector('#' + tab.getAttribute('aria-controls'));
    deactivateTab( currentSmartPanel );
    tab.setAttribute('aria-selected', 'true');
    tabPanel.classList.add('active');
}

function deactivateTab( currentSmartPanel ) {

    const activeTab = currentSmartPanel.querySelector('.tab[aria-selected="true"]');
    if (null !== activeTab) {
        activeTab.setAttribute('aria-selected', 'false');

        const activePanel = currentSmartPanel.querySelector('#' + activeTab.getAttribute('aria-controls'));
        activePanel.classList.remove('active');
    }
}

function tabKeyEvents(evt) {
}

/**
 *  Initializes slider controls
 */
function initSlider() {
    const slider = document.querySelectorAll('.smart-panel-slider');
    if ( null !== slider ) {
        for ( let i = 0; i < slider.length; i++ ) {
            const slideLink = slider[i].querySelectorAll('.slide-nav-link');
            if ( null !== slideLink ) {
                for ( let j = 0 ; j < slideLink.length; j++ ) {
                    slideLink[j].addEventListener( 'click', (event) => {
                        event.preventDefault();
                        const link = event.target;
                        slidesChange( link );
                    } );
                }
            }
            const slides = slider[i].querySelectorAll('.slide-wrapper');
            if ( null !== slides ) {
                for (let k = 0; k < slides.length; k++) {
                    slides[k].addEventListener('focusin', (event) => {
                        let newSlide = event.target;
                        if (!newSlide.classList.contains('slide-wrapper')) {
                            while (!newSlide.classList.contains('slide-wrapper')) {
                                newSlide = newSlide.parentNode;
                            }
                        }
                        const newLink = slider[i].querySelector('a[aria-controls="' + newSlide.id + '"]');
                        const clickSlideLink = new Event('click', { bubbles: true });
                        newLink.dispatchEvent( clickSlideLink );
                        //slides[k].focus();
                    });
                }
            }
        }
    }
}

/**
 * Slider button action
 * @param slideLink
 */
function slidesChange( slideLink ) {
    if ( slideLink.ariaCurrent === "true" ) return;
    const slider = document.querySelector('#slider' + slideLink.id.slice(slideLink.id.lastIndexOf('-'), slideLink.id.length));
    const newActiveSlide = document.querySelector( '#' + slideLink.attributes['aria-controls'].nodeValue);
    const currentActiveLink = slider.querySelector('a[aria-current="true"]');
    const currentActiveSlide = slider.querySelector('.slide-wrapper.active');

    currentActiveLink.ariaCurrent = "false";
    slideLink.ariaCurrent = "true";
    currentActiveSlide.classList.remove('active');
    newActiveSlide.classList.add('active');
}

/**
 *  FrontPage news section init
 */
function initNews() {
    const newsSection = document.querySelector( 'section.latest-posts');
    if ( null !== newsSection ) {
        const navLinks = newsSection.querySelectorAll('.slide-nav-link' );
        for ( let i = 0 ; i < navLinks.length ; i++ ) {
            navLinks[i].addEventListener('click', (evt) => {
                evt.preventDefault();
                for ( let x = 0 ; x < navLinks.length ; x++ ) {
                    navLinks[x].ariaCurrent = "false";
                }
                switchNewsCategory(evt);
                evt.target.ariaCurrent = "true";
            });
        }
    }
}

/**
 *  AJAX loads front page news section content
 *  when new category selected
 * @param evt
 * @returns {boolean}
 */
function switchNewsCategory(evt) {

    const postList = document.querySelector('.latest-posts #post-list');
    postList.classList.add('loading');
    const catID = evt.target.dataset.category;
    const newsSectionButton = document.querySelector('.news-section-button');
    const newsAlert = document.querySelector('#news-loading');
    newsAlert.innerHTML = phpStrings.loadingText + evt.target.innerHTML;
    const allText = phpStrings.allText;

    jQuery.ajax({
        url: phpStrings.ajaxUrl,
        type: 'post',
        dataType: 'json',
        data: {
            action: 'bon_switch_news_category',
            catID: catID,
            security: phpStrings.ajaxNonce,
        }
    })
        .done((response) => {
            postList.innerHTML = (response.data['html']);
            newsSectionButton.innerHTML = allText + evt.target.innerHTML;
            newsSectionButton.href = response.data['link'];
            postList.classList.remove('loading');
        })
        .fail( (err) => {
            console.log(`There was an AJAX error - ${JSON.stringify(err)} - while switching news category.`); // the only action when ajax call fails
        })

    return false;
}

/**
 *  Adds file info for links in content area
 */
function markDocLinks() {
    const contentArea = document.querySelector('#content');
    if (null !== contentArea ) {
        const docExtensions = ['pdf', 'docx'];
        const links = contentArea.getElementsByTagName('a');

        for ( const link of links ) {
            if ( link.classList.contains('online-link')) {
               const badge = phpStrings.onlineIcon + 'ON-LINE';
                link.innerHTML += badge;
            } else {
                const uri = link.href;
                let badge = '';
                docExtensions.forEach((element) => {
                    if (uri.indexOf("." + element) !== -1) {
                        badge = '<span class="file-type-' + element + '">' + phpStrings.fileIcon + '<span class="sr-only">&nbsp;' + phpStrings.fileFormatLabel + '</span><span class="file-extension">.' + element + '</span><span class="file-size"></span></span>';
                    }
                });
                link.innerHTML += badge;
                if (badge !== '') {
                    const sizeLabel = link.querySelector('.file-size');
                    (async () => {
                        const response = await fetch(uri, {
                            method: 'HEAD'
                        });
                        let size = Math.round(parseInt(response.headers.get('content-length')) / 1024);
                        sizeLabel.innerHTML = '<span class="sr-only">&nbsp;' + phpStrings.fileSizeLabel + '&nbsp;</span> (' + size + '&nbsp;kb)';
                    })();
                }
            }
        }
    }
}

function createBigImageLabel(){
    var label = document.createElement('SPAN');
    label.classList.add('sr-only');
    label.innerHTML = phpStrings.bigimage;
    return label;
}
function createBigImageOverlay(){
    var overlay = document.createElement('SPAN');
    overlay.classList.add('lightbox-img-overlay');
    return overlay;
}

/**
 *
 * @constructor
 */
function AddLightboxLinks() {
    console.log('Adding lightbox links');
    //  var images = document.querySelectorAll('#primary:not(.homepage) img');
    let images = document.querySelectorAll('#primary:not(.homepage) .entry-content img:not([class^="wp-block-cover"]), #primary:not(.homepage) .page-content img:not([class^="wp-block-cover"])');

    if (images !== null) {
        console.log(images);

        images.forEach((image) => {
                let parent = image.parentNode;
                let parentHref = parent.href;
                const wUrl = new URL(window.location);
                const wOrigin = wUrl.origin;
                if (  parentHref  !== null && parentHref !== undefined ) {
                    let aUrl = new URL(parentHref);
                    let aOrigin = aUrl.origin;
                    if ( wOrigin !== aOrigin ) return;
                }

                if (parent.tagName !== 'A') {

                    if (image.dataset.srcset !== undefined) {
                        let sources = image.dataset.srcset.split(',');
                        let imgsrcstr = sources[sources.length - 1];
                        let imgsrc = imgsrcstr.trim().split(' ')[0];
                        let isWebp = imgsrc.lastIndexOf('.webp');
                        if (isWebp > -1) imgsrc = imgsrc.slice(0, isWebp);
                        let imglink = document.createElement('A');
                        let label = createBigImageLabel();
                        let overlay = createBigImageOverlay();
                        imglink.href = imgsrc;
                        imglink.setAttribute('data-lightbox', 'lightbox-1');
                        imglink.classList.add('lightbox-link');
                        parent.insertBefore(imglink, image);
                        let newimg = parent.removeChild(image);

                        overlay.appendChild(newimg);
                        imglink.appendChild(overlay);
                        imglink.appendChild(label);
                    }
                } else {
                    if (parent.dataset.lightbox === undefined) {
                        let label = createBigImageLabel();
                        let overlay = createBigImageOverlay();
                        parent.setAttribute('data-lightbox', 'lightbox-1');
                        parent.classList.add('lightbox-link');
                        let newimg = parent.removeChild(image);

                        overlay.appendChild(newimg);
                        parent.appendChild(overlay);
                        parent.appendChild(label);
                    }
                }
            }
        );
    }
}
