document.addEventListener('DOMContentLoaded', function() {
    var parent = document.querySelector('.mega-menu-parent');
    var toggle = document.getElementById('industries-menu-toggle');
    var megaMenu = document.getElementById('industries-mega-menu');

    toggle.addEventListener('click', function(e) {
        e.preventDefault();
        parent.classList.toggle('open');
    });

    document.addEventListener('click', function(e) {
        if (!parent.contains(e.target)) {
            parent.classList.remove('open');
        }
    });

    // Tab switching for categories
    var cats = megaMenu.querySelectorAll('.mega-category-item');
    var contents = megaMenu.querySelectorAll('.category-content');
    cats.forEach(function(cat) {
        cat.addEventListener('click', function(e) {
            e.preventDefault();
            cats.forEach(function(c) { c.classList.remove('active'); });
            cat.classList.add('active');
            var catName = cat.getAttribute('data-category');
            contents.forEach(function(content) {
                if (content.getAttribute('data-category') === catName) {
                    content.classList.add('active');
                } else {
                    content.classList.remove('active');
                }
            });
        });
    });
});
