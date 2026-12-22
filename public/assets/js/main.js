// Enable syntax highlighting for code examples
hljs.highlightAll();

// Copy code handler
document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const code = btn.nextElementSibling.innerText;
        navigator.clipboard.writeText(code).then(() => {
            btn.innerText = 'Copied!';
            setTimeout(() => btn.innerHTML = '<i class="bi bi-copy"></i>', 1500);
        });
    });
});

// Sidebar sections expand/collapse
// document.querySelectorAll('.nav-toggle').forEach(toggle => {
//     toggle.addEventListener('click', () => {
//         const sub = toggle.nextElementSibling;
//         sub.style.display = sub.style.display === 'block' ? 'none' : 'block';
//     });
// });

// Version selector handler
document.getElementById('version').addEventListener('change', function() {
    window.location.href = `/docs/${this.value.trim()}/introduction`;
});

// Smooth scroll to top
const btn = document.getElementById('back-to-top');

function checkPageHeight() {

    if (document.documentElement.scrollHeight <= window.innerHeight) {
        btn.style.display = 'none';
    } else {
        btn.style.display = 'block';
    }

}

checkPageHeight();
window.addEventListener('resize', checkPageHeight);

btn.addEventListener('click', function () {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

/* Table of Content */
document.addEventListener("DOMContentLoaded", () => {
    const headings = document.querySelectorAll("h3");
    const toc = document.getElementById("toc");
    const list = document.getElementById("toc-list");

    // Hide TOC if no sections exist
    if (!headings.length) {
        toc.remove();
        return;
    }

    headings.forEach((heading, index) => {
        // Create ID if missing
        if (!heading.id) {
            heading.id = heading.textContent.toLowerCase().replace(' ', '-');
        }

        // Create list item
        const li = document.createElement("li");
        const a = document.createElement("a");

        a.href = "#" + heading.id;
        a.textContent = heading.textContent;

        li.appendChild(a);
        list.appendChild(li);
    });

    // Show TOC
    toc.hidden = false;
});

/* Search */
const searchText = document.getElementById('docs-search');
const searchBtn = document.getElementById('search-btn');

searchText.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        const query = this.value.trim();

        if (query.length >= 3) {
            document.getElementById('docs-search-form').submit();
        }
    }
});

searchBtn.addEventListener('click', function (e) {
    e.preventDefault();
    const query = searchText.value.trim();

    if (query.length >= 3) {
        document.getElementById('docs-search-form').submit();
    }
});

/* Toggle Responsive Sidebar */
const toggle = document.getElementById("menu-toggle");
const sidebar = document.querySelector(".docs-sidebar");

toggle.addEventListener("click", () => {
    sidebar.classList.toggle("open");
});

document.addEventListener("click", (e) => {
    if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
        sidebar.classList.remove("open");
    }
});

document.addEventListener("touchstart", (e) => {
    touchStartX = e.changedTouches[0].screenX;
});

document.addEventListener("touchend", (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
});

function handleSwipe() {
    const swipeDistance = touchEndX - touchStartX;

    // swipe right → open menu
    if (swipeDistance > 80) {
        sidebar.classList.add("open");
    }

    // swipe left → close menu
    if (swipeDistance < -80) {
        sidebar.classList.remove("open");
    }
}

/* Highlight Current Page */
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.docs-sidebar');

    if (!sidebar) return;

    const currentPath = window.location.pathname.replace(/\/+$/, '');
    const links = sidebar.querySelectorAll('.nav-sub a');

    links.forEach(link => {
        const linkPath = new URL(link.href).pathname.replace(/\/+$/, '');

        if (linkPath === currentPath) {
            //
            link.classList.add('active');

            // Highlight and expand its parent group.
            const group = link.closest('.nav-group');

            if (group) {
                group.classList.add('active');

                const toggle = group.querySelector('.nav-toggle');

                if (toggle) {
                    toggle.classList.add('active');
                }
            }

            // Bring the selected item into view.
            link.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });
});
