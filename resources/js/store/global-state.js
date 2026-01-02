export default function () {
    Alpine.store("globalState", {
        data: null,

        set(params) {
            this.data = params;
        },

        get() {
            return this.data;
        },
    });
}
