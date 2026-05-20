import { createPortfolioNavigation } from '../components/portfolio-navigation';
import { createProjectPreviewModal } from '../components/project-preview-modal';

/**
 * Boots all public portfolio page interactions.
 * The page entry stays intentionally thin while reusable components
 * handle the larger behaviors in dedicated files.
 */
document.addEventListener('DOMContentLoaded', () => {
    createPortfolioNavigation()?.init();
    createProjectPreviewModal()?.init();
});
