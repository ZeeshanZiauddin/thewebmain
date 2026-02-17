import "preline";
import "@preline/datepicker";

document.addEventListener("livewire:navigated", () => {
    window.HSStaticMethods.autoInit();
});

document.addEventListener("livewire:updated", () => {
    window.HSStaticMethods.autoInit();
});

// // version 1.0
// document.addEventListener("DOMContentLoaded", function () {
//     (function () {
//         const btns = Array.from(document.querySelectorAll(".filterBtn"));
//         const cards = Array.from(document.querySelectorAll(".destinationCard"));

//         function setActive(btn) {
//             btns.forEach((b) => {
//                 const active = b === btn;
//                 b.setAttribute("aria-pressed", active ? "true" : "false");
//                 b.classList.toggle("bg-white/10", active);
//                 b.classList.toggle("text-text", active);
//                 b.classList.toggle("bg-white/5", !active);
//                 b.classList.toggle("text-muted", !active);
//             });
//         }

//         function applyFilter(filter) {
//             cards.forEach((card) => {
//                 const tags = (card.getAttribute("data-tags") || "")
//                     .split(/\s+/)
//                     .filter(Boolean);
//                 const show = filter === "all" || tags.includes(filter);
//                 card.style.display = show ? "" : "none";
//             });
//         }
//         btns.forEach((btn) => {
//             btn.addEventListener("click", () => {
//                 const filter = btn.getAttribute("data-filter");
//                 setActive(btn);
//                 applyFilter(filter);
//             });
//         });
//     })();
// });
