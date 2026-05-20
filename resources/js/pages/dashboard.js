import { bindProjectDeleteConfirmation } from '../components/project-delete-confirmation';

/**
 * Dashboard-only interactions live here so CRUD behavior stays
 * separate from the shared Breeze bootstrap file.
 */
document.addEventListener('DOMContentLoaded', () => {
    bindProjectDeleteConfirmation();
});
