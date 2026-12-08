import Alpine from 'alpinejs';
import { navigation } from './modules/navigation.js';
import { catalog } from './modules/catalog.js';
import { productModal } from './modules/product-modal.js';
import { calculator } from './modules/calculator.js';
import { adminCalculator } from './modules/admin-calculator.js';
import { schemeSelect } from './modules/scheme-select.js';
import { customSchemeBuilder } from './modules/custom-scheme-builder.js';
import { confirmDialog, confirmStore } from './modules/confirm-dialog.js';
import { sortableList } from './modules/sortable-list.js';
import { aboutReport } from './modules/about-report.js';

window.Alpine = Alpine;

Alpine.data('sortableList', sortableList);
Alpine.data('navigation', navigation);
Alpine.data('catalog', catalog);
Alpine.data('productModal', productModal);
Alpine.data('calculator', calculator);
Alpine.data('adminCalculator', adminCalculator);
Alpine.data('schemeSelect', schemeSelect);
Alpine.data('customSchemeBuilder', customSchemeBuilder);
Alpine.data('confirmDialog', confirmDialog);
Alpine.data('aboutReport', aboutReport);
Alpine.store('confirm', confirmStore);

Alpine.start();
