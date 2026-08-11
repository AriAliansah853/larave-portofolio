function isMobile() {
    return (
        window.matchMedia &&
        window.matchMedia("(pointer: coarse), (max-width: 768px)").matches
    );
}

function supportsWebGL() {
    try {
        const c = document.createElement("canvas");
        return !!(
            c.getContext("webgl2") ||
            c.getContext("webgl") ||
            c.getContext("experimental-webgl")
        );
    } catch (e) {
        return false;
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const container = document.getElementById("cv-3d");
    if (!container) return;

    const load3D = async () => {
        // dynamic import will be handled by Vite bundler
        const mod = await import("./cv-3d");
        const profileImg =
            container.dataset && container.dataset.profileImg
                ? container.dataset.profileImg
                : null;
        // initialize scene, keep cleanup if returned
        try {
            const cleanup = mod.default({
                containerId: "cv-3d",
                canvasId: "cv-canvas",
                profileImageUrl: profileImg,
            });
            container.__cvCleanup = cleanup;
        } catch (e) {
            // if initialisation fails, show fallback
            console.error("CV 3D init failed", e);
            container.classList.add("no-webgl");
        }
    };

    // If mobile or no webgl, show fallback immediately
    if (!supportsWebGL() || isMobile()) {
        container.classList.add("no-webgl");
        return;
    }

    // Lazy load when in viewport or on hover
    let loaded = false;
    const onIntersect = (entries, obs) => {
        entries.forEach((e) => {
            if (e.isIntersecting && !loaded) {
                loaded = true;
                load3D();
                obs.disconnect();
            }
        });
    };
    const io = new IntersectionObserver(onIntersect, {
        root: null,
        threshold: 0.15,
    });
    io.observe(container);

    // also load on first hover for faster perceived load
    const onFirstHover = () => {
        if (!loaded) {
            loaded = true;
            load3D();
            container.removeEventListener("mouseover", onFirstHover);
        }
    };
    container.addEventListener("mouseover", onFirstHover);
});
