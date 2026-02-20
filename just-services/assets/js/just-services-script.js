const products = document.querySelectorAll('.just-services__list-wrap a');
const subCategoryParentsTargets = document.querySelectorAll('.just-services__sub-category-parent > span');

products.forEach(product => {
    product.addEventListener('click', (e) => {
        e.preventDefault();


        let popupWrap = document.createElement('div');
        popupWrap.classList.add('just-services-popup-wrap');

        let popup = document.createElement('div');
        popup.classList.add('just-services-popup')

        let closeBtn = document.createElement('button');
        closeBtn.classList.add('just-services-popup__close-btn');
        closeBtn.addEventListener('click', () => {
            popupWrap.remove();
        });

        let close = document.createElement('i');
        close.classList.add('eicon-close');

        let priceStatic = document.createElement('h4');
        priceStatic.classList.add('just-services-popup__price-static');
        priceStatic.innerText = 'Cena:';


        let productTitle = document.createElement('h3');
        productTitle.innerText = product.innerHTML;

        let productPrice = document.createElement('h2');
        productPrice.innerText = product.getAttribute('data-product-price');


        let actionBtnsWrap = document.createElement('div');
        actionBtnsWrap.classList.add('just-services-popup__action-btns-wrap');

        let contactBtn = document.createElement('a');
        contactBtn.innerText = 'Zakažite pregled';
        contactBtn.href = 'https://dev1.strawhost.net/biocell/kontakt/';

        let pricingBtn = document.createElement('a');
        pricingBtn.innerText = 'Kompletan cenovnik';
        pricingBtn.href = 'https://dev1.strawhost.net/biocell/cenovnik/';

        popupWrap.appendChild(popup);

        popup.appendChild(closeBtn);
        closeBtn.appendChild(close);

        popup.appendChild(productTitle);
        popup.appendChild(priceStatic)
        popup.appendChild(productPrice);
        popup.appendChild(actionBtnsWrap);

        actionBtnsWrap.appendChild(contactBtn);
        actionBtnsWrap.appendChild(pricingBtn);

        document.body.appendChild(popupWrap);

        console.log(productPrice);

    });
});


// subCategoryParents.forEach(subCategoryParent => {
//         subCategoryParent.addEventListener('click', () => {
//             const subCategoryParentTarget = subCategoryParent.querySelector(':scope > span');
//             console.log(subCategoryParentTarget);
//             if ((subCategoryParent.classList.contains('just-services__sub-category-parent-active'))) {
//                 subCategoryParentTarget.addEventListener('click', () => { 
//                     subCategoryParent.classList.remove('just-services__sub-category-parent-active');
//                     console.log('radi');
//                 });
//             } else {
//                 subCategoryParent.classList.add('just-services__sub-category-parent-active');

//                 const subCategory = subCategoryParent.querySelector(':scope > ul');
    
//                 if(subCategoryParent.classList.contains('just-services__sub-category-parent-active')) {
//                     subCategory.style.maxHeight = subCategory.scrollHeight + 'px';
//                 } else {
//                     subCategory.style.maxHeight = 0;
//                 }
//             }
//         });
// });

subCategoryParentsTargets.forEach(subCategoryParentTarget => {
    subCategoryParentTarget.addEventListener('click', () => {
        
        const subCategoryParent = subCategoryParentTarget.parentElement;
        
        subCategoryParent.classList.toggle('just-services__sub-category-parent-active');

        const subCategory = subCategoryParent.querySelector(':scope > ul');

        if(subCategoryParent.classList.contains('just-services__sub-category-parent-active')) {
            subCategory.style.maxHeight = subCategory.scrollHeight + 'px';
        } else {
            subCategory.style.maxHeight = 0;
        }
    });
});
