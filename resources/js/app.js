import globalState from "./store/global-state";

document.addEventListener("alpine:init", () => {
    globalState();
});
