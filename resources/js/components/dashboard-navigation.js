/**
 * Shared Alpine component for Breeze dashboard navigation.
 * It keeps the mobile menu state out of the Blade templates.
 */
export function registerDashboardNavigation(Alpine) {
    Alpine.data('dashboardNavigation', () => ({
        open: false,

        /**
         * Toggle the mobile dashboard navigation drawer.
         */
        toggle() {
            this.open = !this.open;
        },

        /**
         * Close the mobile dashboard navigation drawer.
         */
        close() {
            this.open = false;
        },
    }));
}
