jQuery( () => {
    initAdminScripts();
});

/**
 *  Initializes top level elements on menu edit screen
 *  Adds info to top level elements with submenus
 *  Starts observing menu changes
 */
function initAdminScripts() {
    console.log("Initializing Admin Scripts!");
    const menuContainer = document.querySelector("#menu-to-edit");
    if ( null !== menuContainer ) {
        createMenuHelp();
        checkMenuChildren();

        let menuItems = menuContainer.getElementsByClassName("menu-item");
        for ( let i = 0; i < menuItems.length; i++ ) {
            menuItems[i].addEventListener("click", function () {
                checkMenuChildren();
            })
        }

    }
}

/**
 * Creates info elements and adds them to top level menu items
 * with children if not already added.
 * Switches "menu-item-has-children" class on those elements
 */
function checkMenuChildren() {
    const topLevelChildren = document.getElementsByClassName("menu-item-depth-0");
    console.log(topLevelChildren.length);
    for ( let i =0 ; i < topLevelChildren.length; i++ ) {
        const info = document.createElement('A');
        info.classList.add("menu-item-with-children-help", "button", "button-small", "button-secondary");
        info.innerHTML = '<span class="dashicons dashicons-warning"></span>' + phpStrings.menuWithChildrenLabel;
        info.href = `#`;
        info.style.display = "none";
        info.addEventListener("click", function (e) {
            e.preventDefault();
            document.querySelector( "#bon-menu-help").style.display = "block";
        });
        const handle = topLevelChildren[i].querySelector(".menu-item-handle.ui-sortable-handle");
        if ( null === topLevelChildren[1].querySelector(".menu-item-with-children-help" ) ) handle.appendChild( info );
        let potentialChild = topLevelChildren[i].nextElementSibling;
        if ( potentialChild.classList.contains("menu-item-depth-1") ) {
            topLevelChildren[i].classList.add("menu-item-has-children");
            console.log('class added');
        } else {
            topLevelChildren[i].classList.remove("menu-item-has-children");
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
