import { initAdminCharts } from './charts';
import { initPublicSite } from './public';

const boot = () => {
    initPublicSite();
    initAdminCharts();
};

document.addEventListener('DOMContentLoaded', boot);
document.addEventListener('livewire:navigated', boot);
