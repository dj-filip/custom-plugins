const subMenuParents = document.querySelectorAll('.just-sidebar__sub-menu-parent');
let clickNumber;

subMenuParents.forEach(subMenuParent => {
    clickNumber = 0;
        subMenuParent.querySelector(':scope > a').addEventListener('click', (e) => {
            if (!subMenuParent.classList.contains('just-sidebar__sub-menu-parent-active')) {
                e.preventDefault();
            }
        });
        subMenuParent.addEventListener('click', () => {
            if ((!subMenuParent.classList.contains('just-sidebar__sub-menu-parent-active'))) {
                subMenuParent.classList.toggle('just-sidebar__sub-menu-parent-active');

                const subMenu = subMenuParent.querySelector(':scope > ul');
    
                if(subMenuParent.classList.contains('just-sidebar__sub-menu-parent-active')) {
                    subMenu.style.maxHeight = subMenu.scrollHeight + 'px';
                } else {
                    subMenu.style.maxHeight = 0;
                }
                clickNumber = 1;
            }
        });
});