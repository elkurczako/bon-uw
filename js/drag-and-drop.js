
jQuery(function() {
    dragInit();
});

function dragInit() {
    console.log('drag init');
    if (document.body.classList.contains('wp-customizer')) {

        let draggable = document.querySelectorAll('div.section-frame');;
        for (let i = 0 ; i < draggable.length ; i++) {
            draggable[i].addEventListener("dragstart", dragstartHandler);
        }

        let droppable = document.querySelectorAll('div.main-wireframe-slot');
        for (let i = 0 ; i < droppable.length ; i++) {
            droppable[i].addEventListener("drop", dropHandler);
            droppable[i].addEventListener("dragover", dragoverHandler);
            droppable[i].addEventListener("dragleave", dragleaveHandler);
        }
    }
}

function dragstartHandler(ev) {
    ev.dataTransfer.setData("text/plain", ev.target.id); //  draggable ID!!!
   // ev.dataTransfer.setDragImage(img, 10, 10);
    ev.dataTransfer.dropEffect = "move";
}

function dragoverHandler(ev) {
    ev.preventDefault();
    ev.dataTransfer.dropEffect = "move";
    let dropzone = ev.target;

    if (dropzone.id === 'pseudo-dropzone') dropzone = ev.target.parentNode;

    let isFirst = (dropzone === dropzone.parentNode.firstElementChild);
    let isSelf = (dropzone.id === ev.dataTransfer.getData("text/plain")); //  draggable ID!!!
    let isPrev = (dropzone.nextElementSibling !== null && dropzone.nextElementSibling.id === ev.dataTransfer.getData("text/plain"));
    if ( !isSelf && !isPrev ) {
        createPseudoDropZone(dropzone);
    } else  if (!isSelf && isPrev && isFirst) {
        createPseudoDropZone(dropzone, true);
    }
}
function dragleaveHandler(ev) {
    ev.preventDefault();
    ev.dataTransfer.dropEffect = "move";
    removePseudoDropZone(ev.target);
}
function dropHandler(ev) {
    ev.preventDefault();
    const data = ev.dataTransfer.getData("text/plain"); //  draggable ID!!!
    let prevElem = document.getElementById( data ).previousElementSibling;
    let isPrev = ( prevElem !== null && prevElem.classList.contains('dragover'));
    if ( isPrev) {
        ev.target.before(document.getElementById(data));
    } else {
            ev.target.after(document.getElementById(data));
    }
    removePseudoDropZone(ev.target);
    updateControlValue();
}

function createPseudoDropZone(elem, before = false) {
    const box = document.getElementById('pseudo-dropzone');
    if (box === null) {
        elem.classList.add('dragover');
        if (before) elem.classList.add('first-slot');
        const newBox = document.createElement('div');
        newBox.id = 'pseudo-dropzone';
        elem.appendChild(newBox);
    }
}

function removePseudoDropZone(elem) {
    elem.classList.remove('dragover', 'first-slot');
    const box = document.getElementById('pseudo-dropzone');
    if (box !== null) {
        box.remove();
    }
}

function updateControlValue() {
    const dropzone = document.querySelector('#main-slot');
    const shownInput = document.querySelector('#_customize-input-bon_layout');
    if (shownInput !== null ) {
        let eve= new Event('input');
        shownInput.dispatchEvent(eve);
        let layout = [];
        if (dropzone !== null) {
            const sections = dropzone.children;
            for (let i = 0; i < sections.length; i++) {
                let sectionName = sections[i].id.replace('section-frame-', '');
                layout.push(sectionName);
            }
        }
        shownInput.value = JSON.stringify(layout);
        let ev= new Event('change');
        shownInput.dispatchEvent(ev);
    }
}