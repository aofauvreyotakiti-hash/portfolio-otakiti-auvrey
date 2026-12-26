(() => {
    document.documentElement.classList.add("js");

    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const menuButton = document.querySelector(".menu-toggle");
    const navigation = document.querySelector("#site-navigation");
    const progressFill = document.querySelector("#scroll-progress-fill");
    const backToTop = document.querySelector("#back-to-top");

    if (menuButton && navigation) {
        const closeMenu = () => {
            menuButton.setAttribute("aria-expanded", "false");
            navigation.classList.remove("is-open");
        };

        menuButton.addEventListener("click", () => {
            const isOpen = menuButton.getAttribute("aria-expanded") === "true";
            menuButton.setAttribute("aria-expanded", String(!isOpen));
            navigation.classList.toggle("is-open", !isOpen);
        });

        navigation.addEventListener("click", (event) => {
            if (event.target instanceof Element && event.target.closest("a")) {
                closeMenu();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                closeMenu();
                menuButton.focus();
            }
        });

        window.addEventListener("resize", () => {
            if (window.innerWidth >= 768) {
                closeMenu();
            }
        });
    }

    const updateScrollState = () => {
        const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;

        if (progressFill) {
            progressFill.style.transform = `scaleX(${Math.min(1, Math.max(0, progress))})`;
        }

        if (backToTop) {
            backToTop.hidden = window.scrollY < 480;
        }
    };

    updateScrollState();
    window.addEventListener("scroll", updateScrollState, { passive: true });
    window.addEventListener("resize", updateScrollState);

    backToTop?.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: reducedMotion ? "auto" : "smooth" });
    });

    const revealItems = document.querySelectorAll(".reveal");
    if (!reducedMotion && "IntersectionObserver" in window && revealItems.length > 0) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.documentElement.classList.add("motion-ready");
        revealItems.forEach((item) => revealObserver.observe(item));
    }

    const homeTrackLinks = document.querySelectorAll("[data-track-target]");
    if ("IntersectionObserver" in window && homeTrackLinks.length > 0) {
        const linkByTarget = new Map(
            Array.from(homeTrackLinks, (link) => [link.getAttribute("data-track-target"), link])
        );
        const trackObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                homeTrackLinks.forEach((link) => link.classList.remove("is-current-track"));
                const activeLink = linkByTarget.get(`#${entry.target.id}`);
                activeLink?.classList.add("is-current-track");
            });
        }, { rootMargin: "-35% 0px -50% 0px" });

        linkByTarget.forEach((link, target) => {
            const section = document.querySelector(target);
            if (section) {
                trackObserver.observe(section);
            }
        });
    }

    const televisionNavigation = window.matchMedia("(min-width: 1920px)");
    document.addEventListener("keydown", (event) => {
        if (!televisionNavigation.matches || event.altKey || event.ctrlKey || event.metaKey) {
            return;
        }

        const target = event.target;
        if (target instanceof HTMLInputElement || target instanceof HTMLTextAreaElement || target instanceof HTMLSelectElement) {
            return;
        }

        if (event.key === "ArrowDown" || event.key === "ArrowUp") {
            event.preventDefault();
            const direction = event.key === "ArrowDown" ? 1 : -1;
            window.scrollBy({
                top: direction * Math.round(window.innerHeight * 0.72),
                behavior: reducedMotion ? "auto" : "smooth",
            });
            return;
        }

        if (event.key === "ArrowRight" || event.key === "ArrowLeft") {
            const focusable = Array.from(document.querySelectorAll(
                'a[href]:not([aria-hidden="true"]), button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled])'
            )).filter((element) => element.getClientRects().length > 0);

            if (focusable.length === 0) {
                return;
            }

            event.preventDefault();
            const currentIndex = focusable.indexOf(document.activeElement);
            const direction = event.key === "ArrowRight" ? 1 : -1;
            const nextIndex = currentIndex < 0
                ? (direction > 0 ? 0 : focusable.length - 1)
                : (currentIndex + direction + focusable.length) % focusable.length;
            focusable[nextIndex].focus();
        }
    });
})();
