/*
 * Scripts for Admin Smart Box Sections edit screen
 */
"use strict"
jQuery( function() {
    smartPanelEditorInit();
});

function smartPanelEditorInit() {
    const panelEditor = document.getElementById('smartpanel_composer');
    if (panelEditor !== null) {
        //tool buttons
        const addNewButton = document.getElementById('add-new-tab');
        addNewButton.addEventListener('click', addTab );
        const removeButton = document.getElementById('tab-remove');
        removeButton.addEventListener('click', removeActiveTab);
        const shiftButton = document.getElementsByClassName('tab-shift');
        for (let j = 0 ; j < shiftButton.length; j++ ) {
            shiftButton[j].addEventListener('click', shiftActiveTab);
        }
        //tabs
        const tabs = panelEditor.getElementsByClassName('tab');
        for (let i = 0 ; i < tabs.length ; i++) {
            initTabEditor(tabs[i]);
            initTab(tabs[i]);
        }
        if ( tabs.length > 0 ) tabs[0].dispatchEvent(new Event('click'));
    }
}

function addTab( ) {
    let lastTabNo = parseInt(document.getElementById('tablist').dataset.lastTabNo);
    let tabCount = document.getElementsByClassName('tab').length;
    const newTab = constructPanelHTML( lastTabNo + 1 )
    initTab(newTab);
    document.getElementById('tab-count').value = tabCount + 1;
    document.getElementById('tablist').dataset.lastTabNo = lastTabNo + 1;
}

function removeActiveTab() {
    let tabCount = parseInt(document.getElementById('tab-count').value);
    const activeTab = document.querySelector('.tab[aria-selected="true"]');
    if ( tabCount === 1 || null === activeTab) return;
    const activePanel = document.getElementById(activeTab.getAttribute('aria-controls'));
    const activeEditor = activePanel.querySelector('textarea');


    document.getElementById('tab-count').value = tabCount - 1;

    // remove instance of tinyMCE editor properly
    wp.editor.remove( activeEditor.id );

    //remove tabpanel associated with active tab
    activePanel.remove();

    //remove active tab
    activeTab.remove();
}

function shiftActiveTab() {
    const activeTab = document.querySelector('.tab[aria-selected="true"]');
    if (null === activeTab) return;
    const previousTab = activeTab.previousElementSibling;
    const nextTab = activeTab.nextElementSibling;
    if ( this.dataset.shift === 'right' && null !== nextTab) document.getElementById('tab-list').insertBefore(nextTab, activeTab);
    if ( this.dataset.shift === 'left' && null !== previousTab) document.getElementById('tab-list').insertBefore(activeTab, previousTab);
}


function constructPanelHTML( panelNo ) {
    const tabHTML = '<a href="#" id="tab-' + panelNo + '" class="tab" role="tab" aria-controls="tabpanel-' + panelNo + '" aria-selected="false"><input type="text" name="tabtitle-' + panelNo + '"></a>';
    const tabPanelHTML = '<div id="tabpanel-' + panelNo + '" class="tabpanel" role="tabpanel" aria-labelledby="tab-' + panelNo + '"></div>';
    const tabList = document.getElementById('tab-list');
    const temp = document.getElementById('temp-element');

    //create tab
    temp.innerHTML = tabHTML;
    const newTab = document.getElementById('tab-' + panelNo);
    tabList.appendChild(newTab);

    //create tabpanel
    temp.innerHTML = tabPanelHTML;
    const newPanel = document.getElementById('tabpanel-' + panelNo )
    document.getElementById('tablist').appendChild( newPanel );
    const panelTitle = document.createElement('p');
    panelTitle.classList.add('tabpanel-title');
    panelTitle.innerHTML= 'Panel: ' + newPanel.id;
    newPanel.appendChild(panelTitle);

    //create textarea to use for instantiate the tinyMCE editor
    const editorId = 'tabeditor-' + panelNo;
    const newEditor = document.createElement('textarea');
    newEditor.id = editorId;
    newEditor.name = editorId;
    newEditor.cols = 80;
    newEditor.rows = 20;
    newPanel.appendChild(newEditor);

    // instantiate wp editor
    initTabEditor(newTab);

    return newTab;
}

function initTabEditor(tab) {
    console.log(`INIT editor for: `, tab);
    let settings = {
        tinymce: {
            wpautop: true,
            plugins : 'charmap colorpicker compat3x directionality fullscreen hr image lists media paste tabfocus textcolor wordpress wpautoresize wpdialogs wpeditimage wpemoji wpgallery wplink wptextpattern wpview',
            toolbar1: 'formatselect bold italic bullist numlist blockquote alignleft aligncenter alignright link wp_more fullscreen wp_adv',
            toolbar2: 'strikethrough hr forecolor pastetext removeformat charmap outdent indent undo redo wp_help',
            setup: function( editor ) {
                console.log( 'Editor initialized', editor.id );
            }
        },
        quicktags: true,
        mediaButtons: true
    }
    let tabpanel = document.getElementById(tab.getAttribute('aria-controls'));
    let panelArea = tabpanel.querySelector('textarea');
    console.log('Panel Area: ', panelArea);
    wp.editor.initialize(panelArea.id, settings);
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