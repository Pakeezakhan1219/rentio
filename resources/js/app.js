import './bootstrap';

import Alpine from 'alpinejs';

import bookingPlanner from './booking-planner';

Alpine.data('bookingPlanner', bookingPlanner);

window.Alpine = Alpine;

Alpine.start();
