import "preline";
import "@preline/datepicker";
import Lenis from "lenis";

document.addEventListener("livewire:navigated", () => {
    window.HSStaticMethods.autoInit();
});

document.addEventListener("livewire:updated", () => {
    window.HSStaticMethods.autoInit();
});

// SMOOTH SCROLLING
const lenis = new Lenis({
    lerp: 0.08, // smoother
    duration: 1.2, // slower, elegant
    smoothWheel: true,
    smoothTouch: true, // keep mobile natural
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}

requestAnimationFrame(raf);
