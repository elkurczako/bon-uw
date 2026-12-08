/*
 * Scripts for Admin Smart Box Sections edit screen
 */

jQuery( function() {
    smartBoxesEditorInit();
});

function smartBoxesEditorInit() {
    const smartBoxEditor = document.getElementById('smartbox_composer');
    if (smartBoxEditor !== null) {
        let nextBoxNum = countBoxes();
        const composer = document.getElementById('smart-boxes-composer');
        composer.dataset.nextBoxNum = String(nextBoxNum + 1);
        initComposerTools();

        const bonStyles = phpStrings.colorStyles; //CSS color variables
        const tempnode = document.createElement('span');
        tempnode.id = 'tempnode';
        tempnode.innerHTML = bonStyles;
        let styleNode = tempnode.querySelector('style');
        document.head.appendChild(styleNode);
        tempnode.remove();

        const addNewButton = document.getElementById('add-new-smartbox');
        // const addExistingButton = document.getElementById('add-existing-smartbox');
        // const smartBoxSelector = document.getElementById('smartbox-selector');
        addNewButton.addEventListener('click', () => {insertSmartBox(0); }) ;
        // addExistingButton.addEventListener('click', addSelectedSmartBox);
        // smartBoxSelector.addEventListener('change', enableAddExisting);

        //loading existing smartboxes
        loadSmartboxSectionPreview();
    }
}

function initComposerTools() {
    const   tools = document.getElementById('composer-tools'),
        boxLink = document.getElementById('box-url'),
        addImage = document.getElementById('box_media_button'),
        removeImage = document.getElementById('box_media_remove');
    boxLink.addEventListener('keyup', () => { handleBoxLink( tools,boxLink); });
    boxLink.addEventListener('change', () => { handleBoxLink( tools,boxLink); });
    boxLink.addEventListener('paste', () => { handleBoxLink( tools,boxLink); });
    addImage.addEventListener('click', (evt) => { manageBoxMedia(evt); });
    removeImage.addEventListener('click', (evt) => { manageBoxMedia(evt); });
}

function handleBoxLink( tools,boxLink) {
    const currentBoxContainer =  tools.parentNode;
    const cureentBox = currentBoxContainer.querySelector('.smart-box');
    if (boxLink.validity.valid) {
        cureentBox.dataset.boxUrl = boxLink.value;
        cureentBox.querySelector('.box-link').textContent = boxLink.value;
        updateSmartBoxSection();
    }
}

function countBoxes() {
    const composer = document.getElementById('smart-boxes-composer');
    let smartBoxes = composer.querySelectorAll('.smart-box');
    let boxCountNum = smartBoxes.length;
    composer.dataset.boxCount = String(boxCountNum);
    return boxCountNum;
}

function incrementBoxNum() {
    const composer = document.getElementById('smart-boxes-composer');
    let boxNum = parseInt(composer.dataset.nextBoxNum);
    composer.dataset.nextBoxNum = String(boxNum + 1);
}
// function  addSelectedSmartBox() {
//         const selectedSmartBox = document.getElementById('smartbox-selector').value;
//         insertSmartBox(selectedSmartBox);
// }

// function enableAddExisting() {
//     const addExistingButton = smartBoxEditor.getElementById('add-existing-smartbox');
//     if (this.value !== '') {
//         addExistingButton.removeAttribute('disabled');
//     } else {
//         addExistingButton.setAttribute('disabled');
//     }
// }

function insertSmartBox( smartBoxID = 0 ) {
    const   composer = document.getElementById('smart-boxes-composer'),
            emptySlot = document.querySelector('.empty-slot');
    if ( null !== emptySlot) {
        let smartBox = document.createElement('div');
        smartBox.id = 'smart-box-' + composer.dataset.nextBoxNum;
        smartBox.classList.add('smart-box-container');
        smartBox.innerHTML = insertSmartBoxHTML();
        composer.insertBefore( smartBox, emptySlot);
        countBoxes();
        incrementBoxNum();
        if ( 0 === smartBoxID ) {
            insertSmartBoxEmptyControls(smartBox);
            updateSmartBoxSection();
        }
        initSmartBoxControls(smartBox);
        return smartBox.id;
    }
}

function insertSmartBoxEmptyControls( boxNode ) {
    const imageIcon = '<svg width="52.917mm" height="52.917mm" version="1.1" viewBox="0 0 52.917 52.917" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-85.565 -71.572)"><path d="m88.48 124.07c-1.1116-0.47858-2.2596-1.8506-2.6192-3.1304-0.39516-1.4063-0.39516-44.4 0-45.806 0.36865-1.312 1.5217-2.6635 2.6807-3.1422 1.403-0.5794 45.994-0.55335 47.13 0.02753 1.0909 0.55756 2.1706 1.8958 2.5131 3.1146 0.39516 1.4063 0.39516 44.4 0 45.806-0.36865 1.312-1.5217 2.6635-2.6807 3.1422-1.3233 0.54649-45.753 0.53542-47.024-0.0117zm42.997-8.2376c0.24075-0.28673-0.74387-1.7335-4.4485-6.5364-2.6167-3.3925-4.902-6.2592-5.0784-6.3704-0.17637-0.11121-0.72207-0.20409-1.2127-0.20641-0.68876-3e-3 -1.1676 0.27214-2.1018 1.2087-1.63 1.6342-3.0922 2.0403-4.7449 1.3177-1.0704-0.46798-1.5456-1.0581-4.7742-5.9286-2.4848-3.7485-3.7411-5.4089-4.0922-5.4089-0.67382 0-0.65432-0.03162-7.1095 11.539-4.1161 7.3776-5.5381 10.157-5.3261 10.409 0.44033 0.5244 38.447 0.50125 38.888-0.0237zm-5.6708-23.147c4.0556-1.6746 5.3505-7.188 2.4369-10.376-2.6567-2.9065-6.5659-3.1929-9.4409-0.69155-1.6372 1.4244-2.3101 2.8696-2.318 4.9787-0.0178 4.7422 4.8626 7.9297 9.3219 6.0884z" fill="#e6e6e6" stroke-width="1.0463"/></g></svg>\n';
    boxNode.querySelector('.smart-box-image').innerHTML = imageIcon;
    boxNode.querySelector('.smart-box').dataset.boxId = '0';
}

function initSmartBoxControls( boxNode ) {
    boxNode.querySelector('.smart-box-edit').addEventListener('click', () => {
        resetBoxControls();
        startBoxEdition(boxNode);
    });
    boxNode.querySelector('.smart-box-remove').addEventListener('click', () => {
        resetBoxControls();
        boxNode.remove();
        countBoxes();
        updateSmartBoxSection();
    });
    boxNode.querySelector('.smart-box-right').addEventListener('click', () => {
        if (! boxNode.nextElementSibling.classList.contains('empty-slot')) {
            boxNode.parentNode.insertBefore(boxNode.nextElementSibling, boxNode);
            updateSmartBoxSection();
        }
    });
    boxNode.querySelector('.smart-box-label').addEventListener('keyup', () => {
        updateSmartBoxSection();
    });
}

function resetBoxControls() {
    const   boxNodeEditControls = document.querySelector('#composer-tools'),
            allBoxes = document.querySelectorAll('.smart-box-container');
    for (let i = 0; i < allBoxes.length; i++) allBoxes[i].classList.remove('active');
    boxNodeEditControls.style.display =' none';
    document.getElementById('smart-boxes-composer').appendChild(boxNodeEditControls);
    document.getElementById('box-url').value = '';
}

function insertSmartBoxHTML() {

    const moveIcon = '<svg width="52.104mm" height="21.573mm" version="1.1" viewBox="0 0 52.104 21.573" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-86.378 -83.557)"><path d="m97.65 104.4c-4.1509-3.1684-10.852-8.7147-11.047-9.1436-0.3336-0.73216-0.29837-1.3282 0.11746-1.9877 0.45224-0.71722 11.393-9.4884 12.043-9.6551 0.77282-0.19809 1.8792 0.18578 2.3456 0.81385 0.41566 0.55972 0.42848 0.80783 0.48919 9.4704 0.0417 5.9505-0.0105 9.1449-0.15766 9.6485-0.50133 1.7156-2.1692 2.0912-3.7905 0.85361zm0.72898-10.059c0-3.4725-0.05658-6.3136-0.12569-6.3136-0.29062 0-7.8281 6.1794-7.7657 6.3665 0.07918 0.23756 7.5099 6.2419 7.7386 6.2532 0.08401 4e-3 0.15275-2.8336 0.15275-6.3061zm25.796 10.376c-0.92732-0.72942-0.97603-1.309-0.90938-10.82 0.0607-8.6626 0.0735-8.9107 0.48919-9.4704 0.46688-0.62869 1.5741-1.0123 2.3456-0.81269 0.64926 0.16798 11.359 8.7185 11.942 9.5349 0.54908 0.76804 0.58188 1.5033 0.10076 2.2591-0.30115 0.47309-8.6721 7.3531-11.129 9.147-0.97113 0.70901-2.0643 0.77125-2.8393 0.16165zm6.407-7.1364c2.1152-1.6907 3.8458-3.1485 3.8458-3.2396 0-0.17455-7.6012-6.3136-7.8173-6.3136-0.0691 0-0.12569 2.8411-0.12569 6.3136 0 3.4725 0.0566 6.3136 0.12569 6.3136 0.0691 0 1.8563-1.3833 3.9715-3.0741zm-20.126 2.9117c-1.936-0.69317-2.9397-1.5861-3.9453-3.5099-0.38714-0.74059-0.4773-1.2329-0.48377-2.6414-7e-3 -1.5025 0.0658-1.8715 0.5507-2.7936 0.30726-0.58434 0.89443-1.3982 1.3048-1.8086 2.4496-2.4496 6.661-2.4374 9.1249 0.02648 2.4639 2.4639 2.4761 6.6753 0.0265 9.1249-1.7148 1.7148-4.4216 2.3741-6.5778 1.6021zm3.2646-3.1705c2.0926-0.87434 2.6027-3.6177 0.97533-5.2451-1.3211-1.3211-3.2075-1.3211-4.5286 0-2.5186 2.5186 0.26042 6.621 3.5532 5.2451z" fill="#b3b3b3" stroke-width=".76976"/></g></svg>\n';
    const smartBoxHTML = '<button type="button" class="smart-box-edit">' + phpStrings.editBox + '</button>' +
        '<button type="button" class="smart-box-remove">' + phpStrings.removeBox + '</button>' +
        '<div class="smart-box" data-box-url="" data-box-id="">' +
        '<div class="smart-box-image"></div>' +
        '<textarea class="smart-box-label" rows="3" placeholder="' + phpStrings.addText + '" disabled ></textarea>' +
        '<div class="box-link"></div>' +
        '</div>' +
        '<button type="button" class="smart-box-right"><span class="sr-only">' + phpStrings.moveRight + '</span>' + moveIcon + '</button>';

    return smartBoxHTML;
}

function startBoxEdition(boxNode) {
    let labels = document.querySelectorAll('.smart-box-label');
    for ( let i = 0 ; i < labels.length; i ++) labels[i].setAttribute('disabled', 'true');
    boxNode.querySelector('.smart-box-label').removeAttribute('disabled');
    boxNode.classList.add('active');
    const boxNodeEditControls = document.querySelector('#composer-tools');
    boxNode.insertBefore(boxNodeEditControls, boxNode.firstChild );
    boxNodeEditControls.style.display = 'flex';
    let currentLink = boxNode.querySelector('.smart-box').dataset.boxUrl;
    document.getElementById('box-url').value = currentLink;


}

function setSmartBoxImage(imageContainer, url, attachmentID) {
    const image = document.createElement('img');
    image.src = url;
    image.alt = '';
    imageContainer.dataset.attachmentId = String(attachmentID);
    imageContainer.replaceChildren(image);
}

function manageBoxMedia(evt) {
    const   tools = document.getElementById('composer-tools'),
            imageContainer = tools.parentNode.querySelector('.smart-box-image');
    if ('box_media_button' === evt.target.id) {
        let frame;
        if ( frame ) {
            frame.open();
            return;
        }
        frame = wp.media({
            multiple: false  // Set to true to allow multiple files to be selected
        });
        frame.on( 'select', function() {
            let attachment = frame.state().get('selection').first().toJSON();
            setSmartBoxImage(imageContainer, attachment.url, attachment.id);
            updateSmartBoxSection();
        });
        frame.open();
    } else if ('box_media_remove' === evt.target.id) {
        const imageIcon = '<svg width="52.917mm" height="52.917mm" version="1.1" viewBox="0 0 52.917 52.917" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-85.565 -71.572)"><path d="m88.48 124.07c-1.1116-0.47858-2.2596-1.8506-2.6192-3.1304-0.39516-1.4063-0.39516-44.4 0-45.806 0.36865-1.312 1.5217-2.6635 2.6807-3.1422 1.403-0.5794 45.994-0.55335 47.13 0.02753 1.0909 0.55756 2.1706 1.8958 2.5131 3.1146 0.39516 1.4063 0.39516 44.4 0 45.806-0.36865 1.312-1.5217 2.6635-2.6807 3.1422-1.3233 0.54649-45.753 0.53542-47.024-0.0117zm42.997-8.2376c0.24075-0.28673-0.74387-1.7335-4.4485-6.5364-2.6167-3.3925-4.902-6.2592-5.0784-6.3704-0.17637-0.11121-0.72207-0.20409-1.2127-0.20641-0.68876-3e-3 -1.1676 0.27214-2.1018 1.2087-1.63 1.6342-3.0922 2.0403-4.7449 1.3177-1.0704-0.46798-1.5456-1.0581-4.7742-5.9286-2.4848-3.7485-3.7411-5.4089-4.0922-5.4089-0.67382 0-0.65432-0.03162-7.1095 11.539-4.1161 7.3776-5.5381 10.157-5.3261 10.409 0.44033 0.5244 38.447 0.50125 38.888-0.0237zm-5.6708-23.147c4.0556-1.6746 5.3505-7.188 2.4369-10.376-2.6567-2.9065-6.5659-3.1929-9.4409-0.69155-1.6372 1.4244-2.3101 2.8696-2.318 4.9787-0.0178 4.7422 4.8626 7.9297 9.3219 6.0884z" fill="#e6e6e6" stroke-width="1.0463"/></g></svg>\n';
        delete imageContainer.dataset.attachmentId;
        imageContainer.innerHTML = imageIcon;
        updateSmartBoxSection();
    }
}

function updateSmartBoxSection() {
    const   sectionData = document.getElementById('smart_box_section'),
            smartBoxes = document.querySelectorAll('div.smart-box');
    let jsonResult = [];

    if (smartBoxes.length > 0) {
        for (let i = 0; i < smartBoxes.length; i++) {
            let title = smartBoxes[i].querySelector('.smart-box-label').value;
            let boxId = smartBoxes[i].dataset.boxId;
            let link = smartBoxes[i].dataset.boxUrl;
            const image = smartBoxes[i].querySelector('.smart-box-image').dataset.attachmentId || 0;
            jsonResult.push(
                {
                    "id" : boxId,
                    "title": title,
                    "link" : link,
                    "image" :image,
                }
            );
        }
    }
    sectionData.value = JSON.stringify(jsonResult);
}


async function loadSmartboxSectionPreview() {
    let sectionData = document.getElementById('smart_box_section').value;
    if ( '' !== sectionData) {
        let smartBoxArray = JSON.parse(sectionData);
        for (let i = 0 ; i < smartBoxArray.length; i++) {
            let boxObject = smartBoxArray[i];
            let elemId = insertSmartBox(boxObject.id);
            document.querySelector('#' + elemId + ' .smart-box').dataset.boxId = boxObject.id;
            document.querySelector('#' + elemId + ' .smart-box').dataset.boxUrl = boxObject.link;
            document.querySelector('#' + elemId + ' .box-link').textContent = boxObject.link;
            document.querySelector('#' + elemId + ' .smart-box-label').value = boxObject.title;
            getWPAttachmentLinkByID(boxObject.image, elemId );
        }
    }
}

function getWPAttachmentLinkByID(attachmentID, elemId) {
    const imageContainer = document.getElementById(elemId)?.querySelector('.smart-box-image');
    const id = String(attachmentID ?? '');

    if (!imageContainer || !/^[1-9]\d*$/.test(id)) {
        return;
    }

    imageContainer.dataset.attachmentId = id;

    const showError = () => {
        if (imageContainer.dataset.attachmentId !== id || imageContainer.querySelector('img')) {
            return;
        }

        const message = document.createElement('p');
        message.className = 'image-error';
        message.textContent = phpStrings.imageNotFound;
        imageContainer.replaceChildren(message);
    };

    jQuery.ajax({
        url: phpStrings.ajaxUrl,
        type: 'post',
        dataType: 'json',
        data: {
            action: 'bon_get_attachment_link',
            attachmentID: id,
            nonce: phpStrings.smartBoxMediaNonce
        }
    }).done((response) => {
        if (imageContainer.dataset.attachmentId !== id) {
            return;
        }

        const link = response?.data?.link;
        if (response?.success && typeof link === 'string' && link) {
            setSmartBoxImage(imageContainer, link, id);
        } else {
            showError();
        }
    }).fail(showError);
}