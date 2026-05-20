
import { registerDashboardNavigation } from './components/dashboard-navigation';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Register shared admin navigation behavior before Alpine starts.
registerDashboardNavigation(Alpine);

Alpine.start();
