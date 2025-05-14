/*
Functions to add JSON-LD schema to content
 */

docReady(function() {
    AddPostSchema();
});

function AddPostSchema() {
    if ( document.querySelector( 'body' ).classList.contains( 'home' ) ) return;
    const postContent = document.querySelector( 'article');
    if ( postContent !== null && ( postContent.classList.contains( 'page' ) || postContent.classList.contains( 'post' ) ) ) {
        let title = document.querySelector( 'h1' );
        if ( postContent.classList.contains( 'post' ) ) {
            title = postContent.querySelector('.entry-title h1');
        } else {
            title = postContent.querySelector('.page-title h1');
        }

        const schemaType = 'Article';
        const authorType = "Organization";
        const postAuthor = phpStrings.organization;
        const postAuthorUrl = phpStrings.homeUrl;

        const postData = {
            "schemaType": schemaType,
            "postName": title.innerText,
            "datePublished": document.querySelector( '.posted-on .published').dateTime,
            "dateModified": document.querySelector( '.posted-on .updated').dateTime,
            "authorType": authorType,
            "postAuthor": postAuthor,
            "postAuthorUrl": postAuthorUrl
        };
        const postSchemaMarkup =  prepareArticleSchema( postData );
        insertSchemaElement(postSchemaMarkup);
        console.log( 'Schema created' );
    }
}


function prepareArticleSchema( postData ) {

    let postThumbnail = document.querySelector('article .post-thumbnail img');
    let postThumbnailLink = ''
    if ( postThumbnail !== null ) {
        console.log( postThumbnail.getAttribute("data-src"));
        postThumbnailLink = ( null !== postThumbnail.dataset.src ) ? postThumbnail.getAttribute("data-src") : postThumbnail.getAttribute("src");
    }
    const organizationLogo = phpStrings.siteLogo;
    const articleSchemaObj = {
        "@context": "https://schema.org",
        "@type": postData.schemaType,
        "headline": postData.postName,
        "url": window.location.href,
        "author": {
            "@type": postData.authorType,
            "name": postData.postAuthor,
            "url": postData.postAuthorUrl
        },
        "publisher": {
            "@type": "Organization",
            "name": postData.postAuthor,
            "logo": {
                "@type": "ImageObject",
                "url": organizationLogo
            }
        },
        "datePublished": postData.datePublished,
        "dateModified": postData.dateModified,
        "image": postThumbnailLink
    }

    return JSON.stringify(articleSchemaObj);
}


function insertSchemaElement(schemaMarkup) {
    const schemaElem = document.createElement( 'script');
    schemaElem.type = "application/ld+json";
    schemaElem.innerText = schemaMarkup;
    document.body.appendChild( schemaElem );
}