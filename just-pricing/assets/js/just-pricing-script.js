const accordionItemHeaders = document.querySelectorAll('.just-pricing__category-header-wrap');
const listWrappers = document.querySelectorAll('div.just-pricing__category-body > ul');

accordionItemHeaders.forEach(accordionItemHeader => {
    accordionItemHeader.addEventListener('click', () => {
        accordionItemHeader.classList.toggle('just-pricing__category-header-wrap-active');

        const accordionItemBodyWrap = accordionItemHeader.nextElementSibling;

        if(accordionItemHeader.classList.contains('just-pricing__category-header-wrap-active')) {
            accordionItemBodyWrap.style.maxHeight = accordionItemBodyWrap.scrollHeight + 'px';
        } else {
            accordionItemBodyWrap.style.maxHeight = 0;
        }
    });
});

listWrappers.forEach(listWrap => {
    let listRows = Array.prototype.slice.call(listWrap.querySelectorAll('.just-pricing__list-row'));
    let listRowsOdd = listRows.filter((element, index) => index % 2 != 0);
    listRowsOdd.forEach(listRow => {
        listRow.classList.add('just-pricing__list-row-bg');
    })
});