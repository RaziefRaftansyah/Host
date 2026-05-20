/**
 * Adds a confirmation prompt before a project is removed from the portfolio.
 */
export function bindProjectDeleteConfirmation() {
    const deleteForms = document.querySelectorAll('[data-project-delete-form]');

    deleteForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const projectTitle = form.dataset.projectTitle ?? 'project ini';
            const shouldDelete = window.confirm(`Hapus "${projectTitle}" dari portfolio?`);

            if (!shouldDelete) {
                event.preventDefault();
            }
        });
    });
}
